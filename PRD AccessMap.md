# Product Requirements Document (PRD)
## AccessMap - Sistem Pemetaan Aksesibilitas Publik Berbasis AI

---

## Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Nama & Branding](#2-nama--branding)
3. [Teknologi yang Digunakan](#3-teknologi-yang-digunakan)
4. [Aktor Sistem](#4-aktor-sistem)
5. [Struktur Database](#5-struktur-database)
6. [Fungsionalitas Sistem](#6-fungsionalitas-sistem)
7. [API Endpoints](#7-api-endpoints)
8. [User Interface & User Experience](#8-user-interface--user-experience)
9. [Alur Sistem](#9-alur-sistem)
10. [Keamanan Sistem](#10-keamanan-sistem)
11. [Rencana Implementasi](#11-rencana-implementasi)
12. [Risiko & Mitigasi](#12-risiko--mitigasi)
13. [Metrik Kesuksesan](#13-metrik-kesuksesan)
14. [Lampiran](#14-lampiran)

---

## 1. Pendahuluan

### 1.1 Latar Belakang

Di Indonesia, terdapat lebih dari 30 juta penyandang disabilitas yang menghadapi tantangan besar dalam mengakses ruang publik akibat infrastruktur yang tidak ramah. Kurangnya informasi real-time tentang kondisi fasilitas publik menyebabkan:

- **Tunanetra** kesulitan bernavigasi karena guiding block yang rusak atau tidak ada
- **Pengguna kursi roda** terhambat oleh ramp yang rusak atau tidak tersedia
- **Penyandang disabilitas lainnya** menghadapi risiko kecelakaan akibat kondisi jalan yang buruk

**AccessMap** hadir sebagai solusi berbasis *crowdsourcing* dan kecerdasan buatan untuk:
1. Memetakan kondisi aksesibilitas ruang publik secara real-time
2. Memberdayakan masyarakat untuk melaporkan hambatan
3. Membantu penyandang disabilitas merencanakan rute yang aman
4. Menyediakan data bagi pengelola fasilitas untuk perbaikan infrastruktur

### 1.2 Visi & Misi

**Visi**:  
Menciptakan ekosistem perkotaan yang inklusif di mana setiap individu, tanpa memandang keterbatasan fisik, dapat bergerak dengan aman dan mandiri.

**Misi**:
- Menyediakan platform pemetaan aksesibilitas yang akurat dan real-time
- Memberdayakan komunitas untuk berpartisipasi dalam pelaporan kondisi fasilitas publik
- Memanfaatkan kecerdasan buatan untuk meningkatkan kualitas dan efisiensi pengelolaan data
- Menjadi jembatan antara masyarakat dan pengelola fasilitas untuk perbaikan infrastruktur

### 1.3 Tujuan

| No | Tujuan | Indikator Keberhasilan |
|:--:|:---|:---|
| 1 | Menyediakan peta interaktif aksesibilitas | Peta dapat diakses 24/7, loading < 3 detik |
| 2 | Memungkinkan pelaporan mudah | Form pelaporan dapat diselesaikan < 2 menit |
| 3 | Deteksi duplikasi dengan AI | Akurasi ≥ 90% |
| 4 | Dashboard analitik untuk pengambil kebijakan | Tersedia grafik dan export data |
| 5 | Tampilan responsif semua perangkat | Mendukung desktop, tablet, dan mobile |

### 1.4 Ruang Lingkup

**Included (Didalam Cakupan)**:
- Pemetaan berbasis Leaflet dengan marker aksesibilitas
- Sistem pelaporan *crowdsourcing*
- Deteksi duplikasi dengan AI (LLM7)
- Dashboard admin dengan sidebar
- Sistem autentikasi dan manajemen pengguna
- Notifikasi real-time
- Tampilan responsif (desktop → mobile)
- Landing page profesional

**Excluded (Diluar Cakupan)**:
- Aplikasi mobile native (hanya web responsif)
- Integrasi dengan sistem pemerintah
- Navigasi GPS real-time (hanya perencanaan rute)
- Pembayaran atau transaksi keuangan

---

## 2. Nama & Branding

| Aspek | Detail |
|:---|:---|
| **Nama Aplikasi** | AccessMap |
| **Tagline** | "Peta Menuju Aksesibilitas yang Setara" |
| **Logo** | Kombinasi ikon peta (pin) dengan simbol aksesibilitas kursi roda dan tongkat tunanetra |
| **Warna Utama** | Biru Tua (`#1A365D`) - Kepercayaan & Profesionalisme |
| **Warna Sekunder** | Hijau Toska (`#2B6CB0`) - Aksesibilitas & Harapan |
| **Warna Aksen** | Oranye (`#ED8936`) - Aksi & Partisipasi |
| **Font Utama** | Inter (Google Fonts) - Modern & Mudah Dibaca |
| **Ikon** | Font Awesome 6 (Professional) |

**Palet Warna**:
```
Primary:     #1A365D  (Biru Tua)
Secondary:   #2B6CB0  (Biru Medium)
Accent:      #ED8936  (Oranye)
Success:     #38A169  (Hijau)
Warning:     #D69E2E  (Kuning)
Danger:      #E53E3E  (Merah)
Background:  #F7FAFC  (Abu Muda)
Text:        #2D3748  (Abu Tua)
```

---

## 3. Teknologi yang Digunakan

### 3.1 Arsitektur Sistem

AccessMap menggunakan arsitektur **Model-View-Controller (MVC)** dengan pendekatan **Single Page Application (SPA)**.

```
┌─────────────────────────────────────────────────────────────────┐
│                        FRONTEND (SPA)                          │
│  ┌───────────────────────────────────────────────────────────┐ │
│  │  HTML5 + CSS3 (Bootstrap 5 / Tailwind CSS)              │ │
│  │  JavaScript (Vanilla JS + Leaflet.js)                   │ │
│  │  Font Awesome 6 (Ikon Profesional)                      │ │
│  │  Axios (HTTP Client)                                    │ │
│  └───────────────────────────────────────────────────────────┘ │
└────────────────────────────┬────────────────────────────────────┘
                             │ REST API (JSON)
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│                        BACKEND (MVC)                           │
│  ┌───────────────────────────────────────────────────────────┐ │
│  │              CODEIGNITER 3 (PHP 7.4+)                    │ │
│  │  ┌─────────────┐  ┌─────────────┐  ┌─────────────────┐  │ │
│  │  │  CONTROLLER │  │    MODEL    │  │   VIEW (JSON)   │  │ │
│  │  │ (REST API)  │  │ (Database)  │  │  (API Response) │  │ │
│  │  └─────────────┘  └─────────────┘  └─────────────────┘  │ │
│  └───────────────────────────────────────────────────────────┘ │
└────────────────────────────┬────────────────────────────────────┘
                             │
          ┌──────────────────┼──────────────────┐
          ▼                  ▼                  ▼
┌─────────────────┐ ┌─────────────────┐ ┌─────────────────┐
│     MYSQL       │ │    LLM7.io      │ │  LEAFLET TILES  │
│   Database      │ │   (AI/LLM)      │ │   (Map Tiles)   │
└─────────────────┘ └─────────────────┘ └─────────────────┘
```

### 3.2 Detail Teknologi

| Layer | Komponen | Teknologi | Versi | Lisensi |
|:---|:---|:---|:---|:---|
| **Backend** | Framework | CodeIgniter 3 | 3.1.13 | MIT |
| | Web Server | XAMPP (Apache) | 8.x | GPL |
| | Database | MySQL | 5.7+ | GPL |
| | REST API | CI3 REST_Controller | - | MIT |
| | Autentikasi | JWT (JSON Web Token) | - | MIT |
| **Frontend** | CSS Framework | Bootstrap 5 / Tailwind CSS | 5.x / 3.x | MIT |
| | Mapping | Leaflet.js | 1.9.x | BSD-2 |
| | Map Plugins | Leaflet.markercluster | 1.5.x | MIT |
| | Icons | Font Awesome 6 | 6.x | CC BY 4.0 |
| | HTTP Client | Axios | 1.x | MIT |
| **AI** | Provider | LLM7.io | - | Commercial |
| | API Key | `ZRzWPnhXTP+JzOdkVhINQafEl6gTfn3nOaV0ZH/yb2J7W1XOGjDt7cDurK1dVrfN/9BvG1S30P+IP07tzjeUXmGniwyBqmi8a0vDlBJdK3YYL/kZ78i11sL15LY63gUymADs1AL2VjstTzu07n4zpA==` | - | - |
| | Model | `fast` (default), `default` (alternatif) | - | - |

### 3.3 Integrasi AI (LLM7)

**Endpoint yang Digunakan**:

| Fungsi | Endpoint | Method |
|:---|:---|:---|
| Generate Embedding | `https://api.llm7.io/v1/embeddings` | POST |
| Text Completion | `https://api.llm7.io/v1/completions` | POST |

**Alur Integrasi AI**:
1. Laporan baru masuk → Backend mengambil teks `deskripsi`
2. Kirim request ke LLM7 dengan API Key (disimpan di server)
3. Terima embedding vector (array float)
4. Simpan ke tabel `ai_embedding` untuk caching
5. Hitung cosine similarity dengan embedding laporan existing
6. Jika similarity > 0.85 → tandai sebagai potensi duplikat
7. Admin memverifikasi dan mengambil keputusan

---

## 4. Aktor Sistem

### 4.1 Identitas Aktor

| # | Aktor | Deskripsi | Peran Utama |
|:--:|:---|:---|:---|
| 1 | **Penyandang Disabilitas** | Pengguna akhir dengan keterbatasan fisik (tunanetra, pengguna kursi roda, tunarungu, dll.) | • Mengakses peta untuk mencari rute aman<br>• Melaporkan hambatan yang ditemui<br>• Melihat riwayat laporan sendiri<br>• Menerima notifikasi status laporan |
| 2 | **Masyarakat Umum** | Relawan atau pengguna umum yang peduli aksesibilitas | • Melaporkan kondisi fasilitas publik<br>• Membantu memperkaya data crowdsourcing<br>• Memberikan komentar pada laporan |
| 3 | **Pengelola Fasilitas** | Pemerintah daerah, Dinas PUPR, pengelola gedung | • Mengakses data laporan untuk perbaikan<br>• Melihat statistik aksesibilitas wilayah<br>• Mendapatkan data untuk perencanaan |
| 4 | **Administrator Sistem** | Pengelola sistem AccessMap | • Memoderasi laporan<br>• Memverifikasi duplikasi AI<br>• Mengelola pengguna (block, delete)<br>• Menganalisis data dashboard<br>• Export data untuk pemangku kepentingan |

### 4.2 Hak Akses & Fitur per Aktor

| Fitur | Disabilitas | Masyarakat | Pengelola | Admin |
|:---|:--:|:--:|:--:|:--:|
| Lihat Peta | ✅ | ✅ | ✅ | ✅ |
| Lihat Detail Laporan | ✅ | ✅ | ✅ | ✅ |
| Buat Laporan | ✅ | ✅ | ❌ | ✅ |
| Edit Laporan Sendiri | ✅ | ✅ | ❌ | ✅ |
| Komentar Laporan | ✅ | ✅ | ✅ | ✅ |
| Lihat Riwayat Sendiri | ✅ | ✅ | ❌ | ✅ |
| Dashboard Statistik | ❌ | ❌ | ✅ | ✅ |
| Verifikasi Duplikasi | ❌ | ❌ | ❌ | ✅ |
| Manajemen Pengguna | ❌ | ❌ | ❌ | ✅ |
| Export Data | ❌ | ❌ | ❌ | ✅ |
| Notifikasi | ✅ | ✅ | ✅ | ✅ |

---

## 5. Struktur Database

### 5.1 Entity Relationship Diagram (ERD)

```
┌─────────────────────────────────────────────────────────────────────────────────────────┐
│                                    DATABASE ACCESSMAP                                   │
└─────────────────────────────────────────────────────────────────────────────────────────┘

┌──────────────┐     ┌──────────────┐     ┌──────────────┐     ┌──────────────┐
│    USERS     │     │   REPORTS    │     │   MEDIA      │     │   CATEGORIES │
├──────────────┤     ├──────────────┤     ├──────────────┤     ├──────────────┤
│ id (PK)      │◄────│ user_id (FK) │     │ id (PK)      │     │ id (PK)      │
│ name         │     │ category_id  │─────│ report_id(FK)│     │ name         │
│ email        │     │ title        │     │ file_path    │     │ icon         │
│ password     │     │ description  │     │ file_type    │     │ color        │
│ phone        │     │ location     │     │ file_size    │     │ for_disable  │
│ role         │     │ address      │     │ is_primary   │     │ is_active    │
│ disability   │     │ status       │     │ uploaded_at  │     │ created_at   │
│ is_verified  │     │ priority     │     └──────────────┘     └──────────────┘
│ is_active    │     │ severity     │
│ created_at   │     │ similarity   │     ┌──────────────┐     ┌──────────────┐
│ updated_at   │     │ merged_with  │     │  COMMENTS    │     │ REPORT_HIST  │
│ last_login   │     │ is_ai_flagged│     ├──────────────┤     ├──────────────┤
└──────────────┘     │ view_count   │     │ id (PK)      │     │ id (PK)      │
        │             │ admin_notes  │     │ report_id(FK)│     │ report_id(FK)│
        │             │ created_at   │     │ user_id (FK) │     │ user_id (FK) │
        │             │ updated_at   │     │ parent_id    │     │ old_status   │
        │             └──────┬───────┘     │ content      │     │ new_status   │
        │                    │             │ is_internal  │     │ notes        │
        │                    │             │ created_at   │     │ ip_address   │
        │                    │             └──────────────┘     │ created_at   │
        │                    │                                  └──────────────┘
        │                    │
        │                    │     ┌──────────────┐     ┌──────────────┐
        │                    │     │DUPLICATION   │     │ AI_EMBEDDING │
        │                    │     ├──────────────┤     ├──────────────┤
        │                    │     │ id (PK)      │     │ id (PK)      │
        │                    │     │ report_1(FK) │     │ report_id(FK)│
        │                    │     │ report_2(FK) │     │ embedding    │
        │                    │     │ similarity   │     │ model_used   │
        │                    │     │ admin_id(FK) │     │ token_usage  │
        │                    │     │ decision     │     │ created_at   │
        │                    │     │ notes        │     └──────────────┘
        │                    │     │ ai_confidence│
        │                    │     │ created_at   │
        │                    │     │ decided_at   │
        │                    │     └──────────────┘
        │                    │
        │                    │     ┌──────────────┐     ┌──────────────┐
        │                    │     │NOTIFICATION  │     │USER_SESSIONS │
        │                    │     ├──────────────┤     ├──────────────┤
        │                    │     │ id (PK)      │     │ id (PK)      │
        │                    │     │ user_id(FK)  │     │ user_id(FK)  │
        │                    │     │ type         │     │ token        │
        │                    │     │ title        │     │ ip_address   │
        │                    │     │ message      │     │ user_agent   │
        │                    │     │ link         │     │ is_active    │
        │                    │     │ is_read      │     │ last_activity│
        │                    │     │ read_at      │     │ created_at   │
        │                    │     │ created_at   │     │ expired_at   │
        │                    │     └──────────────┘     └──────────────┘
        │
        ├────────────────────┐
        │                    │
        ▼                    ▼
┌──────────────┐     ┌──────────────┐     ┌──────────────┐
│USER_PROFILES │     │USER_ACTIVITY │     │   SETTINGS   │
├──────────────┤     ├──────────────┤     ├──────────────┤
│ id (PK)      │     │ id (PK)      │     │ id (PK)      │
│ user_id(FK)  │     │ user_id(FK)  │     │ setting_key  │
│ avatar       │     │ activity_type│     │ setting_value│
│ bio          │     │ description  │     │ setting_group│
│ address      │     │ ip_address   │     │ is_public    │
│ city         │     │ metadata     │     │ description  │
│ province     │     │ created_at   │     │ updated_at   │
│ postal_code  │     └──────────────┘     └──────────────┘
│ updated_at   │
└──────────────┘
```

### 5.2 Skema SQL Lengkap

```sql
-- ================================================================
-- TABEL 1: USERS (Manajemen Pengguna)
-- ================================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NULL,
    role ENUM('user', 'admin', 'manager', 'superadmin') DEFAULT 'user',
    disability_type VARCHAR(50) NULL,
    is_verified BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    remember_token VARCHAR(100) NULL,
    INDEX idx_role (role),
    INDEX idx_email (email),
    INDEX idx_active (is_active)
);

-- ================================================================
-- TABEL 2: USER_PROFILES (Profil Lengkap Pengguna)
-- ================================================================
CREATE TABLE user_profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    avatar VARCHAR(255) NULL,
    bio TEXT NULL,
    address TEXT NULL,
    city VARCHAR(100) NULL,
    province VARCHAR(100) NULL,
    postal_code VARCHAR(10) NULL,
    phone_verified BOOLEAN DEFAULT FALSE,
    email_verified BOOLEAN DEFAULT FALSE,
    emergency_contact VARCHAR(20) NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_city (city),
    INDEX idx_province (province)
);

-- ================================================================
-- TABEL 3: CATEGORIES (Master Kategori Hambatan)
-- ================================================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    icon VARCHAR(50) NOT NULL,
    color VARCHAR(7) NOT NULL,
    description TEXT NULL,
    for_disability VARCHAR(50) NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_disability (for_disability)
);

-- ================================================================
-- TABEL 4: REPORTS (Laporan Utama)
-- ================================================================
CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    location POINT NOT NULL,
    address TEXT NULL,
    status ENUM('pending', 'active', 'investigating', 'duplicate', 'rejected', 'resolved', 'archived') DEFAULT 'pending',
    priority ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
    severity ENUM('minor', 'moderate', 'severe', 'hazardous') DEFAULT 'moderate',
    similarity_score FLOAT NULL,
    merged_with INT NULL,
    is_ai_flagged BOOLEAN DEFAULT FALSE,
    view_count INT DEFAULT 0,
    report_count INT DEFAULT 1,
    admin_notes TEXT NULL,
    resolved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (merged_with) REFERENCES reports(id) ON DELETE SET NULL,
    SPATIAL INDEX idx_location (location),
    INDEX idx_status (status),
    INDEX idx_category (category_id),
    INDEX idx_priority (priority),
    INDEX idx_created (created_at),
    INDEX idx_ai_flagged (is_ai_flagged)
);

-- ================================================================
-- TABEL 5: MEDIA (Foto & Lampiran)
-- ================================================================
CREATE TABLE media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_type VARCHAR(50) NOT NULL,
    file_size INT NOT NULL,
    is_primary BOOLEAN DEFAULT FALSE,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE,
    INDEX idx_report (report_id),
    INDEX idx_primary (is_primary)
);

-- ================================================================
-- TABEL 6: COMMENTS (Diskusi & Update Laporan)
-- ================================================================
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT NOT NULL,
    user_id INT NOT NULL,
    parent_id INT NULL,
    content TEXT NOT NULL,
    is_internal BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES comments(id) ON DELETE CASCADE,
    INDEX idx_report (report_id),
    INDEX idx_parent (parent_id)
);

-- ================================================================
-- TABEL 7: REPORT_HISTORY (Log Perubahan Status Laporan)
-- ================================================================
CREATE TABLE report_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT NOT NULL,
    user_id INT NOT NULL,
    old_status VARCHAR(20) NULL,
    new_status VARCHAR(20) NOT NULL,
    notes TEXT NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_report (report_id),
    INDEX idx_created (created_at),
    INDEX idx_new_status (new_status)
);

-- ================================================================
-- TABEL 8: DUPLICATION_LOG (Log Deteksi Duplikasi AI)
-- ================================================================
CREATE TABLE duplication_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_1_id INT NOT NULL,
    report_2_id INT NOT NULL,
    similarity_score FLOAT NOT NULL,
    admin_id INT NULL,
    decision ENUM('merge', 'reject', 'keep_both', 'mark_duplicate', 'pending') DEFAULT 'pending',
    notes TEXT NULL,
    ai_confidence FLOAT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    decided_at TIMESTAMP NULL,
    FOREIGN KEY (report_1_id) REFERENCES reports(id) ON DELETE CASCADE,
    FOREIGN KEY (report_2_id) REFERENCES reports(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_reports (report_1_id, report_2_id),
    INDEX idx_decision (decision),
    INDEX idx_score (similarity_score)
);

-- ================================================================
-- TABEL 9: AI_EMBEDDING (Cache Vektor Embedding dari LLM7)
-- ================================================================
CREATE TABLE ai_embedding (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT NOT NULL UNIQUE,
    embedding_vector TEXT NOT NULL,
    model_used VARCHAR(50) DEFAULT 'fast',
    token_usage INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE,
    INDEX idx_model (model_used)
);

-- ================================================================
-- TABEL 10: NOTIFICATIONS (Notifikasi Pengguna)
-- ================================================================
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('report_update', 'comment', 'duplicate_alert', 'status_change', 'system', 'promotion') NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    link VARCHAR(255) NULL,
    is_read BOOLEAN DEFAULT FALSE,
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_read (user_id, is_read),
    INDEX idx_created (created_at)
);

-- ================================================================
-- TABEL 11: USER_SESSIONS (Manajemen Sesi Login)
-- ================================================================
CREATE TABLE user_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expired_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_token (token),
    INDEX idx_user_active (user_id, is_active)
);

-- ================================================================
-- TABEL 12: USER_ACTIVITY (Log Aktivitas Pengguna)
-- ================================================================
CREATE TABLE user_activity (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    activity_type ENUM('login', 'logout', 'create_report', 'update_report', 'delete_report', 'comment', 'view_report', 'admin_action') NOT NULL,
    description TEXT NULL,
    ip_address VARCHAR(45) NULL,
    metadata JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_type (activity_type),
    INDEX idx_created (created_at)
);

-- ================================================================
-- TABEL 13: SETTINGS (Konfigurasi Sistem)
-- ================================================================
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT NOT NULL,
    setting_group VARCHAR(50) DEFAULT 'general',
    is_public BOOLEAN DEFAULT FALSE,
    description TEXT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key),
    INDEX idx_group (setting_group)
);

-- ================================================================
-- DATA SEEDER: KATEGORI DEFAULT
-- ================================================================
INSERT INTO categories (name, icon, color, for_disability, description) VALUES
('Guiding Block Rusak', 'fa-arrow-trend-up', '#E74C3C', 'tunanetra', 'Guiding block yang rusak, hilang, atau tidak sesuai standar'),
('Ramp Rusak', 'fa-stairs', '#E67E22', 'kursi_roda', 'Jalur landai yang rusak, terlalu curam, atau tidak ada'),
('Jalan Berlubang', 'fa-circle-exclamation', '#F1C40F', 'all', 'Lubang di jalan yang membahayakan pengguna kursi roda atau tunanetra'),
('Trotoar Tidak Rata', 'fa-road', '#3498DB', 'kursi_roda', 'Trotoar yang tidak rata atau memiliki hambatan'),
('Tidak Ada Alternatif Tangga', 'fa-arrow-up-right-from-square', '#9B59B6', 'kursi_roda', 'Lokasi yang hanya bisa diakses melalui tangga tanpa ramp/lift'),
('Pencahayaan Buruk', 'fa-lightbulb', '#F39C12', 'tunanetra', 'Area dengan pencahayaan minim yang membahayakan tunanetra'),
('Marka Jalan Pudar', 'fa-paint-roller', '#2ECC71', 'tunanetra', 'Marka jalan yang pudar atau tidak terlihat'),
('Halte Tidak Ramah', 'fa-bus', '#E74C3C', 'kursi_roda', 'Halte tanpa akses kursi roda atau guiding block'),
('Lift Rusak', 'fa-elevator', '#C0392B', 'kursi_roda', 'Lift yang tidak berfungsi atau tidak ada');

-- ================================================================
-- DATA SEEDER: SETTINGS DEFAULT
-- ================================================================
INSERT INTO settings (setting_key, setting_value, setting_group, description) VALUES
('app_name', 'AccessMap', 'general', 'Nama aplikasi'),
('app_version', '1.0.0', 'general', 'Versi aplikasi'),
('ai_threshold', '0.85', 'ai', 'Threshold kemiripan untuk deteksi duplikasi'),
('ai_model', 'fast', 'ai', 'Model LLM yang digunakan'),
('max_file_size', '5242880', 'media', 'Maksimal ukuran file upload (5MB)'),
('allowed_file_types', 'image/jpeg,image/png,image/webp', 'media', 'Tipe file yang diperbolehkan'),
('report_limit_per_hour', '10', 'security', 'Batas laporan per jam per pengguna');
```

### 5.3 Relasi Antar Tabel

| Tabel Utama | Tabel Relasi | Relasi | Deskripsi |
|:---|:---|:---:|:---|
| `users` | `user_profiles` | 1:1 | Setiap user memiliki satu profil |
| `users` | `user_sessions` | 1:N | Satu user bisa memiliki banyak sesi login |
| `users` | `user_activity` | 1:N | Log aktivitas setiap user |
| `users` | `reports` | 1:N | Satu user bisa membuat banyak laporan |
| `users` | `comments` | 1:N | Satu user bisa banyak komentar |
| `users` | `notifications` | 1:N | Satu user bisa banyak notifikasi |
| `categories` | `reports` | 1:N | Satu kategori bisa dipakai banyak laporan |
| `reports` | `media` | 1:N | Satu laporan bisa memiliki banyak foto |
| `reports` | `comments` | 1:N | Satu laporan bisa banyak komentar |
| `reports` | `report_history` | 1:N | Satu laporan memiliki riwayat perubahan status |
| `reports` | `ai_embedding` | 1:1 | Satu laporan memiliki satu embedding vector |
| `reports` | `duplication_log` | 1:N | Satu laporan bisa terlibat dalam banyak deteksi duplikasi |

---

## 6. Fungsionalitas Sistem

### 6.1 Modul Landing Page

**Tujuan**: Memberikan kesan pertama yang profesional dan menjelaskan value proposition AccessMap.

**Komponen Landing Page**:

| Komponen | Deskripsi |
|:---|:---|
| **Header/Navbar** | Logo AccessMap, menu (Beranda, Fitur, Tentang, Kontak), tombol Login/Daftar |
| **Hero Section** | Judul besar, tagline, CTA "Lihat Peta" dan "Laporkan Sekarang" |
| **Fitur Unggulan** | 3-4 kartu fitur dengan ikon profesional (Peta Interaktif, Pelaporan Mudah, AI Deteksi, Data untuk Kebijakan) |
| **Statistik** | Jumlah laporan, pengguna, wilayah tercakup (counter) |
| **Testimoni** | Kutipan dari pengguna (placeholder) |
| **Footer** | Link penting, sosial media, copyright |

**Desain Landing Page**:
```
┌─────────────────────────────────────────────────────────────────────┐
│ [Logo] AccessMap     Beranda  Fitur  Tentang  Kontak  [Login] [Daftar] │
├─────────────────────────────────────────────────────────────────────┤
│                                                                     │
│          🌍 Peta Menuju Aksesibilitas yang Setara                   │
│                                                                     │
│    Laporkan hambatan aksesibilitas di ruang publik dan bantu       │
│    penyandang disabilitas bergerak dengan aman.                    │
│                                                                     │
│         [  Lihat Peta  ]  [  Laporkan Sekarang  ]                 │
│                                                                     │
├─────────────────────────────────────────────────────────────────────┤
│                                                                     │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐            │
│  │   Peta Real-  │  │  Pelaporan   │  │  AI Deteksi  │            │
│  │     Time      │  │   Mudah      │  │  Duplikasi   │            │
│  │  Lihat kondisi │  │  Laporkan    │  │  Sistem cerdas│            │
│  │  terkini      │  │  dalam 2 menit│  │  cegah data  │            │
│  │               │  │              │  │  ganda       │            │
│  └──────────────┘  └──────────────┘  └──────────────┘            │
│                                                                     │
├─────────────────────────────────────────────────────────────────────┤
│                                                                     │
│   📊 1.234 Laporan   👥 567 Pengguna   🏙️ 12 Kota                 │
│                                                                     │
├─────────────────────────────────────────────────────────────────────┤
│                                                                     │
│   "AccessMap membantu saya menemukan rute aman ke kantor"          │
│   — Andi, Pengguna Kursi Roda                                      │
│                                                                     │
├─────────────────────────────────────────────────────────────────────┤
│  © 2026 AccessMap  |  Tentang  |  Kebijakan Privasi  |  Kontak    │
└─────────────────────────────────────────────────────────────────────┘
```

### 6.2 Modul Autentikasi

| Fitur | Deskripsi |
|:---|:---|
| **Registrasi** | Form: Nama, Email, Password, Konfirmasi Password, Role (user/manager), Disability Type (opsional) |
| **Login** | Form: Email, Password, Remember Me |
| **Lupa Password** | Reset password via email |
| **Verifikasi Email** | Kirim link verifikasi setelah registrasi |
| **Logout** | Hapus session dan redirect ke landing page |

### 6.3 Modul Dashboard (dengan Sidebar)

**Layout Dashboard**:
```
┌─────────────────────────────────────────────────────────────────────┐
│ ☰ AccessMap                         🔍 Cari...  👤 John Doe  🔔 │
├──────────┬──────────────────────────────────────────────────────────┤
│ 📊       │                                                         │
│ Dashboard│   ┌───────────────────────────────────────────────────┐ │
│ 📍 Peta  │   │   Selamat Datang Kembali, John!                  │ │
│ 📝 Lapor │   │   Ringkasan Aktivitas Anda:                      │ │
│ 📋 History│  │   ┌──────────┐  ┌──────────┐  ┌──────────┐    │ │
│ ⚙️ Settings│  │   │ 12       │  │  5       │  │  3       │    │ │
│ ──────────│  │   │ Laporan  │  │ Aktif    │  │ Selesai  │    │ │
│ 📈 Admin  │  │   └──────────┘  └──────────┘  └──────────┘    │ │
│   ├ Verif │  │                                                   │ │
│   ├ Reports│  │   Laporan Terbaru:                               │ │
│   ├ Users │  │   ┌──────────────────────────────────────────┐   │ │
│   └ Stats │  │   │ 1. Guiding block rusak - Jl. Sudirman   │   │ │
│ 🚪 Logout│  │   │ 2. Ramp tidak tersedia - Stasiun...      │   │ │
│          │  │   └──────────────────────────────────────────┘   │ │
│          │  │                                                   │ │
│          │  │   [  Lihat Semua Laporan  ]                       │ │
│          │  └───────────────────────────────────────────────────┘ │
├──────────┴──────────────────────────────────────────────────────────┤
└─────────────────────────────────────────────────────────────────────┘
```

**Menu Sidebar**:

| Menu | Ikon | Deskripsi |
|:---|:---|:---|
| Dashboard | `fa-chart-pie` | Ringkasan aktivitas dan statistik pribadi |
| Peta Aksesibilitas | `fa-map` | Peta interaktif dengan marker laporan |
| Laporkan | `fa-flag` | Form untuk membuat laporan baru |
| Riwayat Saya | `fa-clock-rotate-left` | Daftar laporan yang dibuat user |
| Pengaturan | `fa-user-gear` | Profil dan pengaturan akun |
| **Admin Menu** | | |
| Verifikasi Duplikasi | `fa-code-branch` | Antrean laporan yang perlu diverifikasi |
| Kelola Laporan | `fa-list-check` | Semua laporan (filter & bulk action) |
| Kelola Pengguna | `fa-users` | Manajemen pengguna |
| Statistik & Analitik | `fa-chart-line` | Dashboard analitik untuk pengambil kebijakan |
| Logout | `fa-right-from-bracket` | Keluar dari sistem |

### 6.4 Modul Peta Aksesibilitas

**Fitur**:
- Peta interaktif berbasis Leaflet dengan tile layer OpenStreetMap
- Marker dengan warna dan ikon berdasarkan kategori:
  - 🔴 Guiding Block Rusak
  - 🟠 Ramp Rusak
  - 🟡 Jalan Berlubang
  - 🔵 Trotoar Tidak Rata
  - 🟣 Tidak Ada Alternatif Tangga
  - 🟢 Pencahayaan Buruk
- **Clustering**: Marker dikelompokkan untuk area padat
- **Filter**: Berdasarkan kategori, status, dan radius
- **Geolocation**: Menampilkan posisi pengguna
- **Popup Detail**: Saat marker diklik, tampilkan:
  - Judul laporan
  - Kategori & status
  - Deskripsi singkat
  - Foto (jika ada)
  - Tanggal laporan
  - Tombol "Lihat Detail"

**Filter Panel**:
```
┌─────────────────────────────────────┐
│ 🔍 Filter Peta                      │
│ ─────────────────────────────────── │
│ Kategori: [▼ Semua Kategori]        │
│ Status:   [▼ Aktif]                 │
│ Radius:   [=====o=====] 5 km        │
│                                     │
│ [  Terapkan Filter  ] [  Reset  ]   │
└─────────────────────────────────────┘
```

### 6.5 Modul Pelaporan

**Form Pelaporan**:

| Field | Tipe | Wajib | Keterangan |
|:---|:---|:---:|:---|
| Judul Laporan | Text | ✅ | Max 200 karakter |
| Kategori | Dropdown | ✅ | Pilih dari kategori yang tersedia |
| Jenis Hambatan | Dropdown | ✅ | Detail spesifik hambatan |
| Deskripsi | Textarea | ✅ | Penjelasan detail kondisi |
| Lokasi | Map Picker | ✅ | Klik di peta atau gunakan GPS |
| Alamat | Text | ❌ | Alamat lengkap (auto-fill dari lokasi) |
| Foto | Upload | ❌ | Max 5MB, format JPG/PNG/WEBP |
| Tingkat Keparahan | Radio | ❌ | Ringan / Sedang / Berat / Berbahaya |

**Preview Sebelum Kirim**:
- Menampilkan ringkasan laporan
- Preview foto yang diupload
- Konfirmasi lokasi di peta

### 6.6 Modul AI Deteksi Duplikasi

**Alur Kerja**:

```
┌──────────────────┐
│  Laporan Masuk   │
└────────┬─────────┘
         ▼
┌──────────────────┐
│  Ekstrak Teks    │
│  (Deskripsi)     │
└────────┬─────────┘
         ▼
┌──────────────────┐
│  Kirim ke LLM7   │
│  (Embedding)     │
└────────┬─────────┘
         ▼
┌──────────────────┐
│  Simpan ke       │
│  ai_embedding    │
└────────┬─────────┘
         ▼
┌──────────────────────────────────┐
│  Bandingkan dengan laporan       │
│  existing (cosine similarity)    │
└────────┬─────────────────────────┘
         ▼
         ├── Similarity > 0.85 ──▶ Tandai "Potensi Duplikat"
         │                        Masuk antrean admin
         │
         └── Similarity ≤ 0.85 ──▶ Status "Active"
                                  Tampil di peta
```

**Threshold Konfigurasi**:
- Default: 0.85 (dapat diubah di tabel `settings`)
- Model: `fast` (default) atau `default` (lebih akurat)

### 6.7 Modul Admin Dashboard

**Fitur Admin**:

| Menu | Deskripsi |
|:---|:---|
| **Verifikasi Duplikasi** | Daftar laporan yang di-flag AI sebagai potensi duplikat. Tampilan side-by-side untuk membandingkan dua laporan. Tombol keputusan: Merge, Tolak, Biarkan, Tandai Duplikat |
| **Kelola Laporan** | Tabel semua laporan dengan filter (status, kategori, tanggal). Bulk action (ubah status, hapus) |
| **Kelola Pengguna** | Daftar pengguna, filter role, blokir/aktifkan, hapus |
| **Statistik & Analitik** | Grafik tren laporan, peta panas, distribusi kategori, laporan per wilayah |
| **Export Data** | Export ke CSV/Excel untuk pelaporan ke pemangku kepentingan |

**Dashboard Admin - Statistik**:
```
┌─────────────────────────────────────────────────────────────────────┐
│ 📊 Dashboard Admin                                                 │
├─────────────────────────────────────────────────────────────────────┤
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐        │
│  │  1.234   │  │   567    │  │   89     │  │  45      │        │
│  │ Total    │  │ Active   │  │ Pending  │  │ Resolved │        │
│  │ Laporan  │  │ Laporan  │  │ Verifikasi│  │ Bulan ini│        │
│  └──────────┘  └──────────┘  └──────────┘  └──────────┘        │
│                                                                     │
│  ┌─────────────────────────────────────────────────────────────┐  │
│  │  Tren Laporan per Minggu                                    │  │
│  │  ████████████████████████████████████████████████████████ │  │
│  │  ████████████████████████████████████████████████████████ │  │
│  │  ████████████████████████████████████████████████████████ │  │
│  │  ████████████████████████████████████████████████████████ │  │
│  └─────────────────────────────────────────────────────────────┘  │
│                                                                     │
│  ┌─────────────────────────┐  ┌─────────────────────────┐        │
│  │  Distribusi Kategori    │  │  Laporan per Wilayah    │        │
│  │  🟥 Guiding Block 34%   │  │  Jakarta    : 234      │        │
│  │  🟧 Ramp Rusak   25%   │  │  Bandung    : 89       │        │
│  │  🟨 Jalan Berlubang 20%│  │  Surabaya   : 76       │        │
│  │  🟦 Lainnya      21%   │  │  Lainnya    : 56       │        │
│  └─────────────────────────┘  └─────────────────────────┘        │
│                                                                     │
│  [  Export Data (CSV/Excel)  ]                                    │
└─────────────────────────────────────────────────────────────────────┘
```

### 6.8 Modul Notifikasi

| Fitur | Deskripsi |
|:---|:---|
| **In-App Notification** | Notifikasi muncul di pojok kanan atas saat login |
| **Jenis Notifikasi** | Status laporan berubah, komentar baru, duplikasi terdeteksi, pengumuman sistem |
| **Read/Unread** | Tandai sudah dibaca, counter notifikasi belum dibaca |
| **Email Notifikasi** | (Opsional) Kirim email untuk notifikasi penting |

---

## 7. API Endpoints

### 7.1 Endpoint Autentikasi

| Method | Endpoint | Deskripsi | Auth |
|:---:|:---|:---|:---:|
| POST | `/api/auth/register` | Registrasi pengguna baru | ❌ |
| POST | `/api/auth/login` | Login → JWT token | ❌ |
| POST | `/api/auth/logout` | Logout (revoke token) | ✅ |
| POST | `/api/auth/refresh` | Refresh JWT token | ✅ |
| POST | `/api/auth/forgot-password` | Kirim link reset password | ❌ |
| POST | `/api/auth/reset-password` | Reset password dengan token | ❌ |
| GET | `/api/auth/me` | Profil pengguna saat ini | ✅ |
| PUT | `/api/auth/me` | Update profil pengguna | ✅ |

### 7.2 Endpoint Laporan

| Method | Endpoint | Deskripsi | Auth |
|:---:|:---|:---|:---:|
| GET | `/api/reports` | Dapatkan semua laporan (dengan filter) | ❌ |
| GET | `/api/reports/{id}` | Detail laporan | ❌ |
| POST | `/api/reports` | Buat laporan baru | ✅ |
| PUT | `/api/reports/{id}` | Update laporan | ✅ (pemilik/admin) |
| DELETE | `/api/reports/{id}` | Hapus laporan | ✅ (admin) |
| GET | `/api/reports/nearby` | Laporan dalam radius lokasi | ❌ |
| GET | `/api/reports/stats` | Statistik laporan | ❌ |
| GET | `/api/reports/my` | Laporan milik pengguna sendiri | ✅ |

### 7.3 Endpoint AI & Admin

| Method | Endpoint | Deskripsi | Auth |
|:---:|:---|:---|:---:|
| POST | `/api/ai/check-duplicate` | Deteksi duplikasi laporan | ✅ (admin) |
| POST | `/api/admin/verify-duplicate` | Verifikasi duplikasi | ✅ (admin) |
| GET | `/api/admin/dashboard` | Data dashboard admin | ✅ (admin) |
| GET | `/api/admin/reports` | Semua laporan (admin view) | ✅ (admin) |
| PUT | `/api/admin/reports/{id}/status` | Update status laporan | ✅ (admin) |
| GET | `/api/admin/users` | Daftar pengguna | ✅ (admin) |
| PUT | `/api/admin/users/{id}` | Update/block pengguna | ✅ (admin) |
| GET | `/api/admin/export` | Export data laporan | ✅ (admin) |

### 7.4 Contoh Request & Response

**POST /api/auth/login**
```json
// Request
{
    "email": "john@example.com",
    "password": "password123"
}

// Response (Success - 200)
{
    "success": true,
    "data": {
        "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "role": "user",
            "disability_type": "kursi_roda"
        }
    },
    "message": "Login berhasil"
}

// Response (Error - 401)
{
    "success": false,
    "message": "Email atau password salah"
}
```

**POST /api/reports**
```json
// Request
{
    "category_id": 1,
    "title": "Guiding block rusak di depan Stasiun Sudirman",
    "description": "Guiding block terlepas dan bolong, sangat berbahaya bagi tunanetra. Lokasi di pintu keluar timur stasiun.",
    "lat": -6.2088,
    "lng": 106.8456,
    "address": "Jl. Jenderal Sudirman, Jakarta Pusat",
    "priority": "high",
    "severity": "severe"
}

// Response (Success - 201)
{
    "success": true,
    "data": {
        "id": 123,
        "status": "active",
        "is_ai_flagged": true,
        "similarity_score": 0.92,
        "duplicate_with": 98,
        "created_at": "2026-07-05 14:30:00"
    },
    "message": "Laporan berhasil dibuat"
}
```

---

## 8. User Interface & User Experience

### 8.1 Prinsip Desain

| Prinsip | Implementasi |
|:---|:---|
| **Profesional** | Palet warna kalem, tipografi modern, spacing yang konsisten |
| **Aksesibel** | Kontras warna cukup, ukuran font minimal 16px, ARIA labels |
| **Responsif** | Mendukung desktop, tablet, dan mobile (breakpoints: 640px, 768px, 1024px) |
| **Intuitif** | Navigasi jelas, feedback visual untuk setiap aksi |
| **Cepat** | Optimasi loading, lazy loading gambar, caching |

### 8.2 Komponen UI

**Tombol**:
```
[  Primary Button  ]  → Warna aksen (#ED8936), untuk CTA utama
[  Secondary Button ]  → Outline, untuk aksi sekunder
[  Danger Button   ]  → Warna merah, untuk delete/hapus
```

**Kartu Laporan**:
```
┌─────────────────────────────────────────────────────────┐
│  🟥 [Kategori]  Guiding Block Rusak           🔴 High  │
│  📍 Jl. Sudirman No. 123, Jakarta Pusat                │
│  📝 Guiding block terlepas dan bolong...               │
│  👤 Dilaporkan oleh John Doe • 2 jam lalu             │
│  📷 [Foto]  💬 5 komentar  👁️ 124 dilihat             │
│  [  Lihat Detail  ]                                    │
└─────────────────────────────────────────────────────────┘
```

**Formulir**:
```
┌─────────────────────────────────────────────────────────┐
│  Judul Laporan *                                        │
│  ┌─────────────────────────────────────────────────────┐│
│  │  _________________________________________________ ││
│  └─────────────────────────────────────────────────────┘│
│                                                         │
│  Kategori *                    Jenis Hambatan *        │
│  ┌──────────────┐             ┌──────────────────────┐│
│  │  ▼ Pilih...  │             │  ▼ Pilih...          ││
│  └──────────────┘             └──────────────────────┘│
│                                                         │
│  Deskripsi *                                           │
│  ┌─────────────────────────────────────────────────────┐│
│  │                                                    ││
│  │                                                    ││
│  └─────────────────────────────────────────────────────┘│
│                                                         │
│  Lokasi *                  [📍 Gunakan Lokasi Saya]    │
│  ┌─────────────────────────────────────────────────────┐│
│  │  [         PETA INTERAKTIF (Leaflet)            ]  ││
│  │  [           Klik untuk pilih lokasi            ]  ││
│  └─────────────────────────────────────────────────────┘│
│                                                         │
│  [ 📷 Upload Foto ]  (Max 5MB, JPG/PNG/WEBP)          │
│                                                         │
│  [      Kirim Laporan      ]                           │
└─────────────────────────────────────────────────────────┘
```

### 8.3 Responsivitas

| Perangkat | Layout | Perubahan |
|:---|:---|:---|
| **Desktop (≥1024px)** | Sidebar penuh di kiri, konten di kanan | Grid multi-kolom, marker peta ukuran normal |
| **Tablet (768-1024px)** | Sidebar collapsed (icon saja), konten penuh | Grid 2 kolom, marker peta lebih kecil |
| **Mobile (<768px)** | Sidebar → drawer (toggle), konten penuh | Grid 1 kolom, form vertikal, marker peta diperbesar |

**Mobile Sidebar (Drawer)**:
```
┌──────────────────┐
│ ☰ AccessMap      │ ← Navbar
├──────────────────┤
│                   │
│   📊 Dashboard   │ ← Slide from left
│   📍 Peta        │
│   📝 Lapor       │
│   📋 Riwayat     │
│   ⚙️ Pengaturan   │
│   ─────────────  │
│   🚪 Logout      │
│                   │
└──────────────────┘
```

---

## 9. Alur Sistem

### 9.1 Alur Pelaporan dengan Deteksi AI

```
┌──────────┐     ┌──────────────┐     ┌────────────┐     ┌────────────┐
│  USER    │────▶│   FRONTEND   │────▶│  BACKEND   │────▶│    DB      │
│ (Browser)│     │   (HTML+JS)  │     │ (CI3+AI)   │     │  (MySQL)   │
└──────────┘     └──────────────┘     └─────┬──────┘     └─────┬──────┘
                                             │                  │
     1. Submit laporan                       │                  │
     ───────────────────────────────────────▶│                  │
                                             │ 2. Validasi &   │
                                             │    Simpan DB    │
                                             │────────────────▶│
                                             │                  │
                                             │ 3. Kirim teks   │
                                             │    ke LLM7.io   │
                                             │────────────────▶│
                                             │                  │
                                             │ 4. Embedding    │
                                             │    Vector       │
                                             │◀────────────────│
                                             │                  │
                                             │ 5. Simpan ke    │
                                             │    ai_embedding │
                                             │────────────────▶│
                                             │                  │
                                             │ 6. Hitung       │
                                             │    similarity   │
                                             │    dengan       │
                                             │    existing     │
                                             │                  │
                                             │ 7. Jika >0.85,  │
                                             │    flag sebagai │
                                             │    duplikat     │
                                             │                  │
     8. Response +                          │                  │
     notifikasi ke user ◀───────────────────│                  │
     "Laporan sedang diverifikasi"           │                  │
                                             │                  │
┌──────────┐     ┌──────────────┐     ┌─────┴──────┐     ┌─────┴──────┐
│  ADMIN   │────▶│   BACKEND    │────▶│    DB      │     │    AI      │
└──────────┘     └──────────────┘     └────────────┘     └────────────┘
                                             
     9. Admin login ke                      
     dashboard, lihat antrean               
     verifikasi ───────────────────────────▶│
                                             │
     10. Tampilkan perbandingan              
     laporan (side-by-side)                 │
     ◀──────────────────────────────────────│
                                             │
     11. Admin pilih keputusan:              
     Merge / Tolak / Biarkan / Duplikat     │
     ───────────────────────────────────────▶│
                                             │ 12. Update status
                                             │ & log duplikasi
                                             │─────────────────▶│
                                             │                  │
     13. Notifikasi ke user ◀────────────────│                  │
     "Laporan Anda telah digabung"           │                  │
```

### 9.2 Alur Pengguna Mengakses Peta

```
┌──────────┐     ┌──────────────┐     ┌────────────┐     ┌────────────┐
│  USER    │────▶│   FRONTEND   │────▶│  BACKEND   │────▶│    DB      │
└──────────┘     └──────────────┘     └────────────┘     └────────────┘
                                             
     1. Buka halaman peta                    │
     (login atau guest)                      │
     ───────────────────────────────────────▶│
                                             │
     2. GET /api/reports                     │
     (dengan filter)                         │
     ───────────────────────────────────────▶│
                                             │ 3. Query DB
                                             │ (status=active)
                                             │────────────────▶│
                                             │                  │
                                             │ 4. Data laporan
                                             │ (JSON)          │
                                             │◀────────────────│
                                             │                  │
     5. Render marker di peta ◀─────────────│                  │
     (Leaflet + clustering)                  │                  │
                                             │                  │
     6. Klik marker                          │
     → tampilkan popup                       │
     ───────────────────────────────────────▶│                  │
                                             │                  │
     7. GET /api/reports/{id}                │
     ───────────────────────────────────────▶│                  │
                                             │ 8. Data detail
                                             │◀────────────────│
                                             │                  │
     9. Tampilkan popup detail ◀────────────│                  │
     (judul, kategori, foto, dll.)           │                  │
```

---

## 10. Keamanan Sistem

| Aspek | Solusi | Keterangan |
|:---|:---|:---|
| **Autentikasi** | JWT (JSON Web Token) | Token expiry 24 jam, dapat di-refresh |
| **Password** | bcrypt hash | Menggunakan `password_hash()` PHP |
| **API Key AI** | Environment variable | Disimpan di `.env`, TIDAK diekspos ke frontend |
| **SQL Injection** | Query Builder CI3 | Auto-escape parameter |
| **XSS Prevention** | `html_escape()` + React auto-escape | Output selalu di-escape |
| **CORS** | Konfigurasi CORS | Hanya domain yang diizinkan |
| **Rate Limiting** | 10 laporan/jam per user | Mencegah spam |
| **File Upload** | Validasi tipe & ukuran | Hanya JPG/PNG/WEBP, max 5MB |
| **HTTPS** | SSL/TLS | Wajib di production |
| **CSRF Protection** | CSRF token | Untuk form penting |
| **Session Security** | Regenerate session ID | Setelah login |
| **Audit Trail** | Tabel `user_activity` | Log semua aksi penting |

### 10.1 Environment Variables (`.env`)

```ini
# Database
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=accessmap

# JWT
JWT_SECRET_KEY=your_secure_secret_key_here
JWT_EXPIRE_TIME=86400  # 24 jam

# LLM7 AI
LLM7_API_KEY=ZRzWPnhXTP+JzOdkVhINQafEl6gTfn3nOaV0ZH/yb2J7W1XOGjDt7cDurK1dVrfN/9BvG1S30P+IP07tzjeUXmGniwyBqmi8a0vDlBJdK3YYL/kZ78i11sL15LY63gUymADs1AL2VjstTzu07n4zpA==
LLM7_ENDPOINT=https://api.llm7.io/v1
LLM7_MODEL=fast

# App
APP_ENV=development
APP_URL=http://localhost:3000
API_URL=http://localhost/accessmap/api

# Security
RATE_LIMIT_PER_HOUR=10
MAX_FILE_SIZE=5242880
ALLOWED_FILE_TYPES=image/jpeg,image/png,image/webp
```

---

## 11. Rencana Implementasi

### 11.1 Timeline Proyek (12 Minggu)

| Fase | Durasi | Aktivitas | Output |
|:---|:---:|:---|:---|
| **Fase 1: Persiapan** | Minggu 1 | • Setup XAMPP & CI3<br>• Setup database (13 tabel)<br>• Konfigurasi environment<br>• Instalasi library pendukung | Environment siap |
| **Fase 2: Backend Core** | Minggu 2-4 | • REST API Controller (Auth, Reports)<br>• Model: User, Report, Category<br>• JWT autentikasi<br>• Validasi & sanitasi input | API siap (40%) |
| **Fase 3: AI Integration** | Minggu 5 | • Library LLM7<br>• Generate embedding<br>• Cosine similarity<br>• Caching embedding<br>• Duplication log | AI detector siap |
| **Fase 4: Frontend UI** | Minggu 6-8 | • Landing Page<br>• Dashboard layout + sidebar<br>• Halaman Peta (Leaflet)<br>• Halaman Pelaporan<br>• Halaman Riwayat<br>• Responsive design | UI/UX siap |
| **Fase 5: Admin Dashboard** | Minggu 9-10 | • Dashboard statistik<br>• Verifikasi duplikasi<br>• Manajemen laporan<br>• Manajemen pengguna<br>• Export data | Admin panel siap |
| **Fase 6: Testing & UAT** | Minggu 11 | • Unit testing<br>• Integration testing<br>• User Acceptance Testing<br>• Bug fixing<br>• Accessibility testing | Sistem teruji |
| **Fase 7: Deployment** | Minggu 12 | • Deployment ke server<br>• Konfigurasi HTTPS<br>• Backup & monitoring<br>• Dokumentasi final | Sistem live |

### 11.2 Struktur Folder CI3

```
application/
├── config/
│   ├── config.php
│   ├── database.php
│   ├── routes.php
│   ├── jwt.php
│   ├── llm7.php
│   └── cors.php
├── controllers/
│   ├── Landing.php          # Landing page
│   ├── Dashboard.php        # Dashboard utama
│   ├── api/
│   │   ├── Auth.php         # Autentikasi
│   │   ├── Reports.php      # CRUD laporan
│   │   ├── Admin.php        # Admin functions
│   │   └── AI.php           # AI integration
├── models/
│   ├── User_model.php
│   ├── Report_model.php
│   ├── Category_model.php
│   ├── Media_model.php
│   ├── Comment_model.php
│   ├── History_model.php
│   ├── Duplication_model.php
│   ├── Embedding_model.php
│   ├── Notification_model.php
│   ├── Session_model.php
│   ├── Activity_model.php
│   └── Setting_model.php
├── libraries/
│   ├── JWT.php
│   ├── LLM7.php
│   ├── Response.php
│   └── RateLimit.php
├── helpers/
│   └── api_helper.php
├── views/
│   ├── landing.php          # Landing page (HTML)
│   ├── dashboard.php        # Dashboard layout
│   ├── map.php              # Halaman peta
│   └── components/          # Komponen reusable
└── .env                     # Environment variables
```

---

## 12. Risiko & Mitigasi

| # | Risiko | Prob. | Dampak | Mitigasi |
|:--:|:---|:---:|:---:|:---|
| 1 | **API Key LLM7 bocor** | Rendah | Tinggi | Simpan di environment variable, rotasi key rutin, monitor penggunaan |
| 2 | **False positive AI** | Sedang | Sedang | Human-in-the-loop (admin verifikasi), threshold 0.85, feedback loop |
| 3 | **Laporan spam** | Sedang | Sedang | Rate limiting (10/jam), verifikasi email, sistem reputasi |
| 4 | **Kinerja peta lambat** | Sedang | Sedang | Clustering, caching, pagination, lazy loading gambar |
| 5 | **Server overload** | Rendah | Tinggi | Optimasi query, caching Redis, scale up jika diperlukan |
| 6 | **Kuota API LLM7 habis** | Rendah | Sedang | Monitor penggunaan, alert, fallback keyword matching |
| 7 | **Aksesibilitas kurang** | Sedang | Tinggi | UAT dengan penyandang disabilitas, patuhi WCAG 2.1 AA |
| 8 | **Data lokasi tidak akurat** | Sedang | Sedang | GPS + manual adjust di peta, validasi koordinat |
| 9 | **Cross-site scripting (XSS)** | Rendah | Tinggi | `html_escape()`, React auto-escape, Content Security Policy |
| 10 | **SQL Injection** | Rendah | Tinggi | Query Builder CI3 (auto-escape), prepared statements |

---

## 13. Metrik Kesuksesan

| # | Metrik | Target | Cara Ukur |
|:--:|:---|:---|:---|
| 1 | **Jumlah laporan aktif** | ≥ 50 dalam 3 bulan | Query database |
| 2 | **Akurasi deteksi duplikasi AI** | ≥ 90% (recall & precision) | Perbandingan AI vs admin |
| 3 | **Waktu moderasi admin/laporan** | < 2 menit | Log waktu admin |
| 4 | **Pengguna aktif harian (DAU)** | ≥ 50 | Analytics database |
| 5 | **Pengguna aktif bulanan (MAU)** | ≥ 200 | Analytics database |
| 6 | **Tingkat kepuasan pengguna** | ≥ 4.0 / 5.0 | Survei kepuasan |
| 7 | **Persentase laporan terverifikasi** | ≥ 80% dalam 24 jam | Query database |
| 8 | **Waktu loading peta** | < 3 detik | Performance monitoring |
| 9 | **Laporan terkonfirmasi diperbaiki** | ≥ 50% dalam 30 hari | Query database |
| 10 | **Retensi pengguna (bulan 3)** | ≥ 60% | Analytics database |

---

## 14. Lampiran

### 14.1 Daftar Kategori & Warna

| ID | Nama Kategori | Ikon | Warna | Target Disabilitas |
|:--:|:---|:---|:---|:---|
| 1 | Guiding Block Rusak | `fa-arrow-trend-up` | `#E74C3C` | Tunanetra |
| 2 | Ramp Rusak | `fa-stairs` | `#E67E22` | Kursi Roda |
| 3 | Jalan Berlubang | `fa-circle-exclamation` | `#F1C40F` | All |
| 4 | Trotoar Tidak Rata | `fa-road` | `#3498DB` | Kursi Roda |
| 5 | Tidak Ada Alternatif Tangga | `fa-arrow-up-right-from-square` | `#9B59B6` | Kursi Roda |
| 6 | Pencahayaan Buruk | `fa-lightbulb` | `#F39C12` | Tunanetra |
| 7 | Marka Jalan Pudar | `fa-paint-roller` | `#2ECC71` | Tunanetra |
| 8 | Halte Tidak Ramah | `fa-bus` | `#E74C3C` | Kursi Roda |
| 9 | Lift Rusak | `fa-elevator` | `#C0392B` | Kursi Roda |

### 14.2 Referensi

| Referensi | Deskripsi |
|:---|:---|
| WCAG 2.1 | Web Content Accessibility Guidelines |
| Leaflet Documentation | https://leafletjs.com/reference.html |
| CodeIgniter 3 Documentation | https://codeigniter.com/userguide3/ |
| LLM7 API Documentation | https://docs.llm7.io |
| Font Awesome Icons | https://fontawesome.com/icons |

---

**Dokumen ini adalah panduan resmi untuk pembangunan sistem AccessMap.**

**Penutup**: Dengan mengikuti PRD ini, tim pengembang diharapkan dapat membangun sistem yang robust, scalable, dan memberikan dampak nyata bagi masyarakat, khususnya penyandang disabilitas.

---

**Disusun oleh**: Tim Pengembang AccessMap  
**Disetujui oleh**: Project Manager AccessMap  
**Tanggal Finalisasi**: 5 Juli 2026  
**Versi Dokumen**: 2.0