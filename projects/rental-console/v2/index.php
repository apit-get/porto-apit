<?php
declare(strict_types=1);
require __DIR__.'/bootstrap.php';
$r=$_GET['r']??(user()?'dashboard':'login');

if($r==='login'){
 if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$q=$pdo->prepare("SELECT u.id,u.full_name,u.username,u.password_hash,u.is_active,ro.role_key FROM users u JOIN roles ro ON ro.id=u.role_id WHERE u.username=? LIMIT 1");$q->execute([trim($_POST['username']??'')]);$a=$q->fetch();
  if($a && $a['is_active'] && password_verify($_POST['password']??'',$a['password_hash'])){session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$a['id'],'name'=>$a['full_name'],'role'=>$a['role_key']];$pdo->prepare("UPDATE users SET last_login_at=NOW() WHERE id=?")->execute([$a['id']]);go('?r=dashboard');}
  usleep(350000);flash('Username atau password salah.');go('?r=login');
 }
 page('Login','<section class="auth"><div class="eyebrow">OPERATIONS PORTAL</div><h1>Masuk ke Rental Console</h1><p class="muted">Gunakan akun admin atau staff yang sudah terdaftar.</p><form method="post"><input type="hidden" name="csrf" value="'.e(csrf_token()).'"><label>Username<input name="username" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button>Masuk</button></form></section>');
}
if($r==='logout'){$_SESSION=[];session_destroy();go('?r=login');}
require_login();

if($r==='dashboard'){
 $stats=[];
 $stats['units']=$pdo->query("SELECT COUNT(*) FROM console_units WHERE availability_status<>'inactive'")->fetchColumn();
 $stats['available']=$pdo->query("SELECT COUNT(*) FROM console_units WHERE availability_status='available'")->fetchColumn();
 $stats['active']=$pdo->query("SELECT COUNT(*) FROM rentals WHERE rental_status IN ('active','overdue')")->fetchColumn();
 $stats['customers']=$pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
 $statusRows=$pdo->query("SELECT rental_status,COUNT(*) AS total FROM rentals GROUP BY rental_status")->fetchAll();
 $statusCounts=['active'=>0,'overdue'=>0,'returned'=>0,'cancelled'=>0,'reserved'=>0];
 foreach($statusRows as $row)if(isset($statusCounts[$row['rental_status']]))$statusCounts[$row['rental_status']]=(int)$row['total'];
 $dailyRows=$pdo->query("SELECT DATE(created_at) AS day,COUNT(*) AS total FROM rentals WHERE created_at>=DATE_SUB(CURDATE(),INTERVAL 6 DAY) GROUP BY DATE(created_at)")->fetchAll();
 $dailyCounts=[];foreach($dailyRows as $row)$dailyCounts[$row['day']]=(int)$row['total'];
 $trend=[];for($i=6;$i>=0;$i--){$day=date('Y-m-d',strtotime("-$i days"));$trend[]=['label'=>date('D',strtotime($day)),'value'=>$dailyCounts[$day]??0];}
 $recent=$pdo->query("SELECT r.id,r.rental_code,r.rental_status,r.grand_total,c.full_name FROM rentals r JOIN customers c ON c.id=r.customer_id ORDER BY r.id DESC LIMIT 8")->fetchAll();
 $b='<div class="hero"><div><div class="eyebrow">CONTROL CENTER</div><h1>Dashboard operasional</h1><p>Pantau unit, penyewa, dan transaksi rental.</p></div><a class="btn" href="?r=new-rental">+ Rental baru</a></div><div class="stats">';
 foreach(['units'=>'Total unit','available'=>'Unit tersedia','active'=>'Sedang disewa','customers'=>'Total penyewa'] as $k=>$label)$b.='<article class="stat"><small>'.e($label).'</small><strong>'.(int)$stats[$k].'</strong></article>';
 $b.='</div><div class="dashboard-charts"><section class="panel chart-panel"><div class="section-head"><div><h2>Rental baru</h2><small>7 hari terakhir</small></div></div><div class="bar-chart" role="img" aria-label="Jumlah rental baru selama 7 hari terakhir">';
 $max=max(1,...array_column($trend,'value'));
 foreach($trend as $day){$height=max(5,(int)round(($day['value']/$max)*100));$b.='<div class="bar-column"><strong>'.(int)$day['value'].'</strong><div class="bar-track"><span style="height:'.$height.'%"></span></div><small>'.e($day['label']).'</small></div>';}
 $b.='</div></section><section class="panel chart-panel"><div class="section-head"><div><h2>Status rental</h2><small>Ringkasan seluruh transaksi</small></div></div><div class="status-chart">';
 foreach(['active'=>'Aktif','overdue'=>'Terlambat','returned'=>'Dikembalikan','cancelled'=>'Dibatalkan','reserved'=>'Reservasi'] as $key=>$label)$b.='<div class="status-row"><span class="status-dot status-'.e($key).'"></span><span>'.e($label).'</span><strong>'.(int)$statusCounts[$key].'</strong></div>';
 $b.='</div></section></div><section class="panel"><div class="section-head"><h2>Transaksi terbaru</h2><a href="?r=rentals">Lihat semua →</a></div><div class="tablewrap"><table><tr><th>Kode</th><th>Penyewa</th><th>Status</th><th>Total</th></tr>';
 foreach($recent as $x)$b.='<tr><td><a href="?r=rental&id='.(int)$x['id'].'">'.e($x['rental_code']).'</a></td><td>'.e($x['full_name']).'</td><td>'.e($x['rental_status']).'</td><td>'.money($x['grand_total']).'</td></tr>';
 $b.='</table></div></section>';page('Dashboard',$b);
}

