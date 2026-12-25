<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/employee_functions.php';

requireLogin('../');

// Deleting is only allowed from the POST form, with a valid CSRF token.
if (!isPost() || !verifyCsrfToken()) {
    setFlash('error', 'That request could not be verified. Please try again.');
    redirect('index.php');
}

$employeeId = (int) inputString($_POST, 'id');
$pdo        = getDbConnection();
$employee   = $employeeId > 0 ? getEmployeeById($pdo, $employeeId) : null;

if ($employee === null) {
    setFlash('error', 'That employee record could not be found.');
    redirect('index.php');
}

deleteEmployee($pdo, $employeeId);

setFlash('success', 'Employee "' . $employee['name'] . '" was deleted.');
redirect('index.php');
