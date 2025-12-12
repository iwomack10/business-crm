<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'business_health_crm');

define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . '/AdminLTE');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Autoload classes
spl_autoload_register(function ($class) {
    $class = str_replace('\\', '/', $class);

    $paths = [
        __DIR__ . "/core/$class.php",
        __DIR__ . "/app/controllers/$class.php",
        __DIR__ . "/app/models/$class.php",
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }

    // Optional: fail loudly in dev mode
    // echo "Autoload failed for class: $class <br>";
});


// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
