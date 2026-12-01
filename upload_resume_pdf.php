<?php
require __DIR__ . '/session_bootstrap.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'jobseeker') {
    die("Доступ запрещен. Загружать PDF может только соискатель.");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: jobseekerpage.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];

//Найти резюме пользователя
$stmt = $connection->prepare("SELECT id FROM resumes WHERE user_id = :uid LIMIT 1");
$stmt->execute(['uid' => $userId]);
$resumeId = $stmt->fetchColumn();

if ($resumeId === false) {
    $_SESSION['pdf_message'] = "Сначала создайте резюме.";
    header('Location: jobseekerpage.php');
    exit;
}
$resumeId = (int) $resumeId;

//Чек загрузки
if (!isset($_FILES['pdf']) || $_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
    $_SESSION['pdf_message'] = "Ошибка загрузки файла.";
    header('Location: jobseekerpage.php');
    exit;
}

$file = $_FILES['pdf'];

if ($file['size'] > 5 * 1024 * 1024) {
    $_SESSION['pdf_message'] = "Файл больше 5 МБ.";
    header('Location: jobseekerpage.php');
    exit;
}

$mime = function_exists('mime_content_type') ? mime_content_type($file['tmp_name']) : '';

if ($mime !== 'application/pdf') {
    // Проверка сигнатуры
    $fh = fopen($file['tmp_name'], 'rb');
    $sig = fread($fh, 5);
    fclose($fh);
    if ($sig !== '%PDF-') {
        $_SESSION['pdf_message'] = "Файл не является PDF.";
        header('Location: jobseekerpage.php');
        exit;
    }
    $mime = 'application/pdf';
}

$fh = fopen($file['tmp_name'], 'rb');
$sig = fread($fh, 5);
fclose($fh);
if ($sig !== '%PDF-') {
    $_SESSION['pdf_message'] = "Файл повреждён или не является PDF.";
    header('Location: jobseekerpage.php');
    exit;
}

$storedName = bin2hex(random_bytes(16)) . '.pdf';
$uploadDir = __DIR__ . '/uploads/resumes/';
$destPath = $uploadDir . $storedName;

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    $_SESSION['pdf_message'] = "Не удалось сохранить файл на сервере.";
    header('Location: jobseekerpage.php');
    exit;
}

$stmt = $connection->prepare("SELECT stored_name FROM resume_files WHERE resume_id = :rid");
$stmt->execute(['rid' => $resumeId]);
$old = $stmt->fetchColumn();
if ($old !== false && is_file($uploadDir . $old)) {
    unlink($uploadDir . $old);
}

$stmt = $connection->prepare(
    "INSERT INTO resume_files (resume_id, original_name, stored_name, mime_type, size_bytes)
     VALUES (:rid, :orig, :stored, :mime, :size)
     ON DUPLICATE KEY UPDATE
        original_name = VALUES(original_name),
        stored_name   = VALUES(stored_name),
        mime_type     = VALUES(mime_type),
        size_bytes    = VALUES(size_bytes),
        uploaded_at   = CURRENT_TIMESTAMP"
    );
$stmt->execute([
    'rid'    => $resumeId,
    'orig'   => substr($file['name'], 0, 255),
    'stored' => $storedName,
    'mime'   => $mime,
    'size'   => (int) $file['size'],
]);

$_SESSION['pdf_message'] = "PDF успешно загружен.";
header('Location: jobseekerpage.php');
exit;