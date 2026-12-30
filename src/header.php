<?php
// Needs $title, $description and $active from the page.
$menu = [
  'index' => 'Live Scores',
  'schedule' => 'Schedule',
  'standings' => 'Standings',
  'teams' => 'Teams',
];

$fonts = ['inter-400-700', 'rokkitt-800', 'scoreline-logo'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?> | Scoreline</title>
  <meta name="description" content="<?= e($description) ?>" />
  <meta name="color-scheme" content="light dark" />
  <?php foreach ($fonts as $font): ?>
    <link rel="preload" href="/assets/fonts/<?= $font ?>.woff2" as="font" type="font/woff2" crossorigin />
  <?php endforeach; ?>
  <link rel="stylesheet" href="/assets/css/styles.css" />
</head>

<body>
  <a class="skip-link" href="#main">Skip to main content</a>

  <header class="site-header">
    <a class="logo" href="/index.php">Scoreline</a>
    <nav aria-label="Main">
      <ul>
        <?php foreach ($menu as $page => $label): ?>
          <li><a href="/<?= $page ?>.php" <?= $page === $active ? 'aria-current="page"' : '' ?>><?= $label ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </header>
