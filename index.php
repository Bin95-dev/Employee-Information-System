<?php
require_once __DIR__ . '/includes/auth.php';
require_login(0);
require_once __DIR__ . '/config/database.php';

$total_employees = $pdo->query("SELECT COUNT(*) FROM employees")->fetchColumn();
$active_employees = $pdo->query("SELECT COUNT(*) FROM employees WHERE status = 'Active'")->fetchColumn();
$on_leave = $pdo->query("SELECT COUNT(*) FROM employees WHERE status = 'On Leave'")->fetchColumn();
$total_departments = $pdo->query("SELECT COUNT(*) FROM departments")->fetchColumn();

$by_dept = $pdo->query("
    SELECT d.name, COUNT(e.id) AS cnt
    FROM departments d
    LEFT JOIN employees e ON e.department_id = d.id
    GROUP BY d.id, d.name
    ORDER BY cnt DESC
")->fetchAll();

$recent = $pdo->query("
    SELECT e.*, d.name AS department_name
    FROM employees e
    LEFT JOIN departments d ON e.department_id = d.id
    ORDER BY e.created_at DESC
    LIMIT 5
")->fetchAll();

$root = '';
$page_title = 'Dashboard';
include __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h3 class="mb-0">Dashboard</h3>
  <a href="employees/add.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Employee</a>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="stat-card bg-1">
      <div class="stat-number"><?= (int)$total_employees ?></div>
      <div>Total Employees</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card bg-2">
      <div class="stat-number"><?= (int)$active_employees ?></div>
      <div>Active</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card bg-3">
      <div class="stat-number"><?= (int)$on_leave ?></div>
      <div>On Leave</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card bg-4">
      <div class="stat-number"><?= (int)$total_departments ?></div>
      <div>Departments</div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="card">
      <div class="card-body">
        <h6 class="card-title mb-3">Employees per Department</h6>
        <?php if (!$by_dept): ?>
          <p class="text-muted small mb-0">No departments yet.</p>
        <?php else: ?>
          <?php foreach ($by_dept as $d): ?>
            <?php $pct = $total_employees > 0 ? round(($d['cnt'] / $total_employees) * 100) : 0; ?>
            <div class="mb-2">
              <div class="d-flex justify-content-between small">
                <span><?= h($d['name']) ?></span>
                <span><?= (int)$d['cnt'] ?></span>
              </div>
              <div class="progress" style="height:6px;">
                <div class="progress-bar" style="width:<?= $pct ?>%; background-color:var(--eis-primary);"></div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="card-title mb-0">Recently Added Employees</h6>
          <a href="employees/index.php" class="small">View all</a>
        </div>
        <?php if (!$recent): ?>
          <p class="text-muted small mb-0">No employees yet. <a href="employees/add.php">Add one</a>.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
              <thead>
                <tr><th>Name</th><th>Department</th><th>Status</th></tr>
              </thead>
              <tbody>
                <?php foreach ($recent as $e): ?>
                  <tr>
                    <td>
                      <a href="employees/view.php?id=<?= (int)$e['id'] ?>" class="text-decoration-none">
                        <?= h($e['first_name'] . ' ' . $e['last_name']) ?>
                      </a>
                    </td>
                    <td><?= h($e['department_name'] ?? '—') ?></td>
                    <td>
                      <span class="badge badge-status-<?= str_replace(' ', '', $e['status']) ?>">
                        <?= h($e['status']) ?>
                      </span>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
