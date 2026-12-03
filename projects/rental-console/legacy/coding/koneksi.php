<?php
/**
 * Database connection.
 * Configure DB_HOST, DB_NAME, DB_USER and DB_PASS in the server environment.
 */
mysqli_report(MYSQLI_REPORT_OFF);

$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbName = getenv('DB_NAME') ?: 'rentalconsole';
$dbUser = getenv('DB_USER') ?: 'rental_app';
$dbPass = getenv('DB_PASS');

if ($dbPass === false) {
    $dbPass = '';
}

$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($mysqli->connect_errno) {
    error_log('Rental Console database connection failed: ' . $mysqli->connect_error);
    http_response_code(503);
    exit('Layanan database sedang tidak tersedia.');
}
$mysqli->set_charset('utf8mb4');
