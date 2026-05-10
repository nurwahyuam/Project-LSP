-- ============================================================
-- File     : simda.sql
-- Project  : SIMDA - Sistem Manajemen Data Pegawai
-- Database : MySQL
-- Dibuat   : 2025
-- Deskripsi: Script pembuatan database dan tabel pegawai
--            beserta data contoh untuk keperluan demonstrasi.
-- ============================================================

-- Membuat database (jalankan jika belum ada)
CREATE DATABASE IF NOT EXISTS simda
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE simda;

-- ============================================================
-- Tabel: pegawai
-- Deskripsi: Menyimpan data pegawai beserta atribut lengkap
-- ============================================================
DROP TABLE IF EXISTS pegawai;

CREATE TABLE pegawai (
    id               INT          NOT NULL AUTO_INCREMENT,
    nama_pegawai     VARCHAR(100) NOT NULL,
    jenis_kelamin    ENUM('L', 'P') NOT NULL COMMENT 'L=Laki-laki, P=Perempuan',
    pendidikan_terakhir ENUM('SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3') NOT NULL,
    tanggal_lahir    DATE         NOT NULL,
    created_at       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Tabel data pegawai';

-- ============================================================
-- Data Contoh (Seed Data) untuk Demonstrasi Asesor
-- ============================================================
INSERT INTO pegawai (nama_pegawai, jenis_kelamin, pendidikan_terakhir, tanggal_lahir) VALUES
('Ahmad Fauzi',        'L', 'S1',      '1990-03-15'),
('Siti Rahayu',        'P', 'S2',      '1985-07-22'),
('Budi Santoso',       'L', 'SMA/SMK', '1995-11-10'),
('Dewi Lestari',       'P', 'D3',      '1992-05-08'),
('Rudi Hartono',       'L', 'S1',      '1988-09-25'),
('Ani Kusumawati',     'P', 'S1',      '1993-02-14'),
('Eko Prasetyo',       'L', 'SMP',     '1999-08-30'),
('Fitriani Hasanah',   'P', 'S2',      '1987-12-05'),
('Gunawan Susilo',     'L', 'S1',      '1991-04-18'),
('Heni Marlina',       'P', 'SMA/SMK', '1997-06-27'),
('Irwan Setiawan',     'L', 'D3',      '1994-10-12'),
('Julia Ratnasari',    'P', 'S3',      '1982-01-20'),
('Kartono Wibowo',     'L', 'S1',      '1989-07-03'),
('Lina Agustina',      'P', 'S1',      '1996-09-16'),
('Muhamad Rizki',      'L', 'SMA/SMK', '2000-03-28');
