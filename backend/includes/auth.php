<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

$db = new Database($conn);

class Auth {
    private $db;
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
        $this->db = new Database($connection);
    }
    
    // Register user
    public function register($username, $email, $password, $first_name, $last_name) {
        // Validate input
        if (empty($username) || empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }
        
        if (!isValidEmail($email)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }
        
        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters'];
        }
        
        // Check if user exists
        $check = $this->db->getRow("SELECT id FROM users WHERE email = '" . $this->db->escape($email) . "' OR username = '" . $this->db->escape($username) . "'");
        
        if ($check) {
            return ['success' => false, 'message' => 'Email or username already exists'];
        }
        
        // Hash password
        $hashedPassword = hashPassword($password);
        
        // Insert user
        $sql = "INSERT INTO users (username, email, password, first_name, last_name) 
                VALUES ('" . $this->db->escape($username) . "', 
                        '" . $this->db->escape($email) . "', 
                        '" . $hashedPassword . "', 
                        '" . $this->db->escape($first_name) . "', 
                        '" . $this->db->escape($last_name) . "')";
        
        if ($this->db->query($sql)) {
            return ['success' => true, 'message' => 'Registration successful! Please login'];
        } else {
            return ['success' => false, 'message' => 'Registration failed. Try again'];
        }
    }
    
    // Login user
    public function login($email, $password) {
        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Email and password required'];
        }
        
        $user = $this->db->getRow("SELECT * FROM users WHERE email = '" . $this->db->escape($email) . "'");
        
        if (!$user) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }
        
        if (!$user['is_active']) {
            return ['success' => false, 'message' => 'Your account is disabled'];
        }
        
        if (!verifyPassword($password, $user['password'])) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }
        
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        
        return ['success' => true, 'message' => 'Login successful'];
    }
    
    // Logout user
    public function logout() {
        session_destroy();
        return true;
    }
}

$auth = new Auth($conn);
?>
