<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/employee_functions.php';

requireLogin('../');

$basePath    = '../';
$currentPage = 'add';
$pageTitle   = 'Add Employee';

$pdo         = getDbConnection();
$departments = getDepartments($pdo);
$errors      = [];

// Empty values for the first visit to the form
$values = [
    'name'          => '',
    'email'         => '',
    'mobile'        => '',
    'department_id' => 0,
    'designation'   => '',
    'salary'        => '',
    'joining_date'  => '',
    'status'        => 'Active',
];

if (isPost()) {
    if (!verifyCsrfToken()) {
        $errors['form'] = 'Your session has expired. Please refresh the page and try again.';
    } else {
        $values = sanitizeEmployeeInput($_POST);
        $errors = validateEmployee($pdo, $values);

        if (empty($errors)) {
            insertEmployee($pdo, $values);
            setFlash('success', 'Employee "' . $values['name'] . '" was added successfully.');
            redirect('index.php');
        }
    }
}

$submitLabel = 'Save Employee';

require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1>Add New Employee</h1>
    <a class="btn btn-secondary" href="index.php">Back to list</a>
</div>

<section class="panel">
    <?php require __DIR__ . '/form-fields.php'; ?>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
