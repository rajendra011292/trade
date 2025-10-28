<?php

namespace App\Middleware;

class AuthMiddleware {
    /**
     * Check if user is authenticated
     *
     * @return bool True if authenticated, false otherwise
     */
    public static function isAuthenticated(): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check if user is logged in
        if (empty($_SESSION['user_id']) || empty($_SESSION['last_activity'])) {
            return false;
        }

        // Check session timeout (24 hours)
        $inactive = 60 * 60 * 24; // 24 hours in seconds
        $session_life = time() - $_SESSION['last_activity'];

        if ($session_life > $inactive) {
            return false;
        }

        // Check if IP address or user agent has changed
        $current_ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $current_ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

        if ($_SESSION['ip_address'] !== $current_ip || $_SESSION['user_agent'] !== $current_ua) {
            return false;
        }

        // Update last activity time
        $_SESSION['last_activity'] = time();
        return true;
    }

    /**
     * Protect a route - redirect to login if not authenticated
     *
     * @param string $redirect Path to redirect to if not authenticated
     * @return void
     */
    public static function protect(string $redirect = '/login'): void {
        if (!self::isAuthenticated()) {
            // Store the requested URL for redirecting after login
            if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_SERVER['REQUEST_URI'])) {
                $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            }
            
            header("Location: $redirect");
            exit();
        }
    }

    /**
     * Check if user has a specific role
     *
     * @param string|array $roles Role or array of roles to check against
     * @return bool True if user has the required role, false otherwise
     */
    public static function hasRole($roles): bool {
        if (!self::isAuthenticated()) {
            return false;
        }

        $userRole = $_SESSION['role'] ?? 'guest';
        
        if (is_array($roles)) {
            return in_array($userRole, $roles, true);
        }
        
        return $userRole === $roles;
    }

    /**
     * Protect a route with role-based access control
     *
     * @param string|array $roles Role or array of allowed roles
     * @param string $redirect Path to redirect to if access denied
     * @return void
     */
    public static function requireRole($roles, string $redirect = '/unauthorized'): void {
        if (!self::isAuthenticated()) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            header('Location: /login');
            exit();
        }

        if (!self::hasRole($roles)) {
            header("Location: $redirect");
            exit();
        }
    }
}
