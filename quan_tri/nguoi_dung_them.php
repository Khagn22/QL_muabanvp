<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role(['chu']);
$page_title = 'Thêm người dùng';

$err = '';
$ten_dang_nhap = '';
$ho_ten = '';
$vai_tro = 'nhan_vien';
$mat_khau = '';

$vai_tro_labels = [
  'nhan_vien' => 'Nhân viên',
  'quan_ly' => 'Quản lý',
  'chu' => 'Chủ cửa hàng'
];

if (is_post()) {
  csrf_validate();

  $ten_dang_nhap = post_str('ten_dang_nhap');
  $ho_ten = post_str('ho_ten');
  $vai_tro = post_str('vai_tro', 'nhan_vien');
  $mat_khau = (string) ($_POST['mat_khau'] ?? '');

  $allowed_roles = ['nhan_vien', 'quan_ly', 'chu'];
  if ($ten_dang_nhap === '' || $ho_ten === '' || $mat_khau === '') {
    $err = 'Vui lòng nhập đầy đủ tên đăng nhập, họ tên, mật khẩu.';
  } elseif (!in_array($vai_tro, $allowed_roles, true)) {
    $err = 'Vai trò không hợp lệ.';
  } else {
    try {
      $hash = password_hash($mat_khau, PASSWORD_DEFAULT);
      $st = $pdo->prepare("INSERT INTO nguoi_dung(ten_dang_nhap, mat_khau_hash, ho_ten, vai_tro, trang_thai) VALUES(?,?,?,?,1)");
      $st->execute([$ten_dang_nhap, $hash, $ho_ten, $vai_tro]);
      flash_set('success', 'Đã thêm người dùng.');
      redirect('quan_tri/nguoi_dung_danh_sach.php');
    } catch (PDOException $e) {
      $err = 'Không thể thêm (có thể trùng tên đăng nhập).';
    }
  }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-user-plus"></i> Thêm người dùng</h2>
  </div>
  <?php if ($err !== ''): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo e($err); ?></div>
  <?php endif; ?>

  <form method="post">
    <?php echo csrf_input(); ?>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-user"></i> Tên đăng nhập</label>
        <input name="ten_dang_nhap" required placeholder="VD: nhanvien01" value="<?php echo e($ten_dang_nhap); ?>">
      </div>
      <div class="form-group">
        <label><i class="fas fa-id-card"></i> Họ tên</label>
        <input name="ho_ten" required placeholder="Nhập họ tên đầy đủ" value="<?php echo e($ho_ten); ?>">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-user-tag"></i> Vai trò</label>
        <select name="vai_tro">
          <?php foreach ($vai_tro_labels as $k => $v): ?>
            <option value="<?php echo e($k); ?>" <?php echo $vai_tro === $k ? 'selected' : ''; ?>><?php echo e($v); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label><i class="fas fa-lock"></i> Mật khẩu</label>
        <input name="mat_khau" type="password" required placeholder="Nhập mật khẩu">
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