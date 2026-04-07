-- Database: gudang_barang
-- Create database
CREATE DATABASE IF NOT EXISTS gudang_barang CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gudang_barang;

-- Table: users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'karyawan', 'owner') NOT NULL DEFAULT 'karyawan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: barang
CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(150) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    satuan VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: stok_masuk
CREATE TABLE IF NOT EXISTS stok_masuk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    barang_id INT NOT NULL,
    jumlah INT NOT NULL,
    tanggal DATE NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: stok_keluar
CREATE TABLE IF NOT EXISTS stok_keluar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    barang_id INT NOT NULL,
    jumlah INT NOT NULL,
    tanggal DATE NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: permintaan
CREATE TABLE IF NOT EXISTS permintaan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    barang_id INT NOT NULL,
    user_id INT NOT NULL,
    jumlah INT NOT NULL,
    status ENUM('pending', 'disetujui', 'ditolak') NOT NULL DEFAULT 'pending',
    tanggal DATE NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default users (password: admin123, karyawan123, owner123)
INSERT INTO users (nama, email, password, role) VALUES
('Admin Gudang', 'admin@gudang.com', '$2y$10$qxeZF3bJNwBv1iVlF6RcueeeqqVfHZHudSgDP38PwG3witKtKVLoK', 'admin'),
('Karyawan Satu', 'karyawan@gudang.com', '$2y$10$rzVca5BAbumTl9MwVfK4Ju.e/AmvyCNsfVPYve2BWg.FdVdPronj2', 'karyawan'),
('Owner Perusahaan', 'owner@gudang.com', '$2y$10$F2RLts.peHM9DQM4PPci2OBzDdNwqkk4HgpZ3uSVRFj7Cl14D3PYm', 'owner');

-- Insert sample barang data
INSERT INTO barang (nama_barang, stok, satuan) VALUES
('Laptop Dell XPS 15', 10, 'unit'),
('Mouse Logitech', 50, 'unit'),
('Keyboard Mechanical', 30, 'unit'),
('Monitor LG 24 inch', 15, 'unit'),
('Kertas HVS A4', 100, 'rim');

-- Insert sample stok_masuk
INSERT INTO stok_masuk (barang_id, jumlah, tanggal, keterangan) VALUES
(1, 5, '2024-01-15', 'Pembelian dari supplier'),
(2, 20, '2024-01-15', 'Pembelian dari supplier'),
(3, 10, '2024-01-20', 'Restok bulanan');

-- Insert sample stok_keluar
INSERT INTO stok_keluar (barang_id, jumlah, tanggal, keterangan) VALUES
(1, 2, '2024-01-18', 'Pemakaian divisi IT'),
(4, 3, '2024-01-22', 'Pemakaian divisi HRD');

-- Insert sample permintaan
INSERT INTO permintaan (barang_id, user_id, jumlah, status, tanggal, keterangan) VALUES
(2, 2, 5, 'pending', '2024-01-25', 'Request untuk kerja lembur'),
(5, 2, 10, 'pending', '2024-01-26', 'Request kertas untuk cetak laporan');