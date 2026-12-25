<?php
require_once __DIR__ . '/includes/auth.php';

requireLogin();

$basePath    = '';
$currentPage = 'dashboard';
$pageTitle   = 'Dashboard';

$pdo = getDbConnection();

// Employee totals, calculated live from the database.
$summary = $pdo->query(
    "SELECT COUNT(*) AS total_employees,
            COALESCE(SUM(status = 'Active'), 0)   AS active_employees,
            COALESCE(SUM(status = 'Inactive'), 0) AS inactive_employees
     FROM employees"
)->fetch();

$totalDepartments = (int) $pdo->query('SELECT COUNT(*) FROM departments')->fetchColumn();

// The five most recently added employees.
$recentEmployees = $pdo->query(
    "SELECT e.id, e.name, e.designation, e.status, e.created_at, d.name AS department
     FROM employees e
     INNER JOIN departments d ON d.id = e.department_id
     ORDER BY e.created_at DESC, e.id DESC
     LIMIT 5"
)->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<div class="page-header">
    <h1>Dashboard</h1>
    <a class="btn btn-primary" href="employees/create.php">+ Add Employee</a>
</div>

<section class="stats-grid">
    <article class="stat-card">
        <span class="stat-label">Total employees</span>
        <span class="stat-value"><?= (int) $summary['total_employees'] ?></span>
    </article>
    <article class="stat-card stat-success">
        <span class="stat-label">Active employees</span>
        <span class="stat-value"><?= (int) $summary['active_employees'] ?></span>
    </article>
    <article class="stat-card stat-warning">
        <span class="stat-label">Inactive employees</span>
        <span class="stat-value"><?= (int) $summary['inactive_employees'] ?></span>
    </article>
    <article class="stat-card stat-info">
        <span class="stat-label">Departments</span>
        <span class="stat-value"><?= $totalDepartments ?></span>
    </article>
</section>

<section class="panel">
    <h2>Recently added employees</h2>

    <?php if (empty($recentEmployees)): ?>
        <p class="empty-state">No employees yet. Use "Add Employee" to create the first record.</p>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Designation</th>
                        <th>Status</th>
                        <th>Added on</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($recentEmployees as $employee): ?>
                    <tr>
                        <td><?= e($employee['name']) ?></td>
                        <td><?= e($employee['department']) ?></td>
                        <td><?= e($employee['designation']) ?></td>
                        <td>
                            <span class="badge badge-<?= e(strtolower($employee['status'])) ?>"><?= e($employee['status']) ?></span>
                        </td>
                        <td><?= e(date('d M Y', strtotime($employee['created_at']))) ?></td>
                        <td><a href="employees/edit.php?id=<?= (int) $employee['id'] ?>">Edit</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
