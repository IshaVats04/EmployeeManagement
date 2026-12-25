<?php
/**
 * Database connection settings.
 *
 *   update these values to match your local MySQL  installation.
 *   XAMPP : user "root", empty password, port 3306 (defaults)
 */
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');            // This will be changed in future only if MySQL uses another port
define('DB_NAME', 'employee_management');
define('DB_USER', 'root');              // MySQL username
define('DB_PASS', '');                  // MySQL password (empty by default)

/**
 * Below code returns one shared PDO connection for the current request.
 */
function getDbConnection(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // errors are thrown, so they can be handled
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // rows come back as associative arrays
            PDO::ATTR_EMULATE_PREPARES   => false,                  // use real prepared statements
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Technical details go to the server log; visitors see a simple message.
            error_log('Database connection failed: ' . $e->getMessage());
            http_response_code(500);
            exit('Could not connect to the database. Check config/database.php and make sure MySQL is running.');
        }
    }

    return $pdo;
}
