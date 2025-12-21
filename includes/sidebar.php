<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';

$u = current_user();
$role = $u['vai_tro'] ?? '';

// Helper to check if a path is active
$current_path = $_SERVER['PHP_SELF'];
function is_active($path)
{
  global $current_path;
  // Handle relative paths and base URL
  $target = '/ql_muabanvp/' . ltrim($path, '/');
  return str_contains($current_path, $path) ? 'active' : '';
}
?>
<div class="sidebar">
  <div class="sidebar-section">
    <div class="sidebar-title">Tổng quan</div>
    <a class="nav-item <?php echo is_active('index.php'); ?>" href="<?php echo e(url('index.php')); ?>">
      <i class="fas fa-tachometer-alt"></i> Trang chủ
    </a>
    <a class="nav-item <?php echo is_active('ton_kho/tong_quan.php'); ?>"
      href="<?php echo e(url('ton_kho/tong_quan.php')); ?>">
      <i class="fas fa-warehouse"></i> Kho
    </a>
  </div>

  <div class="sidebar-section">
    <div class="sidebar-title">Bán hàng</div>
    <a class="nav-item <?php echo is_active('ban_hang/tao_hoa_don.php'); ?>"
      href="<?php echo e(url('ban_hang/tao_hoa_don.php')); ?>">
      <i class="fas fa-cart-plus"></i> Tạo hóa đơn
    </a>
    <a class="nav-item <?php echo is_active('ban_hang/danh_sach.php'); ?>"
      href="<?php echo e(url('ban_hang/danh_sach.php')); ?>">
      <i class="fas fa-file-invoice"></i> Danh sách hóa đơn
    </a>
    <a class="nav-item <?php echo is_active('ban_hang/tim_hoa_don.php'); ?>"
      href="<?php echo e(url('ban_hang/tim_hoa_don.php')); ?>">
      <i class="fas fa-search"></i> Tìm hóa đơn
    </a>
  </div>

  <?php if (in_array($role, ['quan_ly', 'chu'], true)): ?>
    <div class="sidebar-section">
      <div class="sidebar-title">Nhập hàng</div>
      <a class="nav-item <?php echo is_active('nhap_hang/tao_phieu.php'); ?>"
        href="<?php echo e(url('nhap_hang/tao_phieu.php')); ?>">
        <i class="fas fa-truck-loading"></i> Tạo phiếu nhập
      </a>
      <a class="nav-item <?php echo is_active('nhap_hang/danh_sach.php'); ?>"
        href="<?php echo e(url('nhap_hang/danh_sach.php')); ?>">
        <i class="fas fa-clipboard-list"></i> Danh sách phiếu nhập
      </a>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-title">Danh mục</div>
      <a class="nav-item <?php echo is_active('loai_san_pham/danh_sach.php'); ?>"
        href="<?php echo e(url('loai_san_pham/danh_sach.php')); ?>">
        <i class="fas fa-tags"></i> Loại sản phẩm
      </a>
      <a class="nav-item <?php echo is_active('san_pham/danh_sach.php'); ?>"
        href="<?php echo e(url('san_pham/danh_sach.php')); ?>">
        <i class="fas fa-box"></i> Sản phẩm
      </a>
      <a class="nav-item <?php echo is_active('nha_cung_cap/danh_sach.php'); ?>"
        href="<?php echo e(url('nha_cung_cap/danh_sach.php')); ?>">
        <i class="fas fa-building"></i> Nhà cung cấp
      </a>
      <a class="nav-item <?php echo is_active('khach_hang/danh_sach.php'); ?>"
        href="<?php echo e(url('khach_hang/danh_sach.php')); ?>">
        <i class="fas fa-users"></i> Khách hàng
      </a>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-title">Thống kê</div>
      <a class="nav-item <?php echo is_active('thong_ke/doanh_thu.php'); ?>"
        href="<?php echo e(url('thong_ke/doanh_thu.php')); ?>">
        <i class="fas fa-chart-line"></i> Doanh thu
      </a>
      <a class="nav-item <?php echo is_active('thong_ke/mat_hang_ban_chay.php'); ?>"
        href="<?php echo e(url('thong_ke/mat_hang_ban_chay.php')); ?>">
        <i class="fas fa-fire"></i> Mặt hàng bán chạy
      </a>
      <a class="nav-item <?php echo is_active('thong_ke/bao_cao_thang.php'); ?>"
        href="<?php echo e(url('thong_ke/bao_cao_thang.php')); ?>">
        <i class="fas fa-calendar-alt"></i> Báo cáo tháng
      </a>
    </div>
  <?php else: ?>
    <div class="sidebar-section">
      <div class="sidebar-title">Dữ liệu</div>
      <a class="nav-item <?php echo is_active('khach_hang/danh_sach.php'); ?>"
        href="<?php echo e(url('khach_hang/danh_sach.php')); ?>">
        <i class="fas fa-users"></i> Khách hàng
      </a>
      <a class="nav-item <?php echo is_active('san_pham/danh_sach.php'); ?>"
        href="<?php echo e(url('san_pham/danh_sach.php')); ?>">
        <i class="fas fa-box"></i> Sản phẩm
      </a>
    </div>
  <?php endif; ?>

  <?php if ($role === 'chu'): ?>
    <div class="sidebar-section">
      <div class="sidebar-title">Quản trị</div>
      <a class="nav-item <?php echo is_active('quan_tri/nguoi_dung_danh_sach.php'); ?>"
        href="<?php echo e(url('quan_tri/nguoi_dung_danh_sach.php')); ?>">
        <i class="fas fa-user-cog"></i> Người dùng
      </a>
      <a class="nav-item <?php echo is_active('he_thong/lich_su.php'); ?>"
        href="<?php echo e(url('he_thong/lich_su.php')); ?>">
        <i class="fas fa-history"></i> Lịch sử thao tác
      </a>
    </div>
  <?php endif; ?>
</div>