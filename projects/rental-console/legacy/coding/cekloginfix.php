<?php
/**
 * Secure login endpoint.
 * Existing MD5/plain-text demo passwords must be reset and re-created with password_hash().
 */
session_start();
require_once __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.html');
    exit;
}

$username = trim($_POST['user'] ?? '');
$password = $_POST['pwd'] ?? '';

if ($username === '' || $password === '' || strlen($username) > 40 || strlen($password) > 1024) {
    header('Location: ../index.html?login=failed');
    exit;
}

$stmt = $mysqli->prepare('SELECT id_petugas, nama_petugas, pass_petugas FROM petugas WHERE user_petugas = ? LIMIT 1');
if (!$stmt) {
    error_log('Rental Console login prepare failed: ' . $mysqli->error);
    http_response_code(503);
    exit('Login sementara tidak tersedia.');
}

$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result ? $result->fetch_assoc() : null;
$stmt->close();

if (!$user || !password_verify($password, $user['pass_petugas'])) {
    header('Location: ../index.html?login=failed');
    exit;
}

session_regenerate_id(true);
$_SESSION['id_petugas'] = (int) $user['id_petugas'];
$_SESSION['nama_petugas'] = $user['nama_petugas'];
header('Location: datarental.php');
exit;
