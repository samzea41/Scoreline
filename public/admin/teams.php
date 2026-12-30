<?php
require __DIR__ . '/../../src/bootstrap.php';
require __DIR__ . '/../../src/auth.php';
requireLogin();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  checkCsrf();
  $id = (int) postText('id');
  $isNew = $id === 0; // the rename form sends an id, the add form doesn't
  $name = postText('name');
  $slug = postText('slug');
  $badge = strtoupper(postText('badge'));

  if ($name === '' || mb_strlen($name) > 150) {
    $errors[] = 'The name needs 1 to 150 characters.';
  }
  if ($isNew && !preg_match('/^[a-z][a-z0-9-]{1,99}$/D', $slug)) {
    $errors[] = 'The slug needs small letters, numbers and dashes, such as umaine-b.';
  }
  if ($isNew && !preg_match('/^[A-Z0-9]{2,5}$/D', $badge)) {
    $errors[] = 'The badge needs 2 to 5 letters or numbers.';
  }

  if (!$errors) {
    try {
      if ($isNew) {
        db()->prepare('INSERT INTO teams (name, slug, badge) VALUES (?, ?, ?)')
          ->execute([$name, $slug, $badge]);
      } else {
        db()->prepare('UPDATE teams SET name = ? WHERE id = ?')->execute([$name, $id]);
      }
      $_SESSION['message'] = 'Saved.';
      redirect('/admin/teams.php');
    } catch (PDOException $error) {
      if (!isDuplicate($error)) {
        throw $error;
      }
      $errors[] = 'Another team already uses this name, slug or badge.';
    }
  }
}

$teams = db()->query('SELECT id, name FROM teams ORDER BY name')->fetchAll();

$title = 'Teams admin';
$description = 'Scoreline admin.';
$active = '';
require __DIR__ . '/../../src/header.php';
?>

<main id="main">
  <h1>Teams admin</h1>
  <?php require __DIR__ . '/../../src/admin-nav.php'; ?>

  <form class="admin-form" method="post">
    <?= csrfField() ?>
    <h2>Add a team</h2>
    <label>Name <input name="name" maxlength="150" required /></label>
    <label>Slug <input name="slug" maxlength="100" required /></label>
    <label>Badge <input name="badge" maxlength="5" required /></label>
    <button type="submit">Add</button>
  </form>

  <h2>Rename a team</h2>
  <?php foreach ($teams as $team): ?>
    <form class="admin-form" method="post">
      <?= csrfField() ?>
      <input type="hidden" name="id" value="<?= $team['id'] ?>" />
      <label>Name <input name="name" value="<?= e($team['name']) ?>" maxlength="150" required /></label>
      <button type="submit">Rename</button>
    </form>
  <?php endforeach; ?>
</main>

<?php require __DIR__ . '/../../src/footer.php'; ?>
