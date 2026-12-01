<?php
require __DIR__ . '/session_bootstrap.php';
session_start();
require __DIR__ . '/lang.php';

$isLoggedIn = isset($_SESSION['user_id']);
$role = $_SESSION['role'] ?? null;
$username = $_SESSION['username'] ?? '';

$stmt = $connection->query(
    "SELECT v.id, v.title, v.salary, u.username AS employer
     FROM vacancies v
     JOIN users u ON v.user_id = u.id
     ORDER BY v.id DESC
     LIMIT 5"
    );
$latestVacancies = $stmt->fetchAll();

$stmt = $connection->query(
    "SELECT r.id, r.title, u.username AS seeker
     FROM resumes r
     JOIN users u ON r.user_id = u.id
     ORDER BY r.id DESC
     LIMIT 5"
    );
$latestResumes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная — Работа и резюме</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="forms.css" />
</head>
<body class="<?= current_theme_class() ?>">
    <h1><?= t('welcome') ?></h1>

    <div>
        <?php if ($isLoggedIn): ?>
            <a href="private.php">
                Личный кабинет (<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>)
            </a>
        <?php else: ?>
            <a href="login.php">
                Вход
            </a>
            <a href="register.php">
                Регистрация
            </a>
        <?php endif; ?>
    </div>

    <hr>

    <h2>Все вакансии</h2>
    <?php if (empty($latestVacancies)): ?>
        <p>Пока нет ни одной вакансии.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($latestVacancies as $v): ?>
                <li>
                    <strong><?= htmlspecialchars($v['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <?php if ($v['salary']): ?>
                        — <?= htmlspecialchars($v['salary'], ENT_QUOTES, 'UTF-8') ?>
                    <?php endif; ?>
                    <span>(<?= htmlspecialchars($v['employer'], ENT_QUOTES, 'UTF-8') ?>)</span>
                </li>
            <?php endforeach; ?>
        </ul>
        <p><a href="alljobs.php">Смотреть все вакансии →</a></p>
    <?php endif; ?>

    <hr>

    <h2>Все резюме</h2>
    <?php if (empty($latestResumes)): ?>
        <p>Пока нет ни одного резюме.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($latestResumes as $r): ?>
                <li>
                    <strong><?= htmlspecialchars($r['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <span>(<?= htmlspecialchars($r['seeker'], ENT_QUOTES, 'UTF-8') ?>)</span>
                </li>
            <?php endforeach; ?>
        </ul>
        <p><a href="allresume.php">Смотреть все резюме →</a></p>
    <?php endif; ?>

</body>
</html>