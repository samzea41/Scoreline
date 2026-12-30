<?php
require __DIR__ . '/../../src/bootstrap.php';
require __DIR__ . '/../../src/auth.php';
require __DIR__ . '/../../src/matches.php';
requireLogin();

$errors = [];
$matches = allMatches();
$id = (int) ($_GET['id'] ?? 0);
$match = $matches[$id] ?? null;

if ($match !== null) {
  $status = $match['status'];
  $scores = setScores($match);
}

if ($match !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
  checkCsrf();
  $status = postText('status');
  $scores = [];

  foreach ([1, 2, 3] as $number) {
    $a = postText("a$number");
    $b = postText("b$number");
    if ($a === '' && $b === '') {
      continue; // not played
    }
    if (!ctype_digit($a) || !ctype_digit($b) || (int) $a > 99 || (int) $b > 99) {
      $errors[] = "Set $number needs two whole numbers from 0 to 99.";
      continue;
    }
    $scores[$number] = [(int) $a, (int) $b];
  }

  if (!$errors) {
    $errors = scoreErrors($status, $scores);
  }

  if (!$errors) {
    $pdo = db();
    $pdo->beginTransaction();
    try {
      $pdo->prepare('UPDATE matches SET status = ? WHERE id = ?')->execute([$status, $id]);
      $pdo->prepare('DELETE FROM sets WHERE match_id = ?')->execute([$id]);

      $insert = $pdo->prepare('INSERT INTO sets (match_id, set_number, points_a, points_b) VALUES (?, ?, ?, ?)');
      foreach ($scores as $number => [$a, $b]) {
        $insert->execute([$id, $number, $a, $b]);
      }
      $pdo->commit();
    } catch (Throwable $error) {
      $pdo->rollBack();
      throw $error;
    }

    $_SESSION['message'] = 'Saved.';
    redirect("/admin/scores.php?id=$id");
  }
}

$title = 'Enter scores';
$description = 'Scoreline admin.';
$active = '';
require __DIR__ . '/../../src/header.php';
?>

<main id="main">
  <h1>Enter scores</h1>
  <?php require __DIR__ . '/../../src/admin-nav.php'; ?>

  <?php if ($match !== null): ?>
    <form class="admin-form" method="post">
      <?= csrfField() ?>
      <h2><?= e($match['team_a']) ?> vs <?= e($match['team_b']) ?></h2>
      <label>Status
        <select name="status">
          <?php foreach (['scheduled', 'live', 'final'] as $option): ?>
            <option <?= $option === $status ? 'selected' : '' ?>><?= $option ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <?php foreach ([1, 2, 3] as $number): ?>
        <fieldset>
          <legend>Set <?= $number ?></legend>
          <?php foreach (['a', 'b'] as $place => $side): ?>
            <label><?= e($match["team_$side"]) ?>
              <input name="<?= $side . $number ?>" type="number" min="0" max="99" value="<?= $scores[$number][$place] ?? '' ?>" />
            </label>
          <?php endforeach; ?>
        </fieldset>
      <?php endforeach; ?>
      <button type="submit">Save</button>
    </form>
  <?php endif; ?>

  <h2>All matches</h2>
  <ul>
    <?php foreach (array_reverse($matches) as $row): ?>
      <li><a href="/admin/scores.php?id=<?= $row['id'] ?>"><?= e($row['played_on']) ?>: <?= e($row['team_a']) ?> vs <?= e($row['team_b']) ?></a> (<?= $row['status'] ?>)</li>
    <?php endforeach; ?>
  </ul>
</main>

<?php require __DIR__ . '/../../src/footer.php'; ?>
