<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_role(string $role): void
{
    require_login();

    if (($_SESSION['user']['role'] ?? '') !== $role) {
        $target = ($_SESSION['user']['role'] ?? '') === 'HR'
            ? 'index.php?page=hr/dashboard'
            : 'index.php?page=karyawan/dashboard';
        header("Location: {$target}");
        exit;
    }
}

function require_employee_participant(): void
{
    require_login();

    if (empty($_SESSION['user']['employee_id'])) {
        header('Location: ' . (($_SESSION['user']['role'] ?? '') === 'HR' ? 'index.php?page=hr/dashboard' : 'login.php'));
        exit;
    }
}

function login_attempt(string $email, string $password): bool
{
    global $pdo;

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND status = "ACTIVE" LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'employee_id' => $user['employee_id'] ? (int) $user['employee_id'] : null,
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];

    return true;
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
