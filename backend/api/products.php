<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/classes.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'review':
        if (!isLoggedIn()) {
            apiResponse(false, 'Please login to leave a review');
        }
        
        $product_id = $_POST['product_id'] ?? 0;
        $rating = $_POST['rating'] ?? 0;
        $comment = $_POST['comment'] ?? '';
        
        if ($rating < 1 || $rating > 5) {
            apiResponse(false, 'Invalid rating');
        }
        
        // Add review using global products object
        if ($products->addReview($product_id, $_SESSION['user_id'], $rating, $comment)) {
            apiResponse(true, 'Review submitted successfully');
        } else {
            apiResponse(false, 'Failed to submit review');
        }
        break;
    
    default:
        apiResponse(false, 'Invalid action');
}
?>
