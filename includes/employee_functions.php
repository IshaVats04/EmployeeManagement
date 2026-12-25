<?php
/**
 * Employee validation rules and database queries.
 */

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/database.php';

/* ----------------------------------------------------------
   Reading and cleaning form input
   ---------------------------------------------------------- */

/**
 * Collects the employee fields from POST data and tidies them up.
 */
function sanitizeEmployeeInput(array $source): array
{
    $status = inputString($source, 'status');

    return [
        'name'          => inputString($source, 'name'),
        'email'         => strtolower(inputString($source, 'email')),
        'mobile'        => inputString($source, 'mobile'),
        'department_id' => (int) inputString($source, 'department_id'),
        'designation'   => inputString($source, 'designation'),
        'salary'        => inputString($source, 'salary'),
        'joining_date'  => inputString($source, 'joining_date'),
        'status'        => $status !== '' ? $status : 'Active',
    ];
}

/* ----------------------------------------------------------
   Validation 
   ---------------------------------------------------------- */

/**
 * Checks every employee field and returns the error messages keyed by field name.
 * An empty array means the data is valid.
 * $employeeId is passed when editing, so an employee's own email is not flagged as a duplicate.
 */
function validateEmployee(PDO $pdo, array $data, ?int $employeeId = null): array
{
    $errors = [];

    // Name
    if ($data['name'] === '') {
        $errors['name'] = 'Employee name is required.';
    } elseif (mb_strlen($data['name']) > 100) {
        $errors['name'] = 'Name must be 100 characters or fewer.';
    }

    // Email: required, valid format, unique
    if ($data['email'] === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($data['email']) > 150) {
        $errors['email'] = 'Please enter a valid email address.';
    } elseif (emailExists($pdo, $data['email'], $employeeId)) {
        $errors['email'] = 'This email address is already used by another employee.';
    }

    // Mobile: exactly 10 digits
    if ($data['mobile'] === '') {
        $errors['mobile'] = 'Mobile number is required.';
    } elseif (!preg_match('/^\d{10}\z/', $data['mobile'])) {
        $errors['mobile'] = 'Mobile number must be exactly 10 digits.';
    }

    // Department: must exist in the departments table
    if ($data['department_id'] <= 0 || !departmentExists($pdo, $data['department_id'])) {
        $errors['department_id'] = 'Please select a valid department.';
    }

    // Designation
    if ($data['designation'] === '') {
        $errors['designation'] = 'Designation is required.';
    } elseif (mb_strlen($data['designation']) > 100) {
        $errors['designation'] = 'Designation must be 100 characters or fewer.';
    }

    // Salary: a positive number that fits DECIMAL(12,2)
    if ($data['salary'] === '') {
        $errors['salary'] = 'Salary is required.';
    } elseif (!is_numeric($data['salary']) || (float) $data['salary'] <= 0) {
        $errors['salary'] = 'Salary must be a positive number.';
    } elseif ((float) $data['salary'] > 9999999999.99) {
        $errors['salary'] = 'Salary is too large.';
    }

    // Joining date: calendar date in YYYY-MM-DD format
    if ($data['joining_date'] === '') {
        $errors['joining_date'] = 'Joining date is required.';
    } else {
        $date = DateTime::createFromFormat('Y-m-d', $data['joining_date']);
        if (!$date || $date->format('Y-m-d') !== $data['joining_date']) {
            $errors['joining_date'] = 'Please enter a valid joining date.';
        }
    }

    // Status
    if (!in_array($data['status'], ['Active', 'Inactive'], true)) {
        $errors['status'] = 'Status must be either Active or Inactive.';
    }

    return $errors;
}

/* ----------------------------------------------------------
   Database queries (using prepared statements)
   ---------------------------------------------------------- */

/** All departments, used for the dropdowns. */
function getDepartments(PDO $pdo): array
{
    return $pdo->query('SELECT id, name FROM departments ORDER BY name')->fetchAll();
}

function departmentExists(PDO $pdo, int $departmentId): bool
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM departments WHERE id = :id');
    $stmt->execute([':id' => $departmentId]);

    return (int) $stmt->fetchColumn() > 0;
}

/** Checks whether an email is already stored, ignoring the employee being modified. */
function emailExists(PDO $pdo, string $email, ?int $excludeId = null): bool
{
    $sql    = 'SELECT COUNT(*) FROM employees WHERE email = :email';
    $params = [':email' => $email];

    if ($excludeId !== null) {
        $sql .= ' AND id <> :exclude_id';
        $params[':exclude_id'] = $excludeId;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return (int) $stmt->fetchColumn() > 0;
}

function getEmployeeById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM employees WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();

    return $row ?: null;
}

/** Turns the cleaned form data into the named parameters used by INSERT and UPDATE. */
function employeeParams(array $data): array
{
    return [
        ':name'          => $data['name'],
        ':email'         => $data['email'],
        ':mobile'        => $data['mobile'],
        ':department_id' => $data['department_id'],
        ':designation'   => $data['designation'],
        ':salary'        => $data['salary'],
        ':joining_date'  => $data['joining_date'],
        ':status'        => $data['status'],
    ];
}

function insertEmployee(PDO $pdo, array $data): int
{
    $stmt = $pdo->prepare(
        'INSERT INTO employees (name, email, mobile, department_id, designation, salary, joining_date, status)
         VALUES (:name, :email, :mobile, :department_id, :designation, :salary, :joining_date, :status)'
    );
    $stmt->execute(employeeParams($data));

    return (int) $pdo->lastInsertId();
}

function updateEmployee(PDO $pdo, int $id, array $data): void
{
    $stmt = $pdo->prepare(
        'UPDATE employees
         SET name = :name, email = :email, mobile = :mobile, department_id = :department_id,
             designation = :designation, salary = :salary, joining_date = :joining_date, status = :status
         WHERE id = :id'
    );
    $stmt->execute(employeeParams($data) + [':id' => $id]);
}

function deleteEmployee(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare('DELETE FROM employees WHERE id = :id');
    $stmt->execute([':id' => $id]);

    return $stmt->rowCount() > 0;
}
