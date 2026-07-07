<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class JWT {
    private $secret_key;
    private $expire_time;
    
    public function __construct() {
        $this->secret_key = getenv('JWT_SECRET_KEY') ?: 'AccessMap_S3cur3_K3y_2026_!@#$%';
        $this->expire_time = getenv('JWT_EXPIRE_TIME') ?: 86400;
    }
    
    public function encode($payload) {
        $header = $this->base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));
        $payload['iat'] = time();
        $payload['exp'] = time() + $this->expire_time;
        $payloadEncoded = $this->base64UrlEncode(json_encode($payload));
        $signature = $this->base64UrlEncode(
            hash_hmac('sha256', "$header.$payloadEncoded", $this->secret_key, true)
        );
        return "$header.$payloadEncoded.$signature";
    }
    
    public function decode($token) {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return null;
        
        list($header, $payload, $signature) = $parts;
        
        $expectedSignature = $this->base64UrlEncode(
            hash_hmac('sha256', "$header.$payload", $this->secret_key, true)
        );
        
        if (!hash_equals($expectedSignature, $signature)) return null;
        
        $data = json_decode($this->base64UrlDecode($payload), true);
        if (!$data || !isset($data['exp']) || $data['exp'] < time()) return null;
        
        return $data;
    }
    
    private function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    
    private function base64UrlDecode($data) {
        return base64_decode(strtr($data, '-_', '+/'));
    }
}