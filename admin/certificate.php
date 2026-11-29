<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

require_admin();

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT certificate_path FROM participants WHERE id = ?');
$stmt->execute([$id]);
$path = $stmt->fetchColumn();

// Stop with a simple message
function not_found()
{
    http_response_code(404);
    exit('Certificate not found.');
}

if (!$path || strpos($path, 'uploads/certificates/') !== 0 || strpos($path, '..') !== false) {
    not_found();
}

$full = __DIR__ . '/../' . $path;

if (!is_file($full)) {
    not_found();
}

// Look inside the file to find its real type
$finfo   = new finfo(FILEINFO_MIME_TYPE);
$mime    = $finfo->file($full);
$allowed = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];

if (!isset($allowed[$mime])) {
    not_found();
}

header('Content-Type: ' . $mime);
header('X-Content-Type-Options: nosniff');
header('Content-Disposition: inline; filename="certificate.' . $allowed[$mime] . '"');
header('Content-Length: ' . filesize($full));
readfile($full);
exit;