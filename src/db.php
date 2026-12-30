<?php
function db(): PDO
{
  static $pdo = null; // one connection per page

  if ($pdo === null) {
    $config = require __DIR__ . '/../config/config.php';
    $dsn = "mysql:host={$config['host']};dbname={$config['name']};charset=utf8mb4";

    $pdo = new PDO($dsn, $config['user'], $config['pass'], [
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ]);
  }

  return $pdo;
}

function isDuplicate(PDOException $error): bool
{
  return ($error->errorInfo[1] ?? 0) === 1062; // MySQL: duplicate entry
}
