<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['quan_ly', 'chu']);
$page_title = 'Nhà cung cấp';

$q = get_str('q', '');

$sql = "SELECT * FROM nha_cung_cap WHERE 1=1";
$params = [];
if ($q !== '') {
  $sql .= " AND (ten_nha_cung_cap LIKE ? OR dien_thoai LIKE ? OR ma_nha_cung_cap LIKE ?)";
  $params[] = "%{$q}%";
  $params[] = "%{$q}%";
  $params[] = "%{$q}%";
}
$sql .= " ORDER BY id DESC";

$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-building"></i> Nhà cung cấp</h2>
  </div>
  <div class="actions" style="margin-top: 16px;">
    <form method="get" style="display:flex; gap:8px; align-items:center;">
      <input name="q" placeholder="Tìm tên/điện thoại/mã NCC" value="<?php echo e($q); ?>" style="width:260px;">
      <button class="btn btn-outline" type="submit"><i class="fas fa-search"></i> Tìm</button>
    </form>
    <a class="btn" href="<?php echo e(url('nha_cung_cap/them.php')); ?>"><i class="fas fa-plus"></i> Thêm nhà cung
      cấp</a>
  </div>
</div>

<table class="table">
  <thead>
    <tr>
      <th>Mã</th>
      <th>Tên nhà cung cấp</th>
      <th>Điện thoại</th>
      <th>Email</th>
      <th>Địa chỉ</th>
      <th>Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><code><?php echo e($r['ma_nha_cung_cap']); ?></code></td>
        <td><strong><?php echo e($r['ten_nha_cung_cap']); ?></strong></td>
        <td><?php echo e($r['dien_thoai']); ?></td>
        <td><?php echo e($r['email']); ?></td>
        <td><?php echo e($r['dia_chi']); ?></td>
        <td class="actions">
          <a class="btn btn-small btn-outline" href="<?php echo e(url('nha_cung_cap/sua.php?id=' . (int) $r['id'])); ?>">
            <i class="fas fa-edit"></i> Sửa
          </a>
          <a class="btn btn-small btn-danger" href="<?php echo e(url('nha_cung_cap/xoa.php?id=' . (int) $r['id'])); ?>"
            onclick="return confirm('Xóa nhà cung cấp này?');">
            <i class="fas fa-trash"></i> Xóa
          </a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>