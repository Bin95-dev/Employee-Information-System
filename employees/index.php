<?php
require_once __DIR__ . '/../includes/auth.php';
require_login(1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$search = trim($_GET['q'] ?? '');
$dept_filter = (int)($_GET['department'] ?? 0);
$status_filter = trim($_GET['status'] ?? '');

$sql = "
    SELECT e.*, d.name AS department_name
    FROM employees e
    LEFT JOIN departments d ON e.department_id = d.id
    WHERE 1=1
";
$params = [];

if ($search !== '') {
    $sql .= " AND (e.first_name LIKE ? OR e.last_name LIKE ? OR e.employee_code LIKE ? OR e.email LIKE ?)";
    $like = "%$search%";
    array_push($params, $like, $like, $like, $like);
}
if ($dept_filter > 0) {
    $sql .= " AND e.department_id = ?";
    $params[] = $dept_filter;
}
if ($status_filter !== '') {
    $sql .= " AND e.status = ?";
    $params[] = $status_filter;
}
$sql .= " ORDER BY e.last_name, e.first_name";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$employees = $stmt->fetchAll();

$departments = $pdo->query("SELECT * FROM departments ORDER BY name")->fetchAll();

$root = '../';
$page_title = 'Employees';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h3 class="mb-0">Employees</h3>
  <a href="add.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Employee</a>
</div>

<div class="card mb-3">
  <div class="card-body">
    <form method="get" class="row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label small mb-1">Search</label>
        <input type="text" name="q" class="form-control form-control-sm" placeholder="Name, code, or email" value="<?= h($search) ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label small mb-1">Department</label>
        <select name="department" class="form-select form-select-sm">
          <option value="0">All Departments</option>
          <?php foreach ($departments as $d): ?>
            <option value="<?= (int)$d['id'] ?>" <?= $dept_filter === (int)$d['id'] ? 'selected' : '' ?>>
              <?= h($d['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label small mb-1">Status</label>
        <select name="status" class="form-select form-select-sm">
          <option value="">All Statuses</option>
          <?php foreach (['Active', 'Inactive', 'On Leave'] as $s): ?>
            <option value="<?= h($s) ?>" <?= $status_filter === $s ? 'selected' : '' ?>><?= h($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-outline-secondary btn-sm w-100">
          <i class="bi bi-search me-1"></i>Filter
        </button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Code</th>
            <th>Name</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$employees): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">No employees found.</td></tr>
          <?php endif; ?>
          <?php foreach ($employees as $e): ?>
            <tr>
              <td class="text-muted small"><?= h($e['employee_code']) ?></td>
              <td>
                <span class="avatar-circle me-2 align-middle" style="width:32px;height:32px;font-size:.8rem;">
                  <?= h(strtoupper(substr($e['first_name'], 0, 1) . substr($e['last_name'], 0, 1))) ?>
                </span>
                <a href="view.php?id=<?= (int)$e['id'] ?>" class="text-decoration-none">
                  <?= h($e['first_name'] . ' ' . $e['last_name']) ?>
                </a>
              </td>
              <td><?= h($e['department_name'] ?? '—') ?></td>
              <td><?= h($e['designation'] ?? '—') ?></td>
              <td>
                <span class="badge badge-status-<?= str_replace(' ', '', $e['status']) ?>">
                  <?= h($e['status']) ?>
                </span>
              </td>
              <td class="text-end">
                <a href="view.php?id=<?= (int)$e['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                <a href="edit.php?id=<?= (int)$e['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                <a href="delete.php?id=<?= (int)$e['id'] ?>" class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Delete this employee? This cannot be undone.');"><i class="bi bi-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
