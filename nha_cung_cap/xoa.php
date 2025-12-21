<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['quan_ly','chu']);

$id = require_param_int('id');

$st = $pdo->prepare("DELETE FROM nha_cung_cap WHERE id=?");
$st->execute([$id]);

flash_set('success', 'Da xoa nha cung cap.');
redirect('nha_cung_cap/danh_sach.php');
