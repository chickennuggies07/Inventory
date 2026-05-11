<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/util.php';

function start_session(): void
{
    $cfg = app_config();
    $name = (string)($cfg['app']['session_name'] ?? 'app_session');
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_name($name);
        session_start();
    }
}

function current_user(): ?array
{
    start_session();
    $u = $_SESSION['user'] ?? null;
    return is_array($u) ? $u : null;
}

function require_login(): void
{
    if (!current_user()) {
        redirect(base_path('/index.php'));
    }
}

function login_user(string $username, string $password): bool
{
    start_session();

    $stmt = db()->prepare('SELECT id, username, password_hash, role, full_name, email, avatar_path FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $row = $stmt->fetch();
    if (!$row) {
        return false;
    }
    if (!password_verify($password, $row['password_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int)$row['id'],
        'username' => (string)$row['username'],
        'role' => (string)$row['role'],
        'full_name' => (string)($row['full_name'] ?? ''),
        'email' => (string)($row['email'] ?? ''),
        'avatar_path' => (string)($row['avatar_path'] ?? ''),
    ];
    return true;
}

function refresh_session_user(int $userId): void
{
    start_session();
    $stmt = db()->prepare('SELECT id, username, role, full_name, email, avatar_path FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$userId]);
    $row = $stmt->fetch();
    if (!$row) {
        return;
    }
    $_SESSION['user'] = [
        'id' => (int)$row['id'],
        'username' => (string)$row['username'],
        'role' => (string)$row['role'],
        'full_name' => (string)($row['full_name'] ?? ''),
        'email' => (string)($row['email'] ?? ''),
        'avatar_path' => (string)($row['avatar_path'] ?? ''),
    ];
}

function logout_user(): void
{
    start_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

