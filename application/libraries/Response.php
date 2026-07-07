<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Response {
    
    public function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        echo json_encode($data);
        exit;
    }
    
    public function success($data = null, $message = 'Success', $statusCode = 200) {
        return $this->json(array(
            'success' => true,
            'data' => $data,
            'message' => $message
        ), $statusCode);
    }
    
    public function error($message = 'Error', $statusCode = 400, $errors = null) {
        $response = array(
            'success' => false,
            'message' => $message
        );
        if ($errors !== null) {
            $response['errors'] = $errors;
        }
        return $this->json($response, $statusCode);
    }
    
    public function created($data = null, $message = 'Created successfully') {
        return $this->success($data, $message, 201);
    }
    
    public function unauthorized($message = 'Unauthorized') {
        return $this->error($message, 401);
    }
    
    public function forbidden($message = 'Forbidden') {
        return $this->error($message, 403);
    }
    
    public function notFound($message = 'Not found') {
        return $this->error($message, 404);
    }
    
    public function validationError($errors) {
        return $this->error('Validation error', 422, $errors);
    }
}