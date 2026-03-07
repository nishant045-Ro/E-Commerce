<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/classes.php';

// Check if user is logged in
if (!isLoggedIn()) {
    apiResponse(false, 'Please login first');
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$user_id = $_SESSION['user_id'];

switch ($action) {
    case 'add':
        $product_id = $_POST['product_id'] ?? 0;
        $quantity = $_POST['quantity'] ?? 1;
        
        if (!$product_id) {
            apiResponse(false, 'Invalid product');
        }
        
        // Check product exists and has stock
        $product = $products->getById($product_id);
        if (!$product) {
            apiResponse(false, 'Product not found');
        }
        
        if ($product['quantity'] < $quantity) {
            apiResponse(false, 'Insufficient stock');
        }
        
        if ($cart->addItem($user_id, $product_id, $quantity)) {
            apiResponse(true, 'Product added to cart', ['cart_count' => getCartCount()]);
        } else {
            apiResponse(false, 'Failed to add item');
        }
        break;
    
    case 'remove':
        $product_id = $_POST['product_id'] ?? 0;
        
        if (!$product_id) {
            apiResponse(false, 'Invalid product');
        }
        
        if ($cart->removeItem($user_id, $product_id)) {
            apiResponse(true, 'Item removed', ['cart_count' => getCartCount()]);
        } else {
            apiResponse(false, 'Failed to remove item');
        }
        break;
    
    case 'update':
        $product_id = $_POST['product_id'] ?? 0;
        $quantity = $_POST['quantity'] ?? 1;
        
        if (!$product_id || $quantity < 1) {
            apiResponse(false, 'Invalid request');
        }
        
        if ($cart->updateQuantity($user_id, $product_id, $quantity)) {
            apiResponse(true, 'Quantity updated');
        } else {
            apiResponse(false, 'Failed to update');
        }
        break;
    
    case 'count':
        $items = $cart->getItems($user_id);
        $count = count($items);
        apiResponse(true, '', ['count' => $count]);
        break;
    
    case 'clear':
        if ($cart->clearCart($user_id)) {
            apiResponse(true, 'Cart cleared');
        } else {
            apiResponse(false, 'Failed to clear cart');
        }
        break;
    
    default:
        apiResponse(false, 'Invalid action');
}

function getCartCount() {
    global $cart, $user_id;
    $items = $cart->getItems($user_id);
    $count = 0;
    foreach ($items as $item) {
        $count += $item['quantity'];
    }
    return $count;
}
?>
