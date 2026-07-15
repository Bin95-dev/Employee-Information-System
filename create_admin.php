<?php
/**
 * Run this file ONCE in your browser after importing database.sql
 * to create your first admin login. DELETE this file afterwards.
 */
require_once __DIR__ . '/config/database.php';

$message = '';
$done = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = trim($_POST['username'] ?? '');
    $password  = $_POST['password'] ?? '';
    $full_name = trim($_POST['full_name'] ?? '');

    if ($username === '' || $password === '' || $full_name === '') {
        $message = 'All fields are required.';
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            $message = 'That username already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, 'admin')");
            $stmt->execute([$username, $hash, $full_name]);
            $done = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Admin | EIS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container" style="max-width:480px; margin-top:80px;">
  <div class="card shadow-sm">
    <div class="card-body p-4">
      <h4 class="mb-3">Create First Admin Account</h4>

      <?php if ($done): ?>
        <div class="alert alert-success">
          Admin account created successfully. You can now
          <a href="login.php">log in</a>.<br><br>
          <strong>For security, please delete create_admin.php now.</strong>
        </div>
      <?php else: ?>
        <?php if ($message): ?><div class="alert alert-danger"><?= htmlspecialchars($message) ?></div><?php endif; ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required minlength="6">
          </div>
          <button type="submit" class="btn btn-dark w-100">Create Admin</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>
