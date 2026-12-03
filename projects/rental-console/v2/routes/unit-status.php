<?php
// unit-status page handler. Shared variables come from bootstrap.php and index.php.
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
