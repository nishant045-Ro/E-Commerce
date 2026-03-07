<?php
// Database Helper Functions
class Database {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    // Escape input for security
    public function escape($data) {
        return $this->conn->real_escape_string($data);
    }
    
    // Prepare and execute query
    public function query($sql) {
        $result = $this->conn->query($sql);
        if (!$result) {
            die("Query Error: " . $this->conn->error);
        }
        return $result;
    }
    
    // Get single row
    public function getRow($sql) {
        $result = $this->query($sql);
        return $result->fetch_assoc();
    }
    
    // Get all rows
    public function getRows($sql) {
        $result = $this->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
    
    // Get last insert id
    public function lastId() {
        return $this->conn->insert_id;
    }
    
    // Get affected rows
    public function affectedRows() {
        return $this->conn->affected_rows;
    }
}

// Authentication Functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . 'login.php');
        exit;
    }
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . SITE_URL . 'index.php');
        exit;
    }
}

// Password hashing
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// CSRF Token
function generateToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Sanitize input
function sanitize($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Validate email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Format currency
function formatCurrency($amount) {
    return CURRENCY . number_format($amount, 2);
}

// Redirect function
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// Flash message functions
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// API Response
function apiResponse($success, $message = '', $data = []) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// Get cart count for current user
function getCartCount() {
    global $db, $conn;
    
    if (!isLoggedIn()) {
        return 0;
    }
    
    $user_id = $_SESSION['user_id'];
    $result = $db->getRow("SELECT COUNT(*) as count FROM cart WHERE user_id = " . intval($user_id));
    return $result['count'] ?? 0;
}

// Get cart total for current user
function getCartTotal() {
    global $db;
    
    if (!isLoggedIn()) {
        return 0;
    }
    
    $user_id = $_SESSION['user_id'];
    $result = $db->getRow("SELECT SUM(c.quantity * p.price) as total FROM cart c 
                           JOIN products p ON c.product_id = p.id 
                           WHERE c.user_id = " . intval($user_id));
    return $result['total'] ?? 0;
}

// Check if product is in user's wishlist
function isInWishlist($product_id) {
    global $db;
    
    if (!isLoggedIn()) {
        return false;
    }
    
    $user_id = $_SESSION['user_id'];
    $result = $db->getRow("SELECT id FROM wishlist WHERE user_id = " . intval($user_id) . 
                          " AND product_id = " . intval($product_id));
    return $result ? true : false;
}

// Get product by ID safely
function getProduct($product_id) {
    global $db;
    return $db->getRow("SELECT * FROM products WHERE id = " . intval($product_id) . " AND is_active = 1");
}

// Get all categories
function getCategories() {
    global $db;
    return $db->getRows("SELECT * FROM categories WHERE is_active = 1 ORDER BY name");
}

// Log error for debugging
function logError($message) {
    $timestamp = date('Y-m-d H:i:s');
    error_log("[$timestamp] $message");
}
?>
