<?php
// Run by cron. Only reports bad results, never changes a score.
require __DIR__ . '/bootstrap.php';
require __DIR__ . '/matches.php';

function finishRun(string $runId, string $status, string $message): void
{
  db()->prepare('UPDATE job_runs SET finished_at = ?, status = ?, message = ? WHERE id = ?')
    ->execute([date('Y-m-d H:i:s'), $status, $message, $runId]);
}

// Saved before the work starts, so a run that dies still shows as running.
db()->prepare('INSERT INTO job_runs (job, started_at) VALUES (?, ?)')
  ->execute(['check-results', date('Y-m-d H:i:s')]);
$runId = db()->lastInsertId();

try {
  $problems = [];
  foreach (allMatches() as $id => $match) {
    foreach (scoreErrors($match['status'], setScores($match)) as $error) {
      $problems[] = "Match $id: $error";
    }
    if ($match['status'] === 'live' && $match['played_on'] < date('Y-m-d')) {
      $problems[] = "Match $id: still live after its match day.";
    }
  }

  $message = $problems ? implode("\n", $problems) : 'No problems found.';
  finishRun($runId, $problems ? 'problems' : 'ok', $message);
  echo $message . PHP_EOL;
} catch (Throwable $error) {
  finishRun($runId, 'failed', $error->getMessage());
  throw $error;
}
