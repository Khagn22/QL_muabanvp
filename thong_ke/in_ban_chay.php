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
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>In mặt hàng bán chạy</title>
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
        <h1>Mặt hàng bán chạy (TOP 10)</h1>
        <p>Từ ngày: <?php echo e($tu_ngay); ?> - Đến ngày: <?php echo e($den_ngay); ?></p>
        <p>Ngày in: <?php echo date('d/m/Y H:i'); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Mã sản phẩm</th>
                <th>Tên sản phẩm</th>
                <th>Số lượng bán</th>
                <th>Doanh thu (trước thuế)</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1;
            foreach ($rows as $r): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo e($r['ma_san_pham']); ?></td>
                    <td><?php echo e($r['ten_san_pham']); ?></td>
                    <td><?php echo (int) $r['so_luong_ban']; ?></td>
                    <td><?php echo money($r['doanh_thu_truoc_thue']); ?> đ</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>

</html>