if($r==='units'){
 if($_SERVER['REQUEST_METHOD']==='POST'){require_admin();verify_csrf();$pdo->prepare("INSERT INTO console_units(console_type_id,asset_code,serial_number,condition_status,availability_status,notes) VALUES(?,?,?,?,?,?)")->execute([(int)$_POST['type_id'],trim($_POST['asset_code']),trim($_POST['serial_number'])?:null,$_POST['condition'],$_POST['status'],trim($_POST['notes'])]);flash('Unit inventaris berhasil ditambahkan.');go('?r=units');}
 $types=$pdo->query("SELECT * FROM console_types WHERE is_active=1 ORDER BY type_name")->fetchAll();
 $rows=$pdo->query("SELECT u.*,t.type_name FROM console_units u JOIN console_types t ON t.id=u.console_type_id ORDER BY u.id DESC")->fetchAll();
 $b='<div class="hero"><div><div class="eyebrow">ASSET MANAGEMENT</div><h1>Inventaris console</h1><p>Kelola unit fisik satu per satu agar bentrok jadwal dapat dicegah.</p></div></div>';
 if(user()['role']==='admin'){$b.='<section class="panel"><h2>Tambah unit</h2><form method="post" class="gridform"><input type="hidden" name="csrf" value="'.e(csrf_token()).'"><label>Jenis console<select name="type_id">';foreach($types as $t)$b.='<option value="'.$t['id'].'">'.e($t['type_name']).'</option>';$b.='</select></label><label>Kode aset<input name="asset_code" required placeholder="PS5-001"></label><label>Serial number<input name="serial_number"></label><label>Kondisi<select name="condition"><option>good</option><option>excellent</option><option>fair</option><option>maintenance</option><option>damaged</option></select></label><label>Status<select name="status"><option>available</option><option>maintenance</option><option>inactive</option></select></label><label>Catatan<input name="notes"></label><button>Simpan unit</button></form></section>';}
 $b.='<section class="panel"><h2>Daftar unit</h2><div class="tablewrap"><table><tr><th>Kode aset</th><th>Console</th><th>Kondisi</th><th>Status</th><th>Serial</th></tr>';foreach($rows as $x)$b.='<tr><td>'.e($x['asset_code']).'</td><td>'.e($x['type_name']).'</td><td>'.e($x['condition_status']).'</td><td>'.e($x['availability_status']).'</td><td>'.e($x['serial_number']??'-').'</td></tr>';$b.='</table></div></section>';page('Inventaris',$b);
}


