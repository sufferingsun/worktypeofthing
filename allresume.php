<?php
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/search_helpers.php';

$q = trim($_GET['q'] ?? '');

$sql = "SELECT resumes.*, users.username, users.email
        FROM resumes
        JOIN users ON resumes.user_id = users.id";
$params = [];

if ($q !== '') {
    $sql .= " WHERE resumes.title LIKE :q1
              OR resumes.experience LIKE :q2
              OR resumes.skills LIKE :q3
              OR users.username LIKE :q4";
    $like = '%' . like_escape($q) . '%';
    $params['q1'] = $like;
    $params['q2'] = $like;
    $params['q3'] = $like;
    $params['q4'] = $like;
}

$sql .= " ORDER BY resumes.id DESC";

$stmt = $connection->prepare($sql);
$stmt->execute($params);
$resumes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
	<title>Все резюме</title><link rel="stylesheet" href="forms.css" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body>
    <h1>Все резюме</h1>
    
    <form method="GET">
        <input type="text" name="q" value="<?= h($q) ?>"placeholder="Поиск по должности, опыту, навыкам, имени">
        <button type="submit">Найти</button>
        <?php if ($q !== ''): ?>
            <a href="allresume.php">Сбросить</a>
        <?php endif; ?>
    </form>

    <?php if ($q !== '' && empty($resumes)): ?>
        <p>По запросу «<?= h($q) ?>» ничего не найдено.</p>
    <?php endif; ?>
    
    
    <?php if (empty($resumes)): ?>
        <p>Пока нет ни одного резюме.</p>
    <?php else: ?>
        <?php foreach ($resumes as $resume): ?>
            <div class="vacansi">
                <h3><?= htmlspecialchars($resume['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><strong>Опыт работы:</strong> <?= nl2br(htmlspecialchars($resume['experience'], ENT_QUOTES, 'UTF-8')) ?></p>
                <p><strong>Навыки:</strong> <?= nl2br(htmlspecialchars($resume['skills'], ENT_QUOTES, 'UTF-8')) ?></p>
                <p>
                    <strong>Соискатель:</strong> <?= htmlspecialchars($resume['username'], ENT_QUOTES, 'UTF-8') ?> 
                    (<?= htmlspecialchars($resume['email'], ENT_QUOTES, 'UTF-8') ?>)
                </p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <p><a href="private.php">Вернуться в личный кабинет</a></p>
    <p><a href="index.php">Вернуться на главную</a></p>
</body>
</html>