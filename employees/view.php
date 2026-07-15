<?php
require_once __DIR__ . '/../includes/auth.php';
require_login(1);
require_once __DIR__ . '/../config/database.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("
    SELECT e.*, d.name AS department_name
    FROM employees e
    LEFT JOIN departments d ON e.department_id = d.id
    WHERE e.id = ?
");
$stmt->execute([$id]);
$e = $stmt->fetch();

if (!$e) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Employee not found.'];
    header('Location: index.php');
    exit;
}

$root = '../';
$page_title = $e['first_name'] . ' ' . $e['last_name'];
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h3 class="mb-0">Employee Profile</h3>
  <div>
    <a href="edit.php?id=<?= (int)$e['id'] ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
    <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="d-flex align-items-center mb-4">
      <span class="avatar-circle me-3" style="width:64px;height:64px;font-size:1.4rem;">
        <?= h(strtoupper(substr($e['first_name'], 0, 1) . substr($e['last_name'], 0, 1))) ?>
      </span>
      <div>
        <h4 class="mb-0"><?= h($e['first_name'] . ' ' . $e['last_name']) ?></h4>
        <div class="text-muted"><?= h($e['designation'] ?? '—') ?> &middot; <?= h($e['department_name'] ?? 'No Department') ?></div>
        <span class="badge badge-status-<?= str_replace(' ', '', $e['status']) ?> mt-1"><?= h($e['status']) ?></span>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-md-6">
        <h6 class="text-muted small text-uppercase">Contact</h6>
        <table class="table table-sm table-borderless mb-0">
          <tr><th style="width:40%;">Employee Code</th><td><?= h($e['employee_code']) ?></td></tr>
          <tr><th>Email</th><td><?= h($e['email'] ?? '—') ?></td></tr>
          <tr><th>Phone</th><td><?= h($e['phone'] ?? '—') ?></td></tr>
          <tr><th>Address</th><td><?= h($e['address'] ?? '—') ?></td></tr>
        </table>
      </div>
      <div class="col-md-6">
        <h6 class="text-muted small text-uppercase">Employment Details</h6>
        <table class="table table-sm table-borderless mb-0">
          <tr><th style="width:40%;">Gender</th><td><?= h($e['gender'] ?? '—') ?></td></tr>
          <tr><th>Date of Birth</th><td><?= h($e['date_of_birth'] ?? '—') ?></td></tr>
          <tr><th>Date Hired</th><td><?= h($e['date_hired'] ?? '—') ?></td></tr>
          <tr><th>Salary</th><td><?= $e['salary'] !== null ? number_format((float)$e['salary'], 2) : '—' ?></td></tr>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
