<?php
declare(strict_types=1);

// Harden the session cookie; Secure is enabled automatically behind HTTPS.
$isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// Baseline browser security headers for this server-rendered demo.
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self'; img-src 'self' data:; form-action 'self'; base-uri 'self'; frame-ancestors 'none'");

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$configFile = __DIR__ . '/config.php';
if (!is_file($configFile)) {
    http_response_code(503);
    exit('Konfigurasi belum tersedia. Salin config.example.php menjadi config.php dan isi kredensial database lokal.');
}

$config = require $configFile;
if (!is_array($config) || !isset($config['dsn'], $config['username'], $config['password'])) {
    http_response_code(500);
    exit('Format konfigurasi database tidak valid.');
}

try {
    $pdo = new PDO($config['dsn'], $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $symptoms = $pdo->query(
        'SELECT kd_gejala, nm_gejala FROM gejala ORDER BY kd_gejala'
    )->fetchAll();

    $validCodes = array_column($symptoms, 'kd_gejala');
    $selected = [];
    $results = [];
    $errorMessage = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $postedToken = $_POST['csrf_token'] ?? '';
        if (!is_string($postedToken) || !hash_equals($_SESSION['csrf_token'], $postedToken)) {
            http_response_code(400);
            exit('Permintaan tidak valid. Muat ulang halaman dan coba lagi.');
        }

        $postedSymptoms = $_POST['symptoms'] ?? [];
        if (is_array($postedSymptoms)) {
            foreach ($postedSymptoms as $code) {
                if (is_string($code) && in_array($code, $validCodes, true)) {
                    $selected[] = $code;
                }
            }
        }
        $selected = array_values(array_unique($selected));

        if (!$selected) {
            $errorMessage = 'Pilih minimal satu gejala yang tersedia.';
        } else {
            $marks = implode(',', array_fill(0, count($selected), '?'));
            $sql = "SELECT p.kd_penyakit, p.nm_penyakit, p.nm_latin, p.definisi, p.solusi,
                           COUNT(DISTINCT r.kd_gejala) AS matched,
                           (SELECT COUNT(DISTINCT r2.kd_gejala)
                            FROM relasi r2 WHERE r2.kd_penyakit = p.kd_penyakit) AS total
                    FROM penyakit p
                    INNER JOIN relasi r ON r.kd_penyakit = p.kd_penyakit
                    WHERE r.kd_gejala IN ($marks)
                    GROUP BY p.kd_penyakit, p.nm_penyakit, p.nm_latin, p.definisi, p.solusi
                    ORDER BY matched DESC, total ASC, p.kd_penyakit ASC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($selected);
            $results = $stmt->fetchAll();
        }
    }
} catch (Throwable $e) {
    error_log('SistemPakarBebek database error: ' . $e->getMessage());
    http_response_code(500);
    exit('Database belum siap atau koneksi gagal. Periksa config.php dan impor modern/schema.sql.');
}

function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Pakar Bebek | Academic Project</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <span>ACADEMIC PROJECT</span>
    <p class="author">Ceng Afit Afrizal <span>_ TI-UNSIL</span></p>
    <h1>Sistem Pakar Diagnosa Penyakit Bebek</h1>
    <p>Eksplorasi gejala berdasarkan basis pengetahuan historis project akademik.</p>
</header>
<main>
    <section class="panel">
        <h2>Pilih gejala yang terlihat</h2>
        <p>Pilih satu atau beberapa gejala, lalu jalankan pencocokan terhadap relasi gejala-penyakit pada database.</p>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">
            <div class="symptoms">
                <?php foreach ($symptoms as $symptom): ?>
                    <label>
                        <input type="checkbox" name="symptoms[]" value="<?= h($symptom['kd_gejala']) ?>"
                            <?= in_array($symptom['kd_gejala'], $selected, true) ? 'checked' : '' ?>>
                        <span><?= h($symptom['nm_gejala']) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <button type="submit">Analisis gejala</button>
        </form>
        <?php if ($errorMessage !== null): ?>
            <p class="notice" role="alert"><?= h($errorMessage) ?></p>
        <?php endif; ?>
    </section>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && $selected): ?>
        <section class="panel">
            <h2>Hasil pencocokan aturan</h2>
            <p class="notice">Persentase adalah skor overlap: jumlah gejala terpilih yang cocok dibagi jumlah relasi gejala untuk penyakit tersebut. Ini bukan probabilitas medis, validasi ilmiah, atau diagnosis dokter hewan.</p>
            <?php if (!$results): ?>
                <p>Tidak ada penyakit dalam basis pengetahuan yang cocok dengan gejala terpilih.</p>
            <?php else: ?>
                <?php foreach ($results as $result): ?>
                    <?php $score = (int) $result['total'] > 0
                        ? round(100 * (int) $result['matched'] / (int) $result['total'])
                        : 0; ?>
                    <article class="result">
                        <div class="resulthead">
                            <h3><?= h($result['nm_penyakit']) ?></h3>
                            <strong><?= h((string) $score) ?>% overlap</strong>
                        </div>
                        <p><em><?= h($result['nm_latin']) ?></em> · <?= h((string) $result['matched']) ?>
                            gejala cocok dari <?= h((string) $result['total']) ?> relasi penyakit.</p>
                        <p><?= nl2br(h($result['definisi'])) ?></p>
                        <h4>Catatan solusi dari database historis</h4>
                        <p><?= nl2br(h($result['solusi'])) ?></p>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <footer>Demo akademik berbasis data historis. Informasi penyakit dan solusi belum divalidasi dokter hewan; jangan gunakan sebagai panduan pengobatan.</footer>
</main>
</body>
</html>
