<?php

namespace App\Core;

use App\Middleware\AuthMiddleware;

class Router {
    private static $routes = [];
    private static $protectedRoutes = [
        '/dashboard' => 'AuthController@dashboard',
        '/profile' => 'UserController@profile',
        '/settings' => 'UserController@settings',
        // Add more protected routes here
    ];

    /**
     * Add a route
     */
    public static function add($method, $path, $handler) {
        self::$routes[$method . ':' . $path] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'protected' => false
        ];
    }

    /**
     * Add a protected route
     */
    public static function protect($method, $path, $handler) {
        self::$routes[$method . ':' . $path] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'protected' => true
        ];
    }

    /**
     * Handle the current request
     */
    public static function handle() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Check for matching route
        foreach (self::$routes as $route) {
            // Convert route path to regex pattern
            $pattern = '#^' . preg_replace('/\//', '\/', $route['path']) . '(/|\?|$)#';
            
            if (preg_match($pattern, $requestUri) && $route['method'] === $requestMethod) {
                // Check if route is protected
                if ($route['protected'] && !AuthMiddleware::isAuthenticated()) {
                    // Store the requested URL for redirecting after login
                    $_SESSION['redirect_after_login'] = $requestUri;
                    
                    // Redirect to login page
                    header('Location: /login');
                    exit();
                }

                // Call the handler
                self::callHandler($route['handler']);
                return;
            }
        }

        // No matching route found
        self::notFound();
    }

    /**
     * Call the appropriate controller method
     */
    private static function callHandler($handler) {
        if (is_callable($handler)) {
            call_user_func($handler);
            return;
        }

        if (is_string($handler)) {
            list($controllerName, $method) = explode('@', $handler);
            $controllerClass = 'App\\Controllers\\' . $controllerName;
            
            if (class_exists($controllerClass)) {
                $controller = new $controllerClass();
                
                if (method_exists($controller, $method)) {
                    $controller->$method();
                    return;
                }
            }
        }

        self::notFound();
    }

    /**
     * 404 Not Found
     */
    public static function notFound() {
        header('HTTP/1.0 404 Not Found');
        echo '404 Not Found';
        exit();
    }

    /**
     * 403 Forbidden
     */
    public static function forbidden() {
        header('HTTP/1.0 403 Forbidden');
        echo '403 Forbidden';
        exit();
    }
}
