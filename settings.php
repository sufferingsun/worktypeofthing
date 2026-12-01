<?php
require __DIR__ . '/session_bootstrap.php';
session_start();
require __DIR__ . '/lang.php';

if (!isset($_SESSION['theme'])) {
    $_SESSION['theme'] = 'light';
}
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'ru';
}

$saved = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $theme = $_POST['theme'] ?? 'light';
    if (!in_array($theme, ['light', 'dark', 'colorblind'], true)) {
        $theme = 'light';
    }
    
    $lang = $_POST['lang'] ?? 'ru';
    if (!in_array($lang, ['ru', 'en'], true)) {
        $lang = 'ru';
    }
    
    $_SESSION['theme'] = $theme;
    $_SESSION['lang'] = $lang;
    $saved = true;
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($_SESSION['lang'], ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <title>Настройки</title>
    <link rel="stylesheet" href="forms.css" />
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body class="theme-<?= htmlspecialchars($_SESSION['theme'], ENT_QUOTES, 'UTF-8') ?>">
    <h1><?= t('settings') ?></h1>

    <?php if ($saved): ?>
        <p class="success">Настройки сохранены</p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-element">
            <label>Тема оформления</label>
            <div class="radio-group">
                <input type="radio" id="theme-light" name="theme" value="light"
                    <?= $_SESSION['theme'] === 'light' ? 'checked' : '' ?>>
                <label for="theme-light">Светлая</label>

                <input type="radio" id="theme-dark" name="theme" value="dark"
                    <?= $_SESSION['theme'] === 'dark' ? 'checked' : '' ?>>
                <label for="theme-dark">Тёмная</label>
            </div>
        </div>

        <div class="form-element">
            <label>Язык интерфейса</label>
            <div class="radio-group">
                <input type="radio" id="lang-ru" name="lang" value="ru"
                    <?= $_SESSION['lang'] === 'ru' ? 'checked' : '' ?>>
                <label for="lang-ru">Русский</label>

                <input type="radio" id="lang-en" name="lang" value="en"
                    <?= $_SESSION['lang'] === 'en' ? 'checked' : '' ?>>
                <label for="lang-en">English</label>
            </div>
        </div>

        <button type="submit">Сохранить</button>
    </form>

    <p><a href="private.php">Вернуться в личный кабинет</a></p>
</body>
</html>