-- ===============================
-- QL MUABANVP - MySQL Schema
-- ===============================

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS hoa_don_ct;
DROP TABLE IF EXISTS hoa_don;
DROP TABLE IF EXISTS phieu_nhap_ct;
DROP TABLE IF EXISTS phieu_nhap;
DROP TABLE IF EXISTS san_pham;
DROP TABLE IF EXISTS loai_san_pham;
DROP TABLE IF EXISTS khach_hang;
DROP TABLE IF EXISTS nha_cung_cap;
DROP TABLE IF EXISTS nguoi_dung;

SET FOREIGN_KEY_CHECKS=1;

CREATE DATABASE IF NOT EXISTS ql_muabanvp
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ql_muabanvp;

-- 1) Nguoi dung / phan quyen
CREATE TABLE nguoi_dung (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ten_dang_nhap VARCHAR(50) NOT NULL UNIQUE,
  mat_khau_hash VARCHAR(255) NOT NULL,
  ho_ten VARCHAR(150) NOT NULL,
  vai_tro ENUM('nhan_vien','quan_ly','chu') NOT NULL DEFAULT 'nhan_vien',
  trang_thai TINYINT NOT NULL DEFAULT 1,
  tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  cap_nhat_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2) Danh muc san pham
CREATE TABLE loai_san_pham (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ten_loai VARCHAR(100) NOT NULL,
  ghi_chu VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE san_pham (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ma_san_pham VARCHAR(30) NOT NULL UNIQUE,
  ten_san_pham VARCHAR(255) NOT NULL,
  don_vi_tinh VARCHAR(30) NOT NULL,
  loai_id INT NOT NULL,
  gia_nhap_mac_dinh DECIMAL(18,2) NOT NULL DEFAULT 0,
  gia_ban_mac_dinh DECIMAL(18,2) NOT NULL DEFAULT 0,
  trang_thai TINYINT NOT NULL DEFAULT 1,
  tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  cap_nhat_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_san_pham_loai
    FOREIGN KEY (loai_id) REFERENCES loai_san_pham(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_san_pham_loai (loai_id),
  INDEX idx_san_pham_ten (ten_san_pham)
) ENGINE=InnoDB;

-- 3) Khach hang / Nha cung cap
CREATE TABLE khach_hang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ma_khach_hang VARCHAR(30) UNIQUE,
  ho_ten VARCHAR(150) NOT NULL,
  dia_chi VARCHAR(255) NULL,
  dien_thoai VARCHAR(20) NULL,
  cmnd VARCHAR(20) NULL,
  ma_so_thue VARCHAR(30) NULL,
  so_tai_khoan VARCHAR(30) NULL,
  tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_kh_ten (ho_ten),
  INDEX idx_kh_dt (dien_thoai)
) ENGINE=InnoDB;

CREATE TABLE nha_cung_cap (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ma_nha_cung_cap VARCHAR(30) UNIQUE,
  ten_nha_cung_cap VARCHAR(150) NOT NULL,
  dia_chi VARCHAR(255) NULL,
  dien_thoai VARCHAR(20) NULL,
  email VARCHAR(120) NULL,
  ma_so_thue VARCHAR(30) NULL,
  so_tai_khoan VARCHAR(30) NULL,
  tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ncc_ten (ten_nha_cung_cap),
  INDEX idx_ncc_dt (dien_thoai)
) ENGINE=InnoDB;

-- 4) Phieu nhap (nhap hang)
CREATE TABLE phieu_nhap (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ngay_nhap DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  nha_cung_cap_id INT NULL,
  nguoi_tao_id INT NOT NULL,
  ghi_chu VARCHAR(255) NULL,
  trang_thai ENUM('da_nhap','da_huy') NOT NULL DEFAULT 'da_nhap',
  tong_tien DECIMAL(18,2) NOT NULL DEFAULT 0,

  CONSTRAINT fk_pn_ncc
    FOREIGN KEY (nha_cung_cap_id) REFERENCES nha_cung_cap(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_pn_user
    FOREIGN KEY (nguoi_tao_id) REFERENCES nguoi_dung(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,

  INDEX idx_pn_ngay (ngay_nhap),
  INDEX idx_pn_ncc (nha_cung_cap_id)
) ENGINE=InnoDB;

CREATE TABLE phieu_nhap_ct (
  id INT AUTO_INCREMENT PRIMARY KEY,
  phieu_nhap_id INT NOT NULL,
  san_pham_id INT NOT NULL,
  so_luong INT NOT NULL,
  don_gia DECIMAL(18,2) NOT NULL,
  thanh_tien DECIMAL(18,2) NOT NULL,

  CONSTRAINT fk_pnct_pn
    FOREIGN KEY (phieu_nhap_id) REFERENCES phieu_nhap(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_pnct_sp
    FOREIGN KEY (san_pham_id) REFERENCES san_pham(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,

  INDEX idx_pnct_pn (phieu_nhap_id),
  INDEX idx_pnct_sp (san_pham_id)
) ENGINE=InnoDB;

-- 5) Hoa don (ban hang)
CREATE TABLE hoa_don (
  id INT AUTO_INCREMENT PRIMARY KEY, -- so hoa don tu dong tang
  ngay_lap DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, -- mac dinh ngay lap hien hanh
  khach_hang_id INT NULL,
  nguoi_lap_id INT NOT NULL,

  hinh_thuc_thanh_toan ENUM('tien_mat','chuyen_khoan','buu_dien') NOT NULL DEFAULT 'tien_mat',
  thue_vat TINYINT NOT NULL DEFAULT 10, -- 5..20

  tong_truoc_thue DECIMAL(18,2) NOT NULL DEFAULT 0,
  tien_thue DECIMAL(18,2) NOT NULL DEFAULT 0,
  tong_sau_thue DECIMAL(18,2) NOT NULL DEFAULT 0,

  trang_thai ENUM('moi_tao','dang_xu_ly','da_giao','hoan_tat','da_huy') NOT NULL DEFAULT 'moi_tao',
  ghi_chu VARCHAR(255) NULL,

  CONSTRAINT fk_hd_kh
    FOREIGN KEY (khach_hang_id) REFERENCES khach_hang(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_hd_user
    FOREIGN KEY (nguoi_lap_id) REFERENCES nguoi_dung(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,

  CONSTRAINT chk_vat CHECK (thue_vat BETWEEN 5 AND 20),

  INDEX idx_hd_ngay (ngay_lap),
  INDEX idx_hd_kh (khach_hang_id),
  INDEX idx_hd_tt (trang_thai)
) ENGINE=InnoDB;

CREATE TABLE hoa_don_ct (
  id INT AUTO_INCREMENT PRIMARY KEY,
  hoa_don_id INT NOT NULL,
  san_pham_id INT NOT NULL,
  so_luong INT NOT NULL,
  don_gia_ban DECIMAL(18,2) NOT NULL,
  thanh_tien DECIMAL(18,2) NOT NULL,

  CONSTRAINT fk_hdct_hd
    FOREIGN KEY (hoa_don_id) REFERENCES hoa_don(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_hdct_sp
    FOREIGN KEY (san_pham_id) REFERENCES san_pham(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,

  INDEX idx_hdct_hd (hoa_don_id),
  INDEX idx_hdct_sp (san_pham_id)
) ENGINE=InnoDB;
