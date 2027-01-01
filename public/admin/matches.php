<?php
require __DIR__ . '/../../src/bootstrap.php';
require __DIR__ . '/../../src/auth.php';
requireLogin();

$errors = [];
$teamA = 0;
$teamB = 0;
$playedOn = '';
$venue = '';
$teams = db()->query('SELECT id, name FROM teams ORDER BY name')->fetchAll(PDO::FETCH_KEY_PAIR);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  checkCsrf();
  $teamA = (int) postText('team_a_id');
  $teamB = (int) postText('team_b_id');
  $playedOn = postText('played_on');
  $venue = postText('venue');

  if (!isset($teams[$teamA], $teams[$teamB]) || $teamA === $teamB) {
    $errors[] = 'Choose two different teams.';
  }  
  $date = DateTime::createFromFormat('!Y-m-d', $playedOn);
  if (!$date || $date->format('Y-m-d') !== $playedOn) {
    $errors[] = 'Choose a real date.';
  }
  if ($venue === '' || mb_strlen($venue) > 150) {
    $errors[] = 'The venue needs 1 to 150 characters.';
  }

  if (!$errors) {
    db()->prepare('INSERT INTO matches (played_on, venue, team_a_id, team_b_id) VALUES (?, ?, ?, ?)')
      ->execute([$playedOn, $venue, $teamA, $teamB]);
    $_SESSION['message'] = 'Match created.';
    redirect('/admin/matches.php');
  }
}

$title = 'Matches admin';
$description = 'Scoreline admin.';
$active = '';
require __DIR__ . '/../../src/header.php';
?>

<main id="main">
  <h1>Matches admin</h1>
  <?php require __DIR__ . '/../../src/admin-nav.php'; ?>

  <form class="admin-form" method="post">
    <?= csrfField() ?>
    <h2>Create a match</h2>
    <?php foreach (['a' => 'Team A', 'b' => 'Team B'] as $side => $label): ?>
    <?php $chosen = $side === 'a' ? $teamA : $teamB; ?>
      <label><?= $label ?>
        <select name="team_<?= $side ?>_id">
          <?php foreach ($teams as $id => $name): ?>
          <option value="<?= $id ?>" <?= $id === $chosen ? 'selected' : '' ?>><?= e($name) ?></option>        
          <?php endforeach; ?>
        </select>
      </label>
    <?php endforeach; ?>
    <label>Date <input type="date" name="played_on" value="<?= e($playedOn) ?>" required /></label>
    <label>Venue <input name="venue" value="<?= e($venue) ?>" maxlength="150" required /></label>
    <button type="submit">Create</button>
  </form>
</main>

<?php require __DIR__ . '/../../src/footer.php'; ?>
