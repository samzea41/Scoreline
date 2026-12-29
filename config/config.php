<?php
// Collect the 4 settings that compose.yaml passes to the web container.
$config = [
  'host' => getenv('DB_HOST'),
  'name' => getenv('DB_NAME'),
  'user' => getenv('DB_USER'),
  'pass' => getenv('DB_PASS'), 
];

// Stop at once if one is missing, getenv() gives false when a name doesn't exist.
foreach ($config as $key => $value) {
  if($value === false or $value === '') {
    throw new RuntimeException("Missing database settings: $value");
  }
}

// Hand the finished list to the file that required this one.
return $config;
