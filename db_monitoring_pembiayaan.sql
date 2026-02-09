-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 07, 2026 at 08:26 AM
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
-- Database: `db_monitoring_pembiayaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `follow_up`
--

CREATE TABLE `follow_up` (
  `id_followup` int(11) NOT NULL,
  `id_pembiayaan` int(11) NOT NULL,
  `id_pegawai` int(11) NOT NULL,
  `tanggal_dihubungi` datetime NOT NULL DEFAULT current_timestamp(),
  `metode_hubungi` enum('whatsapp','telepon','kunjungan','pesan aplikasi','surat') NOT NULL,
  `hasil_respon` text NOT NULL,
  `janji_bayar` date DEFAULT NULL,
  `status_janji` enum('menunggu','ditepati','ingkar') NOT NULL DEFAULT 'menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `follow_up`
--

INSERT INTO `follow_up` (`id_followup`, `id_pembiayaan`, `id_pegawai`, `tanggal_dihubungi`, `metode_hubungi`, `hasil_respon`, `janji_bayar`, `status_janji`) VALUES
(1, 1, 1, '2025-12-07 08:45:33', 'whatsapp', 'Nasabah berjanji besok akan datang ke kantor untuk melakukan pembayaran', '2025-12-24', 'menunggu'),
(2, 1, 1, '2025-12-07 23:25:49', 'whatsapp', 'sudah melakukan pembayaran', '2025-12-07', 'ditepati'),
(3, 1, 1, '2025-12-09 11:41:56', 'whatsapp', 'Menghubungi nasabah via WhatsApp (Auto-Log)', NULL, 'menunggu'),
(4, 1, 1, '2025-12-09 11:42:25', 'telepon', 'Mengirim Pesan Inbox: peringatan', NULL, 'menunggu'),
(5, 1, 1, '2025-12-09 11:46:13', 'surat', 'Mencetak Surat Peringatan (SP)', NULL, 'menunggu'),
(6, 1, 1, '2025-12-09 11:50:10', 'surat', 'Mencetak Surat Peringatan (SP)', NULL, 'menunggu'),
(7, 1, 1, '2025-12-09 11:50:47', 'surat', 'Mencetak Surat Peringatan (SP)', NULL, 'menunggu'),
(8, 1, 1, '2025-12-28 18:39:40', 'whatsapp', 'Menghubungi nasabah via WhatsApp (Auto-Log)', NULL, 'menunggu'),
(9, 1, 1, '2025-12-28 18:40:41', 'surat', 'Mencetak Surat Peringatan (SP)', NULL, 'menunggu'),
(10, 1, 1, '2025-12-30 16:09:45', 'kunjungan', 'Menjadwalkan Visit: 2025-12-31 (10:10)', NULL, 'menunggu'),
(11, 1, 1, '2026-01-08 23:39:22', 'surat', 'Mencetak Surat Peringatan (SP)', NULL, 'menunggu'),
(12, 1, 1, '2026-01-09 15:21:30', 'whatsapp', 'Menghubungi nasabah via WhatsApp (Auto-Log)', NULL, 'menunggu'),
(13, 1, 1, '2026-01-28 23:33:56', 'whatsapp', 'Menghubungi nasabah via WhatsApp (Auto-Log)', NULL, 'menunggu'),
(14, 1, 1, '2026-01-28 23:37:11', 'surat', 'Mencetak Surat Peringatan (SP)', NULL, 'menunggu');

-- --------------------------------------------------------

--
-- Table structure for table `logbook_harian`
--

CREATE TABLE `logbook_harian` (
  `id_logbook` int(11) NOT NULL,
  `id_pegawai` int(11) NOT NULL,
  `tanggal` int(11) NOT NULL,
  `waktu_mulai` time DEFAULT NULL,
  `waktu_selesai` time DEFAULT NULL,
  `aktivitas` text NOT NULL,
  `output_hasil` text NOT NULL,
  `status_validasi` enum('draft','disetujui spv') NOT NULL DEFAULT 'draft'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logbook_harian`
--

INSERT INTO `logbook_harian` (`id_logbook`, `id_pegawai`, `tanggal`, `waktu_mulai`, `waktu_selesai`, `aktivitas`, `output_hasil`, `status_validasi`) VALUES
(4, 1, 2025, '23:00:00', '23:54:00', 'asdaw', 'sdawdaw', 'draft');

