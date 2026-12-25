<?php
require_once __DIR__ . '/includes/functions.php';

// Logged-in administrators go to the dashboard; everyone else goes to the login page.
redirect(empty($_SESSION['admin_id']) ? 'login.php' : 'dashboard.php');
