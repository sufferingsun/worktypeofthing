<?php
require __DIR__ . '/session_bootstrap.php';
session_start();
require __DIR__ . '/search_helpers.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'jobseeker') {
    die("Доступ запрещен. Вы должны быть соискателем.");
}

$userId = (int) $_SESSION['user_id'];
$q = trim($_GET['q'] ?? '');

$sql = "SELECT a.id AS app_id, a.created_at,
               v.id AS vacancy_id, v.title, v.description, v.salary,
               u.username AS employer_name
        FROM applications a
        JOIN vacancies v ON a.vacancy_id = v.id
        JOIN users u ON v.user_id = u.id
        WHERE a.user_id = :user_id";
$params = ['user_id' => $userId];

if ($q !== '') {
    $sql .= " AND (v.title LIKE :q1 OR v.description LIKE :q2 OR u.username LIKE :q3)";
    $like = '%' . like_escape($q) . '%';
    $params['q1'] = $like;
    $params['q2'] = $like;
    $params['q3'] = $like;
}
$sql .= " ORDER BY a.id DESC";

$stmt = $connection->prepare($sql);
$stmt->execute($params);
$apps = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
	<title>Мои отклики</title><link rel="stylesheet" href="forms.css" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body class="<?= current_theme_class() ?>">
    <h1>Мои отклики</h1>
    
    <form method="GET">
        <input type="text" name="q" value="<?= h($q) ?>"placeholder="Поиск по вакансии или работодателю">
        <button type="submit">Найти</button>
        <?php if ($q !== ''): ?>
            <a href="myapplications.php">Сбросить</a>
        <?php endif; ?>
    </form>

    <?php if (empty($apps)): ?>
        <p>Вы покане откликнулись ни на одну вакансию.</p>
        <p><a href="alljobs.php">Смотреть все вакансии</a></p>
    <?php else: ?>
        <?php foreach ($apps as $app): ?>
            <div>
                <h3><?= htmlspecialchars($app['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><strong>Описание:</strong> <?= nl2br(htmlspecialchars($app['description'], ENT_QUOTES, 'UTF-8')) ?></p>
                <?php if ($app['salary']): ?>
                    <p><strong>Зарплата:</strong> <?= htmlspecialchars($app['salary'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <p>
                    Работодатель: <?= htmlspecialchars($app['employer_name'], ENT_QUOTES, 'UTF-8') ?><br>
                    Отклик отправлен: <?= htmlspecialchars($app['created_at'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <p><a href="private.php">Вернуться в личный кабинет</a></p>
</body>
</html>