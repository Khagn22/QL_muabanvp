<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['chu']);
$page_title = 'Người dùng';

$rows = $pdo->query("SELECT id, ten_dang_nhap, ho_ten, vai_tro, trang_thai, tao_luc FROM nguoi_dung ORDER BY id DESC")->fetchAll();

// Map vai trò sang tiếng Việt
$vai_tro_labels = [
  'nhan_vien' => 'Nhân viên',
  'quan_ly' => 'Quản lý',
  'chu' => 'Chủ cửa hàng'
];

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-users-cog"></i> Quản trị người dùng</h2>
  </div>
  <div class="actions" style="margin-top: 16px;">
    <a class="btn" href="<?php echo e(url('quan_tri/nguoi_dung_them.php')); ?>"><i class="fas fa-user-plus"></i> Thêm
      người dùng</a>
  </div>
</div>

<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Tên đăng nhập</th>
      <th>Họ tên</th>
      <th>Vai trò</th>
      <th>Trạng thái</th>
      <th>Tạo lúc</th>
      <th>Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?php echo e((string) $r['id']); ?></td>
        <td><code><?php echo e($r['ten_dang_nhap']); ?></code></td>
        <td><strong><?php echo e($r['ho_ten']); ?></strong></td>
        <td>
          <?php
          $vt = $r['vai_tro'];
          $badge_class = 'badge-info';
          if ($vt === 'chu')
            $badge_class = 'badge-danger';
          elseif ($vt === 'quan_ly')
            $badge_class = 'badge-warn';
          ?>
          <span class="badge <?php echo $badge_class; ?>"><?php echo e($vai_tro_labels[$vt] ?? $vt); ?></span>
        </td>
        <td>
          <?php if ((int) $r['trang_thai'] === 1): ?>
            <span class="badge badge-ok"><i class="fas fa-check"></i> Hoạt động</span>
          <?php else: ?>
            <span class="badge badge-danger"><i class="fas fa-lock"></i> Khóa</span>
          <?php endif; ?>
        </td>
        <td><?php echo e(date('d/m/Y H:i', strtotime($r['tao_luc']))); ?></td>
        <td class="actions">
          <a class="btn btn-small btn-outline"
            href="<?php echo e(url('quan_tri/nguoi_dung_sua.php?id=' . (int) $r['id'])); ?>">
            <i class="fas fa-edit"></i> Sửa
          </a>
          <a class="btn btn-small btn-danger"
            href="<?php echo e(url('quan_tri/nguoi_dung_xoa.php?id=' . (int) $r['id'])); ?>"
            onclick="return confirm('Vô hiệu hóa tài khoản này?');">
            <i class="fas fa-ban"></i> Vô hiệu
          </a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>