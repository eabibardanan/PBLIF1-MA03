-- =====================================================
-- DATABASE PERPUSTAKAAN KELAS IF-1C
-- Cara pakai: buka phpMyAdmin > tab Import > pilih file ini > Go
-- =====================================================

CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;

-- Tabel anggota
CREATE TABLE anggota (
  id    INT AUTO_INCREMENT PRIMARY KEY,
  nama  VARCHAR(100) NOT NULL,
  nim   VARCHAR(20)  NOT NULL UNIQUE,
  kelas VARCHAR(20)  NOT NULL,
  telp  VARCHAR(20)  NOT NULL,
  email VARCHAR(100)
);

-- Tabel buku
CREATE TABLE buku (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  judul    VARCHAR(150) NOT NULL,
  penulis  VARCHAR(100) NOT NULL,
  kategori VARCHAR(50)  NOT NULL,
  tahun    INT          NOT NULL,
  stok     INT          NOT NULL
);

-- Tabel peminjaman
-- status isinya: 'Dipinjam' atau 'Dikembalikan'
-- (status "Terlambat" dihitung otomatis dari tanggal jatuh tempo)
CREATE TABLE peminjaman (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  anggota_id  INT  NOT NULL,
  buku_id     INT  NOT NULL,
  tgl_pinjam  DATE NOT NULL,
  jatuh_tempo DATE NOT NULL,
  tgl_kembali DATE NULL,
  status      VARCHAR(20) NOT NULL DEFAULT 'Dipinjam'
);

-- Data contoh (sama dengan tampilan desain)
INSERT INTO anggota (nama, nim, kelas, telp, email) VALUES
('Alya Putri',    '260101001', 'IF-1C', '0812 3400 1001', 'alya.putri@kampus.ac.id'),
('Bima Pratama',  '260101002', 'IF-1C', '0812 3400 1002', 'bima.pratama@kampus.ac.id'),
('Citra Nabila',  '260101003', 'IF-1C', '0812 3400 1003', 'citra.nabila@kampus.ac.id'),
('Dimas Saputra', '260101004', 'IF-1C', '0812 3400 1004', 'dimas.saputra@kampus.ac.id'),
('Eka Lestari',   '260101005', 'IF-1C', '0812 3400 1005', 'eka.lestari@kampus.ac.id'),
('Farhan Akbar',  '260101006', 'IF-1C', '0812 3400 1006', 'farhan.akbar@kampus.ac.id');

INSERT INTO buku (judul, penulis, kategori, tahun, stok) VALUES
('Laskar Pelangi',           'Andrea Hirata',         'Fiksi',             2005, 4),
('Bumi Manusia',             'Pramoedya Ananta Toer', 'Fiksi',             1980, 3),
('Filosofi Teras',           'Henry Manampiring',     'Pengembangan diri', 2018, 2),
('Atomic Habits',            'James Clear',           'Pengembangan diri', 2018, 2),
('Dasar Pemrograman Python', 'Budi Raharjo',          'Teknologi',         2018, 1),
('Sejarah Indonesia',        'M. C. Ricklefs',        'Sejarah',           2008, 3);

INSERT INTO peminjaman (anggota_id, buku_id, tgl_pinjam, jatuh_tempo, tgl_kembali, status) VALUES
(1, 1, '2026-10-02', '2026-10-09', '2026-10-09', 'Dikembalikan'),
(3, 6, '2026-10-07', '2026-10-14', '2026-10-14', 'Dikembalikan'),
(5, 3, '2026-10-10', '2026-10-17', '2026-10-16', 'Dikembalikan'),
(6, 1, '2026-10-15', '2026-10-22', '2026-10-22', 'Dikembalikan'),
(1, 2, '2026-10-12', '2026-10-19', NULL, 'Dipinjam'),
(2, 5, '2026-10-15', '2026-10-21', NULL, 'Dipinjam'),
(4, 4, '2026-10-20', '2026-10-27', NULL, 'Dipinjam'),
(3, 1, '2026-10-21', '2026-10-28', NULL, 'Dipinjam');
