<?php
require_once __DIR__ . '/includes/auth.php';

// Logout only works through the POST form with a valid CSRF token,
// so a link on another website cannot log the administrator out.
if (!isPost() || !verifyCsrfToken()) {
    redirect('dashboard.php');
}

logoutAdmin();
setFlash('success', 'You have been logged out.');
redirect('login.php');
