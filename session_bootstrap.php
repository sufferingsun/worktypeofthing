<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/SessionHandlerDB.php';

$handler = new SessionHandlerDB($connection, 1440);
session_set_save_handler($handler, true);

function current_theme_class(): string
{
    $theme = $_SESSION['theme'] ?? 'light';
    if (!in_array($theme, ['light', 'dark', 'colorblind'], true)) {
        $theme = 'light';
    }
    return 'theme-' . $theme;
}


function current_lang(): string
{
    $lang = $_SESSION['lang'] ?? 'ru';
    if (!in_array($lang, ['ru', 'en'], true)) {
        $lang = 'ru';
    }
    return $lang;
}