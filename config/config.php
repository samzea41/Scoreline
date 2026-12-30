<?php
$config = [
  'host' => getenv('DB_HOST'),
  'name' => getenv('DB_NAME'),
  'user' => getenv('DB_USER'),
  'pass' => getenv('DB_PASS'),
];

foreach ($config as $key => $value) {
  if ($value === false || $value === '') {
    throw new RuntimeException("Missing database setting: $key");
  }
}

return $config;
