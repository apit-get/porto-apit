<?php
// dashboard page handler. Shared variables come from bootstrap.php and index.php.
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
