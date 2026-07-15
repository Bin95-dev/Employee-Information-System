<?php
require_once __DIR__ . '/../includes/auth.php';
require_login(1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Handle add / edit / delete via POST (kept on one page for simplicity)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($name === '') {
            set_flash('danger', 'Department name is required.');
        } else {
            if ($action === 'add') {
                $stmt = $pdo->prepare("INSERT INTO departments (name, description) VALUES (?, ?)");
                $stmt->execute([$name, $description]);
                set_flash('success', 'Department added.');
            } else {
                $id = (int)($_POST['id'] ?? 0);
                $stmt = $pdo->prepare("UPDATE departments SET name = ?, description = ? WHERE id = ?");
                $stmt->execute([$name, $description, $id]);
                set_flash('success', 'Department updated.');
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $inUse = $pdo->prepare("SELECT COUNT(*) FROM employees WHERE department_id = ?");
        $inUse->execute([$id]);
        if ($inUse->fetchColumn() > 0) {
            set_flash('danger', 'Cannot delete: employees are assigned to this department.');
        } else {
            $stmt = $pdo->prepare("DELETE FROM departments WHERE id = ?");
            $stmt->execute([$id]);
            set_flash('success', 'Department deleted.');
        }
    }
    header('Location: index.php');
    exit;
}

$departments = $pdo->query("
    SELECT d.*, COUNT(e.id) AS employee_count
    FROM departments d
    LEFT JOIN employees e ON e.department_id = d.id
    GROUP BY d.id
    ORDER BY d.name
")->fetchAll();

$root = '../';
$page_title = 'Departments';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h3 class="mb-0">Departments</h3>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#deptModal" onclick="openAdd()">
    <i class="bi bi-plus-lg me-1"></i>Add Department
  </button>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Employees</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$departments): ?>
            <tr><td colspan="4" class="text-center text-muted py-4">No departments yet.</td></tr>
          <?php endif; ?>
          <?php foreach ($departments as $d): ?>
            <tr>
              <td><?= h($d['name']) ?></td>
              <td class="text-muted small"><?= h($d['description']) ?></td>
              <td><span class="badge bg-secondary"><?= (int)$d['employee_count'] ?></span></td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-secondary"
                        data-bs-toggle="modal" data-bs-target="#deptModal"
                        onclick='openEdit(<?= json_encode($d, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                  <i class="bi bi-pencil"></i>
                </button>
                <form method="post" class="d-inline" onsubmit="return confirm('Delete this department?');">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add / Edit Modal -->
<div class="modal fade" id="deptModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deptModalTitle">Add Department</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="action" id="deptAction" value="add">
        <input type="hidden" name="id" id="deptId">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" name="name" id="deptName" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" id="deptDescription" class="form-control" rows="3"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
function openAdd() {
  document.getElementById('deptModalTitle').textContent = 'Add Department';
  document.getElementById('deptAction').value = 'add';
  document.getElementById('deptId').value = '';
  document.getElementById('deptName').value = '';
  document.getElementById('deptDescription').value = '';
}
function openEdit(d) {
  document.getElementById('deptModalTitle').textContent = 'Edit Department';
  document.getElementById('deptAction').value = 'edit';
  document.getElementById('deptId').value = d.id;
  document.getElementById('deptName').value = d.name;
  document.getElementById('deptDescription').value = d.description || '';
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
