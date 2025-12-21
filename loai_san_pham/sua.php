<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role(['quan_ly', 'chu']);
$page_title = 'Sửa loại sản phẩm';

$id = require_param_int('id');

$st = $pdo->prepare("SELECT * FROM loai_san_pham WHERE id=?");
$st->execute([$id]);
$row = $st->fetch();
if (!$row) {
  http_response_code(404);
  echo "Không tìm thấy loại sản phẩm.";
  exit;
}

$err = '';
$ten_loai = (string) $row['ten_loai'];
$ghi_chu = (string) ($row['ghi_chu'] ?? '');

if (is_post()) {
  csrf_validate();

  $ten_loai = post_str('ten_loai');
  $ghi_chu = post_str('ghi_chu');

  if ($ten_loai === '') {
    $err = 'Vui lòng nhập tên loại.';
  } else {
    $st = $pdo->prepare("UPDATE loai_san_pham SET ten_loai=?, ghi_chu=? WHERE id=?");
    $st->execute([$ten_loai, $ghi_chu !== '' ? $ghi_chu : null, $id]);
    flash_set('success', 'Đã cập nhật loại sản phẩm.');
    redirect('loai_san_pham/danh_sach.php');
  }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-edit"></i> Sửa loại sản phẩm</h2>
  </div>
  <?php if ($err !== ''): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo e($err); ?></div>
  <?php endif; ?>

  <form method="post">
    <?php echo csrf_input(); ?>
    <div class="form-group">
      <label><i class="fas fa-tag"></i> Tên loại</label>
      <input name="ten_loai" required value="<?php echo e($ten_loai); ?>">
    </div>
    <div class="form-group">
      <label><i class="fas fa-sticky-note"></i> Ghi chú</label>
      <textarea name="ghi_chu"><?php echo e($ghi_chu); ?></textarea>
    </div>

    <div class="actions">
      <button class="btn" type="submit"><i class="fas fa-save"></i> Lưu</button>
      <a class="btn btn-outline" href="<?php echo e(url('loai_san_pham/danh_sach.php')); ?>"><i
          class="fas fa-arrow-left"></i> Quay lại</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>