<?php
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
<body>
<div class="top">
	<h1>Личный кабинет</h1>
	<br>
    <p>Здравствуйте, <strong><?= $username ?></strong>! (<?= $role === 'employer' ? 'Работодатель' : 'Соискатель' ?>)</p>
</div>
    
    <div>
        <?php if ($role === 'jobseeker'): ?>
            <!-- Соискатель -->
            <div class = "privatelist">
            	<a class="btn" href="jobseekerpage.php">Моё резюме</a>
            	<br>
            	<a class="btn" href="index.php">На главную</a>
            	<br>
            	<a class="btn" href="alljobs.php">Смотреть все вакансии</a>
            	<br>
            	<a class="btn" href="myapplications.php">Мои отклики</a>
            	<br>
            	<a class="btn" href="loginout.php">Выйти из аккаунта</a>
            </div>
        <?php else: ?>
            <!-- Работодатель -->
            <div class = "privatelist">
            	<a class="btn" href="employerpage.php">Создать вакансию</a>
            	<br>
            	<a class="btn" href="index.php">На главную</a>
            	<br>
            	<a class="btn" href="myvacancies.php">Мои вакансии</a>
            	<br>
            	<a class="btn" href="allresume.php">Смотреть все резюме</a>
            	<br>
            	<a class="btn" href="vacancyapplications.php">Отклики на мои вакансии</a>
            	<br>
            	<a class="btn" href="loginout.php">Выйти из аккаунта</a>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>