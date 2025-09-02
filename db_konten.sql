-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 02 Sep 2025 pada 06.32
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_konten`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `coway_lighter`
--

CREATE TABLE `coway_lighter` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `inspiration` varchar(255) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `strategy` varchar(50) DEFAULT NULL,
  `pillar` varchar(100) DEFAULT NULL,
  `hook` varchar(100) DEFAULT NULL,
  `needs` varchar(255) DEFAULT NULL,
  `durasi` varchar(100) DEFAULT NULL,
  `komposisi` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `tanggal_posting` date DEFAULT NULL,
  `tanggal_deadline` datetime DEFAULT NULL,
  `link_content` varchar(255) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `reach` int(11) DEFAULT 0,
  `impresi` int(11) DEFAULT 0,
  `likes` int(11) DEFAULT 0,
  `comment` int(11) DEFAULT 0,
  `share` int(11) DEFAULT 0,
  `saves` int(11) DEFAULT 0,
  `new_follower` int(11) DEFAULT 0,
  `frekuensi` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `eikyo`
--

CREATE TABLE `eikyo` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `inspiration` varchar(255) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `strategy` varchar(50) DEFAULT NULL,
  `pillar` varchar(100) DEFAULT NULL,
  `hook` varchar(100) DEFAULT NULL,
  `needs` varchar(255) DEFAULT NULL,
  `durasi` varchar(100) DEFAULT NULL,
  `komposisi` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `tanggal_posting` date DEFAULT NULL,
  `tanggal_deadline` datetime DEFAULT NULL,
  `link_content` varchar(255) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `reach` int(11) DEFAULT 0,
  `impresi` int(11) DEFAULT 0,
  `likes` int(11) DEFAULT 0,
  `comment` int(11) DEFAULT 0,
  `share` int(11) DEFAULT 0,
  `saves` int(11) DEFAULT 0,
  `new_follower` int(11) DEFAULT 0,
  `frekuensi` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `gafi`
--

CREATE TABLE `gafi` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `inspiration` varchar(255) DEFAULT NULL,
  `type` enum('Feed','Reels') DEFAULT NULL,
  `strategy` enum('Branding','Marketing','Selling') DEFAULT NULL,
  `pillar` varchar(255) DEFAULT NULL,
  `hook` enum('FOMO','Provokatif','Statistik','Emotional','Pengetahuan','Kontroversial','Naratif','Visual') DEFAULT NULL,
  `needs` varchar(255) DEFAULT NULL,
  `durasi` varchar(50) DEFAULT NULL,
  `komposisi` text DEFAULT NULL,
  `note` text DEFAULT NULL,
  `tanggal_posting` date DEFAULT NULL,
  `tanggal_deadline` datetime DEFAULT NULL,
  `link_content` varchar(255) DEFAULT NULL,
  `status` enum('Proses Script atau Acc Script','Proses Shooting','Proses Editing','Proses ACCKonten','Terjadwalkan','Terupload') DEFAULT NULL,
  `reach` int(11) DEFAULT 0,
  `impresi` int(11) DEFAULT 0,
  `frekuensi` decimal(10,2) GENERATED ALWAYS AS (case when `reach` > 0 then `impresi` / `reach` else 0 end) STORED,
  `likes` int(11) DEFAULT 0,
  `comment` int(11) DEFAULT 0,
  `share` int(11) DEFAULT 0,
  `saves` int(11) DEFAULT 0,
  `total_engagement` int(11) GENERATED ALWAYS AS (`likes` + `comment` + `share` + `saves`) STORED,
  `new_follower` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `gafi`
--

INSERT INTO `gafi` (`id`, `judul`, `inspiration`, `type`, `strategy`, `pillar`, `hook`, `needs`, `durasi`, `komposisi`, `note`, `tanggal_posting`, `tanggal_deadline`, `link_content`, `status`, `reach`, `impresi`, `likes`, `comment`, `share`, `saves`, `new_follower`) VALUES
(22, 'Tren Fashion 2025 yang Wajib Kamu Punya', 'Majalah Vogue', 'Feed', 'Selling', 'Fashion', 'FOMO', 'Ingin tampil kekinian', 'N/A', 'Gambar', 'Sertakan link produk', '2025-01-05', '2025-01-12 10:00:00', 'link_1', 'Terupload', 350, 700, 30, 5, 2, 4, 8),
(23, 'Cara Cepat Belajar Coding', 'Tutorial YouTube', 'Reels', 'Marketing', 'Edukasi', 'Pengetahuan', 'Ingin upgrade skill', '00:45', 'Video', 'Sertakan referensi', '2025-02-10', '2025-02-17 12:00:00', 'link_2', 'Terupload', 420, 850, 45, 8, 3, 6, 12),
(24, 'Kuliner Viral yang Bikin Ngiler', 'Food Vlogger', 'Feed', 'Branding', 'Gaya Hidup', 'Visual', 'Cari tempat makan baru', 'N/A', 'Gambar', 'Tampilkan visual yang menarik', '2025-03-15', '2025-03-22 14:30:00', 'link_3', 'Terupload', 280, 560, 20, 4, 1, 2, 5),
(25, 'Berani Tampil Beda, Mengapa Harus Sama?', 'Debat Publik', 'Reels', 'Branding', 'Inspirasi', 'Kontroversial', 'Cari motivasi', '00:30', 'Video', 'Narasi yang kuat', '2025-04-01', '2025-04-08 16:00:00', 'link_4', 'Terupload', 500, 1000, 60, 15, 5, 8, 15),
(26, 'Perjalanan Sukses Pengusaha Muda', 'Biografi Pengusaha', 'Feed', 'Marketing', 'Karir', 'Naratif', 'Ingin memulai bisnis', 'N/A', 'Gambar', 'Cerita dalam beberapa slide', '2025-05-05', '2025-05-12 10:00:00', 'link_5', 'Terupload', 310, 620, 25, 6, 2, 3, 7),
(27, 'Data Terbaru: 80% Orang Tidak Tahu', 'Laporan Statistik', 'Reels', 'Branding', 'Edukasi', 'Statistik', 'Ingin tahu fakta baru', '00:50', 'Video', 'Grafik yang jelas', '2025-06-10', '2025-06-17 12:00:00', 'link_6', 'Terupload', 400, 800, 35, 7, 3, 5, 10),
(28, 'Penyebab Kulit Kusam yang Bikin Galau', 'Dokter Kulit', 'Feed', 'Selling', 'Kecantikan', 'Emotional', 'Ingin atasi masalah kulit', 'N/A', 'Gambar', 'Tampilkan testimoni', '2025-07-15', '2025-07-22 14:30:00', 'link_7', 'Terjadwalkan', 0, 0, 0, 0, 0, 0, 0),
(29, 'Jangan Sampai Ketinggalan Promo Ini!', 'Promo Toko', 'Reels', 'Marketing', 'Promosi', 'FOMO', 'Cari diskon', '00:25', 'Video', 'Tuliskan kode promo', '2025-08-01', '2025-08-08 16:00:00', 'link_8', 'Terjadwalkan', 0, 0, 0, 0, 0, 0, 0),
(30, 'Kenapa Pendidikan Mahal di Indonesia?', 'Opini Publik', 'Feed', 'Branding', 'How-To', 'Provokatif', 'Ingin berdiskusi', 'N/A', 'Gambar', 'Ajak audiens berpendapat', '2025-08-20', '2025-08-27 10:00:00', 'link_9', 'Proses Shooting', 0, 0, 0, 0, 0, 0, 0),
(31, 'Tren Outfit Kondangan', 'Fashion Show', 'Reels', 'Marketing', 'Creative', 'Visual', 'Cari ide outfit kondangan', '00:40', 'Video', 'Sertakan link produk', '2025-09-05', '2025-09-12 12:00:00', 'link_10', 'Proses ACCKonten', 0, 0, 0, 0, 0, 0, 0),
(32, 'Manfaat Puasa Intermiten untuk Kesehatan', 'Jurnal Kesehatan', 'Feed', 'Branding', 'Kesehatan', 'Pengetahuan', 'Ingin hidup lebih sehat', 'N/A', 'Gambar', 'Tuliskan poin-poin penting', '2025-09-20', '2025-09-27 14:30:00', 'link_11', 'Proses Editing', 0, 0, 0, 0, 0, 0, 0),
(33, 'Investasi Awal Tahun yang Menguntungkan', 'Financial Planner', 'Reels', 'Selling', 'Keuangan', 'FOMO', 'Ingin mulai investasi', '00:55', 'Video', 'Sertakan nama aplikasi', '2025-10-01', '2025-10-08 16:00:00', 'link_12', 'Proses Editing', 0, 0, 0, 0, 0, 0, 0),
(34, 'Kisah Haru di Balik Layar', 'Cerita Relawan', 'Feed', 'Branding', 'Kemanusiaan', 'Emotional', 'Cari cerita inspiratif', 'N/A', 'Gambar', 'Teks naratif panjang', '2025-10-15', '2025-10-22 10:00:00', 'link_13', 'Proses Shooting', 0, 0, 0, 0, 0, 0, 0),
(35, 'Resep Masakan Rumahan yang Viral', 'Food Blogger', 'Reels', 'Marketing', 'Kuliner', 'Visual', 'Ingin coba resep baru', '00:50', 'Video', 'Tampilkan proses masak', '2025-11-01', '2025-11-08 12:00:00', 'link_14', 'Proses Shooting', 0, 0, 0, 0, 0, 0, 0),
(36, 'Berapa Gaji Ideal untuk Fresh Graduate?', 'Data BPS', 'Feed', 'Branding', 'Karir', 'Statistik', 'Penasaran dengan gaji', 'N/A', 'Gambar', 'Infografis yang mudah dibaca', '2025-11-15', '2025-11-22 14:30:00', 'link_15', 'Proses Shooting', 0, 0, 0, 0, 0, 0, 0),
(37, 'Mitos vs Fakta Olahraga', 'Personal Trainer', 'Reels', 'Branding', 'Kesehatan', 'Pengetahuan', 'Ingin tahu fakta olahraga', '00:40', 'Video', 'Sebutkan sumber yang valid', '2025-12-01', '2025-12-08 16:00:00', 'link_16', 'Proses Script atau Acc Script', 0, 0, 0, 0, 0, 0, 0),
(38, 'Kenapa Generasi Z Sering Disebut Malas?', 'Opini Sosiolog', 'Feed', 'Branding', 'Sosial', 'Provokatif', 'Ingin tahu sudut pandang lain', 'N/A', 'Gambar', 'Berikan sudut pandang berimbang', '2025-12-15', '2025-12-22 10:00:00', 'link_17', 'Proses Script atau Acc Script', 0, 0, 0, 0, 0, 0, 0),
(39, 'Kisah Pejuang LDR yang Bikin Baper', 'Pengalaman Pribadi', 'Reels', 'Branding', 'Inspirasi', 'Naratif', 'Cari cerita romantis', '00:50', 'Video', 'Gunakan musik yang sesuai', '2025-12-25', '2025-12-30 12:00:00', 'link_18', 'Proses Script atau Acc Script', 0, 0, 0, 0, 0, 0, 0),
(40, 'Review Gadget Terbaru', 'Tech Influencer', 'Feed', 'Marketing', 'Teknologi', 'Visual', 'Ingin beli gadget baru', 'N/A', 'Gambar', 'Tampilkan spesifikasi produk', '2025-01-20', '2025-01-27 14:30:00', 'link_19', 'Proses Script atau Acc Script', 0, 0, 0, 0, 0, 0, 0),
(41, 'Tips Berkomunikasi yang Efektif', 'Trainer Komunikasi', 'Reels', 'Selling', 'Edukasi', 'Pengetahuan', 'Ingin jago komunikasi', '00:45', 'Video', 'Berikan contoh', '2025-02-28', '2025-03-07 16:00:00', 'link_20', 'Proses Editing', 0, 0, 0, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `konten`
--

CREATE TABLE `konten` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `inspiration` varchar(255) DEFAULT NULL,
  `type` enum('Feed','Reels') DEFAULT NULL,
  `strategy` enum('Branding','Marketing','Selling') DEFAULT NULL,
  `pillar` varchar(255) DEFAULT NULL,
  `hook` enum('FOMO','Provokatif','Statistik','Emotional','Pengetahuan','Kontroversial','Naratif','Visual') DEFAULT NULL,
  `needs` varchar(255) DEFAULT NULL,
  `durasi` varchar(50) DEFAULT NULL,
  `komposisi` text DEFAULT NULL,
  `note` text DEFAULT NULL,
  `tanggal_posting` date DEFAULT NULL,
  `tanggal_deadline` datetime DEFAULT NULL,
  `link_content` varchar(255) DEFAULT NULL,
  `status` enum('Proses Script atau Acc Script','Proses Shooting','Proses Editing','Proses ACCKonten','Terjadwalkan','Terupload') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `konten`
--

INSERT INTO `konten` (`id`, `judul`, `inspiration`, `type`, `strategy`, `pillar`, `hook`, `needs`, `durasi`, `komposisi`, `note`, `tanggal_posting`, `tanggal_deadline`, `link_content`, `status`) VALUES
(29, 'INI JUDUL', 'asdasd', 'Feed', 'Branding', 'INI PILLAR', 'FOMO', 'INI NEEDS', 'INI Durasi', 'INI KOMPOSISI', 'INI NOTE', '2025-09-22', '2025-08-22 10:12:51', 'dada', 'Proses Script atau Acc Script');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lgtr`
--