-- --------------------------------------------------------

--
-- Table structure for table `nasabah`
--

CREATE TABLE `nasabah` (
  `id_nasabah` int(11) NOT NULL,
  `cif` varchar(20) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `no_rekening` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `status_perkawinan` varchar(20) DEFAULT NULL,
  `pekerjaan` varchar(50) NOT NULL,
  `nama_ibu_kandung` varchar(100) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `alamat_aktif` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `status_kyc` enum('valid','invalid') NOT NULL,
  `tgl_validasi_terakhir` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `latitude` varchar(50) DEFAULT NULL,
  `longitude` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nasabah`
--

INSERT INTO `nasabah` (`id_nasabah`, `cif`, `nik`, `no_rekening`, `nama_lengkap`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `status_perkawinan`, `pekerjaan`, `nama_ibu_kandung`, `no_hp`, `alamat`, `alamat_aktif`, `password`, `status_kyc`, `tgl_validasi_terakhir`, `created_at`, `latitude`, `longitude`) VALUES
(1, '12345678', '', '7193938005', 'nasabah123', NULL, NULL, NULL, NULL, '', '', '0895606148417', 'jln. banjarmasin', '', 'nasabah123', 'valid', '2025-12-07', '2025-12-06 23:07:02', NULL, NULL),
(2, '100200300', '6137052306040002', '7808291211', 'Budi Santoso', 'Banjarmasin', '1996-01-10', 'L', 'Menikah', 'Wiraswasta', 'Zubair', '0895606148417', 'Jln. Cempaka Raya', 'Jln. Cempaka Raya', '6dbd4bf032fe78279a0fd303a0470b33', 'valid', '2026-01-08', '2025-12-06 23:27:37', '-3.3301940762969777', '114.56850193816769');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id_pegawai` int(11) NOT NULL,
  `nip` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `jabatan` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`id_pegawai`, `nip`, `nama_lengkap`, `jabatan`, `username`, `password`, `created_at`) VALUES
(1, '12345', 'Admin Collection', 'staff', 'admin', '0192023a7bbd73250516f069df18b500', '2025-12-06 23:05:56');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_pembiayaan` int(11) NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `jumlah_bayar` decimal(15,2) NOT NULL,
  `angsuran_ke` int(11) NOT NULL,
  `bukti_bayar` varchar(255) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pembiayaan`, `tanggal_bayar`, `jumlah_bayar`, `angsuran_ke`, `bukti_bayar`, `keterangan`) VALUES
(1, 1, '2025-12-07', 6666666.00, 2, '', '');

-- --------------------------------------------------------

--
-- Table structure for table `pembiayaan`
--

