<?php
require_once 'backend/includes/config.php';
require_once 'backend/includes/helpers.php';
require_once 'backend/api/classes.php';

$product_id = $_GET['id'] ?? 0;
$product = $products->getById($product_id);

if (!$product) {
    header('Location: products.php');
    exit;
}

$reviews = $products->getReviews($product_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - E-Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/light-blue.css">
    <style>
        /* Walmart-Style Animations */
        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        .product-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-bottom: 60px;
            animation: slideInUp 0.6s ease-out;
        }
        
        .product-gallery {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .main-image {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 12px;
            background-color: var(--light-color);
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            transition: all 0.4s ease;
            cursor: zoom-in;
        }
        
        .main-image:hover {
            transform: scale(1.02);
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }
        
        .gallery-thumbs {
            display: flex;
            gap: 10px;
        }
        
        .gallery-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .gallery-image:hover,
        .gallery-image.active {
            border-color: var(--primary-color);
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(102, 51, 153, 0.3);
        }
        
        .product-details {
            padding-top: 20px;
        }
        
        .product-details h1 {
            font-size: 36px;
            margin-bottom: 15px;
            color: var(--dark-color);
            font-weight: 800;
            line-height: 1.3;
        }
        
        .category-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 8px 18px;
            border-radius: 25px;
            font-size: 12px;
            margin-bottom: 15px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(102, 51, 153, 0.2);
        }
        
        .product-meta {
            display: flex;
            gap: 40px;
            margin-bottom: 25px;
            padding-bottom: 25px;
            border-bottom: 2px solid var(--light-color);
            flex-wrap: wrap;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .meta-item .label {
            color: var(--gray);
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .meta-item .value {
            font-weight: 700;
            color: var(--dark-color);
            font-size: 15px;
        }
        
        .meta-item .value i {
            color: #ffc107;
            margin-right: 3px;
        }
        
        .price-section {
            margin-bottom: 35px;
            padding: 20px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.08) 100%);
            border-radius: 12px;
            border-left: 4px solid var(--primary-color);
        }
        
        .price-section .price {
            font-size: 42px;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 8px;
            display: block;
        }
        
        .price-section .original-price {
            font-size: 18px;
            color: var(--gray);
            text-decoration: line-through;
            margin-right: 10px;
            display: inline-block;
        }
        
        .price-section .savings {
            display: inline-block;
            font-size: 14px;
            color: #28a745;
            font-weight: 700;
            background: rgba(40, 167, 69, 0.1);
            padding: 4px 10px;
            border-radius: 4px;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 35px;
        }
        
        .quantity-selector label {
            font-weight: 700;
            color: var(--dark-color);
            font-size: 15px;
        }
        
        .quantity-selector .quantity-control {
            display: flex;
            border: 2px solid var(--light-color);
            border-radius: 6px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .quantity-selector .quantity-control:hover {
            border-color: var(--primary-color);
            box-shadow: 0 0 15px rgba(102, 51, 153, 0.1);
        }
        
        .quantity-selector .quantity-control button {
            background: white;
            border: none;
            padding: 10px 16px;
            cursor: pointer;
            color: var(--primary-color);
            font-weight: bold;
            font-size: 16px;
            transition: all 0.2s ease;
        }
        
        .quantity-selector .quantity-control button:hover {
            background: rgba(102, 51, 153, 0.05);
        }
        
        .quantity-selector .quantity-control input {
            width: 60px;
            text-align: center;
            border: none;
            padding: 10px;
            font-weight: 600;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .action-buttons .btn {
            flex: 1;
            padding: 16px;
            font-size: 15px;
            font-weight: 700;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .action-buttons .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 0 8px 25px rgba(102, 51, 153, 0.3);
        }
        
        .action-buttons .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 51, 153, 0.4);
        }
        
        .action-buttons .btn-secondary {
            background: white;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }
        
        .action-buttons .btn-secondary:hover {
            background: rgba(102, 51, 153, 0.05);
            transform: translateY(-3px);
        }
        
        .description-section {
            margin-bottom: 35px;
            padding: 25px;
            background: var(--light-color);
            border-radius: 10px;
        }
        
        .description-section h3 {
            font-size: 18px;
            margin-bottom: 15px;
            color: var(--dark-color);
            font-weight: 700;
        }
        
        .description-section p {
            color: var(--gray);
            line-height: 1.8;
            font-size: 15px;
        }
        
        .reviews-section {
            margin-top: 80px;
            border-top: 2px solid var(--light-color);
            padding-top: 40px;
        }
        
        .reviews-section h2 {
            font-size: 28px;
            margin-bottom: 30px;
            font-weight: 800;
            color: var(--dark-color);
        }
        
        .review-item {
            border-left: 4px solid var(--light-color);
            padding: 20px 25px;
            margin-bottom: 20px;
            background: var(--light-color);
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .review-item:hover {
            border-left-color: var(--primary-color);
            box-shadow: 0 4px 15px rgba(102, 51, 153, 0.1);
        }
        
        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }
        
        .review-author {
            font-weight: 700;
            color: var(--dark-color);
            font-size: 15px;
        }
        
        .review-rating {
            color: #ffc107;
            letter-spacing: 2px;
        }
        
        .review-item p {
            color: var(--gray);
            line-height: 1.7;
            margin-top: 10px;
        }
        
        @media (max-width: 768px) {
            .product-detail {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .main-image {
                height: 350px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .product-details h1 {
                font-size: 28px;
            }
            
            .price-section .price {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header>
        <div class="navbar">
            <a href="index.php" class="logo">
                <i class="fas fa-shopping-bag"></i> E-Shop
            </a>
            
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li class="nav-icon cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-badge">0</span>
                </li>
            </ul>
        </div>
    </header>

    <!-- BREADCRUMB -->
    <div class="container" style="margin: 30px auto; padding: 0 20px;">
        <a href="index.php" style="color: var(--primary-color); text-decoration: none;">Home</a> / 
        <a href="products.php" style="color: var(--primary-color); text-decoration: none;">Products</a> / 
        <span style="color: var(--gray);"><?php echo htmlspecialchars($product['name']); ?></span>
    </div>

    <!-- PRODUCT DETAIL -->
    <section class="section">
        <div class="container">
            <div class="product-detail">
                <!-- IMAGE GALLERY -->
                <div class="product-gallery">
                    <img src="assets/images/placeholder.php?w=500&h=500&text=<?php echo urlencode($product['name']); ?>&color=667eea&icon=box" alt="<?php echo htmlspecialchars($product['name']); ?>" class="main-image">
                    <div class="gallery-thumbs">
                        <img src="assets/images/placeholder.php?w=100&h=100&text=<?php echo urlencode($product['name']); ?>&color=667eea&icon=box" alt="Angle 1" class="gallery-image active" onclick="document.querySelector('.main-image').src = this.src;">
                        <img src="assets/images/placeholder.php?w=100&h=100&text=Side View&color=764ba2&icon=box" alt="Angle 2" class="gallery-image" onclick="document.querySelector('.main-image').src = this.src;">
                        <img src="assets/images/placeholder.php?w=100&h=100&text=Detail&color=FF6B6B&icon=box" alt="Detail" class="gallery-image" onclick="document.querySelector('.main-image').src = this.src;">
                        <img src="assets/images/placeholder.php?w=100&h=100&text=Package&color=28a745&icon=box" alt="Package" class="gallery-image" onclick="document.querySelector('.main-image').src = this.src;">
                    </div>
                </div>
                
                <!-- PRODUCT INFO -->
                <div class="product-details">
                    <span class="category-badge"><?php echo htmlspecialchars($product['category_name']); ?></span>
                    
                    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                    
                    <div class="product-meta">
                        <div class="meta-item">
                            <span class="label">Rating:</span>
                            <span class="value">
                                <?php 
                                    $rating = round($product['rating']);
                                    for ($i = 0; $i < $rating; $i++) {
                                        echo '<i class="fas fa-star"></i>';
                                    }
                                ?>
                                (<?php echo $product['reviews_count']; ?> reviews)
                            </span>
                        </div>
                        <div class="meta-item">
                            <span class="label">Stock:</span>
                            <span class="value" style="color: <?php echo $product['quantity'] > 0 ? 'var(--success)' : 'var(--danger)'; ?>;">
                                <?php echo $product['quantity'] > 0 ? 'In Stock' : 'Out of Stock'; ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="price-section">
                        <div class="price"><?php echo formatCurrency($product['discount_price'] ?? $product['price']); ?></div>
                        <?php if ($product['discount_price']): 
                            $discount = round(((($product['price'] - $product['discount_price']) / $product['price']) * 100));
                        ?>
                            <div>
                                <span class="original-price">Was <?php echo formatCurrency($product['price']); ?></span>
                                <span class="savings">Save <?php echo $discount; ?>%</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="description-section">
                        <h3>Description</h3>
                        <p><?php echo htmlspecialchars($product['description']); ?></p>
                    </div>
                    
                    <?php if ($product['quantity'] > 0): ?>
                        <div class="quantity-selector">
                            <label>Quantity:</label>
                            <div class="quantity-control">
                                <button type="button" onclick="decreaseQty()">-</button>
                                <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['quantity']; ?>">
                                <button type="button" onclick="increaseQty()">+</button>
                            </div>
                        </div>
                        
                        <div class="action-buttons">
                            <button class="btn btn-primary" onclick="addToCartPage(<?php echo $product['id']; ?>)">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                            <button class="btn btn-secondary" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                                <i class="far fa-heart"></i> Wishlist
                            </button>
                        </div>
                    <?php else: ?>
                        <div style="padding: 20px; background-color: #fff3cd; border-radius: 5px;">
                            <p style="color: #856404;">This product is currently out of stock.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- REVIEWS SECTION -->
            <div class="reviews-section">
                <h2 class="section-title">Customer Reviews</h2>
                
                <?php if (empty($reviews)): ?>
                    <p style="text-align: center; color: var(--gray);">No reviews yet. Be the first to review this product!</p>
                <?php else: ?>
                    <?php foreach ($reviews as $review): ?>
                        <div class="review-item">
                            <div class="review-header">
                                <div>
                                    <div class="review-author"><?php echo htmlspecialchars($review['username']); ?></div>
                                    <div class="review-rating">
                                        <?php 
                                            for ($i = 0; $i < $review['rating']; $i++) {
                                                echo '<i class="fas fa-star"></i>';
                                            }
                                        ?>
                                    </div>
                                </div>
                                <small style="color: var(--gray);">
                                    <?php echo date('M d, Y', strtotime($review['created_at'])); ?>
                                </small>
                            </div>
                            <p><?php echo htmlspecialchars($review['comment']); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <?php if (isLoggedIn()): ?>
                    <div style="margin-top: 40px; padding: 30px; background-color: var(--light-color); border-radius: 10px;">
                        <h3>Leave a Review</h3>
                        <form id="review-form" method="POST" action="backend/api/products.php">
                            <input type="hidden" name="action" value="review">
                            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                            
                            <div class="form-group">
                                <label>Rating</label>
                                <div style="display: flex; gap: 10px; margin-bottom: 20px;">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <label style="cursor: pointer;">
                                            <input type="radio" name="rating" value="<?php echo $i; ?>" required>
                                            <i class="fas fa-star" style="color: var(--warning); font-size: 20px;"></i>
                                        </label>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Your Review</label>
                                <textarea name="comment" required style="width: 100%; min-height: 100px; padding: 10px;"></textarea>
                            </div>
                            
                            <button type="submit" class="btn">Submit Review</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-bottom">
            <p>&copy; 2026 E-Shop. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script>
        function decreaseQty() {
            const input = document.getElementById('quantity');
            if (input.value > 1) input.value--;
        }
        
        function increaseQty() {
            const input = document.getElementById('quantity');
            if (input.value < <?php echo $product['quantity']; ?>) input.value++;
        }
        
        function addToCartPage(productId) {
            const quantity = document.getElementById('quantity').value;
            ecommerce.addToCart(productId, quantity);
        }
        
        function addToWishlist(productId) {
            ecommerce.toggleWishlist(productId);
        }
    </script>
</body>
</html>
