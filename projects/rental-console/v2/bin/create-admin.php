<?php
declare(strict_types=1);
// CLI-only admin creator. Passwords are hashed with PHP's password_hash().
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/bootstrap.php';
$name=$argv[1]??'';$username=$argv[2]??'';$password=$argv[3]??'';
if($name===''||$username===''||strlen($password)<12){fwrite(STDERR,"Usage: php bin/create-admin.php \"Nama Admin\" username \"Password-min-12-karakter\"\n");exit(1);}
$q=$pdo->prepare("SELECT id FROM roles WHERE role_key='admin'");$q->execute();$roleId=$q->fetchColumn();
if(!$roleId){fwrite(STDERR,"Role admin tidak ditemukan. Import schema.sql terlebih dahulu.\n");exit(1);}
$st=$pdo->prepare("INSERT INTO users(role_id,full_name,username,password_hash) VALUES(?,?,?,?)");
$st->execute([$roleId,$name,$username,password_hash($password,PASSWORD_DEFAULT)]);
fwrite(STDOUT,"Admin berhasil dibuat: ".$username."\n");
