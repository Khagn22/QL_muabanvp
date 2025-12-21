<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role(['quan_ly', 'chu']);
$page_title = 'Thêm sản phẩm';

$err = '';
$ma = '';
$ten = '';
$dvt = '';
$loai_id = 0;
$gia_nhap = 0;
$gia_ban = 0;

$loai = $pdo->query("SELECT id, ten_loai FROM loai_san_pham ORDER BY ten_loai")->fetchAll();

if (is_post()) {
  csrf_validate();

  $ma = post_str('ma_san_pham');
  $ten = post_str('ten_san_pham');
  $dvt = post_str('don_vi_tinh');
  $loai_id = (int) ($_POST['loai_id'] ?? 0);
  $gia_nhap = (float) ($_POST['gia_nhap_mac_dinh'] ?? 0);
  $gia_ban = (float) ($_POST['gia_ban_mac_dinh'] ?? 0);
  $canh_bao = (int) ($_POST['canh_bao_ton'] ?? 10);

  // Xử lý upload hình ảnh
  $hinh_anh = '';
  if (!empty($_FILES['hinh_anh'])) {
    $upload = upload_image($_FILES['hinh_anh'], 'san_pham');
    if ($upload['error'] !== '') {
      $err = $upload['error'];
    } elseif ($upload['success']) {
      $hinh_anh = $upload['filename'];
    }
  }

  if ($err === '' && ($ma === '' || $ten === '' || $dvt === '' || $loai_id <= 0)) {
    $err = 'Vui lòng nhập đầy đủ thông tin (mã, tên, đvt, loại).';
  }

  if ($err === '') {
    try {
      $st = $pdo->prepare("
        INSERT INTO san_pham(ma_san_pham, ten_san_pham, hinh_anh, don_vi_tinh, loai_id, gia_nhap_mac_dinh, gia_ban_mac_dinh, canh_bao_ton, trang_thai)
        VALUES(?,?,?,?,?,?,?,?,1)
      ");
      $st->execute([$ma, $ten, $hinh_anh ?: null, $dvt, $loai_id, $gia_nhap, $gia_ban, $canh_bao]);
      $new_id = (int) $pdo->lastInsertId();
      log_action($pdo, 'Thêm sản phẩm', $new_id, 'Mã: ' . $ma . ' - Tên: ' . $ten);
      flash_set('success', 'Đã thêm sản phẩm.');
      redirect('san_pham/danh_sach.php');
    } catch (PDOException $e) {
      // Xóa file nếu insert thất bại
      if ($hinh_anh)
        delete_image($hinh_anh, 'san_pham');
      $err = 'Không thể thêm sản phẩm (có thể trùng mã sản phẩm).';
    }
  }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-plus-circle"></i> Thêm sản phẩm</h2>
  </div>
  <?php if ($err !== ''): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo e($err); ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <?php echo csrf_input(); ?>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-barcode"></i> Mã sản phẩm</label>
        <input name="ma_san_pham" required placeholder="VD: SP001" value="<?php echo e($ma); ?>">
      </div>
      <div class="form-group">
        <label><i class="fas fa-box"></i> Tên sản phẩm</label>
        <input name="ten_san_pham" required placeholder="Nhập tên sản phẩm" value="<?php echo e($ten); ?>">
      </div>
    </div>

    <div class="form-group">
      <label><i class="fas fa-image"></i> Hình ảnh sản phẩm</label>
      <input type="file" name="hinh_anh" accept="image/*" style="padding: 10px;">
      <small class="muted">Chấp nhận: JPG, PNG, GIF, WebP. Tối đa 5MB.</small>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-ruler"></i> Đơn vị tính</label>
        <input name="don_vi_tinh" required placeholder="VD: cái, hộp, ram" value="<?php echo e($dvt); ?>">
      </div>
      <div class="form-group">
        <label><i class="fas fa-tags"></i> Loại sản phẩm</label>
        <select name="loai_id" required>
          <option value="0">-- Chọn loại --</option>
          <?php foreach ($loai as $l): ?>
            <option value="<?php echo (int) $l['id']; ?>" <?php echo ($loai_id == (int) $l['id']) ? 'selected' : ''; ?>>
              <?php echo e($l['ten_loai']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-download"></i> Giá nhập mặc định</label>
        <input name="gia_nhap_mac_dinh" type="number" min="0" step="0.01" placeholder="0"
          value="<?php echo e((string) $gia_nhap); ?>">
      </div>
      <div class="form-group">
        <label><i class="fas fa-upload"></i> Giá bán mặc định</label>
        <input name="gia_ban_mac_dinh" type="number" min="0" step="0.01" placeholder="0"
          value="<?php echo e((string) $gia_ban); ?>">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-exclamation-circle"></i> Ngưỡng cảnh báo tồn kho</label>
        <input name="canh_bao_ton" type="number" min="0" value="10">
        <small class="muted">Hệ thống sẽ báo đỏ nếu tồn kho thấp hơn hoặc bằng số này.</small>
      </div>
      <div class="form-group"></div>
    </div>

    <div class="actions">
      <button class="btn" type="submit"><i class="fas fa-save"></i> Lưu</button>
      <a class="btn btn-outline" href="<?php echo e(url('san_pham/danh_sach.php')); ?>"><i
          class="fas fa-arrow-left"></i> Quay lại</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>