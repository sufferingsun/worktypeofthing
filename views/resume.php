<h1><?= $isEdit ? 'Редактировать резюме' : 'Создать резюме' ?></h1>

<?php if ($message): ?>
    <p class="success"><?= e($message) ?></p>
<?php endif; ?>

<form method="POST" action="index.php?page=resume">
    <div class="form-element">
        <label>Желаемая должность</label>
        <input type="text" name="title" value="<?= e($resume['title'] ?? '') ?>" required>
    </div>
    <div class="form-element">
        <label>Опыт работы</label>
        <textarea name="experience" rows="4" required><?= e($resume['experience'] ?? '') ?></textarea>
    </div>
    <div class="form-element">
        <label>Навыки</label>
        <textarea name="skills" rows="3" required><?= e($resume['skills'] ?? '') ?></textarea>
    </div>
    <button type="submit"><?= $isEdit ? 'Сохранить изменения' : 'Сохранить' ?></button>
</form>

<p><a href="index.php?page=private">Вернуться в личный кабинет</a></p>