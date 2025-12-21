<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['quan_ly', 'chu']);
$page_title = 'Mặt hàng bán chạy';

$tu_ngay = get_str('tu_ngay', date('Y-m-01'));
$den_ngay = get_str('den_ngay', date('Y-m-d'));

$st = $pdo->prepare("
  SELECT sp.ma_san_pham, sp.ten_san_pham,
         SUM(ct.so_luong) AS so_luong_ban,
         SUM(ct.thanh_tien) AS doanh_thu_truoc_thue
  FROM hoa_don_ct ct
  JOIN hoa_don hd ON hd.id = ct.hoa_don_id
  JOIN san_pham sp ON sp.id = ct.san_pham_id
  WHERE hd.trang_thai <> 'da_huy'
    AND hd.ngay_lap >= ? AND hd.ngay_lap <= ?
  GROUP BY sp.id
  ORDER BY so_luong_ban DESC
  LIMIT 10
");
$st->execute([
  $tu_ngay . " 00:00:00",
  $den_ngay . " 23:59:59",
]);
$rows = $st->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-fire"></i> Mặt hàng bán chạy (Top 10)</h2>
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
        href="<?php echo url('thong_ke/in_ban_chay.php?tu_ngay=' . $tu_ngay . '&den_ngay=' . $den_ngay); ?>"
        target="_blank">
        <i class="fas fa-print"></i> In báo cáo
      </a>
      <a class="btn btn-outline"
        href="<?php echo url('thong_ke/xuat_excel_ban_chay.php?tu_ngay=' . $tu_ngay . '&den_ngay=' . $den_ngay); ?>">
        <i class="fas fa-file-excel"></i> Xuất Excel
      </a>
    </div>
  </form>
  <div class="muted" style="margin-top:8px;"><i class="fas fa-info-circle"></i> Doanh thu ở đây là tổng thành tiền trước
    thuế, không tính hóa đơn đã hủy.</div>
</div>

<table class="table">
  <thead>
    <tr>
      <th>#</th>
      <th>Mã</th>
      <th>Tên sản phẩm</th>
      <th>Số lượng bán</th>
      <th>Doanh thu (trước thuế)</th>
    </tr>
  </thead>
  <tbody>
    <?php $i = 1;
    foreach ($rows as $r): ?>
      <tr>
        <td><span class="badge badge-info"><?php echo $i++; ?></span></td>
        <td><code><?php echo e($r['ma_san_pham']); ?></code></td>
        <td><strong><?php echo e($r['ten_san_pham']); ?></strong></td>
        <td><span class="badge badge-ok"><?php echo e((string) $r['so_luong_ban']); ?></span></td>
        <td><strong><?php echo e(money($r['doanh_thu_truoc_thue'])); ?></strong></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>