<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role(['nhan_vien', 'quan_ly', 'chu']);
$page_title = 'Sửa hóa đơn';

$id = require_param_int('id');

$st = $pdo->prepare("SELECT * FROM hoa_don WHERE id=?");
$st->execute([$id]);
$hd = $st->fetch();
if (!$hd) {
  http_response_code(404);
  echo "Không tìm thấy hóa đơn.";
  exit;
}

if ($hd['trang_thai'] === 'da_huy') {
  flash_set('danger', 'Hóa đơn đã hủy, không thể sửa.');
  redirect('ban_hang/xem_hoa_don.php?id=' . $id);
}

if ($hd['trang_thai'] === 'hoan_tat') {
  flash_set('danger', 'Hóa đơn đã hoàn tất, không thể sửa.');
  redirect('ban_hang/xem_hoa_don.php?id=' . $id);
}

$st2 = $pdo->prepare("SELECT * FROM hoa_don_ct WHERE hoa_don_id=? ORDER BY id");
$st2->execute([$id]);
$old_items = $st2->fetchAll();

$kh_list = $pdo->query("SELECT id, ho_ten, dien_thoai FROM khach_hang ORDER BY ho_ten")->fetchAll();
$sp_list = $pdo->query("SELECT id, ma_san_pham, ten_san_pham, gia_ban_mac_dinh, hinh_anh FROM san_pham WHERE trang_thai=1 ORDER BY ten_san_pham")->fetchAll();

