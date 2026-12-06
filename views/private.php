<div class="top">
    <h1>Личный кабинет</h1>
    <br>
    <p>
        Здравствуйте, <strong><?= e($user['username']) ?></strong>!
        (<?= $user['role'] === 'employer' ? 'Работодатель' : 'Соискатель' ?>)
    </p>
</div>

<div>
    <?php if ($user['role'] === 'jobseeker'): ?>
        <!-- Соискатель -->
        <div class="privatelist">
            <a class="btn" href="index.php?page=resume">Моё резюме</a><br>
            <a class="btn" href="index.php">На главную</a><br>
            <a class="btn" href="index.php?page=vacancies">Смотреть все вакансии</a><br>
            <a class="btn" href="index.php?page=my-applications">Мои отклики</a><br>
            <a class="btn" href="index.php?page=logout">Выйти из аккаунта</a>
        </div>
    <?php else: ?>
        <!-- Работодатель -->
        <div class="privatelist">
            <a class="btn" href="index.php?page=vacancy-create">Создать вакансию</a><br>
            <a class="btn" href="index.php">На главную</a><br>
            <a class="btn" href="index.php?page=my-vacancies">Мои вакансии</a><br>
            <a class="btn" href="index.php?page=resumes">Смотреть все резюме</a><br>
            <a class="btn" href="index.php?page=vacancy-applications">Отклики на мои вакансии</a><br>
            <a class="btn" href="index.php?page=logout">Выйти из аккаунта</a>
        </div>
    <?php endif; ?>
</div>