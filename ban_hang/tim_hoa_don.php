<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['nhan_vien', 'quan_ly', 'chu']);
$page_title = 'Tìm hóa đơn';

$so_hoa_don = get_str('so_hoa_don', '');
$ten_khach_hang = get_str('ten_khach_hang', '');
$ngay_ban = get_str('ngay_ban', '');
$tu_ngay = get_str('tu_ngay', '');
$den_ngay = get_str('den_ngay', '');

$tt_labels = [
  'moi_tao' => 'Mới tạo',
  'dang_xu_ly' => 'Đang xử lý',
  'da_giao' => 'Đã giao',
  'hoan_tat' => 'Hoàn tất',
  'da_huy' => 'Đã hủy'
];

$rows = [];
if ($so_hoa_don !== '' || $ten_khach_hang !== '' || $ngay_ban !== '' || $tu_ngay !== '' || $den_ngay !== '') {
  $sql = "
    SELECT hd.*, kh.ho_ten AS ten_khach_hang, nd.ho_ten AS nguoi_lap
    FROM hoa_don hd
    LEFT JOIN khach_hang kh ON kh.id = hd.khach_hang_id
    JOIN nguoi_dung nd ON nd.id = hd.nguoi_lap_id
    WHERE 1=1
  ";
  $params = [];

  if ($so_hoa_don !== '' && ctype_digit($so_hoa_don)) {
    $sql .= " AND hd.id = ? ";
    $params[] = (int) $so_hoa_don;
  } elseif ($ten_khach_hang !== '') {
    $sql .= " AND kh.ho_ten LIKE ? ";
    $params[] = "%{$ten_khach_hang}%";
  } elseif ($ngay_ban !== '') {
    $sql .= " AND DATE(hd.ngay_lap) = ? ";
    $params[] = $ngay_ban;
  } else {
    if ($tu_ngay !== '') {
      $sql .= " AND hd.ngay_lap >= ? ";
      $params[] = $tu_ngay . " 00:00:00";
    }
    if ($den_ngay !== '') {
      $sql .= " AND hd.ngay_lap <= ? ";
      $params[] = $den_ngay . " 23:59:59";
    }
  }

  $sql .= " ORDER BY hd.id DESC";

  $st = $pdo->prepare($sql);
  $st->execute($params);
  $rows = $st->fetchAll();
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-search"></i> Tìm hóa đơn</h2>
  </div>
  <div class="muted" style="margin-top: 4px;"><i class="fas fa-info-circle"></i> Tìm theo số hóa đơn, tên khách hàng
    hoặc ngày bán.</div>

  <form method="get" style="margin-top: 16px;">
    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-hashtag"></i> Số hóa đơn</label>
        <input name="so_hoa_don" placeholder="VD: 12" value="<?php echo e($so_hoa_don); ?>">
      </div>
      <div class="form-group">
        <label><i class="fas fa-user"></i> Tên khách hàng</label>
        <input name="ten_khach_hang" placeholder="VD: Nguyễn Văn A" value="<?php echo e($ten_khach_hang); ?>">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label><i class="fas fa-calendar-day"></i> Ngày bán (1 ngày)</label>
        <input type="date" name="ngay_ban" value="<?php echo e($ngay_ban); ?>">
      </div>
      <div class="form-group">
        <label><i class="fas fa-calendar-alt"></i> Khoảng ngày (từ - đến)</label>
        <div style="display:flex; gap:8px;">
          <input type="date" name="tu_ngay" value="<?php echo e($tu_ngay); ?>">
          <input type="date" name="den_ngay" value="<?php echo e($den_ngay); ?>">
        </div>
      </div>
    </div>

    <div class="actions">
      <button class="btn btn-outline" type="submit"><i class="fas fa-search"></i> Tìm</button>
      <a class="btn btn-outline" href="<?php echo e(url('ban_hang/tim_hoa_don.php')); ?>"><i class="fas fa-times"></i>
        Xóa lọc</a>
    </div>
  </form>
</div>

<?php if (!empty($rows)): ?>
  <table class="table">
    <thead>
      <tr>
        <th>Số HĐ</th>
        <th>Ngày lập</th>
        <th>Khách hàng</th>
        <th>Người lập</th>
        <th>Tổng sau thuế</th>
        <th>Trạng thái</th>
        <th>Hành động</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><strong>#<?php echo e((string) $r['id']); ?></strong></td>
          <td><?php echo e(date('d/m/Y H:i', strtotime($r['ngay_lap']))); ?></td>
          <td><?php echo e($r['ten_khach_hang'] ?? '—'); ?></td>
          <td><?php echo e($r['nguoi_lap']); ?></td>
          <td><strong><?php echo e(money($r['tong_sau_thue'])); ?></strong></td>
          <td>
            <?php
            $tt = $r['trang_thai'];
            $badge = 'badge-info';
            if ($tt === 'hoan_tat' || $tt === 'da_giao')
              $badge = 'badge-ok';
            elseif ($tt === 'da_huy')
              $badge = 'badge-danger';
            ?>
            <span class="badge <?php echo $badge; ?>"><?php echo e($tt_labels[$tt] ?? $tt); ?></span>
          </td>
          <td class="actions">
            <a class="btn btn-small btn-outline" href="<?php echo e(url('ban_hang/xem_hoa_don.php?id=' . (int) $r['id'])); ?>">
              <i class="fas fa-eye"></i> Xem
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php elseif ($so_hoa_don !== '' || $ten_khach_hang !== '' || $ngay_ban !== '' || $tu_ngay !== '' || $den_ngay !== ''): ?>
  <div class="alert alert-info"><i class="fas fa-info-circle"></i> Không tìm thấy kết quả.</div>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>