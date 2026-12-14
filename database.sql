CREATE DATABASE IF NOT EXISTS pengaduan_sarana CHARACTER SET utf8mb4;
USE pengaduan_sarana;

CREATE TABLE admin (
  username VARCHAR(30) PRIMARY KEY,
  password VARCHAR(255) NOT NULL
);
CREATE TABLE siswa (
  nis INT PRIMARY KEY,
  kelas VARCHAR(10) NOT NULL,
  password VARCHAR(255) NOT NULL
);
CREATE TABLE kategori (
  id_kategori INT AUTO_INCREMENT PRIMARY KEY,
  ket_kategori VARCHAR(30) NOT NULL
);
CREATE TABLE input_aspirasi (
  id_pelaporan INT AUTO_INCREMENT PRIMARY KEY,
  nis INT NOT NULL,
  id_kategori INT NOT NULL,
  lokasi VARCHAR(50) NOT NULL,
  ket VARCHAR(255) NOT NULL,
  tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (nis) REFERENCES siswa(nis),
  FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);
CREATE TABLE aspirasi (
  id_aspirasi INT AUTO_INCREMENT PRIMARY KEY,
  id_pelaporan INT NOT NULL UNIQUE,
  status ENUM('Menunggu','Proses','Selesai') NOT NULL DEFAULT 'Menunggu',
  feedback VARCHAR(255) NOT NULL DEFAULT '',
  FOREIGN KEY (id_pelaporan) REFERENCES input_aspirasi(id_pelaporan)
);

INSERT INTO admin VALUES ('admin', '$2y$10$4hdQ1MikDhGjgYIEmCErCOjjpspTySJb.DVofGdF8bSa5FhUKt1Ia');
INSERT INTO siswa VALUES (1001, 'XII RPL 1', '$2y$10$CcJn7ixzHpPIS3w1Fe5tn..El0luw75/3KpYWIb3EJ/.toQvU0Ie2'), (1002, 'XII RPL 2', '$2y$10$CcJn7ixzHpPIS3w1Fe5tn..El0luw75/3KpYWIb3EJ/.toQvU0Ie2');
INSERT INTO kategori (ket_kategori) VALUES ('Ruang Kelas'), ('Laboratorium'), ('Toilet'), ('Perpustakaan'), ('Lapangan');
