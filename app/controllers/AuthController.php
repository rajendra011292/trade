<?php

namespace App\Controllers;

use App\Models\User;
use App\Core\FlashMessage;
use App\Config\Database;
use Exception;

class AuthController {
    private User $userModel;
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->userModel = new User();
        
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Handle user login with secure session management
     *
     * @return void
     */
    public function login(): void {
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Verify CSRF token
            if (!isset($_POST['csrf_token']) || !\App\Core\CSRF::verifyToken($_POST['csrf_token'])) {
                http_response_code(403);
                die('Invalid CSRF token');
            }
            try {
                $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
                $password = $_POST['password'] ?? '';
                
                if (empty($email) || empty($password)) {
                    throw new \Exception('Email and password are required');
                }
                
                $user = $this->userModel->login($email, $password);
                
                if ($user) {
                    // Regenerate session ID to prevent session fixation
                    if (session_status() === PHP_SESSION_NONE) {
                        session_start();
                    }
                    
                    // Regenerate session ID on successful login
                    session_regenerate_id(true);
                    
                    // Set session variables
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['last_activity'] = time();
                    $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? '';
                    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
                    
                    // Set secure session cookie parameters
                    $this->setSecureSessionParams();
                    
                    FlashMessage::add('success', 'You have been successfully logged in.');
                    header('Location: /dashboard');
                    exit();
                } else {
                    // Generic error message to prevent user enumeration
                    throw new \Exception('Invalid email or password');
                }
            } catch (\Exception $e) {
                $error = $e->getMessage();
                // FlashMessage::add('error', $error);
            }
        }
        
        // Set the title and page title
        
        // Start output buffering
        ob_start();
        // Include the view file
        include __DIR__ . '/../views/auth/login.php';
        // Get the view content
        $content = ob_get_clean();
        
        // Include the base layout
        require_once __DIR__ . '/../views/layouts/auth.php';
    }
    
    /**
     * Set secure session parameters
     */
    private function setSecureSessionParams(): void {
        // Set secure session cookie parameters
        $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
        $params = [
            'lifetime' => 86400, // 24 hours
            'path' => '/',
            'domain' => $_SERVER['HTTP_HOST'],
            'secure' => $secure, // Only send over HTTPS if available
            'httponly' => true, // Prevent JavaScript access to session cookie
            'samesite' => 'Lax' // CSRF protection
        ];
        
        session_set_cookie_params($params);
        
        // Regenerate session ID to prevent session fixation
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    /**
     * Handle user registration with input validation
     *
     * @return void
     */
    public function register(): void {
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Verify CSRF token
            if (!isset($_POST['csrf_token']) || !\App\Core\CSRF::verifyToken($_POST['csrf_token'])) {
                http_response_code(403);
                die('Invalid CSRF token');
            }
            try {
                // Basic input validation
                $username = trim($_POST['username'] ?? '');
                $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
                $password = $_POST['password'] ?? '';
                $confirmPassword = $_POST['confirm_password'] ?? '';
                
                // Server-side validation
                if (empty($username) || empty($email) || empty($password)) {
                    throw new \Exception('All fields are required');
                }
                
                if ($password !== $confirmPassword) {
                    throw new \Exception('Passwords do not match');
                }
                
                if (strlen($password) < 8) {
                    throw new \Exception('Password must be at least 8 characters long');
                }
                
                $data = [
                    'username' => $username,
                    'email' => $email,
                    'password' => $password
                ];
                
                if ($this->userModel->create($data)) {
                    // Set success message in session to show after redirect
                    FlashMessage::add('success', 'Registration successful! Please log in.');
                    header('Location: /login');
                    exit();
                }
            } catch (\Exception $e) {
                $error = $e->getMessage();
                // FlashMessage::add('error', $error);
            }
        }
    
        
        // Start output buffering
        ob_start();
        // Include the view file
        include __DIR__ . '/../views/auth/register.php';
        // Get the view content
        $content = ob_get_clean();
        
        // Include the base layout
        require_once __DIR__ . '/../views/layouts/auth.php';
    }

    /**
     * Handle user logout
     *
     * @return void
     */
    public function logout(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Store a success message before destroying the session
        FlashMessage::add('success', 'You have been successfully logged out.');
        
        // Clear all session data
        $_SESSION = [];
        
        // Delete the session cookie
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        
        // Destroy the session
        session_destroy();
        
        // Redirect to login page
        header('Location: /login');
        exit();
    }

    /**
     * Display dashboard
     *
     * @return void
     */
    public function dashboard(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit();
        }
        
    
        
        // Start output buffering
        ob_start();
        // Include the view file
        include __DIR__ . '/../views/dashboard.php';
        // Get the view content
        $content = ob_get_clean();
        
        // Include the base layout
        require_once __DIR__ . '/../views/layouts/main.php';
    }

    // In AuthController.php
