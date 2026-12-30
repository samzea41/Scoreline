<?php
require __DIR__ . '/../../src/bootstrap.php';
require __DIR__ . '/../../src/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  checkCsrf();
  $_SESSION = [];
  session_destroy();
}

redirect('/admin/login.php');
