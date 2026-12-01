<?php
require __DIR__ . '/session_bootstrap.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'jobseeker') {
    die("Доступ запрещен. Откликаться могут только соискатели.");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: alljobs.php');
    exit;
}

$userId    = (int) $_SESSION['user_id'];
$vacancyId = (int) ($_POST['vacancy_id'] ?? 0);

if ($vacancyId <= 0) {
    die("Некорректный идентификатор вакансии.");
}

//Чек существования вакансии
$stmt = $connection->prepare("SELECT id FROM vacancies WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $vacancyId]);
if ($stmt->fetchColumn() === false) {
    die("Вакансия не найдена.");
}

//Чек наличия резюме
$stmt = $connection->prepare("SELECT id FROM resumes WHERE user_id = :user_id LIMIT 1");
$stmt->execute(['user_id' => $userId]);
if ($stmt->fetchColumn() === false) {
    $_SESSION['apply_message'] = "Сначала создайте резюме, чтобы откликнуться.";
    header('Location: jobseekerpage.php');
    exit;
}

try {
    $stmt = $connection->prepare(
        "INSERT INTO applications (vacancy_id, user_id)
         VALUES (:vacancy_id, :user_id)"
        );
    $stmt->execute(['vacancy_id' => $vacancyId, 'user_id' => $userId]);
    $_SESSION['apply_message'] = "Отклик отправлен!";
} catch (PDOException $e) {
    if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
        $_SESSION['apply_message'] = "Вы уже откликались на эту вакансию.";
    } else {
        error_log($e->getMessage());
        $_SESSION['apply_message'] = "Не удалось отправить отклик. Попробуйте позже.";
    }
}

$back = $_POST['back'] ?? 'alljobs.php';
if (!in_array($back, ['alljobs.php', 'myapplications.php'], true)) {
    $back = 'alljobs.php';
}
header('Location: ' . $back);
exit;