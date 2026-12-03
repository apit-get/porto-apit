<?php
// print page handler. Shared variables come from bootstrap.php and index.php.
if($r==='print'){
 $id=(int)($_GET['id']??0);$doc=($_GET['doc']??'invoice')==='receipt'?'receipt':'invoice';$q=$pdo->prepare("SELECT r.*,c.full_name,c.phone,c.address FROM rentals r JOIN customers c ON c.id=r.customer_id WHERE r.id=?");$q->execute([$id]);$x=$q->fetch();if(!$x){http_response_code(404);exit('Data tidak ditemukan');}
 $q=$pdo->prepare("SELECT ri.*,cu.asset_code,ct.type_name FROM rental_items ri JOIN console_units cu ON cu.id=ri.console_unit_id JOIN console_types ct ON ct.id=cu.console_type_id WHERE ri.rental_id=?");$q->execute([$id]);$items=$q->fetchAll();
 $payments=$pdo->prepare("SELECT * FROM payments WHERE rental_id=? ORDER BY id");$payments->execute([$id]);$pay=$payments->fetchAll();
 $b=require __DIR__.'/templates/print-document.php';
 page('Cetak dokumen',$b);
}