function ton_kho(PDO $pdo, int $sp_id): int
{
  $st = $pdo->prepare("
    SELECT
      (SELECT COALESCE(SUM(pnct.so_luong),0)
       FROM phieu_nhap_ct pnct
       JOIN phieu_nhap pn ON pn.id = pnct.phieu_nhap_id
       WHERE pnct.san_pham_id = ? AND pn.trang_thai <> 'da_huy')
      -
      (SELECT COALESCE(SUM(hdct.so_luong),0)
       FROM hoa_don_ct hdct
       JOIN hoa_don hd ON hd.id = hdct.hoa_don_id
       WHERE hdct.san_pham_id = ? AND hd.trang_thai <> 'da_huy')
      AS ton
  ");
  $st->execute([$sp_id, $sp_id]);
  return (int) $st->fetchColumn();
}

$err = '';

$khach_hang_id = (int) ($hd['khach_hang_id'] ?? 0);
$hinh_thuc_thanh_toan = (string) $hd['hinh_thuc_thanh_toan'];
$thue_vat = (int) $hd['thue_vat'];
$ghi_chu = (string) ($hd['ghi_chu'] ?? '');
$ten_khach_le = (string) ($hd['ten_khach_le'] ?? '');
$sdt_khach_le = (string) ($hd['sdt_khach_le'] ?? '');

if (is_post()) {
  csrf_validate();

  $khach_hang_id = (int) ($_POST['khach_hang_id'] ?? 0);
  $hinh_thuc_thanh_toan = post_str('hinh_thuc_thanh_toan', 'tien_mat');
  $thue_vat = (int) ($_POST['thue_vat'] ?? 10);
  $ghi_chu = post_str('ghi_chu');
  $ten_khach_le = post_str('ten_khach_le');
  $sdt_khach_le = post_str('sdt_khach_le');

  $allowed_pay = ['tien_mat', 'chuyen_khoan', 'buu_dien'];
  if (!in_array($hinh_thuc_thanh_toan, $allowed_pay, true)) {
    $err = 'Hình thức thanh toán không hợp lệ.';
  }

  if ($err === '' && ($thue_vat < 5 || $thue_vat > 20)) {
    $err = 'Thuế VAT chỉ được từ 5% đến 20%.';
  }

  $sp_ids = $_POST['san_pham_id'] ?? [];
  $so_luong = $_POST['so_luong'] ?? [];
  $don_gia = $_POST['don_gia'] ?? [];
  $chiet_khau_post = $_POST['chiet_khau'] ?? [];

  $items = [];
  $tong_truoc_thue = 0.0;

  for ($i = 0; $i < count($sp_ids); $i++) {
    $sid = (int) $sp_ids[$i];
    $qty = (int) ($so_luong[$i] ?? 0);
    $price = (float) ($don_gia[$i] ?? 0);
    $discount = (float) ($chiet_khau_post[$i] ?? 0);

    if ($sid <= 0)
      continue;
    if ($qty <= 0)
      continue;

    $chk = $pdo->prepare("SELECT id FROM san_pham WHERE id=? AND trang_thai=1");
    $chk->execute([$sid]);
    if (!$chk->fetchColumn()) {
      $err = 'Có sản phẩm không hợp lệ. Vui lòng kiểm tra lại.';
      break;
    }

    $line = ($qty * $price) * (1 - $discount / 100.0);
    $items[] = [
      'san_pham_id' => $sid,
      'so_luong' => $qty,
      'don_gia_ban' => $price,
      'chiet_khau' => $discount,
      'thanh_tien' => $line
    ];
    $tong_truoc_thue += $line;
  }

  if ($err === '' && count($items) === 0) {
    $err = 'Vui lòng thêm ít nhất 1 dòng hàng (sản phẩm + số lượng).';
  }

  // Lấy số lượng cũ theo sản phẩm của hóa đơn này
  $oldQty = [];
  foreach ($old_items as $it) {
    $sid = (int) $it['san_pham_id'];
    $oldQty[$sid] = ($oldQty[$sid] ?? 0) + (int) $it['so_luong'];
  }

  // Kiểm tra tồn kho
  if ($err === '') {
    $sumQty = [];
    foreach ($items as $it) {
      $sid = (int) $it['san_pham_id'];
      $sumQty[$sid] = ($sumQty[$sid] ?? 0) + (int) $it['so_luong'];
    }
    foreach ($sumQty as $sid => $qtyTotal) {
      $ton = ton_kho($pdo, (int) $sid);
      $available = $ton + (int) ($oldQty[$sid] ?? 0);
      if ($qtyTotal > $available) {
        $err = "Không đủ tồn kho cho sản phẩm ID {$sid}. Tồn hiện tại: {$ton}, số lượng cũ: " . ($oldQty[$sid] ?? 0) . ", có thể bán tối đa: {$available}, cần bán: {$qtyTotal}.";
        break;
      }
    }
  }

  if ($err === '') {
    $tien_thue = $tong_truoc_thue * $thue_vat / 100.0;
    $tong_sau_thue = $tong_truoc_thue + $tien_thue;

    try {
      $pdo->beginTransaction();

      $stU = $pdo->prepare("
        UPDATE hoa_don
        SET khach_hang_id=?, ten_khach_le=?, sdt_khach_le=?, hinh_thuc_thanh_toan=?, thue_vat=?,
            tong_truoc_thue=?, tien_thue=?, tong_sau_thue=?, ghi_chu=?
        WHERE id=?
      ");
      $stU->execute([
        $khach_hang_id > 0 ? $khach_hang_id : null,
        $khach_hang_id > 0 ? null : ($ten_khach_le !== '' ? $ten_khach_le : null),
        $khach_hang_id > 0 ? null : ($sdt_khach_le !== '' ? $sdt_khach_le : null),
        $hinh_thuc_thanh_toan,
        $thue_vat,
        $tong_truoc_thue,
        $tien_thue,
        $tong_sau_thue,
        $ghi_chu !== '' ? $ghi_chu : null,
        $id
      ]);

      $pdo->prepare("DELETE FROM hoa_don_ct WHERE hoa_don_id=?")->execute([$id]);

      $stI = $pdo->prepare("
        INSERT INTO hoa_don_ct(hoa_don_id, san_pham_id, so_luong, don_gia_ban, chiet_khau, thanh_tien)
        VALUES (?,?,?,?,?,?)
      ");
      foreach ($items as $it) {
        $stI->execute([$id, $it['san_pham_id'], $it['so_luong'], $it['don_gia_ban'], $it['chiet_khau'], $it['thanh_tien']]);
      }

      $pdo->commit();

      log_action($pdo, 'Sửa hóa đơn', $id, 'Tổng mới: ' . money($tong_sau_thue));

      flash_set('success', 'Đã cập nhật hóa đơn.');
      redirect('ban_hang/xem_hoa_don.php?id=' . $id);
    } catch (Throwable $e) {
      if ($pdo->inTransaction())
        $pdo->rollBack();
      $err = 'Lỗi khi cập nhật hóa đơn.';
    }
  }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-edit"></i> Sửa hóa đơn #<?php echo e((string) $id); ?></h2>
  </div>
  <div class="muted" style="margin-top: 4px;"><i class="fas fa-info-circle"></i> Ngày lập không thay đổi. Hệ thống tính lại tổng tiền khi lưu.</div>
  <?php if ($err !== ''): ?>
    <div class="alert alert-danger" style="margin-top: 12px;"><i class="fas fa-exclamation-circle"></i>
      <?php echo e($err); ?></div>
  <?php endif; ?>

  <form method="post">
    <?php echo csrf_input(); ?>

    <div class="form-row" style="margin-top: 16px;">
      <div class="form-group">
        <label><i class="fas fa-user"></i> Khách hàng (tùy chọn)</label>
        <select name="khach_hang_id">
          <option value="0">-- Khách lẻ / không chọn --</option>
          <?php foreach ($kh_list as $kh): ?>
            <?php $text = $kh['ho_ten'] . ($kh['dien_thoai'] ? ' - ' . $kh['dien_thoai'] : ''); ?>
            <option value="<?php echo (int) $kh['id']; ?>" <?php echo ($khach_hang_id == (int) $kh['id']) ? 'selected' : ''; ?>>
              <?php echo e($text); ?>
            </option>
          <?php endforeach; ?>
        </select>
        <div id="khach_le_info" style="margin-top: 12px; <?php echo $khach_hang_id > 0 ? 'display:none;' : ''; ?>">
          <div class="form-row">
            <div class="form-group">
              <label><i class="fas fa-user-tag"></i> Tên khách lẻ</label>
              <input name="ten_khach_le" placeholder="Nhập tên khách lẻ" value="<?php echo e($ten_khach_le); ?>">
            </div>
            <div class="form-group">
              <label><i class="fas fa-phone-alt"></i> SĐT khách lẻ</label>
              <input name="sdt_khach_le" placeholder="Nhập SĐT khách lẻ" value="<?php echo e($sdt_khach_le); ?>">
            </div>
          </div>
        </div>
      </div>

      <div class="form-group">
        <label><i class="fas fa-credit-card"></i> Hình thức thanh toán</label>
        <select name="hinh_thuc_thanh_toan">
          <option value="tien_mat" <?php echo $hinh_thuc_thanh_toan === 'tien_mat' ? 'selected' : ''; ?>>Tiền mặt</option>
          <option value="chuyen_khoan" <?php echo $hinh_thuc_thanh_toan === 'chuyen_khoan' ? 'selected' : ''; ?>>Chuyển khoản</option>
          <option value="buu_dien" <?php echo $hinh_thuc_thanh_toan === 'buu_dien' ? 'selected' : ''; ?>>Bưu điện</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-percent"></i> Thuế VAT (%)</label>
        <select id="thue_vat" name="thue_vat">
          <?php foreach ([5, 10, 20] as $v): ?>
            <option value="<?php echo $v; ?>" <?php echo ($thue_vat === $v) ? 'selected' : ''; ?>><?php echo $v; ?>%</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label><i class="fas fa-sticky-note"></i> Ghi chú</label>
        <input name="ghi_chu" value="<?php echo e($ghi_chu); ?>">
      </div>
    </div>

    <div class="card" style="margin-top:12px;">
      <div class="actions" style="justify-content:space-between;">
        <h3><i class="fas fa-shopping-cart"></i> Chi tiết hàng bán</h3>
        <button id="add_item_btn" class="btn btn-outline"><i class="fas fa-plus"></i> Thêm dòng</button>
      </div>

      <div style="overflow-x: auto;">
        <table id="items_table" class="table" style="margin-top:10px; min-width: 900px;">
          <thead>
            <tr>
              <th style="width:70px;">Hình</th>
              <th style="width:30%;"><i class="fas fa-box"></i> Sản phẩm</th>
              <th style="width:10%;"><i class="fas fa-sort-numeric-up"></i> Số lượng</th>
              <th style="width:15%;"><i class="fas fa-tag"></i> Đơn giá bán</th>
              <th style="width:15%; color: var(--primary);"><i class="fas fa-percent"></i> Khuyến mãi (%)</th>
              <th style="width:15%;"><i class="fas fa-calculator"></i> Thành tiền</th>
              <th style="width:5%;">Xóa</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($old_items)): ?>
              <tr>
                <td>
                  <div class="row-sp-img" style="width: 50px; height: 50px; background: #eee; border-radius: 4px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-image" style="color: #ccc;"></i>
                  </div>
                </td>
                <td>
                  <select class="sp_select" name="san_pham_id[]">
                    <option value="0">-- Chọn sản phẩm --</option>
                    <?php foreach ($sp_list as $p): ?>
                      <option value="<?php echo (int) $p['id']; ?>" 
                              data-gia="<?php echo (float) $p['gia_ban_mac_dinh']; ?>"
                              data-img="<?php echo e($p['hinh_anh'] ? product_image_url($p['hinh_anh']) : ''); ?>">
                        <?php echo e($p['ma_san_pham'] . ' - ' . $p['ten_san_pham']); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </td>
                <td><input name="so_luong[]" type="number" min="0" step="1" value="1"></td>
                <td><input name="don_gia[]" type="number" min="0" step="0.01" value="0"></td>
                <td><input name="chiet_khau[]" type="number" min="0" max="100" step="0.1" value="0" style="border: 1px solid var(--primary-light);"></td>
                <td class="line_total">0</td>
                <td><a href="#" class="btn btn-small btn-danger remove_row_btn"><i class="fas fa-times"></i></a></td>
              </tr>
            <?php else: ?>
              <?php foreach ($old_items as $it): ?>
                <tr>
                  <td>
                    <div class="row-sp-img" style="width: 50px; height: 50px; background: #eee; border-radius: 4px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                      <?php if (!empty($it['hinh_anh'])): ?>
                        <img src="<?php echo product_image_url($it['hinh_anh']); ?>" style="width:100%; height:100%; object-fit:cover;">
                      <?php else: ?>
                        <i class="fas fa-image" style="color: #ccc;"></i>
                      <?php endif; ?>
                    </div>
                  </td>
                  <td>
                    <select class="sp_select" name="san_pham_id[]">
                      <option value="0">-- Chọn sản phẩm --</option>
                      <?php foreach ($sp_list as $p): ?>
                        <?php $sel = ((int) $p['id'] === (int) $it['san_pham_id']) ? 'selected' : ''; ?>
                        <option value="<?php echo (int) $p['id']; ?>" 
                                data-gia="<?php echo (float) $p['gia_ban_mac_dinh']; ?>"
                                data-img="<?php echo e($p['hinh_anh'] ? product_image_url($p['hinh_anh']) : ''); ?>"
                          <?php echo $sel; ?>>
                          <?php echo e($p['ma_san_pham'] . ' - ' . $p['ten_san_pham']); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </td>
                  <td><input name="so_luong[]" type="number" min="0" step="1" value="<?php echo e((string) $it['so_luong']); ?>"></td>
                  <td><input name="don_gia[]" type="number" min="0" step="0.01" value="<?php echo e((string) $it['don_gia_ban']); ?>"></td>
                  <td><input name="chiet_khau[]" type="number" min="0" max="100" step="0.1" value="<?php echo e((string) ($it['chiet_khau'] ?? 0)); ?>" style="border: 1px solid var(--primary-light);"></td>
                  <td class="line_total">0</td>
                  <td><a href="#" class="btn btn-small btn-danger remove_row_btn"><i class="fas fa-times"></i></a></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <template id="item_row_tpl">
        <tr>
          <td>
            <div class="row-sp-img" style="width: 50px; height: 50px; background: #eee; border-radius: 4px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
              <i class="fas fa-image" style="color: #ccc;"></i>
            </div>
          </td>
          <td>
            <select class="sp_select" name="san_pham_id[]">
              <option value="0">-- Chọn sản phẩm --</option>
              <?php foreach ($sp_list as $p): ?>
                <option value="<?php echo (int) $p['id']; ?>" 
                        data-gia="<?php echo (float) $p['gia_ban_mac_dinh']; ?>"
                        data-img="<?php echo e($p['hinh_anh'] ? product_image_url($p['hinh_anh']) : ''); ?>">
                  <?php echo e($p['ma_san_pham'] . ' - ' . $p['ten_san_pham']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </td>
          <td><input name="so_luong[]" type="number" min="0" step="1" value="1"></td>
          <td><input name="don_gia[]" type="number" min="0" step="0.01" value="0"></td>
          <td><input name="chiet_khau[]" type="number" min="0" max="100" step="0.1" value="0" style="border: 1px solid var(--primary-light);"></td>
          <td class="line_total">0</td>
          <td><a href="#" class="btn btn-small btn-danger remove_row_btn"><i class="fas fa-times"></i></a></td>
        </tr>
      </template>

      <div class="hr"></div>
      <div style="display:flex; justify-content:flex-end; gap:24px; font-size:16px; flex-wrap:wrap; padding: 10px 0;">
        <div><i class="fas fa-receipt"></i> <b>Tiền hàng:</b> <span id="tong_tien_hang">0</span></div>
        <div style="color: var(--danger);"><i class="fas fa-hand-holding-usd"></i> <b>Tổng giảm giá:</b> <span id="tong_giam_gia">0</span></div>
        <div><i class="fas fa-receipt"></i> <b>Sau giảm giá:</b> <span id="tong_truoc_thue">0</span></div>
        <div><i class="fas fa-percent"></i> <b>Thuế VAT:</b> <span id="tien_thue">0</span></div>
        <div style="font-size: 20px;"><i class="fas fa-coins"></i> <b>TỔNG CỘNG:</b> <span id="tong_sau_thue"
            style="color: var(--success); font-weight: 700;">0</span></div>
      </div>
    </div>

    <div class="actions">
      <button class="btn" type="submit"><i class="fas fa-save"></i> Lưu bản ghi</button>
      <a class="btn btn-outline" href="<?php echo e(url('ban_hang/xem_hoa_don.php?id=' . (int) $id)); ?>"><i class="fas fa-arrow-left"></i> Quay lại</a>
    </div>
  </form>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const tableBody = document.querySelector('#items_table tbody');
    const addBtn = document.getElementById('add_item_btn');
    const rowTpl = document.getElementById('item_row_tpl').innerHTML;

    function formatMoney(amount) {
      return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount);
    }

    function calculateTotal() {
      let totalRaw = 0;
      let totalDiscount = 0;
      let subtotal = 0;

      tableBody.querySelectorAll('tr').forEach(row => {
        const qty = parseFloat(row.querySelector('input[name="so_luong[]"]').value) || 0;
        const price = parseFloat(row.querySelector('input[name="don_gia[]"]').value) || 0;
        const discountPercent = parseFloat(row.querySelector('input[name="chiet_khau[]"]').value) || 0;

        const lineRaw = qty * price;
        const lineDiscount = lineRaw * (discountPercent / 100);
        const lineTotal = lineRaw - lineDiscount;

        row.querySelector('.line_total').textContent = formatMoney(lineTotal);
        
        totalRaw += lineRaw;
        totalDiscount += lineDiscount;
        subtotal += lineTotal;
      });

      const vatPercent = parseInt(document.getElementById('thue_vat').value) || 0;
      const vatAmount = subtotal * (vatPercent / 100);
      const grandTotal = subtotal + vatAmount;

      document.getElementById('tong_tien_hang').textContent = formatMoney(totalRaw);
      document.getElementById('tong_giam_gia').textContent = '-' + formatMoney(totalDiscount);
      document.getElementById('tong_truoc_thue').textContent = formatMoney(subtotal);
      document.getElementById('tien_thue').textContent = formatMoney(vatAmount);
      document.getElementById('tong_sau_thue').textContent = formatMoney(grandTotal);
    }

    function handleImagePreview(row) {
      const select = row.querySelector('.sp_select');
      const imgDiv = row.querySelector('.row-sp-img');
      const opt = select.options[select.selectedIndex];
      const imgUrl = opt.dataset.img || '';

      if (imgUrl) {
        imgDiv.innerHTML = `<img src="${imgUrl}" style="width:100%; height:100%; object-fit:cover;">`;
      } else {
        imgDiv.innerHTML = '<i class="fas fa-image" style="color: #ccc;"></i>';
      }
    }

    addBtn.addEventListener('click', (e) => {
      e.preventDefault();
      const newRow = document.createElement('tr');
      newRow.innerHTML = rowTpl;
      tableBody.appendChild(newRow);
      calculateTotal();
    });

    tableBody.addEventListener('click', (e) => {
      if (e.target.closest('.remove_row_btn')) {
        e.preventDefault();
        if (tableBody.querySelectorAll('tr').length > 1) {
          e.target.closest('tr').remove();
          calculateTotal();
        } else {
          alert('Hóa đơn phải có ít nhất 1 dòng hàng.');
        }
      }
    });

    tableBody.addEventListener('input', (e) => {
      if (e.target.name === 'so_luong[]' || e.target.name === 'don_gia[]' || e.target.name === 'chiet_khau[]') {
        calculateTotal();
      }
    });

    tableBody.addEventListener('change', (e) => {
      if (e.target.classList.contains('sp_select')) {
        const row = e.target.closest('tr');
        const opt = e.target.options[e.target.selectedIndex];
        const gia = parseFloat(opt.dataset.gia) || 0;
        row.querySelector('input[name="don_gia[]"]').value = gia;
        handleImagePreview(row);
        calculateTotal();
      }
    });

    document.getElementById('thue_vat').addEventListener('change', calculateTotal);

    // Initial run
    tableBody.querySelectorAll('tr').forEach(row => {
      handleImagePreview(row);
    });
    calculateTotal();
  });

  // Toggle guest info
  const khSelect = document.querySelector('select[name="khach_hang_id"]');
  const guestInfo = document.getElementById('khach_le_info');
  if (khSelect && guestInfo) {
    khSelect.addEventListener('change', function () {
      guestInfo.style.display = (this.value == '0') ? 'block' : 'none';
    });
  }
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>