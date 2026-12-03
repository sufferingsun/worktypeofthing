<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/search_helpers.php';

$isJobseeker = isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'jobseeker';
$userId = $isJobseeker ? (int) $_SESSION['user_id'] : 0;

$q = trim($_GET['q'] ?? '');

$sql = "SELECT vacancies.*, users.username
        FROM vacancies
        JOIN users ON vacancies.user_id = users.id";
$params = [];

if ($q !== '') {
    $sql .= " WHERE vacancies.title LIKE :q1
              OR vacancies.description LIKE :q2
              OR users.username LIKE :q3";
    $like = '%' . like_escape($q) . '%';
    $params['q1'] = $like;
    $params['q2'] = $like;
    $params['q3'] = $like;
}
$sql .= " ORDER BY vacancies.id DESC";

$stmt = $connection->prepare($sql);
$stmt->execute($params);
$vacancies = $stmt->fetchAll();

$appliedIds = [];
$hasResume = false;
if ($isJobseeker) {
    $stmt = $connection->prepare("SELECT vacancy_id FROM applications WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $userId]);
    $appliedIds = array_column($stmt->fetchAll(), 'vacancy_id');
    $appliedIds = array_map('intval', $appliedIds);
    
    $stmt = $connection->prepare("SELECT id FROM resumes WHERE user_id = :user_id LIMIT 1");
    $stmt->execute(['user_id' => $userId]);
    $hasResume = $stmt->fetchColumn() !== false;
}

$flash = $_SESSION['apply_message'] ?? '';
unset($_SESSION['apply_message']);
?>
<!DOCTYPE html>
<html>
<head>
	<title>Все вакансии</title><link rel="stylesheet" href="forms.css" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body>
    <h1>Все вакансии</h1>
    
    <form method="GET">
        <input type="text" name="q" value="<?= h($q) ?>"placeholder="Поиск по названию, описанию, работодателю">
        <button type="submit">Найти</button>
        <?php if ($q !== ''): ?>
            <a href="alljobs.php">Сбросить</a>
        <?php endif; ?>
    </form>

    <?php if ($q !== '' && empty($vacancies)): ?>
        <p>По запросу «<?= h($q) ?>» ничего не найдено.</p>
    <?php endif; ?>

    <?php if ($flash): ?>
        <p class="success"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($isJobseeker && !$hasResume): ?>
        <p class="error">Чтобы откликаться, сначала <a href="jobseekerpage.php">создайте резюме</a>.</p>
    <?php endif; ?>

    <?php if (empty($vacancies)): ?>
        <p>Пока нет ни одной вакансии.</p>
    <?php else: ?>
        <?php foreach ($vacancies as $vacancy): ?>
            <div class="vacansi">
                <h3><?= htmlspecialchars($vacancy['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><strong>Описание:</strong> <?= nl2br(htmlspecialchars($vacancy['description'], ENT_QUOTES, 'UTF-8')) ?></p>
                <?php if ($vacancy['salary']): ?>
                    <p><strong>Зарплата:</strong> <?= htmlspecialchars($vacancy['salary'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <p><strong>Работодатель:</strong> <?= htmlspecialchars($vacancy['username'], ENT_QUOTES, 'UTF-8') ?></p>

                <?php if ($isJobseeker): ?>
                    <?php if (in_array((int) $vacancy['id'], $appliedIds, true)): ?>
                        <p>Вы откликнулись</p>
                    <?php elseif ($hasResume): ?>
                        <form method="POST" action="apply.php">
                            <input type="hidden" name="vacancy_id" value="<?= (int) $vacancy['id'] ?>">
                            <input type="hidden" name="back" value="alljobs.php">
                            <button type="submit">
                                Откликнуться
                            </button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <p><a href="private.php">Вернуться в личный кабинет</a></p>
    <p><a href="index.php">Вернуться на главную</a></p>
</body>
</html>