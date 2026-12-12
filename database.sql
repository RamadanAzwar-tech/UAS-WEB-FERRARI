-- database untuk UAS Pemrograman Web Dasar (Scuderia Ferrari)
CREATE DATABASE IF NOT EXISTS db_ferrari;
USE db_ferrari;

-- tabel admin (untuk login)
CREATE TABLE IF NOT EXISTS users (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    username     VARCHAR(50)  NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
);

-- tabel utama (CRUD)
CREATE TABLE IF NOT EXISTS konten (
    id_konten  INT AUTO_INCREMENT PRIMARY KEY,
    judul      VARCHAR(150) NOT NULL,
    kategori   VARCHAR(30)  NOT NULL,
    deskripsi  TEXT         NOT NULL,
    tanggal    DATE         NOT NULL,
    foto       VARCHAR(255) DEFAULT NULL,
    created_at DATETIME     DEFAULT CURRENT_TIMESTAMP
);

-- akun admin: username = admin, password = admin123 (sudah di-hash)
INSERT INTO users (username, password, nama_lengkap)
VALUES (
    'admin',
    '$2y$10$U6kqlrCvi8WzKByV3oAK.ua04RsGWUH7giSN6Ho8WCrfMnNQBWxae',
    'Administrator Ferrari'
);

-- data awal
INSERT INTO konten (judul, kategori, deskripsi, tanggal)
VALUES
(
    'Charles Leclerc',
    'Pembalap',
    'Charles Leclerc adalah pembalap asal Monako yang membela '
    'Scuderia Ferrari sejak tahun 2019. Dia dikenal sangat cepat '
    'saat kualifikasi dan sudah beberapa kali meraih pole position '
    'bersama Ferrari.',
    '2026-01-10'
),
(
    'Lewis Hamilton',
    'Pembalap',
    'Lewis Hamilton bergabung dengan Ferrari mulai musim 2025 '
    'setelah bertahun-tahun di Mercedes. Dia adalah juara dunia '
    'tujuh kali dan membawa banyak pengalaman untuk tim.',
    '2026-01-12'
),
(
    'Ferrari SF-25',
    'Mobil',
    'SF-25 adalah mobil Ferrari untuk musim 2025. Mobil ini '
    'memakai mesin Ferrari dan dikerjakan di pabrik Maranello, '
    'Italia.',
    '2026-01-15'
),
(
    'Sejarah Scuderia Ferrari',
    'Sejarah',
    'Scuderia Ferrari didirikan oleh Enzo Ferrari pada tahun 1929 '
    'dan menjadi satu-satunya tim yang ikut serta di Formula One '
    'sejak musim pertama tahun 1950.',
    '2026-01-20'
),
(
    'Sirkuit Monza dan Tifosi',
    'Berita',
    'Monza dikenal sebagai kandang Ferrari. Setiap balapan di sana, '
    'tribun penuh dengan tifosi yang memakai warna merah dan '
    'mendukung tim kesayangannya.',
    '2026-02-01'
),
(
    'Juara Dunia Ferrari',
    'Sejarah',
    'Ferrari sudah meraih banyak gelar juara dunia konstruktor dan '
    'pembalap, dengan nama-nama besar seperti Alberto Ascari, '
    'Niki Lauda, dan Michael Schumacher.',
    '2026-02-05'
);