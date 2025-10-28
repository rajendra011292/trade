<?php

namespace App\Config;

use PDO;
use PDOException;
use App\Core\Config;

class Database {
    private $connection;
    private static $instance = null;

    private function __construct() {
        try {
            // Load environment variables
            $host = Config::get('DB_HOST', 'localhost');
            $dbname = Config::get('DB_DATABASE', 'tradesmart_db');
            $username = Config::get('DB_USERNAME', 'root');
            $password = Config::get('DB_PASSWORD', '');
            $port = Config::get('DB_PORT', '3306');
            $charset = Config::get('DB_CHARSET', 'utf8mb4');

            $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";
            
            $this->connection = new \PDO($dsn, $username, $password, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_EMULATE_PREPARES => false,
                \PDO::ATTR_STRINGIFY_FETCHES => false
            ]);
        } catch (\PDOException $e) {
            error_log('Database connection error: ' . $e->getMessage());
            throw new \RuntimeException('Could not connect to the database. Please check your configuration.');
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }
}
