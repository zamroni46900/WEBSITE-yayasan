-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 10 Jul 2024 pada 18.15
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_yayasan`
--

DELIMITER $$
--
-- Prosedur
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `update_view_santri_terdaftar` ()   BEGIN
    -- Hapus view yang ada jika sudah ada
    DROP VIEW IF EXISTS view_santri_terdaftar;
    
    -- Buat ulang view dengan kondisi baru
    CREATE VIEW view_santri_terdaftar AS
    SELECT
        nomor_induk,
        nama_santri,
        TTL,
        alamat,
        pembelajaran,
        status_daftar,
        foto_santri,
        CASE
            WHEN status_daftar = 'DITERIMA' THEN 'AKTIF'
        END AS kategori
    FROM
        data_santri
    WHERE
        status_daftar IN ('TERDAFTAR', 'DITERIMA');
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_admin` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_admin`, `username`, `password`) VALUES
(1, 'Hasan', 'hasan', 'hasan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

CREATE TABLE `berita` (
  `id_berita` int(11) NOT NULL,
  `judul_berita` varchar(255) NOT NULL,
  `foto_berita` varchar(255) NOT NULL,
  `tanggal_pelaksanaan` date NOT NULL,
  `deskripsi_berita` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `berita`
--

INSERT INTO `berita` (`id_berita`, `judul_berita`, `foto_berita`, `tanggal_pelaksanaan`, `deskripsi_berita`) VALUES
(2, 'Ngaji Outdoor', 'Ponpes.png', '2018-06-08', 'Kegiatan Ngaji Outdoor ini memngimplementasikan Program kerja TQP Yayasan Griya Nurul Qur\'an yang bertujuan untuk meningkatkan taraf belajar santri di TPQ ');

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_pengajar`
--

