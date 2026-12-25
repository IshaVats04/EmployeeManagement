<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/employee_functions.php';

requireLogin('../');

$basePath    = '../';
$currentPage = 'employees';
$pageTitle   = 'Edit Employee';

$pdo        = getDbConnection();
$employeeId = (int) inputString($_GET, 'id');
$employee   = $employeeId > 0 ? getEmployeeById($pdo, $employeeId) : null;

if ($employee === null) {
    setFlash('error', 'That employee record could not be found.');
    redirect('index.php');
}

$departments = getDepartments($pdo);
$errors      = [];

// Start with the values saved in the database
$values = [
    'name'          => $employee['name'],
    'email'         => $employee['email'],
    'mobile'        => $employee['mobile'],
    'department_id' => (int) $employee['department_id'],
    'designation'   => $employee['designation'],
    'salary'        => number_format((float) $employee['salary'], 2, '.', ''),
    'joining_date'  => $employee['joining_date'],
    'status'        => $employee['status'],
];

if (isPost()) {
    if (!verifyCsrfToken()) {
        $errors['form'] = 'Your session has expired. Please refresh the page and try again.';
    } else {
        $values = sanitizeEmployeeInput($_POST);
        $errors = validateEmployee($pdo, $values, $employeeId);

        if (empty($errors)) {
            updateEmployee($pdo, $employeeId, $values);
            setFlash('success', 'Employee details were updated successfully.');
            redirect('index.php');
        }
    }
}

$submitLabel = 'Update Employee';

require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1>Edit Employee</h1>
    <a class="btn btn-secondary" href="index.php">Back to list</a>
</div>

<section class="panel">
    <?php require __DIR__ . '/form-fields.php'; ?>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
