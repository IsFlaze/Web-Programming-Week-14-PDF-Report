CREATE DATABASE IF NOT EXISTS tutorial
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE tutorial;

CREATE TABLE IF NOT EXISTS mahasiswa (
  nim VARCHAR(20) PRIMARY KEY,
  nama_lengkap VARCHAR(100) NOT NULL,
  no_hp VARCHAR(20) NOT NULL,
  tanggal_lahir DATE NOT NULL
);

INSERT INTO mahasiswa (nim, nama_lengkap, no_hp, tanggal_lahir) VALUES
  ('IXRPL001', 'Alya Putri', '081234567801', '2009-01-12'),
  ('IXRPL002', 'Bima Pratama', '081234567802', '2009-03-24'),
  ('IXRPL003', 'Citra Maharani', '081234567803', '2009-06-08'),
  ('IXRPL004', 'Daffa Ramadhan', '081234567804', '2009-09-17'),
  ('IXRPL005', 'Eka Saputra', '081234567805', '2009-11-03')
ON DUPLICATE KEY UPDATE
  nama_lengkap = VALUES(nama_lengkap),
  no_hp = VALUES(no_hp),
  tanggal_lahir = VALUES(tanggal_lahir);
