<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['quan_ly', 'chu']);

$tu_ngay = get_str('tu_ngay', date('Y-m-01'));
$den_ngay = get_str('den_ngay', date('Y-m-d'));

$st = $pdo->prepare("
  SELECT sp.ma_san_pham, sp.ten_san_pham,
         SUM(ct.so_luong) AS so_luong_ban,
         SUM(ct.thanh_tien) AS doanh_thu_truoc_thue
  FROM hoa_don_ct ct
  JOIN hoa_don hd ON hd.id = ct.hoa_don_id
  JOIN san_pham sp ON sp.id = ct.san_pham_id
  WHERE hd.trang_thai <> 'da_huy'
    AND hd.ngay_lap >= ? AND hd.ngay_lap <= ?
  GROUP BY sp.id
  ORDER BY so_luong_ban DESC
  LIMIT 10
");
$st->execute([
    $tu_ngay . " 00:00:00",
    $den_ngay . " 23:59:59",
]);
$rows = $st->fetchAll();

$filename = "Mat_Hang_Ban_Chay_" . str_replace('-', '', $tu_ngay) . "_" . str_replace('-', '', $den_ngay) . ".xls";

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=$filename");
header("Pragma: no-cache");
header("Expires: 0");

echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
echo '<head><meta http-equiv="Content-type" content="text/html;charset=utf-8" /></head>';
echo '<body>';
echo '<h3>MẶT HÀNG BÁN CHẠY (TOP 10)</h3>';
echo '<p>Từ ngày: ' . e($tu_ngay) . ' - Đến ngày: ' . e($den_ngay) . '</p>';
echo '<table border="1">';
echo '<thead>
        <tr style="background-color: #f2f2f2;">
          <th>#</th>
          <th>Mã sản phẩm</th>
          <th>Tên sản phẩm</th>
          <th>Số lượng bán</th>
          <th>Doanh thu (trước thuế)</th>
        </tr>
      </thead>';
echo '<tbody>';
$i = 1;
foreach ($rows as $r) {
    echo '<tr>';
    echo '<td>' . $i++ . '</td>';
    echo '<td>' . e($r['ma_san_pham']) . '</td>';
    echo '<td>' . e($r['ten_san_pham']) . '</td>';
    echo '<td>' . (int) $r['so_luong_ban'] . '</td>';
    echo '<td>' . (float) $r['doanh_thu_truoc_thue'] . '</td>';
    echo '</tr>';
}
echo '</tbody></table>';
echo '</body></html>';
