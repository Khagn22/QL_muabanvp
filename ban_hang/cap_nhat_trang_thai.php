<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role(['nhan_vien', 'quan_ly', 'chu']);
$page_title = 'Cập nhật trạng thái';

$id = require_param_int('id');

$st = $pdo->prepare("SELECT id, trang_thai FROM hoa_don WHERE id=?");
$st->execute([$id]);
$hd = $st->fetch();
if (!$hd) {
  http_response_code(404);
  echo "Không tìm thấy hóa đơn.";
  exit;
}

$role = (current_user()['vai_tro'] ?? '');

$tt_labels = [
  'moi_tao' => 'Mới tạo',
  'dang_xu_ly' => 'Đang xử lý',
  'da_giao' => 'Đã giao',
  'hoan_tat' => 'Hoàn tất',
  'da_huy' => 'Đã hủy'
];

$allowed = array_keys($tt_labels);

// Restrict staff from changing status of finalized invoices
if (in_array($hd['trang_thai'], ['hoan_tat', 'da_huy'], true) && !in_array($role, ['quan_ly', 'chu'], true)) {
  flash_set('danger', 'Hóa đơn đã hoàn tất hoặc đã hủy, chỉ quản lý mới có quyền thay đổi trạng thái.');
  redirect('ban_hang/xem_hoa_don.php?id=' . $id);
}

$err = '';
$new_status = (string) $hd['trang_thai'];

if (is_post()) {
  csrf_validate();
  $new_status = post_str('trang_thai');

  if (!in_array($new_status, $allowed, true)) {
    $err = 'Trạng thái không hợp lệ.';
  }

  // Prevent canceling if already completed
  if ($err === '' && $new_status === 'da_huy' && $hd['trang_thai'] === 'hoan_tat') {
    $err = 'Hóa đơn đã hoàn tất, không thể hủy.';
  }

  if ($err === '') {
    $st2 = $pdo->prepare("UPDATE hoa_don SET trang_thai=? WHERE id=?");
    $st2->execute([$new_status, $id]);

    flash_set('success', 'Đã cập nhật trạng thái hóa đơn.');
    redirect('ban_hang/xem_hoa_don.php?id=' . $id);
  }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-sync"></i> Cập nhật trạng thái hóa đơn #<?php echo e((string) $id); ?></h2>
  </div>

  <?php if ($err !== ''): ?>
    <div class="alert alert-danger" style="margin-top: 12px;"><i class="fas fa-exclamation-circle"></i>
      <?php echo e($err); ?></div>
  <?php endif; ?>

  <form method="post" style="margin-top: 20px;">
    <?php echo csrf_input(); ?>

    <div class="form-group">
      <label><i class="fas fa-info-circle"></i> Trạng thái mới</label>
      <select name="trang_thai">
        <?php foreach ($tt_labels as $key => $label): ?>
          <?php
          // Logic filters
          if ($key === 'da_huy' && $hd['trang_thai'] === 'hoan_tat')
            continue;
          $sel = ($new_status === $key) ? 'selected' : '';
          ?>
          <option value="<?php echo e($key); ?>" <?php echo $sel; ?>><?php echo e($label); ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="actions">
      <button class="btn" type="submit"><i class="fas fa-save"></i> Lưu thay đổi</button>
      <a class="btn btn-outline" href="<?php echo e(url('ban_hang/xem_hoa_don.php?id=' . (int) $id)); ?>"><i
          class="fas fa-arrow-left"></i> Quay lại</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>