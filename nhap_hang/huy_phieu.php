<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['quan_ly', 'chu']);

$id = require_param_int('id');

$st = $pdo->prepare("UPDATE phieu_nhap SET trang_thai='da_huy' WHERE id=?");
$st->execute([$id]);

log_action($pdo, 'Hủy phiếu nhập', $id);

flash_set('success', 'Da huy phieu nhap #' . $id);
redirect('nhap_hang/xem_phieu.php?id=' . $id);
