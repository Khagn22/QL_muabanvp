<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['nhan_vien', 'quan_ly', 'chu']);

$id = require_param_int('id');

$st_chk = $pdo->prepare("SELECT trang_thai FROM hoa_don WHERE id=?");
$st_chk->execute([$id]);
$current_status = $st_chk->fetchColumn();

if (!$current_status) {
    http_response_code(404);
    echo "Không tìm thấy hóa đơn.";
    exit;
}

if ($current_status === 'hoan_tat') {
    flash_set('danger', 'Hóa đơn đã hoàn tất, không thể hủy.');
    redirect('ban_hang/xem_hoa_don.php?id=' . $id);
}

if ($current_status === 'da_huy') {
    flash_set('info', 'Hóa đơn này đã được hủy trước đó.');
    redirect('ban_hang/xem_hoa_don.php?id=' . $id);
}

$st = $pdo->prepare("UPDATE hoa_don SET trang_thai='da_huy' WHERE id=?");
$st->execute([$id]);

log_action($pdo, 'Hủy hóa đơn', $id);

flash_set('success', 'Đã hủy hóa đơn #' . $id);
redirect('ban_hang/xem_hoa_don.php?id=' . $id);