if($r==='unit-status'){
 $filter=$_GET['status']??'all';
 $allowed=['all','rented','available','maintenance','inactive'];
 if(!in_array($filter,$allowed,true))$filter='all';
 $where=$filter==='all'?'':" WHERE cu.availability_status=?";
 $sql="SELECT cu.id,cu.asset_code,cu.availability_status,cu.condition_status,ct.type_name,r.id AS rental_id,r.rental_code,r.rental_status,r.due_at,c.full_name AS customer_name
 FROM console_units cu JOIN console_types ct ON ct.id=cu.console_type_id
 LEFT JOIN rental_items ri ON ri.console_unit_id=cu.id
 LEFT JOIN rentals r ON r.id=ri.rental_id AND r.rental_status IN ('active','overdue')
 LEFT JOIN customers c ON c.id=r.customer_id".$where."
 ORDER BY FIELD(cu.availability_status,'rented','available','maintenance','inactive'),ct.type_name,cu.asset_code";
 $q=$pdo->prepare($sql);$filter==='all'?$q->execute():$q->execute([$filter]);$rows=$q->fetchAll();
 $counts=$pdo->query("SELECT availability_status,COUNT(*) AS total FROM console_units GROUP BY availability_status")->fetchAll();$totals=['rented'=>0,'available'=>0,'maintenance'=>0,'inactive'=>0];foreach($counts as $c)$totals[$c['availability_status']]=(int)$c['total'];
 $b='<div class="hero"><div><div class="eyebrow">UNIT AVAILABILITY</div><h1>Status sewa console</h1><p>Lihat unit yang sedang disewa, tersedia, atau sedang tidak bisa digunakan.</p></div><a class="btn" href="?r=new-rental">+ Rental baru</a></div><div class="stats status-stats">';
 foreach(['rented'=>'Sedang disewa','available'=>'Belum disewa','maintenance'=>'Perawatan','inactive'=>'Nonaktif'] as $key=>$label)$b.='<article class="stat"><small>'.e($label).'</small><strong>'.(int)$totals[$key].'</strong></article>';
 $b.='</div><section class="panel"><div class="section-head"><h2>Daftar unit</h2><div class="status-filters">';
 foreach(['all'=>'Semua','rented'=>'Sedang disewa','available'=>'Belum disewa','maintenance'=>'Perawatan','inactive'=>'Nonaktif'] as $key=>$label)$b.='<a class="filter-link'.($filter===$key?' selected':'').'" href="?r=unit-status&status='.e($key).'">'.e($label).'</a>';
 $b.='</div></div><div class="tablewrap"><table><tr><th>Unit</th><th>Console</th><th>Kondisi</th><th>Status</th><th>Penyewa / Transaksi</th><th>Jatuh tempo</th></tr>';
 foreach($rows as $row){$statusLabel=['rented'=>'Sedang disewa','available'=>'Belum disewa','maintenance'=>'Perawatan','inactive'=>'Nonaktif'][$row['availability_status']]??$row['availability_status'];$b.='<tr><td>'.e($row['asset_code']).'</td><td>'.e($row['type_name']).'</td><td>'.e($row['condition_status']).'</td><td><span class="unit-badge badge-'.e($row['availability_status']).'">'.e($statusLabel).'</span></td><td>'.($row['rental_id']?'<a href="?r=rental&id='.(int)$row['rental_id'].'">'.e($row['customer_name'].' · '.$row['rental_code']).'</a>':'—').'</td><td>'.e($row['due_at']??'—').'</td></tr>';}
 $b.='</table></div></section>';page('Status Sewa',$b);
}

