-- Untuk database BARU (belum punya tabel users)
CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nama          VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          VARCHAR(20)  NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS artikel (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi   TEXT NOT NULL
);

-- ------------------------------------------------------------
-- MIGRASI (hapus tanda komentar) HANYA jika tabel users dari Praktikum 10 (id, nama, email) sudah ada.
-- Pilih database Praktikum 10 di phpMyAdmin sebelum menjalankan.

-- ALTER TABLE users
--     ADD COLUMN password_hash VARCHAR(255) NULL,
--     ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Lewati baris ini jika email sudah UNIQUE.
-- Jika gagal karena ada email ganda, bereskan datanya dulu.
-- ALTER TABLE users ADD UNIQUE (email);

-- Setelah SEMUA akun lama punya hash (atau akun lama dihapus):
-- ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;
