-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Des 2026 pada 16.46
-- Versi server: 10.11.19-MariaDB
-- Versi PHP: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `pilahin`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifications`
--

CREATE TABLE `notifications` (
  `id` int(10) UNSIGNED NOT NULL,
  `target_role` enum('warga','petugas','admin') NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `notifications`
--

INSERT INTO `notifications` (`id`, `target_role`, `user_id`, `message`, `created_at`) VALUES
(214, 'warga', 10, '✅ Disetujui admin! Petugas tiba sekitar 17:14 – 18:14.', '2026-12-14 14:44:11'),
(215, 'petugas', NULL, 'Matius Mahreza · No. 3 siap diambil · estimasi 17:14 – 18:14', '2026-12-14 14:44:11'),
(216, 'warga', 10, '🚛 Petugas sedang menuju lokasimu sekarang! Silakan siapkan sampah di depan rumah.', '2026-12-14 14:50:13'),
(217, 'warga', 8, '✅ Disetujui admin! Petugas tiba sekitar 17:21 – 18:21.', '2026-12-14 14:51:54'),
(218, 'petugas', NULL, 'Maria Elbiertha Octaviani · No. 1 siap diambil · estimasi 17:21 – 18:21', '2026-12-14 14:51:54'),
(219, 'warga', 9, '✅ Disetujui admin! Petugas tiba sekitar 17:22 – 18:22.', '2026-12-14 14:52:58'),
(220, 'petugas', NULL, 'Abielham Bhayangkari · No. 2 siap diambil · estimasi 17:22 – 18:22', '2026-12-14 14:52:58'),
(221, 'warga', 14, '✅ Disetujui admin! Petugas tiba sekitar 17:35 – 18:35.', '2026-12-14 15:05:51'),
(222, 'petugas', NULL, 'Andy Fernando · No. 13 siap diambil · estimasi 17:35 – 18:35', '2026-12-14 15:05:51'),
(223, 'warga', 10, '🚛 Petugas sedang menuju lokasimu sekarang! Silakan siapkan sampah di depan rumah.', '2026-12-14 15:09:46'),
(224, 'warga', 14, '🚛 Petugas sedang menuju lokasimu sekarang! Silakan siapkan sampah di depan rumah.', '2026-12-14 15:10:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('warga','petugas','admin') NOT NULL,
  `kk_number` varchar(30) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `house_number` varchar(30) DEFAULT NULL,
  `officer_id_number` varchar(50) DEFAULT NULL,
  `verification_status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `kk_number`, `address`, `house_number`, `officer_id_number`, `verification_status`, `created_at`, `latitude`, `longitude`) VALUES
