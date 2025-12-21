<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['nhan_vien', 'quan_ly', 'chu']);
$page_title = 'Khách hàng';

$q = get_str('q', '');

$sql = "SELECT * FROM khach_hang WHERE 1=1";
$params = [];
if ($q !== '') {
  $sql .= " AND (ho_ten LIKE ? OR dien_thoai LIKE ? OR ma_khach_hang LIKE ?)";
  $params[] = "%{$q}%";
  $params[] = "%{$q}%";
  $params[] = "%{$q}%";
}
$sql .= " ORDER BY id DESC";

$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

$role = (current_user()['vai_tro'] ?? '');

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-users"></i> Khách hàng</h2>
  </div>
  <div class="actions" style="margin-top: 16px;">
    <form method="get" style="display:flex; gap:8px; align-items:center;">
      <input name="q" placeholder="Tìm tên/điện thoại/mã KH" value="<?php echo e($q); ?>" style="width:260px;">
      <button class="btn btn-outline" type="submit"><i class="fas fa-search"></i> Tìm</button>
    </form>
    <a class="btn" href="<?php echo e(url('khach_hang/them.php')); ?>"><i class="fas fa-plus"></i> Thêm khách hàng</a>
  </div>
</div>

<table class="table">
  <thead>
    <tr>
      <th>Mã</th>
      <th>Họ tên</th>
      <th>Điện thoại</th>
      <th>Địa chỉ</th>
      <th>MST</th>
      <th>Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><code><?php echo e($r['ma_khach_hang']); ?></code></td>
        <td><strong><?php echo e($r['ho_ten']); ?></strong></td>
        <td><?php echo e($r['dien_thoai']); ?></td>
        <td><?php echo e($r['dia_chi']); ?></td>
        <td><?php echo e($r['ma_so_thue']); ?></td>
        <td class="actions">
          <a class="btn btn-small btn-outline" href="<?php echo e(url('khach_hang/sua.php?id=' . (int) $r['id'])); ?>">
            <i class="fas fa-edit"></i> Sửa
          </a>
          <?php if (in_array($role, ['quan_ly', 'chu'], true)): ?>
            <a class="btn btn-small btn-danger" href="<?php echo e(url('khach_hang/xoa.php?id=' . (int) $r['id'])); ?>"
              onclick="return confirm('Xóa khách hàng này?');">
              <i class="fas fa-trash"></i> Xóa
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