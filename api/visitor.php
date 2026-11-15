<?php
/**
 * Visitor counter Yotoro Hills.
 *
 * POST /api/visitor.php -> catat kunjungan (1x per IP per hari), lalu kembalikan statistik
 * GET  /api/visitor.php -> hanya kembalikan statistik
 *
 * Data disimpan di data/visitors.json (di luar git, lihat .gitignore), jadi
 * git push / git pull di server production tidak menimpa atau menghapusnya.
 * Lokasi file bisa dipindah lewat environment variable YOTORO_COUNTER_FILE.
 *
 * Privasi: IP tidak disimpan mentah. Yang disimpan hanya hash (IP + tanggal + salt
 * rahasia), dan daftar hash dibuang setiap ganti hari.
 */

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('X-Robots-Tag: noindex');

date_default_timezone_set('Asia/Jayapura'); // WIT

$dataFile = getenv('YOTORO_COUNTER_FILE') ?: dirname(__DIR__) . '/data/visitors.json';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method !== 'GET' && $method !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'method not allowed']);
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

$dir = dirname($dataFile);
if (!is_dir($dir) && !@mkdir($dir, 0775, true)) {
    http_response_code(500);
    echo json_encode(['error' => 'storage unavailable']);
    exit;
}

$fh = @fopen($dataFile, 'c+');
if ($fh === false) {
    http_response_code(500);
    echo json_encode(['error' => 'storage unavailable']);
    exit;
}

// Kunci eksklusif agar kunjungan bersamaan tidak saling menimpa data
flock($fh, LOCK_EX);
$raw = stream_get_contents($fh);
$data = json_decode($raw ?: '', true);
if (!is_array($data)) {
    $data = [];
}
$data += [
    'salt'  => bin2hex(random_bytes(16)),
    'days'  => [],                            // "YYYY-MM-DD" => jumlah pengunjung unik hari itu
    'today' => ['date' => '', 'seen' => []],  // hash IP yang sudah tercatat hari ini
];

$today = date('Y-m-d');
if ($data['today']['date'] !== $today) {
    $data['today'] = ['date' => $today, 'seen' => []];
}

$counted = false;
if ($method === 'POST' && !is_bot()) {
    $hash = substr(hash('sha256', visitor_ip() . '|' . $today . '|' . $data['salt']), 0, 24);
    if (!in_array($hash, $data['today']['seen'], true)) {
        $data['today']['seen'][] = $hash;
        $data['days'][$today] = ($data['days'][$today] ?? 0) + 1;
        $counted = true;
    }
}

if ($counted || $raw === '' || $raw === false) {
    ksort($data['days']);
    ftruncate($fh, 0);
    rewind($fh);
    fwrite($fh, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    fflush($fh);
}
flock($fh, LOCK_UN);
fclose($fh);

$month = substr($today, 0, 7);
$year = substr($today, 0, 4);
$stats = ['today' => 0, 'month' => 0, 'year' => 0];
foreach ($data['days'] as $day => $count) {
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