(1, 'Admin Pilah.in', 'admin@pilahin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, NULL, NULL, NULL, 'approved', '2026-11-23 15:16:47', NULL, NULL),
(8, 'Maria Elbiertha Octaviani', 'maria@pilahin.com', '$2y$12$XSxc74J1WWcyZB7lVZp6Te756q7r.py4OLb9/F7ov1l5s84kITH0a', 'warga', '3273120805920001', 'Jl. Soekarno-Hatta No. 1, Kel. Sekejati, Kec. Buahbatu, Bandung', 'No. 1', NULL, 'approved', '2026-12-14 13:50:21', NULL, NULL),
(9, 'Abielham Bhayangkari', 'abiel@pilahin.com', '$2y$12$/WQMresDSvobQq3UpWxKAerIhIbyFt5.hvMMk0auJZRtGsrYwh0Fe', 'warga', '3273121411950002', 'Jl. Soekarno-Hatta No. 2, Kel. Sekejati, Kec. Buahbatu, Bandung', 'No. 2', NULL, 'approved', '2026-12-14 13:51:07', NULL, NULL),
(10, 'Matius Mahreza', 'matius@pilahin.com', '$2y$12$rhTLmBwGQAFUOsZdFy6brec7sivpNs4BOovfQPsBSpcg4xFARbVZS', 'warga', '3273122307980003', 'Jl. Soekarno-Hatta No. 3, Kel. Sekejati, Kec. Buahbatu, Bandung', 'No. 3', NULL, 'approved', '2026-12-14 13:51:39', NULL, NULL),
(11, 'Raka Rajwa', 'raka@pilahin.com', '$2y$12$vKeqE3n58pxGVAB/dpvJluPzOe.IdFaDhlAfpspVADnU7i/.9jUVu', 'warga', '3273122307980003', 'Jl. Soekarno-Hatta No. 3, Kel. Sekejati, Kec. Buahbatu, Bandung', 'No. 4', NULL, 'approved', '2026-12-14 13:52:12', NULL, NULL),
(12, 'Asep Hidayat', 'asep@pilahin.com', '$2y$12$xyJmaQAZeE26UpQ0phakm.jeOEHgdJWVhHVhTXNEE9/L8Fli19wVu', 'petugas', NULL, NULL, NULL, 'PTG-2026-001', 'pending', '2026-12-14 13:53:31', NULL, NULL),
(13, 'Mujarot Mahdi', 'jarot@pilahin.com', '$2y$12$x7820K1HyHwxn1QX3Ry79uC25gpXvJUx/6CP4QlmILR4/wTF0i6g6', 'petugas', NULL, NULL, NULL, 'PTG-2026-002', 'approved', '2026-12-14 13:54:00', NULL, NULL),
(14, 'Andy Fernando', 'andy@pilahin.com', '$2y$12$oON0CO.7gmIWyGadV/YDeuf7BmVX953RmMxCJDEN71FIJT0y.aNwi', 'warga', '3432897432742839', 'Jln. Cibodas Rancamanyar no. 12-26', 'No. 13', NULL, 'approved', '2026-12-14 14:56:33', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `waste_items`
--

CREATE TABLE `waste_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `emoji` varchar(16) NOT NULL DEFAULT '♻️',
  `category` enum('org','non','res') NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `submission_status` enum('draft','pending','returned','approved') NOT NULL DEFAULT 'draft',
  `review_status` enum('unreviewed','ok','blur','wrong') NOT NULL DEFAULT 'unreviewed',
  `eta_window` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `waste_items`
--

INSERT INTO `waste_items` (`id`, `user_id`, `name`, `emoji`, `category`, `photo_path`, `submission_status`, `review_status`, `eta_window`, `created_at`) VALUES
(30, 10, 'Buah Buahan', '🥬', 'org', 'uploads/waste_10_1797258577_a0a553ac.webp', 'approved', 'ok', '17:14 – 18:14', '2026-12-14 14:29:37'),
(31, 10, 'Sayur Sayuran', '🥬', 'org', 'uploads/waste_10_1797258602_1e9d13b9.webp', 'approved', 'ok', '17:14 – 18:14', '2026-12-14 14:30:02'),
(32, 10, 'Bekas Dapur', '🥬', 'org', 'uploads/waste_10_1797258625_9c024731.webp', 'approved', 'ok', '17:14 – 18:14', '2026-12-14 14:30:25'),
(33, 10, 'Campuran', '🥬', 'org', 'uploads/waste_10_1797258644_eb248370.webp', 'approved', 'ok', '17:14 – 18:14', '2026-12-14 14:30:44'),
(34, 10, 'Kertas Bekas', '♻️', 'non', 'uploads/waste_10_1797258658_0974f877.webp', 'approved', 'ok', '17:14 – 18:14', '2026-12-14 14:30:58'),
(35, 10, 'Serpihan Kayu Bekas', '♻️', 'non', 'uploads/waste_10_1797258674_22ff9cd4.webp', 'approved', 'ok', '17:14 – 18:14', '2026-12-14 14:31:14'),
(36, 10, 'Daun Daun Kering', '♻️', 'non', 'uploads/waste_10_1797258699_543a91ee.webp', 'approved', 'ok', '17:14 – 18:14', '2026-12-14 14:31:39'),
(37, 10, 'Popook', '🗑️', 'res', 'uploads/waste_10_1797258710_6e2da106.webp', 'approved', 'ok', '17:14 – 18:14', '2026-12-14 14:31:50'),
(38, 10, 'Masker', '🗑️', 'res', 'uploads/waste_10_1797258718_435566d8.webp', 'approved', 'ok', '17:14 – 18:14', '2026-12-14 14:31:58'),
(39, 10, 'Baterai Bekas', '🗑️', 'res', 'uploads/waste_10_1797258729_cf4901a7.webp', 'approved', 'ok', '17:14 – 18:14', '2026-12-14 14:32:09'),
(40, 8, 'Sampah residu', '🗑️', 'res', 'uploads/waste_8_1797259870_d14d62c7.webp', 'approved', 'unreviewed', '17:21 – 18:21', '2026-12-14 14:51:10'),
(41, 8, 'Sampah residu', '🗑️', 'res', 'uploads/waste_8_1797259876_2ceb806b.webp', 'approved', 'unreviewed', '17:21 – 18:21', '2026-12-14 14:51:16'),
(42, 8, 'Sampah non-organik', '♻️', 'non', 'uploads/waste_8_1797259889_c535001c.webp', 'approved', 'unreviewed', '17:21 – 18:21', '2026-12-14 14:51:29'),
(43, 8, 'Sampah organik', '🥬', 'org', 'uploads/waste_8_1797259896_d676bef8.webp', 'approved', 'unreviewed', '17:21 – 18:21', '2026-12-14 14:51:36'),
(44, 9, 'Sampah residu', '🗑️', 'res', 'uploads/waste_9_1797259960_b50a1aa0.webp', 'approved', 'unreviewed', '17:22 – 18:22', '2026-12-14 14:52:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `waste_logs`
--

CREATE TABLE `waste_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `emoji` varchar(16) NOT NULL DEFAULT '♻️',
  `category` enum('org','non','res') NOT NULL,
  `picked_date_label` varchar(100) NOT NULL,
  `picked_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `waste_logs`
--

INSERT INTO `waste_logs` (`id`, `user_id`, `name`, `emoji`, `category`, `picked_date_label`, `picked_at`) VALUES
(21, 14, 'Sampah residu', '🗑️', 'res', 'Senin 14 Desember', '2026-12-14 15:11:28'),
(22, 14, 'Sampah residu', '🗑️', 'res', 'Senin 14 Desember', '2026-12-14 15:11:28'),
(23, 14, 'Botol plastik', '🧴', 'non', 'Senin 14 Desember', '2026-12-14 15:11:28'),
(24, 14, 'Sampah residu', '🗑️', 'res', 'Senin 14 Desember', '2026-12-14 15:11:28'),
(25, 14, 'Sampah non-organik', '♻️', 'non', 'Senin 14 Desember', '2026-12-14 15:11:28'),
(26, 14, 'Kulit buah', '🍌', 'org', 'Senin 14 Desember', '2026-12-14 15:11:28');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notif_user` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `waste_items`
--
ALTER TABLE `waste_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_waste_user` (`user_id`);

--
-- Indeks untuk tabel `waste_logs`
--
ALTER TABLE `waste_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_logs_user` (`user_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=225;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `waste_items`
--
ALTER TABLE `waste_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `waste_logs`
--
ALTER TABLE `waste_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `waste_items`
--
ALTER TABLE `waste_items`
  ADD CONSTRAINT `fk_waste_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `waste_logs`
--
ALTER TABLE `waste_logs`
  ADD CONSTRAINT `fk_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
