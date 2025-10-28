<?php
// Display all errors with maximum verbosity
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(-1);

// Show errors on screen (for debugging)
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../storage/logs/error.log');

// Ensure errors are displayed
header('Content-Type: text/html; charset=utf-8');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set default timezone
date_default_timezone_set('UTC');

// Autoload classes
require_once __DIR__ . '/../vendor/autoload.php';

// Load configuration
use App\Config\Database;
use App\core\Router;
use App\Middleware\AuthMiddleware;

// Register routes
require_once __DIR__ . '/../app/routes/routes.php';

// Handle the request
// try {
    Router::handle();
// } catch (Exception $e) {
//     // Log the error
//     error_log($e->getMessage());
    
//     // Show error page
//     http_response_code(500);
//     echo 'An error occurred. Please try again later.';
//     exit();
// }
