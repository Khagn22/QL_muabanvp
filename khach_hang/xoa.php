<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['quan_ly', 'chu']);

$id = require_param_int('id');

$st_name = $pdo->prepare("SELECT ho_ten FROM khach_hang WHERE id=?");
$st_name->execute([$id]);
$ten_kh = $st_name->fetchColumn() ?: 'Không rõ';

$st = $pdo->prepare("DELETE FROM khach_hang WHERE id=?");
$st->execute([$id]);

log_action($pdo, 'Xóa khách hàng', $id, 'Họ tên: ' . $ten_kh);

flash_set('success', 'Đã xóa khách hàng.');
redirect('khach_hang/danh_sach.php');
