<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role(['quan_ly', 'chu']);
$page_title = 'Sửa sản phẩm';

$id = require_param_int('id');

$st = $pdo->prepare("SELECT * FROM san_pham WHERE id=?");
$st->execute([$id]);
$row = $st->fetch();
if (!$row) {
  http_response_code(404);
  echo "Không tìm thấy sản phẩm.";
  exit;
}

$loai = $pdo->query("SELECT id, ten_loai FROM loai_san_pham ORDER BY ten_loai")->fetchAll();

$err = '';

$ma = (string) $row['ma_san_pham'];
$ten = (string) $row['ten_san_pham'];
$hinh_anh = $row['hinh_anh'] ?? '';
$dvt = (string) $row['don_vi_tinh'];
$loai_id = (int) $row['loai_id'];
$gia_nhap = (float) $row['gia_nhap_mac_dinh'];
$gia_ban = (float) $row['gia_ban_mac_dinh'];
$trang_thai = (int) $row['trang_thai'];

if (is_post()) {
  csrf_validate();

  $ma = post_str('ma_san_pham');
  $ten = post_str('ten_san_pham');
  $dvt = post_str('don_vi_tinh');
  $loai_id = (int) ($_POST['loai_id'] ?? 0);
  $gia_nhap = (float) ($_POST['gia_nhap_mac_dinh'] ?? 0);
  $gia_ban = (float) ($_POST['gia_ban_mac_dinh'] ?? 0);
  $canh_bao = (int) ($_POST['canh_bao_ton'] ?? 10);
  $trang_thai = (int) ($_POST['trang_thai'] ?? 1);
  $xoa_hinh = isset($_POST['xoa_hinh']) && $_POST['xoa_hinh'] === '1';

  // Xử lý upload hình mới
  $new_image = '';
  if (!empty($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] !== UPLOAD_ERR_NO_FILE) {
    $upload = upload_image($_FILES['hinh_anh'], 'san_pham');
    if ($upload['error'] !== '') {
      $err = $upload['error'];
    } elseif ($upload['success']) {
      $new_image = $upload['filename'];
    }
  }

  // Xử lý xóa hình
  if ($xoa_hinh && $hinh_anh && !$new_image) {
    delete_image($hinh_anh, 'san_pham');
    $hinh_anh = '';
  }

  // Nếu có hình mới, xóa hình cũ và cập nhật
  if ($new_image) {
    if ($hinh_anh)
      delete_image($hinh_anh, 'san_pham');
    $hinh_anh = $new_image;
  }

  if ($err === '' && ($ma === '' || $ten === '' || $dvt === '' || $loai_id <= 0)) {
    $err = 'Vui lòng nhập đầy đủ thông tin.';
  }

  if ($err === '') {
    try {
      $st = $pdo->prepare("
        UPDATE san_pham
        SET ma_san_pham=?, ten_san_pham=?, hinh_anh=?, don_vi_tinh=?, loai_id=?, gia_nhap_mac_dinh=?, gia_ban_mac_dinh=?, canh_bao_ton=?, trang_thai=?
        WHERE id=?
      ");
      $st->execute([$ma, $ten, $hinh_anh ?: null, $dvt, $loai_id, $gia_nhap, $gia_ban, $canh_bao, $trang_thai, $id]);
      log_action($pdo, 'Cập nhật sản phẩm', $id, 'Mã: ' . $ma . ' - Tên: ' . $ten);
      flash_set('success', 'Đã cập nhật sản phẩm.');
      redirect('san_pham/danh_sach.php');
    } catch (PDOException $e) {
      $err = 'Không thể cập nhật (có thể trùng mã sản phẩm).';
    }
  }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-edit"></i> Sửa sản phẩm</h2>
  </div>
  <?php if ($err !== ''): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo e($err); ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <?php echo csrf_input(); ?>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-barcode"></i> Mã sản phẩm</label>
        <input name="ma_san_pham" required value="<?php echo e($ma); ?>">
      </div>
      <div class="form-group">
        <label><i class="fas fa-box"></i> Tên sản phẩm</label>
        <input name="ten_san_pham" required value="<?php echo e($ten); ?>">
      </div>
    </div>

    <div class="form-group">
      <label><i class="fas fa-image"></i> Hình ảnh sản phẩm</label>
      <?php if ($hinh_anh): ?>
        <div style="margin-bottom: 12px;">
          <img src="<?php echo e(product_image_url($hinh_anh)); ?>" alt="Ảnh sản phẩm"
            style="max-width: 150px; max-height: 150px; border-radius: 8px; border: 1px solid var(--border);">
          <div style="margin-top: 8px;">
            <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">
              <input type="checkbox" name="xoa_hinh" value="1">
              <span class="text-danger">Xóa hình ảnh hiện tại</span>
            </label>
          </div>
        </div>
      <?php endif; ?>
      <input type="file" name="hinh_anh" accept="image/*" style="padding: 10px;">
      <small class="muted">Chấp nhận: JPG, PNG, GIF, WebP. Tối đa 5MB.
        <?php echo $hinh_anh ? 'Chọn file mới để thay thế.' : ''; ?></small>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-ruler"></i> Đơn vị tính</label>
        <input name="don_vi_tinh" required value="<?php echo e($dvt); ?>">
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
        <input name="gia_nhap_mac_dinh" type="number" min="0" step="0.01" value="<?php echo e((string) $gia_nhap); ?>">
      </div>
      <div class="form-group">
        <label><i class="fas fa-upload"></i> Giá bán mặc định</label>
        <input name="gia_ban_mac_dinh" type="number" min="0" step="0.01" value="<?php echo e((string) $gia_ban); ?>">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-exclamation-circle"></i> Ngưỡng cảnh báo tồn kho</label>
        <input name="canh_bao_ton" type="number" min="0" value="<?php echo e((string) ($row['canh_bao_ton'] ?? 10)); ?>">
        <small class="muted">Hệ thống sẽ báo đỏ trong báo cáo nếu tồn kho thấp hơn số này.</small>
      </div>
      <div class="form-group">
        <label><i class="fas fa-toggle-on"></i> Trạng thái</label>
        <select name="trang_thai">
          <option value="1" <?php echo $trang_thai === 1 ? 'selected' : ''; ?>>Hoạt động</option>
          <option value="0" <?php echo $trang_thai === 0 ? 'selected' : ''; ?>>Ngừng</option>
        </select>
      </div>
    </div>

    <div class="actions">
      <button class="btn" type="submit"><i class="fas fa-save"></i> Lưu</button>
      <a class="btn btn-outline" href="<?php echo e(url('san_pham/danh_sach.php')); ?>"><i
          class="fas fa-arrow-left"></i> Quay lại</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>