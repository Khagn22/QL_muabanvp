<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['quan_ly', 'chu']);
$page_title = 'Phiếu nhập';

$tu_ngay = get_str('tu_ngay', '');
$den_ngay = get_str('den_ngay', '');

$sql = "
  SELECT pn.*, ncc.ten_nha_cung_cap, nd.ho_ten AS nguoi_tao
  FROM phieu_nhap pn
  LEFT JOIN nha_cung_cap ncc ON ncc.id = pn.nha_cung_cap_id
  JOIN nguoi_dung nd ON nd.id = pn.nguoi_tao_id
  WHERE 1=1
";
$params = [];
if ($tu_ngay !== '') {
  $sql .= " AND pn.ngay_nhap >= ? ";
  $params[] = $tu_ngay . " 00:00:00";
}
if ($den_ngay !== '') {
  $sql .= " AND pn.ngay_nhap <= ? ";
  $params[] = $den_ngay . " 23:59:59";
}
$sql .= " ORDER BY pn.id DESC";

$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

$tt_labels = [
  'da_nhap' => 'Đã nhập',
  'da_huy' => 'Đã hủy'
];

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-truck-loading"></i> Danh sách phiếu nhập</h2>
  </div>
  <div class="actions" style="margin-top: 16px;">
    <form method="get" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
      <div>
        <label style="margin:0 0 4px;"><i class="fas fa-calendar"></i> Từ ngày</label>
        <input type="date" name="tu_ngay" value="<?php echo e($tu_ngay); ?>" style="width:160px;">
      </div>
      <div>
        <label style="margin:0 0 4px;"><i class="fas fa-calendar"></i> Đến ngày</label>
        <input type="date" name="den_ngay" value="<?php echo e($den_ngay); ?>" style="width:160px;">
      </div>
      <div style="padding-top:22px;">
        <button class="btn btn-outline" type="submit"><i class="fas fa-search"></i> Lọc</button>
      </div>
    </form>
    <a class="btn" href="<?php echo e(url('nhap_hang/tao_phieu.php')); ?>"><i class="fas fa-plus"></i> Tạo phiếu
      nhập</a>
  </div>
</div>

<table class="table">
  <thead>
    <tr>
      <th>Số phiếu</th>
      <th>Ngày nhập</th>
      <th>Nhà cung cấp</th>
      <th>Người tạo</th>
      <th>Tổng tiền</th>
      <th>Trạng thái</th>
      <th>Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><strong>#<?php echo e((string) $r['id']); ?></strong></td>
        <td><?php echo e(date('d/m/Y H:i', strtotime($r['ngay_nhap']))); ?></td>
        <td><?php echo e($r['ten_nha_cung_cap']); ?></td>
        <td><?php echo e($r['nguoi_tao']); ?></td>
        <td><strong><?php echo e(money($r['tong_tien'])); ?></strong></td>
        <td>
          <?php
          $tt = $r['trang_thai'];
          $badge = $tt === 'da_huy' ? 'badge-danger' : 'badge-ok';
          ?>
          <span class="badge <?php echo $badge; ?>"><?php echo e($tt_labels[$tt] ?? $tt); ?></span>
        </td>
        <td class="actions">
          <a class="btn btn-small btn-outline" href="<?php echo e(url('nhap_hang/xem_phieu.php?id=' . (int) $r['id'])); ?>">
            <i class="fas fa-eye"></i> Xem
          </a>
          <?php if ($r['trang_thai'] !== 'da_huy'): ?>
            <a class="btn btn-small btn-danger" href="<?php echo e(url('nhap_hang/huy_phieu.php?id=' . (int) $r['id'])); ?>"
              onclick="return confirm('Hủy phiếu nhập này?');">
              <i class="fas fa-times"></i> Hủy
            </a>
          <?php else: ?>
            <span class="muted">-</span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>