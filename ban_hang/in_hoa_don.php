<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['nhan_vien', 'quan_ly', 'chu']);

$id = require_param_int('id');

$st = $pdo->prepare("
  SELECT hd.*, kh.ho_ten AS ten_khach_hang, kh.dia_chi, kh.dien_thoai, kh.ma_so_thue,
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
  SELECT ct.*, sp.ma_san_pham, sp.ten_san_pham, sp.don_vi_tinh, ct.chiet_khau
  FROM hoa_don_ct ct
  JOIN san_pham sp ON sp.id = ct.san_pham_id
  WHERE ct.hoa_don_id=?
  ORDER BY ct.id
");
$st2->execute([$id]);
$items = $st2->fetchAll();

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

// Chuyển số thành chữ tiếng Việt
function docSo($so)
{
    $so = round($so);
    if ($so == 0)
        return 'Không đồng';

    $donvi = array('', 'nghìn', 'triệu', 'tỷ');
    $so_doc = array('không', 'một', 'hai', 'ba', 'bốn', 'năm', 'sáu', 'bảy', 'tám', 'chín');

    $s = (string) $so;
    $len = strlen($s);
    $groups = [];

    while (strlen($s) > 0) {
        $groups[] = substr($s, -3);
        $s = substr($s, 0, -3);
    }
    $groups = array_reverse($groups);

    $text = [];
    $totalGroups = count($groups);

    foreach ($groups as $i => $g) {
        $g = (int) $g;
        if ($g == 0)
            continue;

        $unitIndex = $totalGroups - 1 - $i;
        $str = '';

        $tram = floor($g / 100);
        $chuc = floor(($g % 100) / 10);
        $donv = $g % 10;

        if ($tram > 0) {
            $str .= $so_doc[$tram] . ' trăm ';
        }

        if ($chuc > 1) {
            $str .= $so_doc[$chuc] . ' mươi ';
            if ($donv == 1)
                $str .= 'mốt ';
            elseif ($donv == 5)
                $str .= 'lăm ';
            elseif ($donv > 0)
                $str .= $so_doc[$donv] . ' ';
        } elseif ($chuc == 1) {
            $str .= 'mười ';
            if ($donv == 5)
                $str .= 'lăm ';
            elseif ($donv > 0)
                $str .= $so_doc[$donv] . ' ';
        } elseif ($chuc == 0 && $tram > 0 && $donv > 0) {
            $str .= 'lẻ ' . $so_doc[$donv] . ' ';
        } elseif ($donv > 0) {
            $str .= $so_doc[$donv] . ' ';
        }

        $text[] = trim($str) . ' ' . $donvi[$unitIndex];
    }

    $result = trim(implode(' ', $text)) . ' đồng';
    return ucfirst($result);
}

$tong_bang_chu = docSo((float) $hd['tong_sau_thue']);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hóa đơn #<?php echo e((string) $hd['id']); ?> - In</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', serif;
            font-size: 14px;
            line-height: 1.5;
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
        }

        .no-print {
            margin-bottom: 20px;
        }

        .no-print button {
            padding: 10px 20px;
            font-size: 14px;
            cursor: pointer;
            margin-right: 10px;
            border: 1px solid #333;
            background: #fff;
        }

        .no-print button:hover {
            background: #eee;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            font-weight: bold;
            margin: 10px 0;
        }

        .header .subtitle {
            font-size: 12px;
            color: #666;
        }

        .company-info {
            margin-bottom: 20px;
            text-align: center;
        }

        .company-info h2 {
            font-size: 16px;
            font-weight: bold;
        }

        .invoice-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .invoice-info>div {
            flex: 1;
        }

        .invoice-info strong {
            display: inline-block;
            min-width: 100px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #f5f5f5;
            font-weight: bold;
        }

        td.number {
            text-align: right;
        }

        td.center {
            text-align: center;
        }

        .totals {
            margin: 20px 0;
            text-align: right;
        }

        .totals div {
            margin: 5px 0;
        }

        .totals .grand-total {
            font-size: 16px;
            font-weight: bold;
        }

        .amount-words {
            margin: 20px 0;
            padding: 10px;
            border: 1px dashed #999;
            font-style: italic;
        }

        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            text-align: center;
        }

        .signatures>div {
            flex: 1;
        }

        .signatures .title {
            font-weight: bold;
            margin-bottom: 60px;
        }

        .signatures .date {
            font-style: italic;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                padding: 0;
            }
        }
    </style>
</head>

