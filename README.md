# AccessMap 🗺️

> **Peta Menuju Aksesibilitas yang Setara**

AccessMap adalah sistem pemetaan aksesibilitas publik berbasis **crowdsourcing** dan **kecerdasan buatan (AI)** yang membantu penyandang disabilitas bergerak dengan aman dan mandiri di ruang publik.

---

## 📋 Daftar Isi

1. [Tentang Project](#-tentang-project)
2. [Fitur Unggulan](#-fitur-unggulan)
3. [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
4. [Struktur Database](#-struktur-database)
5. [Struktur Folder](#-struktur-folder)
6. [Instalasi & Setup](#-instalasi--setup)
7. [Konfigurasi](#-konfigurasi)
8. [Cara Penggunaan](#-cara-penggunaan)
9. [API Endpoints](#-api-endpoints)
10. [Integrasi AI (LLM7)](#-integrasi-ai-llm7)
11. [Keamanan](#-keamanan)
12. [Troubleshooting](#-troubleshooting)
13. [Pengembangan Selanjutnya](#-pengembangan-selanjutnya)
14. [Kontributor](#-kontributor)
15. [Lisensi](#-lisensi)

---

## 🎯 Tentang Project

### Latar Belakang

Di Indonesia, terdapat lebih dari **30 juta penyandang disabilitas** yang menghadapi tantangan besar dalam mengakses ruang publik akibat infrastruktur yang tidak ramah. Kurangnya informasi real-time tentang kondisi fasilitas publik menyebabkan:

| Kelompok | Masalah |
|:---|:---|
| **Tunanetra** | Kesulitan bernavigasi karena guiding block yang rusak atau tidak ada |
| **Pengguna kursi roda** | Terhambat oleh ramp yang rusak atau tidak tersedia |
| **Penyandang disabilitas lainnya** | Menghadapi risiko kecelakaan akibat kondisi jalan yang buruk |

### Visi

Menciptakan ekosistem perkotaan yang inklusif di mana setiap individu, tanpa memandang keterbatasan fisik, dapat bergerak dengan aman dan mandiri.

### Misi

1. Menyediakan platform pemetaan aksesibilitas yang akurat dan real-time
2. Memberdayakan komunitas untuk berpartisipasi dalam pelaporan kondisi fasilitas publik
3. Memanfaatkan kecerdasan buatan untuk meningkatkan kualitas dan efisiensi pengelolaan data
4. Menjadi jembatan antara masyarakat dan pengelola fasilitas untuk perbaikan infrastruktur

### Tujuan

| No | Tujuan | Indikator Keberhasilan |
|:--:|:---|:---|
| 1 | Menyediakan peta interaktif aksesibilitas | Peta dapat diakses 24/7, loading < 3 detik |
| 2 | Memungkinkan pelaporan mudah | Form pelaporan dapat diselesaikan < 2 menit |
| 3 | Deteksi duplikasi dengan AI | Akurasi ≥ 90% |
| 4 | Dashboard analitik untuk pengambil kebijakan | Tersedia grafik dan export data |
| 5 | Tampilan responsif semua perangkat | Mendukung desktop, tablet, dan mobile |

---

## ✨ Fitur Unggulan

### 🗺️ Peta Interaktif Real-Time
- Peta berbasis **Leaflet.js** dengan tile OpenStreetMap
- Marker dengan **warna dan ikon** berdasarkan kategori (9 kategori)
- **Clustering** untuk area dengan marker padat
- **Filter** berdasarkan kategori, status, dan radius
- **Geolocation** untuk menampilkan posisi pengguna
- Popup detail saat marker diklik

### 📝 Sistem Pelaporan Crowdsourcing
- Form pelaporan **dapat diselesaikan dalam 2 menit**
- Pilih kategori, deskripsi, dan lokasi di peta
- **Upload foto** (maks 5MB, format JPG/PNG/WEBP)
- Rating prioritas dan tingkat keparahan
- **Deteksi duplikasi otomatis** menggunakan AI

### 🤖 AI-Powered (LLM7)
- **Deteksi duplikasi** menggunakan cosine similarity dari embedding vector
- **Generate rekomendasi perbaikan** untuk setiap laporan
- **Fallback cerdas** jika API tidak merespon (rekomendasi berbasis kategori)
- Akurasi deteksi duplikasi ≥ 90%

### 👑 Admin Dashboard
- Statistik lengkap dengan grafik (Chart.js)
- **Rekomendasi AI** untuk setiap laporan
- **Kelola laporan** dengan pencarian dan filter
- **Manajemen pengguna** (CRUD, toggle aktif/nonaktif)
- **Export data** ke CSV (dengan filter status & tanggal)

### 👥 Manajemen Pengguna
- 4 role: `user`, `manager`, `admin`, `superadmin`
- Registrasi dengan tipe disabilitas (opsional)
- Profil dan pengaturan akun
- Riwayat laporan pribadi

### 🏠 Public Access
- **Landing page** profesional dengan hero slideshow
- **Peta publik** yang bisa diakses tanpa login (guest)
- Halaman **Tentang Kami** dan **Kontak**
- Responsive design untuk semua perangkat

---

## 🛠️ Teknologi yang Digunakan

| Layer | Teknologi | Versi |
|:---|:---|:---|
| **Backend Framework** | CodeIgniter 3 | 3.1.13 |
| **Web Server** | XAMPP (Apache) | 8.x |
| **Database** | MySQL | 5.7+ |
| **CSS Framework** | Custom CSS dengan CSS Variables | - |
| **Mapping** | Leaflet.js | 1.9.x |
| **Map Clustering** | Leaflet.markercluster | 1.5.x |
| **Icons** | Font Awesome 6 | 6.x |
| **AI/LLM** | LLM7.io | - |
| **Authentication** | Session-based (CI Session) | - |

### Arsitektur MVC

```
┌─────────────────────────────────────────────────────────────────┐
│                        FRONTEND (SPA)                          │
│  ┌───────────────────────────────────────────────────────────┐ │
│  │  HTML5 + CSS3 + JavaScript (Vanilla JS)                  │ │
│  │  Leaflet.js + Font Awesome 6                             │ │
│  │  Axios (HTTP Client)                                     │ │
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

---

## 📊 Struktur Database

### 13 Tabel Utama

| Tabel | Relasi | Deskripsi |
|:---|:---:|:---|
| `users` | - | Manajemen pengguna & autentikasi |
| `user_profiles` | 1:1 users | Profil lengkap pengguna |
| `categories` | - | Master kategori hambatan (9 kategori) |
| `reports` | N:1 users, categories | Laporan utama hambatan |
| `media` | N:1 reports | Foto & lampiran |
| `comments` | N:1 reports, users | Diskusi & update |
| `report_history` | N:1 reports, users | Log perubahan status |
| `duplication_log` | N:1 reports | Log deteksi duplikasi AI |
| `ai_embedding` | 1:1 reports | Cache vektor embedding AI |
| `notifications` | N:1 users | Notifikasi pengguna |
| `user_sessions` | N:1 users | Manajemen sesi login |
| `user_activity` | N:1 users | Log aktivitas pengguna |
| `settings` | - | Konfigurasi sistem |

### Kategori Default

| ID | Nama Kategori | Ikon | Warna | Target |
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

---

## 📁 Struktur Folder

```
application/
├── config/                    # Konfigurasi aplikasi
│   ├── config.php
│   ├── database.php
│   ├── routes.php             # Routing URL
│   └── autoload.php           # Autoload libraries/helpers
├── controllers/               # Controller (Web)
│   ├── Landing.php            # Landing page
│   ├── Auth.php               # Login, Register, Logout
│   ├── Dashboard.php          # Dashboard utama & admin
│   ├── Public_map.php         # Peta publik (guest)
│   └── Pages.php              # Halaman statis (Tentang, Kontak)
├── controllers/api/           # Controller (API)
│   ├── Auth.php               # API autentikasi (JWT)
│   ├── Reports.php            # API laporan
│   ├── Admin.php              # API admin
│   └── AI.php                 # API AI integration
├── models/                    # Model database
│   ├── User_model.php
│   ├── Report_model.php
│   ├── Category_model.php
│   ├── Media_model.php
│   ├── Comment_model.php
│   ├── History_model.php
│   ├── Duplication_model.php
│   ├── Embedding_model.php
│   └── Setting_model.php
├── libraries/                 # Library kustom
│   ├── LLM7.php               # Integrasi AI
│   ├── JWT.php                # JSON Web Token
│   ├── Response.php           # Format response API
│   └── RateLimit.php          # Rate limiting
├── helpers/                   # Helper functions
│   └── api_helper.php
└── views/                     # Template view
    ├── landing.php            # Landing page
    ├── public_map.php         # Peta publik
    ├── dashboard_layout.php   # Layout dashboard
    ├── pages/                 # Halaman dashboard
    ├── components/            # Komponen reusable
    └── components/
        ├── header.php
        ├── footer.php
        └── sidebar.php
assets/
├── css/accessmap.css          # CSS utama
├── js/                        # JavaScript
├── img/                       # Gambar
└── webfonts/                  # Font Awesome
sql/schema.sql                 # Skema database
```

---

## 🔧 Instalasi & Setup

### Prasyarat

- **XAMPP** (PHP 7.4+, Apache, MySQL 5.7+)
- **Composer** (untuk dependencies PHP)
- **Git** (untuk cloning repository)

### Langkah Instalasi

#### 1. Clone Repository

```bash
cd C:\xampp\htdocs
git clone https://github.com/Gyll346/AccessMap.git
cd AccessMap
```

#### 2. Setup Database

1. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`)
2. Buat database baru: `accessmap`
3. Import file `sql/schema.sql` ke database `accessmap`

Atau via command line:

```bash
mysql -u root -p < sql/schema.sql
```

#### 3. Konfigurasi Environment

Buka file `.env` dan sesuaikan konfigurasi:

```ini
# Database
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=accessmap

# LLM7 AI
LLM7_API_KEY=ZRzWPnhXTP+JzOdkVhINQafEl6gTfn3nOaV0ZH/yb2J7W1XOGjDt7cDurK1dVrfN/9BvG1S30P+IP07tzjeUXmGniwyBqmi8a0vDlBJdK3YYL/kZ78i11sL15LY63gUymADs1AL2VjstTzu07n4zpA==
LLM7_ENDPOINT=https://api.llm7.io/v1
LLM7_MODEL=fast

# App
APP_ENV=development
APP_URL=http://localhost/accessmap
```

#### 4. Konfigurasi Database CI3

Edit `application/config/database.php`:

```php
$db['default'] = array(
    'dsn'   => '',
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'accessmap',
    'dbdriver' => 'mysqli',
    'dbprefix' => '',
    'pconnect' => FALSE,
    'db_debug' => (ENVIRONMENT !== 'production'),
    'cache_on' => FALSE,
    'cachedir' => '',
    'char_set' => 'utf8',
    'dbcollat' => 'utf8_general_ci',
    'swap_pre' => '',
    'encrypt' => FALSE,
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    'save_queries' => TRUE
);
```

#### 5. Konfigurasi Base URL

Edit `application/config/config.php`:

```php
$config['base_url'] = 'http://localhost/accessmap/';
$config['index_page'] = '';
$config['encryption_key'] = 'your-encryption-key-here';
```

#### 6. Install Dependencies (Composer)

```bash
composer install
```

#### 7. Buat Folder Uploads

```bash
mkdir uploads\reports
```

Pastikan folder `uploads/reports/` memiliki permission `777` (writeable).

#### 8. Aktifkan Modul Rewrite (Apache)

1. Buka `C:\xampp\apache\conf\httpd.conf`
2. Hapus komentar: `LoadModule rewrite_module modules/mod_rewrite.so`
3. Restart Apache via XAMPP Control Panel

#### 9. Akses Aplikasi

Buka browser dan akses: **`http://localhost/accessmap`**

---

## ⚙️ Konfigurasi

### File .env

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
APP_URL=http://localhost/accessmap
API_URL=http://localhost/accessmap/api

# Security
RATE_LIMIT_PER_HOUR=10
MAX_FILE_SIZE=5242880
ALLOWED_FILE_TYPES=image/jpeg,image/png,image/webp
```

### Pengaturan Sistem (via Database)

Setting dapat diubah di tabel `settings`:

| Key | Default | Deskripsi |
|:---|:---|:---|
| `app_name` | AccessMap | Nama aplikasi |
| `app_version` | 1.0.0 | Versi aplikasi |
| `ai_threshold` | 0.85 | Threshold kemiripan AI |
| `ai_model` | fast | Model LLM yang digunakan |
| `max_file_size` | 5242880 | Maksimal ukuran upload (5MB) |
| `allowed_file_types` | image/jpeg,image/png,image/webp | Tipe file yang diizinkan |
| `report_limit_per_hour` | 10 | Batas laporan per jam |

---

## 🚀 Cara Penggunaan

### User Flow

#### 1. Guest (Pengunjung)
1. Buka **Landing Page** (`/`)
2. Lihat **Peta Publik** (`/peta`) - tanpa login
3. Filter kategori dan status marker
4. Klik **Login** atau **Daftar** untuk berpartisipasi

#### 2. Registrasi & Login
1. Klik **Daftar** di navbar
2. Isi: Nama, Email, Password, Tipe Disabilitas (opsional)
3. Klik **Daftar** → redirect ke halaman login
4. Login dengan email dan password

#### 3. User (Setelah Login)
1. **Dashboard** - Lihat ringkasan aktivitas
2. **Peta Aksesibilitas** - Peta interaktif (login required)
3. **Laporkan** - Buat laporan baru:
   - Pilih kategori hambatan
   - Isi judul & deskripsi
   - Klik lokasi di peta
   - Upload foto (opsional)
   - Tentukan tingkat keparahan
4. **Riwayat Saya** - Lihat laporan yang sudah dibuat
5. **Pengaturan** - Edit profil & ganti password

#### 4. Admin
Menu admin di sidebar:
1. **Admin Dashboard** - Statistik & grafik
2. **Rekomendasi AI** - Generate rekomendasi perbaikan
3. **Kelola Laporan** - Cari, filter, ubah status laporan
4. **Kelola Pengguna** - Tambah, edit, blokir pengguna
5. **Statistik** - Analitik lengkap
6. **Export Data** - Export ke CSV

### Akun Demo

| Role | Email | Password |
|:---|:---|:---|
| Admin | admin@accessmap.id | password |
| User | user@accessmap.id | password |

---

## 📡 API Endpoints

### Autentikasi

| Method | Endpoint | Deskripsi | Auth |
|:---:|:---|:---|:---:|
| POST | `/api/auth/register` | Registrasi pengguna baru | ❌ |
| POST | `/api/auth/login` | Login → JWT token | ❌ |
| POST | `/api/auth/logout` | Logout (revoke token) | ✅ |
| POST | `/api/auth/refresh` | Refresh JWT token | ✅ |
| GET | `/api/auth/me` | Profil pengguna saat ini | ✅ |
| PUT | `/api/auth/me` | Update profil pengguna | ✅ |

### Laporan

| Method | Endpoint | Deskripsi | Auth |
|:---:|:---|:---|:---:|
| GET | `/api/reports` | Dapatkan semua laporan (dengan filter) | ❌ |
| GET | `/api/reports/{id}` | Detail laporan | ❌ |
| POST | `/api/reports/create` | Buat laporan baru | ✅ |
| GET | `/api/reports/nearby` | Laporan dalam radius lokasi | ❌ |
| GET | `/api/reports/stats` | Statistik laporan | ❌ |
| GET | `/api/reports/my` | Laporan milik pengguna sendiri | ✅ |

### Admin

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

### Contoh Request

**POST /api/reports/create**
```json
{
    "category_id": 1,
    "title": "Guiding block rusak di depan Stasiun Sudirman",
    "description": "Guiding block terlepas dan bolong",
    "lat": -6.2088,
    "lng": 106.8456,
    "address": "Jl. Jenderal Sudirman, Jakarta Pusat",
    "priority": "high",
    "severity": "severe"
}
```

**Response**
```json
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

## 🤖 Integrasi AI (LLM7)

### Cara Kerja

1. **Laporan baru** masuk ke sistem
2. Backend **mengirim teks deskripsi** ke LLM7 API
3. LLM7 **mengenerate embedding vector** (array float)
4. Embedding disimpan ke tabel `ai_embedding`
5. Sistem **menghitung cosine similarity** dengan embedding laporan existing
6. Jika similarity > 0.85 → **tandai sebagai potensi duplikat**
7. Jika similarity ≤ 0.85 → **status langsung "active"**

### Alur Rekomendasi AI

1. Admin buka halaman **Rekomendasi AI**
2. Klik **Generate Rekomendasi AI** pada laporan
3. Sistem mengirim prompt ke LLM7:
   ```
   Judul: [judul laporan]
   Kategori: [kategori]
   Deskripsi: [deskripsi]
   Lokasi: [lokasi]
   Tingkat Keparahan: [severity]
   ```
4. LLM7 mengembalikan rekomendasi dengan format:
   - Rekomendasi Utama
   - Langkah-langkah detail
   - Prioritas (Tinggi/Sedang/Rendah)
   - Estimasi Biaya
   - Pihak yang Bertanggung Jawab
5. **Jika API gagal**, sistem menggunakan **fallback recommendation** berbasis kategori

### Konfigurasi AI

```ini
# File .env
LLM7_API_KEY=ZRzWPnhXTP+JzOdkVhINQafEl6gTfn3nOaV0ZH/yb2J7W1XOGjDt7cDurK1dVrfN/9BvG1S30P+IP07tzjeUXmGniwyBqmi8a0vDlBJdK3YYL/kZ78i11sL15LY63gUymADs1AL2VjstTzu07n4zpA==
LLM7_ENDPOINT=https://api.llm7.io/v1
LLM7_MODEL=fast
```

---

## 🔒 Keamanan

| Aspek | Solusi |
|:---|:---|
| **Autentikasi** | Session-based (CI Session) untuk web, JWT untuk API |
| **Password** | bcrypt hash (`password_hash()`) |
| **API Key AI** | Environment variable (`.env`), tidak diekspos ke frontend |
| **SQL Injection** | Query Builder CI3 (auto-escape parameter) |
| **XSS Prevention** | `html_escape()` dan `htmlspecialchars()` |
| **Rate Limiting** | 10 laporan/jam per user |
| **File Upload** | Validasi tipe (JPG/PNG/WEBP) & ukuran (max 5MB) |
| **HTTPS** | SSL/TLS untuk production |

---

## 🔍 Troubleshooting

### Error Umum

| Error | Penyebab | Solusi |
|:---|:---|:---|
| `404 Page Not Found` | Route tidak terdaftar | Tambahkan route di `config/routes.php` |
| `Undefined property: X::$model_name` | Model tidak di-load | Tambahkan model di constructor controller |
| `Call to a member function on null` | Object tidak diinisialisasi | Pastikan model/library sudah di-load |
| `Token tidak valid` | JWT token expired | Login ulang atau gunakan session-based auth |
| Laporan tidak tampil di peta | Status laporan belum "active" | Setiap laporan baru harus diubah statusnya oleh admin |
| Error database | Database belum di-import | Jalankan `sql/schema.sql` |

### Database Reset

```sql
DROP DATABASE accessmap;
CREATE DATABASE accessmap;
```

Import ulang:
```bash
mysql -u root -p accessmap < sql/schema.sql
```

### Debugging

Aktifkan debug mode di `index.php`:
```php
define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development');
```

Cek log error di:
```
application/logs/log-YYYY-MM-DD.php
```

---

## 🚀 Pengembangan Selanjutnya

- [ ] **Mobile App** (Native Android/iOS)
- [ ] **GPS Navigation** untuk rute aman
- [ ] **Integrasi dengan pemerintah** (API Dinas PUPR)
- [ ] **Email Notification** untuk update laporan
- [ ] **Gamification** (poin, badge, leaderboard)
- [ ] **Multi-language** (Indonesia, Inggris)
- [ ] **Offline Mode** untuk area dengan koneksi buruk
- [ ] **Social Media Integration** (share laporan)
- [ ] **PWA (Progressive Web App)** untuk install ke home screen
- [ ] **Real-time notification** dengan WebSocket

---

## 👥 Kontributor

- **Tim Pengembang AccessMap**

### Cara Berkontribusi

1. Fork repository
2. Buat branch fitur: `git checkout -b feature/fitur-baru`
3. Commit perubahan: `git commit -m 'Menambahkan fitur baru'`
4. Push ke branch: `git push origin feature/fitur-baru`
5. Buat Pull Request

---

## 📄 Lisensi

Copyright © 2026 AccessMap. All rights reserved.

---

## 📞 Kontak

| Media | Detail |
|:---|:---|
| **Repository** | [https://github.com/Gyll346/AccessMap.git](https://github.com/Gyll346/AccessMap.git) |

---

> **"Bersama-sama kita ciptakan kota yang inklusif untuk semua."**
> — Ragyl Alfari