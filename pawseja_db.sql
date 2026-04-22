-- ============================================
-- PAWSEJA - Database Schema
-- Jalankan file ini di phpMyAdmin atau MySQL
-- ============================================

CREATE DATABASE IF NOT EXISTS pawseja_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pawseja_db;

-- Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Hewan
CREATE TABLE IF NOT EXISTS hewan (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT NOT NULL,
    nama           VARCHAR(100) NOT NULL,
    jenis          ENUM('Anjing','Kucing','Kelinci','Burung','Lainnya') NOT NULL,
    ras            VARCHAR(100),
    usia           DECIMAL(4,1),
    jenis_kelamin  ENUM('Jantan','Betina'),
    berat          DECIMAL(5,2),
    catatan        TEXT,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel Booking
CREATE TABLE IF NOT EXISTS booking (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT NOT NULL,
    hewan_id        INT NOT NULL,
    layanan         VARCHAR(100) NOT NULL,
    tanggal_booking DATE NOT NULL,
    waktu           TIME,
    catatan         TEXT,
    status          ENUM('pending','confirm','done','cancel') DEFAULT 'pending',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)   REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (hewan_id)  REFERENCES hewan(id) ON DELETE CASCADE
);

-- Tabel Reminder
CREATE TABLE IF NOT EXISTS reminder (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    hewan_id   INT NOT NULL,
    judul      VARCHAR(150) NOT NULL,
    jenis      ENUM('vaksin','obat','checkup','lainnya') DEFAULT 'lainnya',
    tanggal    DATE NOT NULL,
    catatan    TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)  REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (hewan_id) REFERENCES hewan(id) ON DELETE CASCADE
);

-- Tabel Riwayat
CREATE TABLE IF NOT EXISTS riwayat (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    hewan_id   INT NOT NULL,
    layanan    VARCHAR(100) NOT NULL,
    tanggal    DATE NOT NULL,
    dokter     VARCHAR(100),
    biaya      DECIMAL(12,0),
    catatan    TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)  REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (hewan_id) REFERENCES hewan(id) ON DELETE CASCADE
);

-- ============================================
-- Data sample (opsional, hapus jika tidak perlu)
-- ============================================
-- User: admin@pawseja.com | Password: admin123
INSERT INTO users (nama, email, password) VALUES
('Admin Pawseja', 'admin@pawseja.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Password di atas adalah hash dari 'password' (default Laravel)
-- Ganti dengan hash yang benar menggunakan: password_hash('admin123', PASSWORD_DEFAULT)
