-- ===============================
-- QL MUABANVP - Migration: Add product image
-- ===============================
USE ql_muabanvp;

-- Thêm cột hình ảnh vào bảng sản phẩm
ALTER TABLE san_pham ADD COLUMN hinh_anh VARCHAR(255) NULL AFTER ten_san_pham;

-- Tạo index cho tìm kiếm nhanh hơn
-- ALTER TABLE san_pham ADD INDEX idx_san_pham_hinh (hinh_anh);
