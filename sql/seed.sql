-- ===============================
-- QL MUABANVP - Seed data
-- ===============================
USE ql_muabanvp;

-- Users (mat khau: admin123 / 123456)
INSERT INTO nguoi_dung(ten_dang_nhap, mat_khau_hash, ho_ten, vai_tro, trang_thai) VALUES
('admin',  '$2y$10$hW68KwDw3IaA7I3zUCSmaO3M13i0lWMbB2KslIQ4sDNaPitb4bKoi', 'Chu doanh nghiep', 'chu', 1),
('quanly', '$2y$10$MX8kRI5AmVOubLVCT931m.NrDb1Jmsd8wwComsXRGw4Nr5zFWTF9S', 'Quan ly', 'quan_ly', 1),
('nv1',    '$2y$10$MX8kRI5AmVOubLVCT931m.NrDb1Jmsd8wwComsXRGw4Nr5zFWTF9S', 'Nhan vien 1', 'nhan_vien', 1);

-- Categories
INSERT INTO loai_san_pham(ten_loai, ghi_chu) VALUES
('May in', 'Thiet bi may in'),
('May scan', 'Thiet bi scan'),
('Do dung van phong', 'Van phong pham'),
('Khac', 'Thiet bi ho tro khac');

-- Products
INSERT INTO san_pham(ma_san_pham, ten_san_pham, don_vi_tinh, loai_id, gia_nhap_mac_dinh, gia_ban_mac_dinh, trang_thai) VALUES
('SP001', 'May in HP 1020', 'cai', 1, 2800000, 3200000, 1),
('SP002', 'May scan Canon Lide 300', 'cai', 2, 1500000, 1800000, 1),
('SP003', 'Giay A4', 'ram', 3, 45000, 65000, 1),
('SP004', 'But bi', 'cay', 3, 3000, 5000, 1),
('SP005', 'USB 32GB', 'cai', 4, 80000, 120000, 1);

-- Suppliers
INSERT INTO nha_cung_cap(ma_nha_cung_cap, ten_nha_cung_cap, dia_chi, dien_thoai, email) VALUES
('NCC001', 'NCC Van phong pham A', 'Q1, TP.HCM', '0900000001', 'ncc_a@example.com'),
('NCC002', 'NCC Thiet bi B', 'Q3, TP.HCM', '0900000002', 'ncc_b@example.com');

-- Customers
INSERT INTO khach_hang(ma_khach_hang, ho_ten, dia_chi, dien_thoai, ma_so_thue) VALUES
('KH001', 'Nguyen Van A', 'Thu Duc, TP.HCM', '0911111111', '0312345678'),
('KH002', 'Tran Thi B', 'Tan Binh, TP.HCM', '0922222222', '0399999999');

-- Import receipts (phieu nhap)
-- Phieu #1
INSERT INTO phieu_nhap(ngay_nhap, nha_cung_cap_id, nguoi_tao_id, ghi_chu, trang_thai, tong_tien)
VALUES (DATE_SUB(NOW(), INTERVAL 10 DAY), 1, 2, 'Nhap hang lan 1', 'da_nhap', 5250000);

INSERT INTO phieu_nhap_ct(phieu_nhap_id, san_pham_id, so_luong, don_gia, thanh_tien) VALUES
(1, 3, 50, 45000, 2250000),
(1, 4, 200, 3000, 600000),
(1, 5, 30, 80000, 2400000);

-- Phieu #2
INSERT INTO phieu_nhap(ngay_nhap, nha_cung_cap_id, nguoi_tao_id, ghi_chu, trang_thai, tong_tien)
VALUES (DATE_SUB(NOW(), INTERVAL 7 DAY), 2, 2, 'Nhap thiet bi', 'da_nhap', 18500000);

INSERT INTO phieu_nhap_ct(phieu_nhap_id, san_pham_id, so_luong, don_gia, thanh_tien) VALUES
(2, 1, 5, 2800000, 14000000),
(2, 2, 3, 1500000, 4500000);

-- Sales invoices (hoa don)
-- Hoa don #1
INSERT INTO hoa_don(ngay_lap, khach_hang_id, nguoi_lap_id, hinh_thuc_thanh_toan, thue_vat,
                    tong_truoc_thue, tien_thue, tong_sau_thue, trang_thai, ghi_chu)
VALUES (DATE_SUB(NOW(), INTERVAL 3 DAY), 1, 3, 'tien_mat', 10, 900000, 90000, 990000, 'hoan_tat', 'Ban le');

INSERT INTO hoa_don_ct(hoa_don_id, san_pham_id, so_luong, don_gia_ban, thanh_tien) VALUES
(1, 3, 10, 65000, 650000),
(1, 4, 50, 5000, 250000);

-- Hoa don #2
INSERT INTO hoa_don(ngay_lap, khach_hang_id, nguoi_lap_id, hinh_thuc_thanh_toan, thue_vat,
                    tong_truoc_thue, tien_thue, tong_sau_thue, trang_thai, ghi_chu)
VALUES (DATE_SUB(NOW(), INTERVAL 1 DAY), 2, 3, 'chuyen_khoan', 10, 600000, 60000, 660000, 'da_giao', 'Giao hang');

INSERT INTO hoa_don_ct(hoa_don_id, san_pham_id, so_luong, don_gia_ban, thanh_tien) VALUES
(2, 5, 5, 120000, 600000);
