-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 18, 2025 lúc 03:41 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `ql_muabanvp`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hoa_don`
--

CREATE TABLE `hoa_don` (
  `id` int(11) NOT NULL,
  `ngay_lap` datetime NOT NULL DEFAULT current_timestamp(),
  `khach_hang_id` int(11) DEFAULT NULL,
  `ten_khach_le` varchar(150) DEFAULT NULL,
  `sdt_khach_le` varchar(20) DEFAULT NULL,
  `nguoi_lap_id` int(11) NOT NULL,
  `hinh_thuc_thanh_toan` enum('tien_mat','chuyen_khoan','buu_dien') NOT NULL DEFAULT 'tien_mat',
  `thue_vat` tinyint(4) NOT NULL DEFAULT 10,
  `tong_truoc_thue` decimal(18,2) NOT NULL DEFAULT 0.00,
  `tien_thue` decimal(18,2) NOT NULL DEFAULT 0.00,
  `tong_sau_thue` decimal(18,2) NOT NULL DEFAULT 0.00,
  `trang_thai` enum('moi_tao','dang_xu_ly','da_giao','hoan_tat','da_huy') NOT NULL DEFAULT 'moi_tao',
  `ghi_chu` varchar(255) DEFAULT NULL
) ;

--
-- Đang đổ dữ liệu cho bảng `hoa_don`
--

INSERT INTO `hoa_don` (`id`, `ngay_lap`, `khach_hang_id`, `ten_khach_le`, `sdt_khach_le`, `nguoi_lap_id`, `hinh_thuc_thanh_toan`, `thue_vat`, `tong_truoc_thue`, `tien_thue`, `tong_sau_thue`, `trang_thai`, `ghi_chu`) VALUES
(1, '2025-12-15 00:12:58', 1, NULL, NULL, 3, 'tien_mat', 10, 900000.00, 90000.00, 990000.00, 'hoan_tat', 'Ban le'),
(2, '2025-12-17 00:12:58', 2, NULL, NULL, 3, 'chuyen_khoan', 10, 600000.00, 60000.00, 660000.00, 'da_giao', 'Giao hang'),
(3, '2025-12-18 20:12:39', NULL, NULL, NULL, 3, 'tien_mat', 10, 5000.00, 500.00, 5500.00, 'da_huy', '0869729181'),
(4, '2025-12-18 20:17:48', 1, NULL, NULL, 1, 'tien_mat', 10, 3200000.00, 320000.00, 3520000.00, 'moi_tao', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hoa_don_ct`
--

