<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['quan_ly', 'chu']);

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

$filename = "Bao_Cao_Thang_" . str_replace('-', '', $thang) . ".xls";

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=$filename");
header("Pragma: no-cache");
header("Expires: 0");

echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
echo '<head><meta http-equiv="Content-type" content="text/html;charset=utf-8" /></head>';
echo '<body>';
echo '<h3>BÁO CÁO TỔNG HỢP THÁNG ' . e($thang) . '</h3>';

echo '<table border="1">';
echo '<tr><td><b>Chi phí nhập</b></td><td>' . $tong_nhap . '</td><td>' . $so_phieu_nhap . ' phiếu nhập</td></tr>';
echo '<tr><td><b>Doanh thu</b></td><td>' . $tong_doanh_thu . '</td><td>' . $so_hoa_don . ' hóa đơn</td></tr>';
echo '<tr><td><b>Lợi nhuận tạm tính</b></td><td>' . $loi_nhuan_tam_tinh . '</td><td>Doanh thu - Nhập</td></tr>';
echo '</table>';

echo '<h4>Top 5 mặt hàng bán chạy</h4>';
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

echo '<table border="1">
        <thead>
          <tr style="background-color: #f2f2f2;">
            <th>#</th>
            <th>Mã SP</th>
            <th>Tên sản phẩm</th>
            <th>Số lượng bán</th>
          </tr>
        </thead>
        <tbody>';
$i = 1;
foreach ($top_rows as $t) {
    echo '<tr>';
    echo '<td>' . $i++ . '</td>';
    echo '<td>' . e($t['ma_san_pham']) . '</td>';
    echo '<td>' . e($t['ten_san_pham']) . '</td>';
    echo '<td>' . (int) $t['so_luong_ban'] . '</td>';
    echo '</tr>';
}
echo '</tbody></table>';

echo '</body></html>';
