<?php
// Session and login helpers for the organizer area

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Is an organizer logged in?
function is_admin_logged_in()
{
    return !empty($_SESSION['admin_id']);
}

// Put this at the top of every private page
function require_admin()
{
    $timeout = 30 * 60; // 30 minutes without activity

    if (!is_admin_logged_in() || (time() - ($_SESSION['last_activity'] ?? 0)) > $timeout) {
        $_SESSION = [];
        header('Location: login.php');
        exit;
    }

    $_SESSION['last_activity'] = time();
}

// Secret code for forms
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check($token)
{
    return is_string($token)
        && !empty($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $token);
}