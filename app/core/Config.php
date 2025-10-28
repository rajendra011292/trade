<?php

namespace App\Core;

class Config {
    private static $config = [];
    private static $loaded = false;

    /**
     * Load environment variables from .env file
     */
    private static function load() {
        if (self::$loaded) {
            return;
        }

        $envFile = dirname(__DIR__, 2) . '/.env';
        
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            
            foreach ($lines as $line) {
                // Skip comments and invalid lines
                if (strpos(trim($line), '#') === 0 || strpos($line, '=') === false) {
                    continue;
                }
                
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                // Remove quotes if present
                if (str_starts_with($value, '"') && str_ends_with($value, '"')) {
                    $value = substr($value, 1, -1);
                } elseif (str_starts_with($value, "'") && str_ends_with($value, "'")) {
                    $value = substr($value, 1, -1);
                }
                
                // Handle environment variables
                if (preg_match('/\$\{(.*)\}/', $value, $matches)) {
                    $envVar = getenv($matches[1]);
                    if ($envVar !== false) {
                        $value = $envVar;
                    }
                }
                
                self::$config[$key] = $value;
                
                // Also set as environment variable if not already set
                if (getenv($key) === false) {
                    putenv("$key=$value");
                    $_ENV[$key] = $value;
                    $_SERVER[$key] = $value;
                }
            }
            
            self::$loaded = true;
        } else {
            throw new \RuntimeException('.env file not found. Please create one in the root directory.');
        }
    }

    /**
     * Get a configuration value
     */
    public static function get(string $key, $default = null) {
        self::load();
        
        // Check environment variables first
        $value = getenv($key);
        
        if ($value === false) {
            // Then check the loaded config
            $value = self::$config[$key] ?? $default;
        }
        
        return $value;
    }

    /**
     * Get all configuration values
     */
    public static function all(): array {
        self::load();
        return self::$config;
    }
}
