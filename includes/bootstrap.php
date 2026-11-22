<?php
declare(strict_types=1);

/**
 * Bootstrap inti aplikasi NEXTU.
 * Memuat konfigurasi, koneksi PDO MySQL, session aman, CSRF, dan helper umum.
 */

if (!defined('NEXTU_ROOT')) {
    define('NEXTU_ROOT', dirname(__DIR__));
}

$APP_CONFIG = require NEXTU_ROOT . '/config/app.php';
date_default_timezone_set($APP_CONFIG['zona_waktu'] ?? 'Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? null) == 443);

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('NEXTU_SESS');
    session_start();
}

/**
 * Mengembalikan base URL aplikasi relatif terhadap document root (mis. '' atau '/NEXTU').
 */
function base_url(string $path = ''): string
{
    static $base = null;
    if ($base === null) {
        $docRoot = str_replace('\\', '/', rtrim((string)($_SERVER['DOCUMENT_ROOT'] ?? ''), '/\\'));
        $appRoot = str_replace('\\', '/', rtrim(NEXTU_ROOT, '/\\'));
        if ($docRoot !== '' && stripos($appRoot, $docRoot) === 0) {
            $rel = substr($appRoot, strlen($docRoot));
            $base = '/' . trim($rel, '/');
            if ($base === '/') {
                $base = '';
            }
        } else {
            $base = '';
        }
    }
    $clean = ltrim($path, '/');
    return $clean === '' ? ($base === '' ? '/' : $base . '/') : $base . '/' . $clean;
}

/**
 * Cache-busting otomatis untuk aset statis (CSS, JS, gambar).
 */
function asset_url(string $relPath): string
{
    $clean = ltrim($relPath, '/');
    $fullPath = NEXTU_ROOT . '/' . str_replace('/', DIRECTORY_SEPARATOR, $clean);
    $ver = is_file($fullPath) ? (string)filemtime($fullPath) : '1';
    return base_url($clean) . '?v=' . $ver;
}

/**
 * Escape HTML aman untuk mencegah XSS.
 */
function e(?string $text): string
{
    return htmlspecialchars((string)$text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Koneksi PDO singleton ke database MySQL.
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $localCfg = NEXTU_ROOT . '/config/database.local.php';
    $exampleCfg = NEXTU_ROOT . '/config/database.example.php';
    $cfg = is_file($localCfg) ? require $localCfg : require $exampleCfg;

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $cfg['host'],
        $cfg['port'] ?? '3306',
        $cfg['database'],
        $cfg['charset'] ?? 'utf8mb4'
    );

    $pdo = new PDO($dsn, $cfg['username'], $cfg['password'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    return $pdo;
}

/**
 * Ambil pengaturan aplikasi dari tabel pengaturan_aplikasi.
 */
function get_setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            $rows = db()->query('SELECT kunci_pengaturan, nilai_pengaturan FROM pengaturan_aplikasi')->fetchAll();
            foreach ($rows as $row) {
                $cache[$row['kunci_pengaturan']] = (string)$row['nilai_pengaturan'];
            }
        } catch (Throwable $e) {
            return $default;
        }
    }
    return $cache[$key] ?? $default;
}

function set_setting(string $key, string $value): void
{
    $stmt = db()->prepare(
        'INSERT INTO pengaturan_aplikasi (kunci_pengaturan, nilai_pengaturan) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE nilai_pengaturan = VALUES(nilai_pengaturan)'
    );
    $stmt->execute([$key, $value]);
}

/**
 * Token CSRF.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token = null): bool
{
    $sent = $token ?? ($_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($sent) && $sent !== '' && hash_equals(csrf_token(), $sent);
}

/**
 * Flash message sesi.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function redirect(string $path): never
{
    header('Location: ' . base_url($path));
    exit;
}

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Decode JSON aman ke array.
 */
function json_decode_arr(?string $raw, array $default = []): array
{
    if ($raw === null || $raw === '') {
        return $default;
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : $default;
}

/**
 * Format tanggal Bahasa Indonesia yang bersih.
 */
function format_tanggal_id(?string $datetime, bool $denganJam = false): string
{
    if (!$datetime) {
        return '-';
    }
    $ts = strtotime($datetime);
    if ($ts === false) {
        return '-';
    }
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $tgl = date('j', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
    return $denganJam ? $tgl . ', ' . date('H:i', $ts) . ' WIB' : $tgl;
}

/**
 * Daftar pilihan jenjang kelas SMP VII-IX dan SMA X-XII.
 */
function daftar_jenjang_kelas(): array
{
    return [
        'SMP Kelas VII',
        'SMP Kelas VIII',
        'SMP Kelas IX',
        'SMA Kelas X',
        'SMA Kelas XI',
        'SMA Kelas XII',
    ];
}
