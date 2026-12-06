<h1>Регистрация</h1>

<?php if (!empty($error)): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>

<form method="POST" action="index.php?page=register" name="signup-form">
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

    <button type="submit">Зарегистрироваться</button>
</form>

<div class="gotoanother">
    <p>У меня уже есть аккаунт: <a href="index.php?page=login">Войти</a></p>
</div>

<p><a href="index.php" class="btn">На главную</a></p>