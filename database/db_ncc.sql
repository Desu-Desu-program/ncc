-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Bulan Mei 2026 pada 08.48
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
-- Database: `db_ncc`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_admin` varchar(100) NOT NULL,
  `email_admin` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_admin`, `email_admin`, `password`) VALUES
(1, 'Super Admin', 'admin@ncc.com', '$2y$10$GP715P.wIxSkaT9mtzmyg.i67Ox3lK71j89XAA92zPKbxAnIfxDAu');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ahli_gizi`
--

CREATE TABLE `ahli_gizi` (
  `id_ahli_gizi` int(11) NOT NULL,
  `nama_ahli_gizi` varchar(100) NOT NULL,
  `email_ahli_gizi` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ahli_gizi`
--

INSERT INTO `ahli_gizi` (`id_ahli_gizi`, `nama_ahli_gizi`, `email_ahli_gizi`, `password`) VALUES
(1, 'M Rizal Permadi', 'rizal@ncc.com', '$2y$10$GP715P.wIxSkaT9mtzmyg.i67Ox3lK71j89XAA92zPKbxAnIfxDAu');

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil`
--

CREATE TABLE `hasil` (
  `id_hasil` int(11) NOT NULL,
  `id_pasien` int(11) DEFAULT NULL,
  `id_reservasi` int(11) DEFAULT NULL,
  `id_ahli_gizi` int(11) DEFAULT NULL,
  `kesimpulan` text DEFAULT NULL,
  `file_lampiran` varchar(255) DEFAULT NULL,
  `status_laporan` varchar(50) DEFAULT 'Draft',
  `tanggal_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `hasil`
--

