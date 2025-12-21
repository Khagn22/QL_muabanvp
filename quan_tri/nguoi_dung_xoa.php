<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['chu']);

$id = require_param_int('id');

$cu = current_user();
if ($cu && (int)$cu['id'] === $id) {
  flash_set('danger', 'Khong the vo hieu hoa chinh tai khoan dang dang nhap.');
  redirect('quan_tri/nguoi_dung_danh_sach.php');
}

$st = $pdo->prepare("UPDATE nguoi_dung SET trang_thai=0 WHERE id=?");
$st->execute([$id]);

flash_set('success', 'Da vo hieu hoa tai khoan.');
redirect('quan_tri/nguoi_dung_danh_sach.php');
