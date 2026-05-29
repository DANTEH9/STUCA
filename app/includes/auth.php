<?php

declare(strict_types=1);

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
        redirect('login.php');
    }
}

function login_user(string $email, string $password): bool
{
    $user = repository()->findUserByEmail($email);

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return false;
    }

    unset($user['password_hash']);
    session_regenerate_id(true);
    $_SESSION['user'] = $user;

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

function require_role(array $roles): void
{
    $user = current_user();

    if (!$user || !in_array($user['role'], $roles, true)) {
        http_response_code(403);
        page_start('Access Denied', 'dashboard');
        echo '<section class="panel compact"><h1>Access denied</h1><p>You do not have permission to view this page.</p></section>';
        page_end();
        exit;
    }
}
