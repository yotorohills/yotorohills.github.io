<?php
/**
 * Visitor counter Yotoro Hills.
 *
 * POST /api/visitor.php -> catat kunjungan (1x per IP per hari), lalu kembalikan statistik
 * GET  /api/visitor.php -> hanya kembalikan statistik
 *
 * Penyimpanan (keduanya di luar git, lihat .gitignore, jadi git push / git pull
 * di server production tidak menimpa atau menghapusnya):
 *   data/visitors.json         -> jumlah pengunjung unik per hari (aman dibaca publik)
 *   data/visitors-private.php  -> salt rahasia + hash IP hari ini. Berekstensi .php dan
 *                                 diawali "exit", jadi jika dibuka dari browser isinya
 *                                 tidak pernah tampil.
 * Lokasi file publik bisa dipindah lewat environment variable YOTORO_COUNTER_FILE.
 *
 * Privasi: IP tidak disimpan mentah. Yang disimpan hanya hash (IP + tanggal + salt
 * rahasia), dan daftar hash dibuang setiap ganti hari.
 */

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('X-Robots-Tag: noindex');

date_default_timezone_set('Asia/Jayapura'); // WIT

$publicFile = getenv('YOTORO_COUNTER_FILE') ?: dirname(__DIR__) . '/data/visitors.json';
$privateFile = dirname($publicFile) . '/visitors-private.php';
const PRIVATE_GUARD = "<?php http_response_code(404); exit; ?>\n";

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method !== 'GET' && $method !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'method not allowed']);
    exit;
}

function fail(): void
{
    http_response_code(500);
    echo json_encode(['error' => 'storage unavailable']);
    exit;
}

/** IP asli pengunjung (Cloudflare mengirim IP asli lewat header CF-Connecting-IP). */
function visitor_ip(): string
{
    $candidates = [
        $_SERVER['HTTP_CF_CONNECTING_IP'] ?? '',
        $_SERVER['REMOTE_ADDR'] ?? '',
    ];
    foreach ($candidates as $ip) {
        $ip = trim($ip);
        if ($ip !== '' && filter_var($ip, FILTER_VALIDATE_IP)) {
            return $ip;
        }
    }
    return '0.0.0.0';
}

/** Bot/crawler tidak dihitung sebagai pengunjung. */
function is_bot(): bool
{
    $ua = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
    if ($ua === '') {
        return true;
    }
    foreach (['bot', 'crawl', 'spider', 'slurp', 'preview', 'facebookexternalhit', 'whatsapp', 'headless', 'curl', 'wget', 'python', 'lighthouse'] as $needle) {
        if (strpos($ua, $needle) !== false) {
            return true;
        }
    }
    return false;
}

/** Tulis ulang isi file yang sudah dibuka & dikunci. */
function rewrite($fh, string $content): void
{
    ftruncate($fh, 0);
    rewind($fh);
    fwrite($fh, $content);
    fflush($fh);
}

$dir = dirname($publicFile);
if (!is_dir($dir) && !@mkdir($dir, 0775, true)) {
    fail();
}

$pub = @fopen($publicFile, 'c+');
$priv = @fopen($privateFile, 'c+');
if ($pub === false || $priv === false) {
    fail();
}

// Kunci eksklusif agar kunjungan bersamaan tidak saling menimpa data
flock($pub, LOCK_EX);

$public = json_decode(stream_get_contents($pub) ?: '', true);
if (!is_array($public)) {
    $public = [];
}
$privRaw = stream_get_contents($priv) ?: '';
if (strpos($privRaw, PRIVATE_GUARD) === 0) {
    $privRaw = substr($privRaw, strlen(PRIVATE_GUARD));
}
$private = json_decode($privRaw, true);
if (!is_array($private)) {
    $private = [];
}

// Migrasi format lama: salt & hash dulu tersimpan di visitors.json (terbaca publik)
$dirty = false;
foreach (['salt', 'today'] as $key) {
    if (isset($public[$key])) {
        if (!isset($private[$key])) {
            $private[$key] = $public[$key];
        }
        unset($public[$key]);
        $dirty = true;
    }
}

$public += ['days' => []];  // "YYYY-MM-DD" => jumlah pengunjung unik hari itu
$private += ['salt' => '', 'today' => ['date' => '', 'seen' => []]];
if ($private['salt'] === '') {
    $private['salt'] = bin2hex(random_bytes(16));
    $dirty = true;
}

$today = date('Y-m-d');
if ($private['today']['date'] !== $today) {
    $private['today'] = ['date' => $today, 'seen' => []];
    $dirty = true;
}

if ($method === 'POST' && !is_bot()) {
    $hash = substr(hash('sha256', visitor_ip() . '|' . $today . '|' . $private['salt']), 0, 24);
    if (!in_array($hash, $private['today']['seen'], true)) {
        $private['today']['seen'][] = $hash;
        $public['days'][$today] = ($public['days'][$today] ?? 0) + 1;
        $dirty = true;
    }
}

if ($dirty) {
    ksort($public['days']);
    rewrite($priv, PRIVATE_GUARD . json_encode($private));
    rewrite($pub, json_encode($public, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}
flock($pub, LOCK_UN);
fclose($priv);
fclose($pub);

$month = substr($today, 0, 7);
$year = substr($today, 0, 4);
$stats = ['today' => 0, 'month' => 0, 'year' => 0];
foreach ($public['days'] as $day => $count) {
    if ($day === $today) {
        $stats['today'] += $count;
    }
    if (strncmp($day, $month, 7) === 0) {
        $stats['month'] += $count;
    }
    if (strncmp($day, $year, 4) === 0) {
        $stats['year'] += $count;
    }
}

echo json_encode($stats);
