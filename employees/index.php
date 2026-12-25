<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/employee_functions.php';

requireLogin('../');

$basePath    = '../';
$currentPage = 'employees';
$pageTitle   = 'Employees';

$pdo         = getDbConnection();
$departments = getDepartments($pdo);

/* ---------- 1. Read the search, filter, sort and page options ---------- */

$search       = mb_substr(inputString($_GET, 'q'), 0, 100);
$departmentId = (int) inputString($_GET, 'department');
$status       = inputString($_GET, 'status');
$sort         = inputString($_GET, 'sort');
$direction    = inputString($_GET, 'dir') === 'desc' ? 'desc' : 'asc';
$page         = max(1, (int) inputString($_GET, 'page'));

// Only known columns can be used for sorting (protects the ORDER BY clause).
$sortColumns = [
    'name'         => 'e.name',
    'salary'       => 'e.salary',
    'joining_date' => 'e.joining_date',
];
if (!isset($sortColumns[$sort])) {
    $sort = 'name';
}
if (!in_array($status, ['Active', 'Inactive'], true)) {
    $status = '';
}

/* ---------- 2. Build the WHERE clause from the filters ---------- */

$where  = [];
$params = [];

if ($search !== '') {
    $where[] = '(e.name LIKE :search_name OR e.email LIKE :search_email)';
    $params[':search_name']  = '%' . $search . '%';
    $params[':search_email'] = '%' . $search . '%';
}
if ($departmentId > 0) {
    $where[] = 'e.department_id = :department_id';
    $params[':department_id'] = $departmentId;
}
if ($status !== '') {
    $where[] = 'e.status = :status';
    $params[':status'] = $status;
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

/* ---------- 3. Count the matches and work out the page range ---------- */

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM employees e {$whereSql}");
$countStmt->execute($params);
$totalRecords = (int) $countStmt->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / RECORDS_PER_PAGE));
$page       = min($page, $totalPages);
$offset     = ($page - 1) * RECORDS_PER_PAGE;

/* ---------- 4. Fetch the rows for the current page ---------- */

$orderBy = $sortColumns[$sort] . ' ' . strtoupper($direction) . ', e.id ASC';

$listStmt = $pdo->prepare(
    "SELECT e.id, e.name, e.email, e.mobile, e.designation, e.salary, e.joining_date, e.status,
            d.name AS department
     FROM employees e
     INNER JOIN departments d ON d.id = e.department_id
     {$whereSql}
     ORDER BY {$orderBy}
     LIMIT :limit OFFSET :offset"
);
foreach ($params as $key => $value) {
    $listStmt->bindValue($key, $value);
}
$listStmt->bindValue(':limit', RECORDS_PER_PAGE, PDO::PARAM_INT);
$listStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$listStmt->execute();
$employees = $listStmt->fetchAll();

/* ---------- 5. Links that keep the current filters and sorting ---------- */

$baseQuery = [
    'q'          => $search,
    'department' => $departmentId,
    'status'     => $status,
    'sort'       => $sort,
    'dir'        => $direction,
];

$sortHeaders = ['name' => 'Name', 'salary' => 'Salary', 'joining_date' => 'Joining Date'];
$sortLinks   = [];
foreach ($sortHeaders as $column => $label) {
    $isActive = $sort === $column;
    $nextDir  = ($isActive && $direction === 'asc') ? 'desc' : 'asc';

    $sortLinks[$column] = [
        'label' => $label,
        'href'  => buildQuery(array_merge($baseQuery, ['sort' => $column, 'dir' => $nextDir, 'page' => 1])),
        'arrow' => $isActive ? ($direction === 'asc' ? ' &#9650;' : ' &#9660;') : '',
    ];
}

$firstRow = $totalRecords > 0 ? $offset + 1 : 0;
$lastRow  = min($offset + RECORDS_PER_PAGE, $totalRecords);

require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1>Employees</h1>
    <a class="btn btn-primary" href="create.php">+ Add Employee</a>
</div>

<section class="panel">
    <form method="get" action="" class="filter-bar">
        <input type="hidden" name="sort" value="<?= e($sort) ?>">
        <input type="hidden" name="dir" value="<?= e($direction) ?>">

        <div class="form-group">
            <label for="q">Search by name or email</label>
            <input type="text" id="q" name="q" value="<?= e($search) ?>" placeholder="Name or email">
        </div>

        <div class="form-group">
            <label for="department">Department</label>
            <select id="department" name="department">
                <option value="0">All departments</option>
                <?php foreach ($departments as $department): ?>
                    <option value="<?= (int) $department['id'] ?>"
                        <?= $departmentId === (int) $department['id'] ? 'selected' : '' ?>>
                        <?= e($department['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="" <?= $status === '' ? 'selected' : '' ?>>All statuses</option>
                <option value="Active" <?= $status === 'Active' ? 'selected' : '' ?>>Active</option>
                <option value="Inactive" <?= $status === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Apply</button>
            <a class="btn btn-secondary" href="index.php">Reset</a>
        </div>
    </form>
</section>

<section class="panel">
    <p class="muted result-summary">
        Showing <?= $firstRow ?>&ndash;<?= $lastRow ?> of <?= $totalRecords ?> employee(s)
    </p>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th><a href="<?= e($sortLinks['name']['href']) ?>"><?= e($sortLinks['name']['label']) ?><?= $sortLinks['name']['arrow'] ?></a></th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Department</th>
                    <th>Designation</th>
                    <th><a href="<?= e($sortLinks['salary']['href']) ?>"><?= e($sortLinks['salary']['label']) ?><?= $sortLinks['salary']['arrow'] ?></a></th>
                    <th><a href="<?= e($sortLinks['joining_date']['href']) ?>"><?= e($sortLinks['joining_date']['label']) ?><?= $sortLinks['joining_date']['arrow'] ?></a></th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($employees)): ?>
                <tr>
                    <td colspan="9" class="empty-state">No employees match the current search or filters.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($employees as $employee): ?>
                <tr>
                    <td><?= e($employee['name']) ?></td>
                    <td><?= e($employee['email']) ?></td>
                    <td><?= e($employee['mobile']) ?></td>
                    <td><?= e($employee['department']) ?></td>
                    <td><?= e($employee['designation']) ?></td>
                    <td class="text-right"><?= number_format((float) $employee['salary'], 2) ?></td>
                    <td><?= e(date('d M Y', strtotime($employee['joining_date']))) ?></td>
                    <td>
                        <span class="badge badge-<?= e(strtolower($employee['status'])) ?>"><?= e($employee['status']) ?></span>
                    </td>
                    <td class="actions">
                        <a class="btn btn-secondary btn-small" href="edit.php?id=<?= (int) $employee['id'] ?>">Edit</a>

                        <form method="post" action="delete.php" class="inline-form"
                              data-confirm="Delete <?= e($employee['name']) ?>? This action cannot be undone.">
                            <?= csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int) $employee['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-small">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Employee list pages">
            <?php if ($page > 1): ?>
                <a href="<?= e(buildQuery(array_merge($baseQuery, ['page' => $page - 1]))) ?>">&laquo; Prev</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i === $page): ?>
                    <span class="current"><?= $i ?></span>
                <?php else: ?>
                    <a href="<?= e(buildQuery(array_merge($baseQuery, ['page' => $i]))) ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="<?= e(buildQuery(array_merge($baseQuery, ['page' => $page + 1]))) ?>">Next &raquo;</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
