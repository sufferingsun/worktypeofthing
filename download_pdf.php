<?php
require __DIR__ . '/session_bootstrap.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    die("Требуется авторизация.");
}

$resumeId = (int) ($_GET['resume_id'] ?? 0);
if ($resumeId <= 0) {
    http_response_code(400);
    die("Некорректный параметр.");
}

$userId = (int) $_SESSION['user_id'];
$role   = $_SESSION['role'] ?? '';


$stmt = $connection->prepare(
    "SELECT rf.stored_name, rf.original_name, rf.mime_type, r.user_id AS owner_id
     FROM resume_files rf
     JOIN resumes r ON r.id = rf.resume_id
     WHERE rf.resume_id = :rid
     LIMIT 1"
    );
$stmt->execute(['rid' => $resumeId]);
$file = $stmt->fetch();

if (!$file) {
    http_response_code(404);
    die("Файл не найден.");
}


$isOwner = ((int) $file['owner_id'] === $userId);
$isEmployer = ($role === 'employer');

if (!$isOwner && !$isEmployer) {
    http_response_code(403);
    die("Доступ запрещён.");
}

$path = __DIR__ . '/uploads/resumes/' . $file['stored_name'];
if (!is_file($path)) {
    http_response_code(404);
    die("Файл отсутствует на сервере.");
}


header('Content-Type: ' . $file['mime_type']);
header('Content-Disposition: attachment; filename="' . rawurlencode($file['original_name']) . '"');
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');

readfile($path);
exit;