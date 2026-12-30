<?php
// Best of 3. Sets 1 and 2 go to 25, set 3 to 15. Win by 2, no cap.

function setTarget(int $number): int
{
  return $number === 3 ? 15 : 25;
}

function isFinishedSet(int $number, int $a, int $b): bool
{
  $target = setTarget($number);
  $high = max($a, $b);
  $low = min($a, $b);

  if ($high === $target) {
    return $low <= $target - 2;
  }
  // Past the target a set ends as soon as the lead is 2, so 30-27 can't happen.
  return $high > $target && $high - $low === 2;
}

function isPossibleSet(int $number, int $a, int $b): bool
{
  return max($a, $b) <= setTarget($number) || abs($a - $b) <= 2;
}

// $sets looks like [1 => [25, 20], 2 => [14, 11]]
function scoreErrors(string $status, array $sets): array
{
  if (!in_array($status, ['scheduled', 'live', 'final'], true)) {
    return ['Choose a status.'];
  }
  if ($status === 'scheduled') {
    return $sets ? ['A scheduled match has no scores yet.'] : [];
  }

  $errors = [];
  $won = ['a' => 0, 'b' => 0];
  $expected = 1;

  foreach ($sets as $number => [$a, $b]) {
    if ($number !== $expected) {
      return ["Fill in set $expected before set $number."];
    }
    $expected++;

    if (max($won) === 2) {
      $errors[] = "Set $number can't be played, the match was already won.";
    }

    $isLastSet = $number === count($sets);
    if (isFinishedSet($number, $a, $b)) {
      $won[$a > $b ? 'a' : 'b']++;
    } elseif ($status === 'final' || !$isLastSet) {
      $errors[] = "Set $number: $a-$b is not a finished score.";
    } elseif (!isPossibleSet($number, $a, $b)) {
      $errors[] = "Set $number: $a-$b can't happen.";
    }
  }

  if ($status === 'final' && max($won) < 2) {
    $errors[] = 'A final match needs a team with 2 sets.';
  }

  return $errors;
}
