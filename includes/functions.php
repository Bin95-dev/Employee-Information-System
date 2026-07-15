<?php
/**
 * Store a one-time flash message shown at the top of the next page.
 * $type: success | danger | warning | info
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Generates the next employee code, e.g. EMP-0001 */
function next_employee_code(PDO $pdo): string
{
    $stmt = $pdo->query("SELECT id FROM employees ORDER BY id DESC LIMIT 1");
    $last = $stmt->fetchColumn();
    $next = ($last ? (int)$last : 0) + 1;
    return 'EMP-' . str_pad((string)$next, 4, '0', STR_PAD_LEFT);
}
