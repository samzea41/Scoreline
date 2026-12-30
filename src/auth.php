<?php
ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
  'path' => '/',
  'httponly' => true,
  'samesite' => 'Lax',
  // TODO v1.1: 'secure' => true, once the site runs on HTTPS
]);
session_start();

function redirect(string $address): never
{
  header("Location: $address");
  exit;
}

function requireLogin(): void
{
  if (!isset($_SESSION['admin_id'])) {
    redirect('/admin/login.php');
  }
}

function csrfToken(): string
{
  $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
  return $_SESSION['csrf_token'];
}

function csrfField(): string
{
  return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '" />';
}

function checkCsrf(): void
{
  $sent = $_POST['csrf_token'] ?? '';

  if (!is_string($sent) || !hash_equals(csrfToken(), $sent)) {
    http_response_code(403);
    exit('This form has expired. Go back, reload the page and try again.');
  }
}

// A field can also arrive as an array (name[]=x), treat that as empty.
function postText(string $name): string
{
  $value = $_POST[$name] ?? '';
  return is_string($value) ? trim($value) : '';
}
