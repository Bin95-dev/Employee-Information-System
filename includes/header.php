<?php
/**
 * Expects (optionally) $page_title to be set before include.
 * Expects $root to be set to '' at project root, or '../' inside a subfolder.
 */
$root = $root ?? '';
$page_title = $page_title ?? 'Employee Information System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($page_title) ?> | EIS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?= $root ?>assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark eis-navbar">
  <div class="container-fluid">
    <a class="navbar-brand fw-semibold" href="<?= $root ?>index.php">
      <i class="bi bi-people-fill me-1"></i> EIS
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <?php if (is_logged_in()): ?>
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?= $root ?>index.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $root ?>employees/index.php"><i class="bi bi-person-badge me-1"></i>Employees</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $root ?>departments/index.php"><i class="bi bi-diagram-3 me-1"></i>Departments</a></li>
      </ul>
      <span class="navbar-text me-3 text-light-50">
        <i class="bi bi-person-circle me-1"></i><?= h($_SESSION['full_name'] ?? '') ?>
      </span>
      <a href="<?= $root ?>logout.php" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div class="container py-4">
  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-<?= h($_SESSION['flash']['type']) ?> alert-dismissible fade show" role="alert">
      <?= h($_SESSION['flash']['message']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['flash']); ?>
  <?php endif; ?>
