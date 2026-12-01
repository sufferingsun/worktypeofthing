<?php
require __DIR__ . '/session_bootstrap.php';
session_start();
require __DIR__ . '/search_helpers.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    die("Доступ запрещен. Вы должны быть работодателем.");
}

$userId = (int) $_SESSION['user_id'];
$q = trim($_GET['q'] ?? '');

$sql = "SELECT * FROM vacancies WHERE user_id = :user_id";
$params = ['user_id' => $userId];

if ($q !== '') {
    $sql .= " AND (title LIKE :q1 OR description LIKE :q2 OR salary LIKE :q3)";
    $like = '%' . like_escape($q) . '%';
    $params['q1'] = $like;
    $params['q2'] = $like;
    $params['q3'] = $like;
}
$sql .= " ORDER BY id DESC";

$stmt = $connection->prepare($sql);
$stmt->execute($params);
$vacancies = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
	<title>Мои вакансии</title><link rel="stylesheet" href="forms.css" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body class="<?= current_theme_class() ?>">
    <h1>Мои вакансии</h1>
    
    <form method="GET">
        <input type="text" name="q" value="<?= h($q) ?>"placeholder="Поиск по моим вакансиям">
        <button type="submit">Найти</button>
        <?php if ($q !== ''): ?>
            <a href="myvacancies.php">Сбросить</a>
        <?php endif; ?>
    </form>

    <?php if (empty($vacancies)): ?>
        <p>Вы пока не создали ни одной вакансии.</p>
        <p><a href="employerpage.php">Создать вакансию</a></p>
    <?php else: ?>
        <?php foreach ($vacancies as $vacancy): ?>
            <div>
                <h3><?= htmlspecialchars($vacancy['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><strong>Описание:</strong> <?= nl2br(htmlspecialchars($vacancy['description'], ENT_QUOTES, 'UTF-8')) ?></p>
                <?php if ($vacancy['salary']): ?>
                    <p><strong>Зарплата:</strong> <?= htmlspecialchars($vacancy['salary'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <p>
                    <a href="editvacancy.php?id=<?= (int) $vacancy['id'] ?>">
                        Редактировать
                    </a>
                </p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <p><a href="private.php">Вернуться в личный кабинет</a></p>
</body>
</html>