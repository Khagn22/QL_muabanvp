<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role(['nhan_vien', 'quan_ly', 'chu']);
$page_title = 'Thêm khách hàng';

$err = '';
$data = [
  'ma_khach_hang' => '',
  'ho_ten' => '',
  'dia_chi' => '',
  'dien_thoai' => '',
  'cmnd' => '',
  'ma_so_thue' => '',
  'so_tai_khoan' => '',
];

if (is_post()) {
  csrf_validate();

  foreach ($data as $k => $_) {
    $data[$k] = post_str($k);
  }

  if ($data['ho_ten'] === '') {
    $err = 'Vui lòng nhập họ tên khách hàng.';
  } else {
    try {
      $st = $pdo->prepare("
        INSERT INTO khach_hang(ma_khach_hang, ho_ten, dia_chi, dien_thoai, cmnd, ma_so_thue, so_tai_khoan)
        VALUES(?,?,?,?,?,?,?)
      ");
      $st->execute([
        $data['ma_khach_hang'] !== '' ? $data['ma_khach_hang'] : null,
        $data['ho_ten'],
        $data['dia_chi'] !== '' ? $data['dia_chi'] : null,
        $data['dien_thoai'] !== '' ? $data['dien_thoai'] : null,
        $data['cmnd'] !== '' ? $data['cmnd'] : null,
        $data['ma_so_thue'] !== '' ? $data['ma_so_thue'] : null,
        $data['so_tai_khoan'] !== '' ? $data['so_tai_khoan'] : null,
      ]);
      $new_id = (int) $pdo->lastInsertId();
      log_action($pdo, 'Thêm khách hàng', $new_id, 'Họ tên: ' . $data['ho_ten']);
      flash_set('success', 'Đã thêm khách hàng.');
      redirect('khach_hang/danh_sach.php');
    } catch (PDOException $e) {
      $err = 'Không thể thêm khách hàng (có thể trùng mã khách hàng).';
    }
  }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-user-plus"></i> Thêm khách hàng</h2>
  </div>
  <?php if ($err !== ''): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo e($err); ?></div>
  <?php endif; ?>

  <form method="post">
    <?php echo csrf_input(); ?>
    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-barcode"></i> Mã khách hàng (tùy chọn)</label>
        <input name="ma_khach_hang" placeholder="VD: KH001" value="<?php echo e($data['ma_khach_hang']); ?>">
      </div>
      <div class="form-group">
        <label><i class="fas fa-user"></i> Họ tên</label>
        <input name="ho_ten" required placeholder="Nhập họ tên khách hàng" value="<?php echo e($data['ho_ten']); ?>">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-phone"></i> Điện thoại</label>
        <input name="dien_thoai" placeholder="VD: 0901234567" value="<?php echo e($data['dien_thoai']); ?>">
      </div>
      <div class="form-group">
        <label><i class="fas fa-map-marker-alt"></i> Địa chỉ</label>
        <input name="dia_chi" placeholder="Nhập địa chỉ" value="<?php echo e($data['dia_chi']); ?>">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-id-card"></i> CMND/CCCD</label>
        <input name="cmnd" placeholder="Số CMND hoặc CCCD" value="<?php echo e($data['cmnd']); ?>">
      </div>
      <div class="form-group">
        <label><i class="fas fa-file-invoice"></i> Mã số thuế</label>
        <input name="ma_so_thue" placeholder="MST công ty (nếu có)" value="<?php echo e($data['ma_so_thue']); ?>">
      </div>
    </div>

    <div class="form-group">
      <label><i class="fas fa-credit-card"></i> Số tài khoản</label>
      <input name="so_tai_khoan" placeholder="STK ngân hàng (nếu có)" value="<?php echo e($data['so_tai_khoan']); ?>">
    </div>

    <div class="actions">
      <button class="btn" type="submit"><i class="fas fa-save"></i> Lưu</button>
      <a class="btn btn-outline" href="<?php echo e(url('khach_hang/danh_sach.php')); ?>"><i
          class="fas fa-arrow-left"></i> Quay lại</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>