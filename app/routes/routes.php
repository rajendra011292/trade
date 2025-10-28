<?php

use App\core\Router;
use App\Controllers\AuthController;
use App\Middleware\AuthMiddleware;

// Public routes
Router::add('GET', '/', 'AuthController@login');
Router::add('GET', '/login', 'AuthController@login');
Router::add('POST', '/login', 'AuthController@login');
Router::add('GET', '/register', 'AuthController@register');
Router::add('POST', '/register', 'AuthController@register');
Router::add('GET', '/logout', 'AuthController@logout');
// In your routes file
Router::add('GET', '/forgot-password', 'AuthController@showForgotPassword');
Router::add('POST', '/forgot-password', 'AuthController@handleForgotPassword');
Router::add('GET', '/reset-password', 'AuthController@showResetPassword');
Router::add('POST', '/reset-password', 'AuthController@handleResetPassword');
// Protected routes
Router::protect('GET', '/dashboard', 'AuthController@dashboard');
Router::protect('GET', '/profile', 'UserController@profile');
Router::protect('GET', '/settings', 'UserController@settings');
Router::protect('GET', '/trade/plan', 'TradeController@planTrade');
Router::protect('POST', '/trade/save', 'TradeController@planTrade');
Router::protect('GET', '/trade/plans', 'TradeController@viewPlans');
Router::protect('GET', '/trade/view', 'TradeController@viewPlan');
Router::protect('POST', '/trade/adjust', 'TradeController@adjustPlan');
Router::protect('POST', '/trade/cancel', 'TradeController@cancelPlan');
Router::protect('POST', '/trade/execute', 'TradeController@executePlan');

// API routes (if needed)
// Router::add('GET', '/api/data', 'ApiController@getData');
// Router::protect('POST', '/api/update', 'ApiController@updateData');

// 404 Handler
Router::add('GET', '/404', function() {
    http_response_code(404);
    echo '404 Page Not Found';
    exit();
});

// 403 Forbidden
Router::add('GET', '/403', function() {
    http_response_code(403);
    echo '403 Forbidden';
    exit();
});

// 500 Error
Router::add('GET', '/500', function() {
    http_response_code(500);
    echo '500 Internal Server Error';
    exit();
});