if($r==='customers'){
 if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();if(empty($_FILES['identity_photo'])||$_FILES['identity_photo']['error']!==UPLOAD_ERR_OK) {flash('Foto identitas wajib diunggah.');go('?r=customers');}
  $f=$_FILES['identity_photo'];if($f['size']>$config['max_upload_bytes']){flash('Ukuran foto maksimal 2 MB.');go('?r=customers');}
  $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$ext=['image/jpeg'=>'jpg','image/png'=>'png'][$mime]??null;if(!$ext){flash('Format foto harus JPG atau PNG.');go('?r=customers');}
  $dir=$config['private_upload_dir'];if(!is_dir($dir)&&!mkdir($dir,0700,true)&&!is_dir($dir)){throw new RuntimeException('Private upload directory unavailable');}
  $filename=bin2hex(random_bytes(24)).'.'.$ext;$dest=$dir.'/'.$filename;if(!move_uploaded_file($f['tmp_name'],$dest))throw new RuntimeException('Upload gagal');
  try{$pdo->prepare("INSERT INTO customers(customer_code,full_name,phone,email,address,identity_type,identity_number_encrypted,identity_photo_path,identity_photo_mime,identity_photo_size) VALUES(?,?,?,?,?,?,NULL,?,?,?)")->execute(['CUS-'.date('ymd').'-'.strtoupper(bin2hex(random_bytes(3))),trim($_POST['full_name']),trim($_POST['phone']),trim($_POST['email'])?:null,trim($_POST['address']),$_POST['identity_type'],$filename,$mime,(int)$f['size']]);}
  catch(Throwable $e){@unlink($dest);throw $e;}flash('Data penyewa tersimpan. Foto identitas disimpan di direktori privat.');go('?r=customers');
 }
 $rows=$pdo->query("SELECT id,customer_code,full_name,phone,email,created_at FROM customers ORDER BY id DESC LIMIT 100")->fetchAll();
 $b='<div class="hero"><div><div class="eyebrow">CUSTOMER MANAGEMENT</div><h1>Data penyewa</h1><p>Foto identitas wajib untuk verifikasi jaminan. File tidak disimpan di folder publik.</p></div></div><section class="panel"><h2>Registrasi penyewa</h2><form method="post" enctype="multipart/form-data" class="gridform"><input type="hidden" name="csrf" value="'.e(csrf_token()).'"><label>Nama lengkap<input name="full_name" required maxlength="120"></label><label>Nomor telepon<input name="phone" required></label><label>Email<input type="email" name="email"></label><label>Jenis identitas<select name="identity_type"><option>KTP</option><option>SIM</option><option>PASSPORT</option></select></label><label class="span2">Alamat<textarea name="address"></textarea></label><label class="span2">Foto KTP/identitas (JPG/PNG, maks. 2 MB)<input type="file" name="identity_photo" accept="image/jpeg,image/png" required></label><button>Simpan penyewa</button></form></section><section class="panel"><h2>Daftar penyewa</h2><div class="tablewrap"><table><tr><th>Kode</th><th>Nama</th><th>Telepon</th><th>Email</th><th>Identitas</th></tr>';foreach($rows as $x)$b.='<tr><td>'.e($x['customer_code']).'</td><td>'.e($x['full_name']).'</td><td>'.e($x['phone']).'</td><td>'.e($x['email']??'-').'</td><td>'.(user()['role']==='admin'?'<a target="_blank" href="?r=identity-photo&id='.(int)$x['id'].'">Lihat foto (admin)</a>':'Terproteksi').'</td></tr>';$b.='</table></div></section>';page('Penyewa',$b);
}


if($r==='identity-photo'){
 require_admin();
 $cid=(int)($_GET['id']??0);
 $q=$pdo->prepare("SELECT identity_photo_path,identity_photo_mime FROM customers WHERE id=?");
 $q->execute([$cid]);$photo=$q->fetch();
 if(!$photo){http_response_code(404);exit('Foto tidak ditemukan');}
 $base=realpath($config['private_upload_dir']);$file=$base?realpath($base.'/'.$photo['identity_photo_path']):false;
 if(!$base||!$file||!str_starts_with($file,$base.DIRECTORY_SEPARATOR)||!is_file($file)){http_response_code(404);exit('File tidak tersedia');}
 header('Content-Type: '.$photo['identity_photo_mime']);header('Content-Length: '.filesize($file));header('Content-Disposition: inline; filename=identity-'.$cid);readfile($file);exit;
}

