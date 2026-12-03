<?php
declare(strict_types=1);

// Main entry point: authenticate first, then load the handler for the selected menu.
require __DIR__.'/bootstrap.php';
$r=$_GET['r']??(user()?'dashboard':'login');

// Login and logout must run before the authentication gate.
require __DIR__.'/routes/auth.php';
require_login();

// Keep this list in sync with the route handlers under routes/.
foreach (['dashboard','units','unit-status','customers','identity-photo','rates','new-rental','rentals','rental','print','staff'] as $routeFile) {
    require __DIR__.'/routes/'.$routeFile.'.php';
}

http_response_code(404);
page('Tidak ditemukan','<h1>Halaman tidak ditemukan</h1>');
