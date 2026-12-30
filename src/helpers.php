<?php
// Escape text before printing it in HTML.
function e(string|int|null $value): string
{
  return htmlspecialchars((string) $value);
}

function longDate(string $date): string
{
  return date('F j, Y', strtotime($date));
}