if($r==='rates'){
 require_admin();
 if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$pdo->beginTransaction();$pdo->prepare("UPDATE rate_cards SET is_active=0,effective_until=DATE_SUB(CURDATE(),INTERVAL 1 DAY) WHERE console_type_id=? AND is_active=1")->execute([(int)$_POST['type_id']]);$pdo->prepare("INSERT INTO rate_cards(console_type_id,hourly_rate,daily_rate,late_hourly_rate,deposit_amount,effective_from,is_active) VALUES(?,?,?,?,?,CURDATE(),1)")->execute([(int)$_POST['type_id'],max(0,(float)$_POST['hourly_rate']),max(0,(float)$_POST['daily_rate']),max(0,(float)$_POST['late_hourly_rate']),max(0,(float)$_POST['deposit_amount'])]);$pdo->commit();flash('Tarif baru diaktifkan; tarif sebelumnya diarsipkan.');go('?r=rates');}
 $types=$pdo->query("SELECT * FROM console_types WHERE is_active=1 ORDER BY type_name")->fetchAll();$rows=$pdo->query("SELECT rc.*,t.type_name FROM rate_cards rc JOIN console_types t ON t.id=rc.console_type_id WHERE rc.is_active=1 ORDER BY t.type_name")->fetchAll();
 $b='<div class="hero"><div><div class="eyebrow">PRICING</div><h1>Pengaturan tarif</h1><p>Nilai tarif dalam rupiah. Perubahan tarif hanya berlaku untuk rental baru.</p></div></div><section class="panel"><h2>Tambah tarif efektif mulai hari ini</h2><form method="post" class="gridform"><input type="hidden" name="csrf" value="'.e(csrf_token()).'"><label>Console<select name="type_id">';foreach($types as $t)$b.='<option value="'.$t['id'].'">'.e($t['type_name']).'</option>';$b.='</select></label><label>Tarif per jam<input type="number" name="hourly_rate" min="0" step="100" required></label><label>Tarif per 24 jam<input type="number" name="daily_rate" min="0" step="100" required></label><label>Denda per jam<input type="number" name="late_hourly_rate" min="0" step="100" required></label><label>Deposit<input type="number" name="deposit_amount" min="0" step="100" required></label><button>Simpan tarif</button></form></section><section class="panel"><h2>Tarif aktif</h2><div class="tablewrap"><table><tr><th>Console</th><th>Jam</th><th>24 jam</th><th>Denda/jam</th><th>Deposit</th></tr>';foreach($rows as $x)$b.='<tr><td>'.e($x['type_name']).'</td><td>'.money($x['hourly_rate']).'</td><td>'.money($x['daily_rate']).'</td><td>'.money($x['late_hourly_rate']).'</td><td>'.money($x['deposit_amount']).'</td></tr>';$b.='</table></div></section>';page('Tarif',$b);
}

