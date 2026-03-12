-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 09, 2026 at 09:55 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perfume_aroma`
--

-- --------------------------------------------------------

--
-- Table structure for table `bills`
--

CREATE TABLE `bills` (
  `id` int NOT NULL,
  `id_user` int NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `shipping_fee` decimal(10,2) DEFAULT '0.00',
  `total` decimal(12,2) GENERATED ALWAYS AS ((`subtotal` + `shipping_fee`)) STORED,
  `note` text,
  `status` tinyint NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bills`
--

INSERT INTO `bills` (`id`, `id_user`, `subtotal`, `shipping_fee`, `note`, `status`, `created_at`, `updated_at`) VALUES
(7, 31, 9600000.00, 0.00, NULL, 0, '2026-03-01 16:48:15', '2026-03-01 16:48:15'),
(8, 31, 12500000.00, 0.00, NULL, 0, '2026-03-01 16:52:46', '2026-03-01 16:52:46'),
(9, 31, 8100000.00, 0.00, '', 0, '2026-03-01 16:56:05', '2026-03-01 16:56:05'),
(10, 31, 12500000.00, 0.00, '', 1, '2026-03-01 17:08:21', '2026-03-04 09:51:05'),
(11, 31, 9600000.00, 0.00, NULL, 2, '2026-03-01 17:16:32', '2026-03-04 16:44:14'),
(12, 31, 5200000.00, 0.00, 'giao hàng tốc độ dùm', 3, '2026-03-01 17:21:22', '2026-03-04 09:45:45');

-- --------------------------------------------------------

--
-- Table structure for table `bill_details`
--

CREATE TABLE `bill_details` (
  `id` int NOT NULL,
  `id_bill` int NOT NULL,
  `id_prod` int NOT NULL,
  `quantity` int NOT NULL,
  `price` float(10,2) NOT NULL,
  `total_price` float(12,2) GENERATED ALWAYS AS ((`price` * `quantity`)) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bill_details`
--

INSERT INTO `bill_details` (`id`, `id_bill`, `id_prod`, `quantity`, `price`) VALUES
(6, 7, 2, 3, 3200000.00),
(7, 8, 1, 1, 2900000.00),
(8, 8, 2, 3, 3200000.00),
(9, 9, 5, 1, 2400000.00),
(10, 9, 6, 3, 1900000.00),
(11, 10, 1, 1, 2900000.00),
(12, 10, 2, 3, 3200000.00),
(13, 11, 8, 2, 2200000.00),
(14, 11, 10, 2, 2600000.00),
(15, 12, 10, 1, 2600000.00),
(16, 12, 7, 1, 2600000.00);

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int NOT NULL,
  `ten_nhan_hang` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `quoc_gia` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mo_ta` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `hinh_anh` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `ten_nhan_hang`, `quoc_gia`, `mo_ta`, `hinh_anh`, `created_at`) VALUES
