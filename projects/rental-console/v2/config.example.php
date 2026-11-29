<?php
declare(strict_types=1);
return [
 'db'=>[
  'host'=>getenv('DB_HOST')?:'127.0.0.1',
  'name'=>getenv('DB_NAME')?:'rental_console',
  'user'=>getenv('DB_USER')?:'rental_app',
  'pass'=>getenv('DB_PASS')?:'',
  'charset'=>'utf8mb4',
 ],
 // Set explicitly to a directory OUTSIDE the public web root.
 'private_upload_dir'=>getenv('PRIVATE_UPLOAD_DIR')?:sys_get_temp_dir().'/rental-console-private',
 'max_upload_bytes'=>2*1024*1024,
 'timezone'=>'Asia/Jakarta',
];