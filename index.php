<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

require_login();
$page_title = 'Dashboard';

function scalar(PDO $pdo, string $sql, array $params = [])
{
  $st = $pdo->prepare($sql);
  $st->execute($params);
  return $st->fetchColumn();
}

$sp_count = (int) scalar($pdo, "SELECT COUNT(*) FROM san_pham WHERE trang_thai=1");
$kh_count = (int) scalar($pdo, "SELECT COUNT(*) FROM khach_hang");
$hd_today = (int) scalar($pdo, "SELECT COUNT(*) FROM hoa_don WHERE DATE(ngay_lap)=CURDATE() AND trang_thai<>'da_huy'");
$rev_today = (float) scalar($pdo, "SELECT COALESCE(SUM(tong_sau_thue),0) FROM hoa_don WHERE DATE(ngay_lap)=CURDATE() AND trang_thai<>'da_huy'");
$nhap_today = (float) scalar($pdo, "SELECT COALESCE(SUM(tong_tien),0) FROM phieu_nhap WHERE DATE(ngay_nhap)=CURDATE() AND trang_thai<>'da_huy'");

include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <h2>
    <i class="fas fa-tachometer-alt"></i>
    Dashboard
  </h2>
  <div class="muted">Tổng quan nhanh về hệ thống</div>
</div>

<div class="form-row">
  <div class="card stat-card">
    <div class="stat-icon gradient-1">
      <i class="fas fa-box"></i>
    </div>
    <h3>Sản phẩm</h3>
    <div class="stat-value" data-count="<?php echo e((string) $sp_count); ?>"><?php echo e((string) $sp_count); ?></div>
    <div class="stat-label">Số sản phẩm đang hoạt động</div>
    <div class="hr"></div>
    <a class="btn btn-outline btn-small" href="<?php echo e(url('san_pham/danh_sach.php')); ?>">
      <i class="fas fa-eye"></i> Xem sản phẩm
    </a>
  </div>

  <div class="card stat-card">
    <div class="stat-icon gradient-2">
      <i class="fas fa-users"></i>
    </div>
    <h3>Khách hàng</h3>
    <div class="stat-value" data-count="<?php echo e((string) $kh_count); ?>"><?php echo e((string) $kh_count); ?></div>
    <div class="stat-label">Số khách hàng trong hệ thống</div>
    <div class="hr"></div>
    <a class="btn btn-outline btn-small" href="<?php echo e(url('khach_hang/danh_sach.php')); ?>">
      <i class="fas fa-eye"></i> Xem khách hàng
    </a>
  </div>
</div>

<div class="form-row">
  <div class="card stat-card">
    <div class="stat-icon gradient-3">
      <i class="fas fa-file-invoice-dollar"></i>
    </div>
    <h3>Hóa đơn hôm nay</h3>
    <div class="stat-value" data-count="<?php echo e((string) $hd_today); ?>"><?php echo e((string) $hd_today); ?></div>
    <div class="stat-label">Số hóa đơn (không tính hủy)</div>
    <div class="hr"></div>
    <a class="btn btn-outline btn-small" href="<?php echo e(url('ban_hang/danh_sach.php')); ?>">
      <i class="fas fa-list"></i> Danh sách hóa đơn
    </a>
  </div>

  <div class="card stat-card">
    <div class="stat-icon gradient-4">
      <i class="fas fa-coins"></i>
    </div>
    <h3>Doanh thu hôm nay</h3>
    <div class="stat-value"><?php echo e(money($rev_today)); ?></div>
    <div class="stat-label">Tổng sau thuế VAT</div>
    <div class="hr"></div>
    <a class="btn btn-outline btn-small" href="<?php echo e(url('thong_ke/doanh_thu.php')); ?>">
      <i class="fas fa-chart-line"></i> Thống kê doanh thu
    </a>
  </div>
</div>

<div class="form-row">
  <div class="card stat-card">
    <div class="stat-icon gradient-1">
      <i class="fas fa-truck"></i>
    </div>
    <h3>Chi phí nhập hôm nay</h3>
    <div class="stat-value"><?php echo e(money($nhap_today)); ?></div>
    <div class="stat-label">Tổng tiền phiếu nhập (không tính hủy)</div>
    <div class="hr"></div>
    <a class="btn btn-outline btn-small" href="<?php echo e(url('nhap_hang/danh_sach.php')); ?>">
      <i class="fas fa-list"></i> Danh sách phiếu nhập
    </a>
  </div>

  <div class="card stat-card">
    <div class="stat-icon gradient-2">
      <i class="fas fa-warehouse"></i>
    </div>
    <h3>Tồn kho</h3>
    <div class="stat-label" style="margin-top: 12px;">Xem số lượng tồn theo sản phẩm</div>
    <div class="hr"></div>
    <a class="btn btn-outline btn-small" href="<?php echo e(url('ton_kho/tong_quan.php')); ?>">
      <i class="fas fa-boxes"></i> Xem tồn kho
    </a>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>