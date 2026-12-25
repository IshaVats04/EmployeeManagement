<?php
/**
 * Shared helper functions and session set-up.
 */

require_once __DIR__ . '/../config/app.php';

// Start the session once with cookie settings .
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Escape any value before printing it inside HTML.
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Send the visitor to another page and stop the script.
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * True when the current request was sent with the POST method.
 */
function isPost(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

/**
 * Read a text value from an array such as $_GET or $_POST.
 * Returns an empty string when the key is missing or the value is not plain text.
 */
function inputString(array $source, string $key): string
{
    $value = $source[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

/* ----------------------------------------------------------
   Flash messages: shown once, on the next page the user sees
   ---------------------------------------------------------- */

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function renderFlash(): string
{
    if (empty($_SESSION['flash'])) {
        return '';
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    $class = $flash['type'] === 'success' ? 'alert-success' : 'alert-error';

    return '<div class="alert ' . $class . '" role="status"><p>' . e($flash['message']) . '</p></div>';
}

/* ----------------------------------------------------------
   CSRF protection: every form that changes data carries a token
   ---------------------------------------------------------- */

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function verifyCsrfToken(): bool
{
    $submitted = $_POST['csrf_token'] ?? '';

    return is_string($submitted) && $submitted !== '' && hash_equals(csrfToken(), $submitted);
}

/* ----------------------------------------------------------
   Form helpers
   ---------------------------------------------------------- */

/** Returns the error message for one field inside a <span>, or an empty string. */
function fieldError(array $errors, string $field): string
{
    if (!isset($errors[$field])) {
        return '';
    }

    return '<span class="field-error">' . e($errors[$field]) . '</span>';
}

/** Returns the CSS class that highlights an input with an error, or an empty string. */
function invalidClass(array $errors, string $field): string
{
    return isset($errors[$field]) ? 'is-invalid' : '';
}

/**
 * Build a query string such as "?q=ravi&page=2".
 * Empty values and zero are left out so the links stay short.
 */
function buildQuery(array $params): string
{
    $clean = array_filter($params, static function ($value) {
        return $value !== '' && $value !== null && $value !== 0;
    });

    return '?' . http_build_query($clean);
}
