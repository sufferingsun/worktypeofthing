<?php
require __DIR__ . '/session_bootstrap.php'; 
session_start();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = is_string($_POST['username'] ?? null)
            ? trim($_POST['username']) : '';
        $password = is_string($_POST['password'] ?? null)
            ? $_POST['password'] : '';

        $query = $connection->prepare(
            'SELECT id, username, password, role FROM users WHERE username = :username'
        );
        $query->execute(['username' => $username]);
        $result = $query->fetch();

        if ($result && password_verify($password, $result['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $result['id'];
            $_SESSION['username'] = $result['username'];
            $_SESSION['role'] = $result['role'];
            header('Location: private.php');
            exit;
        }

        echo '<p class="error">Неверные пароль или имя пользователя!</p>';
    }
?>

<!DOCTYPE html>
<html>
<head>
	<title>Login</title>
	<link rel="stylesheet" href="forms.css" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=DotGothic16&family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body class="<?= current_theme_class() ?>">
	<form method="post" action="" name="signin-form">
		<div class="form-element">
			<label for="signin-username">Имя пользователя</label>
			<br>
			<input id="signin-username" type="text" name="username"
				pattern="[a-zA-Z0-9]+" maxlength="25"
				autocomplete="username" required />
		</div>
		<div class="form-element">
			<label for="signin-password">Пароль</label>
			<br>
			<input id="signin-password" type="password" name="password"
				autocomplete="current-password" required />
		</div>
		<button type="submit" name="login" value="login">Войти в аккаунт</button>
	</form>
	<div class="gotoanother">
		<p>У меня нет аккаунта: <a href="register.php">Регистрация</a>
		<br>
	</div>
	<p><a href="index.php" class="btn">На главную</a></p>
</body>
</html>