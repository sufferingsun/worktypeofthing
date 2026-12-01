<?php
require __DIR__ . '/session_bootstrap.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    die("Доступ запрещен. Вы должны быть работодателем.");
}

$userId = (int) $_SESSION['user_id'];
$vacancyId = (int) ($_GET['id'] ?? 0);

if ($vacancyId <= 0) {
    die("Некорректный идентификатор вакансии.");
}

//Загрузка вакансии и проверка работодателя
$stmt = $connection->prepare(
    "SELECT * FROM vacancies WHERE id = :id AND user_id = :user_id LIMIT 1"
    );
$stmt->execute(['id' => $vacancyId, 'user_id' => $userId]);
$vacancy = $stmt->fetch();

if (!$vacancy) {
    http_response_code(404);
    die("Вакансия не найдена или у вас нет прав на её редактирование.");
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $salary = trim($_POST['salary'] ?? '');
    
    if ($title && $description) {
        $stmt = $connection->prepare(
            "UPDATE vacancies
             SET title = :title, description = :description, salary = :salary
             WHERE id = :id AND user_id = :user_id"
            );
        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'salary' => $salary,
            'id' => $vacancyId,
            'user_id' => $userId
        ]);
        $message = "<p class='success'>Вакансия успешно обновлена!</p>";
        
        $stmt = $connection->prepare(
            "SELECT * FROM vacancies WHERE id = :id AND user_id = :user_id LIMIT 1"
            );
        $stmt->execute(['id' => $vacancyId, 'user_id' => $userId]);
        $vacancy = $stmt->fetch();
    } else {
        $message = "<p class='error'>Заполните обязательные поля.</p>";
    }
}

$valTitle = htmlspecialchars($vacancy['title'], ENT_QUOTES, 'UTF-8');
$valDescription = htmlspecialchars($vacancy['description'], ENT_QUOTES, 'UTF-8');
$valSalary = htmlspecialchars($vacancy['salary'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html>
<head>
	<title>Редактировать вакансию</title><link rel="stylesheet" href="forms.css" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body class="<?= current_theme_class() ?>">
    <h1>Редактировать вакансию</h1>
    <?= $message ?>
    <form method="POST">
        <div class="form-element">
            <label>Название вакансии</label>
            <input type="text" name="title" value="<?= $valTitle ?>" required>
        </div>
        <div class="form-element">
            <label>Описание</label>
            <textarea name="description" rows="5" required><?= $valDescription ?></textarea>
        </div>
        <div class="form-element">
            <label>Зарплата (необязательно)</label>
            <input type="text" name="salary" value="<?= $valSalary ?>">
        </div>
        <button type="submit">Сохранить изменения</button>
    </form>
    <p><a href="myvacancies.php">← К моим вакансиям</a></p>
</body>
</html>
