<?php
require_once __DIR__ . '/score-rules.php';

function allMatches(): array
{
  $rows = db()->query(
    'SELECT m.id, m.played_on, m.venue, m.status, m.is_forfeit, m.score_note,
            a.name AS team_a, b.name AS team_b
     FROM matches m
     JOIN teams a ON a.id = m.team_a_id
     JOIN teams b ON b.id = m.team_b_id
     ORDER BY m.played_on, m.id'
  )->fetchAll();

  $matches = [];
  foreach ($rows as $row) {
    $row['sets'] = [];
    $matches[$row['id']] = $row;
  }

  // All sets in one query, not one query per match.
  $sets = db()->query(
    'SELECT match_id, set_number, points_a, points_b
     FROM sets
     ORDER BY match_id, set_number'
  );
  foreach ($sets as $set) {
    $matches[$set['match_id']]['sets'][] = $set;
  }

  return $matches;
}

function setsWon(array $match): array
{
  $won = ['a' => 0, 'b' => 0];
  foreach ($match['sets'] as $set) {
    // A set still being played counts for nobody.
    if (isFinishedSet($set['set_number'], $set['points_a'], $set['points_b'])) {
      $won[$set['points_a'] > $set['points_b'] ? 'a' : 'b']++;
    }
  }
  return $won;
}

// [1 => [25, 20], 2 => [14, 11]]
function setScores(array $match): array
{
  $scores = [];
  foreach ($match['sets'] as $set) {
    $scores[$set['set_number']] = [$set['points_a'], $set['points_b']];
  }
  return $scores;
}
