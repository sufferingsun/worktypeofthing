<?php
require __DIR__ . '/session_bootstrap.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    die("Доступ запрещен. Вы должны быть работодателем.");
}

$userId = (int) $_SESSION['user_id'];

$stmt = $connection->prepare(
    "SELECT a.id AS app_id, a.created_at,
        v.title AS vacancy_title,
        u.username AS seeker_name, u.email AS seeker_email,
        r.title AS resume_title, r.experience, r.skills,
        r.id AS resume_id, rf.original_name AS pdf_name
    FROM applications a
    JOIN vacancies v ON a.vacancy_id = v.id
    JOIN users u ON a.user_id = u.id
    LEFT JOIN resumes r ON r.user_id = u.id
    LEFT JOIN resume_files rf ON rf.resume_id = r.id
    WHERE v.user_id = :user_id
    ORDER BY a.id DESC"
    );
$stmt->execute(['user_id' => $userId]);
$apps = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
	<title>Отклики на мои вакансии</title><link rel="stylesheet" href="forms.css" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body class="<?= current_theme_class() ?>">
    <h1>Отклики на мои вакансии</h1>

    <?php if (empty($apps)): ?>
        <p>Пока никто не откликнулся на ваши вакансии.</p>
    <?php else: ?>
        <?php foreach ($apps as $app): ?>
            <div>
                <h3>Вакансия: <?= htmlspecialchars($app['vacancy_title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><strong>Соискатель:</strong> <?= htmlspecialchars($app['seeker_name'], ENT_QUOTES, 'UTF-8') ?>
                   (<?= htmlspecialchars($app['seeker_email'], ENT_QUOTES, 'UTF-8') ?>)</p>

                <?php if ($app['resume_title']): ?>
                    <p><strong>Резюме:</strong> <?= htmlspecialchars($app['resume_title'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p><strong>Опыт:</strong> <?= nl2br(htmlspecialchars($app['experience'], ENT_QUOTES, 'UTF-8')) ?></p>
                    <p><strong>Навыки:</strong> <?= nl2br(htmlspecialchars($app['skills'], ENT_QUOTES, 'UTF-8')) ?></p>
                    
                    <?php if ($app['pdf_name']): ?>
    					<p><a href="download_pdf.php?resume_id=<?= (int) $app['resume_id'] ?>"> Скачать PDF-резюме </a></p>
					<?php endif; ?>
                <?php else: ?>
                    <p>Резюме не найдено.</p>
                <?php endif; ?>

                <p>
                    Отклик получен: <?= htmlspecialchars($app['created_at'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <p><a href="private.php">Вернуться в личный кабинет</a></p>
</body>
</html>