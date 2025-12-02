-- Create database (optional if you already created it)
CREATE DATABASE IF NOT EXISTS profil_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE profil_db;

CREATE TABLE IF NOT EXISTS personil (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  jabatan VARCHAR(100) NOT NULL,
  foto VARCHAR(255) DEFAULT NULL,
  deskripsi TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Example seed
INSERT INTO personil (nama, jabatan, deskripsi) VALUES ('garin', 'mahasiswa', 'Profil singkat Garin.');
