<?php
require __DIR__ . '/helpers.php';
require __DIR__ . '/db.php';

date_default_timezone_set('America/New_York');

// Visitors get a plain message, the details only go to the log.
set_exception_handler(function (Throwable $error): void {
  error_log((string) $error);
  http_response_code(500);
  echo 'Something went wrong. Please try again in a few minutes.';
  exit(1);
});
