<?php
require __DIR__ . '/session_bootstrap.php';
session_start();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = is_string($_POST['username'] ?? null)
            ? trim($_POST['username']) : '';
        $email = is_string($_POST['email'] ?? null)
            ? trim($_POST['email']) : '';
        $password = is_string($_POST['password'] ?? null)
            ? $_POST['password'] : '';
        $role = $_POST['role'] ?? 'jobseeker';
            if (!in_array($role, ['employer', 'jobseeker'])) {
                $role = 'jobseeker';
            }
        $error = '';

        if (!preg_match('/\A[a-zA-Z0-9]{1,25}\z/', $username)) {
            $error = 'Имя должно содержать от 1 до 25 латинских букв или цифр.';
        } elseif (strlen($email) > 100
            || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Введите корректный email длиной до 100 байт.';
        } elseif (strlen($password) < 12 || strlen($password) > 72
            || strpos($password, "\0") !== false) {
            $error = 'Пароль должен содержать от 12 до 72 байт без нулевого байта.';
        } else {
            try {
                $query = $connection->prepare(
                    'SELECT id FROM users WHERE username = :username LIMIT 1'
                );
                $query->execute(['username' => $username]);

                if ($query->fetchColumn() !== false) {
                    $error = 'Это имя пользователя уже занято!';
                } else {
                    $query = $connection->prepare(
                        'SELECT id FROM users WHERE email = :email LIMIT 1'
                    );
                    $query->execute(['email' => $email]);

                    if ($query->fetchColumn() !== false) {
                        $error = 'Этот адрес уже зарегистрирован!';
                    } else {
                        $password_hash = password_hash($password, PASSWORD_BCRYPT);
                        $query = $connection->prepare(
                            'INSERT INTO users (username, password, email, role)
                             VALUES (:username, :password_hash, :email, :role)'
                        );
                        $query->execute([
                            'username' => $username,
                            'password_hash' => $password_hash,
                            'email' => $email,
                            'role' => $role,
                        ]);
                        echo '<p class="success">Регистрация прошла успешно!</p>';
                    }
                }
            } catch (PDOException $e) {
                if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                    $error = 'Имя пользователя или email уже используются!';
                } else {
                    error_log($e->getMessage());
                    $error = 'Не удалось завершить регистрацию. Попробуйте позже.';
                }
            }
        }

        if ($error !== '') {
            echo '<p class="error">'
                . htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
                . '</p>';
        }
    }
?>

<!DOCTYPE html>
<html>
<head>
	<title>Register</title>
	<link rel="stylesheet" href="forms.css" />
	<link rel="stylesheet" href="forms.css" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=DotGothic16&family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body class="<?= current_theme_class() ?>">
	<form method="post" action="" name="signup-form">
		<div class="form-element">
			<label for="signup-username">Имя пользователя</label>
			<input id="signup-username" type="text" name="username"
				pattern="[a-zA-Z0-9]+" maxlength="25" required />
		</div>
		<div class="form-element">
			<label for="signup-email">Почта</label>
			<input id="signup-email" type="email" name="email"
				maxlength="100" required />
		</div>
		<div class="form-element">
			<label for="signup-password">Пароль</label>
			<input id="signup-password" type="password" name="password"
				autocomplete="new-password" required />
		</div>
		<div class="radio-group">
			<label>Кто вы?</label>
			<input type="radio" id="role-jobseeker" name="role" value="jobseeker" checked>
			<label for="role-jobseeker">Соискатель</label>
			<input type="radio" id="role-employer" name="role" value="employer">
			<label for="role-employer">Работодатель</label>
		</div>

		<button type="submit" name="register" value="register">Зарегистрироваться</button>
	</form>
	<div class="gotoanother">
		<p>У меня уже есть аккаунт: <a href="login.php">Войти</a>
		<br>
	</div>
	<p><a href="index.php" class="btn">На главную</a></p>
</p>
</body>
</html>