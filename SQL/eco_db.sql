-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 28, 2024 at 07:34 PM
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
-- Database: `eco_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

CREATE TABLE `order_detail` (
  `id` int(11) NOT NULL COMMENT 'ลำดับที่',
  `orderID` int(10) UNSIGNED ZEROFILL NOT NULL COMMENT 'เลขใบสั่งซื้อ',
  `pro_id` int(10) UNSIGNED ZEROFILL NOT NULL COMMENT 'รหัสสินค้า',
  `orderPrice` float NOT NULL COMMENT 'ราคาสินค้า',
  `orderQTY` int(11) NOT NULL COMMENT 'จำนวนที่สั่งซื้อ',
  `Total` float NOT NULL COMMENT 'ราคารวม'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `order_detail`
--

INSERT INTO `order_detail` (`id`, `orderID`, `pro_id`, `orderPrice`, `orderQTY`, `Total`) VALUES
(1, 0000000001, 0000000007, 18290, 1, 18290),
(2, 0000000002, 0000000002, 23990, 1, 23990),
(3, 0000000003, 0000000001, 12500, 1, 12500),
(4, 0000000004, 0000000007, 18290, 1, 18290),
(5, 0000000005, 0000000011, 20490, 1, 20490),
(6, 0000000006, 0000000009, 19790, 15, 296850),
(7, 0000000007, 0000000005, 17390, 1, 17390),
(8, 0000000007, 0000000003, 24690, 1, 24690),
(9, 0000000008, 0000000005, 17390, 7, 121730),
(10, 0000000009, 0000000012, 21290, 5, 106450),
(11, 0000000009, 0000000006, 21390, 5, 106950),
(12, 0000000010, 0000000008, 18790, 5, 93950),
(13, 0000000010, 0000000006, 21390, 5, 106950),
(14, 0000000011, 0000000011, 20490, 1, 20490),
(15, 0000000012, 0000000002, 23990, 2, 47980),
(16, 0000000012, 0000000006, 21390, 1, 21390),
(17, 0000000013, 0000000002, 23990, 1, 23990),
(18, 0000000014, 0000000001, 12500, 6, 75000),
(19, 0000000015, 0000000010, 150, 1, 150),
(20, 0000000015, 0000000003, 24690, 1, 24690),
(21, 0000000016, 0000000002, 23990, 1, 23990),
(22, 0000000016, 0000000006, 21390, 1, 21390),
(23, 0000000017, 0000000002, 23990, 1, 23990),
(24, 0000000017, 0000000011, 23290, 1, 23290),
(25, 0000000018, 0000000011, 23290, 1, 23290),
(26, 0000000019, 0000000011, 23290, 1, 23290);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `pro_id` int(6) UNSIGNED ZEROFILL NOT NULL COMMENT 'รหัสสินค้า',
  `pro_name` varchar(75) NOT NULL COMMENT 'ชื่อสินค้า',
  `detail` varchar(1000) NOT NULL COMMENT 'รายละเอียด',
  `type_id` int(3) UNSIGNED ZEROFILL NOT NULL COMMENT 'รหัสประเภทสินค้า',
  `price` float NOT NULL COMMENT 'ราคา',
  `amount` int(11) NOT NULL COMMENT 'จำนวนสินค้า',
  `image` varchar(50) NOT NULL COMMENT 'รูปภาพ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`pro_id`, `pro_name`, `detail`, `type_id`, `price`, `amount`, `image`) VALUES
(000001, 'Computer SET 01', 'CPU: AMD RYZEN 9 7950X3D 4.2GHz 16C/32T\r\nMainboard: MSI MEG X670E GODLIKE\r\nGraphic card: ONBOARD Radeon™ Graphics\r\nMemory: KINGSTON FURY 16GB (8x2) DDR5 5200MHz\r\nStorage: M.2 WD BLACK SN770 500GB\r\nPower Supply: GIGABYTE P650B 650W (80+ BRONZE)\r\nCase: THERMALTAKE H550 TG ARGB\r\nWarranty: 3 Years\r\n    ', 002, 12500, 20, 'pro_65eefb2edd655.jpg'),
(000002, 'Computer SET 02', '  CPU: AMD RYZEN 5 5500 3.6GHz 6C/12T\r\nMainboard: ASUS PRIME A520M-K\r\nMemory: KINGSTON FURY 16GB (8x2) DDR4 3200MHz\r\nGraphic card: RADEON RX 7600 XT - 16GB GDDR6\r\nStorage: M.2 LEXAR x iHAVECPU NM620 256GB\r\nPower Supply: GIGABYTE P650B 650W (80+ BRONZE)\r\nCase: IHC C407 MINI-3RGB (BLACK)(mATX)\r\nWarranty: 3 Years  ', 002, 23990, 0, 'pro_65eeee211e354.jpg'),
(000003, 'Computer SET 03', ' CPU: AMD RYZEN 5 5600 3.5GHz 6C/12T Mainboard: ASUS PRIME A520M-K Graphic card : RADEON RX 7600 XT  16GB GDDR6 Memory : KINGSTON FURY BEAST 16GB (8x2) DDR4 3200MHz BLACK Storage : M.2 LEXARNM620 256GB (3,300MB/s)  Power Supply: GIGABYTE P650B 650W (80+ BRONZE) Case: IHC C407 MINI-3RGB (WHITE)', 002, 24690, 5, 'pro_65eeee4329415.jpg'),
(000004, 'Computer SET 04', ' CPU: AMD RYZEN 5 7500F 3.7GHz 6C/12T\r\nMainboard: MSI PRO B650M-B\r\nGraphic card: ไม่มีการ์ดจอไม่สามารถใช้งานได้ (อัพเกรดการ์ดจอติดต่อ ADMIN)\r\nMemory: KINGSTON FURY BEAST x iHAVECPU 16GB (8x2) DDR5 5200MHz BLACK\r\nStorage: M.2 LEXAR x iHAVECPU NM620 256GB (3,300MB/s)\r\nPower Supply	GIGABYTE P650B 650W (80+ BRONZE)\r\nCase: SAMA PHS X7 (BLACK)(ATX) | (เลือกเคสติดต่อ ADMIN)\r\nWarranty	3 Years (ยกเว้น CASE ประกัน 1ปี)', 002, 17190, 20, 'pro_65eefb67be395.jpg'),
(000005, 'Computer SET 05', 'CPU: AMD RYZEN 5 8500G 3.5GHz 6C/12T\r\nCooling System: ID-COOLING SE-214-XT-D BLACK\r\nMainboard: MSI PRO A620M-E\r\nGraphic card: ONBOARD Radeon™ Graphics (อัพเกรดการ์ดจอติดต่อ ADMIN)\r\nMemory: KINGSTON FURY BEAST x iHAVECPU 16GB (8x2) DDR5 5200MHz BLACK\r\nStorage: M.2 LEXAR x iHAVECPU NM620 256GB (3,300MB/s)\r\nPower Supply	GIGABYTE P650B 650W (80+ BRONZE)\r\nCase: DARKFLASH DK350 (BLACK)(E-ATX) | (เลือกเคสติดต่อ ADMIN)\r\nWarranty	3 Years (ยกเว้น CASE ประกัน 1ปี)', 002, 17390, 0, 'pro_65eefb8d97709.jpg'),
(000006, 'Computer SET 06', 'CPU: AMD RYZEN 5 8600G 4.3GHz 6C/12T\r\nCooling System: ID-COOLING SE-214-XT-D BLACK\r\nMainboard	ASUS PRIME B650M A WIFI\r\nGraphic card	ONBOARD Radeon™ Graphics (อัพเกรดการ์ดจอติดต่อ ADMIN)\r\nMemory: KINGSTON FURY BEAST x iHAVECPU 16GB (8x2) DDR5 5200MHz BLACK\r\nStorage: M.2 LEXAR x iHAVECPU NM620 256GB (3,300MB/s)\r\nPower Supply: GIGABYTE P650B 650W (80+ BRONZE)\r\nCase: SAMA PHS X7 (BLACK)(ATX) | (เลือกเคสติดต่อ ADMIN)\r\nWarranty	3 Years (ยกเว้น CASE ประกัน 1ปี)', 002, 21390, 19, 'pro_65eefbaf1fd91.jpg'),
(000007, 'Computer SET 07', 'Warranty	3 Years (ยกเว้น CASE ประกัน 1ปี)\r\nCase: DARKFLASH DK415M x iHAVECPU (WHITE)(mATX) | (เลือกเคสติดต่อ ADMIN)\r\nPower Supply:MSI MAG A650BN 650W (80+ BRONZE)\r\nStorage	M.2 WD BLACK SN770 500GB Read (5,000 MB/s)\r\nMemory	KINGSTON FURY BEAST x iHAVECPU 16GB (8x2) DDR4 3200MHz BLACK\r\nGraphic card: ONBOARD Intel® UHD Graphics 770 (อัพเกรดการ์ดจอติดต่อ ADMIN)\r\nMainboard	GIGABYTE B760M DS3H DDR4 (REV.1.0)\r\nCooling System: iHAVECPU G6\r\nCPU: INTEL CORE i5-13500 2.5GHz 14C/20T', 002, 23290, 2, 'pro_6605b05527565.png'),
(000008, 'Computer SET 08', ' Warranty: 3 Years (ยกเว้น CASE ประกัน 1ปี)\r\nCase: iHAVECPU AM20AL (BLACK)(E-ATX) | (เลือกเคสติดต่อ ADMIN)\r\nPower Supply	MSI MAG A650BN 650W (80+ BRONZE)\r\nStorage: M.2 WD BLACK SN770 500GB Read (5,000 MB/s)\r\nMemory: KINGSTON FURY BEAST x iHAVECPU 16GB (8x2) DDR4 3200MHz BLACK\r\nGraphic card: ไม่มีการ์ดจอไม่สามารถใช้งานได้ (อัพเกรดการ์ดจอติดต่อ ADMIN)\r\nMainboard	GIGABYTE B760M DS3H DDR4 (REV.1.0)\r\nCooling System: iHAVECPU G6\r\nCPU: INTEL CORE i5-13400F 2.5GHz 10C/16T', 002, 18790, 15, 'pro_65eefc445befc.png'),
(000009, 'Computer SET 09', 'Warranty	3 Years (ยกเว้น CASE ประกัน 1ปี)\r\nCase: iHAVECPU SIEGE (BLACK)(E-ATX) | (เลือกเคสติดต่อ ADMIN)\r\nPower Supply: MSI MAG A650BN 650W (80+ BRONZE)\r\nStorage: M.2 WD BLACK SN770 500GB Read (5,000 MB/s)\r\nMemory	KINGSTON FURY BEAST x iHAVECPU 16GB (8x2) DDR4 3200MHz BLACK\r\nGraphic card: ไม่มีการ์ดจอไม่สามารถใช้งานได้ (อัพเกรดการ์ดจอติดต่อ ADMIN)\r\nMainboard	GIGABYTE B760M DS3H DDR4 (REV.1.0)\r\nCooling System: iHAVECPU G6\r\nCPU:INTEL CORE I5-14400F 4.7GHz 10C/16T', 002, 19790, 0, 'pro_65eefc610cd3b.png'),
(000010, 'INNO3D GEFORCE RTX 4060 TWIN X2 - 8GB GDDR6', ' Graphic Memory Type :GDDR6 GPU Model:GeForce RTX 4060 GPU Series: NVDIA Geforce 40 Series Base Clock: 1830 MHz Boost Clock: 2460 MHz CUDA Core: 3072 Memory Clock: 17 Gbps Memory Size: 8 GB ', 003, 10790, 15, 'pro_6605b502b7d68.png'),
(000011, 'INNO3D GEFORCE RTX 4060 TI TWIN X2 OC WHITE - 8GB GDDR6', '   Graphic Memory Type: GDDR6 GPU Model: GeForce RTX 4060 TI GPU Series: NVDIA Geforce 40 Series   ', 003, 14900, 5, 'pro_6605b56659060.png'),
(000012, 'MSI GEFORCE RTX 3050 VENTUS 2X 6G OC - 6GB GDDR6', ' Graphic Memory Type: GDDR6 GPU Model: GeForce RTX 3050 GPU Series: NVDIA Geforce 30 Series ', 003, 6900, 8, 'pro_6605b5b11281c.jpg'),
(000013, 'ASROCK RADEON RX 7600 STEEL LEGEND OC - 8GB GDDR6', ' Graphic Memory Type:GDDR6 GPU Model	Radeon: RX 7600 GPU Series: AMD Radeon 7000 Series ', 003, 10790, 8, 'pro_6605b60790072.jpg'),
(000014, 'CORSAIR VENGEANCE RGB 32GB (16x2) DDR5 6000MHz WHITE', ' Memory Brand:CORSAIR Memory Model: Vengeance RGB Memory Capacity: 32GB (16GBx2) Memory Type: DDR5 ', 003, 4990, 8, 'pro_6605b6ac6998a.png'),
(000015, 'ZADAK OC TWIST 16GB (8X2) DDR5 5200MHz WHITE', ' Memory Model: TWIST Memory Capacity: 16GB (8GBx2) Memory Type: DDR5 ', 003, 2690, 5, 'pro_6605b6f18b3bb.jpg'),
(000016, 'T-FORCE VULCAN Z 32GB (16x2) DDR4 3200MHz RED', ' Memory Brand: T-FORCE Memory Model: VULCAN Z Memory Capacity: 32GB (16GBx2) Memory Type: DDR4 ', 003, 2790, 8, 'pro_6605b7203e196.jpg'),
(000017, 'G.SKILL TRIDENT Z5 RGB 32GB (16GBx2) DDR5 5600MHz', ' Memory Brand: G.SKILL Memory Model: Trident Z5 RGB Memory Capacity: 32GB (16GBx2) ', 003, 5990, 1, 'pro_6605b77b41474.jpg'),
(000018, 'LEXAR ARES RGB KIT 32GB (16x2) DDR5 5600MHz', 'Memory Capacity: 32GB (16GBx2) Memory Type: DDR5 Memory Color: BLACK', 003, 4590, 0, 'pro_6605b8261f274.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_marks`
--

