<?php
require __DIR__ . '/session_bootstrap.php';
session_start();

// Проверка: только работодатель может создавать вакансии
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    die("Доступ запрещен. Вы должны быть работодателем.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $salary = trim($_POST['salary'] ?? '');
    
    if ($title && $description) {
        $stmt = $connection->prepare(
            "INSERT INTO vacancies (user_id, title, description, salary)
             VALUES (:user_id, :title, :description, :salary)"
            );
        $stmt->execute([
            'user_id' => $_SESSION['user_id'],
            'title' => $title,
            'description' => $description,
            'salary' => $salary
        ]);
        echo "<p class='success'>Вакансия успешно опубликована!</p>";
    } else {
        echo "<p class='error'>Заполните обязательные поля.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Создать вакансию</title><link rel="stylesheet" href="forms.css" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body class="<?= current_theme_class() ?>">
    <h1>Создать вакансию</h1>
    <form method="POST">
        <div class="form-element">
            <label>Название вакансии</label>
            <input type="text" name="title" required>
        </div>
        <div class="form-element">
            <label>Описание</label>
            <textarea name="description" rows="5" required></textarea>
        </div>
        <div class="form-element">
            <label>Зарплата (необязательно)</label>
            <input type="text" name="salary">
        </div>
        <button type="submit">Опубликовать</button>
    </form>
    <p><a href="private.php">Вернуться в личный кабинет</a></p>
</body>
</html>