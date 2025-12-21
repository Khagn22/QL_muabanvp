<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/csrf.php';

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
if (!empty($_SESSION['user'])) {
  redirect('index.php');
}

$err = '';
if (is_post()) {
  csrf_validate();

  $ten_dang_nhap = trim($_POST['ten_dang_nhap'] ?? '');
  $mat_khau = (string) ($_POST['mat_khau'] ?? '');

  $stmt = $pdo->prepare("
    SELECT id, ten_dang_nhap, mat_khau_hash, ho_ten, vai_tro, trang_thai
    FROM nguoi_dung
    WHERE ten_dang_nhap = ?
    LIMIT 1
  ");
  $stmt->execute([$ten_dang_nhap]);
  $u = $stmt->fetch();

  if ($u && (int) $u['trang_thai'] === 1 && password_verify($mat_khau, (string) $u['mat_khau_hash'])) {
    session_regenerate_id(true);
    unset($u['mat_khau_hash']);
    $_SESSION['user'] = $u;
    flash_set('success', 'Đăng nhập thành công.');
    redirect('index.php');
  }

  $err = 'Đăng nhập thất bại. Kiểm tra tên đăng nhập/mật khẩu.';
}
?>
<!doctype html>
<html lang="vi">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Đăng nhập hệ thống quản lý mua bán văn phòng phẩm">
  <meta name="theme-color" content="#6366f1">
  <title>Đăng nhập - QL Mua Bán Thiết Bị Văn Phòng</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="<?php echo e(url('assets/css/style.css')); ?>">
</head>

<body class="login-page">
  <div class="login-wrap">
    <div class="login-logo">
      <i class="fas fa-store"></i>
    </div>
    <h2>QL Mua Bán Thiết Bị Văn Phòng</h2>
    <p class="muted">Nhập thông tin tài khoản để vào hệ thống</p>

    <?php if ($err !== ''): ?>
      <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        <?php echo e($err); ?>
      </div>
    <?php endif; ?>

    <form method="post" autocomplete="off">
      <?php echo csrf_input(); ?>
      <div class="form-group">
        <label><i class="fas fa-user"></i> Tên đăng nhập</label>
        <input name="ten_dang_nhap" required placeholder="Nhập tên đăng nhập"
          value="<?php echo e($_POST['ten_dang_nhap'] ?? ''); ?>">
      </div>

      <div class="form-group">
        <label><i class="fas fa-lock"></i> Mật khẩu</label>
        <input name="mat_khau" type="password" required placeholder="Nhập mật khẩu">
      </div>

      <button class="btn" type="submit">
        <i class="fas fa-sign-in-alt"></i> Đăng nhập
      </button>
      <div class="hr"></div>
      <p class="muted text-center" style="margin:0;">
        <i class="fas fa-info-circle"></i> Tài khoản mặc định: <strong>admin</strong> / <strong>admin123</strong>
      </p>
    </form>
  </div>
</body>

</html>