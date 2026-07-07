<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AI extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->library(['response', 'llm7']);
        $this->load->model([
            'report_model',
            'embedding_model',
            'duplication_model',
        ]);
    }
    
    public function check_duplicate() {
        requireAdmin();
        
        $this->form_validation->set_rules('report_id', 'ID Laporan', 'required|numeric');
        
        if ($this->form_validation->run() == FALSE) {
            $this->response->validationError(strip_tags(validation_errors()));
        }
        
        $reportId = $this->input->post('report_id');
        $report = $this->report_model->get($reportId);
        
        if (!$report) $this->response->notFound('Laporan tidak ditemukan');
        
        $existingEmbeddings = $this->embedding_model->getAll();
        $result = $this->llm7->checkDuplicate($report['description'], $existingEmbeddings);
        
        if (!$result['success']) {
            $this->response->error('Gagal memproses AI: ' . $result['message']);
        }
        
        if ($result['is_duplicate'] && $result['most_similar_id']) {
            $this->duplication_model->create([
                'report_1_id' => $reportId,
                'report_2_id' => $result['most_similar_id'],
                'similarity_score' => $result['similarity_score'],
                'ai_confidence' => $result['similarity_score']
            ]);
            
            $this->report_model->update($reportId, [
                'is_ai_flagged' => true,
                'similarity_score' => $result['similarity_score']
            ]);
        }
        
        $this->response->success([
            'is_duplicate' => $result['is_duplicate'],
            'similarity_score' => $result['similarity_score'],
            'most_similar_id' => $result['most_similar_id']
        ]);
    }
}