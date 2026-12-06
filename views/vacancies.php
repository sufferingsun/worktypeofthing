<h1>Все вакансии</h1>

<form method="GET" action="index.php">
    <input type="hidden" name="page" value="vacancies">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Поиск по названию, описанию, работодателю">
    <button type="submit">Найти</button>
    <?php if ($q !== ''): ?>
        <a class="btn" href="index.php?page=vacancies">Сбросить</a>
    <?php endif; ?>
</form>

<?php if ($q !== '' && empty($vacancies)): ?>
    <p>По запросу «<?= e($q) ?>» ничего не найдено.</p>
<?php endif; ?>

<?php if ($flash): ?>
    <p class="success"><?= e($flash) ?></p>
<?php endif; ?>

<?php if ($isJobseeker && !$hasResume): ?>
    <p class="error">
        Чтобы откликаться, сначала <a href="index.php?page=resume">создайте резюме</a>.
    </p>
<?php endif; ?>

<?php if (empty($vacancies)): ?>
    <p>Пока нет ни одной вакансии.</p>
<?php else: ?>
    <?php foreach ($vacancies as $vacancy): ?>
        <div class="vacansi">
            <h3><?= e($vacancy['title']) ?></h3>
            <p><strong>Описание:</strong> <?= nl2br(e($vacancy['description'])) ?></p>
            <?php if ($vacancy['salary']): ?>
                <p><strong>Зарплата:</strong> <?= e($vacancy['salary']) ?></p>
            <?php endif; ?>
            <p><strong>Работодатель:</strong> <?= e($vacancy['username']) ?></p>

            <?php if ($isJobseeker): ?>
                <?php if (in_array((int) $vacancy['id'], $appliedIds, true)): ?>
                    <p>Вы откликнулись</p>
                <?php elseif ($hasResume): ?>
                    <form method="POST" action="index.php?page=apply">
                        <input type="hidden" name="vacancy_id" value="<?= (int) $vacancy['id'] ?>">
                        <input type="hidden" name="back" value="index.php?page=vacancies">
                        <button type="submit">Откликнуться</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<p><a href="index.php?page=private">Вернуться в личный кабинет</a></p>
<p><a href="index.php">Вернуться на главную</a></p>