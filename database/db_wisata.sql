-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 11, 2024 at 11:47 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_wisata`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_admin`
--

CREATE TABLE `tb_admin` (
  `id_admin` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_admin`
--

INSERT INTO `tb_admin` (`id_admin`, `nama`, `username`, `password`, `created_at`) VALUES
(1, 'admin', 'admin', 'admin', '2024-10-30 04:21:30');

-- --------------------------------------------------------

--
-- Table structure for table `tb_beranda`
--

CREATE TABLE `tb_beranda` (
  `id_beranda` int NOT NULL,
  `desk_wisata` text COLLATE utf8mb4_general_ci NOT NULL,
  `img_wisata` text COLLATE utf8mb4_general_ci NOT NULL,
  `rules` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_fasilitas_wisata`
--

CREATE TABLE `tb_fasilitas_wisata` (
  `id_fasilitas_wisata` int NOT NULL,
  `id_wisata` int NOT NULL,
  `fasilitas` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `img` text COLLATE utf8mb4_general_ci NOT NULL,
  `desk_fasilitas` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_fasilitas_wisata`
--

INSERT INTO `tb_fasilitas_wisata` (`id_fasilitas_wisata`, `id_wisata`, `fasilitas`, `img`, `desk_fasilitas`, `created_at`) VALUES
(2, 2, 'ffff', 'logo-removebg-preview(1).png', 'fffff', '2024-10-31 10:11:48'),
(3, 2, 'yyyet', '8171063_cover-Windows-11-23H2-tinhte.jpg', 'dgsdgdsg', '2024-10-31 10:12:17'),
(8, 5, 'Tempat Parkir', 'Cuplikan layar 2024-11-07 135254.png', 'Tempat parkir yang luas untuk menitipkan kendaraan dengan aman', '2024-11-07 13:53:22'),
(9, 5, 'Sarana Ibadah (Mushola)', 'fasilitas-mushola-di-Hutan-Wisata-Tinjomoyo.jpg', 'Terdapat Mushola dan tempat wudhu yang bersih untuk anda yang beragama muslim menunaikan sholat.', '2024-11-07 13:56:24'),
(10, 4, 'Pusat Informasi', 'IMG_0269-1024x682.jpg', 'Pusat informasi ini menyediakan penjelasan mengenai flora, fauna, dan ekosistem hutan gambut yang ada di Taman Nasional Sebangau. Wisatawan bisa mendapatkan panduan tentang tempat-tempat yang bisa dikunjungi dan aktivitas yang bisa dilakukan.\r\n', '2024-11-07 14:27:39'),
(11, 4, 'Jalur Trekking', 'Foto-2-1.jpg', 'Taman Nasional Sebangau menyediakan jalur trekking yang melewati hutan gambut. Jalur ini memungkinkan pengunjung untuk melihat keanekaragaman hayati, termasuk berbagai spesies pohon, burung, dan primata seperti orangutan.\r\n', '2024-11-07 14:28:40'),
(12, 4, 'Dermaga dan Perahu', '190817_River_Sebangau_Markurius-Sera-0007-scaled.jpg', 'Ada dermaga yang memungkinkan wisatawan untuk menjelajahi taman nasional melalui sungai Sebangau. Beberapa operator menawarkan perahu untuk menyusuri sungai, yang memberikan kesempatan melihat flora dan fauna di sekitar sungai.\r\n', '2024-11-07 14:31:14'),
(13, 4, 'Pemandu Wisata', 'teras-narang-kunjungi-balai-taman-nasional-sebangau.jpg', 'Taman Nasional Sebangau juga menyediakan pemandu wisata berpengalaman yang bisa membantu pengunjung mengeksplorasi taman nasional dengan aman dan memberikan penjelasan mengenai keanekaragaman hayati yang ada.\r\n', '2024-11-07 14:31:53'),
(14, 7, 'Penginapan di Dekat Area Wisata', '2020-03-06.jpg', 'Beberapa rumah warga di Sei Gohong menyediakan penginapan berupa homestay. Ini memberikan kesempatan bagi pengunjung untuk merasakan pengalaman tinggal bersama masyarakat Dayak, sekaligus mengenal lebih dekat kehidupan sehari-hari mereka.', '2024-11-07 18:10:42'),
(15, 7, 'Perahu Klotok untuk Susur Sungai', '129245196223238013194049167193106024185090147193.jpg', 'Untuk menyusuri sungai Kahayan, disediakan perahu tradisional (kelotok) yang dapat disewa. Pengunjung bisa menggunakan perahu ini untuk menikmati keindahan alam sekitar atau mengunjungi lokasi wisata yang hanya bisa diakses melalui sungai.', '2024-11-07 18:12:17'),
(16, 7, 'Pemandu Trekking', 'P_20150826_125518.jpg', 'Ada jalur trekking yang dirancang khusus untuk wisatawan yang ingin mengeksplorasi hutan di sekitar desa. Biasanya, terdapat pemandu wisata lokal yang siap menemani pengunjung selama perjalanan, memberikan pengetahuan tentang flora, fauna, serta adat setempat.', '2024-11-07 18:13:35'),
(17, 7, 'Tempat Parkir', '6632f03e94eeb.png', 'Bagi wisatawan yang datang dengan kendaraan pribadi, tersedia area parkir yang aman dan nyaman, meskipun kapasitasnya mungkin terbatas.', '2024-11-07 18:15:09'),
(18, 8, 'Pos Pantau dan Pusat Informasi BOS Foundation', 'cover_w1170_h690_tw2638_th1554_x12_y1210_feature-image1-img_0845-a.jpg', 'Meskipun pengunjung tidak dapat secara langsung mengunjungi pulau untuk menjaga ketenangan orangutan, terdapat pos pantau di area BOS Foundation yang memberikan informasi tentang proses rehabilitasi dan program konservasi. Di sini, pengunjung bisa belajar lebih banyak tentang orangutan dan ekosistemnya.', '2024-11-07 18:25:19'),
(19, 8, 'Perahu Klotok', '129245196223238013194049167193106024185090147193.jpg', 'Untuk mencapai area di sekitar Pulau Kaja, disediakan transportasi perahu tradisional (klotok) yang memungkinkan wisatawan menyusuri sungai Rungan. Perahu ini biasanya dapat diakses dengan bantuan pemandu atau operator lokal yang bekerja sama dengan pihak konservasi.', '2024-11-07 18:26:13'),
(20, 8, 'Toko Souvenir dan Pusat Donasi', 'gr8qcbuyszk2zpkgrztz.jpg', 'Terkait dengan program BOS Foundation, terdapat toko suvenir kecil yang menjual produk-produk terkait konservasi. Selain itu, ada area yang memungkinkan pengunjung untuk memberikan donasi atau mengikuti program adopsi orangutan secara simbolis guna mendukung kegiatan konservasi.', '2024-11-07 18:30:53'),
(21, 9, 'Area Parkir', 'nilah-area-parkir-di-kaki-Bukit-Sanghyang.jpg', 'Terdapat area parkir yang cukup luas untuk kendaraan roda dua maupun roda empat, memudahkan pengunjung yang datang dengan kendaraan pribadi.', '2024-11-07 19:14:41'),
(22, 9, 'Tempat Istirahat', '1677138110798.jpg', 'Terdapat beberapa gazebo dan tempat duduk di area sekitar Bukit Batu, di mana pengunjung dapat beristirahat sambil menikmati pemandangan dan suasana alam.', '2024-11-07 19:15:18'),
(23, 9, 'Tempat Persembahyangan dan Ritual Adat', 'bukit-tangkiling-2-keramat-1068x712.jpg', 'Bukit Batu juga memiliki tempat persembahyangan kecil atau situs ritual adat yang digunakan oleh masyarakat Dayak setempat. Pengunjung bisa melihat tempat ini, tetapi dihimbau untuk menghormati area tersebut sebagai tempat sakral.', '2024-11-07 19:15:59'),
(24, 9, 'Papan Informasi', 'Batu Keramat di Pertapaan Tjilik Riwut Bukit Batu.jpg', 'Di beberapa titik, tersedia papan informasi yang memberikan latar belakang sejarah dan informasi tentang Tjilik Riwut serta penunjuk arah untuk memudahkan navigasi di area bukit.', '2024-11-07 19:18:58'),
(25, 10, 'Dermaga dan Tempat Parkir', 'wisata-kuliner-wjfneokg.jpg', 'Terdapat dermaga utama di sepanjang tepi sungai untuk memudahkan akses naik turun perahu atau klotok, serta area parkir bagi pengunjung yang datang dengan kendaraan pribadi.', '2024-11-07 19:40:42'),
(26, 10, 'Perahu Wisata', 'wusata-susur-sungai-di-Kahayan.jpg', 'Pengunjung dapat menyewa perahu atau klotok untuk melakukan tur sungai. Klotok-klotok ini biasanya dilengkapi dengan tempat duduk dan perlengkapan keselamatan, serta pemandu yang akan memberikan informasi tentang area sekitar.', '2024-11-07 19:41:53'),
(27, 10, 'Warung Makan dan Jajanan', 'adsfdggh.jpg', 'Beberapa warung makan dan kafe terapung di sekitar Sungai Kahayan menawarkan makanan dan minuman lokal, di mana pengunjung bisa menikmati kuliner khas Kalimantan sambil menikmati pemandangan sungai.', '2024-11-07 19:43:03'),
(28, 11, 'Penyewaan Perahu', 'PhotoPictureResizer_200126_211642277_crop_1072x603-1024x576-1.jpg', 'Wisatawan bisa menyewa perahu tradisional atau perahu mesin untuk menyusuri Sungai Rungan dan menikmati pemandangan alam, hutan, dan kehidupan liar di sekitar sungai.', '2024-11-08 14:23:18'),
(29, 11, 'Gazebo', 'Gazebo-di-tepi-sungai.jpg', 'Gazebo atau saung biasanya tersedia di beberapa titik tepi sungai untuk tempat bersantai dan menikmati pemandangan.', '2024-11-08 14:24:08'),
(30, 11, 'Pemandu Wisata', 'Desa-Wisata-Sungai-Kupah.jpg', 'Pengunjung bisa singgah di desa-desa ini untuk berinteraksi dengan masyarakat lokal dan mengenal tradisi mereka.', '2024-11-08 14:26:45'),
(31, 12, 'Tempat Parkir', 'bukit-tangkiling-05.jpg', 'Tersedia area parkir yang cukup luas bagi pengunjung yang datang dengan kendaraan pribadi.', '2024-11-08 14:38:04'),
(32, 12, 'Area Kemah', '135411-tangkiling.jpg', '', '2024-11-08 14:39:01'),
(33, 12, 'Gazebo dan Toilet', 'bukit-tangkiling-04.jpg', '', '2024-11-08 14:39:36'),
(34, 12, 'Peta Wisata', 'Peta-Wisata-Bukit-Tangkiling.jpg', '', '2024-11-08 14:40:52'),
(35, 13, 'Jalur Sepeda dan Trek Jogging', 'Taman_Kota_Palangkarqaya_merupakan_salah_satu_pilihan_favorit_bagi_masyarakat_Kota_Palangkaraya_ataupun_para_pendatang.jpg', 'Untuk para pengunjung yang ingin berolahraga, tersedia jalur sepeda dan jogging yang mengelilingi taman, cocok bagi mereka yang ingin beraktivitas fisik di lingkungan yang segar.', '2024-11-08 20:19:49'),
(36, 13, 'Lahan Parkir', 'Cuplikan layar 2024-11-08 202305.png', '', '2024-11-08 20:23:46'),
(37, 13, 'Spot Foto', 'WhatsApp Image 2024-11-08 at 20.04.48_984604dc.jpg', '', '2024-11-08 20:27:41'),
(38, 14, 'Tempat Parkir', 'tugu-soekarno-palangkaraya-di-jalan-s-parman.jpg', '', '2024-11-10 20:24:46'),
(39, 14, 'Area Pedagang Kaki Lima', '57701-ilustrasi-pedagang-dok-istimewa.jpg', '', '2024-11-10 20:27:34'),
(40, 14, 'Taman', 'taman-pasok-kameloh-di-jalan-s-parman-palangkaraya-kalimantan-tengah-ip-23.jpg', '', '2024-11-10 20:28:09'),
(41, 15, 'Toilet Umum', 'th (7).jpg', '', '2024-11-10 20:51:31'),
(42, 15, 'Tempat Parkir', 'PUPR-Kalsel-akan-bangun-fasilitas-di-destinasi-wisata-Bukit-Batu-Kabupaten-Banjar.jpg', '', '2024-11-10 20:51:51'),
(43, 15, 'Papan Informasi', 'th (6).jpg', '', '2024-11-10 20:52:27'),
(44, 15, 'Spot Foto', 'Bukit Batu-Batu Atap.jpg', '', '2024-11-10 20:53:04'),
(45, 16, 'Area Parkir', 'bagian-depan-museum.jpg', '', '2024-11-10 21:08:14'),
(46, 16, 'Toilet Umum', 'SDC13874.JPG', '', '2024-11-10 21:09:58'),
(47, 16, 'Pusat Informasi dan Pemandu Wisata', 'museum.jpg', '', '2024-11-10 21:11:10');

-- --------------------------------------------------------

--
-- Table structure for table `tb_gallery_wisata`
--

CREATE TABLE `tb_gallery_wisata` (
  `id_gallery_wisata` int NOT NULL,
  `id_wisata` int NOT NULL,
  `img` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_gallery_wisata`
--

INSERT INTO `tb_gallery_wisata` (`id_gallery_wisata`, `id_wisata`, `img`, `created_at`) VALUES
(2, 2, 'SI-PRASAD-KEJATI-BENGKULU.png', '2024-10-31 10:48:09'),
(3, 2, 'PT-Antang-Gunung-Meratus(2).png', '2024-10-31 10:48:23'),
(4, 4, '430px-Pos_Joran.jpg', '2024-11-07 13:11:33'),
(5, 4, 'Ape_not_monkey.png', '2024-11-07 13:11:42'),
(9, 5, 'Arboretum-Nyaru-Menteng.jpg', '2024-11-07 13:46:00'),
(10, 5, 'th (3).jpg', '2024-11-07 13:46:07'),
(11, 5, 'DSCN0384.jpg', '2024-11-07 13:46:17'),
(12, 7, 'Sungai-Batu-Sei-Gohong.jpg', '2024-11-07 18:05:59'),
(13, 7, 'P_20160327_150259.jpg', '2024-11-07 18:06:46'),
(14, 7, 'maxresdefault (2).jpg', '2024-11-07 18:06:55'),
(15, 8, 'norway.jpg', '2024-11-07 18:33:00'),
(16, 8, 'zy0lrszzxqsz6ngmsbp8.jpg', '2024-11-07 18:33:13'),
(18, 9, 'foto-b-tangkiling-2-ok.jpg', '2024-11-07 19:10:03'),
(19, 9, 'Bukit Batu.jpg', '2024-11-07 19:10:15'),
(21, 10, '64.jpg', '2024-11-07 19:54:10'),
(22, 10, 'maxresdefault (4).jpg', '2024-11-07 19:55:07'),
(23, 11, 'serunya-menyusuri-sungai-hitam-palangka-raya-dengan-perahu-kelotok-KDTXc2YCtD.jpg', '2024-11-08 14:20:05'),
(24, 11, 'DSC_8747.jpg', '2024-11-08 14:20:24'),
(25, 12, 'tangkiling.jpg', '2024-11-08 14:37:02'),
(26, 12, 'TWA-Bukit-Tangkiling-920x518.jpg', '2024-11-08 14:37:20'),
(27, 13, 'WhatsApp Image 2024-11-08 at 20.04.48_37a4111c.jpg', '2024-11-08 20:17:37'),
(28, 13, 'WhatsApp Image 2024-11-08 at 20.04.48_984604dc.jpg', '2024-11-08 20:17:48'),
(29, 13, 'WhatsApp Image 2024-11-08 at 20.04.50_ae69d083.jpg', '2024-11-08 20:17:58'),
(30, 14, 'th (5).jpg', '2024-11-10 20:24:01'),
(31, 14, 'maxresdefault (6).jpg', '2024-11-10 20:24:20'),
(32, 15, 'Bukit-Batu-Tjilik-Riwut.jpg', '2024-11-10 20:58:38'),
(33, 15, 'tribunkalteng-batu-gaib-bukit-batu-tjilik-riwut_20171023_110839.jpg', '2024-11-10 20:58:47'),
(34, 15, 'IMG_0869.JPG', '2024-11-10 20:59:05'),
(35, 16, 'museum-balanga (1).jpg', '2024-11-10 21:15:54'),
(36, 16, 'WhatsApp Image 2024-11-10 at 21.03.48_90dfb37f.jpg', '2024-11-10 21:16:03'),
(37, 16, 'WhatsApp Image 2024-11-10 at 21.03.49_2d78e958.jpg', '2024-11-10 21:16:18'),
(38, 16, '800-Museum-Balanga-1024x768.jpeg', '2024-11-10 21:16:35'),
(39, 16, 'WhatsApp Image 2024-11-10 at 21.03.51_bf98dc35.jpg', '2024-11-10 21:16:49');

-- --------------------------------------------------------

--
-- Table structure for table `tb_kalender_event`
--

CREATE TABLE `tb_kalender_event` (
  `id_kalender_event` int NOT NULL,
  `judul` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci NOT NULL,
  `img` text COLLATE utf8mb4_general_ci NOT NULL,
  `dari` date NOT NULL,
  `sampai` date NOT NULL,
  `maps` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_kalender_event`
--

INSERT INTO `tb_kalender_event` (`id_kalender_event`, `judul`, `deskripsi`, `img`, `dari`, `sampai`, `maps`, `created_at`) VALUES
(2, 'gjfgjfgj', 'jgfjfdgj', 'Dashboard-GTmetrix.png', '2024-11-03', '2024-11-04', 'https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d1983.259503238138!2d106.78853753873983!3d-6.195041331900505!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zNsKwMTEnNDIuMiJTIDEwNsKwNDcnMjMuNCJF!5e0!3m2!1sid!2sid!4v1730358168511!5m2!1sid!2sid', '2024-11-02 12:14:47');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rating`
--

CREATE TABLE `tb_rating` (
  `id_ratting` int NOT NULL,
  `ip` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `ulasan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_wisata` int NOT NULL,
  `rating` int NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_rating`
--

INSERT INTO `tb_rating` (`id_ratting`, `ip`, `email`, `ulasan`, `id_wisata`, `rating`, `created_at`) VALUES
(6, 'UNKNOWN', '', '', 4, 4, '2024-11-07 13:29:26'),
(7, 'UNKNOWN', '', '', 5, 5, '2024-11-07 13:43:17'),
(8, 'UNKNOWN', '', '', 7, 3, '2024-11-07 18:07:20'),
(9, 'UNKNOWN', '', '', 10, 3, '2024-11-07 19:51:01'),
(10, 'UNKNOWN', '', '', 9, 4, '2024-11-11 11:43:33'),
(16, '127.0.0.1', 'dgsdg@dtgdga', 'gdsgdsgag fgadga ', 11, 5, '2024-11-11 18:29:05');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rekomen_kegiatan_wisata`
--

CREATE TABLE `tb_rekomen_kegiatan_wisata` (
  `id_rkw` int NOT NULL,
  `id_wisata` int NOT NULL,
  `judul` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `kegiatan` text COLLATE utf8mb4_general_ci NOT NULL,
  `img` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_rekomen_kegiatan_wisata`
--

INSERT INTO `tb_rekomen_kegiatan_wisata` (`id_rkw`, `id_wisata`, `judul`, `kegiatan`, `img`, `created_at`) VALUES
(26, 11, 'Wisata Susur Sungai', 'Sungai Kahayan dan Sungai Rungan menawarkan pengalaman susur sungai yang unik. Pengunjung bisa menikmati keindahan alam sekitar dari perahu tradisional, sambil merasakan ketenangan aliran sungai yang dikelilingi hutan tropis. ', 'Wisata-Palangkaraya-2-Get-Borneo.jpg', '2024-11-08 13:31:22'),
(27, 10, 'Wisata Susur Sungai', 'Sungai Kahayan dan Sungai Rungan menawarkan pengalaman susur sungai yang unik. Pengunjung bisa menikmati keindahan alam sekitar dari perahu tradisional, sambil merasakan ketenangan aliran sungai yang dikelilingi hutan tropis. ', 'Wisata-Palangkaraya-2-Get-Borneo.jpg', '2024-11-08 13:39:36'),
(28, 9, 'Fotografi Alam', 'Dengan panorama alam yang indah di berbagai lokasi seperti Bukit Batu dan Sungai Kahayan, serta keberadaan satwa liar seperti orangutan di Pulau Kaja dan Arboretum Nyaru Menteng, wisatawan dapat mengabadikan momen-momen alam yang menakjubkan.', 'maxresdefault (2).jpg', '2024-11-08 13:41:15'),
(30, 4, 'Explore Fauna Khas Kalimantan', 'Kawasan seperti Taman Nasional Sebangau merupakan habitat bagi berbagai satwa, termasuk orangutan, bekantan, dan burung eksotis. Pengunjung dapat membawa teropong dan mengamati satwa liar di habitat aslinya, menjadikannya pengalaman edukatif yang menarik.', 'a5b269b22091b4708cbca62e51e253c1.jpg', '2024-11-08 13:42:57'),
(31, 4, 'Wisata Susur Sungai', 'Taman Nasional Sebangau menyediakan fasilitas penyewaan perahu sehingga anda dapat menikmati wisata susur sungai sembari memberi makan fauna di sekitar alam.', '129245196223238013194049167193106024185090147193.jpg', '2024-11-08 13:45:02'),
(32, 4, 'Bermekah ', 'Kawasan Taman Nasional Sebangu menyediakan lahan bagi para wisatawan yang ingin berkemah, menikmati keindahan alam pada malam hari', 'b5a94f286c7118f847533d11b96e5b79.jpg', '2024-11-08 13:47:11'),
(33, 4, 'Trekking dan Pendakian Ringan', 'Pada Kawasan Taman Nasional Sebangau juga terdapat beberapa trek yang dapat digunakan untuk pendakian ringan sembari menikmati flora dan fauna', 'Foto-2-1.jpg', '2024-11-08 13:49:06'),
(34, 5, 'Pengamatan Orang Utan', 'Arboretum Nyaru Menteng adalah pusat rehabilitasi orangutan, sehingga pengunjung bisa melihat orangutan yang sedang dalam proses rehabilitasi sebelum kembali ke habitat aslinya. ', 'f3cbdc23ed2b63564272cd13a94d41cd.jpg', '2024-11-08 13:51:44'),
(35, 5, 'Jelajah Hutan', 'Arboretum ini memiliki hutan yang dipenuhi berbagai jenis flora tropis khas Kalimantan. Pengunjung dapat berjalan-jalan di jalur yang tersedia, sambil belajar tentang keanekaragaman hayati dan pentingnya konservasi hutan gambut.', 'feeding-platform.jpg', '2024-11-08 13:52:51'),
(36, 5, 'Fotografi Alam dan Satwa', 'Tempat ini sangat cocok untuk penggemar fotografi yang ingin mengabadikan momen-momen alam. Selain orangutan, ada banyak flora dan fauna yang dapat difoto, memberikan peluang untuk mendapatkan gambar-gambar unik.', 'th (3).jpg', '2024-11-08 13:53:48'),
(37, 7, 'Wisata Susur Sungai', 'Pengunjung bisa menyusuri aliran Sungai Rungan yang mengelilingi kawasan Sei Gohong dengan menggunakan perahu tradisional. Kegiatan ini memberikan pengalaman menikmati pemandangan hutan dan satwa liar di sekitar sungai.', '82739937-637879360288900-5054634614630374166-n-7ae6ee08bdc8fb89ac07767585db3652.jpg', '2024-11-08 13:57:03'),
(38, 7, 'Pembelajaran Sejarah tentang Budaya Dayak', 'Kawasan ini memungkinkan wisatawan untuk berinteraksi dengan masyarakat lokal dan mempelajari budaya Dayak. Pengunjung bisa melihat kerajinan tangan, mencicipi makanan khas, serta mengenal adat istiadat yang masih dijaga oleh masyarakat setempat.', '65534-eypfskafeb015mcobebk.jpg', '2024-11-08 13:58:16'),
(39, 7, 'Berenang dan Piknik ', 'Sei Gohong juga menyediakan area yang nyaman untuk piknik dan berkemah. Pengunjung bisa menikmati suasana alam terbuka sambil berkumpul bersama keluarga atau teman, dan bagi yang ingin pengalaman lebih mendalam, bisa bermalam dengan berkemah di area yang disediakan.', 'Sungai-Batu-Sei-Gohong.jpg', '2024-11-08 13:59:24'),
(40, 11, 'Memancing di Sungai', 'Sungai Rungan yang berada di dekat Desa Sei Gohong merupakan tempat yang cocok untuk memancing. Pengunjung yang suka aktivitas memancing dapat mencoba menangkap ikan air tawar di sini.', 'maxresdefault (5).jpg', '2024-11-08 14:00:20'),
(42, 8, 'Pengamatan Orang Utan', 'Pulau Kaja adalah tempat rehabilitasi orangutan sebelum mereka dilepasliarkan ke habitat aslinya. Pengunjung bisa mengamati orangutan dari kejauhan, melihat mereka berinteraksi di lingkungan yang menyerupai hutan alami, dan mempelajari lebih banyak tentang upaya konservasi orangutan di Kalimantan.', 'pengamatan-org-utan.jpg', '2024-11-08 14:04:21'),
(43, 8, 'Wisata Susur Sungai', 'Pengunjung bisa melakukan susur sungai di sekitar Pulau Kaja menggunakan perahu atau kelotok. Dari atas perahu, wisatawan dapat menikmati pemandangan hutan tropis dan melihat berbagai satwa liar yang tinggal di sekitar pulau.', '1-sensasi-naik-perahu-menyusuri-sungai-klawing-di-desa-wisata-kedungbenda5.jpeg', '2024-11-08 14:05:58'),
(44, 8, 'Jelajah Hutan Sekitar Pulau', 'Meskipun tidak diperbolehkan untuk turun di pulau itu sendiri karena ini adalah area konservasi orangutan, pengunjung masih bisa menjelajah hutan di sekitarnya. Beberapa titik di sekitar pulau menawarkan jalur trekking ringan, memungkinkan pengunjung menikmati suasana alam sekitar Pulau Kaja.', 'orangutan-vs-monkey.jpg', '2024-11-08 14:07:31'),
(45, 9, 'Trekking', 'Jalur menuju Bukit Batu cukup menantang namun aman untuk trekking. Pendakian ini cocok bagi pengunjung yang ingin merasakan petualangan ringan sambil menikmati keindahan alam sekitar. ', 'Bukit Batu.jpg', '2024-11-08 14:09:52'),
(46, 9, 'Meditasi', 'Dengan suasana yang tenang dan jauh dari hiruk-pikuk perkotaan, Bukit Batu menjadi tempat yang ideal untuk meditasi dan kontemplasi. ', 'Objek_wisata_Bukit_Batu_Kabupaten_Katingan_Kalteng.jpg', '2024-11-08 14:11:00'),
(47, 9, 'Pembelajaran Sejarah tentang Tjilik Riwut', 'Bukit Batu memiliki nilai spiritual bagi masyarakat setempat. Wisatawan bisa belajar tentang kepercayaan lokal, seperti keyakinan masyarakat Dayak terhadap kekuatan alam dan situs-situs keramat yang ada di kawasan ini.', 'th (4).jpg', '2024-11-08 14:13:08'),
(48, 10, 'Memancing', 'Sungai Kahayan menjadi tempat yang cocok bagi penggemar memancing. Wisatawan bisa membawa peralatan memancing dan mencoba menangkap berbagai jenis ikan air tawar yang hidup di sungai ini.', 'SAVE_20230430_201031_compressed.jpg', '2024-11-08 14:15:16'),
(49, 10, 'Mengunjungi Jembatan Kahayan', 'Jembatan Kahayan merupakan salah satu landmark Palangka Raya yang membentang di atas Sungai Kahayan. Pengunjung bisa berjalan di atas jembatan ini untuk menikmati pemandangan sungai dari ketinggian dan mengagumi arsitektur jembatan yang ikonik.', 'kahayan-bridge-from-the.jpg', '2024-11-08 14:16:30'),
(50, 10, 'Menikmati Sunset', 'Sungai Kahayan adalah tempat yang indah untuk menikmati matahari terbenam atau terbit. Wisatawan bisa memilih spot terbaik di tepi sungai atau dari atas kelotok untuk menikmati pemandangan yang spektakuler saat matahari menyentuh cakrawala.', 'd6d202da327019782a80110e349831bc.jpg', '2024-11-08 14:17:09'),
(51, 12, 'Pendakian', 'Pendakian menuju puncak Bukit Tangkiling adalah salah satu aktivitas yang paling diminati. Dari puncak, pengunjung bisa menikmati pemandangan yang luar biasa, terutama saat matahari terbit atau terbenam.', 'buk2.jpg', '2024-11-08 14:42:25'),
(52, 12, 'Pengamatan Fauna', 'Bukit Tangkiling memiliki keanekaragaman hayati yang kaya. Pengunjung bisa menjumpai berbagai jenis tumbuhan tropis, serta beberapa spesies burung dan serangga yang menarik.', '1155333-bay-orangutan-terlihat-berkeliaran-di-pulau-hampapak-di-tengah-sungai-kahayan-780x390.jpg', '2024-11-08 14:43:16'),
(53, 12, 'Pengamatan Batu Alam', 'Bukit Tangkiling memiliki keanekaragaman hayati yang kaya. Pengunjung bisa menjumpai berbagai jenis batu alam menarik.', 'Batu-Banama.jpg', '2024-11-08 14:46:59'),
(54, 13, 'Olahraga', 'Bagi yang gemar olahraga ringan, jalur jogging dan trek sepeda di taman ini menyediakan tempat yang aman dan nyaman untuk beraktivitas', 'WhatsApp Image 2024-11-08 at 20.33.46_5aded765.jpg', '2024-11-08 20:36:13'),
(55, 13, 'Fotografi', 'Taman ini memiliki banyak sudut menarik untuk fotografi. Pengunjung bisa memanfaatkan spot foto yang ada untuk mengabadikan momen indah di Palangka Raya.', 'WhatsApp Image 2024-11-08 at 20.37.59_0a14161b.jpg', '2024-11-08 20:38:27'),
(56, 14, 'Duduk Santai Di Taman', 'Area Tugu Seokarno berdekatan dengan Taman Pasok Kameloh, sehingga anda dapat menikmati hijau asri taman sambil belajar sejarah', 'taman-pasok-kameloh-di-jalan-s-parman-palangkaraya-kalimantan-tengah-ip-23.jpg', '2024-11-10 20:30:10'),
(57, 14, 'Kulineran', 'Di area Tugu Seokarno, khususnya pada sore hari, banyak pedagang kaki lima yang berjualan di area sekitar nya. ', '01gzzc2y7cq4b8gdfrc4y792y5.jpg', '2024-11-10 20:31:31'),
(58, 15, 'Meditasi', 'Mengingat suasananya yang tenang dan jauh dari hiruk-pikuk, area ini cocok untuk pengunjung yang ingin melakukan meditasi atau refleksi diri.', 'Bukit Batu-Batu Gaib.jpg', '2024-11-10 20:53:47'),
(59, 15, 'Mengenal Sejarah', 'Terdapat area informasi yang memungkinkan pengunjung untuk mempelajari lebih dalam tentang sosok Tjilik Riwut, peran dan perjuangannya dalam sejarah Kalimantan Tengah.', 'WhatsApp-Image-2023-08-24-at-11.10.46.jpeg', '2024-11-10 20:54:37'),
(60, 15, 'Berjalan Santai', ' Pengunjung bisa berjalan santai menyusuri area yang dikelilingi oleh pepohonan dan suasana alami, menciptakan pengalaman yang damai dan menyegarkan.', 'Bukit Batu-suasana (1).jpg', '2024-11-10 20:57:14'),
(61, 15, 'Berfoto ', 'Beberapa titik di area ini menawarkan latar yang bagus untuk berfoto, terutama bagi mereka yang ingin mengabadikan momen di tempat bersejarah.', 'Hal1.jpg', '2024-11-10 20:57:40'),
(62, 16, 'Menjelajahi Koleksi Artefak', ' Pengunjung dapat melihat berbagai artefak khas Suku Dayak dan mempelajari fungsinya dalam kehidupan sehari-hari.', 'staf-museum-balanga-lkjfnr.jpg', '2024-11-10 21:12:16'),
(63, 16, 'Belajar Sejarah dan Budaya Dayak', 'Tersedia informasi detail di setiap pameran yang memungkinkan pengunjung memahami sejarah dan budaya Dayak lebih mendalam.', 'WhatsApp Image 2024-11-10 at 21.03.47_d4824ea7.jpg', '2024-11-10 21:13:02'),
(64, 16, 'Berfoto di Area Pameran', 'Banyak spot menarik di dalam museum untuk berfoto, terutama di sekitar artefak atau replika rumah tradisional Dayak.', 'IMG_6648-scaled.jpg', '2024-11-10 21:14:30'),
(65, 16, 'Mengikuti Tur Pemandu', 'Museum menyediakan pemandu yang akan menjelaskan lebih lanjut tentang koleksi dan sejarah Kalimantan Tengah bagi pengunjung yang ingin mendapatkan pengalaman lebih terarah.', 'BOKS-OKE.jpg', '2024-11-10 21:15:40');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rules`
--

CREATE TABLE `tb_rules` (
  `id_rules` int NOT NULL,
  `number` int NOT NULL,
  `rules` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_rules`
--

INSERT INTO `tb_rules` (`id_rules`, `number`, `rules`, `created_at`) VALUES
(1, 1, 'gdsgd gasd rgg g ggsadgasd gasd gas1', '2024-11-02 14:58:36'),
(2, 2, 'hdfhsd sdh hdf ds d djjdjsgsjs  fdjfjhdfjhdfgjhs', '2024-11-02 15:08:49');

-- --------------------------------------------------------

--
-- Table structure for table `tb_slide_dw`
--

CREATE TABLE `tb_slide_dw` (
  `id_slide_dw` int NOT NULL,
  `img` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_slide_dw`
--

INSERT INTO `tb_slide_dw` (`id_slide_dw`, `img`, `created_at`) VALUES
(4, 'WhatsApp Image 2024-11-07 at 12.54.15_07ce253a.jpg', '2024-11-07 12:55:34'),
(5, 'bundaran-besar-palangkaraya-profile1638629027.png', '2024-11-07 12:57:23');

-- --------------------------------------------------------

--
-- Table structure for table `tb_slide_tt`
--

CREATE TABLE `tb_slide_tt` (
  `id_slide_tt` int NOT NULL,
  `img` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_slide_tt`
--

INSERT INTO `tb_slide_tt` (`id_slide_tt`, `img`, `created_at`) VALUES
(3, 'peta-kalimantan-tengah-780x470-1-696x419.png', '2024-11-07 13:01:07');

-- --------------------------------------------------------

--
-- Table structure for table `tb_tentang`
--

CREATE TABLE `tb_tentang` (
  `id_tentang` int NOT NULL,
  `tentang` text COLLATE utf8mb4_general_ci NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_tentang`
--

INSERT INTO `tb_tentang` (`id_tentang`, `tentang`, `updated_at`) VALUES
(1, 'Kota Palangka Raya adalah sebuah kota sekaligus ibu kota provinsi dari Provinsi Kalimantan Tengah, Indonesia. Kota ini memiliki luas wilayah 2.853,12 km² dan jumlah penduduk pada pertengahan tahun 2024 sebanyak 310.182 jiwa, dengan kepadatan penduduk rata-rata 110 jiwa/km²', '2024-11-03 01:51:32');

-- --------------------------------------------------------

--
-- Table structure for table `tb_wisata`
--

CREATE TABLE `tb_wisata` (
  `id_wisata` int NOT NULL,
  `kategori_wisata` int NOT NULL COMMENT '0:alam,1:kuliner,2:sejarah',
  `judul` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci NOT NULL,
  `img` text COLLATE utf8mb4_general_ci NOT NULL,
  `maps` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_wisata`
--

INSERT INTO `tb_wisata` (`id_wisata`, `kategori_wisata`, `judul`, `deskripsi`, `img`, `maps`, `created_at`) VALUES
(4, 0, 'Taman Nasional Sebangau', 'Taman Nasional Sebangau merupakan salah satu taman nasional yang terletak di Kalimantan Tengah, Indonesia. Dalam pembagian administratif, Taman Nasional Sebangau terletak di tiga kabupaten. Masing-masing yaitu Kabupaten Katingan (52%), Kabupaten Pulang Pisau (38%) dan Kota Palangka Raya (10%). Taman Nasional Sebangau terdiri dari hutan gambut.\r\nFlora yang hidup di dalam taman nasional ini antara lain ramin, jelutung, bintangur, meranti, dan nyatoh. Sedangkan jenis fauna yang hidup dengan populasi yang besar adalah orang utan dan owa kalimantan.', 'on-eof-the-jetty-inside.jpg', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3985.719380878571!2d113.67120267496183!3d-2.597371138464635!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dfcb2f9109ee879%3A0x40114385e9a1ba41!2sTaman%20Nasional%20Sebangau!5e0!3m2!1sid!2sid!4v1730969247110!5m2!1sid!2sid', '2024-11-07 13:09:24'),
(5, 0, 'Arboretum Nyaru Menteng', 'Arboretum Nyaru Menteng adalah sebuah kawasan hutan yang di dalamnya terdapat banyak species flora dan fauna, yang menjadi objek wisata menarik di kota Palangka Raya.', 'WhatsApp Image 2024-11-07 at 13.40.44_7a23d24d.jpg', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3987.295984214753!2d113.77618117495787!3d-2.037442836908412!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dfcb8b31d2712b7%3A0xc554a53b5df52115!2sBorneo%20Orangutan%20Survival%20Foundation%20(BOSF)%20Nyaru%20Menteng!5e0!3m2!1sid!2sid!4v1730969131712!5m2!1sid!2sid', '2024-11-07 13:42:30'),
(7, 0, 'Desa Wisata Sei Gohong', 'Sei Gohong adalah destinasi wisata alam yang terletak di dekat Kota Palangka Raya, Kalimantan Tengah. Tempat ini dikenal karena keindahan alamnya yang masih asri, dengan suasana hutan tropis dan aliran sungai yang jernih. Wisatawan dapat menikmati berbagai aktivitas, seperti berenang di sungai, berperahu, atau berjalan-jalan di sekitar kawasan hutan.\r\n', 'P_20131016_182526.jpg', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d255201.4145714125!2d113.40675760829092!3d-1.9439649394984824!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dfcea42e726d2fb%3A0x61cc9e24d1c22ff7!2sSei%20Gohong%2C%20Kec.%20Bukit%20Batu%2C%20Kota%20Palangka%20Raya%2C%20Kalimantan%20Tengah!5e0!3m2!1sid!2sid!4v1730968685729!5m2!1sid!2sid', '2024-11-07 15:41:15'),
(8, 0, 'Pulau Kaja', 'Pulau Kaja adalah salah satu pulau yang berada di Kelurahan Sei Gohong, Kecamatan Bukit Batu, Kota Palangkaraya, Kalimantan Tengah. Pulau ini lebih populer sebagai tempat wisata alam yang berada di sungai Kahayan. Pulau ini merupakan tempat pelepasan Orang utan yang telah selesai menjalani masa rehabilitasi di Arboretum Nyaru Menteng.', '21012018013359.jpg', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3987.4974496646078!2d113.76268547495712!3d-1.9543736367212157!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dfc95e390034c21%3A0x921c67725c08fd23!2sPulau%20Kaja!5e0!3m2!1sid!2sid!4v1730969848009!5m2!1sid!2sid', '2024-11-07 15:58:40'),
(9, 0, 'Bukit Batu', 'Bukit Batu ini terkenal dengan formasi batuan besar yang menciptakan pemandangan dramatis di tengah hutan Kalimantan. Selain keindahan alamnya, Bukit Batu juga memiliki nilai spiritual dan historis yang penting bagi masyarakat Dayak. Konon, bukit ini adalah tempat pertapaan Tjilik Riwut, salah satu pahlawan nasional dan tokoh penting Kalimantan Tengah.', 'palangka raya 8.JPG', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3987.636022831786!2d113.46547837495676!3d-1.895124936594594!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dfce3fd223cf5d5%3A0xcb4e6c653c6fae85!2sWisata%20Bukit%20Batu%20Pertapaan%20Tjilik%20Riwut!5e0!3m2!1sid!2sid!4v1730979786881!5m2!1sid!2sid', '2024-11-07 18:43:40'),
(10, 0, 'Sungai Kahayan', 'Sungai ini merupakan sungai terbesar di provinsi tersebut dan menawarkan pemandangan alam yang indah serta pengalaman wisata yang unik.', 'Palangkaraya-Lands.jpg', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2041629.7013240908!2d112.46721400250743!3d-1.928703964527112!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dfcabf2c28e3a45%3A0x6f190806028a0095!2sKahayan%20River!5e0!3m2!1sid!2sid!4v1730982954389!5m2!1sid!2sid', '2024-11-07 19:36:29'),
(11, 0, 'Sungai Rungan', 'Sungai Rungan merupakan salah satu sungai besar di Kota Palangka Raya yang menawarkan pemandangan alam yang memukau serta pengalaman wisata yang menarik. Sungai ini dikelilingi oleh hutan tropis yang masih alami, memberikan nuansa sejuk dan tenang bagi para pengunjung.', '13188041_1521022371261581_1957611656_n.jpg', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15947.510165322181!2d113.90744454715185!3d-2.19998107248566!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dfcb24f568cb867%3A0x5454362d74222905!2sSungai%20Rungan!5e0!3m2!1sid!2sid!4v1731047366987!5m2!1sid!2sid', '2024-11-08 13:30:02'),
(12, 0, 'Bukit Tangkiling', 'Bukit ini menawarkan panorama alam yang menawan dengan pemandangan hutan, sungai, dan lanskap kota dari ketinggian. ', 'IMG-20230413-WA0001.jpg', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3987.410415761977!2d113.7514730786831!3d-1.9906850315988511!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dfcc070d476c45b%3A0xf22fe0289a7794e6!2sBukit%20Tangkiling!5e0!3m2!1sid!2sid!4v1731051245133!5m2!1sid!2sid', '2024-11-08 14:34:33'),
(13, 2, 'Taman Pemuda', 'Taman Pemuda di Palangka Raya adalah ruang publik yang populer di kalangan masyarakat setempat dan wisatawan yang ingin menikmati suasana kota yang sejuk dan asri.', 'WhatsApp Image 2024-11-08 at 20.04.47_9c09c98f.jpg', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3986.837105454756!2d113.91739457495896!3d-2.215056237346527!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dfcb2f7a684ec87%3A0x544095322c488ef4!2sTaman%20Pemuda!5e0!3m2!1sid!2sid!4v1731071259785!5m2!1sid!2sid', '2024-11-08 20:08:33'),
(14, 2, 'Tugu Seokarno', 'Tugu Soekarno adalah destinasi wisata bersejarah yang terletak di pusat Kota Palangka Raya, Kalimantan Tengah. Monumen ini dibangun untuk memperingati peran Presiden pertama Indonesia, Ir. Soekarno', 'monumen di palangkaraya.jpg', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3986.864125764155!2d113.91871187495884!3d-2.204994037320315!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dfcb25b26ac18e1%3A0x2fd624aa68047115!2sTugu%20Soekarno!5e0!3m2!1sid!2sid!4v1731139886132!5m2!1sid!2sid', '2024-11-09 15:11:58'),
(15, 2, 'Area Pertapaan Tjilik Riwut', 'Tempat ini merupakan lokasi di mana Tjilik Riwut, tokoh penting dalam perjuangan kemerdekaan Indonesia dan pembangunan Kalimantan Tengah, sering melakukan meditasi dan penghayatan spiritual.', '9630_1048803158494_1778187620_97823_1982131_nBukit Batu, tempat pertapaan Alm. Bapak Cilik Riwut (Tokoh Masyakarat adat Dayak yg sakti)....jpg', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3987.639587890117!2d113.46239209678959!3d-1.8935761999999978!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dfce3f937adc867%3A0xe90b54e83776820e!2sPertapaan%20Tjilik%20Riwut%20Bukit%20Batu!5e0!3m2!1sid!2sid!4v1731246245644!5m2!1sid!2sid', '2024-11-10 20:44:39'),
(16, 2, 'Museum Balanga', 'Museum ini memiliki berbagai koleksi unik, seperti artefak tradisional, senjata, pakaian adat, peralatan rumah tangga, serta dokumentasi mengenai kehidupan masyarakat Dayak', 'Museum-Balanga.jpg', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3986.890035438665!2d113.8996332749588!3d-2.1953021372952377!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dfcb3ca7698d903%3A0xe3c091ed3068a90!2sMuseum%20Balanga!5e0!3m2!1sid!2sid!4v1731247318242!5m2!1sid!2sid', '2024-11-10 21:02:23');

-- --------------------------------------------------------

--
-- Table structure for table `tb_wisata_favorite`
--

CREATE TABLE `tb_wisata_favorite` (
  `id_wisata_favorite` int NOT NULL,
  `id_wisata` int NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_admin`
--
ALTER TABLE `tb_admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `tb_beranda`
--
ALTER TABLE `tb_beranda`
  ADD PRIMARY KEY (`id_beranda`);

--
-- Indexes for table `tb_fasilitas_wisata`
--
ALTER TABLE `tb_fasilitas_wisata`
  ADD PRIMARY KEY (`id_fasilitas_wisata`);

--
-- Indexes for table `tb_gallery_wisata`
--
ALTER TABLE `tb_gallery_wisata`
  ADD PRIMARY KEY (`id_gallery_wisata`);

--
-- Indexes for table `tb_kalender_event`
--
ALTER TABLE `tb_kalender_event`
  ADD PRIMARY KEY (`id_kalender_event`);

--
-- Indexes for table `tb_rating`
--
ALTER TABLE `tb_rating`
  ADD PRIMARY KEY (`id_ratting`);

--
-- Indexes for table `tb_rekomen_kegiatan_wisata`
--
ALTER TABLE `tb_rekomen_kegiatan_wisata`
  ADD PRIMARY KEY (`id_rkw`);

--
-- Indexes for table `tb_rules`
--
ALTER TABLE `tb_rules`
  ADD PRIMARY KEY (`id_rules`);

--
-- Indexes for table `tb_slide_dw`
--
ALTER TABLE `tb_slide_dw`
  ADD PRIMARY KEY (`id_slide_dw`);

--
-- Indexes for table `tb_slide_tt`
--
ALTER TABLE `tb_slide_tt`
  ADD PRIMARY KEY (`id_slide_tt`);

--
-- Indexes for table `tb_tentang`
--
ALTER TABLE `tb_tentang`
  ADD PRIMARY KEY (`id_tentang`);

--
-- Indexes for table `tb_wisata`
--
ALTER TABLE `tb_wisata`
  ADD PRIMARY KEY (`id_wisata`);

--
-- Indexes for table `tb_wisata_favorite`
--
ALTER TABLE `tb_wisata_favorite`
  ADD PRIMARY KEY (`id_wisata_favorite`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_admin`
--
ALTER TABLE `tb_admin`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_beranda`
--
ALTER TABLE `tb_beranda`
  MODIFY `id_beranda` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_fasilitas_wisata`
--
ALTER TABLE `tb_fasilitas_wisata`
  MODIFY `id_fasilitas_wisata` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `tb_gallery_wisata`
--
ALTER TABLE `tb_gallery_wisata`
  MODIFY `id_gallery_wisata` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `tb_kalender_event`
--
ALTER TABLE `tb_kalender_event`
  MODIFY `id_kalender_event` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_rating`
--
ALTER TABLE `tb_rating`
  MODIFY `id_ratting` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tb_rekomen_kegiatan_wisata`
--
ALTER TABLE `tb_rekomen_kegiatan_wisata`
  MODIFY `id_rkw` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `tb_rules`
--
ALTER TABLE `tb_rules`
  MODIFY `id_rules` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_slide_dw`
--
ALTER TABLE `tb_slide_dw`
  MODIFY `id_slide_dw` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tb_slide_tt`
--
ALTER TABLE `tb_slide_tt`
  MODIFY `id_slide_tt` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_tentang`
--
ALTER TABLE `tb_tentang`
  MODIFY `id_tentang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_wisata`
--
ALTER TABLE `tb_wisata`
  MODIFY `id_wisata` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tb_wisata_favorite`
--
ALTER TABLE `tb_wisata_favorite`
  MODIFY `id_wisata_favorite` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