if($r==='new-rental'){
 if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$customer=(int)$_POST['customer_id'];$unit=(int)$_POST['unit_id'];$mode=$_POST['billing_unit']==='day'?'day':'hour';$qty=max(1,(int)$_POST['quantity']);$start=new DateTimeImmutable($_POST['started_at']);$seconds=$qty*($mode==='day'?86400:3600);$due=$start->modify('+'.$seconds.' seconds');
  $pdo->beginTransaction();try{$q=$pdo->prepare("SELECT * FROM console_units WHERE id=? AND availability_status='available' FOR UPDATE");$q->execute([$unit]);$u=$q->fetch();if(!$u)throw new RuntimeException('Unit tidak tersedia.');
   $q=$pdo->prepare("SELECT rc.* FROM rate_cards rc WHERE rc.console_type_id=? AND rc.is_active=1 AND rc.effective_from<=CURDATE() AND (rc.effective_until IS NULL OR rc.effective_until>=CURDATE()) ORDER BY rc.effective_from DESC LIMIT 1");$q->execute([$u['console_type_id']]);$rate=$q->fetch();if(!$rate)throw new RuntimeException('Tarif console belum diatur.');
   $q=$pdo->prepare("SELECT COUNT(*) FROM rentals r JOIN rental_items ri ON ri.rental_id=r.id WHERE ri.console_unit_id=? AND r.rental_status IN ('active','overdue') AND r.due_at>? AND r.started_at<?");$q->execute([$unit,$start->format('Y-m-d H:i:s'),$due->format('Y-m-d H:i:s')]);if((int)$q->fetchColumn()>0)throw new RuntimeException('Jadwal unit bentrok.');
   $unitRate=(float)($mode==='day'?$rate['daily_rate']:$rate['hourly_rate']);$subtotal=$unitRate*$qty;$code='RC-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
   $pdo->prepare("INSERT INTO rentals(rental_code,customer_id,created_by,started_at,due_at,rental_status,subtotal,deposit_amount,grand_total) VALUES(?,?,?,?,?,'active',?,?,?)")->execute([$code,$customer,user()['id'],$start->format('Y-m-d H:i:s'),$due->format('Y-m-d H:i:s'),$subtotal,$rate['deposit_amount'],$subtotal]);
   $rid=(int)$pdo->lastInsertId();$pdo->prepare("INSERT INTO rental_items(rental_id,console_unit_id,rate_card_id,billing_unit,quantity,unit_rate,line_total) VALUES(?,?,?,?,?,?,?)")->execute([$rid,$unit,$rate['id'],$mode,$qty,$unitRate,$subtotal]);$pdo->prepare("UPDATE console_units SET availability_status='rented' WHERE id=?")->execute([$unit]);$pdo->commit();flash('Rental berhasil dibuat.');go('?r=rental&id='.$rid);
  }catch(Throwable $e){$pdo->rollBack();flash($e->getMessage());go('?r=new-rental');}
 }
 $customers=$pdo->query("SELECT id,full_name,customer_code FROM customers ORDER BY full_name")->fetchAll();$units=$pdo->query("SELECT u.id,u.asset_code,t.type_name FROM console_units u JOIN console_types t ON t.id=u.console_type_id WHERE u.availability_status='available' ORDER BY t.type_name")->fetchAll();
 $b='<div class="hero"><div><div class="eyebrow">NEW ORDER</div><h1>Buat transaksi rental</h1><p>Durasi dihitung dari waktu mulai; tarif harian menggunakan blok 24 jam.</p></div></div><section class="panel"><form method="post" class="gridform"><input type="hidden" name="csrf" value="'.e(csrf_token()).'"><label class="span2">Penyewa<select name="customer_id" required>';foreach($customers as $c)$b.='<option value="'.$c['id'].'">'.e($c['full_name'].' · '.$c['customer_code']).'</option>';$b.='</select></label><label class="span2">Unit tersedia<select name="unit_id" required>';foreach($units as $u)$b.='<option value="'.$u['id'].'">'.e($u['type_name'].' · '.$u['asset_code']).'</option>';$b.='</select></label><label>Mulai rental<input type="datetime-local" name="started_at" value="'.date('Y-m-d\TH:i').'" required></label><label>Mode tarif<select name="billing_unit"><option value="hour">Per jam</option><option value="day">Per 24 jam</option></select></label><label>Jumlah jam/hari<input type="number" name="quantity" min="1" max="720" value="1" required></label><button>Buat rental</button></form></section>';page('Rental baru',$b);
}

if($r==='rentals'){
 $rows=$pdo->query("SELECT r.*,c.full_name FROM rentals r JOIN customers c ON c.id=r.customer_id ORDER BY r.id DESC LIMIT 200")->fetchAll();$b='<div class="hero"><div><div class="eyebrow">RENTAL HISTORY</div><h1>Transaksi rental</h1></div><a class="btn" href="?r=new-rental">+ Rental baru</a></div><section class="panel"><div class="tablewrap"><table><tr><th>Kode</th><th>Penyewa</th><th>Mulai</th><th>Jatuh tempo</th><th>Status</th><th>Total</th></tr>';foreach($rows as $x)$b.='<tr><td><a href="?r=rental&id='.$x['id'].'">'.e($x['rental_code']).'</a></td><td>'.e($x['full_name']).'</td><td>'.e($x['started_at']).'</td><td>'.e($x['due_at']).'</td><td>'.e($x['rental_status']).'</td><td>'.money($x['grand_total']).'</td></tr>';$b.='</table></div></section>';page('Transaksi',$b);
}

