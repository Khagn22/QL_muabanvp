<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['nhan_vien', 'quan_ly', 'chu']);
$page_title = 'Xem hóa đơn';

$id = require_param_int('id');

$st = $pdo->prepare("
  SELECT hd.*, kh.ho_ten AS ten_khach_hang, kh.dia_chi, kh.dien_thoai,
         nd.ho_ten AS nguoi_lap
  FROM hoa_don hd
  LEFT JOIN khach_hang kh ON kh.id = hd.khach_hang_id
  JOIN nguoi_dung nd ON nd.id = hd.nguoi_lap_id
  WHERE hd.id=?
");
$st->execute([$id]);
$hd = $st->fetch();
if (!$hd) {
  http_response_code(404);
  echo "Không tìm thấy hóa đơn.";
  exit;
}

$st2 = $pdo->prepare("
  SELECT ct.*, sp.ma_san_pham, sp.ten_san_pham, sp.don_vi_tinh, sp.hinh_anh
  FROM hoa_don_ct ct
  JOIN san_pham sp ON sp.id = ct.san_pham_id
  WHERE ct.hoa_don_id=?
  ORDER BY ct.id
");
$st2->execute([$id]);
$items = $st2->fetchAll();

$role = (current_user()['vai_tro'] ?? '');

$tt_labels = [
  'moi_tao' => 'Mới tạo',
  'dang_xu_ly' => 'Đang xử lý',
  'da_giao' => 'Đã giao',
  'hoan_tat' => 'Hoàn tất',
  'da_huy' => 'Đã hủy'
];

$httt_labels = [
  'tien_mat' => 'Tiền mặt',
  'chuyen_khoan' => 'Chuyển khoản',
  'buu_dien' => 'Bưu điện'
];

// Calculate summary totals
$tong_tien_hang_raw = 0;
$tong_chiet_khau = 0;
foreach ($items as $it) {
  $line_raw = (float) $it['so_luong'] * (float) $it['don_gia_ban'];
  $chiet_khau_percent = (float) ($it['chiet_khau'] ?? 0);
  $line_chiet_khau = $line_raw * ($chiet_khau_percent / 100);

  $tong_tien_hang_raw += $line_raw;
  $tong_chiet_khau += $line_chiet_khau;
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-file-invoice-dollar"></i> Hóa đơn #<?php echo e((string) $hd['id']); ?></h2>
    <div class="muted" style="margin-top: 4px;"><i class="fas fa-calendar"></i> Ngày lập:
      <?php echo e(date('d/m/Y H:i', strtotime($hd['ngay_lap']))); ?>
    </div>
  </div>

  <div class="hr"></div>

  <div class="form-row">
    <div>
      <div><i class="fas fa-user"></i> <b>Khách hàng:</b>
        <?php echo e($hd['ten_khach_hang'] ?: ($hd['ten_khach_le'] ?: 'Khách lẻ')); ?>
      </div>
      <div><i class="fas fa-phone"></i> <b>Điện thoại:</b>
        <?php echo e($hd['dien_thoai'] ?: ($hd['sdt_khach_le'] ?: '—')); ?>
      </div>
      <div><i class="fas fa-map-marker-alt"></i> <b>Địa chỉ:</b> <?php echo e($hd['dia_chi'] ?? '—'); ?></div>
    </div>
    <div>
      <div><i class="fas fa-user-edit"></i> <b>Người lập:</b> <?php echo e($hd['nguoi_lap']); ?></div>
      <div><i class="fas fa-credit-card"></i> <b>Thanh toán:</b>
        <?php echo e($httt_labels[$hd['hinh_thuc_thanh_toan']] ?? $hd['hinh_thuc_thanh_toan']); ?></div>
      <div>
        <i class="fas fa-info-circle"></i> <b>Trạng thái:</b>
        <?php
        $tt = $hd['trang_thai'];
        $badge = 'badge-info';
        if ($tt === 'hoan_tat' || $tt === 'da_giao')
          $badge = 'badge-ok';
        elseif ($tt === 'da_huy')
          $badge = 'badge-danger';
        ?>
        <span class="badge <?php echo $badge; ?>"><?php echo e($tt_labels[$tt] ?? $tt); ?></span>
      </div>
    </div>
  </div>

  <div class="hr"></div>

  <div class="form-row">
    <div>
      <div><i class="fas fa-receipt"></i> <b>Tiền hàng:</b> <?php echo e(money($tong_tien_hang_raw)); ?></div>
      <div style="color: var(--danger);"><i class="fas fa-hand-holding-usd"></i> <b>Tổng giảm giá:</b>
        -<?php echo e(money($tong_chiet_khau)); ?></div>
      <div style="font-weight: 500;"><i class="fas fa-receipt"></i> <b>Tổng trước thuế (sau giảm):</b>
        <?php echo e(money($hd['tong_truoc_thue'])); ?></div>
      <div><i class="fas fa-percent"></i> <b>VAT (%):</b> <?php echo e((string) $hd['thue_vat']); ?>%
        (<?php echo e(money($hd['tien_thue'])); ?>)</div>
    </div>
    <div>
      <div style="font-size: 20px; color: var(--success); font-weight: 700;"><i class="fas fa-coins"></i> <b>TỔNG THANH
          TOÁN:</b>
        <?php echo e(money($hd['tong_sau_thue'])); ?> đ</div>
      <?php if (!empty($hd['ghi_chu'])): ?>
        <div style="margin-top: 8px;"><i class="fas fa-sticky-note"></i> <b>Ghi chú:</b> <?php echo e($hd['ghi_chu']); ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="actions" style="margin-top:16px; flex-wrap: wrap;">
    <a class="btn btn-outline" href="<?php echo e(url('ban_hang/danh_sach.php')); ?>"><i class="fas fa-arrow-left"></i>
      Quay lại</a>

    <!-- In và Xuất Excel -->
    <a class="btn" href="<?php echo e(url('ban_hang/in_hoa_don.php?id=' . (int) $hd['id'])); ?>" target="_blank">
      <i class="fas fa-print"></i> In hóa đơn
    </a>
    <a class="btn btn-outline" href="<?php echo e(url('ban_hang/xuat_excel.php?id=' . (int) $hd['id'])); ?>">
      <i class="fas fa-file-excel"></i> Xuất Excel
    </a>

    <?php if (!in_array($hd['trang_thai'], ['da_huy', 'hoan_tat'], true) || in_array($role, ['quan_ly', 'chu'], true)): ?>
      <a class="btn btn-outline" href="<?php echo e(url('ban_hang/cap_nhat_trang_thai.php?id=' . (int) $hd['id'])); ?>">
        <i class="fas fa-sync"></i> Cập nhật trạng thái
      </a>
    <?php endif; ?>
    <?php if (!in_array($hd['trang_thai'], ['da_huy', 'hoan_tat'], true)): ?>
      <a class="btn btn-outline" href="<?php echo e(url('ban_hang/sua_hoa_don.php?id=' . (int) $hd['id'])); ?>">
        <i class="fas fa-edit"></i> Sửa hóa đơn
      </a>
    <?php endif; ?>
    <?php if (!in_array($hd['trang_thai'], ['da_huy', 'hoan_tat'], true)): ?>
      <a class="btn btn-danger" href="<?php echo e(url('ban_hang/huy_hoa_don.php?id=' . (int) $hd['id'])); ?>"
        onclick="return confirm('Hủy hóa đơn này?');">
        <i class="fas fa-times"></i> Hủy hóa đơn
      </a>
    <?php endif; ?>
  </div>
</div>

<div style="overflow-x: auto;">
  <table class="table" style="min-width: 800px;">
    <thead>
      <tr>
        <th style="width:60px;">Hình</th>
        <th><i class="fas fa-box"></i> Sản phẩm</th>
        <th>ĐVT</th>
        <th><i class="fas fa-sort-numeric-up"></i> Số lượng</th>
        <th><i class="fas fa-tag"></i> Đơn giá</th>
        <th style="width:15%; color: var(--primary);"><i class="fas fa-percent"></i> Khuyến mãi (%)</th>
        <th><i class="fas fa-calculator"></i> Thành tiền</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td>
            <div
              style="width: 50px; height: 50px; background: #eee; border-radius: 4px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
              <?php if ($it['hinh_anh']): ?>
                <img src="<?php echo product_image_url($it['hinh_anh']); ?>"
                  style="width:100%; height:100%; object-fit:cover;">
              <?php else: ?>
                <i class="fas fa-image" style="color: #ccc;"></i>
              <?php endif; ?>
            </div>
          </td>
          <td><code><?php echo e($it['ma_san_pham']); ?></code> - <strong><?php echo e($it['ten_san_pham']); ?></strong>
          </td>
          <td><?php echo e($it['don_vi_tinh']); ?></td>
          <td><span class="badge badge-info"><?php echo e((string) $it['so_luong']); ?></span></td>
          <td><?php echo e(money($it['don_gia_ban'])); ?></td>
          <td><b style="color: var(--primary);"><?php echo (float) ($it['chiet_khau'] ?? 0); ?>%</b></td>
          <td><strong><?php echo e(money($it['thanh_tien'])); ?></strong></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>