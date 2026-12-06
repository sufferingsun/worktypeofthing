<h1>Все резюме</h1>

<form method="GET" action="index.php">
    <input type="hidden" name="page" value="resumes">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Поиск по должности, опыту, навыкам, имени">
    <button type="submit">Найти</button>
    <?php if ($q !== ''): ?>
        <a class="btn" href="index.php?page=resumes">Сбросить</a>
    <?php endif; ?>
</form>

<?php if ($q !== '' && empty($resumes)): ?>
    <p>По запросу «<?= e($q) ?>» ничего не найдено.</p>
<?php endif; ?>

<?php if (empty($resumes)): ?>
    <p>Пока нет ни одного резюме.</p>
<?php else: ?>
    <?php foreach ($resumes as $resume): ?>
        <div class="vacansi">
            <h3><?= e($resume['title']) ?></h3>
            <p><strong>Опыт работы:</strong> <?= nl2br(e($resume['experience'])) ?></p>
            <p><strong>Навыки:</strong> <?= nl2br(e($resume['skills'])) ?></p>
            <p>
                <strong>Соискатель:</strong> <?= e($resume['username']) ?>
                (<?= e($resume['email']) ?>)
            </p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<p><a href="index.php?page=private">Вернуться в личный кабинет</a></p>
<p><a href="index.php">Вернуться на главную</a></p>