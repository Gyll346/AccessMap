<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LLM7 {
    private $api_key;
    private $endpoint;
    private $model;
    
    public function __construct() {
        $this->api_key = getenv('LLM7_API_KEY') ?: 'ZRzWPnhXTP+JzOdkVhINQafEl6gTfn3nOaV0ZH/yb2J7W1XOGjDt7cDurK1dVrfN/9BvG1S30P+IP07tzjeUXmGniwyBqmi8a0vDlBJdK3YYL/kZ78i11sL15LY63gUymADs1AL2VjstTzu07n4zpA==';
        $this->endpoint = getenv('LLM7_ENDPOINT') ?: 'https://api.llm7.io/v1';
        $this->model = getenv('LLM7_MODEL') ?: 'fast';
    }
    
    public function generateEmbedding($text) {
        $url = $this->endpoint . '/embeddings';
        
        $data = array(
            'model' => $this->model,
            'input' => $text
        );
        
        $result = $this->callAPI($url, $data);
        
        if ($result && isset($result['data'][0]['embedding'])) {
            return array(
                'success' => true,
                'embedding' => $result['data'][0]['embedding'],
                'token_usage' => isset($result['usage']['total_tokens']) ? $result['usage']['total_tokens'] : 0
            );
        }
        
        return array(
            'success' => false,
            'message' => 'Failed to generate embedding'
        );
    }
    
    public function checkDuplicate($description, $existingEmbeddings) {
        $result = $this->generateEmbedding($description);
        if (!$result['success']) return $result;
        
        $newEmbedding = $result['embedding'];
        $highestSimilarity = 0;
        $mostSimilarId = null;
        
        foreach ($existingEmbeddings as $existing) {
            $existingVector = json_decode($existing['embedding_vector'], true);
            if (!$existingVector) continue;
            
            $similarity = $this->cosineSimilarity($newEmbedding, $existingVector);
            
            if ($similarity > $highestSimilarity) {
                $highestSimilarity = $similarity;
                $mostSimilarId = $existing['report_id'];
            }
        }
        
        return array(
            'success' => true,
            'similarity_score' => $highestSimilarity,
            'most_similar_id' => $mostSimilarId,
            'is_duplicate' => $highestSimilarity > 0.85,
            'embedding' => $newEmbedding,
            'token_usage' => $result['token_usage']
        );
    }
    
    private function cosineSimilarity($vec1, $vec2) {
        $dotProduct = 0;
        $normA = 0;
        $normB = 0;
        
        for ($i = 0; $i < count($vec1); $i++) {
            $dotProduct += $vec1[$i] * $vec2[$i];
            $normA += $vec1[$i] * $vec1[$i];
            $normB += $vec2[$i] * $vec2[$i];
        }
        
        $normA = sqrt($normA);
        $normB = sqrt($normB);
        
        if ($normA == 0 || $normB == 0) return 0;
        
        return $dotProduct / ($normA * $normB);
    }
    
    private function callAPI($url, $data) {
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->api_key
        ));
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode == 200) {
            return json_decode($response, true);
        }
        
        return null;
    }
}