<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';

require_login();
$u = current_user();
$flash = flash_get();
?>
<!doctype html>
<html lang="vi">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Hệ thống quản lý mua bán thiết bị văn phòng phẩm">
  <meta name="theme-color" content="#6366f1">
  <title><?php echo e($page_title ?? 'QL Mua Bán Thiết Bị Văn Phòng'); ?></title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="<?php echo e(url('assets/css/style.css')); ?>">

  <!-- Main Script -->
  <script src="<?php echo e(url('assets/js/app.js')); ?>" defer></script>
</head>

<body>
  <div class="topbar">
    <div class="topbar-left">
      <a class="brand" href="<?php echo e(url('index.php')); ?>">
        <i class="fas fa-store"></i>
        <span>QL Mua Bán Thiết Bị Văn Phòng</span>
      </a>
    </div>
    <div class="topbar-right">
      <span class="user-info">
        <img src="<?php echo e(url('assets/images/logo_mr_bo.png')); ?>" alt="Mr.Bô" class="user-logo">
        Xin chào, <b><?php echo e($u['ho_ten'] ?? ''); ?></b>
        <span class="badge badge-info"><?php echo e($u['vai_tro'] ?? ''); ?></span>
      </span>
      <a class="btn btn-outline btn-small" href="<?php echo e(url('dang_xuat.php')); ?>">
        <i class="fas fa-sign-out-alt"></i> Đăng xuất
      </a>
    </div>
  </div>

  <div class="layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="content">
      <?php if ($flash): ?>
        <div class="alert alert-<?php echo e($flash['type']); ?>">
          <i
            class="fas fa-<?php echo $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'danger' ? 'exclamation-circle' : 'info-circle'); ?>"></i>
          <?php echo e($flash['message']); ?>
        </div>
      <?php endif; ?>