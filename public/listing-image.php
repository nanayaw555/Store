<?php
require dirname(__DIR__) . '/app/bootstrap.php';
$id = (int)($_GET['id'] ?? 0); $q = db()->prepare("SELECT li.file_path FROM listing_images li JOIN listings l ON l.id=li.listing_id WHERE li.listing_id=? AND l.status='approved' ORDER BY li.id LIMIT 1"); $q->execute([$id]); $relative = $q->fetchColumn();
if (!$relative || !preg_match('~^listings/[a-f0-9]{32}\.(jpg|png|webp)$~', $relative)) { http_response_code(404); exit; }
$path = dirname(__DIR__) . '/storage/uploads/' . $relative; if (!is_file($path)) { http_response_code(404); exit; }
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($path); if (!in_array($mime, ['image/jpeg','image/png','image/webp'], true)) { http_response_code(404); exit; }
header('Content-Type: '.$mime); header('X-Content-Type-Options: nosniff'); header('Cache-Control: public, max-age=300'); header('Content-Length: '.filesize($path)); readfile($path);
