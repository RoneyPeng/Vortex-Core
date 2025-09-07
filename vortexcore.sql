-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: localhost:3306
-- Thời gian đã tạo: Th8 07, 2025 lúc 02:09 PM
-- Phiên bản máy phục vụ: 8.0.30
-- Phiên bản PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `vortexcore`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danhgia`
--

CREATE TABLE `danhgia` (
  `ID` int NOT NULL,
  `MaKhachHang` int DEFAULT NULL,
  `NgayDanhGia` datetime DEFAULT NULL,
  `NoiDung` text COLLATE utf8mb4_general_ci,
  `MaSanPham` int DEFAULT NULL,
  `HinhAnh` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danhmuc`
--

CREATE TABLE `danhmuc` (
  `ID` int NOT NULL,
  `TenDanhMuc` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `MoTa` text COLLATE utf8mb4_general_ci,
  `TrangThai` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `danhmuc`
--

INSERT INTO `danhmuc` (`ID`, `TenDanhMuc`, `MoTa`, `TrangThai`) VALUES
(1, 'Điện thoại', NULL, NULL),
(2, 'Laptop', NULL, NULL),
(3, 'Máy Tính', NULL, NULL),
(4, 'Máy Tính Bảng', NULL, NULL),
(5, 'Linh Kiện', NULL, NULL),
(6, 'Loa', NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donhang`
--

CREATE TABLE `donhang` (
  `ID` int NOT NULL,
  `MaKhachHang` int DEFAULT NULL,
  `TongTien` decimal(15,2) DEFAULT NULL,
  `NgayTao` datetime DEFAULT NULL,
  `MaPTTT` int DEFAULT NULL,
  `MaPTVC` int DEFAULT NULL,
  `TrangThai` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donhangchitiet`
--

CREATE TABLE `donhangchitiet` (
  `ID` int NOT NULL,
  `MaDonHang` int DEFAULT NULL,
  `MaSanPham` int DEFAULT NULL,
  `SoLuong` int DEFAULT NULL,
  `Gia` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khachhang`
--

CREATE TABLE `khachhang` (
  `ID` int NOT NULL,
  `Email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Pass` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TenKhachHang` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `SDT` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TrangThai` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `khachhang`
--

INSERT INTO `khachhang` (`ID`, `Email`, `Pass`, `TenKhachHang`, `SDT`, `TrangThai`) VALUES
(1, 'admin@gmail.com', '123', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pttt`
--

CREATE TABLE `pttt` (
  `ID` int NOT NULL,
  `TenPTTT` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TrangThai` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ptvc`
--

CREATE TABLE `ptvc` (
  `ID` int NOT NULL,
  `TenPTVC` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TrangThai` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sanpham`
--

CREATE TABLE `sanpham` (
  `ID` int NOT NULL,
  `TenSanPham` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `MaDanhMuc` int DEFAULT NULL,
  `HinhAnh` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `GiaGoc` int DEFAULT NULL,
  `GiaKhuyenMai` int DEFAULT NULL,
  `SoLuong` int DEFAULT NULL,
  `LuotXem` int DEFAULT NULL,
  `NoiBat` tinyint(1) DEFAULT NULL,
  `NgayTao` datetime DEFAULT NULL,
  `TrangThai` tinyint(1) DEFAULT NULL,
  `MoTa` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `sanpham`
--

INSERT INTO `sanpham` (`ID`, `TenSanPham`, `MaDanhMuc`, `HinhAnh`, `GiaGoc`, `GiaKhuyenMai`, `SoLuong`, `LuotXem`, `NoiBat`, `NgayTao`, `TrangThai`, `MoTa`) VALUES
(1, 'Samsung Galaxy Z Fold7 12GB 256GB', 1, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/s/a/samsung-galaxy-z-fold-7-xanh.jpg', 46990000, 44990000, NULL, NULL, 1, NULL, NULL, NULL),
(2, 'iPhone 16 Pro Max 256GB | Chính hãng VN/A', 1, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/i/p/iphone-16-pro-max.png', 34990000, 29990000, NULL, NULL, NULL, NULL, NULL, '...'),
(3, 'Xiaomi 14T Pro 12GB 512GB', 1, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/x/i/xiaomi_14t_pro_1_.png', 17670000, 14890000, NULL, NULL, NULL, NULL, NULL, 'San pham dep'),
(4, 'iPhone 16 Pro Max', 1, 'https://cdn2.fptshop.com.vn/unsafe/360x0/filters:format(webp):quality(75)/iphone_16_pro_max_bda3030b4b.png', 7000000, 5000000, NULL, NULL, NULL, NULL, NULL, 'San pham dep'),
(5, 'iPhone 13 ', 1, 'https://cdn2.fptshop.com.vn/unsafe/360x0/filters:format(webp):quality(75)/iphone_13_b06d633f18.png', 7000000, 5000000, NULL, NULL, NULL, NULL, NULL, '...'),
(6, 'iPhone 14', 1, 'https://cdn2.fptshop.com.vn/unsafe/360x0/filters:format(webp):quality(75)/iphone_14_48a46d1684.png', 10000000, 5000000, NULL, NULL, NULL, NULL, NULL, '...'),
(7, 'iPhone 15', 1, 'https://cdn2.fptshop.com.vn/unsafe/360x0/filters:format(webp):quality(75)/iphone_15_a9308b6994.png', 50000000, 45000000, NULL, NULL, NULL, NULL, NULL, 'dep'),
(8, 'iPhone 15 Plus', 1, 'https://cdn2.fptshop.com.vn/unsafe/360x0/filters:format(webp):quality(75)/iphone_15_plus_80a37cdce5.png', 50000000, 45000000, NULL, NULL, NULL, NULL, NULL, 'dep'),
(9, 'iPhone 15 Pro Max', 1, 'https://cdn2.fptshop.com.vn/unsafe/360x0/filters:format(webp):quality(75)/iphone_15_pro_max_f589ed5358.png', 50000000, 45000000, NULL, NULL, NULL, NULL, NULL, 'dep'),
(10, 'iPhone 16e', 1, 'https://cdn2.fptshop.com.vn/unsafe/360x0/filters:format(webp):quality(75)/iphone_15_pro_max_f589ed5358.png', 50000000, 45000000, NULL, NULL, NULL, NULL, NULL, 'dep'),
(11, 'iPhone 15 Pro ', 1, 'https://cdn2.fptshop.com.vn/unsafe/360x0/filters:format(webp):quality(75)/iphone_15_pro_thumb_0900bfe015.png', 50000000, 45000000, NULL, NULL, NULL, NULL, NULL, 'dep'),
(12, 'iPhone 14 PLus', 1, 'https://cdn2.fptshop.com.vn/unsafe/360x0/filters:format(webp):quality(75)/iphone_15_pro_thumb_0900bfe015.png', 50000000, 45000000, NULL, NULL, NULL, NULL, NULL, 'dep'),
(13, 'Apple MacBook Air M2 2024 8CPU 8GPU 16GB 256GB I Chính hãng Apple Việt Nam', 2, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/i/m/image_1396_1.png', 24990000, 19690000, NULL, NULL, 1, NULL, NULL, NULL),
(15, 'Laptop ASUS Vivobook 15 X1502VA-BQ885W', 2, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/g/r/group_659_42.png', 15990000, 14290000, NULL, NULL, NULL, NULL, NULL, '\r\n\r\n'),
(16, 'Laptop Acer Gaming Nitro Lite 16 NL16-71G-71UJ', 2, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/t/e/text_d_i_7_21.png', 23990000, 22490000, NULL, NULL, NULL, NULL, NULL, '\r\n\r\n'),
(17, 'Laptop HP Gaming Victus 15-FA1139TX 8Y6W3PA', 2, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/t/e/text_d_i_6_35.png', 24590000, 16690000, NULL, NULL, NULL, NULL, NULL, NULL),
(18, 'Laptop HP 14-EP0112TU 8C5L1PA', 2, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/t/e/text_ng_n_31__1_2.png', 19590000, 15290000, NULL, NULL, NULL, NULL, NULL, NULL),
(19, 'Laptop Lenovo LOQ 15IAX9E 83LK0079VN', 2, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/t/e/text_d_i_7_10.png', 22090000, 18790000, NULL, NULL, NULL, NULL, NULL, NULL),
(20, 'Laptop MSI Modern 14 C12MO-660VN', 2, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/t/e/text_ng_n_1__2_26.png', 15990000, 11790000, NULL, NULL, NULL, NULL, NULL, NULL),
(21, 'Laptop Gaming Acer Nitro V ANV15-51-57B2', 2, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/t/e/text_d_i_15__1_2.png', 26990000, 21990000, NULL, NULL, NULL, NULL, NULL, NULL),
(23, 'Laptop HP 245 G10 BG5U8PT', 2, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/g/r/group_744_1_2.png', 19990000, 14490000, NULL, NULL, NULL, NULL, NULL, NULL),
(24, 'PC CPS X ASUS Gaming Intel i3 Gen 12 Kèm màn hình', 3, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/g/r/group_854.png', 17990000, 11990000, NULL, NULL, 1, NULL, NULL, NULL),
(25, 'PC CPS X MSI Gaming Intel i5 Gen 12 Kèm màn hình', 3, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/g/r/group_784.png', 25090000, 20490000, NULL, NULL, NULL, NULL, NULL, NULL),
(26, 'PC CPS Gaming G01 i3 12100F / 16GB - 256GB / RX 6500', 3, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/g/r/group_853_4_.png', 15290000, 9790000, NULL, NULL, NULL, NULL, NULL, NULL),
(27, 'PC CPS Văn Phòng AMD R3 3200G Kèm Màn Hình', 3, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/p/c/pc-cps-van-phong-s4-spa_4_.png', 9390000, 6290000, NULL, NULL, NULL, NULL, NULL, NULL),
(28, 'PC CPS văn phòng Intel i5 Gen 12 - Kèm màn hình', 3, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/p/c/pc-cps-van-phong-s4-spa_1_11.png', 14090000, 8890000, NULL, NULL, NULL, NULL, NULL, NULL),
(29, 'PC CPS Gaming G04 i5 12400F / 16GB - 256GB / RX 6500', 3, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/g/r/group_853_7_.png', 16090000, 11490000, NULL, NULL, NULL, NULL, NULL, NULL),
(30, 'iPad A16 Wifi 128GB 2025 | Chính hãng Apple Việt Nam', 4, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/i/p/ipad-a16-11-inch_10_.jpg', 9990000, 9500000, NULL, NULL, NULL, NULL, NULL, NULL),
(31, 'iPad Air 11 inch M3 Wifi 128GB 2025 | Chính hãng Apple VN', 4, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/i/p/ipad-air-11-wifi-1.jpg', 16990000, 16290000, NULL, NULL, 1, NULL, NULL, NULL),
(32, 'Máy Tính Bảng Huawei Matepad 11.5\'\'S 8GB 256GB', 4, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/m/a/may-tinh-bang-huawei-matepad-11-5-s_39_.png', 14490000, 11750000, NULL, NULL, NULL, NULL, NULL, NULL),
(33, 'Máy tính bảng Teclast P30 4GB 64GB', 4, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/m/a/may-tinh-bang-teclast-p30.png', 2490000, 1990000, NULL, NULL, NULL, NULL, NULL, NULL),
(34, 'iPad mini 7 2024 Wifi 128GB | Chính hãng Apple Việt Nam', 4, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/t/e/text_ng_n_13_7.png', 13990000, 13590000, NULL, NULL, NULL, NULL, NULL, NULL),
(35, 'Máy tính bảng Teclast T50 Plus 6GB 256GB', 4, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/m/a/may-tinh-bang-teclast-t50-plus_1_.png', 4990000, 3990000, NULL, NULL, NULL, NULL, NULL, NULL),
(36, 'iPad A16 Wifi 256GB 2025 | Chính hãng Apple Việt Nam', 4, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/i/p/ipad-a16-11-inch_10__1.jpg', 12490000, 11990000, NULL, NULL, NULL, NULL, NULL, NULL),
(37, 'Máy tính bảng Huawei MatePad 11.5 inch 2025 6GB', 4, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/m/a/may-tinh-bang-huawei-matepad-11-5-inch_6__2.png', 6560000, 6360000, NULL, NULL, NULL, NULL, NULL, NULL),
(38, 'iPad Pro M4 11 inch Wifi 256GB | Chính hãng Apple', 4, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/f/r/frame_100_1_2__2_2.png', 28990000, 27290000, NULL, NULL, NULL, NULL, NULL, NULL),
(39, 'Máy tính bảng Lenovo Idea Tab Pro Wifi 8GB 256GB', 4, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/m/a/may-tinh-bang-lenovo-idea-tab-pro-kem-but-ban-phim_1_.png', 11990000, 11490000, NULL, NULL, NULL, NULL, NULL, NULL),
(40, 'Sạc nhanh Apple 20w USB-C chính hãng Apple Việt Nam', 5, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/g/r/group_117_1.png', 890000, 490000, NULL, NULL, 1, NULL, NULL, NULL),
(41, 'Tay cầm chống rung DJI OM 7 (DJI Osmo Mobile 7)', 5, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/t/a/tay-cam-chong-rung-dji-om-7_1__1.png', 1900000, 1800000, NULL, NULL, NULL, NULL, NULL, NULL),
(42, 'Chuột không dây Logitech MX Master 2S', 5, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/c/h/chuot-khong-day-logitech-mx-master-2s_3_.png', 1690000, 1390000, NULL, NULL, NULL, NULL, NULL, NULL),
(43, 'DJI Action 4 Combo', 5, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/c/o/combo-camera-hanh-dong-dji-action-4_7_.png', 11690000, 8280000, NULL, NULL, NULL, NULL, NULL, NULL),
(44, 'Loa Bluetooth Marshall Kilburn III', 6, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/l/o/loa-bluetooth-marshall-kilburn-iii_3_.png', 10490000, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(45, 'Loa Bluetooth Harman Kardon Onyx Studio 8', 6, 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/l/o/loa-bluetooth-harman-kardon-onyx-studio-8.png', 6990000, 4360000, NULL, NULL, NULL, NULL, NULL, NULL);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `danhgia`
--
ALTER TABLE `danhgia`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `MaKhachHang` (`MaKhachHang`),
  ADD KEY `MaSanPham` (`MaSanPham`);

--
-- Chỉ mục cho bảng `danhmuc`
--
ALTER TABLE `danhmuc`
  ADD PRIMARY KEY (`ID`);

--
-- Chỉ mục cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `MaKhachHang` (`MaKhachHang`),
  ADD KEY `MaPTTT` (`MaPTTT`),
  ADD KEY `MaPTVC` (`MaPTVC`);

--
-- Chỉ mục cho bảng `donhangchitiet`
--
ALTER TABLE `donhangchitiet`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `MaDonHang` (`MaDonHang`),
  ADD KEY `MaSanPham` (`MaSanPham`);

--
-- Chỉ mục cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`ID`);

--
-- Chỉ mục cho bảng `pttt`
--
ALTER TABLE `pttt`
  ADD PRIMARY KEY (`ID`);

--
-- Chỉ mục cho bảng `ptvc`
--
ALTER TABLE `ptvc`
  ADD PRIMARY KEY (`ID`);

--
-- Chỉ mục cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `MaDanhMuc` (`MaDanhMuc`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `danhgia`
--
ALTER TABLE `danhgia`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `danhmuc`
--
ALTER TABLE `danhmuc`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `donhang`
--
ALTER TABLE `donhang`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `donhangchitiet`
--
ALTER TABLE `donhangchitiet`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `pttt`
--
ALTER TABLE `pttt`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `ptvc`
--
ALTER TABLE `ptvc`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `danhgia`
--
ALTER TABLE `danhgia`
  ADD CONSTRAINT `danhgia_ibfk_1` FOREIGN KEY (`MaKhachHang`) REFERENCES `khachhang` (`ID`),
  ADD CONSTRAINT `danhgia_ibfk_2` FOREIGN KEY (`MaSanPham`) REFERENCES `sanpham` (`ID`);

--
-- Các ràng buộc cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD CONSTRAINT `donhang_ibfk_1` FOREIGN KEY (`MaKhachHang`) REFERENCES `khachhang` (`ID`),
  ADD CONSTRAINT `donhang_ibfk_2` FOREIGN KEY (`MaPTTT`) REFERENCES `pttt` (`ID`),
  ADD CONSTRAINT `donhang_ibfk_3` FOREIGN KEY (`MaPTVC`) REFERENCES `ptvc` (`ID`);

--
-- Các ràng buộc cho bảng `donhangchitiet`
--
ALTER TABLE `donhangchitiet`
  ADD CONSTRAINT `donhangchitiet_ibfk_1` FOREIGN KEY (`MaDonHang`) REFERENCES `donhang` (`ID`),
  ADD CONSTRAINT `donhangchitiet_ibfk_2` FOREIGN KEY (`MaSanPham`) REFERENCES `sanpham` (`ID`);

--
-- Các ràng buộc cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD CONSTRAINT `sanpham_ibfk_1` FOREIGN KEY (`MaDanhMuc`) REFERENCES `danhmuc` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
