<?php
/**
 * Login, logout and access control for administrators.
 */

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/database.php';

/**
 * Stops visitors who are not logged in from seeing internal pages.
 * $basePath is the relative path back to the project root ('' or '../') .
 */
function requireLogin(string $basePath = ''): void
{
    if (empty($_SESSION['admin_id'])) {
        setFlash('error', 'Please log in to access that page.');
        redirect($basePath . 'login.php');
    }
}

/**
 * Checks the username and password against the admins table.
 * Passwords are verified with password_verify(), never compared as plain text.
 */
function attemptLogin(string $username, string $password): bool
{
    $pdo = getDbConnection();

    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = :username LIMIT 1');
    $stmt->execute([':username' => $username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true); // prevents session fixation
        $_SESSION['admin_id']       = (int) $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        return true;
    }

    return false;
}

/**
 * Clear the login session completely and issues a fresh session ID.
 */
function logoutAdmin(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}
