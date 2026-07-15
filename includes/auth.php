<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Call at the top of any protected page.
 * $depth = how many folders deep the current script is from the
 * project root (0 for root, 1 for employees/ or departments/).
 */
function require_login(int $depth = 0): void
{
    if (!is_logged_in()) {
        $prefix = str_repeat('../', $depth);
        header('Location: ' . $prefix . 'login.php');
        exit;
    }
}

/** Escape output safely */
function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
