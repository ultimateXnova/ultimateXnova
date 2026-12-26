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

// Optional: Define constants used by the application
// define('DB_HOST', 'localhost');
// define('DB_USER', 'test_user');
// define('DB_PASS', 'test_password');
// define('DB_NAME', 'test_db');

// Silence output during tests
ob_start();
