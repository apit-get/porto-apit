<?php
declare(strict_types=1);
// Shared setup: configuration, secure session, PDO connection, helpers, and page layout.
$config = require __DIR__ . '/config.php';
date_default_timezone_set($config['timezone'] ?? 'Asia/Jakarta');
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_name('rental_console_session');
session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$isHttps,'httponly'=>true,'samesite'=>'Lax']);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Cache-Control: no-store');
$dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s',$config['db']['host'],$config['db']['name'],$config['db']['charset']);
$pdo = new PDO($dsn,$config['db']['user'],$config['db']['pass'],[
 PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
 PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
 PDO::ATTR_EMULATE_PREPARES=>false,
]);
function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function money(float|int|string $n): string { return 'Rp '.number_format((float)$n,0,',','.'); }
function go(string $url): never { header('Location: '.$url); exit; }
function csrf_token(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')) { http_response_code(419); exit('Sesi formulir kedaluwarsa. Muat ulang halaman.'); } }
function user(): ?array { return $_SESSION['user']??null; }
function require_login(): void { if(!user()) go('?r=login'); }
function require_admin(): void { require_login(); if((user()['role']??'')!=='admin'){http_response_code(403);exit('Akses admin diperlukan.');} }
function flash(string $msg): void { $_SESSION['flash']=$msg; }
function take_flash(): string { $m=$_SESSION['flash']??''; unset($_SESSION['flash']); return $m; }
// Global navigation and shared page shell. Add menu links here when adding routes.\nfunction layout(string $title,string $content): void {
 $u=user(); $msg=take_flash();
 echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' · Rental Console</title><link rel="stylesheet" href="assets/style.css"></head><body><header class="top"><a class="brand" href="?r=dashboard">RENTAL<span>CONSOLE</span></a>';
 if($u){echo '<nav><a href="?r=dashboard">Dashboard</a><a href="?r=units">Inventaris</a><a href="?r=unit-status">Status Sewa</a><a href="?r=customers">Penyewa</a><a href="?r=rentals">Transaksi</a>'.(($u['role']==='admin')?'<a href="?r=rates">Tarif</a><a href="?r=staff">Pengguna</a>':'').'</nav><div class="who">'.e($u['name']).' · <a href="?r=logout">Keluar</a></div>';}
 echo '</header><main class="wrap">'.($msg?'<div class="flash">'.e($msg).'</div>':'').$content.'</main><footer>Rental Console V2 · Data penyewa dan identitas bersifat rahasia.</footer></body></html>';
}
function page(string $title,string $body): never { layout($title,$body); exit; }