if($r==='rental'){
 $id=(int)($_GET['id']??0);$q=$pdo->prepare("SELECT r.*,c.full_name,c.phone,c.address,c.customer_code,u.full_name AS staff FROM rentals r JOIN customers c ON c.id=r.customer_id JOIN users u ON u.id=r.created_by WHERE r.id=?");$q->execute([$id]);$x=$q->fetch();if(!$x){http_response_code(404);exit('Transaksi tidak ditemukan');}
 $q=$pdo->prepare("SELECT ri.*,cu.asset_code,ct.type_name FROM rental_items ri JOIN console_units cu ON cu.id=ri.console_unit_id JOIN console_types ct ON ct.id=cu.console_type_id WHERE ri.rental_id=?");$q->execute([$id]);$items=$q->fetchAll();
 if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$action=$_POST['action']??'';
  if($action==='payment'){$amount=(float)$_POST['amount'];if($amount<=0||$amount>((float)$x['grand_total']-(float)$x['amount_paid'])){flash('Nominal pembayaran harus lebih dari nol dan tidak boleh melebihi sisa tagihan.');go('?r=rental&id='.$id);}$pdo->beginTransaction();$pdo->prepare("INSERT INTO payments(rental_id,received_by,payment_method,amount,paid_at) VALUES(?,?,?,?,NOW())")->execute([$id,user()['id'],$_POST['method'],$amount]);$pdo->prepare("UPDATE rentals SET amount_paid=amount_paid+? WHERE id=?")->execute([$amount,$id]);$pdo->commit();flash('Pembayaran dicatat.');go('?r=rental&id='.$id);}
  if($action==='return' && in_array($x['rental_status'],['active','overdue'],true)){$now=new DateTimeImmutable();$st=$pdo->prepare("SELECT billing_unit,unit_rate,quantity,line_total FROM rental_items WHERE rental_id=?");$st->execute([$id]);$actualTotal=0.0;foreach($st->fetchAll() as $ri){$startAt=new DateTimeImmutable($x['started_at']);$seconds=max(1,$now->getTimestamp()-$startAt->getTimestamp());$unitSeconds=$ri['billing_unit']==='day'?86400:3600;$actualUnits=(int)ceil($seconds/$unitSeconds);$actualTotal+=max((float)$ri['line_total'],$actualUnits*(float)$ri['unit_rate']);}$extra=max(0,$actualTotal-(float)$x['subtotal']);$pdo->beginTransaction();$pdo->prepare("UPDATE rentals SET returned_at=NOW(),rental_status='returned',late_fee=?,grand_total=subtotal+? WHERE id=?")->execute([$extra,$extra,$id]);$pdo->prepare("UPDATE console_units cu JOIN rental_items ri ON ri.console_unit_id=cu.id SET cu.availability_status='available' WHERE ri.rental_id=?")->execute([$id]);$pdo->commit();flash('Pengembalian dicatat. Tambahan durasi (pembulatan ke atas): '.money($extra));go('?r=rental&id='.$id);}
 }
 $paid=(float)$x['amount_paid'];$balance=(float)$x['grand_total']-$paid;$b='<div class="hero"><div><div class="eyebrow">TRANSACTION DETAIL</div><h1>'.e($x['rental_code']).'</h1><p>'.e($x['rental_status']).' · dibuat oleh '.e($x['staff']).'</p></div><div class="actions"><a class="btn secondary" target="_blank" href="?r=print&id='.$id.'&doc=invoice">Cetak invoice</a><a class="btn" target="_blank" href="?r=print&id='.$id.'&doc=receipt">Cetak struk</a></div></div><section class="panel"><h2>Informasi penyewa</h2><p><b>'.e($x['full_name']).'</b> · '.e($x['phone']).'<br>'.e($x['address']).'</p><h2>Detail sewa</h2><div class="tablewrap"><table><tr><th>Console</th><th>Unit</th><th>Durasi</th><th>Tarif</th><th>Total</th></tr>';foreach($items as $it)$b.='<tr><td>'.e($it['type_name']).'</td><td>'.e($it['asset_code']).'</td><td>'.(int)$it['quantity'].' '.e($it['billing_unit']==='day'?'hari':'jam').'</td><td>'.money($it['unit_rate']).'</td><td>'.money($it['line_total']).'</td></tr>';$b.='</table></div><div class="totals"><p>Subtotal <b>'.money($x['subtotal']).'</b></p><p>Deposit <b>'.money($x['deposit_amount']).'</b></p><p>Tambahan durasi <b>'.money($x['late_fee']).'</b></p><p>Total tagihan <b>'.money($x['grand_total']).'</b></p><p>Sudah dibayar <b>'.money($paid).'</b></p><p>Sisa <b>'.money($balance).'</b></p></div><p>Mulai: '.e($x['started_at']).' · Jatuh tempo: '.e($x['due_at']).' · Kembali: '.e($x['returned_at']??'-').'</p></section>';
 if($x['rental_status']==='active'||$x['rental_status']==='overdue')$b.='<section class="panel"><h2>Catat pembayaran</h2><form method="post" class="inlineform"><input type="hidden" name="csrf" value="'.e(csrf_token()).'"><input type="hidden" name="action" value="payment"><input type="number" name="amount" min="1" step="100" placeholder="Nominal rupiah" required><select name="method"><option value="cash">Tunai</option><option value="transfer">Transfer</option><option value="qris">QRIS</option><option value="debit">Debit</option><option value="other">Lainnya</option></select><button>Simpan pembayaran</button></form><form method="post" onsubmit="return confirm(\'Proses pengembalian unit?\')" class="returnform"><input type="hidden" name="csrf" value="'.e(csrf_token()).'"><input type="hidden" name="action" value="return"><button class="danger">Proses pengembalian</button></form></section>';
 page('Detail rental',$b);
}

