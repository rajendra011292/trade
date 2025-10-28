<?php

namespace App\Models;

use App\Config\Database;
use PDO;
use PDOException;

class User {
    private $db;
    private string $table = 'users';

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Create a new user
     *
     * @param array $data User data [username, email, password]
     * @return int|bool User ID on success, false on failure
     */
    /**
     * Create a new user with secure password hashing
     *
     * @param array $data User data [username, email, password]
     * @return int|bool User ID on success, false on failure
     * @throws \Exception If password hashing fails
     */
    public function create(array $data): int|bool {
        // Validate required fields
        if (empty($data['username']) || empty($data['email']) || empty($data['password'])) {
            throw new \Exception('All fields are required');
        }

        // Validate email format
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new \Exception('Invalid email format');
        }

        // Check if email already exists
        if ($this->findByEmail($data['email'])) {
            throw new \Exception('Email already registered');
        }

        // Generate secure password hash
        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        
        if ($hashedPassword === false) {
            throw new \Exception('Password hashing failed');
        }

        $query = "INSERT INTO " . $this->table . " (username, email, password) VALUES (:username, :email, :password)";
        $stmt = $this->db->prepare($query);
        
        $result = $stmt->execute([
            'username' => htmlspecialchars($data['username'], ENT_QUOTES, 'UTF-8'),
            'email' => filter_var($data['email'], FILTER_SANITIZE_EMAIL),
            'password' => $hashedPassword
        ]);
        
        return $result ? (int)$this->db->lastInsertId() : false;
    }

    /**
     * Find a user by email
     *
     * @param string $email User's email
     * @return array|bool User data on success, false on failure
     */
    public function findByEmail(string $email): array|bool {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['email' => $email]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Authenticate a user
     *
     * @param string $email User's email
     * @param string $password User's password
     * @return array|bool User data on success, false on failure
     */
    /**
     * Authenticate a user with secure password verification
     *
     * @param string $email User's email
     * @param string $password User's password
     * @return array|bool User data on success, false on failure
     */
    public function login(string $email, string $password): array|bool {
        if (empty($email) || empty($password)) {
            return false;
        }

        $user = $this->findByEmail($email);
        
        if ($user && password_verify($password, $user['password'])) {
            // Check if the password needs to be rehashed (if the algorithm or cost has changed)
            if (password_needs_rehash($user['password'], PASSWORD_BCRYPT, ['cost' => 12])) {
                $this->updatePassword($user['id'], $password);
            }
            return $user;
        }
        
        // Add a small delay to prevent timing attacks
        // This makes it harder to enumerate valid emails
        usleep(random_int(100000, 200000));
        
        return false;
    }
    
    /**
     * Update user's password
     *
     * @param int $userId
     * @param string $newPassword
     * @return bool
     */
    private function updatePassword(int $userId, string $newPassword): bool {
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        
        $query = "UPDATE " . $this->table . " SET password = :password WHERE id = :id";
        $stmt = $this->db->prepare($query);
        
        return $stmt->execute([
            'id' => $userId,
            'password' => $hashedPassword
        ]);
    }
}
