<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['quan_ly', 'chu']);
$page_title = 'Báo cáo tháng';

$thang = get_str('thang', date('Y-m'));
$tu = $thang . '-01 00:00:00';
$den = date('Y-m-t', strtotime($thang . '-01')) . ' 23:59:59';

function scalar(PDO $pdo, string $sql, array $params = [])
{
  $st = $pdo->prepare($sql);
  $st->execute($params);
  return $st->fetchColumn();
}

$so_phieu_nhap = (int) scalar($pdo, "SELECT COUNT(*) FROM phieu_nhap WHERE trang_thai <> 'da_huy' AND ngay_nhap >= ? AND ngay_nhap <= ?", [$tu, $den]);
$tong_nhap = (float) scalar($pdo, "SELECT COALESCE(SUM(tong_tien),0) FROM phieu_nhap WHERE trang_thai <> 'da_huy' AND ngay_nhap >= ? AND ngay_nhap <= ?", [$tu, $den]);

$so_hoa_don = (int) scalar($pdo, "SELECT COUNT(*) FROM hoa_don WHERE trang_thai <> 'da_huy' AND ngay_lap >= ? AND ngay_lap <= ?", [$tu, $den]);
$tong_doanh_thu = (float) scalar($pdo, "SELECT COALESCE(SUM(tong_sau_thue),0) FROM hoa_don WHERE trang_thai <> 'da_huy' AND ngay_lap >= ? AND ngay_lap <= ?", [$tu, $den]);

$loi_nhuan_tam_tinh = $tong_doanh_thu - $tong_nhap;

$top = $pdo->prepare("
  SELECT sp.ma_san_pham, sp.ten_san_pham, SUM(ct.so_luong) AS so_luong_ban
  FROM hoa_don_ct ct
  JOIN hoa_don hd ON hd.id = ct.hoa_don_id
  JOIN san_pham sp ON sp.id = ct.san_pham_id
  WHERE hd.trang_thai <> 'da_huy' AND hd.ngay_lap >= ? AND hd.ngay_lap <= ?
  GROUP BY sp.id
  ORDER BY so_luong_ban DESC
  LIMIT 5
");
$top->execute([$tu, $den]);
$top_rows = $top->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-calendar-alt"></i> Báo cáo tháng</h2>
  </div>
  <form method="get" class="actions" style="gap:12px; align-items:flex-end; flex-wrap:wrap; margin-top: 16px;">
    <div>
      <label style="margin:0 0 4px;"><i class="fas fa-calendar"></i> Chọn tháng</label>
      <input type="month" name="thang" value="<?php echo e($thang); ?>" style="width:180px;">
    </div>
    <div>
      <button class="btn btn-outline" type="submit"><i class="fas fa-search"></i> Xem</button>
      <a class="btn btn-outline" href="<?php echo url('thong_ke/in_bao_cao_thang.php?thang=' . $thang); ?>"
        target="_blank">
        <i class="fas fa-print"></i> In báo cáo
      </a>
      <a class="btn btn-outline" href="<?php echo url('thong_ke/xuat_excel_bao_cao_thang.php?thang=' . $thang); ?>">
        <i class="fas fa-file-excel"></i> Xuất Excel
      </a>
    </div>
  </form>

  <div class="hr"></div>

  <div class="form-row" style="gap: 24px;">
    <div class="stat-card" style="flex: 1; padding: 16px;">
      <div style="margin-bottom: 8px;"><i class="fas fa-truck-loading text-info"></i> <b>Chi phí nhập</b></div>
      <div style="font-size: 20px; font-weight: 600;"><?php echo e(money($tong_nhap)); ?> đ</div>
      <div class="muted"><i class="fas fa-file-alt"></i> <?php echo e((string) $so_phieu_nhap); ?> phiếu nhập</div>
    </div>
    <div class="stat-card" style="flex: 1; padding: 16px;">
      <div style="margin-bottom: 8px;"><i class="fas fa-coins text-success"></i> <b>Doanh thu</b></div>
      <div style="font-size: 20px; font-weight: 600;"><?php echo e(money($tong_doanh_thu)); ?> đ</div>
      <div class="muted"><i class="fas fa-file-invoice-dollar"></i> <?php echo e((string) $so_hoa_don); ?> hóa đơn</div>
    </div>
    <div class="stat-card" style="flex: 1; padding: 16px;">
      <div style="margin-bottom: 8px;"><i class="fas fa-chart-line"></i> <b>Lợi nhuận tạm tính</b></div>
      <div
        style="font-size: 20px; font-weight: 600; color: <?php echo $loi_nhuan_tam_tinh >= 0 ? 'var(--success)' : 'var(--danger)'; ?>;">
        <?php echo e(money($loi_nhuan_tam_tinh)); ?> đ
      </div>
      <div class="muted">Doanh thu - Chi phí nhập</div>
    </div>
  </div>

  <div class="hr"></div>

  <div style="margin-top: 16px;">
    <h3><i class="fas fa-fire"></i> Mặt hàng bán chạy (Top 5)</h3>
    <?php if (empty($top_rows)): ?>
      <div class="muted"><i class="fas fa-info-circle"></i> Không có dữ liệu.</div>
    <?php else: ?>
      <ul style="list-style: none; padding: 0;">
        <?php $i = 1;
        foreach ($top_rows as $t): ?>
          <li style="padding: 8px 0; border-bottom: 1px solid var(--border);">
            <span class="badge badge-info">#<?php echo $i++; ?></span>
            <strong><?php echo e($t['ten_san_pham']); ?></strong>
            <span class="muted">(<?php echo e($t['ma_san_pham']); ?>)</span>
            - <span class="badge badge-ok"><?php echo e((string) $t['so_luong_ban']); ?> đã bán</span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>

  <div class="muted" style="margin-top: 16px;">
    <i class="fas fa-info-circle"></i> Lưu ý: Lợi nhuận tạm tính = Doanh thu trong tháng - Chi phí nhập trong tháng.
    Nếu tháng có nhiều hàng nhập chưa bán hết, con số này chỉ mang tính tham khảo.
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>