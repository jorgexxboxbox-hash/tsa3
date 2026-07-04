<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['user_id']);
}

function redirectWhenLoggedIn(): void
{
    if (isLoggedIn()) {
        header('Location: home.php');
        exit;
    }
}

function requireActiveSession(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function destroyActiveSession(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
