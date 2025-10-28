<?php

namespace App\Core;

class CSRF {
    /**
     * Generate a CSRF token and store it in the session
     * 
     * @return string The generated token
     */
    public static function generateToken(): string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Verify the CSRF token
     * 
     * @param string $token The token to verify
     * @return bool True if the token is valid, false otherwise
     */
    public static function verifyToken(string $token): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Get the CSRF token field as HTML
     * 
     * @return string The HTML input field with the CSRF token
     */
    public static function getTokenField(): string {
        $token = self::generateToken();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
    }
}