CREATE TABLE `data_pengajar` (
  `id_pengajar` int(11) NOT NULL,
  `nomor_induk_pengajar` varchar(255) NOT NULL,
  `nama_pengajar` varchar(255) NOT NULL,
  `alamat_pengajar` varchar(255) NOT NULL,
  `pendidikan_terakhir` varchar(255) NOT NULL,
  `no_hp` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `pembelajaran` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_pengajar`
--

INSERT INTO `data_pengajar` (`id_pengajar`, `nomor_induk_pengajar`, `nama_pengajar`, `alamat_pengajar`, `pendidikan_terakhir`, `no_hp`, `status`, `pembelajaran`) VALUES
(1, '170010023001', 'Muhammad Ihsan', 'Lamongan, Jawa Timur', 'S1 PENDIDIKAN ISLAM', '081259700033', 'AKTIF', 'MADRASAH DINIYAH'),
(2, '180020023003', 'Miftahkul Jannah', 'Lamongan, Jawa Timur', 'S1 ILMU FIQIH', '087543638002', 'AKTIF', 'TPQ'),
(3, '170010023909', 'Hendy', 'Gresik, Jawa Timur', 'MA', '098765349002', 'AKTIF', 'TAHSINUL QUR\'AN');

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_santri`
--

CREATE TABLE `data_santri` (
  `id` int(255) NOT NULL,
  `nomor_induk` char(255) NOT NULL,
  `nama_santri` varchar(250) NOT NULL,
  `jenis_kelamin` varchar(20) NOT NULL,
  `TTL` varchar(255) NOT NULL,
  `status_anak` varchar(20) NOT NULL,
  `jumlah_saudara` varchar(5) NOT NULL,
  `alamat` varchar(250) NOT NULL,
  `nama_ortu` varchar(250) NOT NULL,
  `pendidikan_ortu` varchar(50) NOT NULL,
  `pekerjaan_ortu` varchar(50) NOT NULL,
  `alamat_ortu` varchar(255) NOT NULL,
  `no_telp` varchar(20) NOT NULL,
  `status_daftar` varchar(255) NOT NULL,
  `pembelajaran` varchar(255) NOT NULL,
  `foto_santri` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_santri`
--

INSERT INTO `data_santri` (`id`, `nomor_induk`, `nama_santri`, `jenis_kelamin`, `TTL`, `status_anak`, `jumlah_saudara`, `alamat`, `nama_ortu`, `pendidikan_ortu`, `pekerjaan_ortu`, `alamat_ortu`, `no_telp`, `status_daftar`, `pembelajaran`, `foto_santri`) VALUES
(20, '41732974', 'Yohan Fadhillah Jibraltar', 'Laki-Laki', 'Kediri,05 Oktober 2002', 'Kandung', '1', 'Nganjuk, Jawa Timur', 'Anwar Hariyono', 'S1 HUKUM', 'Pekerja Swasta', 'Nganjuk, Jawa Timur', '085730028127', 'DITERIMA', 'TPQ', '6680df19380d2.png'),
(21, '13711075', 'Syifa Al-Qori', 'Perempuan', 'Surabaya, 09 Januari 2003', 'Kandung', '2', 'Sidoarjo, Jawa Timur', 'Budi', 'S1 MULTIMEDIA TERAPAN', 'Pekerja Swasta', 'Sidoarjo, Jawa Timur', '098764749003', 'DITERIMA', 'Pondok Pesantren', '6680c63444315.png'),
(23, '10530317', 'Arga Al-Najib', 'Laki-Laki', 'Surabaya, 09 Januari 2003', 'Kandung', '1', 'Surabaya, Jawa Timur', 'Mahmudah', 'S1 HUKUM PIDANA', 'Pekerja Swasta', 'Surabaya, Jawa Timur', '098764749090', 'MENDAFTAR', 'Tahsinul Quran', '6680c7afc614e.png'),
(24, '15987100', 'Fajar Anshori', 'Laki-Laki', 'Sidoarjo, 10 Mei 2003', 'Kandung', '2', 'Surabaya, Jawa Timur', 'Sai', 'SMA', 'Pekerja Swasta', 'Surabaya, Jawa Timur', '089730456121', 'DITERIMA', 'Madrasah Diniyah', '6682b7b0e3ed7.png'),
(25, '18180062', 'Hakim', 'Laki-Laki', 'Surabaya, 10 Juli 2003', 'Kandung', '3', 'Surabaya, Jawa Timur', 'Supriadi', 'SMA', 'Pekerja Swasta', 'Surabaya, Jawa Timur', '081234948112', 'MENDAFTAR', 'Tahsinul Quran', '6682ba67b57c4.png'),
(26, '92479320', 'Misbachul Munir', 'Laki-Laki', 'Sidoarjo, 18 Oktober 2002', 'Kandung', '3', 'Sidoarjo, Jawa Timur', 'Mufdah', 'SI ILMU KOMUNIKASI', 'Pekerja Swasta', 'Sidoarjo, Jawa Timur', '081230046598', 'MENDAFTAR', 'Pondok Pesantren', '6682ba43ba65b.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri`
--

CREATE TABLE `galeri` (
  `id_galeri` int(11) NOT NULL,
  `nomor_antre` varchar(20) NOT NULL,
  `judul_galeri` varchar(255) NOT NULL,
  `foto_galeri` varchar(255) NOT NULL,
  `tanggal_uploud` datetime NOT NULL,
  `deskripsi_galeri` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `galeri`
--

INSERT INTO `galeri` (`id_galeri`, `nomor_antre`, `judul_galeri`, `foto_galeri`, `tanggal_uploud`, `deskripsi_galeri`) VALUES
(7, 'fnlKIyqwZx', 'Galeri1', '6682cd91c8c3f.png', '2024-06-30 06:48:00', 'test2 adalah percobaan testing fitur dinamis dengan koordinasi system dinamis serta data dinamis'),
(8, 'P17jCgCQfU', 'Galeri5', '6682cd7f70631.png', '2024-06-30 07:43:00', 'shiballllllllll!!!!!!'),
(9, 'tunh6GechN', 'Galeri6', '6682cd6ceec05.png', '2024-06-30 07:53:00', 'baru 1 adalah percobaan dalam rangka blackbox testing dst'),
(10, 'Wr9eXvMbba', 'Galeri2', '6682c79f6b5e0.png', '2024-07-01 22:12:00', 'Baru Galeri 2'),
(11, 'HnTptPhFR4', 'Galeri3', '6682c7ea0d0a8.png', '2024-07-01 22:14:00', 'Baru Galeri 3');

-- --------------------------------------------------------

--
-- Struktur dari tabel `media`
--

CREATE TABLE `media` (
  `id_media` int(11) NOT NULL,
  `nomor_antre` varchar(255) NOT NULL,
  `nama_media` varchar(255) NOT NULL,
  `tahun` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `media`
--

INSERT INTO `media` (`id_media`, `nomor_antre`, `nama_media`, `tahun`) VALUES
(1, 'YGNQ001', 'TPQ', '2016'),
(2, 'YGNQ002', 'Tahsinul Qur\'an', '2017'),
(3, 'YGNQ003', 'Madrasah Diniyah', '2018'),
(4, 'YGNQ004', 'Pondok Pesantren', '2015');

-- --------------------------------------------------------

--
-- Struktur dari tabel `saran`
--

CREATE TABLE `saran` (
  `id_saran` int(11) NOT NULL,
  `kode_pesan` varchar(225) NOT NULL,
  `nama` varchar(225) NOT NULL,
  `email` varchar(225) NOT NULL,
  `subjek` varchar(225) NOT NULL,
  `pesan` longtext NOT NULL,
  `tgl_diterima` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `saran`
--

INSERT INTO `saran` (`id_saran`, `kode_pesan`, `nama`, `email`, `subjek`, `pesan`, `tgl_diterima`) VALUES
(0, 'MSGsRWBFZWuuy', 'Yohan', 'yohanfadhillah65@gmail.com', 'Saran dan Masukan', 'TEST 1', '2024-07-02 17:25:00'),
(0, 'MSGoRLFYKFWEX', 'Hasan', 'Hasan@gmail.com', 'Saran dan Masukan 2', 'Test 2', '2024-07-04 11:36:00'),
(0, 'MSGIkgPb2I4Fx', 'Hasan', 'MisbachulMunir003@gmail.com', 'Saran dan Masukan 3', 'afdgfhgch', '2024-07-04 16:00:00');

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `view_santri_diterima`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `view_santri_diterima` (
`id` int(255)
,`nomor_induk` char(255)
,`nama_santri` varchar(250)
,`TTL` varchar(255)
,`alamat` varchar(250)
,`pembelajaran` varchar(255)
,`status_daftar` varchar(255)
,`foto_santri` varchar(250)
);

-- --------------------------------------------------------

--
-- Struktur untuk view `view_santri_diterima`
--
DROP TABLE IF EXISTS `view_santri_diterima`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_santri_diterima`  AS SELECT `data_santri`.`id` AS `id`, `data_santri`.`nomor_induk` AS `nomor_induk`, `data_santri`.`nama_santri` AS `nama_santri`, `data_santri`.`TTL` AS `TTL`, `data_santri`.`alamat` AS `alamat`, `data_santri`.`pembelajaran` AS `pembelajaran`, `data_santri`.`status_daftar` AS `status_daftar`, `data_santri`.`foto_santri` AS `foto_santri` FROM `data_santri` WHERE `data_santri`.`status_daftar` = 'DITERIMA' ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id_berita`);

--
-- Indeks untuk tabel `data_pengajar`
--
ALTER TABLE `data_pengajar`
  ADD PRIMARY KEY (`id_pengajar`);

--
-- Indeks untuk tabel `data_santri`
--
ALTER TABLE `data_santri`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id_galeri`);

--
-- Indeks untuk tabel `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id_media`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `berita`
--
ALTER TABLE `berita`
  MODIFY `id_berita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `data_pengajar`
--
ALTER TABLE `data_pengajar`
  MODIFY `id_pengajar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `data_santri`
--
ALTER TABLE `data_santri`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id_galeri` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `media`
--
ALTER TABLE `media`
  MODIFY `id_media` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
