<?php
require dirname(__DIR__) . '/app/bootstrap.php'; admin_only();
$id = (int)($_GET['id'] ?? 0); $q = db()->prepare('SELECT proof_path FROM orders WHERE id=?'); $q->execute([$id]); $relative = $q->fetchColumn();
if (!$relative || !preg_match('~^payments/[a-f0-9]{32}\.(jpg|png|webp)$~', $relative)) { http_response_code(404); exit('Proof not found.'); }
$path = dirname(__DIR__) . '/storage/uploads/' . $relative; if (!is_file($path)) { http_response_code(404); exit('Proof not found.'); }
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($path); if (!in_array($mime, ['image/jpeg','image/png','image/webp'], true)) { http_response_code(404); exit('Invalid file.'); }
header('Content-Type: '.$mime); header('X-Content-Type-Options: nosniff'); header('Cache-Control: private, no-store'); header('Content-Length: '.filesize($path)); readfile($path);
