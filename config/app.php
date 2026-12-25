<?php
/**
 * Application-wide settings.
 */

// name shown in the header, the footer and the browser tab.
define('APP_NAME', 'Employee Management System');

// Number of employee records shown on each page of the employee list.
define('RECORDS_PER_PAGE', 10);

// keep true while testing; set to false on a live server to hide error details.
define('APP_DEBUG', true);

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}
