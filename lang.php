<?php
function t(string $key): string
{
    static $dict = [
        'ru' => [
            'welcome' => 'Добро пожаловать!',
            'all_jobs' => 'Все вакансии',
            'all_resumes' => 'Все резюме',
            'login' => 'Вход',
            'register' => 'Регистрация',
            'cabinet' => 'Личный кабинет',
            'settings' => 'Настройки',
            'logout' => 'Выйти',
            'search' => 'Найти',
        ],
        'en' => [
            'welcome' => 'Welcome!',
            'all_jobs' => 'All vacancies',
            'all_resumes' => 'All resumes',
            'login' => 'Login',
            'register' => 'Register',
            'cabinet' => 'Dashboard',
            'settings' => 'Settings',
            'logout' => 'Logout',
            'search' => 'Search',
        ],
    ];
    
    $lang = $_SESSION['lang'] ?? 'ru';
    if (!isset($dict[$lang])) {
        $lang = 'ru';
    }
    
    return $dict[$lang][$key] ?? $key;
}