<?php
// identity-photo page handler. Shared variables come from bootstrap.php and index.php.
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
