<?php
declare(strict_types=1);
// Copy to config.php; never commit real credentials.
return [
 'db' => [
  'host' => getenv('DB_HOST') ?: '127.0.0.1',
  'name' => getenv('DB_NAME') ?: 'rental_console',
  'user' => getenv('DB_USER') ?: 'rental_app',
  'pass' => getenv('DB_PASS') ?: '',
  'charset' => 'utf8mb4',
 ],
 // Must point OUTSIDE the public web directory. Example: C:/rental-private/identity
 'private_upload_dir' => getenv('PRIVATE_UPLOAD_DIR') ?: dirname(__DIR__, 3) . '/private/rental-console/identity',
 'max_upload_bytes' => 2 * 1024 * 1024,
 'timezone' => 'Asia/Jakarta',
];