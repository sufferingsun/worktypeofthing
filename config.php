<?php
define('USER', 'root');
define('PASSWORD', '18_18P!');
define('HOST', 'localhost');
define('DATABASE', 'users_db');

try {
    $connection = new PDO(
        'mysql:host=' . HOST . ';dbname=' . DATABASE . ';charset=utf8mb4',
        USER,
        PASSWORD,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
        );
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Не удалось подключиться к базе данных.'  . $e->getMessage());
}
?>