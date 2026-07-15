<?php
/**
 * Expects: $employee (assoc array, may have empty values for "add" mode),
 * $departments (array), $form_action (string), $errors (array).
 */
$employee = $employee ?? [];
$errors = $errors ?? [];
$val = fn($field) => h((string)($employee[$field] ?? ''));
?>
<form method="post" action="<?= h($form_action) ?>">
  <?php if (!empty($employee['id'])): ?>
    <input type="hidden" name="id" value="<?= (int)$employee['id'] ?>">
  <?php endif; ?>

  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach ($errors as $err): ?><li><?= h($err) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="row g-3">
    <div class="col-md-4">
      <label class="form-label">Employee Code</label>
      <input type="text" name="employee_code" class="form-control" value="<?= $val('employee_code') ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">First Name</label>
      <input type="text" name="first_name" class="form-control" value="<?= $val('first_name') ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Last Name</label>
      <input type="text" name="last_name" class="form-control" value="<?= $val('last_name') ?>" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="<?= $val('email') ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">Phone</label>
      <input type="text" name="phone" class="form-control" value="<?= $val('phone') ?>">
    </div>

    <div class="col-md-4">
      <label class="form-label">Gender</label>
      <select name="gender" class="form-select">
        <option value="">-- Select --</option>
        <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
          <option value="<?= $g ?>" <?= ($employee['gender'] ?? '') === $g ? 'selected' : '' ?>><?= $g ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Date of Birth</label>
      <input type="date" name="date_of_birth" class="form-control" value="<?= $val('date_of_birth') ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label">Date Hired</label>
      <input type="date" name="date_hired" class="form-control" value="<?= $val('date_hired') ?>">
    </div>

    <div class="col-12">
      <label class="form-label">Address</label>
      <input type="text" name="address" class="form-control" value="<?= $val('address') ?>">
    </div>

    <div class="col-md-4">
      <label class="form-label">Department</label>
      <select name="department_id" class="form-select">
        <option value="">-- None --</option>
        <?php foreach ($departments as $d): ?>
          <option value="<?= (int)$d['id'] ?>" <?= (string)($employee['department_id'] ?? '') === (string)$d['id'] ? 'selected' : '' ?>>
            <?= h($d['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Designation</label>
      <input type="text" name="designation" class="form-control" value="<?= $val('designation') ?>" placeholder="e.g. Software Engineer">
    </div>
    <div class="col-md-4">
      <label class="form-label">Salary</label>
      <input type="number" step="0.01" min="0" name="salary" class="form-control" value="<?= $val('salary') ?>">
    </div>

    <div class="col-md-4">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <?php foreach (['Active', 'Inactive', 'On Leave'] as $s): ?>
          <option value="<?= $s ?>" <?= ($employee['status'] ?? 'Active') === $s ? 'selected' : '' ?>><?= $s ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save</button>
    <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>
