<?php
require_once __DIR__ . '/../includes/auth.php';
require_login(1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->execute([$id]);
    set_flash('success', 'Employee deleted.');
}

header('Location: index.php');
exit;