INSERT INTO `hasil` (`id_hasil`, `id_pasien`, `id_reservasi`, `id_ahli_gizi`, `kesimpulan`, `file_lampiran`, `status_laporan`, `tanggal_update`) VALUES
(1, 2, 2, 1, 'laporan nya sudah saya taruh di lampiran', 'NCC_2_1776689052.jpeg', 'Terkirim', '2026-04-20 12:46:24'),
(2, 2, 2, 1, 'Pasien perlu defisit kalori dan olahraga rutin', NULL, 'Draft', '2026-04-21 06:12:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_praktek`
--

CREATE TABLE `jadwal_praktek` (
  `id_jadwal` int(11) NOT NULL,
  `id_ahli_gizi` int(11) NOT NULL,
  `id_admin` int(11) DEFAULT NULL,
  `hari` varchar(20) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `status_jadwal` varchar(20) DEFAULT 'Tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal_praktek`
--

INSERT INTO `jadwal_praktek` (`id_jadwal`, `id_ahli_gizi`, `id_admin`, `hari`, `tanggal`, `jam_mulai`, `jam_selesai`, `status_jadwal`) VALUES
(2, 1, NULL, 'Kamis', '2026-04-30', '12:00:00', '13:00:00', 'Booked'),
(4, 1, NULL, 'Jumat', '2026-05-01', '08:00:00', '10:00:00', 'Tersedia'),
(5, 1, NULL, 'Kamis', '2026-05-21', '15:10:00', '16:10:00', 'Booked');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pasien`
--

CREATE TABLE `pasien` (
  `id_pasien` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email_pasien` varchar(100) NOT NULL,
  `no_telp` varchar(15) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `berat_badan` float DEFAULT 0,
  `tinggi_badan` float DEFAULT 0,
  `bmi` float DEFAULT 0,
  `password` varchar(255) NOT NULL,
  `jenis_kelamin` varchar(20) DEFAULT 'Belum diatur'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pasien`
--

INSERT INTO `pasien` (`id_pasien`, `username`, `nama_lengkap`, `email_pasien`, `no_telp`, `alamat`, `berat_badan`, `tinggi_badan`, `bmi`, `password`, `jenis_kelamin`) VALUES
(1, 'afrezz009', 'Afreiza Danda Alfalah', 'afrezz009@gmail.com', '0882003706964', 'Wonosobo', 81, 176, 26.1493, '$2y$10$igAlOlG5wvyugsP7UazVf..WqJBwoQohtC8TGXtZ490rwNZQTvuWi', 'Laki-laki'),
(2, 'joko123', 'Joko', 'joko@gmail.com', '0812345678', 'Banyuwangi', 70, 170, 24.22, '$2y$10$GJ/GdDHjenndsRAbQu0KiOtPHDWIeguNb9kzd8o/2Hb.cnNs6Mp7S', 'Laki-laki'),
(3, 'ryan', 'Ryan Gosling', 'ryan@gmail.com', '0882003104643', 'los angeles', 0, 0, 0, '$2y$10$cu3v1VgZGVi6O328vWdpZOJ3MZGcIaADfeFOEPnlzT53MBjw7HqFG', 'Belum diatur'),
(4, 'sakdan', 'sakdan', 'sakdan@gmail.com', '088211234456', 'jakarta', 0, 0, 0, '$2y$10$XEcfcPDA26fAoxUs5VYjMO1LZiJdGB9ugV5w57HWxIhtgdljDb.nW', 'Belum diatur'),
(5, 'sukma', 'sukma', 'sukma@gmail.com', '08821234567', 'jember', 0, 0, 0, '$2y$10$MWQolR20z3nJ3jQIcd0nJeWv2VlLv4hFRvvAGPcIS4KlmOAGAzht6', 'Belum diatur');

--
-- Struktur dari tabel `pesan`
--

CREATE TABLE `pesan` (
  `id_pesan` int(11) NOT NULL,
  `id_pasien` int(11) NOT NULL,
  `id_ahli_gizi` int(11) NOT NULL,
  `pengirim` enum('pasien','ahli_gizi') NOT NULL,
  `isi_pesan` text DEFAULT NULL,
  `waktu_kirim` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesan`
--

INSERT INTO `pesan` (`id_pesan`, `id_pasien`, `id_ahli_gizi`, `pengirim`, `isi_pesan`, `waktu_kirim`, `is_read`) VALUES
(1, 4, 1, 'pasien', 'halo dog', '2026-04-21 06:38:00', 0),
(2, 1, 1, 'pasien', 'haloo', '2026-04-21 07:50:04', 0),
(3, 1, 1, 'ahli_gizi', 'haloo', '2026-04-21 07:50:33', 0),
(4, 1, 1, 'ahli_gizi', 'ey anjing', '2026-05-05 06:53:02', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `reservasi`
--

CREATE TABLE `reservasi` (
  `id_reservasi` int(11) NOT NULL,
  `id_pasien` int(11) NOT NULL,
  `id_jadwal` int(11) DEFAULT NULL,
  `id_admin` int(11) DEFAULT NULL,
  `id_ahli_gizi` int(11) DEFAULT NULL,
  `ahli_gizi` varchar(100) DEFAULT NULL,
  `tanggal_reservasi` date DEFAULT NULL,
  `waktu_reservasi` varchar(50) DEFAULT NULL,
  `keluhan` text DEFAULT NULL,
  `hasil_konsultasi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `reservasi`
--

INSERT INTO `reservasi` (`id_reservasi`, `id_pasien`, `id_jadwal`, `id_admin`, `id_ahli_gizi`, `ahli_gizi`, `tanggal_reservasi`, `waktu_reservasi`, `keluhan`, `hasil_konsultasi`) VALUES
(1, 1, NULL, NULL, 1, 'M Rizal Permadi', '2026-04-30', '06:27:00 - 07:27:00', 'Tujuan Utama: Lainnya\nCatatan Pasien: Tidak ada keluhan khusus.', NULL),
(2, 2, NULL, NULL, 1, 'M Rizal Permadi', '2026-04-30', '12:00:00 - 13:00:00', 'Tujuan Utama: Penurunan Berat Badan\nCatatan Pasien: saya susah menurunkan berat badan', NULL),
(3, 1, NULL, 1, 1, 'M Rizal Permadi', '2026-04-21', 'Sesi Chat Berbayar', 'Layanan chat privat berbayar dengan ahli gizi.', NULL),
(4, 5, NULL, NULL, 1, 'M Rizal Permadi', '2026-04-21', 'Sesi Chat Berbayar', 'Layanan chat privat berbayar dengan ahli gizi.', NULL),
(5, 2, NULL, NULL, 1, 'M Rizal Permadi', '2026-05-05', 'Sesi Chat Berbayar', 'Layanan chat privat berbayar dengan ahli gizi.', NULL),
(6, 1, 5, NULL, 1, 'M Rizal Permadi', '2026-05-21', '15:10:00 - 16:10:00', 'Tujuan Utama: Penurunan Berat Badan\nCatatan Pasien: Tidak ada keluhan khusus.', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_reservasi` int(11) NOT NULL,
  `jenis_layanan` varchar(30) NOT NULL DEFAULT 'reservasi',
  `harga_layanan` int(11) NOT NULL DEFAULT 0,
  `metode_pembayaran` varchar(20) DEFAULT NULL,
  `nomor_tujuan_pembayaran` varchar(50) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status_pembayaran` varchar(50) DEFAULT 'Belum Bayar',
  `tanggal_pembayaran` datetime DEFAULT NULL,
  `tanggal_verifikasi` datetime DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Menunggu Validasi',
  `alasan_tolak` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_reservasi`, `jenis_layanan`, `harga_layanan`, `metode_pembayaran`, `nomor_tujuan_pembayaran`, `bukti_pembayaran`, `status_pembayaran`, `tanggal_pembayaran`, `tanggal_verifikasi`, `status`, `alasan_tolak`) VALUES
(1, 1, 'reservasi', 0, NULL, NULL, NULL, 'Belum Bayar', NULL, NULL, 'Ditolak', 'maaf tapi untuk jadwal ini error ,dan terdeteksi masih ada silahkan pilih di jam lain yang tersedia'),
(2, 2, 'reservasi', 0, NULL, NULL, NULL, 'Belum Bayar', NULL, NULL, 'Selesai', NULL),
(3, 3, 'chat', 25000, 'QRIS', 'DANA: 0882003706964', 'CHAT_1_1_1776757464.jpeg', 'Lunas', '2026-04-21 14:44:24', '2026-04-21 14:45:50', 'Chat Aktif', NULL),
(4, 4, 'chat', 25000, 'QRIS', 'DANA: 0882003706964', 'CHAT_5_1_1776757620.jpeg', 'Menunggu Verifikasi', '2026-04-21 14:47:00', NULL, 'Menunggu Verifikasi Pembayaran', NULL),
(5, 5, 'chat', 25000, 'QRIS', 'DANA: 0882003706964', 'CHAT_2_1_1777963741.png', 'Menunggu Verifikasi', '2026-05-05 13:49:01', NULL, 'Menunggu Verifikasi Pembayaran', NULL),
(6, 6, 'reservasi', 0, NULL, NULL, NULL, 'Belum Bayar', NULL, NULL, 'ACC', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `email_admin` (`email_admin`);

--
-- Indeks untuk tabel `ahli_gizi`
--
ALTER TABLE `ahli_gizi`
  ADD PRIMARY KEY (`id_ahli_gizi`),
  ADD UNIQUE KEY `email_ahli_gizi` (`email_ahli_gizi`);

--
-- Indeks untuk tabel `hasil`
--
ALTER TABLE `hasil`
  ADD PRIMARY KEY (`id_hasil`),
  ADD KEY `fk_hasil_pasien` (`id_pasien`),
  ADD KEY `fk_hasil_reservasi` (`id_reservasi`),
  ADD KEY `fk_hasil_ahli_gizi` (`id_ahli_gizi`);

--
-- Indeks untuk tabel `jadwal_praktek`
--
ALTER TABLE `jadwal_praktek`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `id_ahli_gizi` (`id_ahli_gizi`),
  ADD KEY `fk_jadwal_admin` (`id_admin`);

--
-- Indeks untuk tabel `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id_pasien`),
  ADD UNIQUE KEY `email_pasien` (`email_pasien`);

--
-- Indeks untuk tabel `pesan`
--
ALTER TABLE `pesan`
  ADD PRIMARY KEY (`id_pesan`),
  ADD KEY `fk_pesan_pasien` (`id_pasien`),
  ADD KEY `fk_pesan_ahli_gizi` (`id_ahli_gizi`);

--
-- Indeks untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id_reservasi`),
  ADD KEY `id_pasien` (`id_pasien`),
  ADD KEY `fk_reservasi_jadwal` (`id_jadwal`),
  ADD KEY `fk_reservasi_admin` (`id_admin`),
  ADD KEY `fk_reservasi_ahli_gizi` (`id_ahli_gizi`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD UNIQUE KEY `uk_pembayaran_reservasi` (`id_reservasi`),
  ADD KEY `idx_pembayaran_layanan_status` (`jenis_layanan`, `status`, `status_pembayaran`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `ahli_gizi`
--
ALTER TABLE `ahli_gizi`
  MODIFY `id_ahli_gizi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `hasil`
--
ALTER TABLE `hasil`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `jadwal_praktek`
--
ALTER TABLE `jadwal_praktek`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pasien`
--
ALTER TABLE `pasien`
  MODIFY `id_pasien` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pesan`
--
ALTER TABLE `pesan`
  MODIFY `id_pesan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id_reservasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `hasil`
--
ALTER TABLE `hasil`
  ADD CONSTRAINT `fk_hasil_ahli_gizi` FOREIGN KEY (`id_ahli_gizi`) REFERENCES `ahli_gizi` (`id_ahli_gizi`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_hasil_pasien` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_hasil_reservasi` FOREIGN KEY (`id_reservasi`) REFERENCES `reservasi` (`id_reservasi`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `jadwal_praktek`
--
ALTER TABLE `jadwal_praktek`
  ADD CONSTRAINT `fk_jadwal_admin` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `jadwal_praktek_ibfk_1` FOREIGN KEY (`id_ahli_gizi`) REFERENCES `ahli_gizi` (`id_ahli_gizi`);

--
-- Ketidakleluasaan untuk tabel `pesan`
--
ALTER TABLE `pesan`
  ADD CONSTRAINT `fk_pesan_ahli_gizi` FOREIGN KEY (`id_ahli_gizi`) REFERENCES `ahli_gizi` (`id_ahli_gizi`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pesan_pasien` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `fk_reservasi_admin` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reservasi_ahli_gizi` FOREIGN KEY (`id_ahli_gizi`) REFERENCES `ahli_gizi` (`id_ahli_gizi`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reservasi_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_praktek` (`id_jadwal`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reservasi_pasien` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`);

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_reservasi` FOREIGN KEY (`id_reservasi`) REFERENCES `reservasi` (`id_reservasi`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
