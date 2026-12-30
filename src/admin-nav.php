<nav class="admin-nav" aria-label="Admin">
  <a href="/admin/scores.php">Scores</a>
  <a href="/admin/teams.php">Teams</a>
  <a href="/admin/matches.php">Matches</a>
  <form method="post" action="/admin/logout.php">
    <?= csrfField() ?>
    <button type="submit">Log out</button>
  </form>
</nav>

<?php if (isset($_SESSION['message'])): ?>
  <p class="live-status" role="status"><?= e($_SESSION['message']) ?></p>
  <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<?php foreach ($errors as $error): ?>
  <p class="live-status" role="alert"><?= e($error) ?></p>
<?php endforeach; ?>