(1, 'Dior', 'Pháp', 'Thương hiệu cao cấp nổi tiếng về thời trang và nước hoa.', 'dior.jpg', '2026-01-19 09:06:05'),
(2, 'Chanel', 'Pháp', 'Biểu tượng thời trang và mùi hương sang trọng.', 'chanel.jpg', '2026-01-19 09:06:05'),
(3, 'Yves Saint Laurent', 'Pháp', 'Phong cách hiện đại, trẻ trung, mạnh mẽ.', 'ysl.jpg', '2026-01-19 09:06:05'),
(4, 'Versace', 'Ý', 'Hướng đến sự nổi bật và cuốn hút trong nước hoa.', 'eros.jpg', '2026-01-19 09:06:05'),
(5, 'Gucci', 'Ý', 'Nổi tiếng với phong cách thời trang và hương thơm cao cấp.', 'gucci.jpg', '2026-01-19 09:06:05'),
(6, 'Mont Blanc', 'Đức', 'Thương hiệu thanh lịch, đặc trưng với mùi gỗ sạch.', 'montblanc.jpg', '2026-01-19 09:06:05'),
(7, 'Prada', 'Ý', 'Định hướng hiện đại, tối giản và tinh tế.', 'prada.jpg', '2026-01-19 09:06:05'),
(8, 'Issey Miyake', 'Nhật', 'Phong cách tươi mát, thanh nhẹ, cảm hứng thiên nhiên.', 'issey.jpg', '2026-01-19 09:06:05'),
(9, 'Giorgio Armani', 'Ý', 'Lịch lãm, trưởng thành, phù hợp công sở.', 'gio.jpg', '2026-01-19 09:06:05'),
(10, 'Bvlgari', 'Ý', 'Đậm chất phương Tây sang trọng và quý phái.', 'bvlgari.jpg', '2026-01-19 09:06:05'),
(11, 'Tom Ford', 'Mỹ', 'Nước hoa quyến rũ, mạnh mẽ và khá cá tính.', 'tomford.jpg', '2026-01-19 09:06:05'),
(15, 'Dior 02', 'Pháp', 'jkkl', '1772539001_1772535225_Eros4.jpg', '2026-03-03 11:56:41');

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` int NOT NULL,
  `id_user` int NOT NULL,
  `id_prod` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `id_user`, `id_prod`, `quantity`, `created_at`, `updated_at`) VALUES
(26, 31, 17, 3, '2026-03-04 06:20:03', '2026-03-04 09:34:12'),
(29, 31, 8, 2, '2026-03-04 09:35:23', '2026-03-04 09:35:23');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int NOT NULL,
  `id_bill` int DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(10) NOT NULL,
  `city` varchar(100) NOT NULL,
  `district` varchar(100) NOT NULL,
  `street_address` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `id_bill`, `full_name`, `email`, `phone`, `city`, `district`, `street_address`, `created_at`, `updated_at`) VALUES
(1, 7, 'Trương Minh Tiến', 'tmt111021@gmail.com', '0981691771', 'hồ chí minh', 'bình tân', '7 tdt', '2026-03-01 16:48:15', '2026-03-01 16:48:15'),
(2, 8, 'Trương Minh Tiến', 'tmt111021@gmail.com', '0981691771', 'hồ chí minh', 'bình tân', '7 tdt', '2026-03-01 16:52:46', '2026-03-01 16:52:46'),
(3, 9, 'Trương Minh Tiến', 'tmt111021@gmail.com', '0981691771', 'hồ chí minh', 'bình tân', '7 tdt', '2026-03-01 16:56:05', '2026-03-01 16:56:05'),
(4, 10, 'Trương Minh Tiến', 'tmt111021@gmail.com', '0981691771', 'hồ chí minh', 'bình tân', '7 tdt', '2026-03-01 17:08:21', '2026-03-01 17:08:21'),
(5, 11, 'Trương Minh Tiến 126', 'tmt111021@gmail.com', '0981691771', 'hồ chí minh', 'bình tân', '7 tdt', '2026-03-01 17:16:32', '2026-03-01 17:16:32'),
(6, 12, 'Trương Minh Tiến', 'tmt111021@gmail.com', '0981691771', 'hồ chí minh', 'bình chánh', '7 tdt', '2026-03-01 17:21:22', '2026-03-01 17:21:22');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int NOT NULL,
  `category_id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `summary` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `content` longtext NOT NULL,
  `views` int DEFAULT '0',
  `status` tinyint DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `category_id`, `title`, `summary`, `image`, `content`, `views`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Review Dior Sauvage – Mùi hương nam tính và lịch lãm', 'Những mùi hương nam tính, lịch lãm phù hợp đi làm và dự tiệc.', 'blog1.jpg', 'Dior Sauvage là dòng nước hoa nam nổi tiếng với hương cam bergamot tươi mát kết hợp cùng tiêu và ambroxan, mang lại cảm giác mạnh mẽ, nam tính và rất dễ sử dụng trong nhiều hoàn cảnh khác nhau.', 120, 1, '2026-02-02 16:11:24', '2026-02-02 17:19:08'),
(2, 1, 'Review Chanel Coco Mademoiselle – Sang trọng và quyến rũ', 'Những mùi hương nam tính, lịch lãm phù hợp đi làm và dự tiệc.', 'blog2.jpg', 'Coco Mademoiselle là biểu tượng của sự thanh lịch với hương cam chanh, hoa hồng và hoắc hương, phù hợp cho phụ nữ hiện đại, tự tin và tinh tế.', 95, 1, '2026-02-02 16:11:24', '2026-02-02 17:19:11'),
(3, 2, 'EDP, EDT và Cologne khác nhau như thế nào?', 'Những mùi hương nam tính, lịch lãm phù hợp đi làm và dự tiệc.', 'blog3.jpg', 'Nhiều người mới chơi nước hoa thường băn khoăn giữa các loại nồng độ như Eau de Parfum, Eau de Toilette hay Cologne. Sự khác biệt chính nằm ở tỷ lệ tinh dầu và độ lưu hương.', 180, 1, '2026-02-02 16:11:24', '2026-02-02 17:19:13'),
(4, 3, 'Xu hướng mùi hương nước hoa nổi bật năm 2025', 'Những mùi hương nam tính, lịch lãm phù hợp đi làm và dự tiệc.', 'blog4.jpg', 'Năm 2025 đánh dấu sự lên ngôi của các mùi hương gỗ, da thuộc và hương phương Đông, mang lại cảm giác ấm áp, cá tính và sang trọng.', 150, 1, '2026-02-02 16:11:24', '2026-02-02 17:19:15'),
(5, 4, 'Cách chọn nước hoa theo mùa và thời tiết', 'Những mùi hương nam tính, lịch lãm phù hợp đi làm và dự tiệc.', 'blog5.jpg', 'Việc lựa chọn nước hoa phù hợp theo mùa giúp mùi hương dễ chịu hơn. Mùa hè nên chọn hương citrus tươi mát, trong khi mùa đông phù hợp với hương gỗ và vani.', 210, 1, '2026-02-02 16:11:24', '2026-02-02 17:19:17'),
(6, 4, 'Cách chọn nước hoa phù hợp với cá tính', 'Những mùi hương nam tính, lịch lãm phù hợp đi làm và dự tiệc.', 'blog6.jpg', 'Mỗi cá tính đều có một mùi hương đại diện. Người năng động phù hợp với hương tươi mát, trong khi người trầm tính nên chọn hương ấm và sâu.', 175, 1, '2026-02-02 16:11:24', '2026-02-02 17:19:20');

