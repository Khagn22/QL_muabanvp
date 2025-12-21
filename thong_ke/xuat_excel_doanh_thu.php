<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['quan_ly', 'chu']);

$tu_ngay = get_str('tu_ngay', date('Y-m-01'));
$den_ngay = get_str('den_ngay', date('Y-m-d'));

$st = $pdo->prepare("
  SELECT DATE(ngay_lap) AS ngay,
         COUNT(*) AS so_hoa_don,
         COALESCE(SUM(tong_sau_thue),0) AS doanh_thu
  FROM hoa_don
  WHERE trang_thai <> 'da_huy'
    AND ngay_lap >= ? AND ngay_lap <= ?
  GROUP BY DATE(ngay_lap)
  ORDER BY ngay
");
$st->execute([
    $tu_ngay . " 00:00:00",
    $den_ngay . " 23:59:59",
]);
$rows = $st->fetchAll();

$filename = "Doanh_Thu_" . str_replace('-', '', $tu_ngay) . "_" . str_replace('-', '', $den_ngay) . ".xls";

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=$filename");
header("Pragma: no-cache");
header("Expires: 0");

echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
echo '<head><meta http-equiv="Content-type" content="text/html;charset=utf-8" /></head>';
echo '<body>';
echo '<h3>BÁO CÁO DOANH THU</h3>';
echo '<p>Từ ngày: ' . e($tu_ngay) . ' - Đến ngày: ' . e($den_ngay) . '</p>';
echo '<table border="1">';
echo '<thead>
        <tr style="background-color: #f2f2f2;">
          <th>Ngày</th>
          <th>Số hóa đơn</th>
          <th>Doanh thu</th>
        </tr>
      </thead>';
echo '<tbody>';
$sum_hd = 0;
$sum_dt = 0;
foreach ($rows as $r) {
    $sum_hd += (int) $r['so_hoa_don'];
    $sum_dt += (float) $r['doanh_thu'];
    echo '<tr>';
    echo '<td>' . date('d/m/Y', strtotime($r['ngay'])) . '</td>';
    echo '<td>' . (int) $r['so_hoa_don'] . '</td>';
    echo '<td>' . (float) $r['doanh_thu'] . '</td>';
    echo '</tr>';
}
echo '<tr>
        <td><b>TỔNG CỘNG</b></td>
        <td><b>' . $sum_hd . '</b></td>
        <td><b>' . $sum_dt . '</b></td>
      </tr>';
echo '</tbody></table>';
echo '</body></html>';