<body>
    <div class="no-print">
        <button onclick="window.print()">🖨️ In hóa đơn</button>
        <button onclick="window.close()">✕ Đóng</button>
    </div>

    <div class="company-info">
        <h2>CỬA HÀNG VĂN PHÒNG PHẨM</h2>
        <p>Địa chỉ: 123 Đường ABC, Quận XYZ, TP.HCM</p>
        <p>Điện thoại: 0901 234 567 | Email: contact@vanphongpham.vn</p>
    </div>

    <div class="header">
        <h1>HÓA ĐƠN BÁN HÀNG</h1>
        <p class="subtitle">Số: <strong>#<?php echo e((string) $hd['id']); ?></strong></p>
        <p class="subtitle">Ngày lập: <?php echo e(date('d/m/Y H:i', strtotime($hd['ngay_lap']))); ?></p>
    </div>

    <div class="invoice-info">
        <div>
            <p><strong>Khách hàng:</strong> <?php echo e($hd['ten_khach_hang'] ?? 'Khách lẻ'); ?></p>
            <p><strong>Điện thoại:</strong> <?php echo e($hd['dien_thoai'] ?? '—'); ?></p>
            <p><strong>Địa chỉ:</strong> <?php echo e($hd['dia_chi'] ?? '—'); ?></p>
            <?php if (!empty($hd['ma_so_thue'])): ?>
                <p><strong>MST:</strong> <?php echo e($hd['ma_so_thue']); ?></p>
            <?php endif; ?>
        </div>
        <div>
            <p><strong>Người lập:</strong> <?php echo e($hd['nguoi_lap']); ?></p>
            <p><strong>Thanh toán:</strong>
                <?php echo e($httt_labels[$hd['hinh_thuc_thanh_toan']] ?? $hd['hinh_thuc_thanh_toan']); ?></p>
            <p><strong>Trạng thái:</strong> <?php echo e($tt_labels[$hd['trang_thai']] ?? $hd['trang_thai']); ?></p>
            <?php if (!empty($hd['ghi_chu'])): ?>
                <p><strong>Ghi chú:</strong> <?php echo e($hd['ghi_chu']); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">STT</th>
                <th style="width: 35%;">Sản phẩm</th>
                <th style="width: 8%;">ĐVT</th>
                <th style="width: 8%;">SL</th>
                <th style="width: 14%;">Đơn giá</th>
                <th style="width: 10%;">KM (%)</th>
                <th style="width: 20%;">Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php $stt = 1;
            foreach ($items as $it): ?>
                <tr>
                    <td class="center"><?php echo $stt++; ?></td>
                    <td><?php echo e($it['ma_san_pham'] . ' - ' . $it['ten_san_pham']); ?></td>
                    <td class="center"><?php echo e($it['don_vi_tinh']); ?></td>
                    <td class="center"><?php echo e((string) $it['so_luong']); ?></td>
                    <td class="number"><?php echo e(number_format((float) $it['don_gia_ban'], 0, ',', '.')); ?></td>
                    <td class="center"><?php echo (float) ($it['chiet_khau'] ?? 0); ?>%</td>
                    <td class="number"><?php echo e(number_format((float) $it['thanh_tien'], 0, ',', '.')); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="totals">
        <div>Tổng trước thuế:
            <strong><?php echo e(number_format((float) $hd['tong_truoc_thue'], 0, ',', '.')); ?></strong>
        </div>
        <div>Thuế VAT (<?php echo e((string) $hd['thue_vat']); ?>%):
            <strong><?php echo e(number_format((float) $hd['tien_thue'], 0, ',', '.')); ?></strong>
        </div>
        <div class="grand-total">TỔNG CỘNG: <?php echo e(number_format((float) $hd['tong_sau_thue'], 0, ',', '.')); ?> đ
        </div>
    </div>

    <div class="amount-words">
        <strong>Bằng chữ:</strong> <?php echo e($tong_bang_chu); ?>
    </div>

    <div class="signatures">
        <div>
            <div class="date">Ngày ... tháng ... năm ...</div>
            <div class="title">Khách hàng</div>
            <div>(Ký, ghi rõ họ tên)</div>
        </div>
        <div>
            <div class="date">Ngày <?php echo date('d'); ?> tháng <?php echo date('m'); ?> năm <?php echo date('Y'); ?>
            </div>
            <div class="title">Người lập hóa đơn</div>
            <div>(Ký, ghi rõ họ tên)</div>
        </div>
    </div>

    <div class="footer">
        <p>Cảm ơn quý khách đã mua hàng!</p>
        <p>Mọi thắc mắc xin liên hệ: 0901 234 567</p>
    </div>
</body>

</html>