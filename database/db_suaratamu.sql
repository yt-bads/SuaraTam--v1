-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 03, 2026 at 08:28 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_suaratamu`
--

-- --------------------------------------------------------

--
-- Table structure for table `answers`
--

CREATE TABLE `answers` (
  `id_answer` int(11) NOT NULL,
  `id_respondent` int(11) NOT NULL,
  `attribute_code` varchar(5) NOT NULL,
  `skor_kinerja` int(11) NOT NULL,
  `skor_harapan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `answers`
--

INSERT INTO `answers` (`id_answer`, `id_respondent`, `attribute_code`, `skor_kinerja`, `skor_harapan`) VALUES
(35, 3, 'AS1', 1, 5),
(36, 3, 'AS2', 1, 5),
(37, 3, 'AS3', 1, 5),
(38, 3, 'EM1', 1, 5),
(39, 3, 'EM2', 1, 5),
(40, 3, 'EM3', 4, 5),
(41, 3, 'HP1', 5, 5),
(42, 3, 'HP2', 5, 4),
(43, 3, 'RL1', 5, 4),
(44, 3, 'RL2', 5, 5),
(45, 3, 'RL3', 5, 5),
(46, 3, 'RS1', 5, 3),
(47, 3, 'RS2', 5, 4),
(48, 3, 'RS3', 5, 4),
(49, 3, 'T1', 5, 5),
(50, 3, 'T2', 4, 4),
(51, 3, 'T3', 4, 4),
(52, 4, 'AS1', 5, 5),
(53, 4, 'AS2', 5, 5),
(54, 4, 'AS3', 5, 4),
(55, 4, 'EM1', 5, 4),
(56, 4, 'EM2', 4, 4),
(57, 4, 'EM3', 4, 3),
(58, 4, 'HP1', 5, 4),
(59, 4, 'HP2', 5, 4),
(60, 4, 'RL1', 5, 5),
(61, 4, 'RL2', 4, 4),
(62, 4, 'RL3', 5, 5),
(63, 4, 'RS1', 4, 4),
(64, 4, 'RS2', 5, 5),
(65, 4, 'RS3', 4, 3),
(66, 4, 'T1', 5, 5),
(67, 4, 'T2', 4, 3),
(68, 4, 'T3', 5, 3),
(69, 5, 'AS1', 5, 5),
(70, 5, 'AS2', 5, 5),
(71, 5, 'AS3', 5, 5),
(72, 5, 'EM1', 5, 4),
(73, 5, 'EM2', 4, 4),
(74, 5, 'EM3', 4, 5),
(75, 5, 'HP1', 5, 4),
(76, 5, 'HP2', 5, 3),
(77, 5, 'RL1', 5, 5),
(78, 5, 'RL2', 4, 5),
(79, 5, 'RL3', 5, 5),
(80, 5, 'RS1', 5, 4),
(81, 5, 'RS2', 5, 4),
(82, 5, 'RS3', 5, 4),
(83, 5, 'T1', 5, 5),
(84, 5, 'T2', 3, 3),
(85, 5, 'T3', 5, 3),
(86, 6, 'AS1', 5, 4),
(87, 6, 'AS2', 5, 5),
(88, 6, 'AS3', 4, 5),
(89, 6, 'EM1', 4, 3),
(90, 6, 'EM2', 4, 4),
(91, 6, 'EM3', 5, 5),
(92, 6, 'HP1', 4, 4),
(93, 6, 'HP2', 4, 4),
(94, 6, 'RL1', 5, 4),
(95, 6, 'RL2', 5, 4),
(96, 6, 'RL3', 5, 5),
(97, 6, 'RS1', 4, 3),
(98, 6, 'RS2', 4, 3),
(99, 6, 'RS3', 4, 3),
(100, 6, 'T1', 5, 4),
(101, 6, 'T2', 4, 3),
(102, 6, 'T3', 5, 4),
(103, 7, 'AS1', 5, 4),
(104, 7, 'AS2', 5, 5),
(105, 7, 'AS3', 5, 5),
(106, 7, 'EM1', 3, 3),
(107, 7, 'EM2', 3, 3),
(108, 7, 'EM3', 4, 4),
(109, 7, 'HP1', 5, 3),
(110, 7, 'HP2', 5, 4),
(111, 7, 'RL1', 5, 3),
(112, 7, 'RL2', 5, 5),
(113, 7, 'RL3', 5, 5),
(114, 7, 'RS1', 4, 3),
(115, 7, 'RS2', 5, 5),
(116, 7, 'RS3', 4, 3),
(117, 7, 'T1', 5, 4),
(118, 7, 'T2', 3, 3),
(119, 7, 'T3', 5, 3);

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

