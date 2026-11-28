<?php
declare(strict_types=1);
$configFile = __DIR__ . '/config.php';
if (!is_file($configFile)) {
    http_response_code(503);
    exit('Konfigurasi belum tersedia. Salin config.example.php menjadi config.php dan isi kredensial database lokal.');
}
$config = require $configFile;
try {
    $pdo = new PDO($config['dsn'], $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $symptoms = $pdo->query('SELECT kd_gejala, nm_gejala FROM gejala ORDER BY kd_gejala')->fetchAll();
    $results = [];
    $selected = array_values(array_filter($_POST['symptoms'] ?? [], static fn($v) => is_string($v) && preg_match('/^G\d{3}$/', $v)));
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $selected) {
        $marks = implode(',', array_fill(0, count($selected), '?'));
        $stmt = $pdo->prepare("SELECT p.kd_penyakit,p.nm_penyakit,p.nm_latin,p.definisi,p.solusi,COUNT(*) AS matched,
            (SELECT COUNT(*) FROM relasi r2 WHERE r2.kd_penyakit=p.kd_penyakit) AS total
            FROM penyakit p JOIN relasi r ON r.kd_penyakit=p.kd_penyakit
            WHERE r.kd_gejala IN ($marks)
            GROUP BY p.kd_penyakit,p.nm_penyakit,p.nm_latin,p.definisi,p.solusi
            ORDER BY matched DESC, total ASC");
        $stmt->execute($selected);
        $results = $stmt->fetchAll();
    }
} catch (Throwable $e) {
    http_response_code(500);
    exit('Database belum siap atau koneksi gagal. Periksa konfigurasi dan impor database.');
}
function h(string $v): string { return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sistem Pakar Bebek | Academic Project</title><link rel="stylesheet" href="style.css"></head><body>
<header><span>ACADEMIC PROJECT</span><h1>Sistem Pakar Diagnosa Penyakit Bebek</h1><p>Eksplorasi gejala berdasarkan basis pengetahuan project akademik.</p></header>
<main><section class="panel"><h2>Pilih gejala yang terlihat</h2><p>Pilih satu atau beberapa gejala, lalu jalankan analisis berbasis relasi gejala-penyakit.</p>
<form method="post"><div class="symptoms"><?php foreach ($symptoms as $s): ?><label><input type="checkbox" name="symptoms[]" value="<?=h($s['kd_gejala'])?>" <?=in_array($s['kd_gejala'],$selected,true)?'checked':''?>><span><?=h($s['nm_gejala'] ?? '')?></span></label><?php endforeach; ?></div><button type="submit">Analisis gejala</button></form></section>
<?php if ($results): ?><section class="panel"><h2>Hasil pencocokan aturan</h2><p class="notice">Skor ini menunjukkan irisan gejala yang dipilih dengan relasi pada database. Bukan probabilitas medis atau diagnosis dokter hewan.</p>
<?php foreach ($results as $r): $score=(int)$r['total']>0?round(100*(int)$r['matched']/(int)$r['total']):0; ?><article class="result"><div class="resulthead"><h3><?=h($r['nm_penyakit'])?></h3><strong><?=h((string)$score)?>% overlap</strong></div><p><em><?=h($r['nm_latin'])?></em> · <?=h((string)$r['matched'])?> gejala cocok dari <?=h((string)$r['total'])?> relasi penyakit.</p><p><?=nl2br(h($r['definisi']))?></p><h4>Catatan solusi pada database asli</h4><p><?=nl2br(h($r['solusi']))?></p></article><?php endforeach; ?></section><?php elseif ($_SERVER['REQUEST_METHOD']==='POST'): ?><section class="panel">Pilih minimal satu gejala untuk menjalankan pencocokan.</section><?php endif; ?>
<footer>Demo akademik. Bukan pengganti pemeriksaan dokter hewan.</footer></main></body></html>