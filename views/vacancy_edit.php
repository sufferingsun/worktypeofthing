<h1>Редактировать вакансию</h1>

<?php if ($message): ?>
    <p class="success"><?= e($message) ?></p>
<?php endif; ?>

<form method="POST" action="index.php?page=vacancy-edit&id=<?= (int) $vacancy['id'] ?>">
    <div class="form-element">
        <label>Название вакансии</label>
        <input type="text" name="title" value="<?= e($vacancy['title']) ?>" required>
    </div>
    <div class="form-element">
        <label>Описание</label>
        <textarea name="description" rows="5" required><?= e($vacancy['description']) ?></textarea>
    </div>
    <div class="form-element">
        <label>Зарплата (необязательно)</label>
        <input type="text" name="salary" value="<?= e($vacancy['salary'] ?? '') ?>">
    </div>
    <button type="submit">Сохранить изменения</button>
</form>

<p><a href="index.php?page=my-vacancies">К моим вакансиям</a></p>