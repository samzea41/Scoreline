<?php
require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/matches.php';

$matches = allMatches();

$live = array_filter($matches, fn($match) => $match['status'] === 'live');
$finals = array_filter($matches, fn($match) => $match['status'] === 'final');

// allMatches() sorts by date, so the last one has the latest day.
$latestDay = $finals ? end($finals)['played_on'] : null;
$latest = array_filter($finals, fn($match) => $match['played_on'] === $latestDay);

$title = 'Live Scores';
$description = 'Latest results for the 2026 NECVL D3 East volleyball season';
$active = 'index';
require __DIR__ . '/../src/header.php';
?>

<main id="main">
  <h1>Live Scores</h1>

  <?php if (!$live): ?>
    <p class="live-status">No matches are live right now.</p>
  <?php endif; ?>
  <p id="update-failed" class="live-status" hidden>Update failed. Showing the last scores we have.</p>

  <ul id="live-matches" class="match-list" data-ids="<?= implode(',', array_keys($live)) ?>">
    <?php foreach ($live as $match): ?>
      <li class="match"><?php require __DIR__ . '/../src/score-table.php'; ?></li>
    <?php endforeach; ?>
  </ul>

  <?php if ($latestDay !== null): ?>
    <section aria-labelledby="latest-heading">
      <h2 id="latest-heading">Latest Results</h2>
      <p><time datetime="<?= e($latestDay) ?>"><?= longDate($latestDay) ?></time></p>
      <ul class="match-list">
        <?php foreach ($latest as $match): ?>
          <li class="match"><?php require __DIR__ . '/../src/score-table.php'; ?></li>
        <?php endforeach; ?>
      </ul>
    </section>
  <?php endif; ?>
</main>

<script src="/assets/js/live.js" defer></script>

<?php require __DIR__ . '/../src/footer.php'; ?>
