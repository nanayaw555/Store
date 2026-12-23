<?php
declare(strict_types=1);

session_start();
$root = dirname(__DIR__);
function envv(string $key, string $default = ''): string {
    static $vars = null;
    if ($vars === null) {
        $vars = [];
        $file = dirname(__DIR__) . '/.env';
        if (is_file($file)) {
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
                [$k, $v] = explode('=', $line, 2);
                $v = trim($v);
                if (strlen($v) >= 2 && (($v[0] === '"' && $v[-1] === '"') || ($v[0] === "'" && $v[-1] === "'"))) $v = substr($v, 1, -1);
                $vars[trim($k)] = $v;
            }
        }
    }
    return $vars[$key] ?? $default;
}
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $dsn = 'mysql:host=' . envv('DB_HOST','127.0.0.1') . ';port=' . envv('DB_PORT','3306') . ';dbname=' . envv('DB_NAME','iceman_store') . ';charset=utf8mb4';
    $pdo = new PDO($dsn, envv('DB_USER'), envv('DB_PASS'), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
    return $pdo;
}
function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function money($n): string { return 'GH₵ ' . number_format((float)$n, 2); }
function csrf(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function check_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Session expired. Go back and try again.');
    }
}
function admin_only(): void {
    if (empty($_SESSION['admin_id'])) { header('Location: /admin-login.php'); exit; }
}
function upload_image(string $field, string $folder): ?string {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 5 * 1024 * 1024) throw new RuntimeException('Image must be under 5 MB.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $exts = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if (!isset($exts[$mime])) throw new RuntimeException('Only JPG, PNG and WebP images are accepted.');
    $base = dirname(__DIR__) . '/storage/uploads/' . $folder;
    if (!is_dir($base)) mkdir($base, 0750, true);
    $name = bin2hex(random_bytes(16)) . '.' . $exts[$mime];
    if (!move_uploaded_file($f['tmp_name'], $base . '/' . $name)) throw new RuntimeException('Could not save uploaded image.');
    return '/uploads/' . $folder . '/' . $name;
}
function setting(string $key, string $fallback=''): string { return envv($key, $fallback); }
