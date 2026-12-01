<?php
require __DIR__ . '/session_bootstrap.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$username = htmlspecialchars($_SESSION['username'] ?? 'Пользователь', ENT_QUOTES, 'UTF-8');
$role = $_SESSION['role'] ?? 'jobseeker';
?>
<!DOCTYPE html>
<html>
<head>
	<title>Личный кабинет</title><link rel="stylesheet" href="forms.css" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body class="<?= current_theme_class() ?>">
    <h1>Личный кабинет</h1>
    <p>Здравствуйте, <strong><?= $username ?></strong>! 
       (<?= $role === 'employer' ? 'Работодатель' : 'Соискатель' ?>)</p>

    <div>
        
        <?php if ($role === 'jobseeker'): ?>
            <!-- Соискатель -->
            <a href="jobseekerpage.php">Моё резюме</a>
            <a href="loginout.php">Выйти из аккаунта</a>
            <a href="alljobs.php">Смотреть все вакансии</a>
            <a href="myapplications.php">Мои отклики</a>
            <a href="index.php">На главную</a>
            <a href="settings.php">Настройки</a>
        <?php else: ?>
            <!-- Работодатель -->
            <a href="employerpage.php">Создать вакансию</a>
            <a href="loginout.php">Выйти из аккаунта</a>
            <a href="myvacancies.php">Мои вакансии</a>
            <a href="allresume.php">Смотреть все резюме</a>
            <a href="vacancyapplications.php">Отклики на мои вакансии</a>
            <a href="index.php">На главную</a>
            <a href="settings.php">Настройки</a>
        <?php endif; ?>

    </div>

</body>
</html>