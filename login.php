<?php
require_once __DIR__ . '/includes/auth.php';

$basePath    = '';
$currentPage = 'login';
$pageTitle   = 'Admin Login';

// Already logged in? Go straight to the dashboard.
if (!empty($_SESSION['admin_id'])) {
    redirect('dashboard.php');
}

$errors   = [];
$username = '';

if (isPost()) {
    $username = inputString($_POST, 'username');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if (!verifyCsrfToken()) {
        $errors[] = 'Your session has expired. Please try again.';
    } elseif ($username === '' || $password === '') {
        $errors[] = 'Please enter both your username and password.';
    } elseif (attemptLogin($username, $password)) {
        setFlash('success', 'Welcome back, ' . $username . '!');
        redirect('dashboard.php');
    } else {
        $errors[] = 'Invalid username or password.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-card">
    <h1>Admin Login</h1>
    <p class="muted">Sign in to manage employee records.</p>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert-error"><p><?= e($error) ?></p></div>
    <?php endforeach; ?>

    <form method="post" action="" novalidate>
        <?= csrfField() ?>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username"
                   value="<?= e($username) ?>" autocomplete="username" autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password">
        </div>

        <button type="submit" class="btn btn-primary btn-block">Log In</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
