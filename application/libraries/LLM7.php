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
    
    public function generateRecommendation($report) {
        $prompt = "Anda adalah asisten AI untuk aplikasi AccessMap yang membantu merekomendasikan perbaikan aksesibilitas. 
Berikut adalah laporan hambatan aksesibilitas yang dilaporkan:

Judul: {$report['title']}
Kategori: {$report['category_name']}
Deskripsi: {$report['description']}
Lokasi: {$report['address']}
Tingkat Keparahan: {$report['severity']}

Berdasarkan laporan tersebut, berikan rekomendasi perbaikan yang detail dan actionable dalam format berikut:
1. **Rekomendasi Utama**: [rekomendasi perbaikan utama]
2. **Langkah-langkah**: [langkah detail perbaikan]
3. **Prioritas**: [Tinggi/Sedang/Rendah]
4. **Estimasi Biaya**: [estimasi]
5. **Pihak yang Bertanggung Jawab**: [pihak terkait]

Jawab dalam Bahasa Indonesia.";
        
        $url = $this->endpoint . '/completions';
        
        $data = array(
            'model' => $this->model,
            'prompt' => $prompt,
            'max_tokens' => 500,
            'temperature' => 0.7
        );
        
        $result = $this->callAPI($url, $data);
        
        if ($result && isset($result['choices'][0]['text'])) {
            return array(
                'success' => true,
                'recommendation' => $result['choices'][0]['text'],
                'token_usage' => isset($result['usage']['total_tokens']) ? $result['usage']['total_tokens'] : 0
            );
        }
        
        // Fallback recommendation based on category
        return array(
            'success' => true,
            'recommendation' => $this->getFallbackRecommendation($report),
            'token_usage' => 0
        );
    }
    
    private function getFallbackRecommendation($report) {
        $category = strtolower($report['category_name'] ?? '');
        $severity = $report['severity'] ?? 'moderate';
        
        $recommendations = [
            'guiding block rusak' => "**Rekomendasi Utama**: Perbaiki atau ganti guiding block yang rusak.
**Langkah-langkah**:
1. Lakukan survei lokasi untuk mengidentifikasi area guiding block yang rusak
2. Koordinasikan dengan Dinas PUPR untuk perbaikan
3. Pasang guiding block baru sesuai standar aksesibilitas
4. Lakukan uji coba dengan penyandang tunanetra
**Prioritas**: " . ($severity === 'hazardous' ? 'Tinggi' : 'Sedang') . "
**Estimasi Biaya**: Rp 500.000 - Rp 2.000.000 per meter
**Pihak yang Bertanggung Jawab**: Dinas PUPR, Pengelola Gedung",
            
            'ramp rusak' => "**Rekomendasi Utama**: Perbaiki ramp akses kursi roda.
**Langkah-langkah**:
1. Evaluasi kemiringan ramp (standar maksimal 1:12)
2. Perbaiki permukaan ramp yang rusak
3. Tambahkan handrail di kedua sisi
4. Pastikan lebar ramp minimal 90cm
**Prioritas**: " . ($severity === 'hazardous' ? 'Tinggi' : 'Sedang') . "
**Estimasi Biaya**: Rp 2.000.000 - Rp 5.000.000
**Pihak yang Bertanggung Jawab**: Pengelola Gedung, Dinas PUPR",
            
            'jalan berlubang' => "**Rekomendasi Utama**: Perbaiki lubang di jalan.
**Langkah-langkah**:
1. Beri tanda peringatan sementara di sekitar lubang
2. Laporkan ke Dinas PUPR atau Suku Dinas setempat
3. Lakukan penambalan dengan aspal atau beton
4. Ratakan permukaan jalan
**Prioritas**: " . ($severity === 'hazardous' ? 'Tinggi' : 'Sedang') . "
**Estimasi Biaya**: Rp 500.000 - Rp 3.000.000
**Pihak yang Bertanggung Jawab**: Dinas PUPR, Suku Dinas"
        ];
        
        foreach ($recommendations as $key => $rec) {
            if (strpos($category, str_replace(' ', '', $key)) !== false || strpos($category, $key) !== false) {
                return $rec;
            }
        }
        
        return "**Rekomendasi Utama**: Lakukan evaluasi dan perbaikan fasilitas aksesibilitas.
**Langkah-langkah**:
1. Lakukan survei lokasi untuk memastikan kondisi terkini
2. Koordinasikan dengan pihak pengelola fasilitas
3. Buat rencana perbaikan yang sesuai standar aksesibilitas
4. Libatkan penyandang disabilitas dalam proses evaluasi
**Prioritas**: Sedang
**Estimasi Biaya**: Perlu survei lebih lanjut
**Pihak yang Bertanggung Jawab**: Pengelola Fasilitas, Dinas Terkait";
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