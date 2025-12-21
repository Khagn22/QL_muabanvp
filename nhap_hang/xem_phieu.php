<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['quan_ly','chu']);
$page_title = 'Xem phieu nhap';

$id = require_param_int('id');

$st = $pdo->prepare("
  SELECT pn.*, ncc.ten_nha_cung_cap, nd.ho_ten AS nguoi_tao
  FROM phieu_nhap pn
  LEFT JOIN nha_cung_cap ncc ON ncc.id = pn.nha_cung_cap_id
  JOIN nguoi_dung nd ON nd.id = pn.nguoi_tao_id
  WHERE pn.id=?
");
$st->execute([$id]);
$pn = $st->fetch();
if (!$pn) {
  http_response_code(404);
  echo "Khong tim thay phieu nhap.";
  exit;
}

$st2 = $pdo->prepare("
  SELECT ct.*, sp.ma_san_pham, sp.ten_san_pham, sp.don_vi_tinh
  FROM phieu_nhap_ct ct
  JOIN san_pham sp ON sp.id = ct.san_pham_id
  WHERE ct.phieu_nhap_id=?
  ORDER BY ct.id
");
$st2->execute([$id]);
$items = $st2->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <h2>Phieu nhap #<?php echo e((string)$pn['id']); ?></h2>
  <div class="muted">Ngay nhap: <?php echo e($pn['ngay_nhap']); ?></div>

  <div class="hr"></div>

  <div class="form-row">
    <div>
      <div><b>Nha cung cap:</b> <?php echo e($pn['ten_nha_cung_cap'] ?? ''); ?></div>
      <div><b>Nguoi tao:</b> <?php echo e($pn['nguoi_tao']); ?></div>
      <div><b>Trang thai:</b> <?php echo e($pn['trang_thai']); ?></div>
    </div>
    <div>
      <div><b>Ghi chu:</b> <?php echo e($pn['ghi_chu']); ?></div>
      <div><b>Tong tien:</b> <?php echo e(money($pn['tong_tien'])); ?></div>
    </div>
  </div>

  <div class="actions" style="margin-top:10px;">
    <a class="btn btn-outline" href="<?php echo e(url('nhap_hang/danh_sach.php')); ?>">Quay lai</a>
    <?php if ($pn['trang_thai'] !== 'da_huy'): ?>
      <a class="btn btn-danger" href="<?php echo e(url('nhap_hang/huy_phieu.php?id='.(int)$pn['id'])); ?>"
         onclick="return confirm('Huy phieu nhap nay?');">Huy phieu</a>
    <?php endif; ?>
  </div>
</div>

<table class="table">
  <thead>
    <tr>
      <th>San pham</th>
      <th>DVT</th>
      <th>So luong</th>
      <th>Don gia</th>
      <th>Thanh tien</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($items as $it): ?>
      <tr>
        <td><?php echo e($it['ma_san_pham'] . ' - ' . $it['ten_san_pham']); ?></td>
        <td><?php echo e($it['don_vi_tinh']); ?></td>
        <td><?php echo e((string)$it['so_luong']); ?></td>
        <td><?php echo e(money($it['don_gia'])); ?></td>
        <td><?php echo e(money($it['thanh_tien'])); ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>
