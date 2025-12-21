<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

function current_user(): ?array {
  return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool {
  return !empty($_SESSION['user']);
}

function require_login(): void {
  if (!is_logged_in()) {
    redirect('dang_nhap.php');
  }
}

function require_role(array $roles): void {
  require_login();
  $u = current_user();
  $vai_tro = $u['vai_tro'] ?? '';
  if (!in_array($vai_tro, $roles, true)) {
    http_response_code(403);
    echo "Khong co quyen truy cap.";
    exit;
  }
}
