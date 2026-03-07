<?php
/**
 * QUICK SETUP SCRIPT
 * Run this file once to populate sample data
 * Access at: http://localhost/E-commerce/setup.php
 */

require_once 'backend/includes/config.php';
require_once 'backend/includes/helpers.php';

// Check if setup is allowed (you can comment this out for initial setup)
// if ($_GET['key'] !== 'setup123') {
//     die('Invalid setup key');
// }

$message = '';
$type = 'info';

// Only process on POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // 1. Insert Admin User
        $admin_password = hashPassword('admin123');
        $conn->query("INSERT INTO users (username, email, password, first_name, last_name, role, is_active) 
                    VALUES ('admin', 'admin@example.com', '$admin_password', 'Admin', 'User', 'admin', 1)");
        
        // 2. Insert Sample Categories
        $categories = [
            ['name' => 'Electronics', 'description' => 'Electronic devices and gadgets'],
            ['name' => 'Fashion', 'description' => 'Clothing and accessories'],
            ['name' => 'Home & Garden', 'description' => 'Home furniture and garden items'],
            ['name' => 'Sports', 'description' => 'Sports equipment and accessories'],
            ['name' => 'Books', 'description' => 'Books and educational materials']
        ];
        
        foreach ($categories as $cat) {
            $conn->query("INSERT INTO categories (name, description, slug, is_active) 
                        VALUES ('" . $conn->real_escape_string($cat['name']) . "', 
                                '" . $conn->real_escape_string($cat['description']) . "',
                                '" . strtolower(str_replace(' ', '-', $cat['name'])) . "', 1)");
        }
        
        // 3. Insert Sample Products
        $products = [
            ['name' => 'Wireless Headphones', 'category_id' => 1, 'price' => 79.99, 'discount_price' => 59.99, 'quantity' => 50, 'description' => 'High-quality wireless headphones with noise cancellation'],
            ['name' => 'Smart Watch', 'category_id' => 1, 'price' => 199.99, 'discount_price' => 149.99, 'quantity' => 30, 'description' => 'Feature-rich smartwatch with fitness tracking'],
            ['name' => 'Designer T-Shirt', 'category_id' => 2, 'price' => 49.99, 'discount_price' => null, 'quantity' => 100, 'description' => 'Premium cotton designer t-shirt'],
            ['name' => 'Comfortable Jeans', 'category_id' => 2, 'price' => 89.99, 'discount_price' => 69.99, 'quantity' => 80, 'description' => 'Classic denim jeans with perfect fit'],
            ['name' => 'Office Chair', 'category_id' => 3, 'price' => 299.99, 'discount_price' => 249.99, 'quantity' => 25, 'description' => 'Ergonomic office chair for maximum comfort'],
            ['name' => 'LED Desk Lamp', 'category_id' => 3, 'price' => 39.99, 'discount_price' => null, 'quantity' => 100, 'description' => 'Energy-efficient LED desk lamp'],
            ['name' => 'Yoga Mat', 'category_id' => 4, 'price' => 29.99, 'discount_price' => 19.99, 'quantity' => 60, 'description' => 'Non-slip yoga mat for exercise'],
            ['name' => 'Running Shoes', 'category_id' => 4, 'price' => 129.99, 'discount_price' => 99.99, 'quantity' => 45, 'description' => 'Professional running shoes with cushioning']
        ];
        
        foreach ($products as $prod) {
            $discount = $prod['discount_price'] ? ", discount_price = " . $prod['discount_price'] : "";
            $conn->query("INSERT INTO products (name, category_id, price, quantity, description, image, is_active) 
                        VALUES ('" . $conn->real_escape_string($prod['name']) . "',
                                " . $prod['category_id'] . ",
                                " . $prod['price'] . ",
                                " . $prod['quantity'] . ",
                                '" . $conn->real_escape_string($prod['description']) . "',
                                'default.jpg', 1)");
            
            if ($prod['discount_price']) {
                $product_id = $conn->insert_id;
                $conn->query("UPDATE products SET discount_price = " . $prod['discount_price'] . " WHERE id = " . $product_id);
            }
        }
        
        $message = 'Setup completed successfully! 
                   <br><br>
                   <strong>Admin Credentials:</strong><br>
                   Email: admin@example.com<br>
                   Password: admin123<br><br>
                   Go to <a href="index.php">Home</a> or <a href="admin/">Admin Panel</a>';
        $type = 'success';
        
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
        $type = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Shop Setup</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="background: linear-gradient(135deg, #FF6B6B, #4ECDC4); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: white; border-radius: 10px; padding: 40px; max-width: 500px; width: 100%; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
        <div style="text-align: center; margin-bottom: 30px;">
            <i class="fas fa-gear" style="font-size: 50px; color: var(--primary-color); margin-bottom: 20px;"></i>
            <h1 style="color: var(--dark-color); margin-bottom: 10px;">E-Shop Setup</h1>
            <p style="color: var(--gray);">Initialize your e-commerce store with sample data</p>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $type; ?>" style="margin-bottom: 30px;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!$message || $type === 'danger'): ?>
            <form method="POST" action="">
                <div style="background-color: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
                    <h3 style="margin-bottom: 15px;">This will create:</h3>
                    <ul style="color: var(--gray); margin-left: 20px;">
                        <li>Admin user account</li>
                        <li>5 product categories</li>
                        <li>8 sample products</li>
                    </ul>
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: flex; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="confirm" required>
                        <span>I understand this will add sample data to my database</span>
                    </label>
                </div>
                
                <button type="submit" class="btn" style="width: 100%; text-align: center; padding: 15px;">
                    Run Setup
                </button>
            </form>
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--light-color);">
            <p style="color: var(--gray); font-size: 14px; margin-bottom: 10px;">Need help?</p>
            <p style="color: var(--gray); font-size: 13px;">
                See the <a href="README.md" style="color: var(--primary-color); text-decoration: none;">README.md</a> for installation instructions
            </p>
        </div>
    </div>
</body>
</html>
