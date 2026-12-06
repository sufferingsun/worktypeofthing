<?php
function like_escape(string $s): string {
    return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $s);
}
//users
function user_find_by_username(PDO $db, string $u): ?array {
    $st = $db->prepare('SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1');
    $st->execute([$u]);
    return $st->fetch() ?: null;
}

function user_find_by_email(PDO $db, string $e): bool {
    $st = $db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $st->execute([$e]);
    return $st->fetchColumn() !== false;
}

function user_create(PDO $db, string $u, string $email, string $hash, string $role): void {
    $st = $db->prepare('INSERT INTO users (username, password, email, role) VALUES (?,?,?,?)');
    $st->execute([$u, $hash, $email, $role]);
}

//resumes
function resume_find(PDO $db, int $userId): ?array {
    $st = $db->prepare('SELECT * FROM resumes WHERE user_id = ? LIMIT 1');
    $st->execute([$userId]);
    return $st->fetch() ?: null;
}

function resume_save(PDO $db, int $userId, string $t, string $e, string $s): void {
    if (resume_find($db, $userId)) {
        $st = $db->prepare('UPDATE resumes SET title=?, experience=?, skills=? WHERE user_id=?');
        $st->execute([$t, $e, $s, $userId]);
    } else {
        $st = $db->prepare('INSERT INTO resumes (user_id, title, experience, skills) VALUES (?,?,?,?)');
        $st->execute([$userId, $t, $e, $s]);
    }
}

function resume_all(PDO $db, string $q = ''): array {
    $sql = "SELECT r.*, u.username, u.email
            FROM resumes r JOIN users u ON r.user_id = u.id";
    $p = [];
    if ($q !== '') {
        $sql .= " WHERE r.title LIKE ? OR r.experience LIKE ? OR r.skills LIKE ? OR u.username LIKE ?";
        $like = '%' . like_escape($q) . '%';
        $p = [$like, $like, $like, $like];
    }
    $sql .= " ORDER BY r.id DESC";
    $st = $db->prepare($sql);
    $st->execute($p);
    return $st->fetchAll();
}

//vacancies
function vacancy_all(PDO $db, string $q = ''): array {
    $sql = "SELECT v.*, u.username FROM vacancies v JOIN users u ON v.user_id = u.id";
    $p = [];
    if ($q !== '') {
        $sql .= " WHERE v.title LIKE ? OR v.description LIKE ? OR u.username LIKE ?";
        $like = '%' . like_escape($q) . '%';
        $p = [$like, $like, $like];
    }
    $sql .= " ORDER BY v.id DESC";
    $st = $db->prepare($sql);
    $st->execute($p);
    return $st->fetchAll();
}

function vacancy_my(PDO $db, int $userId, string $q = ''): array {
    $sql = "SELECT * FROM vacancies WHERE user_id = ?";
    $p = [$userId];
    if ($q !== '') {
        $sql .= " AND (title LIKE ? OR description LIKE ? OR salary LIKE ?)";
        $like = '%' . like_escape($q) . '%';
        array_push($p, $like, $like, $like);
    }
    $sql .= " ORDER BY id DESC";
    $st = $db->prepare($sql);
    $st->execute($p);
    return $st->fetchAll();
}

function vacancy_find_for_user(PDO $db, int $id, int $userId): ?array {
    $st = $db->prepare('SELECT * FROM vacancies WHERE id=? AND user_id=?');
    $st->execute([$id, $userId]);
    return $st->fetch() ?: null;
}

function vacancy_find(PDO $db, int $id): ?array {
    $st = $db->prepare('SELECT * FROM vacancies WHERE id=?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function vacancy_create(PDO $db, int $userId, string $t, string $d, string $s): void {
    $st = $db->prepare('INSERT INTO vacancies (user_id, title, description, salary) VALUES (?,?,?,?)');
    $st->execute([$userId, $t, $d, $s]);
}

function vacancy_update(PDO $db, int $id, int $userId, string $t, string $d, string $s): void {
    $st = $db->prepare('UPDATE vacancies SET title=?, description=?, salary=? WHERE id=? AND user_id=?');
    $st->execute([$t, $d, $s, $id, $userId]);
}

function vacancy_latest(PDO $db, int $limit = 5): array {
    return $db->query(
        "SELECT v.id, v.title, v.salary, u.username AS employer
         FROM vacancies v JOIN users u ON v.user_id = u.id
         ORDER BY v.id DESC LIMIT " . (int)$limit
        )->fetchAll();
}

//applications
function application_create(PDO $db, int $vacancyId, int $userId): bool {
    try {
        $st = $db->prepare('INSERT INTO applications (vacancy_id, user_id) VALUES (?,?)');
        $st->execute([$vacancyId, $userId]);
        return true;
    } catch (PDOException $e) {
        if ((int)($e->errorInfo[1] ?? 0) === 1062) return false;
        throw $e;
    }
}

function application_applied_ids(PDO $db, int $userId): array {
    $st = $db->prepare('SELECT vacancy_id FROM applications WHERE user_id=?');
    $st->execute([$userId]);
    return array_map('intval', array_column($st->fetchAll(), 'vacancy_id'));
}

function application_my(PDO $db, int $userId, string $q = ''): array {
    $sql = "SELECT a.id AS app_id, a.created_at,
                   v.id AS vacancy_id, v.title, v.description, v.salary,
                   u.username AS employer_name
            FROM applications a
            JOIN vacancies v ON a.vacancy_id = v.id
            JOIN users u ON v.user_id = u.id
            WHERE a.user_id = ?";
    $p = [$userId];
    if ($q !== '') {
        $sql .= " AND (v.title LIKE ? OR v.description LIKE ? OR u.username LIKE ?)";
        $like = '%' . like_escape($q) . '%';
        array_push($p, $like, $like, $like);
    }
    $sql .= " ORDER BY a.id DESC";
    $st = $db->prepare($sql);
    $st->execute($p);
    return $st->fetchAll();
}

function application_for_employer(PDO $db, int $userId): array {
    $st = $db->prepare(
        "SELECT a.id AS app_id, a.created_at, v.title AS vacancy_title,
                u.username AS seeker_name, u.email AS seeker_email,
                r.title AS resume_title, r.experience, r.skills
         FROM applications a
         JOIN vacancies v ON a.vacancy_id = v.id
         JOIN users u ON a.user_id = u.id
         LEFT JOIN resumes r ON r.user_id = u.id
         WHERE v.user_id = ?
         ORDER BY a.id DESC"
        );
    $st->execute([$userId]);
    return $st->fetchAll();
}