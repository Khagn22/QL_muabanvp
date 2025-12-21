<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_login();
$page_title = 'Nhap - xuat - ton';

$tu_ngay = get_str('tu_ngay', date('Y-m-01'));
$den_ngay = get_str('den_ngay', date('Y-m-d'));

$sql = "
SELECT sp.id, sp.ma_san_pham, sp.ten_san_pham, sp.don_vi_tinh,
       COALESCE(nhap_range.nhap_trong_ky,0) AS nhap_trong_ky,
       COALESCE(ban_range.ban_trong_ky,0) AS ban_trong_ky,
       COALESCE(nhap_all.tong_nhap,0) - COALESCE(ban_all.tong_ban,0) AS ton_hien_tai
FROM san_pham sp

LEFT JOIN (
  SELECT pnct.san_pham_id, SUM(pnct.so_luong) AS nhap_trong_ky
  FROM phieu_nhap_ct pnct
  JOIN phieu_nhap pn ON pn.id = pnct.phieu_nhap_id
  WHERE pn.trang_thai <> 'da_huy'
    AND pn.ngay_nhap >= ? AND pn.ngay_nhap <= ?
  GROUP BY pnct.san_pham_id
) nhap_range ON nhap_range.san_pham_id = sp.id

LEFT JOIN (
  SELECT hdct.san_pham_id, SUM(hdct.so_luong) AS ban_trong_ky
  FROM hoa_don_ct hdct
  JOIN hoa_don hd ON hd.id = hdct.hoa_don_id
  WHERE hd.trang_thai <> 'da_huy'
    AND hd.ngay_lap >= ? AND hd.ngay_lap <= ?
  GROUP BY hdct.san_pham_id
) ban_range ON ban_range.san_pham_id = sp.id

LEFT JOIN (
  SELECT pnct.san_pham_id, SUM(pnct.so_luong) AS tong_nhap
  FROM phieu_nhap_ct pnct
  JOIN phieu_nhap pn ON pn.id = pnct.phieu_nhap_id
  WHERE pn.trang_thai <> 'da_huy'
  GROUP BY pnct.san_pham_id
) nhap_all ON nhap_all.san_pham_id = sp.id

LEFT JOIN (
  SELECT hdct.san_pham_id, SUM(hdct.so_luong) AS tong_ban
  FROM hoa_don_ct hdct
  JOIN hoa_don hd ON hd.id = hdct.hoa_don_id
  WHERE hd.trang_thai <> 'da_huy'
  GROUP BY hdct.san_pham_id
) ban_all ON ban_all.san_pham_id = sp.id

WHERE sp.trang_thai=1
ORDER BY sp.ten_san_pham
";

$st = $pdo->prepare($sql);
$st->execute([
  $tu_ngay . " 00:00:00",
  $den_ngay . " 23:59:59",
  $tu_ngay . " 00:00:00",
  $den_ngay . " 23:59:59",
]);
$rows = $st->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <h2>Nhap - xuat - ton theo khoang ngay</h2>
  <form method="get" class="actions" style="gap:12px; align-items:flex-end; flex-wrap:wrap;">
    <div>
      <label style="margin:0 0 4px;">Tu ngay</label>
      <input type="date" name="tu_ngay" value="<?php echo e($tu_ngay); ?>" style="width:160px;">
    </div>
    <div>
      <label style="margin:0 0 4px;">Den ngay</label>
      <input type="date" name="den_ngay" value="<?php echo e($den_ngay); ?>" style="width:160px;">
    </div>
    <div>
      <button class="btn btn-outline" type="submit">Xem</button>
      <a class="btn btn-outline" href="<?php echo e(url('ton_kho/tong_quan.php')); ?>">Ton tong quan</a>
    </div>
  </form>
</div>

<table class="table">
  <thead>
    <tr>
      <th>Ma</th>
      <th>Ten san pham</th>
      <th>DVT</th>
      <th>Nhap trong ky</th>
      <th>Ban trong ky</th>
      <th>Ton hien tai</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <?php $ton = (int)$r['ton_hien_tai']; ?>
      <tr>
        <td><?php echo e($r['ma_san_pham']); ?></td>
        <td><?php echo e($r['ten_san_pham']); ?></td>
        <td><?php echo e($r['don_vi_tinh']); ?></td>
        <td><?php echo e((string)$r['nhap_trong_ky']); ?></td>
        <td><?php echo e((string)$r['ban_trong_ky']); ?></td>
        <td>
          <?php if ($ton <= 0): ?>
            <span class="badge badge-danger"><?php echo e((string)$ton); ?></span>
          <?php else: ?>
            <span class="badge badge-ok"><?php echo e((string)$ton); ?></span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>