public function showForgotPassword(): void {
   
    
    // Start output buffering
    ob_start();
    // Include the view file
    include __DIR__ . '/../views/auth/forgot-password.php';
    // Get the view content
    $content = ob_get_clean();
    
    // Include the base layout
    require_once __DIR__ . '/../views/layouts/auth.php';
}

/**
 * Handle forgot password form submission
 * 
 * @return void
 */
public function handleForgotPassword(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: /forgot-password');
        exit();
    }

    try {
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception('Please enter a valid email address');
        }

        // Generate token (32 characters)
        $token = bin2hex(random_bytes(16));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Save token to database (you'll need to create a password_resets table)
        $stmt = $this->db->prepare("
            INSERT INTO password_resets (email, token, created_at, expires_at) 
            VALUES (?, ?, NOW(), ?)
            ON DUPLICATE KEY UPDATE 
                token = VALUES(token),
                created_at = NOW(),
                expires_at = VALUES(expires_at)
        ");
        
        $stmt->execute([$email, $token, $expires]);

        // Send email with reset link
        $resetLink = "http://" . $_SERVER['HTTP_HOST'] . "/reset-password?token=" . $token;
        
        // In a real app, use a proper email sending library
        $subject = "Password Reset Request";
        $message = "Hello,\n\n";
        $message .= "You requested a password reset. Click the link below to reset your password:\n\n";
        $message .= $resetLink . "\n\n";
        $message .= "This link will expire in 1 hour.\n\n";
        $message .= "If you didn't request this, please ignore this email.\n";
        
        $headers = "From: no-reply@tradesmart.local\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        
        mail($email, $subject, $message, $headers);

        FlashMessage::add('success', 'If an account with that email exists, we have sent a password reset link.');
    } catch (\Exception $e) {
        // Log the error for debugging
        error_log('Password reset error: ' . $e->getMessage());
        
        // Show a generic error message to the user
        // FlashMessage::add('danger', 'An error occurred while processing your request. Please try again.');
        
        // Redirect back to the forgot password page
        header('Location: /forgot-password');
        exit();
    }
}

/**
 * Show password reset form
 * 
 * @return void
 */
public function showResetPassword(): void {
    $token = $_GET['token'] ?? '';
        
    if (empty($token)) {
        FlashMessage::add('danger', 'Invalid or expired reset link.');
        header('Location: /forgot-password');
        exit();
    }
    
    // Verify token exists and is not expired
    $stmt = $this->db->prepare("
        SELECT email FROM password_resets 
        WHERE token = ? AND expires_at > NOW()");
    
    $stmt->execute([$token]);
    $reset = $stmt->fetch();
    
    if (!$reset) {
        FlashMessage::add('danger', 'Invalid or expired reset link. Please request a new one.');
        header('Location: /forgot-password');
        exit();
    }
    
   
    
    // Store token in session for validation
    $_SESSION['reset_token'] = $token;
    
    // Start output buffering
    ob_start();
    // Include the view file
    include __DIR__ . '/../views/auth/reset-password.php';
    // Get the view content
    $content = ob_get_clean();
    
    // Include the base layout
    require_once __DIR__ . '/../views/layouts/auth.php';
}

/**
 * Handle password reset form submission
 * 
 * @return void
 */
public function handleResetPassword(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: /forgot-password');
        exit();
    }

    try {
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Validate inputs
        if (empty($token)) {
            throw new \Exception('Invalid reset token');
        }

        if (empty($password) || strlen($password) < 8) {
            throw new \Exception('Password must be at least 8 characters long');
        }

        if ($password !== $confirmPassword) {
            throw new \Exception('Passwords do not match');
        }

        // Verify token and get email
        $stmt = $this->db->prepare("
            SELECT email FROM password_resets 
            WHERE token = ? AND expires_at > NOW()
        ");
        $stmt->execute([$token]);
        $reset = $stmt->fetch();

        if (!$reset) {
            throw new \Exception('Invalid or expired reset token');
        }

        $email = $reset['email'];

        // Update user's password
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        
        $stmt = $this->db->prepare("
            UPDATE users 
            SET password = ?, 
                updated_at = NOW() 
            WHERE email = ?
        ");
        $stmt->execute([$hashedPassword, $email]);

        // Delete the used token
        $stmt = $this->db->prepare("
            DELETE FROM password_resets 
            WHERE email = ?
        ");
        $stmt->execute([$email]);

        FlashMessage::add('success', 'Your password has been reset successfully. You can now log in with your new password.');
        header('Location: /login');
        exit();

    } catch (\Exception $e) {
        // FlashMessage::add('danger', $e->getMessage());
        header('Location: /forgot-password');
        exit();
    }
}

}