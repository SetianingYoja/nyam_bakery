-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 24 Jun 2026 pada 06.09
-- Versi server: 8.0.44
-- Versi PHP: 8.5.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `nyambakery`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_wa` varchar(20) DEFAULT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `role` enum('super_admin','editor','viewer') DEFAULT 'viewer',
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `no_wa`, `nama_lengkap`, `email`, `created_at`, `role`, `status`) VALUES
(1, 'kelompoknam', 'paeko', '081390663648', 'Administrator', NULL, '2026-06-19 06:06:43', 'super_admin', 'Aktif'),
(2, 'editor', 'editor123', '62 822-4264-5466', 'Admin Editor', NULL, '2026-06-23 12:47:26', 'editor', 'Aktif'),
(3, 'viewer', 'viewer123', '62 822-4264-5466', 'Admin Viewer', NULL, '2026-06-23 12:47:26', 'viewer', 'Aktif'),
(4, 'aya', 'aya123', '+62 882-3891-5237', 'aya', NULL, '2026-06-23 14:06:50', 'viewer', 'Aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin_log`
--

CREATE TABLE `admin_log` (
  `id` int NOT NULL,
  `admin_id` int DEFAULT NULL,
  `aktivitas` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `alamat_pengiriman`
--

CREATE TABLE `alamat_pengiriman` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `penerima` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `provinsi` varchar(100) DEFAULT NULL,
  `kota` varchar(100) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `alamat_lengkap` text,
  `is_default` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `banner`
--

CREATE TABLE `banner` (
  `id` int NOT NULL,
  `judul` varchar(150) DEFAULT NULL,
  `sub_judul` text,
  `gambar` varchar(255) DEFAULT NULL,
  `tombol_text` varchar(50) DEFAULT NULL,
  `tombol_link` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cabang_toko`
--

CREATE TABLE `cabang_toko` (
  `id` int NOT NULL,
  `nama_cabang` varchar(100) DEFAULT NULL,
  `alamat` text,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `maps_link` text,
  `jam_operasional` varchar(100) DEFAULT NULL,
  `status_cabang` enum('aktif','nonaktif') DEFAULT 'aktif',
  `whatsapp` varchar(20) DEFAULT NULL,
  `default_cabang` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id` int NOT NULL,
  `pesanan_id` int NOT NULL,
  `produk_id` int NOT NULL,
  `varian_id` int DEFAULT NULL,
  `harga` decimal(12,2) DEFAULT NULL,
  `qty` int DEFAULT NULL,
  `subtotal` decimal(12,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri_produk`
--

CREATE TABLE `galeri_produk` (
  `id` int NOT NULL,
  `produk_id` int NOT NULL,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `galeri_produk`
--

INSERT INTO `galeri_produk` (`id`, `produk_id`, `gambar`) VALUES
(1, 5, '1781880794_Screenshot 2026-06-12 140101.png'),
(2, 6, '1781894215_Screenshot 2026-06-12 140117.png'),
(3, 5, '1781944178_Screenshot 2026-06-19 125135.png'),
(4, 5, '1781944187_Screenshot 2026-06-19 125135.png'),
(5, 5, '1781944212_Screenshot 2026-06-19 122421.png'),
(6, 5, '1781944234_Screenshot 2026-06-19 122421.png'),
(7, 9, '1782135469_Double Chocolate Chip Cookies.jpg'),
(9, 10, '6a3955935b89d_Lotus Biscoff NYC Cookies.jpg'),
(10, 10, '6a39559362394_Double the lotus, double the delight.jpg'),
(11, 10, '6a3955b3065ad_Double Chocolate Chip Cookies.jpg'),
(12, 10, '6a3955b30b0b5_Regrann from @hermina_95 -  Udah lama banget ga makan nih bolu_ Pas kemarin beli bahan kue, liat tepung ketan hitam & beli deh.. Qadarullah…'),
(13, 11, '6a3aad704ece1_Descubra o Éclair_ A Delícia Oculta da Pâtisserie Francesa.jpg'),
(14, 11, '6a3aad7053648_Delicious Discoveries.jpg'),
(15, 12, '6a3aade569e1b_Churros_ Crispy, Cinnamon-Sugar Coated Delight! 🍯🍩✨__Ingredients___1 cup water__1_4 cup unsalted butter__1 tablespoon sugar__1_4 teaspoon salt__.__#Churros #CinnamonSugar #CrispyTreats #EasyDesserts #SweetTreats'),
(16, 13, '6a3abb6dc6a8b_Red velvet cookie er en klasse for seg selv 😮_💨__#cookie #redvelvetcookie #baking #bergen #homemade #smalbuisness.jpg'),
(17, 13, '6a3abb6dcc0f6_Red Velvet Cookies.jpg'),
(19, 19, '6a3ac38c99b83_LevainBakery-StyleChocolateChipCookies__IfyouveeverdreamedofmakingthosefamousthickgooeyandperfectlychewyLevainBakerychocolatechipcookiesathomethisrecipeisforyouCr.jpg'),
(20, 19, '6a3ac38c9cc97_NYCChocolateChipCookies-JanesPatisserie.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `item_keranjang`
--

CREATE TABLE `item_keranjang` (
  `id` int NOT NULL,
  `keranjang_id` int NOT NULL,
  `produk_id` int NOT NULL,
  `varian_id` int DEFAULT NULL,
  `qty` int DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_produk`
--

CREATE TABLE `kategori_produk` (
  `id` int NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `icon_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `kategori_produk`
--

INSERT INTO `kategori_produk` (`id`, `nama_kategori`, `slug`, `icon_url`, `created_at`) VALUES
(1, 'Cookies', NULL, NULL, '2026-06-19 05:19:57'),
(2, 'Cake', NULL, NULL, '2026-06-19 05:19:57'),
(3, 'Pastry', 'pastry', '', '2026-06-19 05:19:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang`
--

CREATE TABLE `keranjang` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kontak_toko`
--

CREATE TABLE `kontak_toko` (
  `id` int NOT NULL,
  `nama_toko` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text,
  `maps_embed` text,
  `instagram` varchar(255) DEFAULT NULL,
  `tiktok` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `pesan` text,
  `dibaca` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifikasi_admin`
--

CREATE TABLE `notifikasi_admin` (
  `id` int NOT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `pesan` text,
  `status` enum('Belum Dibaca','Dibaca') DEFAULT 'Belum Dibaca',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int NOT NULL,
  `pesanan_id` int NOT NULL,
  `metode` varchar(50) DEFAULT NULL,
  `nominal` decimal(12,2) DEFAULT NULL,
  `status` enum('pending','berhasil','gagal') DEFAULT 'pending',
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `alamat_id` int NOT NULL,
  `nomor_pesanan` varchar(50) DEFAULT NULL,
  `subtotal` decimal(12,2) DEFAULT NULL,
  `diskon` decimal(12,2) DEFAULT '0.00',
  `ongkir` decimal(12,2) DEFAULT '0.00',
  `total_bayar` decimal(12,2) DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `status_pesanan` enum('menunggu','diproses','dikirim','selesai','dibatalkan') DEFAULT 'menunggu',
  `catatan` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int NOT NULL,
  `kategori_id` int DEFAULT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `deskripsi` text,
  `harga` decimal(12,2) NOT NULL,
  `berat` int DEFAULT '0',
  `thumbnail` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `jenis_kue` varchar(100) DEFAULT NULL,
  `sku` varchar(100) DEFAULT NULL,
  `jumlah_stok` int DEFAULT '0',
  `total_terjual` int DEFAULT '0',
  `halal` enum('Ya','Tidak') DEFAULT 'Ya',
  `best_seller` tinyint(1) DEFAULT '0',
  `produk_baru` tinyint(1) DEFAULT '1',
  `satuan_berat` varchar(10) DEFAULT 'gram',
  `diskon` int DEFAULT '0',
  `diarsipkan` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `kategori_id`, `nama_produk`, `slug`, `deskripsi`, `harga`, `berat`, `thumbnail`, `created_at`, `jenis_kue`, `sku`, `jumlah_stok`, `total_terjual`, `halal`, `best_seller`, `produk_baru`, `satuan_berat`, `diskon`, `diarsipkan`) VALUES
(4, 3, 'Croissant Butter', 'croissant-butter', '', 25000.00, 0, 'croissant.jpg', '2026-06-19 05:20:17', '', 'c', 3, 0, 'Ya', 1, 0, 'gram', 0, 1),
(5, 2, 'bolu ketan ', 'bolu-ketan', 'bolu ketan hitam dengan lelehan keju melt yag di buat dengan bahan premium ', 50000.00, 500, '1782133530_Regrann from @hermina_95 -  Udah lama banget ga makan nih bolu_ Pas kemarin beli bahan kue, liat tepung ketan hitam & beli deh.. Qadarullah…', '2026-06-19 14:53:14', 'bolu', 'ASUS-VB14', 100, 0, 'Ya', 1, 0, 'gram', 0, 0),
(6, 2, 'matcha cake', 'matcha-cake', 'hhhhhhhhhh', 70000.00, 800, '1782133481_🍵 Matcha Layer Cake Recipe.jpg', '2026-06-19 18:36:55', 'kue basah', 'kuematcha', 20, 0, 'Tidak', 1, 0, 'gram', 5, 0),
(7, 2, 'bolu kering', 'bolu-kering', 'gggggggggg', 30000.00, 100, '1782133416_Bolu bahulu atau bolu kampung atau bolu kering atau bolu jadul 🤣🤣🤣 atau bolu apa lagi yaaaa namanya____ Colek @yenny_star udh lama ngak….jpg', '2026-06-20 07:00:58', 'kue kering', 'bolu kering', 200, 0, 'Ya', 1, 0, 'gram', 0, 0),
(8, 3, 'donat gula', 'donat-gula', 'Donat lembut dengan tekstur empuk dan mengembang sempurna, dibuat dari bahan-bahan premium seperti tepung terigu berkualitas, susu segar, telur pilihan, dan mentega premium. Dibalut taburan gula halus yang manis dan lembut, menghadirkan cita rasa klasik yang nikmat di setiap gigitan. Diproduksi fresh setiap hari untuk menjaga kualitas, rasa, dan kesegarannya.\r\n', 10000.00, 500, '1781948157_手作りドーナツ.jpg', '2026-06-20 09:35:57', 'kue basah', 'donat', 200, 0, 'Ya', 1, 0, 'gram', 0, 0),
(9, 1, 'Double Choco Cookies', 'double-choco-cookies', 'Nikmati kelezatan Double Choco Cookies yang dibuat dari bahan-bahan premium pilihan. Perpaduan adonan cokelat berkualitas tinggi dengan taburan chocolate chips melimpah menciptakan rasa cokelat yang lebih kaya dan intens di setiap gigitan. Memiliki tekstur renyah di luar namun tetap lembut di bagian dalam, menjadikannya camilan sempurna untuk menemani waktu santai Anda. Diproduksi fresh setiap hari untuk menjaga kualitas dan cita rasa terbaik.', 30000.00, 400, '1782135469_Soft Batch Double Chocolate Fudge Cookies.jpg', '2026-06-22 13:37:20', '', 'DCC', 500, 0, 'Ya', 0, 1, 'gram', 10, 0),
(10, 1, 'Lotus kukis', 'lotus-kukis', 'Cookies premium dengan rasa karamel khas Lotus Biscoff yang manis dan lezat. Tekstur renyah berpadu dengan topping Lotus yang melimpah, menciptakan camilan istimewa yang cocok dinikmati kapan saja.', 80000.00, 800, '1782139306_Double the lotus, double the delight.jpg', '2026-06-22 14:41:46', NULL, 'LTS', 1000, 0, 'Ya', 0, 1, 'gram', 20, 0),
(11, 3, 'Sus Vla', 'sus-vla', 'sus vla lebut', 10.00, 60, '1782230384_Yummy.jpg', '2026-06-23 15:59:44', NULL, 'sus', 4, 0, 'Tidak', 1, 0, 'gram', 0, 0),
(12, 3, 'churos', 'churos', 'churos nikmat', 30000.00, 800, '1782230501_download (1).jpg', '2026-06-23 16:01:41', NULL, 'churos', 300, 0, 'Tidak', 0, 1, 'gram', 0, 0),
(13, 1, 'red velvet cookies', 'red-velvet-cookies', 'red velvet kukis', 30000.00, 800, '1782233965_ICanTStopMakingTheseChewyRedVelvetTreats.jpg', '2026-06-23 16:59:25', '', 'kukis', 600, 0, 'Ya', 1, 0, 'gram', 10, 0),
(19, 1, 'original kukis', 'original-kukis', 'kukis original', 30000.00, 400, '1782236044_download1.jpg', '2026-06-23 17:34:04', 'Cookies', 'kukis', 20, 0, 'Ya', 1, 0, 'gram', 0, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `promo`
--

CREATE TABLE `promo` (
  `id` int NOT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `deskripsi` text,
  `gambar` varchar(255) DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `aktif` tinyint(1) DEFAULT '1',
  `urutan` int DEFAULT '0',
  `tampil_katalog` tinyint(1) DEFAULT '1',
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `produk_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `review_produk`
--

CREATE TABLE `review_produk` (
  `id` int NOT NULL,
  `produk_id` int NOT NULL,
  `user_id` int NOT NULL,
  `rating` int DEFAULT NULL,
  `komentar` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_permission`
--

CREATE TABLE `role_permission` (
  `id` int NOT NULL,
  `role_name` varchar(50) DEFAULT NULL,
  `dashboard` tinyint(1) DEFAULT NULL,
  `produk` tinyint(1) DEFAULT NULL,
  `kategori` tinyint(1) DEFAULT NULL,
  `cabang` tinyint(1) DEFAULT NULL,
  `promo` tinyint(1) DEFAULT NULL,
  `sosial_media` tinyint(1) DEFAULT NULL,
  `admin` tinyint(1) DEFAULT NULL,
  `role_menu` tinyint(1) DEFAULT NULL,
  `banner` tinyint(1) DEFAULT '0',
  `pesanan` tinyint(1) DEFAULT '0',
  `produk_view` tinyint(1) DEFAULT '0',
  `produk_tambah` tinyint(1) DEFAULT '0',
  `produk_edit` tinyint(1) DEFAULT '0',
  `produk_hapus` tinyint(1) DEFAULT '0',
  `admin_view` tinyint(1) DEFAULT '0',
  `admin_tambah` tinyint(1) DEFAULT '0',
  `admin_edit` tinyint(1) DEFAULT '0',
  `admin_hapus` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `role_permission`
--

INSERT INTO `role_permission` (`id`, `role_name`, `dashboard`, `produk`, `kategori`, `cabang`, `promo`, `sosial_media`, `admin`, `role_menu`, `banner`, `pesanan`, `produk_view`, `produk_tambah`, `produk_edit`, `produk_hapus`, `admin_view`, `admin_tambah`, `admin_edit`, `admin_hapus`) VALUES
(1, 'super_admin', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(2, 'editor', 1, 1, 1, 1, 1, 1, 0, 0, 0, 0, 1, 1, 1, 0, 0, 0, 0, 0),
(3, 'viewer', 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sosial_media`
--

CREATE TABLE `sosial_media` (
  `id` int NOT NULL,
  `cabang_id` int DEFAULT NULL,
  `platform` varchar(50) DEFAULT NULL,
  `link` text,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `icon` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `varian_produk`
--

CREATE TABLE `varian_produk` (
  `id` int NOT NULL,
  `produk_id` int NOT NULL,
  `nama_varian` varchar(100) NOT NULL,
  `harga_tambahan` decimal(12,2) DEFAULT '0.00',
  `stok` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `voucher`
--

CREATE TABLE `voucher` (
  `id` int NOT NULL,
  `kode` varchar(50) DEFAULT NULL,
  `nama_voucher` varchar(100) DEFAULT NULL,
  `tipe_diskon` enum('persen','nominal') DEFAULT NULL,
  `nilai_diskon` decimal(12,2) DEFAULT NULL,
  `minimal_belanja` decimal(12,2) DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `aktif` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `produk_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `admin_log`
--
ALTER TABLE `admin_log`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `alamat_pengiriman`
--
ALTER TABLE `alamat_pengiriman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_alamat_user` (`user_id`);

--
-- Indeks untuk tabel `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cabang_toko`
--
ALTER TABLE `cabang_toko`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_detail_pesanan` (`pesanan_id`),
  ADD KEY `fk_detail_produk` (`produk_id`),
  ADD KEY `fk_detail_varian` (`varian_id`);

--
-- Indeks untuk tabel `galeri_produk`
--
ALTER TABLE `galeri_produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_produk_galeri` (`produk_id`);

--
-- Indeks untuk tabel `item_keranjang`
--
ALTER TABLE `item_keranjang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_item_keranjang` (`keranjang_id`),
  ADD KEY `fk_item_produk` (`produk_id`),
  ADD KEY `fk_item_varian` (`varian_id`);

--
-- Indeks untuk tabel `kategori_produk`
--
ALTER TABLE `kategori_produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indeks untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_keranjang_user` (`user_id`);

--
-- Indeks untuk tabel `kontak_toko`
--
ALTER TABLE `kontak_toko`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notifikasi_user` (`user_id`);

--
-- Indeks untuk tabel `notifikasi_admin`
--
ALTER TABLE `notifikasi_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pembayaran_pesanan` (`pesanan_id`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_pesanan` (`nomor_pesanan`),
  ADD KEY `fk_pesanan_user` (`user_id`),
  ADD KEY `fk_pesanan_alamat` (`alamat_id`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_produk_kategori` (`kategori_id`);

--
-- Indeks untuk tabel `promo`
--
ALTER TABLE `promo`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `review_produk`
--
ALTER TABLE `review_produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_review_produk` (`produk_id`),
  ADD KEY `fk_review_user` (`user_id`);

--
-- Indeks untuk tabel `role_permission`
--
ALTER TABLE `role_permission`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sosial_media`
--
ALTER TABLE `sosial_media`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `varian_produk`
--
ALTER TABLE `varian_produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_varian_produk` (`produk_id`);

--
-- Indeks untuk tabel `voucher`
--
ALTER TABLE `voucher`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indeks untuk tabel `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_wishlist_user` (`user_id`),
  ADD KEY `fk_wishlist_produk` (`produk_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `admin_log`
--
ALTER TABLE `admin_log`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `alamat_pengiriman`
--
ALTER TABLE `alamat_pengiriman`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `banner`
--
ALTER TABLE `banner`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `cabang_toko`
--
ALTER TABLE `cabang_toko`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `galeri_produk`
--
ALTER TABLE `galeri_produk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `item_keranjang`
--
ALTER TABLE `item_keranjang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori_produk`
--
ALTER TABLE `kategori_produk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kontak_toko`
--
ALTER TABLE `kontak_toko`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `notifikasi_admin`
--
ALTER TABLE `notifikasi_admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `promo`
--
ALTER TABLE `promo`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `review_produk`
--
ALTER TABLE `review_produk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `role_permission`
--
ALTER TABLE `role_permission`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `sosial_media`
--
ALTER TABLE `sosial_media`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `varian_produk`
--
ALTER TABLE `varian_produk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `voucher`
--
ALTER TABLE `voucher`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `alamat_pengiriman`
--
ALTER TABLE `alamat_pengiriman`
  ADD CONSTRAINT `fk_alamat_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_detail_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`),
  ADD CONSTRAINT `fk_detail_varian` FOREIGN KEY (`varian_id`) REFERENCES `varian_produk` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `galeri_produk`
--
ALTER TABLE `galeri_produk`
  ADD CONSTRAINT `fk_galeri_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_produk_galeri` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `item_keranjang`
--
ALTER TABLE `item_keranjang`
  ADD CONSTRAINT `fk_item_keranjang` FOREIGN KEY (`keranjang_id`) REFERENCES `keranjang` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_item_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_item_varian` FOREIGN KEY (`varian_id`) REFERENCES `varian_produk` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `fk_keranjang_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `fk_notifikasi_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `fk_pesanan_alamat` FOREIGN KEY (`alamat_id`) REFERENCES `alamat_pengiriman` (`id`),
  ADD CONSTRAINT `fk_pesanan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_produk` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `review_produk`
--
ALTER TABLE `review_produk`
  ADD CONSTRAINT `fk_review_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_review_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `varian_produk`
--
ALTER TABLE `varian_produk`
  ADD CONSTRAINT `fk_varian_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `fk_wishlist_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_wishlist_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
