<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['quan_ly', 'chu']);

$id = require_param_int('id');

$st_name = $pdo->prepare("SELECT ten_san_pham FROM san_pham WHERE id=?");
$st_name->execute([$id]);
$ten_sp = $st_name->fetchColumn() ?: 'Không rõ';

$st = $pdo->prepare("UPDATE san_pham SET trang_thai=0 WHERE id=?");
$st->execute([$id]);

log_action($pdo, 'Ngừng sản phẩm', $id, 'Tên: ' . $ten_sp);

flash_set('success', 'Đã ngừng sử dụng sản phẩm.');
redirect('san_pham/danh_sach.php');
