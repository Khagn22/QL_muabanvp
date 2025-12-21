<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role(['chu']);
$page_title = 'Sửa người dùng';

$id = require_param_int('id');

$st = $pdo->prepare("SELECT id, ten_dang_nhap, ho_ten, vai_tro, trang_thai FROM nguoi_dung WHERE id=?");
$st->execute([$id]);
$row = $st->fetch();
if (!$row) {
  http_response_code(404);
  echo "Không tìm thấy người dùng.";
  exit;
}

$vai_tro_labels = [
  'nhan_vien' => 'Nhân viên',
  'quan_ly' => 'Quản lý',
  'chu' => 'Chủ cửa hàng'
];

$err = '';
$ho_ten = (string) $row['ho_ten'];
$vai_tro = (string) $row['vai_tro'];
$trang_thai = (int) $row['trang_thai'];
$mat_khau_moi = '';

if (is_post()) {
  csrf_validate();

  $ho_ten = post_str('ho_ten');
  $vai_tro = post_str('vai_tro', $vai_tro);
  $trang_thai = (int) ($_POST['trang_thai'] ?? $trang_thai);
  $mat_khau_moi = (string) ($_POST['mat_khau_moi'] ?? '');

  $allowed_roles = ['nhan_vien', 'quan_ly', 'chu'];
  if ($ho_ten === '') {
    $err = 'Vui lòng nhập họ tên.';
  } elseif (!in_array($vai_tro, $allowed_roles, true)) {
    $err = 'Vai trò không hợp lệ.';
  } else {
    try {
      if ($mat_khau_moi !== '') {
        $hash = password_hash($mat_khau_moi, PASSWORD_DEFAULT);
        $st2 = $pdo->prepare("UPDATE nguoi_dung SET ho_ten=?, vai_tro=?, trang_thai=?, mat_khau_hash=? WHERE id=?");
        $st2->execute([$ho_ten, $vai_tro, $trang_thai, $hash, $id]);
      } else {
        $st2 = $pdo->prepare("UPDATE nguoi_dung SET ho_ten=?, vai_tro=?, trang_thai=? WHERE id=?");
        $st2->execute([$ho_ten, $vai_tro, $trang_thai, $id]);
      }

      // Nếu đang sửa chính mình thì cập nhật session
      $cu = current_user();
      if ($cu && (int) $cu['id'] === $id) {
        $_SESSION['user']['ho_ten'] = $ho_ten;
        $_SESSION['user']['vai_tro'] = $vai_tro;
      }

      flash_set('success', 'Đã cập nhật người dùng.');
      redirect('quan_tri/nguoi_dung_danh_sach.php');
    } catch (PDOException $e) {
      $err = 'Không thể cập nhật.';
    }
  }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-user-edit"></i> Sửa người dùng #<?php echo e((string) $row['id']); ?></h2>
    <div class="muted" style="margin-top: 4px;"><i class="fas fa-user"></i> <?php echo e($row['ten_dang_nhap']); ?>
    </div>
  </div>
  <?php if ($err !== ''): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo e($err); ?></div>
  <?php endif; ?>

  <form method="post">
    <?php echo csrf_input(); ?>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-id-card"></i> Họ tên</label>
        <input name="ho_ten" required value="<?php echo e($ho_ten); ?>">
      </div>
      <div class="form-group">
        <label><i class="fas fa-user-tag"></i> Vai trò</label>
        <select name="vai_tro">
          <?php foreach ($vai_tro_labels as $k => $v): ?>
            <option value="<?php echo e($k); ?>" <?php echo $vai_tro === $k ? 'selected' : ''; ?>><?php echo e($v); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-toggle-on"></i> Trạng thái</label>
        <select name="trang_thai">
          <option value="1" <?php echo $trang_thai === 1 ? 'selected' : ''; ?>>Hoạt động</option>
          <option value="0" <?php echo $trang_thai === 0 ? 'selected' : ''; ?>>Khóa</option>
        </select>
      </div>
      <div class="form-group">
        <label><i class="fas fa-lock"></i> Mật khẩu mới (nếu muốn đổi)</label>
        <input name="mat_khau_moi" type="password" placeholder="Bỏ trống nếu không đổi">
      </div>
    </div>

    <div class="actions">
      <button class="btn" type="submit"><i class="fas fa-save"></i> Lưu</button>
      <a class="btn btn-outline" href="<?php echo e(url('quan_tri/nguoi_dung_danh_sach.php')); ?>"><i
          class="fas fa-arrow-left"></i> Quay lại</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>