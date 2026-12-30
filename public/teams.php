<?php
require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/standings.php';

$teams = standings();

$title = 'Teams';
$description = 'The teams in the 2026 NECVL D3 East volleyball conference.';
$active = 'teams';
require __DIR__ . '/../src/header.php';
?>

<main id="main">
  <h1>Teams</h1>

  <ul class="team-grid">
    <?php foreach ($teams as $index => $team): ?>
      <?php $qualified = $index < REGIONAL_SPOTS; ?>
      <li class="team-card" <?= $qualified ? 'data-status="qualified"' : '' ?>>
        <span class="team-badge" aria-hidden="true"><?= e($team['badge']) ?></span>
        <h2><?= e($team['name']) ?></h2>
        <p>
          <?= $team['matches_won'] ?> <?= $team['matches_won'] == 1 ? 'win' : 'wins' ?>,
          <?= $team['matches_lost'] ?> <?= $team['matches_lost'] == 1 ? 'loss' : 'losses' ?>
        </p>
        <?php if ($qualified): ?>
          <span class="status-badge">Regionals</span>
        <?php endif; ?>
        <a href="/standings.php#<?= e($team['slug']) ?>">See <?= e($team['name']) ?> in the standings</a>
      </li>
    <?php endforeach; ?>
  </ul>
</main>

<?php require __DIR__ . '/../src/footer.php'; ?>