CREATE TABLE `attributes` (
  `code` varchar(5) NOT NULL,
  `dimension` varchar(50) NOT NULL,
  `question_text` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attributes`
--

INSERT INTO `attributes` (`code`, `dimension`, `question_text`) VALUES
('AS1', 'Assurance', 'Pengetahuan karyawan terhadap menu'),
('AS2', 'Assurance', 'Kesopanan dan keramahan karyawan'),
('AS3', 'Assurance', 'Jaminan keamanan kendaraan parkir'),
('EM1', 'Empathy', 'Perhatian karyawan terhadap kebutuhan khusus'),
('EM2', 'Empathy', 'Kenyamanan suasana (musik/suhu ruangan)'),
('EM3', 'Empathy', 'Kemudahan pilihan metode pembayaran'),
('HP1', 'Harga & Porsi', 'Kewajaran harga dengan rasa'),
('HP2', 'Harga & Porsi', 'Ukuran porsi yang mengenyangkan'),
('RL1', 'Reliability', 'Ketepatan penyajian menu sesuai pesanan'),
('RL2', 'Reliability', 'Konsistensi rasa steak dan saus'),
('RL3', 'Reliability', 'Akurasi perhitungan struk pembayaran'),
('RS1', 'Responsiveness', 'Kecepatan karyawan menyambut pelanggan'),
('RS2', 'Responsiveness', 'Kesigapan menangani keluhan pelanggan'),
('RS3', 'Responsiveness', 'Kecepatan penyajian makanan ke meja'),
('T1', 'Tangible', 'Kebersihan area makan dan meja kedai'),
('T2', 'Tangible', 'Kerapian penampilan dan seragam karyawan'),
('T3', 'Tangible', 'Tampilan penyajian makanan (plating)');

-- --------------------------------------------------------

--
-- Table structure for table `respondents`
--

CREATE TABLE `respondents` (
  `id_respondent` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) DEFAULT 'Anonim',
  `tanggal_kunjung` date NOT NULL,
  `saran_masukan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `respondents`
--

INSERT INTO `respondents` (`id_respondent`, `nama_pelanggan`, `tanggal_kunjung`, `saran_masukan`, `created_at`) VALUES
(3, 'Bragi', '2026-01-01', '', '2026-01-01 12:01:09'),
(4, 'Arya', '2026-01-01', '', '2026-01-01 14:12:47'),
(5, 'Dwi', '2026-01-01', 'Kalau melihat dari harganya yang murah rasanya sangat menyenangkan.', '2026-01-01 14:18:25'),
(6, 'Saputra', '2026-01-01', 'Keren harga kaki 5 rasa bintang 5.', '2026-01-01 14:20:23'),
(7, 'Aisyah', '2026-01-03', '', '2026-01-03 06:59:49');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','owner') NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `role`, `nama_lengkap`) VALUES
(1, 'admin', 'e10adc3949ba59abbe56e057f20f883e', 'admin', 'Administrator Sistem'),
(2, 'owner', 'c33367701511b4f6020ec61ded352059', 'owner', 'Bapak Lana');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`id_answer`),
  ADD KEY `id_respondent` (`id_respondent`),
  ADD KEY `attribute_code` (`attribute_code`);

--
-- Indexes for table `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`code`);

--
-- Indexes for table `respondents`
--
ALTER TABLE `respondents`
  ADD PRIMARY KEY (`id_respondent`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `answers`
--
ALTER TABLE `answers`
  MODIFY `id_answer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT for table `respondents`
--
ALTER TABLE `respondents`
  MODIFY `id_respondent` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `answers`
--
ALTER TABLE `answers`
  ADD CONSTRAINT `answers_ibfk_1` FOREIGN KEY (`id_respondent`) REFERENCES `respondents` (`id_respondent`) ON DELETE CASCADE,
  ADD CONSTRAINT `answers_ibfk_2` FOREIGN KEY (`attribute_code`) REFERENCES `attributes` (`code`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
