<?php
// Uploaded identity images are stored privately outside the public directory.
return ['default'=>env('FILESYSTEM_DISK','local'),'disks'=>['local'=>['driver'=>'local','root'=>env('PRIVATE_UPLOAD_DIR',storage_path('../private/identity')),'throw'=>false],'public'=>['driver'=>'local','root'=>storage_path('app/public'),'url'=>env('APP_URL').'/storage','visibility'=>'public']],'links'=>[public_path('storage')=>storage_path('app/public')]];
