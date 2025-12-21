<?php
declare(strict_types=1);

if (!defined('BASE_URL')) {
  // Neu ban dat folder khac, hay doi gia tri nay. Vi du: /ten_folder
  define('BASE_URL', '/ql_muabanvp');
}

date_default_timezone_set('Asia/Ho_Chi_Minh');

function e($str): string
{
  return htmlspecialchars((string) ($str ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
  if ($path === '' || $path === '/') {
    return BASE_URL . '/';
  }
  if ($path[0] !== '/')
    $path = '/' . $path;
  return BASE_URL . $path;
}

function redirect(string $path): void
{
  header('Location: ' . url($path));
  exit;
}

function is_post(): bool
{
  return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

function flash_set(string $type, string $message): void
{
  if (session_status() === PHP_SESSION_NONE)
    session_start();
  $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function flash_get(): ?array
{
  if (session_status() === PHP_SESSION_NONE)
    session_start();
  if (empty($_SESSION['flash']))
    return null;
  $f = $_SESSION['flash'];
  unset($_SESSION['flash']);
  return $f;
}

function money($amount): string
{
  $n = (float) $amount;
  return number_format($n, 0, ',', '.');
}

function get_str(string $key, string $default = ''): string
{
  return isset($_GET[$key]) ? trim((string) $_GET[$key]) : $default;
}

function post_str(string $key, string $default = ''): string
{
  return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
}

function post_int(string $key, int $default = 0): int
{
  if (!isset($_POST[$key]))
    return $default;
  return (int) $_POST[$key];
}

function require_param_int(string $key): int
{
  $v = $_GET[$key] ?? null;
  if ($v === null || !is_numeric($v)) {
    http_response_code(400);
    echo "Thieu tham so.";
    exit;
  }
  return (int) $v;
}

/**
 * Upload hình ảnh sản phẩm
 * @param array $file - $_FILES['field_name']
 * @param string $folder - Thư mục đích (vd: 'san_pham')
 * @return array ['success' => bool, 'filename' => string, 'error' => string]
 */
function upload_image(array $file, string $folder = 'san_pham'): array
{
  $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
  $max_size = 5 * 1024 * 1024; // 5MB

  // Kiểm tra có file không
  if (!isset($file['tmp_name']) || $file['tmp_name'] === '' || $file['error'] === UPLOAD_ERR_NO_FILE) {
    return ['success' => false, 'filename' => '', 'error' => ''];
  }

  // Kiểm tra lỗi upload
  if ($file['error'] !== UPLOAD_ERR_OK) {
    return ['success' => false, 'filename' => '', 'error' => 'Lỗi upload file.'];
  }

  // Kiểm tra loại file
  $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mime = $finfo->file($file['tmp_name']);
  if (!in_array($mime, $allowed_types, true)) {
    return ['success' => false, 'filename' => '', 'error' => 'Chỉ cho phép file hình ảnh (JPG, PNG, GIF, WebP).'];
  }

  // Kiểm tra kích thước
  if ($file['size'] > $max_size) {
    return ['success' => false, 'filename' => '', 'error' => 'File quá lớn (tối đa 5MB).'];
  }

  // Tạo tên file mới (unique)
  $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
  $ext = strtolower($ext);
  if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
    $ext = 'jpg';
  }
  $new_name = uniqid('img_', true) . '.' . $ext;

  // Thư mục đích
  $upload_dir = __DIR__ . '/../uploads/' . $folder . '/';
  if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
  }

  $dest = $upload_dir . $new_name;

  // Di chuyển file
  if (move_uploaded_file($file['tmp_name'], $dest)) {
    return ['success' => true, 'filename' => $new_name, 'error' => ''];
  }

  return ['success' => false, 'filename' => '', 'error' => 'Không thể lưu file.'];
}

/**
 * Lấy URL hình ảnh sản phẩm
 */
function product_image_url(?string $filename): string
{
  if (empty($filename)) {
    return url('assets/images/no-image.png');
  }
  return url('uploads/san_pham/' . $filename);
}

/**
 * Xóa file hình ảnh
 */
function delete_image(string $filename, string $folder = 'san_pham'): bool
{
  if (empty($filename))
    return true;
  $path = __DIR__ . '/../uploads/' . $folder . '/' . $filename;
  if (file_exists($path)) {
    return unlink($path);
  }
  return true;
}

/**
 * Ghi lại hành động của người dùng
 */
function log_action(PDO $pdo, string $thao_tac, ?int $doi_tuong_id = null, ?string $chi_tiet = null): bool
{
  $u = current_user();
  if (!$u)
    return false;

  try {
    $st = $pdo->prepare("
      INSERT INTO lich_su_thao_tac (nguoi_dung_id, thao_tac, doi_tuong_id, chi_tiet)
      VALUES (?, ?, ?, ?)
    ");
    return $st->execute([$u['id'], $thao_tac, $doi_tuong_id, $chi_tiet]);
  } catch (Throwable $e) {
    // Không làm gián đoạn luồng chính nếu log lỗi
    return false;
  }
}
