<?php
require_once __DIR__ . '/../includes/auth.php';
require_login(1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$errors = [];
$employee = ['status' => 'Active', 'employee_code' => next_employee_code($pdo)];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee = $_POST;

    if (trim($employee['employee_code'] ?? '') === '') $errors[] = 'Employee code is required.';
    if (trim($employee['first_name'] ?? '') === '') $errors[] = 'First name is required.';
    if (trim($employee['last_name'] ?? '') === '') $errors[] = 'Last name is required.';
    if (!empty($employee['email']) && !filter_var($employee['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO employees
                (employee_code, first_name, last_name, email, phone, gender, date_of_birth,
                 address, department_id, designation, date_hired, salary, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                trim($employee['employee_code']),
                trim($employee['first_name']),
                trim($employee['last_name']),
                $employee['email'] ?: null,
                $employee['phone'] ?: null,
                $employee['gender'] ?: null,
                $employee['date_of_birth'] ?: null,
                $employee['address'] ?: null,
                $employee['department_id'] ?: null,
                $employee['designation'] ?: null,
                $employee['date_hired'] ?: null,
                $employee['salary'] ?: 0,
                $employee['status'] ?: 'Active',
            ]);
            set_flash('success', 'Employee added successfully.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = $e->getCode() === '23000'
                ? 'That employee code or email already exists.'
                : 'Could not save employee: ' . $e->getMessage();
        }
    }
}

$departments = $pdo->query("SELECT * FROM departments ORDER BY name")->fetchAll();

$root = '../';
$page_title = 'Add Employee';
$form_action = 'add.php';
include __DIR__ . '/../includes/header.php';
?>

<h3 class="mb-4">Add Employee</h3>
<div class="card">
  <div class="card-body">
    <?php include __DIR__ . '/../includes/employee_form.php'; ?>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
