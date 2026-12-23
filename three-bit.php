<?php
declare(strict_types=1);

session_start();
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

require_once dirname(__DIR__) . '/app/three_bit.php';

if (!isset($_SESSION['three_bit_csrf'])) {
    $_SESSION['three_bit_csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode(['csrf' => $_SESSION['three_bit_csrf']], JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!is_string($csrf) || !hash_equals($_SESSION['three_bit_csrf'], $csrf)) {
    http_response_code(403);
    echo json_encode(['error' => 'Session check failed. Refresh the page and try again.']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw ?: '', true);
$message = is_array($data) ? ($data['message'] ?? '') : '';

if (!is_string($message)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid message']);
    exit;
}

$message = trim($message);
if ($message === '' || mb_strlen($message, 'UTF-8') > 600) {
    http_response_code(422);
    echo json_encode(['error' => 'Please enter a message between 1 and 600 characters.']);
    exit;
}

// Basic per-session rate limit.
$now = time();
$_SESSION['three_bit_requests'] = array_values(array_filter(
    $_SESSION['three_bit_requests'] ?? [],
    static fn($t) => is_int($t) && $t > $now - 60
));
if (count($_SESSION['three_bit_requests']) >= 12) {
    http_response_code(429);
    echo json_encode(['error' => 'Please wait a moment before sending another message.']);
    exit;
}
$_SESSION['three_bit_requests'][] = $now;

echo json_encode(['reply' => three_bit_reply($message)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
