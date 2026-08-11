-- Membuat ulang tabel-tabel baru untuk pemisahan form layanan dari awal

-- 1. Layanan Survei
DROP TABLE IF EXISTS layanan_survei;
CREATE TABLE layanan_survei (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(16) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    tanggal DATE NOT NULL,
    nilai INT NOT NULL COMMENT 'Nilai kepuasan 1-5',
    pesan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Layanan Administrasi
DROP TABLE IF EXISTS layanan_administrasi;
CREATE TABLE layanan_administrasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(16) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    tanggal DATE NOT NULL,
    jenis_surat VARCHAR(100) NOT NULL,
    pesan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Layanan Aduan
DROP TABLE IF EXISTS layanan_aduan;
CREATE TABLE layanan_aduan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(16) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    tanggal DATE NOT NULL,
    kategori_aduan VARCHAR(100) NOT NULL,
    pesan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Layanan Daring
DROP TABLE IF EXISTS layanan_daring;
CREATE TABLE layanan_daring (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(16) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    tanggal DATE NOT NULL,
    jenis_layanan VARCHAR(100) NOT NULL,
    pesan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
