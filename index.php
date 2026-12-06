<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/db.php';

$page   = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];
$user   = current_user();

switch ($page) {
    
    case 'home':
        render('home', [
        'title'            => 'Главная',
        'user'             => $user,
        'latestVacancies'  => vacancy_latest($connection),
        'latestResumes'    => array_slice(resume_all($connection), 0, 5),
        ]);
        break;
        
    case 'login':
        $error = null;
        if ($method === 'POST') {
            $u = trim($_POST['username'] ?? '');
            $p = $_POST['password'] ?? '';
            $found = user_find_by_username($connection, $u);
            if ($found && password_verify($p, $found['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id']  = (int)$found['id'];
                $_SESSION['username'] = $found['username'];
                $_SESSION['role']     = $found['role'];
                header('Location: index.php?page=private');
                exit;
            }
            $error = 'Неверные пароль или имя пользователя';
        }
        render('login', ['title' => 'Вход', 'error' => $error]);
        break;
        
    case 'register':
        $error = null;
        if ($method === 'POST') {
            $u = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $p = $_POST['password'] ?? '';
            $role = in_array($_POST['role'] ?? '', ['employer','jobseeker'], true)
            ? $_POST['role'] : 'jobseeker';
            
            if (!preg_match('/\A[a-zA-Z0-9]{1,25}\z/', $u)) {
                $error = 'Имя: 1-25 латинских букв/цифр.';
            } elseif (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Введите корректный email.';
            } elseif (strlen($p) < 12 || strlen($p) > 72 || strpos($p, "\0") !== false) {
                $error = 'Пароль: 12-72 байт.';
            } elseif (user_find_by_username($connection, $u)) {
                $error = 'Имя занято.';
            } elseif (user_find_by_email($connection, $email)) {
                $error = 'Email уже зарегистрирован.';
            } else {
                user_create($connection, $u, $email, password_hash($p, PASSWORD_BCRYPT), $role);
                flash('login_success', 'Регистрация прошла успешно!');
                header('Location: index.php?page=login');
                exit;
            }
        }
        render('register', ['title' => 'Регистрация', 'error' => $error]);
        break;
        
    case 'logout':
        session_destroy();
        header('Location: index.php');
        exit;
        
    case 'private':
        if (!$user) { header('Location: index.php?page=login'); exit; }
        render('private', ['title' => 'Личный кабинет', 'user' => $user]);
        break;
        
    case 'resume':
        require_role('jobseeker');
        if ($method === 'POST') {
            $t = trim($_POST['title'] ?? '');
            $e = trim($_POST['experience'] ?? '');
            $s = trim($_POST['skills'] ?? '');
            if (!$t || !$e || !$s) {
                flash('resume', 'Заполните все поля.');
            } else {
                resume_save($connection, $user['id'], $t, $e, $s);
                flash('resume', 'Резюме сохранено!');
            }
            header('Location: index.php?page=resume');
            exit;
        }
        $resume = resume_find($connection, $user['id']);
        render('resume', [
            'title'   => $resume ? 'Редактировать резюме' : 'Создать резюме',
            'resume'  => $resume,
            'isEdit'  => (bool)$resume,
            'message' => flash('resume'),
        ]);
        break;
        
    case 'resumes':
        render('resumes', [
        'title'   => 'Все резюме',
        'resumes' => resume_all($connection, trim($_GET['q'] ?? '')),
        'q'       => trim($_GET['q'] ?? ''),
        ]);
        break;
        
    case 'vacancies':
        $q = trim($_GET['q'] ?? '');
        $isJobseeker = $user && $user['role'] === 'jobseeker';
        render('vacancies', [
            'title'       => 'Все вакансии',
            'vacancies'   => vacancy_all($connection, $q),
            'q'           => $q,
            'isJobseeker' => $isJobseeker,
            'appliedIds'  => $isJobseeker ? application_applied_ids($connection, $user['id']) : [],
            'hasResume'   => $isJobseeker && resume_find($connection, $user['id']) !== null,
            'flash'       => flash('apply'),
        ]);
        break;
        
    case 'my-vacancies':
        require_role('employer');
        $q = trim($_GET['q'] ?? '');
        render('my_vacancies', [
            'title'     => 'Мои вакансии',
            'vacancies' => vacancy_my($connection, $user['id'], $q),
            'q'         => $q,
        ]);
        break;
        
    case 'vacancy-create':
        require_role('employer');
        if ($method === 'POST') {
            $t = trim($_POST['title'] ?? '');
            $d = trim($_POST['description'] ?? '');
            $s = trim($_POST['salary'] ?? '');
            if (!$t || !$d) {
                flash('vacancy', 'Заполните обязательные поля.');
            } else {
                vacancy_create($connection, $user['id'], $t, $d, $s);
                flash('vacancy', 'Вакансия опубликована!');
            }
            header('Location: index.php?page=vacancy-create');
            exit;
        }
        render('vacancy_create', ['title' => 'Создать вакансию', 'message' => flash('vacancy')]);
        break;
        
    case 'vacancy-edit':
        require_role('employer');
        $id = (int)($_GET['id'] ?? 0);
        $vacancy = vacancy_find_for_user($connection, $id, $user['id']);
        if (!$vacancy) { http_response_code(404); exit("Вакансия не найдена."); }
        
        if ($method === 'POST') {
            $t = trim($_POST['title'] ?? '');
            $d = trim($_POST['description'] ?? '');
            $s = trim($_POST['salary'] ?? '');
            if (!$t || !$d) {
                flash('vac_edit', 'Заполните обязательные поля.');
            } else {
                vacancy_update($connection, $id, $user['id'], $t, $d, $s);
                flash('vac_edit', 'Обновлено!');
            }
            header('Location: index.php?page=vacancy-edit&id=' . $id);
            exit;
        }
        render('vacancy_edit', [
            'title'   => 'Редактировать вакансию',
            'vacancy' => $vacancy,
            'message' => flash('vac_edit'),
        ]);
        break;
        
    case 'apply':
        require_role('jobseeker');
        if ($method !== 'POST') { header('Location: index.php?page=vacancies'); exit; }
        
        $vid = (int)($_POST['vacancy_id'] ?? 0);
        if ($vid <= 0 || !vacancy_find($connection, $vid)) {
            flash('apply', 'Вакансия не найдена.');
        } elseif (!resume_find($connection, $user['id'])) {
            flash('apply', 'Сначала создайте резюме.');
            header('Location: index.php?page=resume'); exit;
        } elseif (application_create($connection, $vid, $user['id'])) {
            flash('apply', 'Отклик отправлен!');
        } else {
            flash('apply', 'Вы уже откликались.');
        }
        
        $back = $_POST['back'] ?? 'index.php?page=vacancies';
        $allowed = ['index.php?page=vacancies', 'index.php?page=my-applications'];
        if (!in_array($back, $allowed, true)) {
            $back = 'index.php?page=vacancies';
        }
        header('Location: ' . $back);
        exit;
        
    case 'vacancy-applications':
        require_role('employer');
        render('vacancy_applications', [
            'title' => 'Отклики на мои вакансии',
            'apps'  => application_for_employer($connection, $user['id']),
        ]);
        break;
    
    case 'my-applications':
        require_role('jobseeker');
        $q = trim($_GET['q'] ?? '');
        render('my_applications', [
            'title' => 'Мои отклики',
            'apps'  => application_my($connection, $user['id'], $q),
            'q'     => $q,
        ]);
        break;
        
    default:
        http_response_code(404);
        echo '404 Not Found';
}