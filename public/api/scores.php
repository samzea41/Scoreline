<?php
require __DIR__ . '/../../src/bootstrap.php';
require __DIR__ . '/../../src/matches.php';

$live = array_filter(allMatches(), fn($match) => $match['status'] === 'live');

// Same keys as data-score in score-table.php.
$scores = [];
foreach ($live as $id => $match) {
  foreach (setsWon($match) as $side => $won) {
    $scores["$id-won-$side"] = $won;
  }
  foreach ($match['sets'] as $set) {
    $scores["$id-{$set['set_number']}-a"] = $set['points_a'];
    $scores["$id-{$set['set_number']}-b"] = $set['points_b'];
  }
}

header('Content-Type: application/json');
header('Cache-Control: no-store');
echo json_encode([
  'ids' => implode(',', array_keys($live)),
  'scores' => (object) $scores,
]);
