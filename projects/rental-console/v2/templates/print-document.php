<?php
// Editable invoice and receipt presentation. Data is loaded by index.php.
ob_start();
?>
<article class="paper">
<div class="printbrand">RENTAL CONSOLE</div>
<h1><?= $doc==='receipt'?'BUKTI PEMBAYARAN':'INVOICE RENTAL' ?></h1>
<p>No: <?= e($x['rental_code']) ?><br>Tanggal cetak: <?= e(date('d-m-Y H:i')) ?></p><hr>
<b>Penyewa</b><p><?= e($x['full_name']) ?> · <?= e($x['phone']) ?><br><?= e($x['address']) ?></p>
<p>Mulai: <?= e($x['started_at']) ?><br>Jatuh tempo: <?= e($x['due_at']) ?></p>
<table><tr><th>Console / Unit</th><th>Durasi</th><th>Tarif</th><th>Total</th></tr>
<?php foreach($items as $it): ?><tr><td><?= e($it['type_name'].' / '.$it['asset_code']) ?></td><td><?= (int)$it['quantity'] ?> <?= e($it['billing_unit']==='day'?'hari':'jam') ?></td><td><?= money($it['unit_rate']) ?></td><td><?= money($it['line_total']) ?></td></tr><?php endforeach ?>
</table>
<div class="totals">
<p>Subtotal <b><?= money($x['subtotal']) ?></b></p><p>Deposit (jaminan) <b><?= money($x['deposit_amount']) ?></b></p>
<p>Denda <b><?= money($x['late_fee']) ?></b></p><p>Total tagihan <b><?= money($x['grand_total']) ?></b></p>
<p>Total dibayar <b><?= money($x['amount_paid']) ?></b></p><p>Sisa <b><?= money((float)$x['grand_total']-(float)$x['amount_paid']) ?></b></p></div>
<?php if($doc==='receipt'): ?><h3>Riwayat pembayaran</h3><table><tr><th>Waktu</th><th>Metode</th><th>Nominal</th></tr><?php foreach($pay as $p): ?><tr><td><?= e($p['paid_at']) ?></td><td><?= e($p['payment_method']) ?></td><td><?= money($p['amount']) ?></td></tr><?php endforeach ?></table><?php endif ?>
<p class="center">Terima kasih telah menggunakan layanan kami.</p><button class="no-print" onclick="window.print()">Cetak dokumen</button>
</article>
<?php return ob_get_clean(); ?>