CREATE TABLE `pembiayaan` (
  `id_pembiayaan` int(11) NOT NULL,
  `id_nasabah` int(11) NOT NULL,
  `no_akad` varchar(50) NOT NULL,
  `kategori_produk` enum('pembiayaan umum','gadai','cicil emas') NOT NULL,
  `jumlah_pembiayaan` decimal(15,2) NOT NULL,
  `tenor` int(11) NOT NULL,
  `margin_keuntungan` decimal(15,2) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_jatuh_tempo` date NOT NULL,
  `kolektibilitas` enum('lancar','dalam perhatian khusus','kurang lancar','diragukan','macet') NOT NULL,
  `berat_emas` decimal(10,2) DEFAULT NULL,
  `karat_emas` int(11) DEFAULT NULL,
  `taksiran_harga` decimal(15,2) DEFAULT NULL,
  `lokasi_arsip_fisik` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembiayaan`
--

INSERT INTO `pembiayaan` (`id_pembiayaan`, `id_nasabah`, `no_akad`, `kategori_produk`, `jumlah_pembiayaan`, `tenor`, `margin_keuntungan`, `tanggal_mulai`, `tanggal_jatuh_tempo`, `kolektibilitas`, `berat_emas`, `karat_emas`, `taksiran_harga`, `lokasi_arsip_fisik`) VALUES
(1, 2, 'AKD-2025-001', 'pembiayaan umum', 100000000.00, 15, 0.00, '2025-12-07', '2026-01-07', 'diragukan', NULL, NULL, NULL, NULL),
(3, 2, 'GAD-001-2025', 'gadai', 10000000.00, 12, 2.00, '2026-01-05', '2026-02-05', 'lancar', 5.00, 99, NULL, 'Lemari G-1');

-- --------------------------------------------------------

--
-- Table structure for table `pesan`
--

CREATE TABLE `pesan` (
  `id_pesan` int(11) NOT NULL,
  `id_nasabah` int(11) NOT NULL,
  `pengirim` varchar(50) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `isi_pesan` text NOT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp(),
  `status_baca` int(11) NOT NULL DEFAULT 0,
  `status` enum('belum_dibaca','sudah_dibaca') DEFAULT 'belum_dibaca'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesan`
--

INSERT INTO `pesan` (`id_pesan`, `id_nasabah`, `pengirim`, `judul`, `isi_pesan`, `tanggal`, `status_baca`, `status`) VALUES
(1, 2, 'Admin Collection', 'Peringatan', 'Izin mengingatkan bapak, untuk pembayaran hampir mendekati jatuh tempo ', '2025-12-09 09:32:11', 1, 'belum_dibaca'),
(2, 2, 'Admin Collection', 'peringatan', 'sss', '2025-12-09 11:42:25', 1, 'belum_dibaca'),
(3, 2, 'Admin Collection', 'Pemberitahuan Kunjungan Petugas', 'Assalamu\'alaikum Wr. Wb.\n\nYth. Bapak/Ibu Nasabah,\nMelalui pesan ini kami informasikan bahwa petugas kami (Admin Collection) akan melakukan kunjungan silaturahmi pada:\n\nTanggal: 2025-12-31\nPukul: 10:10 WITA\nKeperluan: Silaturahmi dan konfirmasi penyelesaian kewajiban pembiayaan.\n\nMohon kesediaan waktunya. Terima kasih.', '2025-12-30 16:09:45', 1, 'belum_dibaca');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `follow_up`
--
ALTER TABLE `follow_up`
  ADD PRIMARY KEY (`id_followup`),
  ADD KEY `id_pembiayaan` (`id_pembiayaan`),
  ADD KEY `id_pegawai` (`id_pegawai`);

--
-- Indexes for table `logbook_harian`
--
ALTER TABLE `logbook_harian`
  ADD PRIMARY KEY (`id_logbook`),
  ADD KEY `id_pegawai` (`id_pegawai`);

--
-- Indexes for table `nasabah`
--
ALTER TABLE `nasabah`
  ADD PRIMARY KEY (`id_nasabah`),
  ADD UNIQUE KEY `no_rekening` (`no_rekening`),
  ADD UNIQUE KEY `cif` (`cif`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id_pegawai`),
  ADD UNIQUE KEY `nip` (`nip`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_pembiayaan` (`id_pembiayaan`);

--
-- Indexes for table `pembiayaan`
--
ALTER TABLE `pembiayaan`
  ADD PRIMARY KEY (`id_pembiayaan`),
  ADD UNIQUE KEY `no_akad` (`no_akad`),
  ADD KEY `id_nasabah` (`id_nasabah`);

--
-- Indexes for table `pesan`
--
ALTER TABLE `pesan`
  ADD PRIMARY KEY (`id_pesan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `follow_up`
--
ALTER TABLE `follow_up`
  MODIFY `id_followup` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `logbook_harian`
--
ALTER TABLE `logbook_harian`
  MODIFY `id_logbook` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `nasabah`
--
ALTER TABLE `nasabah`
  MODIFY `id_nasabah` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id_pegawai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pembiayaan`
--
ALTER TABLE `pembiayaan`
  MODIFY `id_pembiayaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pesan`
--
ALTER TABLE `pesan`
  MODIFY `id_pesan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `follow_up`
--
ALTER TABLE `follow_up`
  ADD CONSTRAINT `follow_up_ibfk_1` FOREIGN KEY (`id_pembiayaan`) REFERENCES `pembiayaan` (`id_pembiayaan`),
  ADD CONSTRAINT `follow_up_ibfk_2` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`);

--
-- Constraints for table `logbook_harian`
--
ALTER TABLE `logbook_harian`
  ADD CONSTRAINT `logbook_harian_ibfk_1` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`);

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_pembiayaan`) REFERENCES `pembiayaan` (`id_pembiayaan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pembiayaan`
--
ALTER TABLE `pembiayaan`
  ADD CONSTRAINT `pembiayaan_ibfk_1` FOREIGN KEY (`id_nasabah`) REFERENCES `nasabah` (`id_nasabah`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
