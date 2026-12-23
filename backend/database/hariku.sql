-- =====================================================================
-- Database HariKu
-- Cara pakai: buka phpMyAdmin / HeidiSQL, lalu import (jalankan) file ini.
-- File ini membuat database "hariku" beserta tabel dan data contohnya.
-- =====================================================================

DROP DATABASE IF EXISTS hariku;
CREATE DATABASE hariku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hariku;

-- Tabel pengguna: menyimpan akun dan poin permainan (EXP & poin)
CREATE TABLE pengguna (
    id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(50)  NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,          -- disimpan dalam bentuk hash, bukan teks asli
    exp         INT NOT NULL DEFAULT 0,         -- pengalaman, dipakai untuk menghitung level
    poin        INT NOT NULL DEFAULT 0          -- semacam koin, dipakai menukar hadiah
);

-- Tabel kategori: pengelompokan kebiasaan (Ibadah, Belajar, dst)
CREATE TABLE kategori (
    id_kategori   INT AUTO_INCREMENT PRIMARY KEY,
    id_pengguna   INT NOT NULL,
    nama_kategori VARCHAR(50) NOT NULL,
    warna         VARCHAR(7)  NOT NULL DEFAULT '#059669'
);

-- Tabel kebiasaan: kebiasaan harian yang ingin dibangun
CREATE TABLE kebiasaan (
    id_kebiasaan   INT AUTO_INCREMENT PRIMARY KEY,
    id_pengguna    INT NOT NULL,
    id_kategori    INT NULL,
    nama_kebiasaan VARCHAR(100) NOT NULL,
    tingkat        VARCHAR(10)  NOT NULL DEFAULT 'sedang', -- mudah / sedang / sulit
    keterangan     VARCHAR(255) NULL
);

-- Tabel catatan: setiap kali kebiasaan dicentang "selesai", tercatat 1 baris di sini
CREATE TABLE catatan (
    id_catatan   INT AUTO_INCREMENT PRIMARY KEY,
    id_kebiasaan INT NOT NULL,
    id_pengguna  INT NOT NULL,
    tanggal      DATE NOT NULL
);

-- Tabel jadwal: jadwal kegiatan mingguan
CREATE TABLE jadwal (
    id_jadwal   INT AUTO_INCREMENT PRIMARY KEY,
    id_pengguna INT NOT NULL,
    kegiatan    VARCHAR(100) NOT NULL,
    hari        VARCHAR(10)  NOT NULL,          -- Senin s/d Minggu
    jam_mulai   VARCHAR(5)   NOT NULL,          -- contoh 08:00
    jam_selesai VARCHAR(5)   NOT NULL,
    tempat      VARCHAR(100) NULL
);

-- Tabel hadiah: hadiah buatan sendiri yang bisa ditukar dengan poin
CREATE TABLE hadiah (
    id_hadiah   INT AUTO_INCREMENT PRIMARY KEY,
    id_pengguna INT NOT NULL,
    nama_hadiah VARCHAR(100) NOT NULL,
    harga       INT NOT NULL
);

-- ---------------------------------------------------------------------
-- Data contoh. Akun: demo@hariku.test, password: password
-- ---------------------------------------------------------------------
INSERT INTO pengguna (id_pengguna, nama, email, password, exp, poin) VALUES
(1, 'Demo', 'demo@hariku.test', '$2y$12$Ld9NurkfbSObsU4NFKIq0O6Mr92zAXi5AjMaw7n/F4qltN4h8bXzy', 4090, 180);

INSERT INTO kategori (id_kategori, id_pengguna, nama_kategori, warna) VALUES
(1, 1, 'Ibadah', '#059669'),
(2, 1, 'Belajar', '#2563eb'),
(3, 1, 'Kesehatan', '#d97706');

INSERT INTO kebiasaan (id_kebiasaan, id_pengguna, id_kategori, nama_kebiasaan, tingkat, keterangan) VALUES
(1, 1, 1, 'Membaca Al-Qur''an 1 halaman', 'sedang', 'Setelah sholat subuh'),
(2, 1, 1, 'Sholat dhuha', 'mudah', NULL),
(3, 1, 2, 'Coding 1 jam', 'sulit', 'Latihan Vue dan Laravel'),
(4, 1, 2, 'Hafalkan 10 kosakata Arab', 'sedang', NULL),
(5, 1, 3, 'Olahraga 20 menit', 'sedang', 'Jalan kaki atau push up'),
(6, 1, 3, 'Tidur sebelum jam 23.00', 'mudah', NULL);

