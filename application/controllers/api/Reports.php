<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->library(['response', 'form_validation', 'rate_limit']);
        $this->load->model([
            'report_model',
            'media_model',
            'comment_model',
            'embedding_model',
            'duplication_model',
        ]);
    }
    
    public function index() {
        $status = $this->input->get('status');
        $filters = [];
        if ($status !== null && $status !== '' && $status !== 'all') {
            $filters['status'] = $status;
        } elseif ($status === null) {
            $filters['status'] = 'active';
        }
        if ($cat = $this->input->get('category_id')) $filters['category_id'] = $cat;
        if ($s = $this->input->get('search')) $filters['search'] = $s;
        
        $page = max(1, $this->input->get('page') ?: 1);
        $limit = min(500, $this->input->get('limit') ?: 20);
        $offset = ($page - 1) * $limit;
        
        $reports = $this->report_model->getAll($limit, $offset, $filters);
        $total = $this->report_model->countAll($filters);
        
        $this->response->success([
            'data' => $reports,
            'pagination' => [
                'current_page' => $page, 'per_page' => $limit,
                'total' => $total, 'total_pages' => ceil($total / $limit)
            ]
        ]);
    }
    
    public function detail($id) {
        $report = $this->report_model->get($id);
        if (!$report) $this->response->notFound('Laporan tidak ditemukan');
        $this->report_model->incrementView($id);
        $report['media'] = $this->media_model->getByReport($id);
        $report['comments'] = $this->comment_model->getByReport($id);
        $this->response->success($report);
    }
    
    public function nearby() {
        $lat = $this->input->get('lat');
        $lng = $this->input->get('lng');
        if (!$lat || !$lng) $this->response->error('Parameter lat dan lng diperlukan', 400);
        $this->response->success($this->report_model->getNearby($lat, $lng, $this->input->get('radius') ?: 5));
    }
    
    public function stats() {
        $this->response->success($this->report_model->getStats());
    }
    
    public function my() {
        $payload = requireAuth();
        $this->response->success($this->report_model->getAll(50, 0, ['user_id' => $payload['user_id']]));
    }
    
    public function create() {
        $payload = requireAuth();
        
        if (!$this->rate_limit->check($payload['user_id'])) {
            $this->response->error('Batas laporan tercapai. Maksimal 10 laporan per jam.', 429);
        }
        
        $this->form_validation->set_rules('category_id', 'Kategori', 'required|numeric');
        $this->form_validation->set_rules('title', 'Judul', 'required|max_length[200]');
        $this->form_validation->set_rules('description', 'Deskripsi', 'required');
        $this->form_validation->set_rules('lat', 'Latitude', 'required|numeric');
        $this->form_validation->set_rules('lng', 'Longitude', 'required|numeric');
        
        if ($this->form_validation->run() == FALSE) {
            $this->response->validationError(strip_tags(validation_errors()));
        }
        
        $data = [
            'user_id' => $payload['user_id'],
            'category_id' => $this->input->post('category_id'),
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'latitude' => $this->input->post('lat'),
            'longitude' => $this->input->post('lng'),
            'address' => $this->input->post('address'),
            'priority' => $this->input->post('priority') ?: 'medium',
            'severity' => $this->input->post('severity') ?: 'moderate',
            'status' => 'pending'
        ];
        
        $reportId = $this->report_model->create($data);
        
        $this->load->library('llm7');
        $existingEmbeddings = $this->embedding_model->getAll();
        $aiResult = $this->llm7->checkDuplicate($data['description'], $existingEmbeddings);
        
        if ($aiResult['success'] && $aiResult['is_duplicate']) {
            $this->report_model->update($reportId, [
                'is_ai_flagged' => true,
                'similarity_score' => $aiResult['similarity_score']
            ]);
            $this->duplication_model->create([
                'report_1_id' => $reportId,
                'report_2_id' => $aiResult['most_similar_id'],
                'similarity_score' => $aiResult['similarity_score'],
                'ai_confidence' => $aiResult['similarity_score']
            ]);
            $this->embedding_model->create([
                'report_id' => $reportId,
                'embedding_vector' => json_encode($aiResult['embedding']),
                'token_usage' => $aiResult['token_usage']
            ]);
        } else {
            $this->report_model->update($reportId, ['status' => 'active']);
            if ($aiResult['success']) {
                $this->embedding_model->create([
                    'report_id' => $reportId,
                    'embedding_vector' => json_encode($aiResult['embedding']),
                    'token_usage' => $aiResult['token_usage']
                ]);
            }
        }
        
        logActivity($payload['user_id'], 'create_report', 'Membuat laporan: ' . $data['title']);
        $this->response->created(['id' => $reportId], 'Laporan berhasil dibuat');
    }
}