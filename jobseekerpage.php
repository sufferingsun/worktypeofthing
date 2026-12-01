<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
require __DIR__ . '/session_bootstrap.php';
session_start();

//Только соискатель может создавать резюме
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'jobseeker') {
    die("Доступ запрещен. Вы должны быть соискателем.");
}

$userId = (int) $_SESSION['user_id'];
$message = '';

$stmt = $connection->prepare(
    "SELECT * FROM resumes WHERE user_id = :user_id LIMIT 1"
    );
$stmt->execute(['user_id' => $userId]);
$resume = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $experience = trim($_POST['experience'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    
    if ($title && $experience && $skills) {
        if ($resume) {
            // Резюме уже есть — обновляем
            $stmt = $connection->prepare(
                "UPDATE resumes
                 SET title = :title, experience = :experience, skills = :skills
                 WHERE user_id = :user_id"
                );
            $stmt->execute([
                'title' => $title,
                'experience' => $experience,
                'skills' => $skills,
                'user_id' => $userId
            ]);
            $message = "<p class='success'>Резюме успешно обновлено!</p>";
        } else {
            // Резюме нет — создаём
            $stmt = $connection->prepare(
                "INSERT INTO resumes (user_id, title, experience, skills)
                 VALUES (:user_id, :title, :experience, :skills)"
                );
            $stmt->execute([
                'user_id' => $userId,
                'title' => $title,
                'experience' => $experience,
                'skills' => $skills
            ]);
            $message = "<p class='success'>Резюме успешно создано!</p>";
        }
        
        // Перечитываем резюме, чтобы форма показала актуальные данные
        $stmt = $connection->prepare(
            "SELECT * FROM resumes WHERE user_id = :user_id LIMIT 1"
            );
        $stmt->execute(['user_id' => $userId]);
        $resume = $stmt->fetch();
    } else {
        $message = "<p class='error'>Заполните все поля.</p>";
    }
}

$valTitle = htmlspecialchars($resume['title'] ?? '', ENT_QUOTES, 'UTF-8');
$valExperience = htmlspecialchars($resume['experience'] ?? '', ENT_QUOTES, 'UTF-8');
$valSkills = htmlspecialchars($resume['skills'] ?? '', ENT_QUOTES, 'UTF-8');
$isEdit = (bool) $resume;
?>

<!DOCTYPE html>
<html>
<head>
	<title><?= $isEdit ? 'Редактировать резюме' : 'Создать резюме' ?></title>
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
<link rel="stylesheet" href="forms.css" /></head>
<body class="<?= current_theme_class() ?>">
    <h1><?= $isEdit ? 'Редактировать резюме' : 'Создать резюме' ?></h1>
    <?= $message ?>
    <form method="POST">
        <div class="form-element">
            <label>Желаемая должность</label>
            <input type="text" name="title" value="<?= $valTitle ?>" required>
        </div>
        <div class="form-element">
            <label>Опыт работы</label>
            <textarea name="experience" rows="4" required><?= $valExperience ?></textarea>
        </div>
        <div class="form-element">
            <label>Навыки</label>
            <textarea name="skills" rows="3" required><?= $valSkills ?></textarea>
        </div>
        <button type="submit"><?= $isEdit ? 'Сохранить изменения' : 'Сохранить' ?></button>
    </form>
    
    
<?php
    $pdfMsg = $_SESSION['pdf_message'] ?? '';
    unset($_SESSION['pdf_message']);
    ?>
    <?php if ($pdfMsg): ?>
        <p class="success"><?= htmlspecialchars($pdfMsg, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <!-- блок PDF: только если резюме есть -->
    <?php if ($resume): ?>
        <?php
        $stmt = $connection->prepare(
            "SELECT original_name, size_bytes, uploaded_at
             FROM resume_files WHERE resume_id = :rid"
        );
        $stmt->execute(['rid' => (int) $resume['id']]);
        $pdf = $stmt->fetch();
        ?>

        <h2>PDF-версия резюме</h2>

        <?php if ($pdf): ?>
            <p>
                Загружен: <strong><?= htmlspecialchars($pdf['original_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                (<?= round($pdf['size_bytes'] / 1024, 1) ?> КБ,
                <?= htmlspecialchars($pdf['uploaded_at'], ENT_QUOTES, 'UTF-8') ?>)
            </p>
            <p><a href="download_pdf.php?resume_id=<?= (int) $resume['id'] ?>">Скачать PDF</a></p>
        <?php endif; ?>

        <form method="POST" action="upload_resume_pdf.php" enctype="multipart/form-data">
            <div class="form-element">
                <label>Выберите PDF (до 5 МБ)</label>
                <input type="file" name="pdf" accept="application/pdf" required>
            </div>
            <button type="submit">Загрузить PDF</button>
        </form>
    <?php else: ?>
        <p class="error">Сначала создайте резюме, чтобы загрузить PDF.</p>
    <?php endif; ?>

    <p><a href="private.php">Вернуться в личный кабинет</a></p>
</body>
</html>