<?php
require __DIR__ . '/../../src/bootstrap.php';
require __DIR__ . '/../../src/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  checkCsrf();

  $stmt = db()->prepare('SELECT id, password_hash FROM admins WHERE username = ?');
  $stmt->execute([postText('username')]);
  $admin = $stmt->fetch();

  $password = $_POST['password'] ?? ''; // not trimmed, a space can be part of it

  if ($admin && is_string($password) && password_verify($password, $admin['password_hash'])) {
    session_regenerate_id(true); // against session fixation
    $_SESSION['admin_id'] = $admin['id'];
    unset($_SESSION['csrf_token']);
    redirect('/admin/scores.php');
  }

  $error = 'Wrong name or password.';
}

$title = 'Admin login';
$description = 'Scoreline admin login.';
$active = '';
require __DIR__ . '/../../src/header.php';
?>

<main id="main">
  <h1>Admin login</h1>

  <?php if ($error !== ''): ?>
    <p class="live-status" role="alert"><?= e($error) ?></p>
  <?php endif; ?>

  <form class="admin-form" method="post">
    <?= csrfField() ?>
    <label>Name <input name="username" autocomplete="username" required /></label>
    <label>Password <input type="password" name="password" autocomplete="current-password" required /></label>
    <button type="submit">Log in</button>
  </form>
</main>

<?php require __DIR__ . '/../../src/footer.php'; ?>