-- --------------------------------------------------------

--
-- Table structure for table `news_categories`
--

CREATE TABLE `news_categories` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `news_categories`
--

INSERT INTO `news_categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Review nước hoa', 'Đánh giá chi tiết các dòng nước hoa nam, nữ, unisex', '2026-02-02 16:09:24', '2026-02-02 16:09:24'),
(2, 'Kiến thức mùi hương', 'Chia sẻ kiến thức về mùi hương, nồng độ, cách sử dụng nước hoa', '2026-02-02 16:09:24', '2026-02-02 16:09:24'),
(3, 'Xu hướng nước hoa', 'Cập nhật các xu hướng mùi hương mới nhất trên thị trường', '2026-02-02 16:09:24', '2026-02-02 16:09:24'),
(4, 'Hướng dẫn chọn mùi', 'Hướng dẫn chọn nước hoa phù hợp với cá tính, mùa và hoàn cảnh', '2026-02-02 16:09:24', '2026-02-02 16:09:24');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `ten_san_pham` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_nhan_hang` int NOT NULL,
  `mua` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gia` decimal(10,2) NOT NULL,
  `mo_ta` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `hinh_anh` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `diem_danh_gia` decimal(3,2) DEFAULT '0.00',
  `luot_danh_gia` int DEFAULT '0',
  `so_luong_con_lai` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `ten_san_pham`, `id_nhan_hang`, `mua`, `gia`, `mo_ta`, `hinh_anh`, `diem_danh_gia`, `luot_danh_gia`, `so_luong_con_lai`, `created_at`) VALUES
(1, 'Dior Sauvage Eau de Toilette', 1, 'Summer', 2900000.00, 'Hương cam chanh, tiêu và ambroxan nam tính, hiện đại.', 'Dior1.jpg', 4.80, 1500, 20, '2026-01-19 09:07:50'),
(2, 'Bleu de Chanel Eau de Parfum', 2, 'Spring', 3200000.00, 'Mùi gỗ hổ phách xanh, sang trọng, lịch lãm.', 'Chanel2.webp', 4.90, 1800, 18, '2026-01-19 09:07:50'),
(3, 'YSL Y Eau de Parfum', 3, 'Fall', 2500000.00, 'Tươi sạch, spicy nhẹ, phù hợp môi trường công sở.', 'YSL3.jpg', 4.70, 820, 16, '2026-01-19 09:07:50'),
(4, 'Versace Eros', 4, 'Winter', 2300000.00, 'Vanilla + Mint + Tonka Bean ngọt quyến rũ.', 'Eros4.jpg', 4.60, 600, 12, '2026-01-19 09:07:50'),
(5, 'Gucci Guilty Pour Homme', 5, 'Fall', 2400000.00, 'Hương gỗ cay ấm, trẻ trung và nam tính.', 'Gucci5.jpg', 4.40, 450, 15, '2026-01-19 09:07:50'),
(6, 'Mont Blanc Legend Spirit', 6, 'Spring', 1900000.00, 'Tươi mát, sạch, hợp khí hậu nóng ẩm.', 'Spirit6.jpg', 4.50, 400, 25, '2026-01-19 09:07:50'),
(7, 'Prada Luna Rossa Carbon', 7, 'Spring', 2600000.00, 'Carbon sạch, hiện đại, hợp đi làm.', 'Prada7.jpg', 4.60, 760, 14, '2026-01-19 09:07:50'),
(8, 'Issey Miyake L’eau d’Issey Pour Homme', 8, 'Summer', 2200000.00, 'Citrus + nước biển thanh sạch, siêu dễ dùng.', 'Eau8.jpg', 4.40, 550, 22, '2026-01-19 09:07:50'),
(9, 'Acqua di Gio Profumo', 9, 'Fall', 3200000.00, 'Sang trọng, trưởng thành, hương biển + nhang.', 'Gio9.jpg', 4.80, 1300, 10, '2026-01-19 09:07:50'),
(10, 'Bvlgari Man In Black', 10, 'Winter', 2600000.00, 'Gia vị + rum + da, nam tính và ấm.', 'Bvlgari10.jpg', 4.60, 500, 9, '2026-01-19 09:07:50'),
(11, 'Tom Ford Noir Extreme', 11, 'Winter', 4200000.00, 'Oriental ngọt ấm sexy, hợp thời tiết lạnh.', 'Tomford11.jpg', 4.70, 900, 8, '2026-01-19 09:07:50'),
(12, 'Dolce & Gabbana The One for Men', 11, 'Winter', 2700000.00, 'Thuốc lá + amber ấm áp, quyến rũ buổi tối.', 'Gabbana12.jpg', 4.70, 1200, 10, '2026-01-19 09:07:50'),
(17, 'Dior Sauvage Eau de Toilette 2', 1, 'Summer', 2900000.00, 'tttttttt', '1772535351_Eau8.jpg', 0.00, 0, 210, '2026-03-03 10:19:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` char(11) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT 'user',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password`, `role`, `created_at`, `updated_at`) VALUES
(25, 'user01', 'user01@gmail.com', '0123456701', '$2y$10$z.82pyI.rcITcrNLFkf5ZOkDMq6WvmD2rwVzY941YjODSvzEPGqem', 'user', '2026-02-03 01:49:22', '2026-02-03 01:49:22'),
(26, 'admin00', 'admin00@gmail.com', '0123456700', '$2y$10$o/3YUDZonzEurmcQHrZhPuvJwAz5sox.dcUn2qde6CdrTaPIlTS1G', 'admin', '2026-02-03 01:50:56', '2026-02-03 01:51:09'),
(29, 'Nguyễn Thị Hồng Phúc', 'nguyenthihongphuc112001@gmail.com', '0367821911', '$2y$10$lJCEqqHSqIvlu2SN7spVDuPJOajRIrp4vFhi7bjEwCXH1n3f5nMDK', 'user', '2026-02-26 16:59:45', '2026-03-04 10:59:37'),
(31, 'Trương Minh Tiến', 'tmt111021@gmail.com', '0981691771', '$2y$10$dYZgsOLoeAoMmoe0lFl3DOXYBvAscGubSv2k9bbrol.8dRZ2v4I6m', 'user', '2026-02-26 19:04:51', '2026-03-02 22:48:03');

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_bill_details`
-- (See below for the actual view)
--
CREATE TABLE `vw_bill_details` (
`id` int
,`id_bill` int
,`id_prod` int
,`image` varchar(500)
,`name` varchar(255)
,`price` float(10,2)
,`quantity` int
,`total_price` float(12,2)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_carts`
-- (See below for the actual view)
--
CREATE TABLE `vw_carts` (
`created_at` timestamp
,`id` int
,`id_prod` int
,`id_user` int
,`product_image` varchar(500)
,`product_name` varchar(255)
,`product_price` decimal(10,2)
,`quantity` int
,`total_price` decimal(20,2)
,`updated_at` timestamp
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bills`
--
ALTER TABLE `bills`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bill_details`
--
ALTER TABLE `bill_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news_categories`
--
ALTER TABLE `news_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bills`
--
ALTER TABLE `bills`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `bill_details`
--
ALTER TABLE `bill_details`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `news_categories`
--
ALTER TABLE `news_categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

-- --------------------------------------------------------

--
-- Structure for view `vw_bill_details`
--
DROP TABLE IF EXISTS `vw_bill_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_bill_details`  AS SELECT `bd`.`id` AS `id`, `bd`.`id_bill` AS `id_bill`, `bd`.`id_prod` AS `id_prod`, `bd`.`quantity` AS `quantity`, `bd`.`price` AS `price`, `bd`.`total_price` AS `total_price`, `p`.`ten_san_pham` AS `name`, `p`.`hinh_anh` AS `image` FROM (`bill_details` `bd` join `products` `p` on((`bd`.`id_prod` = `p`.`id`))) ;

-- --------------------------------------------------------

--
-- Structure for view `vw_carts`
--
DROP TABLE IF EXISTS `vw_carts`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_carts`  AS SELECT `c`.`id` AS `id`, `c`.`id_user` AS `id_user`, `c`.`id_prod` AS `id_prod`, `c`.`quantity` AS `quantity`, `p`.`ten_san_pham` AS `product_name`, `p`.`hinh_anh` AS `product_image`, `p`.`gia` AS `product_price`, (`c`.`quantity` * `p`.`gia`) AS `total_price`, `c`.`created_at` AS `created_at`, `c`.`updated_at` AS `updated_at` FROM (`carts` `c` join `products` `p` on((`c`.`id_prod` = `p`.`id`))) ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
