<?php
// docker compose exec web php src/create-admin.php
require __DIR__ . '/bootstrap.php';

echo 'Username: ';
$username = trim((string) fgets(STDIN));

// Hide the password while it is typed.
echo 'Password (at least 15 characters): ';
shell_exec('stty -echo');
$password = rtrim((string) fgets(STDIN), "\r\n");
shell_exec('stty echo');
echo PHP_EOL;

if ($username === '' || strlen($password) < 15) {
  echo 'Not saved: the name is empty or the password is too short.' . PHP_EOL;
  exit(1);
}

try {
  db()->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)')
    ->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
} catch (PDOException $error) {
  if (!isDuplicate($error)) {
    throw $error;
  }
  echo 'Not saved: this name is already taken.' . PHP_EOL;
  exit(1);
}

echo 'Admin created.' . PHP_EOL;