CREATE TABLE `tbl_marks` (
  `student_id` int(10) UNSIGNED NOT NULL,
  `student_name` varchar(35) NOT NULL,
  `marks` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_admin`
--

CREATE TABLE `tb_admin` (
  `id` int(6) UNSIGNED ZEROFILL NOT NULL COMMENT 'รหัส ADMIN',
  `name` varchar(30) NOT NULL COMMENT 'ชื่อ ADMIN',
  `lastname` varchar(30) NOT NULL COMMENT 'นามสกุล ADMIN',
  `telephone` int(10) NOT NULL COMMENT 'เบอร์โทรศัพท์ ADMIN',
  `username` varchar(30) NOT NULL COMMENT 'Username ADMIN',
  `password` varchar(128) NOT NULL COMMENT 'Password ADMIN'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tb_admin`
--

INSERT INTO `tb_admin` (`id`, `name`, `lastname`, `telephone`, `username`, `password`) VALUES
(000001, 'Meaw', 'Wipawadee', 938725298, 'MeawWipawadee', 'd404559f602eab6fd602ac7680dacbfaadd13630335e951f097af3900e9de176b6db28512f2e000b9d04fba5133e8b1c6e8df59db3a8ab9d60be4b97cc9e81db'),
(000002, 'Meaw', 'Majaa', 938723456, 'Admin', 'd404559f602eab6fd602ac7680dacbfaadd13630335e951f097af3900e9de176b6db28512f2e000b9d04fba5133e8b1c6e8df59db3a8ab9d60be4b97cc9e81db');

-- --------------------------------------------------------

--
-- Table structure for table `tb_customer`
--

CREATE TABLE `tb_customer` (
  `id` int(3) UNSIGNED ZEROFILL NOT NULL COMMENT 'รหัสสมาชิก',
  `name` varchar(30) NOT NULL COMMENT 'ชื่อ',
  `lastname` varchar(30) NOT NULL COMMENT 'นามสกุล',
  `address` varchar(75) NOT NULL COMMENT 'ที่อยู่',
  `telephone` int(10) NOT NULL COMMENT 'เบอร์โทรศัพท์',
  `username` varchar(25) NOT NULL COMMENT 'Username',
  `password` varchar(128) NOT NULL COMMENT 'รหัสผ่าน'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tb_customer`
--

INSERT INTO `tb_customer` (`id`, `name`, `lastname`, `address`, `telephone`, `username`, `password`) VALUES
(011, 'Meaw', 'Wipawadee', '', 938725298, 'MeawWipawadee', '1234'),
(014, 'Meaw', 'Majaa', '12/3 ต.ไผ่ทอง จ.ระยอง', 938725298, 'MeawMeaw', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `tb_order`
--

CREATE TABLE `tb_order` (
  `orderID` int(10) UNSIGNED ZEROFILL NOT NULL COMMENT 'เลขที่ใบสั่งซื้อ',
  `cus_id` int(6) UNSIGNED ZEROFILL NOT NULL COMMENT 'รหัสลูกค้า',
  `cus_name` varchar(75) NOT NULL COMMENT 'ชื่อลูกค้า',
  `address` text NOT NULL COMMENT 'ที่อยู่',
  `telephone` varchar(10) NOT NULL COMMENT 'เบอร์โทร',
  `total_price` float NOT NULL COMMENT 'ราคารวมสุทธิ',
  `order_status` varchar(1) NOT NULL COMMENT 'สถานะการสั่งซื้อ ',
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'วันที่สั่งซื้อ',
  `dateMonth` varchar(30) NOT NULL COMMENT 'เดือน'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tb_order`
--

INSERT INTO `tb_order` (`orderID`, `cus_id`, `cus_name`, `address`, `telephone`, `total_price`, `order_status`, `reg_date`, `dateMonth`) VALUES
(0000000001, 000001, 'เด็กดี มีมากมาก', '1123', '1234', 12500, '1', '2024-03-28 17:03:20', 'January'),
(0000000002, 000002, 'เด็ก นามีดี', 'ดีมาก', '0987654321', 18290, '2', '2024-03-28 17:03:20', 'January'),
(0000000003, 000003, 'ในนา มีหนู', 'หนูอยู่ในนา', '0938725267', 20490, '0', '2024-03-28 17:03:20', 'February'),
(0000000006, 000004, 'ในนา มีหนู', '123', '1234546789', 296850, '2', '2024-03-28 17:03:20', 'February'),
(0000000007, 000005, 'SS', '1234', '12345', 42080, '0', '2024-03-28 17:03:20', 'February'),
(0000000008, 000006, 'นานา มกราคม', '1234', '123331', 121730, '1', '2024-03-28 17:03:20', 'March'),
(0000000009, 000007, 'xxStylish', '1234', '55674893', 213400, '2', '2024-03-28 17:03:20', 'March'),
(0000000010, 000008, 'เด็กไม่ดี มีมาก', 'มาาากก', '12345', 200900, '0', '2024-03-28 17:03:20', 'March'),
(0000000011, 000009, 'xxStylish', 'xx123', '12345', 20490, '0', '2024-03-28 17:03:20', 'March'),
(0000000014, 000010, 'xxStylish', '1234', '1234', 75000, '0', '2024-03-28 17:03:20', 'March'),
(0000000015, 000011, 'xxStylish', '1234', '1234', 24840, '2', '2024-03-28 17:03:20', 'March'),
(0000000016, 000012, ' Meaw Majaa ', ' 12/3 ต.ไผ่ทอง จ.ระยอง', '938725298', 45380, '1', '2024-03-28 17:03:20', 'March'),
(0000000017, 000011, ' Meaw Wipawadee ', ' 18/88', '938725298', 47280, '1', '2024-03-28 17:08:26', 'March'),
(0000000018, 000014, ' Meaw Majaa ', ' 12/3 ต.ไผ่ทอง จ.ระยอง', '938725298', 23290, '1', '2024-03-28 17:33:07', 'March'),
(0000000019, 000014, ' Meaw Majaa ', ' 12/3 ต.ไผ่ทอง จ.ระยอง', '938725298', 23290, '1', '2024-03-28 17:38:06', 'March');

-- --------------------------------------------------------

--
-- Table structure for table `type`
--

CREATE TABLE `type` (
  `type_id` int(3) UNSIGNED ZEROFILL NOT NULL COMMENT 'รหัสประเภทสินค้า',
  `type_name` varchar(50) NOT NULL COMMENT 'รหัสชื่อประเภทสินค้า'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `type`
--

INSERT INTO `type` (`type_id`, `type_name`) VALUES
(001, 'การ์ดจอ'),
(002, 'คอมพิวเตอร์'),
(003, 'RAM');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`pro_id`);

--
-- Indexes for table `tbl_marks`
--
ALTER TABLE `tbl_marks`
  ADD PRIMARY KEY (`student_id`);

--
-- Indexes for table `tb_admin`
--
ALTER TABLE `tb_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_customer`
--
ALTER TABLE `tb_customer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_order`
--
ALTER TABLE `tb_order`
  ADD PRIMARY KEY (`orderID`);

--
-- Indexes for table `type`
--
ALTER TABLE `type`
  ADD PRIMARY KEY (`type_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `order_detail`
--
ALTER TABLE `order_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ลำดับที่', AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `pro_id` int(6) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT COMMENT 'รหัสสินค้า', AUTO_INCREMENT=12321415;

--
-- AUTO_INCREMENT for table `tbl_marks`
--
ALTER TABLE `tbl_marks`
  MODIFY `student_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_admin`
--
ALTER TABLE `tb_admin`
  MODIFY `id` int(6) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT COMMENT 'รหัส ADMIN', AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_customer`
--
ALTER TABLE `tb_customer`
  MODIFY `id` int(3) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT COMMENT 'รหัสสมาชิก', AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tb_order`
--
ALTER TABLE `tb_order`
  MODIFY `orderID` int(10) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT COMMENT 'เลขที่ใบสั่งซื้อ', AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `type`
--
ALTER TABLE `type`
  MODIFY `type_id` int(3) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT COMMENT 'รหัสประเภทสินค้า', AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
