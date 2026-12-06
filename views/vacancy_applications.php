<h1>Отклики на мои вакансии</h1>

<?php if (empty($apps)): ?>
    <p>Пока никто не откликнулся на ваши вакансии.</p>
<?php else: ?>
    <?php foreach ($apps as $app): ?>
        <div class="vacansi">
            <h3>Вакансия: <?= e($app['vacancy_title']) ?></h3>
            <p>
                <strong>Соискатель:</strong> <?= e($app['seeker_name']) ?>
                (<?= e($app['seeker_email']) ?>)
            </p>

            <?php if ($app['resume_title']): ?>
                <p><strong>Резюме:</strong> <?= e($app['resume_title']) ?></p>
                <p><strong>Опыт:</strong> <?= nl2br(e($app['experience'])) ?></p>
                <p><strong>Навыки:</strong> <?= nl2br(e($app['skills'])) ?></p>
            <?php else: ?>
                <p>Резюме не найдено.</p>
            <?php endif; ?>

            <p>Отклик получен: <?= e($app['created_at']) ?></p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<p><a href="index.php?page=private">Вернуться в личный кабинет</a></p>