CREATE TABLE `lgtr` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `inspiration` varchar(255) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `strategy` varchar(50) DEFAULT NULL,
  `pillar` varchar(100) DEFAULT NULL,
  `hook` varchar(100) DEFAULT NULL,
  `needs` varchar(255) DEFAULT NULL,
  `durasi` varchar(100) DEFAULT NULL,
  `komposisi` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `tanggal_posting` date DEFAULT NULL,
  `tanggal_deadline` datetime DEFAULT NULL,
  `link_content` varchar(255) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `reach` int(11) DEFAULT 0,
  `impresi` int(11) DEFAULT 0,
  `likes` int(11) DEFAULT 0,
  `comment` int(11) DEFAULT 0,
  `share` int(11) DEFAULT 0,
  `saves` int(11) DEFAULT 0,
  `new_follower` int(11) DEFAULT 0,
  `frekuensi` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `lite_cc`
--

CREATE TABLE `lite_cc` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `inspiration` varchar(255) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `strategy` varchar(50) DEFAULT NULL,
  `pillar` varchar(100) DEFAULT NULL,
  `hook` varchar(100) DEFAULT NULL,
  `needs` varchar(255) DEFAULT NULL,
  `durasi` varchar(100) DEFAULT NULL,
  `komposisi` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `tanggal_posting` date DEFAULT NULL,
  `tanggal_deadline` datetime DEFAULT NULL,
  `link_content` varchar(255) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `reach` int(11) DEFAULT 0,
  `impresi` int(11) DEFAULT 0,
  `likes` int(11) DEFAULT 0,
  `comment` int(11) DEFAULT 0,
  `share` int(11) DEFAULT 0,
  `saves` int(11) DEFAULT 0,
  `new_follower` int(11) DEFAULT 0,
  `frekuensi` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `nabur`
