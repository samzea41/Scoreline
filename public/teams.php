<?php
require __DIR__ . '/../src/bootstrap.php';

// Ask MySQL first. If it fails, no half-finished page has been sent yet.
$teams = db()->query('SELECT name, slug, badge FROM teams ORDER BY id')->fetchAll();

$title = 'Teams';
$description = 'The teams in the 2026 NECVL D3 East volleyball conference.';
$active = 'teams';
require __DIR__ . '/../src/header.php';
?>

<main id="main">
  <h1>Teams</h1>

  <ul class="team-grid">
    <?php foreach ($teams as $team): ?>
      <li class="team-card">
        <span class="team-badge" aria-hidden="true"><?= e($team['badge']) ?></span>
        <h2><?= e($team['name']) ?></h2>
        <a href="/standings.php#<?= e($team['slug']) ?>">See <?= e($team['name']) ?> in the standings</a>
      </li>
    <?php endforeach; ?>
  </ul>
</main>

<?php require __DIR__ . '/../src/footer.php'; ?>