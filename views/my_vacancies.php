<h1>Мои вакансии</h1>

<form method="GET" action="index.php">
    <input type="hidden" name="page" value="my-vacancies">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Поиск по моим вакансиям">
    <button type="submit">Найти</button>
    <?php if ($q !== ''): ?>
        <a class="btn" href="index.php?page=my-vacancies">Сбросить</a>
    <?php endif; ?>
</form>

<?php if (empty($vacancies)): ?>
    <p>Вы пока не создали ни одной вакансии.</p>
    <p><a href="index.php?page=vacancy-create">Создать вакансию</a></p>
<?php else: ?>
    <?php foreach ($vacancies as $vacancy): ?>
        <div class="vacansi">
            <h3><?= e($vacancy['title']) ?></h3>
            <p><strong>Описание:</strong> <?= nl2br(e($vacancy['description'])) ?></p>
            <?php if ($vacancy['salary']): ?>
                <p><strong>Зарплата:</strong> <?= e($vacancy['salary']) ?></p>
            <?php endif; ?>
            <p>
                <a href="index.php?page=vacancy-edit&id=<?= (int) $vacancy['id'] ?>">
                    Редактировать
                </a>
            </p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<p><a href="index.php?page=private">Вернуться в личный кабинет</a></p>