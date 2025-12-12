<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'business_health_crm');

define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . '/BusinessHealthCRM/public');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Autoload classes
spl_autoload_register(function ($class) {
    $class = str_replace('\\', '/', $class);
    require_once __DIR__ . "/$class.php";
});

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