CREATE TABLE `hoa_don_ct` (
  `id` int(11) NOT NULL,
  `hoa_don_id` int(11) NOT NULL,
  `san_pham_id` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL,
  `don_gia_ban` decimal(18,2) NOT NULL,
  `thanh_tien` decimal(18,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `hoa_don_ct`
--

INSERT INTO `hoa_don_ct` (`id`, `hoa_don_id`, `san_pham_id`, `so_luong`, `don_gia_ban`, `thanh_tien`) VALUES
(1, 1, 3, 10, 65000.00, 650000.00),
(2, 1, 4, 50, 5000.00, 250000.00),
(3, 2, 5, 5, 120000.00, 600000.00),
(4, 3, 4, 1, 5000.00, 5000.00),
(5, 4, 1, 1, 3200000.00, 3200000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khach_hang`
--

CREATE TABLE `khach_hang` (
  `id` int(11) NOT NULL,
  `ma_khach_hang` varchar(30) DEFAULT NULL,
  `ho_ten` varchar(150) NOT NULL,
  `dia_chi` varchar(255) DEFAULT NULL,
  `dien_thoai` varchar(20) DEFAULT NULL,
  `cmnd` varchar(20) DEFAULT NULL,
  `ma_so_thue` varchar(30) DEFAULT NULL,
  `so_tai_khoan` varchar(30) DEFAULT NULL,
  `tao_luc` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `khach_hang`
--

INSERT INTO `khach_hang` (`id`, `ma_khach_hang`, `ho_ten`, `dia_chi`, `dien_thoai`, `cmnd`, `ma_so_thue`, `so_tai_khoan`, `tao_luc`) VALUES
(1, 'KH001', 'Nguyen Van A', 'Thu Duc, TP.HCM', '0911111111', NULL, '0312345678', NULL, '2025-12-18 00:12:58'),
(2, 'KH002', 'Tran Thi B', 'Tan Binh, TP.HCM', '0922222222', NULL, '0399999999', NULL, '2025-12-18 00:12:58');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_su_thao_tac`
--

CREATE TABLE `lich_su_thao_tac` (
  `id` int(11) NOT NULL,
  `nguoi_dung_id` int(11) NOT NULL,
  `thao_tac` varchar(100) NOT NULL,
  `doi_tuong_id` int(11) DEFAULT NULL,
  `chi_tiet` text DEFAULT NULL,
  `ngay_thao_tac` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lich_su_thao_tac`
--

INSERT INTO `lich_su_thao_tac` (`id`, `nguoi_dung_id`, `thao_tac`, `doi_tuong_id`, `chi_tiet`, `ngay_thao_tac`) VALUES
(1, 3, 'Tạo hóa đơn', 3, 'Tổng hóa đơn: 5.500', '2025-12-18 20:12:39'),
(2, 1, 'Tạo hóa đơn', 4, 'Tổng hóa đơn: 3.520.000', '2025-12-18 20:17:48'),
(3, 1, 'Hủy hóa đơn', 3, NULL, '2025-12-18 20:18:11'),
(4, 2, 'Cập nhật sản phẩm', 27, 'Mã: AT002 - Tên: Bình chữa cháy MFZ4', '2025-12-18 20:47:53'),
(5, 2, 'Cập nhật sản phẩm', 26, 'Mã: AT001 - Tên: Máy hủy giấy Deli 9901', '2025-12-18 20:49:37'),
(6, 2, 'Cập nhật sản phẩm', 25, 'Mã: VS002 - Tên: Café Trung Nguyên S', '2025-12-18 20:50:07'),
(7, 2, 'Cập nhật sản phẩm', 24, 'Mã: VS001 - Tên: Nước lau sàn Sunlight 1L', '2025-12-18 20:50:55'),
(8, 2, 'Cập nhật sản phẩm', 23, 'Mã: GH002 - Tên: Băng keo trong 5cm x 100y', '2025-12-18 20:51:39'),
(9, 2, 'Cập nhật sản phẩm', 22, 'Mã: GH001 - Tên: Thùng carton 40x30x20', '2025-12-18 20:53:14'),
(10, 2, 'Cập nhật sản phẩm', 21, 'Mã: NT002 - Tên: Ghế công thái học Ergonomic', '2025-12-18 20:53:52'),
(11, 2, 'Cập nhật sản phẩm', 20, 'Mã: NT001 - Tên: Bàn làm việc chữ L 1.2m', '2025-12-18 20:54:45'),
(12, 2, 'Cập nhật sản phẩm', 19, 'Mã: LH002 - Tên: Máy chiếu Epson X06', '2025-12-18 20:55:12'),
(13, 2, 'Cập nhật sản phẩm', 18, 'Mã: LH001 - Tên: Webcam hội nghị Logitech C922', '2025-12-18 20:55:42'),
(14, 2, 'Cập nhật sản phẩm', 17, 'Mã: IT002 - Tên: Bàn phím cơ DareU EK87', '2025-12-18 20:56:09'),
(15, 2, 'Cập nhật sản phẩm', 16, 'Mã: IT001 - Tên: Chuột Logitech G102', '2025-12-18 20:56:41'),
(16, 2, 'Cập nhật sản phẩm', 15, 'Mã: IN002 - Tên: Máy photocopy Ricoh (Used)', '2025-12-18 20:57:20'),
(17, 2, 'Cập nhật sản phẩm', 14, 'Mã: IN001 - Tên: Mực in Canon 2900 (12A)', '2025-12-18 20:57:56'),
(18, 2, 'Cập nhật sản phẩm', 13, 'Mã: LT002 - Tên: File lá A4 (40 lá)', '2025-12-18 20:58:23'),
(19, 2, 'Cập nhật sản phẩm', 12, 'Mã: LT001 - Tên: Bìa còng 7cm Kingjim', '2025-12-18 20:59:02'),
(20, 2, 'Cập nhật sản phẩm', 11, 'Mã: GT002 - Tên: Phiếu thu/chi 2 liên', '2025-12-18 20:59:41'),
(21, 2, 'Cập nhật sản phẩm', 10, 'Mã: GT001 - Tên: Phong bì trắng A12', '2025-12-18 21:00:18'),
(22, 2, 'Cập nhật sản phẩm', 9, 'Mã: VPP003 - Tên: Kẹp bướm 25mm', '2025-12-18 21:00:45'),
(23, 2, 'Cập nhật sản phẩm', 8, 'Mã: VPP002 - Tên: Sổ tay lò xo A5', '2025-12-18 21:01:09'),
(24, 2, 'Cập nhật sản phẩm', 7, 'Mã: VPP001 - Tên: Bút bi Thiên Long 0.5mm', '2025-12-18 21:01:34'),
(25, 2, 'Cập nhật sản phẩm', 5, 'Mã: SP005 - Tên: USB 32GB', '2025-12-18 21:01:57'),
(26, 2, 'Ngừng sản phẩm', 4, 'Tên: But bi', '2025-12-18 21:02:14'),
(27, 2, 'Cập nhật sản phẩm', 3, 'Mã: SP003 - Tên: Giấy A4', '2025-12-18 21:03:22'),
(28, 2, 'Cập nhật sản phẩm', 2, 'Mã: SP002 - Tên: May scan Canon Lide 300', '2025-12-18 21:03:54'),
(29, 2, 'Cập nhật sản phẩm', 1, 'Mã: SP001 - Tên: May in HP 1020', '2025-12-18 21:04:26');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loai_san_pham`
--

CREATE TABLE `loai_san_pham` (
  `id` int(11) NOT NULL,
  `ten_loai` varchar(100) NOT NULL,
  `ghi_chu` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `loai_san_pham`
--

INSERT INTO `loai_san_pham` (`id`, `ten_loai`, `ghi_chu`) VALUES
(1, 'May in', 'Thiet bi may in'),
(2, 'May scan', 'Thiet bi scan'),
(3, 'Do dung van phong', 'Van phong pham'),
(4, 'Khac', 'Thiet bi ho tro khac'),
(5, 'Văn phòng phẩm tiêu hao', 'Bút, giấy, sổ, kẹp, keo...'),
(6, 'Giấy tờ – phong bì – biểu mẫu', 'Phong bì, hóa đơn, nhãn dán...'),
(7, 'Lưu trữ – hồ sơ – tổ chức', 'Bìa còng, file lá, thùng lưu trữ...'),
(8, 'Thiết bị in ấn & vật tư in', 'Máy in, mực in, linh kiện máy in...'),
(9, 'Thiết bị công nghệ & phụ kiện', 'Máy tính, thiết bị mạng, linh kiện IT...'),
(10, 'Thiết bị liên lạc & phòng họp', 'Điện thoại, thiết bị họp, máy chiếu...'),
(11, 'Nội thất văn phòng', 'Bàn, ghế, tủ, kệ văn phòng...'),
(12, 'Gửi hàng – đóng gói – vận hành kho', 'Thùng carton, băng keo, màng PE...'),
(13, 'Vệ sinh – pantry – vận hành văn phòng', 'Dụng cụ vệ sinh, trà, cà phê, thiết bị pantry...'),
(14, 'An toàn – bảo mật tài liệu', 'Máy hủy giấy, két sắt, PCCC...');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguoi_dung`
--

CREATE TABLE `nguoi_dung` (
  `id` int(11) NOT NULL,
  `ten_dang_nhap` varchar(50) NOT NULL,
  `mat_khau_hash` varchar(255) NOT NULL,
  `ho_ten` varchar(150) NOT NULL,
  `vai_tro` enum('nhan_vien','quan_ly','chu') NOT NULL DEFAULT 'nhan_vien',
  `trang_thai` tinyint(4) NOT NULL DEFAULT 1,
  `tao_luc` datetime NOT NULL DEFAULT current_timestamp(),
  `cap_nhat_luc` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nguoi_dung`
--

INSERT INTO `nguoi_dung` (`id`, `ten_dang_nhap`, `mat_khau_hash`, `ho_ten`, `vai_tro`, `trang_thai`, `tao_luc`, `cap_nhat_luc`) VALUES
(1, 'admin', '$2y$10$hW68KwDw3IaA7I3zUCSmaO3M13i0lWMbB2KslIQ4sDNaPitb4bKoi', 'Chu doanh nghiep', 'chu', 1, '2025-12-18 00:12:58', '2025-12-18 00:12:58'),
(2, 'quanly', '$2y$10$MX8kRI5AmVOubLVCT931m.NrDb1Jmsd8wwComsXRGw4Nr5zFWTF9S', 'Quan ly', 'quan_ly', 1, '2025-12-18 00:12:58', '2025-12-18 00:12:58'),
(3, 'nv1', '$2y$10$MX8kRI5AmVOubLVCT931m.NrDb1Jmsd8wwComsXRGw4Nr5zFWTF9S', 'Nhan vien 1', 'nhan_vien', 1, '2025-12-18 00:12:58', '2025-12-18 00:12:58');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nha_cung_cap`
--

CREATE TABLE `nha_cung_cap` (
  `id` int(11) NOT NULL,
  `ma_nha_cung_cap` varchar(30) DEFAULT NULL,
  `ten_nha_cung_cap` varchar(150) NOT NULL,
  `dia_chi` varchar(255) DEFAULT NULL,
  `dien_thoai` varchar(20) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `ma_so_thue` varchar(30) DEFAULT NULL,
  `so_tai_khoan` varchar(30) DEFAULT NULL,
  `tao_luc` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nha_cung_cap`
--

INSERT INTO `nha_cung_cap` (`id`, `ma_nha_cung_cap`, `ten_nha_cung_cap`, `dia_chi`, `dien_thoai`, `email`, `ma_so_thue`, `so_tai_khoan`, `tao_luc`) VALUES
(1, 'NCC001', 'NCC Van phong pham A', 'Q1, TP.HCM', '0900000001', 'ncc_a@example.com', NULL, NULL, '2025-12-18 00:12:58'),
(2, 'NCC002', 'NCC Thiet bi B', 'Q3, TP.HCM', '0900000002', 'ncc_b@example.com', NULL, NULL, '2025-12-18 00:12:58');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieu_nhap`
--

CREATE TABLE `phieu_nhap` (
  `id` int(11) NOT NULL,
  `ngay_nhap` datetime NOT NULL DEFAULT current_timestamp(),
  `nha_cung_cap_id` int(11) DEFAULT NULL,
  `nguoi_tao_id` int(11) NOT NULL,
  `ghi_chu` varchar(255) DEFAULT NULL,
  `trang_thai` enum('da_nhap','da_huy') NOT NULL DEFAULT 'da_nhap',
  `tong_tien` decimal(18,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `phieu_nhap`
--

INSERT INTO `phieu_nhap` (`id`, `ngay_nhap`, `nha_cung_cap_id`, `nguoi_tao_id`, `ghi_chu`, `trang_thai`, `tong_tien`) VALUES
(1, '2025-12-08 00:12:58', 1, 2, 'Nhap hang lan 1', 'da_nhap', 5250000.00),
(2, '2025-12-11 00:12:58', 2, 2, 'Nhap thiet bi', 'da_nhap', 18500000.00),
(3, '2025-12-18 20:33:59', 1, 1, 'Nhập kho tự động ngẫu nhiên', 'da_nhap', 1359133000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieu_nhap_ct`
--

CREATE TABLE `phieu_nhap_ct` (
  `id` int(11) NOT NULL,
  `phieu_nhap_id` int(11) NOT NULL,
  `san_pham_id` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL,
  `don_gia` decimal(18,2) NOT NULL,
  `thanh_tien` decimal(18,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `phieu_nhap_ct`
--

INSERT INTO `phieu_nhap_ct` (`id`, `phieu_nhap_id`, `san_pham_id`, `so_luong`, `don_gia`, `thanh_tien`) VALUES
(1, 1, 3, 50, 45000.00, 2250000.00),
(2, 1, 4, 200, 3000.00, 600000.00),
(3, 1, 5, 30, 80000.00, 2400000.00),
(4, 2, 1, 5, 2800000.00, 14000000.00),
(5, 2, 2, 3, 1500000.00, 4500000.00),
(6, 3, 1, 19, 2800000.00, 53200000.00),
(7, 3, 2, 46, 1500000.00, 69000000.00),
(8, 3, 3, 27, 45000.00, 1215000.00),
(9, 3, 4, 31, 3000.00, 93000.00),
(10, 3, 5, 22, 80000.00, 1760000.00),
(11, 3, 6, 22, 500000.00, 11000000.00),
(12, 3, 7, 47, 80000.00, 3760000.00),
(13, 3, 8, 8, 15000.00, 120000.00),
(14, 3, 9, 38, 12000.00, 456000.00),
(15, 3, 10, 15, 35000.00, 525000.00),
(16, 3, 11, 17, 10000.00, 170000.00),
(17, 3, 12, 22, 45000.00, 990000.00),
(18, 3, 13, 8, 22000.00, 176000.00),
(19, 3, 14, 47, 250000.00, 11750000.00),
(20, 3, 15, 45, 15000000.00, 675000000.00),
(21, 3, 16, 19, 350000.00, 6650000.00),
(22, 3, 17, 19, 500000.00, 9500000.00),
(23, 3, 18, 27, 1800000.00, 48600000.00),
(24, 3, 19, 25, 12000000.00, 300000000.00),
(25, 3, 20, 23, 1200000.00, 27600000.00),
(26, 3, 21, 24, 2500000.00, 60000000.00),
(27, 3, 22, 36, 8000.00, 288000.00),
(28, 3, 23, 30, 12000.00, 360000.00),
(29, 3, 24, 47, 25000.00, 1175000.00),
(30, 3, 25, 41, 65000.00, 2665000.00),
(31, 3, 26, 39, 1800000.00, 70200000.00),
(32, 3, 27, 16, 180000.00, 2880000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `san_pham`
--

CREATE TABLE `san_pham` (
  `id` int(11) NOT NULL,
  `ma_san_pham` varchar(30) NOT NULL,
  `ten_san_pham` varchar(255) NOT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `don_vi_tinh` varchar(30) NOT NULL,
  `loai_id` int(11) NOT NULL,
  `gia_nhap_mac_dinh` decimal(18,2) NOT NULL DEFAULT 0.00,
  `gia_ban_mac_dinh` decimal(18,2) NOT NULL DEFAULT 0.00,
  `trang_thai` tinyint(4) NOT NULL DEFAULT 1,
  `tao_luc` datetime NOT NULL DEFAULT current_timestamp(),
  `cap_nhat_luc` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `san_pham`
--

INSERT INTO `san_pham` (`id`, `ma_san_pham`, `ten_san_pham`, `hinh_anh`, `don_vi_tinh`, `loai_id`, `gia_nhap_mac_dinh`, `gia_ban_mac_dinh`, `trang_thai`, `tao_luc`, `cap_nhat_luc`) VALUES
(1, 'SP001', 'May in HP 1020', 'img_694409ea897ee0.70134765.jpg', 'cai', 8, 2800000.00, 3200000.00, 1, '2025-12-18 00:12:58', '2025-12-18 21:04:26'),
(2, 'SP002', 'May scan Canon Lide 300', 'img_694409caab5663.66258964.jpg', 'cai', 8, 1500000.00, 1800000.00, 1, '2025-12-18 00:12:58', '2025-12-18 21:03:54'),
(3, 'SP003', 'Giấy A4', 'img_694409aa722f24.70547830.jpg', 'tập', 5, 45000.00, 65000.00, 1, '2025-12-18 00:12:58', '2025-12-18 21:03:22'),
(4, 'SP004', 'But bi', NULL, 'cay', 5, 3000.00, 5000.00, 0, '2025-12-18 00:12:58', '2025-12-18 21:02:14'),
(5, 'SP005', 'USB 32GB', 'img_69440955264e02.90501197.jpg', 'cai', 9, 80000.00, 120000.00, 1, '2025-12-18 00:12:58', '2025-12-18 21:01:57'),
(6, 'BUT-LUX-550', 'Bút máy cao cấp Gold Edition', 'pen_sample_1766026286.png', 'Cây', 5, 500000.00, 850000.00, 1, '2025-12-18 09:51:26', '2025-12-18 19:52:10'),
(7, 'VPP001', 'Bút bi Thiên Long 0.5mm', 'img_6944093ed01879.54976826.png', 'Hộp', 5, 80000.00, 120000.00, 1, '2025-12-18 19:52:10', '2025-12-18 21:01:34'),
(8, 'VPP002', 'Sổ tay lò xo A5', 'img_694409259fb5c7.88571283.jpg', 'Cuốn', 5, 15000.00, 25000.00, 1, '2025-12-18 19:52:10', '2025-12-18 21:01:09'),
(9, 'VPP003', 'Kẹp bướm 25mm', 'img_6944090d2af802.85917293.jpg', 'Hộp', 5, 12000.00, 18000.00, 1, '2025-12-18 19:52:10', '2025-12-18 21:00:45'),
(10, 'GT001', 'Phong bì trắng A12', 'img_694408f27e7552.12051940.jpg', 'Xấp', 6, 35000.00, 50000.00, 1, '2025-12-18 19:52:10', '2025-12-18 21:00:18'),
(11, 'GT002', 'Phiếu thu/chi 2 liên', 'img_694408cde00678.80781596.jpg', 'Cuốn', 6, 10000.00, 15000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:59:41'),
(12, 'LT001', 'Bìa còng 7cm Kingjim', 'img_694408a6d4be35.74470016.jpg', 'Cái', 7, 45000.00, 65000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:59:02'),
(13, 'LT002', 'File lá A4 (40 lá)', 'img_6944087fc7bd75.65521525.jpg', 'Cái', 7, 22000.00, 35000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:58:23'),
(14, 'IN001', 'Mực in Canon 2900 (12A)', 'img_694408647b6fe1.29795806.jpg', 'Hộp', 8, 250000.00, 450000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:57:56'),
(15, 'IN002', 'Máy photocopy Ricoh (Used)', 'img_6944084043fee3.22554231.jpg', 'Cái', 8, 15000000.00, 18500000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:57:20'),
(16, 'IT001', 'Chuột Logitech G102', 'img_69440819a94904.39664727.jpg', 'Cái', 9, 350000.00, 450000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:56:41'),
(17, 'IT002', 'Bàn phím cơ DareU EK87', 'img_694407f9bfdb04.72121427.jpg', 'Cái', 9, 500000.00, 680000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:56:09'),
(18, 'LH001', 'Webcam hội nghị Logitech C922', 'img_694407de2f3fd3.04233160.png', 'Cái', 10, 1800000.00, 2250000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:55:42'),
(19, 'LH002', 'Máy chiếu Epson X06', 'img_694407c0634833.39774461.jpg', 'Cái', 10, 12000000.00, 14500000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:55:12'),
(20, 'NT001', 'Bàn làm việc chữ L 1.2m', 'img_694407a5bbb210.93363764.png', 'Cái', 11, 1200000.00, 1800000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:54:45'),
(21, 'NT002', 'Ghế công thái học Ergonomic', 'img_69440770bf3395.05598747.jpg', 'Cái', 11, 2500000.00, 3800000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:53:52'),
(22, 'GH001', 'Thùng carton 40x30x20', 'img_6944074ace12a3.20200927.png', 'Cái', 12, 8000.00, 12000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:53:14'),
(23, 'GH002', 'Băng keo trong 5cm x 100y', 'img_694406eba0c149.92534127.jpg', 'Cuộn', 12, 12000.00, 18000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:51:39'),
(24, 'VS001', 'Nước lau sàn Sunlight 1L', 'img_694406bfcec515.68928556.jpg', 'Chai', 13, 25000.00, 35000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:50:55'),
(25, 'VS002', 'Café Trung Nguyên S', 'img_6944068f5731f6.95559880.jpg', 'Gói', 13, 65000.00, 85000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:50:07'),
(26, 'AT001', 'Máy hủy giấy Deli 9901', 'img_69440671a712e5.56864697.jpg', 'Cái', 14, 1800000.00, 2400000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:49:37'),
(27, 'AT002', 'Bình chữa cháy MFZ4', 'img_69440609265c21.09001083.png', 'Bình', 14, 180000.00, 250000.00, 1, '2025-12-18 19:52:10', '2025-12-18 20:47:53');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `hoa_don`
--
ALTER TABLE `hoa_don`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_hd_user` (`nguoi_lap_id`),
  ADD KEY `idx_hd_ngay` (`ngay_lap`),
  ADD KEY `idx_hd_kh` (`khach_hang_id`),
  ADD KEY `idx_hd_tt` (`trang_thai`);

--
-- Chỉ mục cho bảng `hoa_don_ct`
--
ALTER TABLE `hoa_don_ct`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hdct_hd` (`hoa_don_id`),
  ADD KEY `idx_hdct_sp` (`san_pham_id`);

--
-- Chỉ mục cho bảng `khach_hang`
--
ALTER TABLE `khach_hang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_khach_hang` (`ma_khach_hang`),
  ADD KEY `idx_kh_ten` (`ho_ten`),
  ADD KEY `idx_kh_dt` (`dien_thoai`);

--
-- Chỉ mục cho bảng `lich_su_thao_tac`
--
ALTER TABLE `lich_su_thao_tac`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nguoi_dung_id` (`nguoi_dung_id`);

--
-- Chỉ mục cho bảng `loai_san_pham`
--
ALTER TABLE `loai_san_pham`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ten_dang_nhap` (`ten_dang_nhap`);

--
-- Chỉ mục cho bảng `nha_cung_cap`
--
ALTER TABLE `nha_cung_cap`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_nha_cung_cap` (`ma_nha_cung_cap`),
  ADD KEY `idx_ncc_ten` (`ten_nha_cung_cap`),
  ADD KEY `idx_ncc_dt` (`dien_thoai`);

--
-- Chỉ mục cho bảng `phieu_nhap`
--
ALTER TABLE `phieu_nhap`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pn_user` (`nguoi_tao_id`),
  ADD KEY `idx_pn_ngay` (`ngay_nhap`),
  ADD KEY `idx_pn_ncc` (`nha_cung_cap_id`);

--
-- Chỉ mục cho bảng `phieu_nhap_ct`
--
ALTER TABLE `phieu_nhap_ct`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pnct_pn` (`phieu_nhap_id`),
  ADD KEY `idx_pnct_sp` (`san_pham_id`);

--
-- Chỉ mục cho bảng `san_pham`
--
ALTER TABLE `san_pham`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_san_pham` (`ma_san_pham`),
  ADD KEY `idx_san_pham_loai` (`loai_id`),
  ADD KEY `idx_san_pham_ten` (`ten_san_pham`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `hoa_don`
--
ALTER TABLE `hoa_don`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `hoa_don_ct`
--
ALTER TABLE `hoa_don_ct`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `khach_hang`
--
ALTER TABLE `khach_hang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `lich_su_thao_tac`
--
ALTER TABLE `lich_su_thao_tac`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT cho bảng `loai_san_pham`
--
ALTER TABLE `loai_san_pham`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT cho bảng `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `nha_cung_cap`
--
ALTER TABLE `nha_cung_cap`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `phieu_nhap`
--
ALTER TABLE `phieu_nhap`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `phieu_nhap_ct`
--
ALTER TABLE `phieu_nhap_ct`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT cho bảng `san_pham`
--
ALTER TABLE `san_pham`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `hoa_don`
--
ALTER TABLE `hoa_don`
  ADD CONSTRAINT `fk_hd_kh` FOREIGN KEY (`khach_hang_id`) REFERENCES `khach_hang` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_hd_user` FOREIGN KEY (`nguoi_lap_id`) REFERENCES `nguoi_dung` (`id`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `hoa_don_ct`
--
ALTER TABLE `hoa_don_ct`
  ADD CONSTRAINT `fk_hdct_hd` FOREIGN KEY (`hoa_don_id`) REFERENCES `hoa_don` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_hdct_sp` FOREIGN KEY (`san_pham_id`) REFERENCES `san_pham` (`id`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `lich_su_thao_tac`
--
ALTER TABLE `lich_su_thao_tac`
  ADD CONSTRAINT `lich_su_thao_tac_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`id`);

--
-- Các ràng buộc cho bảng `phieu_nhap`
--
ALTER TABLE `phieu_nhap`
  ADD CONSTRAINT `fk_pn_ncc` FOREIGN KEY (`nha_cung_cap_id`) REFERENCES `nha_cung_cap` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pn_user` FOREIGN KEY (`nguoi_tao_id`) REFERENCES `nguoi_dung` (`id`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `phieu_nhap_ct`
--
ALTER TABLE `phieu_nhap_ct`
  ADD CONSTRAINT `fk_pnct_pn` FOREIGN KEY (`phieu_nhap_id`) REFERENCES `phieu_nhap` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pnct_sp` FOREIGN KEY (`san_pham_id`) REFERENCES `san_pham` (`id`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `san_pham`
--
ALTER TABLE `san_pham`
  ADD CONSTRAINT `fk_san_pham_loai` FOREIGN KEY (`loai_id`) REFERENCES `loai_san_pham` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