--

CREATE TABLE `nabur` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `inspiration` varchar(255) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `strategy` varchar(50) DEFAULT NULL,
  `pillar` varchar(100) DEFAULT NULL,
  `hook` varchar(100) DEFAULT NULL,
  `needs` varchar(255) DEFAULT NULL,
  `durasi` varchar(100) DEFAULT NULL,
  `komposisi` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `tanggal_posting` date DEFAULT NULL,
  `tanggal_deadline` datetime DEFAULT NULL,
  `link_content` varchar(255) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `reach` int(11) DEFAULT 0,
  `impresi` int(11) DEFAULT 0,
  `likes` int(11) DEFAULT 0,
  `comment` int(11) DEFAULT 0,
  `share` int(11) DEFAULT 0,
  `saves` int(11) DEFAULT 0,
  `new_follower` int(11) DEFAULT 0,
  `frekuensi` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `nabur`
--

INSERT INTO `nabur` (`id`, `judul`, `inspiration`, `type`, `strategy`, `pillar`, `hook`, `needs`, `durasi`, `komposisi`, `note`, `tanggal_posting`, `tanggal_deadline`, `link_content`, `status`, `reach`, `impresi`, `likes`, `comment`, `share`, `saves`, `new_follower`, `frekuensi`) VALUES
(1, 'cl5', 'https://yt', 'Reels', 'Branding', 'User Experiance', 'Statistik', 'khusus', '2:30', 'WDASCXZ', 'NOTED', '2025-08-28', '2025-08-30 11:59:00', 'https://youtu.be/Q1xJdoHrTj4?si=gAX77k82M2gLYFJ4', 'Proses Script atau Acc Script', 0, 0, 0, 0, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pdc`
--

CREATE TABLE `pdc` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `inspiration` varchar(255) DEFAULT NULL,
  `type` enum('Feed','Reels') DEFAULT NULL,
  `strategy` enum('Branding','Marketing','Selling') DEFAULT NULL,
  `pillar` varchar(255) DEFAULT NULL,
  `hook` enum('FOMO','Provokatif','Statistik','Emotional','Pengetahuan','Kontroversial','Naratif','Visual') DEFAULT NULL,
  `needs` varchar(255) DEFAULT NULL,
  `durasi` varchar(50) DEFAULT NULL,
  `komposisi` text DEFAULT NULL,
  `note` text DEFAULT NULL,
  `tanggal_posting` date DEFAULT NULL,
  `tanggal_deadline` datetime DEFAULT NULL,
  `link_content` varchar(255) DEFAULT NULL,
  `status` enum('Proses Script atau Acc Script','Proses Shooting','Proses Editing','Proses ACCKonten','Terjadwalkan','Terupload') DEFAULT NULL,
  `reach` int(11) DEFAULT 0,
  `impresi` int(11) DEFAULT 0,
  `frekuensi` decimal(10,2) GENERATED ALWAYS AS (case when `reach` > 0 then `impresi` / `reach` else 0 end) STORED,
  `likes` int(11) DEFAULT 0,
  `comment` int(11) DEFAULT 0,
  `share` int(11) DEFAULT 0,
  `saves` int(11) DEFAULT 0,
  `total_engagement` int(11) GENERATED ALWAYS AS (`likes` + `comment` + `share` + `saves`) STORED,
  `new_follower` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pdc`
--

INSERT INTO `pdc` (`id`, `judul`, `inspiration`, `type`, `strategy`, `pillar`, `hook`, `needs`, `durasi`, `komposisi`, `note`, `tanggal_posting`, `tanggal_deadline`, `link_content`, `status`, `reach`, `impresi`, `likes`, `comment`, `share`, `saves`, `new_follower`) VALUES
(2, 'HSHSHHSHSH', 'ADADAD', 'Reels', 'Selling', 'Funcional + CTA', 'Pengetahuan', 'ADSWDASC', 'DASCX', 'WDASCXZ', 'WASCXZ', '2025-08-11', '0000-00-00 00:00:00', 'DSA', 'Proses Editing', 51, 187, 0, 0, 0, 0, 0),
(3, 'jdul', 'https://yt', 'Reels', 'Marketing', 'Creative', 'Emotional', 'test', 'test', 'WDASCXZ', 'note', '2025-08-27', '2025-09-01 15:01:00', 'https://youtu.be/Q1xJdoHrTj4?si=gAX77k82M2gLYFJ4', 'Proses Script atau Acc Script', 60, 200, 33, 10, 5, 11, 8),
(7, 'Good Food Hits', 'https://yt', 'Feed', 'Marketing', 'Inspiration', 'Emotional', 'neeeefds', '50s', 'komposisi', 'notte', '2025-08-19', '2025-08-29 03:20:00', 'dada', 'Terjadwalkan', 38, 202, 0, 0, 0, 0, 0),
(8, 'data 4', 'hdaiywqwdf', 'Reels', 'Branding', 'FOMO', 'Kontroversial', 'neeeefds', '50s', 'komposisi', 'notte', '2025-08-12', '0000-00-00 00:00:00', 'asdmasdnasd', 'Proses Script atau Acc Script', 173, 242, 0, 0, 0, 0, 0),
(9, 'sdasd', 'wdasxz', 'Reels', 'Marketing', 'Testimoni', 'Pengetahuan', 'ewfdscx', 'rwfcsxz', 'rewfsdc', 'fasfsaf', '2025-08-26', '2025-08-27 00:00:00', 'dsadas', 'Proses Script atau Acc Script', 53, 222, 4, 0, 0, 1, 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `raddine`
--

CREATE TABLE `raddine` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `inspiration` varchar(255) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `strategy` varchar(50) DEFAULT NULL,
  `pillar` varchar(100) DEFAULT NULL,
  `hook` varchar(100) DEFAULT NULL,
  `needs` varchar(255) DEFAULT NULL,
  `durasi` varchar(100) DEFAULT NULL,
  `komposisi` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `tanggal_posting` date DEFAULT NULL,
  `tanggal_deadline` datetime DEFAULT NULL,
  `link_content` varchar(255) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `reach` int(11) DEFAULT 0,
  `impresi` int(11) DEFAULT 0,
  `likes` int(11) DEFAULT 0,
  `comment` int(11) DEFAULT 0,
  `share` int(11) DEFAULT 0,
  `saves` int(11) DEFAULT 0,
  `new_follower` int(11) DEFAULT 0,
  `frekuensi` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `reunion`
--

CREATE TABLE `reunion` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `inspiration` varchar(255) DEFAULT NULL,
  `type` enum('Feed','Reels') DEFAULT NULL,
  `strategy` enum('Branding','Marketing','Selling') DEFAULT NULL,
  `pillar` varchar(255) DEFAULT NULL,
  `hook` enum('FOMO','Provokatif','Statistik','Emotional','Pengetahuan','Kontroversial','Naratif','Visual') DEFAULT NULL,
  `needs` varchar(255) DEFAULT NULL,
  `durasi` varchar(50) DEFAULT NULL,
  `komposisi` text DEFAULT NULL,
  `note` text DEFAULT NULL,
  `tanggal_posting` date DEFAULT NULL,
  `tanggal_deadline` datetime DEFAULT NULL,
  `link_content` varchar(255) DEFAULT NULL,
  `status` enum('Proses Script atau Acc Script','Proses Shooting','Proses Editing','Proses ACCKonten','Terjadwalkan','Terupload') DEFAULT NULL,
  `reach` int(11) DEFAULT 0,
  `impresi` int(11) DEFAULT 0,
  `frekuensi` decimal(10,2) GENERATED ALWAYS AS (case when `reach` > 0 then `impresi` / `reach` else 0 end) STORED,
  `likes` int(11) DEFAULT 0,
  `comment` int(11) DEFAULT 0,
  `share` int(11) DEFAULT 0,
  `saves` int(11) DEFAULT 0,
  `total_engagement` int(11) GENERATED ALWAYS AS (`likes` + `comment` + `share` + `saves`) STORED,
  `new_follower` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `reunion`
--

INSERT INTO `reunion` (`id`, `judul`, `inspiration`, `type`, `strategy`, `pillar`, `hook`, `needs`, `durasi`, `komposisi`, `note`, `tanggal_posting`, `tanggal_deadline`, `link_content`, `status`, `reach`, `impresi`, `likes`, `comment`, `share`, `saves`, `new_follower`) VALUES
(1, '', '', 'Feed', 'Marketing', 'Education', 'Statistik', '', '', '', '', '0000-00-00', '0000-00-00 00:00:00', '', 'Proses Editing', 0, 0, 14, 15, 15, 16, 11),
(2, 'gerg', 'adasd', 'Feed', 'Marketing', 'FOMO', '', 'khusus', '2:30', 'komposisi', 'NOTED', '2025-08-22', '2025-08-28 00:00:00', 'desds', 'Proses Shooting', 0, 0, 0, 0, 0, 0, 0),
(3, 'data 4', 'https://yt', 'Reels', 'Marketing', 'Creative', 'Statistik', 'neeeefds', '2:30', 'komposisi', 'WASCXZ', '2025-08-01', '2025-08-02 09:15:00', 'https://www.google.com/search?q=inspira&rlz=1C1UEAD_enID1097ID1097&oq=inspira&gs_lcrp=EgZjaHJvbWUyBggAEEUYOTIKCAEQABixAxiABDIQCAIQLhivARjHARiABBiYBTIHCAMQABiABDIHCAQQABiABDINCAUQLhivARjHARiABDIHCAYQABiABDIHCAcQABiABDINCAgQLhivARjHARiABDIHCAkQABiABNIBCDM1N', 'Proses ACCKonten', 67, 196, 2, 0, 0, 1, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `texal`
--

CREATE TABLE `texal` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `inspiration` varchar(255) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `strategy` varchar(50) DEFAULT NULL,
  `pillar` varchar(100) DEFAULT NULL,
  `hook` varchar(100) DEFAULT NULL,
  `needs` varchar(255) DEFAULT NULL,
  `durasi` varchar(100) DEFAULT NULL,
  `komposisi` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `tanggal_posting` date DEFAULT NULL,
  `tanggal_deadline` datetime DEFAULT NULL,
  `link_content` varchar(255) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `reach` int(11) DEFAULT 0,
  `impresi` int(11) DEFAULT 0,
  `likes` int(11) DEFAULT 0,
  `comment` int(11) DEFAULT 0,
  `share` int(11) DEFAULT 0,
  `saves` int(11) DEFAULT 0,
  `new_follower` int(11) DEFAULT 0,
  `frekuensi` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$GNpJtKAUq2qjGIPgA.aFJe997hK9hJOO0CB1.drsV.Vojtcpn5FG6', '2025-08-28 04:54:49'),
(2, 'cl1', '$2y$10$GNpJtKAUq2qjGIPgA.aFJe997hK9hJOO0CB1.drsV.Vojtcpn5FG6', '2025-08-28 04:54:49'),
(3, 'cl2', '$2y$10$GNpJtKAUq2qjGIPgA.aFJe997hK9hJOO0CB1.drsV.Vojtcpn5FG6', '2025-08-28 04:54:49'),
(4, 'cl3', '$2y$10$GNpJtKAUq2qjGIPgA.aFJe997hK9hJOO0CB1.drsV.Vojtcpn5FG6\r\n', '2025-08-28 04:54:49'),
(5, 'ramza', '$2y$10$GNpJtKAUq2qjGIPgA.aFJe997hK9hJOO0CB1.drsV.Vojtcpn5FG6', '2025-08-28 06:21:28');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `coway_lighter`
--
ALTER TABLE `coway_lighter`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `eikyo`
--
ALTER TABLE `eikyo`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `gafi`
--
ALTER TABLE `gafi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `konten`
--
ALTER TABLE `konten`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `lgtr`
--
ALTER TABLE `lgtr`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `lite_cc`
--
ALTER TABLE `lite_cc`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `nabur`
--
ALTER TABLE `nabur`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pdc`
--
ALTER TABLE `pdc`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `raddine`
--
ALTER TABLE `raddine`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `reunion`
--
ALTER TABLE `reunion`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `texal`
--
ALTER TABLE `texal`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `coway_lighter`
--
ALTER TABLE `coway_lighter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `eikyo`
--
ALTER TABLE `eikyo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `gafi`
--
ALTER TABLE `gafi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT untuk tabel `konten`
--
ALTER TABLE `konten`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT untuk tabel `lgtr`
--
ALTER TABLE `lgtr`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `lite_cc`
--
ALTER TABLE `lite_cc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `nabur`
--
ALTER TABLE `nabur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pdc`
--
ALTER TABLE `pdc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `raddine`
--
ALTER TABLE `raddine`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `reunion`
--
ALTER TABLE `reunion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `texal`
--
ALTER TABLE `texal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