if($r==='print'){
 $id=(int)($_GET['id']??0);$doc=($_GET['doc']??'invoice')==='receipt'?'receipt':'invoice';$q=$pdo->prepare("SELECT r.*,c.full_name,c.phone,c.address FROM rentals r JOIN customers c ON c.id=r.customer_id WHERE r.id=?");$q->execute([$id]);$x=$q->fetch();if(!$x){http_response_code(404);exit('Data tidak ditemukan');}
 $q=$pdo->prepare("SELECT ri.*,cu.asset_code,ct.type_name FROM rental_items ri JOIN console_units cu ON cu.id=ri.console_unit_id JOIN console_types ct ON ct.id=cu.console_type_id WHERE ri.rental_id=?");$q->execute([$id]);$items=$q->fetchAll();
 $payments=$pdo->prepare("SELECT * FROM payments WHERE rental_id=? ORDER BY id");$payments->execute([$id]);$pay=$payments->fetchAll();
 $b=require __DIR__.'/templates/print-document.php';
 page('Cetak dokumen',$b);
}

if($r==='staff'){
 require_admin();$rows=$pdo->query("SELECT u.id,u.full_name,u.username,u.is_active,u.last_login_at,ro.role_name FROM users u JOIN roles ro ON ro.id=u.role_id ORDER BY u.id DESC")->fetchAll();
 if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$hash=password_hash($_POST['password'],PASSWORD_DEFAULT);$role=$_POST['role']==='admin'?'admin':'staff';$q=$pdo->prepare("SELECT id FROM roles WHERE role_key=?");$q->execute([$role]);$roleId=$q->fetchColumn();$pdo->prepare("INSERT INTO users(role_id,full_name,username,password_hash) VALUES(?,?,?,?)")->execute([$roleId,trim($_POST['full_name']),trim($_POST['username']),$hash]);flash('Akun pengguna dibuat.');go('?r=staff');}
 $b='<div class="hero"><div><div class="eyebrow">ACCESS CONTROL</div><h1>Pengguna sistem</h1><p>Berikan akses sesuai tanggung jawab operasional.</p></div></div><section class="panel"><h2>Tambah admin/staff</h2><form method="post" class="gridform"><input type="hidden" name="csrf" value="'.e(csrf_token()).'"><label>Nama<input name="full_name" required></label><label>Username<input name="username" required></label><label>Password awal<input type="password" name="password" minlength="12" required></label><label>Role<select name="role"><option value="staff">Staff</option><option value="admin">Admin</option></select></label><button>Buat akun</button></form></section><section class="panel"><h2>Daftar akun</h2><div class="tablewrap"><table><tr><th>Nama</th><th>Username</th><th>Role</th><th>Aktif</th><th>Login terakhir</th></tr>';foreach($rows as $x)$b.='<tr><td>'.e($x['full_name']).'</td><td>'.e($x['username']).'</td><td>'.e($x['role_name']).'</td><td>'.($x['is_active']?'Ya':'Tidak').'</td><td>'.e($x['last_login_at']??'-').'</td></tr>';$b.='</table></div></section>';page('Pengguna',$b);
}
http_response_code(404);page('Tidak ditemukan','<h1>Halaman tidak ditemukan</h1>');