INSERT INTO jadwal (id_pengguna, kegiatan, hari, jam_mulai, jam_selesai, tempat) VALUES
(1, 'Kuliah Pemrograman Platform Desktop', 'Senin', '08:00', '10:30', 'Lab Komputer'),
(1, 'Praktikum Desktop', 'Selasa', '13:00', '15:00', 'Lab Komputer'),
(1, 'Kajian rutin', 'Rabu', '16:00', '17:30', 'Masjid kampus'),
(1, 'Belajar kelompok', 'Kamis', '19:30', '21:00', 'Online'),
(1, 'Sholat Jumat', 'Jumat', '11:45', '13:00', 'Masjid'),
(1, 'Olahraga pagi', 'Sabtu', '06:00', '07:00', 'Lapangan'),
(1, 'Mengerjakan tugas', 'Minggu', '09:00', '12:00', 'Rumah');

INSERT INTO hadiah (id_pengguna, nama_hadiah, harga) VALUES
(1, 'Main game 1 jam', 60),
(1, 'Jajan es kopi', 120),
(1, 'Beli 1 buku baru', 400);

-- Riwayat 12 minggu terakhir. CURDATE() - INTERVAL n DAY = n hari yang lalu,
-- jadi grafik dan aktivitas 7 hari selalu terisi kapan pun file ini di-import.
INSERT INTO catatan (id_kebiasaan, id_pengguna, tanggal) VALUES
(1, 1, CURDATE() - INTERVAL 84 DAY),
(4, 1, CURDATE() - INTERVAL 84 DAY),
(2, 1, CURDATE() - INTERVAL 82 DAY),
(6, 1, CURDATE() - INTERVAL 82 DAY),
(5, 1, CURDATE() - INTERVAL 81 DAY),
(5, 1, CURDATE() - INTERVAL 79 DAY),
(1, 1, CURDATE() - INTERVAL 77 DAY),
(2, 1, CURDATE() - INTERVAL 77 DAY),
(6, 1, CURDATE() - INTERVAL 77 DAY),
(2, 1, CURDATE() - INTERVAL 76 DAY),
(2, 1, CURDATE() - INTERVAL 75 DAY),
(4, 1, CURDATE() - INTERVAL 75 DAY),
(4, 1, CURDATE() - INTERVAL 74 DAY),
(4, 1, CURDATE() - INTERVAL 72 DAY),
(5, 1, CURDATE() - INTERVAL 71 DAY),
(1, 1, CURDATE() - INTERVAL 70 DAY),
(3, 1, CURDATE() - INTERVAL 70 DAY),
(4, 1, CURDATE() - INTERVAL 70 DAY),
(6, 1, CURDATE() - INTERVAL 70 DAY),
(2, 1, CURDATE() - INTERVAL 69 DAY),
(5, 1, CURDATE() - INTERVAL 69 DAY),
(6, 1, CURDATE() - INTERVAL 68 DAY),
(1, 1, CURDATE() - INTERVAL 67 DAY),
(2, 1, CURDATE() - INTERVAL 67 DAY),
(3, 1, CURDATE() - INTERVAL 67 DAY),
(4, 1, CURDATE() - INTERVAL 67 DAY),
(6, 1, CURDATE() - INTERVAL 67 DAY),
(4, 1, CURDATE() - INTERVAL 66 DAY),
(6, 1, CURDATE() - INTERVAL 66 DAY),
(3, 1, CURDATE() - INTERVAL 65 DAY),
(5, 1, CURDATE() - INTERVAL 65 DAY),
(3, 1, CURDATE() - INTERVAL 64 DAY),
(5, 1, CURDATE() - INTERVAL 64 DAY),
(3, 1, CURDATE() - INTERVAL 63 DAY),
(4, 1, CURDATE() - INTERVAL 63 DAY),
(5, 1, CURDATE() - INTERVAL 63 DAY),
(1, 1, CURDATE() - INTERVAL 62 DAY),
(6, 1, CURDATE() - INTERVAL 62 DAY),
(1, 1, CURDATE() - INTERVAL 61 DAY),
(3, 1, CURDATE() - INTERVAL 61 DAY),
(6, 1, CURDATE() - INTERVAL 61 DAY),
(1, 1, CURDATE() - INTERVAL 59 DAY),
(4, 1, CURDATE() - INTERVAL 59 DAY),
(5, 1, CURDATE() - INTERVAL 59 DAY),
(3, 1, CURDATE() - INTERVAL 58 DAY),
(6, 1, CURDATE() - INTERVAL 58 DAY),
(3, 1, CURDATE() - INTERVAL 57 DAY),
(4, 1, CURDATE() - INTERVAL 57 DAY),
(4, 1, CURDATE() - INTERVAL 56 DAY),
(6, 1, CURDATE() - INTERVAL 56 DAY),
(6, 1, CURDATE() - INTERVAL 55 DAY),
(2, 1, CURDATE() - INTERVAL 54 DAY),
(2, 1, CURDATE() - INTERVAL 53 DAY),
(4, 1, CURDATE() - INTERVAL 53 DAY),
(5, 1, CURDATE() - INTERVAL 53 DAY),
(1, 1, CURDATE() - INTERVAL 52 DAY),
(3, 1, CURDATE() - INTERVAL 52 DAY),
(4, 1, CURDATE() - INTERVAL 52 DAY),
(6, 1, CURDATE() - INTERVAL 52 DAY),
(1, 1, CURDATE() - INTERVAL 51 DAY),
(2, 1, CURDATE() - INTERVAL 50 DAY),
(1, 1, CURDATE() - INTERVAL 49 DAY),
(2, 1, CURDATE() - INTERVAL 49 DAY),
(3, 1, CURDATE() - INTERVAL 49 DAY),
(4, 1, CURDATE() - INTERVAL 49 DAY),
(5, 1, CURDATE() - INTERVAL 49 DAY),
(6, 1, CURDATE() - INTERVAL 49 DAY),
(3, 1, CURDATE() - INTERVAL 48 DAY),
(4, 1, CURDATE() - INTERVAL 48 DAY),
(5, 1, CURDATE() - INTERVAL 48 DAY),
(1, 1, CURDATE() - INTERVAL 47 DAY),
(2, 1, CURDATE() - INTERVAL 47 DAY),
(4, 1, CURDATE() - INTERVAL 47 DAY),
(1, 1, CURDATE() - INTERVAL 46 DAY),
(2, 1, CURDATE() - INTERVAL 46 DAY),
(3, 1, CURDATE() - INTERVAL 46 DAY),
(4, 1, CURDATE() - INTERVAL 46 DAY),
(1, 1, CURDATE() - INTERVAL 45 DAY),
(4, 1, CURDATE() - INTERVAL 45 DAY),
(5, 1, CURDATE() - INTERVAL 45 DAY),
(1, 1, CURDATE() - INTERVAL 44 DAY),
(2, 1, CURDATE() - INTERVAL 44 DAY),
(3, 1, CURDATE() - INTERVAL 44 DAY),
(6, 1, CURDATE() - INTERVAL 44 DAY),
(2, 1, CURDATE() - INTERVAL 43 DAY),
(3, 1, CURDATE() - INTERVAL 43 DAY),
(4, 1, CURDATE() - INTERVAL 43 DAY),
(5, 1, CURDATE() - INTERVAL 43 DAY),
(6, 1, CURDATE() - INTERVAL 43 DAY),
(1, 1, CURDATE() - INTERVAL 42 DAY),
(2, 1, CURDATE() - INTERVAL 42 DAY),
(3, 1, CURDATE() - INTERVAL 42 DAY),
(1, 1, CURDATE() - INTERVAL 41 DAY),
(1, 1, CURDATE() - INTERVAL 40 DAY),
(2, 1, CURDATE() - INTERVAL 40 DAY),
(3, 1, CURDATE() - INTERVAL 40 DAY),
(4, 1, CURDATE() - INTERVAL 40 DAY),
(1, 1, CURDATE() - INTERVAL 38 DAY),
(2, 1, CURDATE() - INTERVAL 38 DAY),
(5, 1, CURDATE() - INTERVAL 38 DAY),
(6, 1, CURDATE() - INTERVAL 38 DAY),
(1, 1, CURDATE() - INTERVAL 37 DAY),
(1, 1, CURDATE() - INTERVAL 36 DAY),
(2, 1, CURDATE() - INTERVAL 36 DAY),
(4, 1, CURDATE() - INTERVAL 36 DAY),
(3, 1, CURDATE() - INTERVAL 35 DAY),
(4, 1, CURDATE() - INTERVAL 35 DAY),
(2, 1, CURDATE() - INTERVAL 34 DAY),
(4, 1, CURDATE() - INTERVAL 34 DAY),
(5, 1, CURDATE() - INTERVAL 34 DAY),
(6, 1, CURDATE() - INTERVAL 34 DAY),
(2, 1, CURDATE() - INTERVAL 33 DAY),
(5, 1, CURDATE() - INTERVAL 33 DAY),
(2, 1, CURDATE() - INTERVAL 32 DAY),
(3, 1, CURDATE() - INTERVAL 32 DAY),
(5, 1, CURDATE() - INTERVAL 32 DAY),
(6, 1, CURDATE() - INTERVAL 32 DAY),
(1, 1, CURDATE() - INTERVAL 31 DAY),
(2, 1, CURDATE() - INTERVAL 31 DAY),
(5, 1, CURDATE() - INTERVAL 31 DAY),
(6, 1, CURDATE() - INTERVAL 31 DAY),
(3, 1, CURDATE() - INTERVAL 30 DAY),
(4, 1, CURDATE() - INTERVAL 30 DAY),
(6, 1, CURDATE() - INTERVAL 30 DAY),
(4, 1, CURDATE() - INTERVAL 29 DAY),
(5, 1, CURDATE() - INTERVAL 29 DAY),
(2, 1, CURDATE() - INTERVAL 28 DAY),
(2, 1, CURDATE() - INTERVAL 27 DAY),
(3, 1, CURDATE() - INTERVAL 27 DAY),
(5, 1, CURDATE() - INTERVAL 27 DAY),
(6, 1, CURDATE() - INTERVAL 27 DAY),
(1, 1, CURDATE() - INTERVAL 26 DAY),
(2, 1, CURDATE() - INTERVAL 26 DAY),
(6, 1, CURDATE() - INTERVAL 26 DAY),
(2, 1, CURDATE() - INTERVAL 25 DAY),
(4, 1, CURDATE() - INTERVAL 25 DAY),
(2, 1, CURDATE() - INTERVAL 24 DAY),
(4, 1, CURDATE() - INTERVAL 24 DAY),
(6, 1, CURDATE() - INTERVAL 24 DAY),
(6, 1, CURDATE() - INTERVAL 23 DAY),
(2, 1, CURDATE() - INTERVAL 22 DAY),
(3, 1, CURDATE() - INTERVAL 22 DAY),
(6, 1, CURDATE() - INTERVAL 22 DAY),
(1, 1, CURDATE() - INTERVAL 21 DAY),
(2, 1, CURDATE() - INTERVAL 21 DAY),
(6, 1, CURDATE() - INTERVAL 21 DAY),
(1, 1, CURDATE() - INTERVAL 20 DAY),
(2, 1, CURDATE() - INTERVAL 20 DAY),
(3, 1, CURDATE() - INTERVAL 20 DAY),
(4, 1, CURDATE() - INTERVAL 20 DAY),
(5, 1, CURDATE() - INTERVAL 20 DAY),
(6, 1, CURDATE() - INTERVAL 20 DAY),
(1, 1, CURDATE() - INTERVAL 19 DAY),
(2, 1, CURDATE() - INTERVAL 19 DAY),
(3, 1, CURDATE() - INTERVAL 19 DAY),
(4, 1, CURDATE() - INTERVAL 19 DAY),
(5, 1, CURDATE() - INTERVAL 19 DAY),
(6, 1, CURDATE() - INTERVAL 19 DAY),
(1, 1, CURDATE() - INTERVAL 18 DAY),
(4, 1, CURDATE() - INTERVAL 18 DAY),
(6, 1, CURDATE() - INTERVAL 18 DAY),
(1, 1, CURDATE() - INTERVAL 17 DAY),
(6, 1, CURDATE() - INTERVAL 17 DAY),
(2, 1, CURDATE() - INTERVAL 16 DAY),
(3, 1, CURDATE() - INTERVAL 16 DAY),
(5, 1, CURDATE() - INTERVAL 16 DAY),
(6, 1, CURDATE() - INTERVAL 16 DAY),
(1, 1, CURDATE() - INTERVAL 15 DAY),
(2, 1, CURDATE() - INTERVAL 15 DAY),
(3, 1, CURDATE() - INTERVAL 15 DAY),
(4, 1, CURDATE() - INTERVAL 15 DAY),
(5, 1, CURDATE() - INTERVAL 15 DAY),
(6, 1, CURDATE() - INTERVAL 15 DAY),
(1, 1, CURDATE() - INTERVAL 14 DAY),
(2, 1, CURDATE() - INTERVAL 14 DAY),
(3, 1, CURDATE() - INTERVAL 14 DAY),
(4, 1, CURDATE() - INTERVAL 14 DAY),
(5, 1, CURDATE() - INTERVAL 14 DAY),
(6, 1, CURDATE() - INTERVAL 14 DAY),
(1, 1, CURDATE() - INTERVAL 13 DAY),
(4, 1, CURDATE() - INTERVAL 13 DAY),
(6, 1, CURDATE() - INTERVAL 13 DAY),
(1, 1, CURDATE() - INTERVAL 12 DAY),
(4, 1, CURDATE() - INTERVAL 12 DAY),
(6, 1, CURDATE() - INTERVAL 12 DAY),
(1, 1, CURDATE() - INTERVAL 11 DAY),
(2, 1, CURDATE() - INTERVAL 11 DAY),
(3, 1, CURDATE() - INTERVAL 11 DAY),
(4, 1, CURDATE() - INTERVAL 11 DAY),
(1, 1, CURDATE() - INTERVAL 10 DAY),
(4, 1, CURDATE() - INTERVAL 10 DAY),
(5, 1, CURDATE() - INTERVAL 10 DAY),
(6, 1, CURDATE() - INTERVAL 10 DAY),
(1, 1, CURDATE() - INTERVAL 9 DAY),
(2, 1, CURDATE() - INTERVAL 9 DAY),
(4, 1, CURDATE() - INTERVAL 9 DAY),
(5, 1, CURDATE() - INTERVAL 9 DAY),
(2, 1, CURDATE() - INTERVAL 8 DAY),
(5, 1, CURDATE() - INTERVAL 8 DAY),
(6, 1, CURDATE() - INTERVAL 8 DAY),
(2, 1, CURDATE() - INTERVAL 7 DAY),
(4, 1, CURDATE() - INTERVAL 7 DAY),
(6, 1, CURDATE() - INTERVAL 7 DAY),
(2, 1, CURDATE() - INTERVAL 6 DAY),
(5, 1, CURDATE() - INTERVAL 6 DAY),
(6, 1, CURDATE() - INTERVAL 6 DAY),
(1, 1, CURDATE() - INTERVAL 5 DAY),
(2, 1, CURDATE() - INTERVAL 5 DAY),
(3, 1, CURDATE() - INTERVAL 5 DAY),
(5, 1, CURDATE() - INTERVAL 5 DAY),
(2, 1, CURDATE() - INTERVAL 4 DAY),
(3, 1, CURDATE() - INTERVAL 4 DAY),
(4, 1, CURDATE() - INTERVAL 4 DAY),
(5, 1, CURDATE() - INTERVAL 4 DAY),
(6, 1, CURDATE() - INTERVAL 4 DAY),
(1, 1, CURDATE() - INTERVAL 3 DAY),
(2, 1, CURDATE() - INTERVAL 3 DAY),
(3, 1, CURDATE() - INTERVAL 3 DAY),
(4, 1, CURDATE() - INTERVAL 3 DAY),
(5, 1, CURDATE() - INTERVAL 3 DAY),
(6, 1, CURDATE() - INTERVAL 3 DAY),
(1, 1, CURDATE() - INTERVAL 2 DAY),
(2, 1, CURDATE() - INTERVAL 2 DAY),
(3, 1, CURDATE() - INTERVAL 2 DAY),
(4, 1, CURDATE() - INTERVAL 2 DAY),
(5, 1, CURDATE() - INTERVAL 2 DAY),
(6, 1, CURDATE() - INTERVAL 2 DAY),
(2, 1, CURDATE() - INTERVAL 1 DAY),
(3, 1, CURDATE() - INTERVAL 1 DAY),
(4, 1, CURDATE() - INTERVAL 1 DAY),
(5, 1, CURDATE() - INTERVAL 1 DAY),
(6, 1, CURDATE() - INTERVAL 1 DAY);
