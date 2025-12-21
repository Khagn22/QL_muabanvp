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
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>In báo cáo tháng <?php echo e($thang); ?></title>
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

        .stat-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-box {
            border: 1px solid #ddd;
            padding: 15px;
            text-align: center;
        }

        .stat-box h3 {
            margin: 0 0 10px;
            font-size: 16px;
            color: #666;
        }

        .stat-box .value {
            font-size: 20px;
            font-weight: bold;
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
        <h1>Báo cáo tổng hợp tháng <?php echo e($thang); ?></h1>
        <p>Ngày in: <?php echo date('d/m/Y H:i'); ?></p>
    </div>

    <div class="stat-grid">
        <div class="stat-box">
            <h3>Chi phí nhập</h3>
            <div class="value"><?php echo money($tong_nhap); ?> đ</div>
            <p><?php echo $so_phieu_nhap; ?> phiếu nhập</p>
        </div>
        <div class="stat-box">
            <h3>Doanh thu</h3>
            <div class="value"><?php echo money($tong_doanh_thu); ?> đ</div>
            <p><?php echo $so_hoa_don; ?> hóa đơn</p>
        </div>
        <div class="stat-box">
            <h3>Lợi nhuận tạm tính</h3>
            <div class="value" style="color: <?php echo $loi_nhuan_tam_tinh >= 0 ? 'green' : 'red'; ?>;">
                <?php echo money($loi_nhuan_tam_tinh); ?> đ
            </div>
            <p>Doanh thu - Chi phí nhập</p>
        </div>
    </div>

    <h2>Top 5 mặt hàng bán chạy</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Mã sản phẩm</th>
                <th>Tên sản phẩm</th>
                <th>Số lượng đã bán</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1;
            foreach ($top_rows as $t): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo e($t['ma_san_pham']); ?></td>
                    <td><?php echo e($t['ten_san_pham']); ?></td>
                    <td><?php echo (int) $t['so_luong_ban']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>

</html>