<h1>Создать вакансию</h1>

<?php if (!empty($message)): ?>
    <p class="success"><?= e($message) ?></p>
<?php endif; ?>

<form method="POST" action="index.php?page=vacancy-create">
    <div class="form-element">
        <label>Название вакансии</label>
        <input type="text" name="title" required>
    </div>
    <div class="form-element">
        <label>Описание</label>
        <textarea name="description" rows="5" required></textarea>
    </div>
    <div class="form-element">
        <label>Зарплата (необязательно)</label>
        <input type="text" name="salary">
    </div>
    <button type="submit">Опубликовать</button>
</form>

<p><a href="index.php?page=private">Вернуться в личный кабинет</a></p>