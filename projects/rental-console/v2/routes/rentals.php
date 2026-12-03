<?php
// rentals page handler. Shared variables come from bootstrap.php and index.php.
if($r==='rentals'){
 $rows=$pdo->query("SELECT r.*,c.full_name FROM rentals r JOIN customers c ON c.id=r.customer_id ORDER BY r.id DESC LIMIT 200")->fetchAll();$b='<div class="hero"><div><div class="eyebrow">RENTAL HISTORY</div><h1>Transaksi rental</h1></div><a class="btn" href="?r=new-rental">+ Rental baru</a></div><section class="panel"><div class="tablewrap"><table><tr><th>Kode</th><th>Penyewa</th><th>Mulai</th><th>Jatuh tempo</th><th>Status</th><th>Total</th></tr>';foreach($rows as $x)$b.='<tr><td><a href="?r=rental&id='.$x['id'].'">'.e($x['rental_code']).'</a></td><td>'.e($x['full_name']).'</td><td>'.e($x['started_at']).'</td><td>'.e($x['due_at']).'</td><td>'.e($x['rental_status']).'</td><td>'.money($x['grand_total']).'</td></tr>';$b.='</table></div></section>';page('Transaksi',$b);
}
