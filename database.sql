CREATE DATABASE IF NOT EXISTS smartwaste_monitor;
USE smartwaste_monitor;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS monitoring (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  lokasi_tempat_sampah VARCHAR(150) NOT NULL,
  waktu_monitoring DATETIME NOT NULL,
  volume_sampah INT NOT NULL,
  status_kondisi ENUM('Kosong','Penuh','Overflow') NOT NULL,
  deskripsi TEXT NOT NULL,
  foto_bukti VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
