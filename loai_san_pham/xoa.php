<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['quan_ly','chu']);

$id = require_param_int('id');

try {
  $st = $pdo->prepare("DELETE FROM loai_san_pham WHERE id=?");
  $st->execute([$id]);
  flash_set('success', 'Da xoa loai san pham.');
} catch (PDOException $e) {
  // Thuong do FK RESTRICT neu dang co san pham
  flash_set('danger', 'Khong the xoa loai nay (co the dang duoc su dung boi san pham).');
}

redirect('loai_san_pham/danh_sach.php');
