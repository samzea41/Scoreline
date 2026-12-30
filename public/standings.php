<?php
require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/standings.php';

$teams = standings();
$groups = [
  'qualified-group' => array_slice($teams, 0, REGIONAL_SPOTS),
  'non-qualified-group' => array_slice($teams, REGIONAL_SPOTS),
];
$rank = 0;

$title = 'Standings';
$description = 'Standings for the 2026 NECVL D3 East volleyball season.';
$active = 'standings';
require __DIR__ . '/../src/header.php';
?>

<main id="main">
  <h1>Standings</h1>

  <div class="table-wrapper" tabindex="0" role="region" aria-label="Standings table">
    <table class="standings">
      <caption>NECVL D3 East, ranked by matches won</caption>
      <thead>
        <tr>
          <th scope="col">Rank</th>
          <th scope="col">Team</th>
          <th scope="col">Won</th>
          <th scope="col">Lost</th>
          <th scope="col">Sets won</th>
          <th scope="col">Sets lost</th>
          <th scope="col">Points for</th>
          <th scope="col">Points against</th>
          <th scope="col">Status</th>
        </tr>
      </thead>
      <?php foreach ($groups as $group => $rows): ?>
        <tbody class="<?= $group ?>">
          <?php foreach ($rows as $team): ?>
            <tr id="<?= e($team['slug']) ?>">
              <td><?= ++$rank ?></td>
              <th scope="row"><?= e($team['name']) ?></th>
              <td><?= $team['matches_won'] ?></td>
              <td><?= $team['matches_lost'] ?></td>
              <td><?= $team['sets_won'] ?></td>
              <td><?= $team['sets_lost'] ?></td>
              <td><?= $team['points_for'] ?></td>
              <td><?= $team['points_against'] ?></td>
              <td>
                <?php if ($rank <= REGIONAL_SPOTS): ?>
                  <span class="status-badge">Regionals</span>
                <?php else: ?>
                  <span aria-hidden="true">—</span><span class="sr-only">Not invited</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      <?php endforeach; ?>
    </table>
  </div>

  <p>The top <?= REGIONAL_SPOTS ?> teams were invited to regionals.</p>
</main>

<?php require __DIR__ . '/../src/footer.php'; ?>
