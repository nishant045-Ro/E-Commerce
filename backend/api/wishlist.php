<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/classes.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    apiResponse(false, 'Please login first');
}

$action = $_POST['action'] ?? '';
$user_id = $_SESSION['user_id'];

switch ($action) {
    case 'toggle':
        $product_id = $_POST['product_id'] ?? 0;
        
        if (!$product_id) {
            apiResponse(false, 'Invalid product');
        }
        
        // Check if already in wishlist
        $check = $db->getRow("SELECT id FROM wishlist WHERE user_id = " . intval($user_id) . " AND product_id = " . intval($product_id));
        
        if ($check) {
            // Remove from wishlist
            $db->query("DELETE FROM wishlist WHERE user_id = " . intval($user_id) . " AND product_id = " . intval($product_id));
            apiResponse(true, 'Removed from wishlist', ['added' => false]);
        } else {
            // Add to wishlist
            $sql = "INSERT INTO wishlist (user_id, product_id) VALUES (" . intval($user_id) . ", " . intval($product_id) . ")";
            if ($db->query($sql)) {
                apiResponse(true, 'Added to wishlist', ['added' => true]);
            } else {
                apiResponse(false, 'Failed to add to wishlist');
            }
        }
        break;
    
    case 'get':
        $items = $db->getRows("SELECT p.* FROM products p 
                              JOIN wishlist w ON p.id = w.product_id 
                              WHERE w.user_id = " . intval($user_id));
        apiResponse(true, '', ['items' => $items]);
        break;
    
    default:
        apiResponse(false, 'Invalid action');
}
?>
