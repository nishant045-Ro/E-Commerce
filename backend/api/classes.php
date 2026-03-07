<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';

$db = new Database($conn);

class Products {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    // Get all products
    public function getAll($limit = null) {
        $sql = "SELECT p.*, c.name as category_name FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.is_active = 1 
                ORDER BY p.created_at DESC";
        if ($limit) {
            $sql .= " LIMIT " . intval($limit);
        }
        return $this->db->getRows($sql);
    }
    
    // Get product by ID
    public function getById($id) {
        return $this->db->getRow("SELECT p.*, c.name as category_name FROM products p 
                                 LEFT JOIN categories c ON p.category_id = c.id 
                                 WHERE p.id = " . intval($id));
    }
    
    // Get featured products
    public function getFeatured($limit = 8) {
        return $this->db->getRows("SELECT * FROM products WHERE is_active = 1 AND is_featured = 1 LIMIT " . intval($limit));
    }
    
    // Get products by category
    public function getByCategory($category_id, $limit = null) {
        $sql = "SELECT * FROM products WHERE category_id = " . intval($category_id) . " AND is_active = 1 ORDER BY created_at DESC";
        if ($limit) {
            $sql .= " LIMIT " . intval($limit);
        }
        return $this->db->getRows($sql);
    }
    
    // Search products
    public function search($query, $limit = 20) {
        $search = $this->db->escape($query);
        return $this->db->getRows("SELECT * FROM products WHERE is_active = 1 AND 
                                  (name LIKE '%$search%' OR description LIKE '%$search%') 
                                  LIMIT " . intval($limit));
    }
    
    // Get product reviews
    public function getReviews($product_id) {
        return $this->db->getRows("SELECT r.*, u.username FROM reviews r 
                                  JOIN users u ON r.user_id = u.id 
                                  WHERE r.product_id = " . intval($product_id) . " AND r.is_approved = 1 
                                  ORDER BY r.created_at DESC");
    }
    
    // Add review
    public function addReview($product_id, $user_id, $rating, $comment) {
        $sql = "INSERT INTO reviews (product_id, user_id, rating, comment, is_approved) 
                VALUES (" . intval($product_id) . ", " . intval($user_id) . ", 
                        " . intval($rating) . ", '" . $this->db->escape($comment) . "', 1)
                ON DUPLICATE KEY UPDATE rating = " . intval($rating) . ", 
                comment = '" . $this->db->escape($comment) . "'";
        
        return $this->db->query($sql) ? true : false;
    }
}

class Cart {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    // Add to cart
    public function addItem($user_id, $product_id, $quantity = 1) {
        $sql = "INSERT INTO cart (user_id, product_id, quantity) 
                VALUES (" . intval($user_id) . ", " . intval($product_id) . ", " . intval($quantity) . ")
                ON DUPLICATE KEY UPDATE quantity = quantity + " . intval($quantity);
        return $this->db->query($sql) ? true : false;
    }
    
    // Get cart items
    public function getItems($user_id) {
        return $this->db->getRows("SELECT c.*, p.name, p.price, p.image FROM cart c 
                                  JOIN products p ON c.product_id = p.id 
                                  WHERE c.user_id = " . intval($user_id));
    }
    
    // Update item quantity
    public function updateQuantity($user_id, $product_id, $quantity) {
        $sql = "UPDATE cart SET quantity = " . intval($quantity) . " 
                WHERE user_id = " . intval($user_id) . " AND product_id = " . intval($product_id);
        return $this->db->query($sql) ? true : false;
    }
    
    // Remove item from cart
    public function removeItem($user_id, $product_id) {
        $sql = "DELETE FROM cart WHERE user_id = " . intval($user_id) . " AND product_id = " . intval($product_id);
        return $this->db->query($sql) ? true : false;
    }
    
    // Clear cart
    public function clearCart($user_id) {
        $sql = "DELETE FROM cart WHERE user_id = " . intval($user_id);
        return $this->db->query($sql) ? true : false;
    }
    
    // Get cart total
    public function getTotal($user_id) {
        $result = $this->db->getRow("SELECT SUM(c.quantity * p.price) as total FROM cart c 
                                    JOIN products p ON c.product_id = p.id 
                                    WHERE c.user_id = " . intval($user_id));
        return $result['total'] ?? 0;
    }
}

class Orders {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    // Create order
    public function create($user_id, $cart_items, $total_price, $shipping_address) {
        // Generate order number
        $order_number = 'ORD-' . time() . '-' . rand(1000, 9999);
        
        $sql = "INSERT INTO orders (user_id, order_number, total_price, final_price, shipping_address) 
                VALUES (" . intval($user_id) . ", '$order_number', " . floatval($total_price) . ", 
                        " . floatval($total_price) . ", '" . $this->db->escape($shipping_address) . "')";
        
        if ($this->db->query($sql)) {
            $order_id = $this->db->lastId();
            
            // Add order items
            foreach ($cart_items as $item) {
                $this->db->query("INSERT INTO order_items (order_id, product_id, product_name, price, quantity, subtotal) 
                                VALUES ($order_id, " . intval($item['product_id']) . ", 
                                        '" . $this->db->escape($item['name']) . "', " . floatval($item['price']) . ", 
                                        " . intval($item['quantity']) . ", " . ($item['price'] * $item['quantity']) . ")");
            }
            
            return ['success' => true, 'order_id' => $order_id, 'order_number' => $order_number];
        }
        
        return ['success' => false];
    }
    
    // Get user orders
    public function getUserOrders($user_id) {
        return $this->db->getRows("SELECT * FROM orders WHERE user_id = " . intval($user_id) . " ORDER BY created_at DESC");
    }
    
    // Get order details
    public function getOrder($order_id) {
        return $this->db->getRow("SELECT * FROM orders WHERE id = " . intval($order_id));
    }
    
    // Get order items
    public function getItems($order_id) {
        return $this->db->getRows("SELECT * FROM order_items WHERE order_id = " . intval($order_id));
    }
}

$products = new Products($db);
$cart = new Cart($db);
$orders = new Orders($db);
?>
