<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role(['quan_ly', 'chu']);
$page_title = 'Sửa nhà cung cấp';

$id = require_param_int('id');

$st = $pdo->prepare("SELECT * FROM nha_cung_cap WHERE id=?");
$st->execute([$id]);
$row = $st->fetch();
if (!$row) {
  http_response_code(404);
  echo "Không tìm thấy nhà cung cấp.";
  exit;
}

$err = '';
$data = [
  'ma_nha_cung_cap' => (string) ($row['ma_nha_cung_cap'] ?? ''),
  'ten_nha_cung_cap' => (string) $row['ten_nha_cung_cap'],
  'dia_chi' => (string) ($row['dia_chi'] ?? ''),
  'dien_thoai' => (string) ($row['dien_thoai'] ?? ''),
  'email' => (string) ($row['email'] ?? ''),
  'ma_so_thue' => (string) ($row['ma_so_thue'] ?? ''),
  'so_tai_khoan' => (string) ($row['so_tai_khoan'] ?? ''),
];

if (is_post()) {
  csrf_validate();
  foreach ($data as $k => $_) {
    $data[$k] = post_str($k);
  }

  if ($data['ten_nha_cung_cap'] === '') {
    $err = 'Vui lòng nhập tên nhà cung cấp.';
  } else {
    try {
      $st = $pdo->prepare("
        UPDATE nha_cung_cap
        SET ma_nha_cung_cap=?, ten_nha_cung_cap=?, dia_chi=?, dien_thoai=?, email=?, ma_so_thue=?, so_tai_khoan=?
        WHERE id=?
      ");
      $st->execute([
        $data['ma_nha_cung_cap'] !== '' ? $data['ma_nha_cung_cap'] : null,
        $data['ten_nha_cung_cap'],
        $data['dia_chi'] !== '' ? $data['dia_chi'] : null,
        $data['dien_thoai'] !== '' ? $data['dien_thoai'] : null,
        $data['email'] !== '' ? $data['email'] : null,
        $data['ma_so_thue'] !== '' ? $data['ma_so_thue'] : null,
        $data['so_tai_khoan'] !== '' ? $data['so_tai_khoan'] : null,
        $id
      ]);
      flash_set('success', 'Đã cập nhật nhà cung cấp.');
      redirect('nha_cung_cap/danh_sach.php');
    } catch (PDOException $e) {
      $err = 'Không thể cập nhật (có thể trùng mã).';
    }
  }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-edit"></i> Sửa nhà cung cấp</h2>
  </div>
  <?php if ($err !== ''): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo e($err); ?></div>
  <?php endif; ?>

  <form method="post">
    <?php echo csrf_input(); ?>
    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-barcode"></i> Mã nhà cung cấp (tùy chọn)</label>
        <input name="ma_nha_cung_cap" value="<?php echo e($data['ma_nha_cung_cap']); ?>">
      </div>
      <div class="form-group">
        <label><i class="fas fa-building"></i> Tên nhà cung cấp</label>
        <input name="ten_nha_cung_cap" required value="<?php echo e($data['ten_nha_cung_cap']); ?>">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-phone"></i> Điện thoại</label>
        <input name="dien_thoai" value="<?php echo e($data['dien_thoai']); ?>">
      </div>
      <div class="form-group">
        <label><i class="fas fa-envelope"></i> Email</label>
        <input name="email" type="email" value="<?php echo e($data['email']); ?>">
      </div>
    </div>

    <div class="form-group">
      <label><i class="fas fa-map-marker-alt"></i> Địa chỉ</label>
      <input name="dia_chi" value="<?php echo e($data['dia_chi']); ?>">
    </div>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-file-invoice"></i> Mã số thuế</label>
        <input name="ma_so_thue" value="<?php echo e($data['ma_so_thue']); ?>">
      </div>
      <div class="form-group">
        <label><i class="fas fa-credit-card"></i> Số tài khoản</label>
        <input name="so_tai_khoan" value="<?php echo e($data['so_tai_khoan']); ?>">
      </div>
    </div>

    <div class="actions">
      <button class="btn" type="submit"><i class="fas fa-save"></i> Lưu</button>
      <a class="btn btn-outline" href="<?php echo e(url('nha_cung_cap/danh_sach.php')); ?>"><i
          class="fas fa-arrow-left"></i> Quay lại</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>