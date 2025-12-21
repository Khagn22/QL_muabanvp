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

$sum_hd = 0;
$sum_dt = 0;
foreach ($rows as $r) {
    $sum_hd += (int) $r['so_hoa_don'];
    $sum_dt += (float) $r['doanh_thu'];
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>In báo cáo doanh thu</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        table th {
            background-color: #f9f9f9;
        }

        .summary {
            margin-top: 20px;
            text-align: right;
            font-size: 18px;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 0;
            }
        }
    </style>
</head>

<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()">In báo cáo</button>
        <button onclick="window.close()">Đóng</button>
    </div>

    <div class="header">
        <h1>Báo cáo doanh thu</h1>
        <p>Từ ngày: <?php echo e($tu_ngay); ?> - Đến ngày: <?php echo e($den_ngay); ?></p>
        <p>Ngày in: <?php echo date('d/m/Y H:i'); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Ngày</th>
                <th>Số hóa đơn</th>
                <th>Doanh thu</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?php echo date('d/m/Y', strtotime($r['ngay'])); ?></td>
                    <td><?php echo (int) $r['so_hoa_don']; ?></td>
                    <td><?php echo money($r['doanh_thu']); ?> đ</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background-color: #f2f2f2;">
                <td>TỔNG CỘNG</td>
                <td><?php echo $sum_hd; ?></td>
                <td><?php echo money($sum_dt); ?> đ</td>
            </tr>
        </tfoot>
    </table>

    <div class="summary">
        <strong>Tổng doanh thu: <?php echo money($sum_dt); ?> đ</strong>
    </div>

    <script>
        window.onload = function () {
            // window.print(); // Bo comment neu muon tu dong in
        };
    </script>
</body>

</html>