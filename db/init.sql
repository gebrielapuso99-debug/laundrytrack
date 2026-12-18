CREATE DATABASE IF NOT EXISTS db_laundry;
USE db_laundry;

CREATE TABLE IF NOT EXISTS pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelanggan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    layanan VARCHAR(50) NOT NULL,
    berat DECIMAL(5,2) NOT NULL,
    total_harga INT NOT NULL,
    status ENUM('Antri', 'Dicuci', 'Disetrika', 'Selesai', 'Diambil') DEFAULT 'Antri',
    tanggal_masuk TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO pesanan (nama_pelanggan, no_hp, layanan, berat, total_harga, status) VALUES
('Gebriela', '081234567890', 'Cuci Komplit', 3.5, 24500, 'Dicuci'),
('Gebhy', '085678912345', 'Cuci Kering', 2.0, 10000, 'Selesai'),
('Anet', '089876543210', 'Setrika Saja', 4.0, 16000, 'Antri');