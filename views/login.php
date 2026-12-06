<h1>Вход</h1>

<?php if (!empty($error)): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>

<form method="POST" action="index.php?page=login" name="signin-form">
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
    <button type="submit">Войти в аккаунт</button>
</form>

<div class="gotoanother">
    <p>У меня нет аккаунта: <a href="index.php?page=register">Регистрация</a></p>
</div>

<p><a href="index.php" class="btn">На главную</a></p>