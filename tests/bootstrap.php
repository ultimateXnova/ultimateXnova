<?php
/**
 * PHPUnit Bootstrap File
 * Sets up test environment
 */

// Define project root
define('ROOT_PATH', dirname(__DIR__) . '/');

// Autoload Composer dependencies
require_once ROOT_PATH . 'vendor/autoload.php';

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Define test constants
if (!defined('TIMESTAMP')) {
    define('TIMESTAMP', time());
}
if (!defined('HTTP_PATH')) {
    define('HTTP_PATH', 'http://localhost/');
}
if (!defined('DB_PREFIX')) {
    define('DB_PREFIX', 'os_');
}

// Load Mock Config FIRST (before anything that uses it)
require_once ROOT_PATH . 'tests/MockConfig.php';

// Define global test data
$GLOBALS['RESOURCE'] = array_fill(0, 500, 'resource_' . rand(1000, 9999));
$GLOBALS['RESLIST'] = [
    'fleet' => [202, 203, 204, 205, 206],
    'defense' => [401, 402, 403],
    'copy' => [], // Ship copies
];
$GLOBALS['PRICELIST'] = [];
$GLOBALS['USER'] = [
    'factor' => [
        'Expedition' => 0,
        'FleetSlots' => 0,
        'ShipStorage' => 0,
    ],
];

// Load core classes
require_once ROOT_PATH . 'includes/classes/Database.php';
require_once ROOT_PATH . 'includes/classes/Referral.php';
require_once ROOT_PATH . 'includes/classes/FleetFunctions.php';
require_once ROOT_PATH . 'includes/classes/Cronjob.php';
require_once ROOT_PATH . 'includes/classes/Modules.php';

// Load test config first (for tests)
if (file_exists(ROOT_PATH . 'tests/config.test.php')) {
    require_once ROOT_PATH . 'tests/config.test.php';
}

// Then try production config (optional for tests)
if (file_exists(ROOT_PATH . 'includes/config.php')) {
    @require_once ROOT_PATH . 'includes/config.php';
}

// Optional: Define constants used by the application
// define('DB_HOST', 'localhost');
// define('DB_USER', 'test_user');
// define('DB_PASS', 'test_password');
// define('DB_NAME', 'test_db');

// Silence output during tests
ob_start();
