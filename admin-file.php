<?php
require __DIR__ . '/config.php';
require_admin();
$name = $_GET['file'] ?? '';
if (!is_string($name) || !preg_match('/^uploads\/[a-f0-9]{32}\.(jpg|png|pdf)$/', $name)) {
    http_response_code(400); exit('Permintaan file tidak valid.');
}
$path = __DIR__ . '/' . $name;
if (!is_file($path)) { http_response_code(404); exit('File tidak ditemukan.'); }
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
if (!in_array($mime, ['image/jpeg','image/png','application/pdf'], true)) {
    http_response_code(415); exit('Jenis file tidak didukung.');
}
header('Content-Type: '.$mime);
header('Content-Length: '.filesize($path));
header('Content-Disposition: inline; filename="'.basename($path).'"');
header('X-Content-Type-Options: nosniff');
readfile($path);
