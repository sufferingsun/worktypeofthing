<h1>Добро пожаловать!</h1>

<div>
    <?php if ($user): ?>
        <a href="index.php?page=private">
            Личный кабинет (<?= e($user['username']) ?>)
        </a>
    <?php else: ?>
        <a href="index.php?page=login">Вход</a>
        <a href="index.php?page=register">Регистрация</a>
    <?php endif; ?>
</div>

<hr>
<h2>Все вакансии</h2>
<?php if (empty($latestVacancies)): ?>
    <p>Пока нет ни одной вакансии.</p>
<?php else: ?>
    <ul>
        <?php foreach ($latestVacancies as $v): ?>
            <li>
                <strong><?= e($v['title']) ?></strong>
                <?php if ($v['salary']): ?> — <?= e($v['salary']) ?><?php endif; ?>
                <span>(<?= e($v['employer']) ?>)</span>
            </li>
        <?php endforeach; ?>
    </ul>
    <p><a class="btn" href="index.php?page=vacancies">Смотреть все вакансии</a></p>
<?php endif; ?>

<hr>
<h2>Все резюме</h2>
<?php if (empty($latestResumes)): ?>
    <p>Пока нет ни одного резюме.</p>
<?php else: ?>
    <ul>
        <?php foreach ($latestResumes as $r): ?>
            <li>
                <strong><?= e($r['title']) ?></strong>
                <span>(<?= e($r['username']) ?>)</span>
            </li>
        <?php endforeach; ?>
    </ul>
    <p><a class="btn" href="index.php?page=resumes">Смотреть все резюме</a></p>
<?php endif; ?>