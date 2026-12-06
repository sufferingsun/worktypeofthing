<h1>Мои отклики</h1>

<form method="GET" action="index.php">
    <input type="hidden" name="page" value="my-applications">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Поиск по вакансии или работодателю">
    <button type="submit">Найти</button>
    <?php if ($q !== ''): ?>
        <a class="btn" href="index.php?page=my-applications">Сбросить</a>
    <?php endif; ?>
</form>

<?php if (empty($apps)): ?>
    <p>Вы пока не откликнулись ни на одну вакансию.</p>
    <p><a href="index.php?page=vacancies">Смотреть все вакансии</a></p>
<?php else: ?>
    <?php foreach ($apps as $app): ?>
        <div class="vacansi">
            <h3><?= e($app['title']) ?></h3>
            <p><strong>Описание:</strong> <?= nl2br(e($app['description'])) ?></p>
            <?php if ($app['salary']): ?>
                <p><strong>Зарплата:</strong> <?= e($app['salary']) ?></p>
            <?php endif; ?>
            <p>
                Работодатель: <?= e($app['employer_name']) ?><br>
                Отклик отправлен: <?= e($app['created_at']) ?>
            </p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<p><a href="index.php?page=private">Вернуться в личный кабинет</a></p>