<?php
require_once __DIR__ . '/../includes/auth.php';
require_login(1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$id]);
$employee = $stmt->fetch();

if (!$employee) {
    set_flash('danger', 'Employee not found.');
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $posted = $_POST;

    if (trim($posted['employee_code'] ?? '') === '') $errors[] = 'Employee code is required.';
    if (trim($posted['first_name'] ?? '') === '') $errors[] = 'First name is required.';
    if (trim($posted['last_name'] ?? '') === '') $errors[] = 'Last name is required.';
    if (!empty($posted['email']) && !filter_var($posted['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare("
                UPDATE employees SET
                    employee_code = ?, first_name = ?, last_name = ?, email = ?, phone = ?,
                    gender = ?, date_of_birth = ?, address = ?, department_id = ?,
                    designation = ?, date_hired = ?, salary = ?, status = ?
                WHERE id = ?
            ");
            $stmt->execute([
                trim($posted['employee_code']),
                trim($posted['first_name']),
                trim($posted['last_name']),
                $posted['email'] ?: null,
                $posted['phone'] ?: null,
                $posted['gender'] ?: null,
                $posted['date_of_birth'] ?: null,
                $posted['address'] ?: null,
                $posted['department_id'] ?: null,
                $posted['designation'] ?: null,
                $posted['date_hired'] ?: null,
                $posted['salary'] ?: 0,
                $posted['status'] ?: 'Active',
                $id,
            ]);
            set_flash('success', 'Employee updated successfully.');
            header('Location: view.php?id=' . $id);
            exit;
        } catch (PDOException $e) {
            $errors[] = $e->getCode() === '23000'
                ? 'That employee code or email already exists.'
                : 'Could not save employee: ' . $e->getMessage();
            $employee = $posted; // repopulate form with attempted values
        }
    } else {
        $employee = $posted;
    }
}

$departments = $pdo->query("SELECT * FROM departments ORDER BY name")->fetchAll();

$root = '../';
$page_title = 'Edit Employee';
$form_action = 'edit.php?id=' . $id;
include __DIR__ . '/../includes/header.php';
?>

<h3 class="mb-4">Edit Employee</h3>
<div class="card">
  <div class="card-body">
    <?php include __DIR__ . '/../includes/employee_form.php'; ?>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
