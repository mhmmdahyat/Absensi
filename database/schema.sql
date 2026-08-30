-- =========================================================
-- Skema Database: Sistem Absensi Wajah Bawaslu Kalimantan Selatan
-- =========================================================

CREATE DATABASE IF NOT EXISTS absensi_bawaslu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE absensi_bawaslu;

-- ---------------------------------------------------------
-- Tabel: users (admin)
-- ---------------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin') NOT NULL DEFAULT 'admin',
    foto VARCHAR(255) DEFAULT NULL,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel: pegawai
-- ---------------------------------------------------------
CREATE TABLE pegawai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nip VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jabatan VARCHAR(100) DEFAULT NULL,
    bidang VARCHAR(100) DEFAULT NULL,
    email VARCHAR(100) DEFAULT NULL,
    no_hp VARCHAR(20) DEFAULT NULL,
    alamat TEXT DEFAULT NULL,
    foto_profil VARCHAR(255) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    face_descriptor LONGTEXT DEFAULT NULL COMMENT 'JSON array 128-d descriptor dari face-api.js',
    face_registered_at DATETIME DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel: absensi
-- ---------------------------------------------------------
CREATE TABLE absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pegawai_id INT NOT NULL,
    tanggal DATE NOT NULL,
    jam_masuk TIME DEFAULT NULL,
    jam_pulang TIME DEFAULT NULL,
    foto_masuk VARCHAR(255) DEFAULT NULL,
    foto_pulang VARCHAR(255) DEFAULT NULL,
    lokasi_masuk_lat DECIMAL(10,7) DEFAULT NULL,
    lokasi_masuk_lng DECIMAL(10,7) DEFAULT NULL,
    lokasi_pulang_lat DECIMAL(10,7) DEFAULT NULL,
    lokasi_pulang_lng DECIMAL(10,7) DEFAULT NULL,
    status ENUM('hadir','terlambat','izin','sakit','alpa') NOT NULL DEFAULT 'hadir',
    keterangan VARCHAR(255) DEFAULT NULL,
    is_koreksi TINYINT(1) NOT NULL DEFAULT 0,
    dikoreksi_oleh INT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (pegawai_id) REFERENCES pegawai(id) ON DELETE CASCADE,
    UNIQUE KEY unik_pegawai_tanggal (pegawai_id, tanggal)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel: pengaturan (settings jam kerja, radius, dsb - key/value)
-- ---------------------------------------------------------
CREATE TABLE pengaturan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_setting VARCHAR(50) NOT NULL UNIQUE,
    nilai VARCHAR(255) NOT NULL,
    keterangan VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

INSERT INTO pengaturan (nama_setting, nilai, keterangan) VALUES
('nama_instansi', 'Bawaslu Provinsi Kalimantan Selatan', 'Nama instansi'),
('jam_masuk', '08:00', 'Jam masuk kerja'),
('jam_pulang', '16:30', 'Jam pulang kerja'),
('toleransi_terlambat', '15', 'Toleransi keterlambatan (menit)'),
('kantor_lat', '-3.3194', 'Latitude kantor'),
('kantor_lng', '114.5908', 'Longitude kantor'),
('radius_meter', '100', 'Radius absen diizinkan (meter)'),
('face_match_threshold', '0.5', 'Ambang batas jarak pencocokan wajah (semakin kecil semakin ketat)');

-- ---------------------------------------------------------
-- Tabel: notifikasi
-- ---------------------------------------------------------
CREATE TABLE notifikasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    penerima_tipe ENUM('admin','pegawai') NOT NULL,
    penerima_id INT DEFAULT NULL COMMENT 'NULL berarti untuk semua admin/pegawai',
    judul VARCHAR(150) NOT NULL,
    pesan TEXT NOT NULL,
    tipe ENUM('absensi','keterlambatan','wajah_gagal','info') NOT NULL DEFAULT 'info',
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel: audit_log
-- ---------------------------------------------------------
CREATE TABLE audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT DEFAULT NULL,
    aksi VARCHAR(100) NOT NULL,
    target_tabel VARCHAR(50) DEFAULT NULL,
    target_id INT DEFAULT NULL,
    detail TEXT DEFAULT NULL,
    ip_address VARCHAR(50) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Data awal admin TIDAK dibuat di sini.
-- Jalankan install.php sekali lewat browser untuk membuat akun
-- admin pertama dengan password ter-hash secara aman.
-- ---------------------------------------------------------
