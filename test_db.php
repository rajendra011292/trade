<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load the configuration
require_once __DIR__ . '/app/Core/Config.php';

// Test database connection
try {
    $host = \App\Core\Config::get('DB_HOST', 'localhost');
    $dbname = \App\Core\Config::get('DB_DATABASE', 'tradesmart_db');
    $username = \App\Core\Config::get('DB_USERNAME', 'root');
    $password = \App\Core\Config::get('DB_PASSWORD', '');
    $port = \App\Core\Config::get('DB_PORT', '3306');

    echo "<h2>Testing Database Connection</h2>";
    echo "<p>Host: $host</p>";
    echo "<p>Database: $dbname</p>";
    echo "<p>Username: $username</p>";
    echo "<p>Port: $port</p>";

    // Test PDO connection
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $options = [
        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        \PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $pdo = new \PDO($dsn, $username, $password, $options);
    echo '<p style="color: green;">✅ Database connection successful!</p>';

    // Test if database exists and is accessible
    $stmt = $pdo->query('SELECT DATABASE() as db');
    $currentDb = $stmt->fetch();
    echo "<p>Connected to database: " . htmlspecialchars($currentDb['db']) . "</p>";

    // List tables (if any)
    $tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);
    echo "<h3>Tables in database:</h3>";
    if (count($tables) > 0) {
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>" . htmlspecialchars($table) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No tables found in the database.</p>";
    }

} catch (\PDOException $e) {
    echo '<div style="color: red; font-weight: bold;">';
    echo '<h2>Database Connection Error</h2>';
    echo '<p>Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '<p>Error Code: ' . $e->getCode() . '</p>';
    echo '<p>Please check your database configuration in the .env file.</p>';
    echo '</div>';
    
    // Log the full error
    error_log('Database connection failed: ' . $e->getMessage());
}

// Show current environment
echo "<h2>Environment</h2>";
echo "<p>PHP Version: " . PHP_VERSION . "</p>";
echo "<p>Server Software: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'N/A') . "</p>";
?>
