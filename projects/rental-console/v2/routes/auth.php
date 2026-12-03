<?php
// Login/logout handlers. Included before require_login() in index.php.
if($r==='login'){
 if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$q=$pdo->prepare("SELECT u.id,u.full_name,u.username,u.password_hash,u.is_active,ro.role_key FROM users u JOIN roles ro ON ro.id=u.role_id WHERE u.username=? LIMIT 1");$q->execute([trim($_POST['username']??'')]);$a=$q->fetch();
  if($a && $a['is_active'] && password_verify($_POST['password']??'',$a['password_hash'])){session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$a['id'],'name'=>$a['full_name'],'role'=>$a['role_key']];$pdo->prepare("UPDATE users SET last_login_at=NOW() WHERE id=?")->execute([$a['id']]);go('?r=dashboard');}
  usleep(350000);flash('Username atau password salah.');go('?r=login');
 }
 page('Login','<section class="auth"><div class="eyebrow">OPERATIONS PORTAL</div><h1>Masuk ke Rental Console</h1><p class="muted">Gunakan akun admin atau staff yang sudah terdaftar.</p><form method="post"><input type="hidden" name="csrf" value="'.e(csrf_token()).'"><label>Username<input name="username" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button>Masuk</button></form></section>');
}

if($r==='logout'){$_SESSION=[];session_destroy();go('?r=login');}
