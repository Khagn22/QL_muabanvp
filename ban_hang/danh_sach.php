<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['nhan_vien', 'quan_ly', 'chu']);
$page_title = 'Hóa đơn';

$q = get_str('q', '');
$tu_ngay = get_str('tu_ngay', '');
$den_ngay = get_str('den_ngay', '');
$trang_thai = get_str('trang_thai', '');

$sql = "
  SELECT hd.*, kh.ho_ten AS ten_khach_hang, nd.ho_ten AS nguoi_lap
  FROM hoa_don hd
  LEFT JOIN khach_hang kh ON kh.id = hd.khach_hang_id
  JOIN nguoi_dung nd ON nd.id = hd.nguoi_lap_id
  WHERE 1=1
";
$params = [];

if ($q !== '') {
  if (ctype_digit($q)) {
    $sql .= " AND hd.id = ? ";
    $params[] = (int) $q;
  } else {
    $sql .= " AND kh.ho_ten LIKE ? ";
    $params[] = "%{$q}%";
  }
}

if ($tu_ngay !== '') {
  $sql .= " AND hd.ngay_lap >= ? ";
  $params[] = $tu_ngay . " 00:00:00";
}
if ($den_ngay !== '') {
  $sql .= " AND hd.ngay_lap <= ? ";
  $params[] = $den_ngay . " 23:59:59";
}
if ($trang_thai !== '') {
  $sql .= " AND hd.trang_thai = ? ";
  $params[] = $trang_thai;
}

$sql .= " ORDER BY hd.id DESC";

$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

$role = (current_user()['vai_tro'] ?? '');

// Map trạng thái sang tiếng Việt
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

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-file-invoice-dollar"></i> Danh sách hóa đơn</h2>
  </div>
  <div class="actions" style="margin-top: 16px;">
    <form method="get" style="display:flex; gap:8px; align-items:flex-end; flex-wrap:wrap;">
      <div>
        <label style="margin:0 0 4px;"><i class="fas fa-search"></i> Từ khóa</label>
        <input name="q" placeholder="Số HĐ hoặc tên KH" value="<?php echo e($q); ?>" style="width:200px;">
      </div>
      <div>
        <label style="margin:0 0 4px;"><i class="fas fa-calendar"></i> Từ ngày</label>
        <input type="date" name="tu_ngay" value="<?php echo e($tu_ngay); ?>" style="width:160px;">
      </div>
      <div>
        <label style="margin:0 0 4px;"><i class="fas fa-calendar"></i> Đến ngày</label>
        <input type="date" name="den_ngay" value="<?php echo e($den_ngay); ?>" style="width:160px;">
      </div>
      <div>
        <label style="margin:0 0 4px;"><i class="fas fa-filter"></i> Trạng thái</label>
        <select name="trang_thai" style="width:160px;">
          <option value="">-- Tất cả --</option>
          <?php
          foreach ($tt_labels as $k => $v) {
            $sel = ($trang_thai === $k) ? 'selected' : '';
            echo "<option value=\"" . e($k) . "\" $sel>" . e($v) . "</option>";
          }
          ?>
        </select>
      </div>
      <div>
        <button class="btn btn-outline" type="submit"><i class="fas fa-search"></i> Lọc</button>
      </div>
    </form>

    <a class="btn" href="<?php echo e(url('ban_hang/tao_hoa_don.php')); ?>"><i class="fas fa-plus"></i> Tạo hóa đơn</a>
  </div>
</div>

<table class="table">
  <thead>
    <tr>
      <th style="width: 80px;">Số HĐ</th>
      <th style="width: 150px;">Ngày lập</th>
      <th style="width: 200px;">Khách hàng</th>
      <th style="width: 150px;">Người lập</th>
      <th style="width: 150px; text-align: right;">Tổng thanh toán</th>
      <th style="width: 130px;">Thanh toán</th>
      <th style="width: 120px;">Trạng thái</th>
      <th style="width: 120px; text-align: center;">Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><code>#<?php echo e((string) $r['id']); ?></code></td>
        <td>
          <span style="font-size: 14px;"><?php echo e(date('d/m/Y', strtotime($r['ngay_lap']))); ?></span><br>
          <small class="muted"><?php echo e(date('H:i', strtotime($r['ngay_lap']))); ?></small>
        </td>
        <td style="font-weight: 500;"><?php echo e($r['ten_khach_hang'] ?? 'Khách lẻ'); ?></td>
        <td><small class="muted">@</small><?php echo e($r['nguoi_lap']); ?></td>
        <td style="text-align: right;"><strong
            style="color: var(--primary);"><?php echo e(money($r['tong_sau_thue'])); ?></strong></td>
        <td><small><?php echo e($httt_labels[$r['hinh_thuc_thanh_toan']] ?? $r['hinh_thuc_thanh_toan']); ?></small></td>
        <td>
          <?php
          $tt = $r['trang_thai'];
          $badge = 'badge-info';
          if ($tt === 'hoan_tat')
            $badge = 'badge-ok';
          elseif ($tt === 'da_huy')
            $badge = 'badge-danger';
          elseif ($tt === 'da_giao')
            $badge = 'badge-ok';
          ?>
          <span class="badge <?php echo $badge; ?>"
            style="min-width: 80px; text-align: center;"><?php echo e($tt_labels[$tt] ?? $tt); ?></span>
        </td>
        <td class="actions">
          <a class="btn btn-small btn-outline"
            href="<?php echo e(url('ban_hang/xem_hoa_don.php?id=' . (int) $r['id'])); ?>">
            <i class="fas fa-eye"></i> Xem
          </a>
          <?php if (!in_array($r['trang_thai'], ['da_huy', 'hoan_tat'], true)): ?>
            <a class="btn btn-small btn-outline"
              href="<?php echo e(url('ban_hang/sua_hoa_don.php?id=' . (int) $r['id'])); ?>">
              <i class="fas fa-edit"></i> Sửa
            </a>
          <?php endif; ?>
          <?php if (!in_array($r['trang_thai'], ['da_huy', 'hoan_tat'], true) || in_array($role, ['quan_ly', 'chu'], true)): ?>
            <a class="btn btn-small btn-outline"
              href="<?php echo e(url('ban_hang/cap_nhat_trang_thai.php?id=' . (int) $r['id'])); ?>">
              <i class="fas fa-sync"></i> Trạng thái
            </a>
          <?php endif; ?>
          <?php if (!in_array($r['trang_thai'], ['da_huy', 'hoan_tat'], true)): ?>
            <a class="btn btn-small btn-danger"
              href="<?php echo e(url('ban_hang/huy_hoa_don.php?id=' . (int) $r['id'])); ?>"
              onclick="return confirm('Hủy hóa đơn này?');">
              <i class="fas fa-times"></i> Hủy
            </a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>