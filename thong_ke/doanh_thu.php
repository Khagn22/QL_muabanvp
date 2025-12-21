<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['quan_ly', 'chu']);
$page_title = 'Thống kê doanh thu';

$tu_ngay = get_str('tu_ngay', date('Y-m-01'));
$den_ngay = get_str('den_ngay', date('Y-m-d'));

$st = $pdo->prepare("
  SELECT DATE(ngay_lap) AS ngay,
         COUNT(*) AS so_hoa_don,
         COALESCE(SUM(tong_sau_thue),0) AS doanh_thu
  FROM hoa_don
  WHERE trang_thai <> 'da_huy'
    AND ngay_lap >= ? AND ngay_lap <= ?
  GROUP BY DATE(ngay_lap)
  ORDER BY ngay
");
$st->execute([
  $tu_ngay . " 00:00:00",
  $den_ngay . " 23:59:59",
]);
$rows = $st->fetchAll();

$sum_hd = 0;
$sum_dt = 0.0;
foreach ($rows as $r) {
  $sum_hd += (int) $r['so_hoa_don'];
  $sum_dt += (float) $r['doanh_thu'];
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-chart-line"></i> Thống kê doanh thu</h2>
  </div>
  <form method="get" class="actions" style="gap:12px; align-items:flex-end; flex-wrap:wrap; margin-top: 16px;">
    <div>
      <label style="margin:0 0 4px;"><i class="fas fa-calendar"></i> Từ ngày</label>
      <input type="date" name="tu_ngay" value="<?php echo e($tu_ngay); ?>" style="width:160px;">
    </div>
    <div>
      <label style="margin:0 0 4px;"><i class="fas fa-calendar"></i> Đến ngày</label>
      <input type="date" name="den_ngay" value="<?php echo e($den_ngay); ?>" style="width:160px;">
    </div>
    <div>
      <button class="btn btn-outline" type="submit"><i class="fas fa-search"></i> Xem</button>
      <a class="btn btn-outline"
        href="<?php echo url('thong_ke/in_doanh_thu.php?tu_ngay=' . $tu_ngay . '&den_ngay=' . $den_ngay); ?>"
        target="_blank">
        <i class="fas fa-print"></i> In báo cáo
      </a>
      <a class="btn btn-outline"
        href="<?php echo url('thong_ke/xuat_excel_doanh_thu.php?tu_ngay=' . $tu_ngay . '&den_ngay=' . $den_ngay); ?>">
        <i class="fas fa-file-excel"></i> Xuất Excel
      </a>
    </div>
  </form>

  <div class="hr"></div>
  <div class="form-row">
    <div>
      <div style="font-size: 14px;"><i class="fas fa-file-invoice"></i> <b>Tổng số hóa đơn:</b> <span
          class="badge badge-info"><?php echo e((string) $sum_hd); ?></span></div>
      <div style="font-size: 14px; margin-top: 8px;"><i class="fas fa-coins"></i> <b>Tổng doanh thu:</b> <span
          class="badge badge-ok"><?php echo e(money($sum_dt)); ?> đ</span></div>
    </div>
    <div class="muted">
      <i class="fas fa-info-circle"></i> Doanh thu tính theo tổng sau thuế, không tính hóa đơn đã hủy.
    </div>
  </div>
</div>

<table class="table">
  <thead>
    <tr>
      <th><i class="fas fa-calendar-day"></i> Ngày</th>
      <th><i class="fas fa-file-invoice"></i> Số hóa đơn</th>
      <th><i class="fas fa-coins"></i> Doanh thu</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><strong><?php echo e(date('d/m/Y', strtotime($r['ngay']))); ?></strong></td>
        <td><span class="badge badge-info"><?php echo e((string) $r['so_hoa_don']); ?></span></td>
        <td><strong><?php echo e(money($r['doanh_thu'])); ?></strong></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>