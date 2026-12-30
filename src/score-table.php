<?php
// Needs $match from the page. live.js finds the cells by data-score.
$won = setsWon($match);
?>
<p class="match-status"><?= $match['is_forfeit'] ? 'Forfeit' : ucfirst($match['status']) ?></p>
<table class="score-table">
  <caption><?= e($match['team_a']) ?> vs <?= e($match['team_b']) ?></caption>
  <thead>
    <tr>
      <th scope="col">Teams</th>
      <th scope="col">Sets Won</th>
      <?php foreach ($match['sets'] as $set): ?>
        <th scope="col">Set <?= $set['set_number'] ?></th>
      <?php endforeach; ?>
    </tr>
  </thead>
  <tbody>
    <?php foreach (['a' => 'b', 'b' => 'a'] as $side => $other): ?>
      <tr>
        <th scope="row"><?= e($match["team_$side"]) ?></th>
        <td data-score="<?= $match['id'] ?>-won-<?= $side ?>"><?= $won[$side] ?></td>
        <?php foreach ($match['sets'] as $set): ?>
          <?php $isLost = $match['status'] === 'final' && $set["points_$side"] < $set["points_$other"]; ?>
          <td data-score="<?= $match['id'] ?>-<?= $set['set_number'] ?>-<?= $side ?>" class="<?= $isLost ? 'lost' : '' ?>"><?= $set["points_$side"] ?></td>
        <?php endforeach; ?>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php if ($match['score_note'] !== null): ?>
  <p class="score-note">Score note: <?= e($match['score_note']) ?></p>
<?php endif; ?>
