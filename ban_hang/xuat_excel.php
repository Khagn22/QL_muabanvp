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

// Set headers for Excel download
$filename = 'HoaDon_' . $hd['id'] . '_' . date('Ymd_His') . '.xls';
header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

// BOM for UTF-8
echo "\xEF\xBB\xBF";
?>
<html xmlns:x="urn:schemas-microsoft-com:office:excel">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <style>
        td,
        th {
            vertical-align: top;
        }

        .header {
            font-size: 18px;
            font-weight: bold;
        }

        .info {
            font-size: 12px;
        }

        .label {
            font-weight: bold;
        }

        .number {
            mso-number-format: "\#\,\#\#0";
            text-align: right;
        }

        .text {
            mso-number-format: "\@";
        }

        table {
            border-collapse: collapse;
        }

        .bordered td,
        .bordered th {
            border: 1px solid #000;
            padding: 5px;
        }

        .total {
            font-weight: bold;
            background: #f0f0f0;
        }
    </style>
</head>

<body>
    <table>
        <tr>
            <td colspan="6" class="header" style="text-align: center;">HÓA ĐƠN BÁN HÀNG</td>
        </tr>
        <tr>
            <td colspan="6" style="text-align: center;">Số: #<?php echo e((string) $hd['id']); ?></td>
        </tr>
        <tr>
            <td colspan="6" style="text-align: center;">Ngày lập:
                <?php echo e(date('d/m/Y H:i', strtotime($hd['ngay_lap']))); ?>
            </td>
        </tr>
        <tr>
            <td colspan="6">&nbsp;</td>
        </tr>
    </table>

    <table>
        <tr>
            <td class="label">Khách hàng:</td>
            <td colspan="2"><?php echo e($hd['ten_khach_hang'] ?? 'Khách lẻ'); ?></td>
            <td class="label">Người lập:</td>
            <td colspan="2"><?php echo e($hd['nguoi_lap']); ?></td>
        </tr>
        <tr>
            <td class="label">Điện thoại:</td>
            <td colspan="2"><?php echo e($hd['dien_thoai'] ?? '—'); ?></td>
            <td class="label">Thanh toán:</td>
            <td colspan="2"><?php echo e($httt_labels[$hd['hinh_thuc_thanh_toan']] ?? $hd['hinh_thuc_thanh_toan']); ?>
            </td>
        </tr>
        <tr>
            <td class="label">Địa chỉ:</td>
            <td colspan="2"><?php echo e($hd['dia_chi'] ?? '—'); ?></td>
            <td class="label">Trạng thái:</td>
            <td colspan="2"><?php echo e($tt_labels[$hd['trang_thai']] ?? $hd['trang_thai']); ?></td>
        </tr>
        <?php if (!empty($hd['ma_so_thue'])): ?>
            <tr>
                <td class="label">Mã số thuế:</td>
                <td colspan="2"><?php echo e($hd['ma_so_thue']); ?></td>
                <td></td>
                <td colspan="2"></td>
            </tr>
        <?php endif; ?>
        <?php if (!empty($hd['ghi_chu'])): ?>
            <tr>
                <td class="label">Ghi chú:</td>
                <td colspan="5"><?php echo e($hd['ghi_chu']); ?></td>
            </tr>
        <?php endif; ?>
        <tr>
            <td colspan="6">&nbsp;</td>
        </tr>
    </table>

    <table class="bordered">
        <thead>
            <tr style="background: #ddd;">
                <th>STT</th>
                <th>Mã SP</th>
                <th>Tên sản phẩm</th>
                <th>ĐVT</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>KM (%)</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php $stt = 1;
            foreach ($items as $it): ?>
                <tr>
                    <td style="text-align: center;"><?php echo $stt++; ?></td>
                    <td class="text"><?php echo e($it['ma_san_pham']); ?></td>
                    <td><?php echo e($it['ten_san_pham']); ?></td>
                    <td style="text-align: center;"><?php echo e($it['don_vi_tinh']); ?></td>
                    <td style="text-align: center;"><?php echo e((string) $it['so_luong']); ?></td>
                    <td class="number"><?php echo e(number_format((float) $it['don_gia_ban'], 0, ',', '.')); ?></td>
                    <td style="text-align: center;"><?php echo (float) ($it['chiet_khau'] ?? 0); ?>%</td>
                    <td class="number"><?php echo e(number_format((float) $it['thanh_tien'], 0, ',', '.')); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="7" style="text-align: right;">Tổng trước thuế:</td>
                <td class="number"><?php echo e(number_format((float) $hd['tong_truoc_thue'], 0, ',', '.')); ?></td>
            </tr>
            <tr class="total">
                <td colspan="7" style="text-align: right;">Thuế VAT (<?php echo e((string) $hd['thue_vat']); ?>%):</td>
                <td class="number"><?php echo e(number_format((float) $hd['tien_thue'], 0, ',', '.')); ?></td>
            </tr>
            <tr class="total" style="font-size: 14px;">
                <td colspan="7" style="text-align: right;">TỔNG CỘNG:</td>
                <td class="number"><?php echo e(number_format((float) $hd['tong_sau_thue'], 0, ',', '.')); ?></td>
            </tr>
        </tfoot>
    </table>

    <table>
        <tr>
            <td colspan="7">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="7" style="font-style: italic;">
                Xuất ngày: <?php echo date('d/m/Y H:i:s'); ?>
            </td>
        </tr>
    </table>
</body>

</html>