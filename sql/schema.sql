-- ================================================================
-- DATABASE: accessmap
-- ================================================================
CREATE DATABASE IF NOT EXISTS accessmap DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE accessmap;

-- ================================================================
-- TABEL 1: USERS (Manajemen Pengguna)
-- ================================================================
CREATE TABLE IF NOT EXISTS users (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABEL 2: USER_PROFILES (Profil Lengkap Pengguna)
-- ================================================================
CREATE TABLE IF NOT EXISTS user_profiles (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABEL 3: CATEGORIES (Master Kategori Hambatan)
-- ================================================================
CREATE TABLE IF NOT EXISTS categories (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABEL 4: REPORTS (Laporan Utama)
-- ================================================================
CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    latitude DECIMAL(10,8) NOT NULL,
    longitude DECIMAL(11,8) NOT NULL,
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
    INDEX idx_status (status),
    INDEX idx_category (category_id),
    INDEX idx_priority (priority),
    INDEX idx_created (created_at),
    INDEX idx_ai_flagged (is_ai_flagged),
    INDEX idx_lat_lng (latitude, longitude)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABEL 5: MEDIA (Foto & Lampiran)
-- ================================================================
CREATE TABLE IF NOT EXISTS media (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABEL 6: COMMENTS (Diskusi & Update Laporan)
-- ================================================================
CREATE TABLE IF NOT EXISTS comments (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABEL 7: REPORT_HISTORY (Log Perubahan Status Laporan)
-- ================================================================
CREATE TABLE IF NOT EXISTS report_history (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABEL 8: DUPLICATION_LOG (Log Deteksi Duplikasi AI)
-- ================================================================
CREATE TABLE IF NOT EXISTS duplication_log (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABEL 9: AI_EMBEDDING (Cache Vektor Embedding dari LLM7)
-- ================================================================
CREATE TABLE IF NOT EXISTS ai_embedding (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT NOT NULL UNIQUE,
    embedding_vector TEXT NOT NULL,
    model_used VARCHAR(50) DEFAULT 'fast',
    token_usage INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE,
    INDEX idx_model (model_used)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABEL 10: NOTIFICATIONS (Notifikasi Pengguna)
-- ================================================================
CREATE TABLE IF NOT EXISTS notifications (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABEL 11: USER_SESSIONS (Manajemen Sesi Login)
-- ================================================================
CREATE TABLE IF NOT EXISTS user_sessions (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABEL 12: USER_ACTIVITY (Log Aktivitas Pengguna)
-- ================================================================
CREATE TABLE IF NOT EXISTS user_activity (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================================
-- TABEL 13: SETTINGS (Konfigurasi Sistem)
-- ================================================================
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT NOT NULL,
    setting_group VARCHAR(50) DEFAULT 'general',
    is_public BOOLEAN DEFAULT FALSE,
    description TEXT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key),
    INDEX idx_group (setting_group)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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

-- ================================================================
-- DATA SEEDER: ADMIN DEFAULT
-- ================================================================
INSERT INTO users (name, email, password, role, is_verified, is_active) VALUES
('Admin AccessMap', 'admin@accessmap.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'superadmin', TRUE, TRUE);
-- Password: password