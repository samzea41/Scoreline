<?php
require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/matches.php';

$days = [];
foreach (allMatches() as $match) {
  $days[$match['played_on']][$match['venue']][] = $match;
}

$title = 'Schedule';
$description = 'Match days of the 2026 NECVL D3 East volleyball season';
$active = 'schedule';
require __DIR__ . '/../src/header.php';
?>

<main id="main">
  <h1>Schedule and Results</h1>

  <nav class="match-days" aria-label="Match days">
    <ul>
      <?php foreach (array_keys($days) as $day): ?>
        <li><a href="#<?= strtolower(date('M-j', strtotime($day))) ?>"><?= date('M j', strtotime($day)) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </nav>

  <?php foreach ($days as $day => $venues): ?>
    <?php $dayId = strtolower(date('M-j', strtotime($day))); ?>
    <section id="<?= $dayId ?>" aria-labelledby="<?= $dayId ?>-heading">
      <h2 id="<?= $dayId ?>-heading"><time datetime="<?= e($day) ?>"><?= longDate($day) ?></time></h2>

      <?php foreach ($venues as $venue => $matches): ?>
        <details class="event-group" open>
          <summary class="event-header">
            <span class="event-title"><?= e($venue) ?></span>
            <span class="match-count"><?= count($matches) ?><span class="sr-only"> matches</span></span>
          </summary>

          <ul class="match-list">
            <?php foreach ($matches as $match): ?>
              <?php $won = setsWon($match); ?>
              <li class="match">
                <?php if ($match['is_forfeit'] || $match['status'] !== 'final'): ?>
                  <span class="match-status"><?= $match['is_forfeit'] ? 'Forfeit' : ucfirst($match['status']) ?></span>
                <?php endif; ?>
                <?php foreach (['a' => 'b', 'b' => 'a'] as $side => $other): ?>
                  <?php $isWinner = $match['status'] === 'final' && $won[$side] > $won[$other]; ?>
                  <div class="competitor <?= $isWinner ? 'is-winner' : '' ?>">
                    <span class="team"><?= e($match["team_$side"]) ?></span>
                    <span class="sr-only">Set scores:</span>
                    <div class="set-scores">
                      <?php foreach ($match['sets'] as $set): ?>
                        <span class="<?= $set["points_$side"] < $set["points_$other"] ? 'lost' : '' ?>"><?= $set["points_$side"] ?></span>
                      <?php endforeach; ?>
                    </div>
                    <span class="sets"><?= $won[$side] ?></span>
                  </div>
                <?php endforeach; ?>
                <?php if ($match['score_note'] !== null): ?>
                  <p class="score-note">Score note: <?= e($match['score_note']) ?></p>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </details>
      <?php endforeach; ?>
    </section>
  <?php endforeach; ?>
</main>

<?php require __DIR__ . '/../src/footer.php'; ?>
