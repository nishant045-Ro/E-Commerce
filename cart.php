<?php
require_once 'backend/includes/config.php';
require_once 'backend/includes/helpers.php';
require_once 'backend/api/classes.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$cartItems = $cart->getItems($user_id);
$total = 0;
foreach ($cartItems as $item) {
    $total += ($item['price'] * $item['quantity']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - E-Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/light-blue.css">
    <style>
        /* Walmart-Style Cart */
        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section-title {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 40px;
            color: var(--dark-color);
            position: relative;
            padding-bottom: 15px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            width: 60px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 3px;
        }

        .cart-container {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 30px;
            animation: slideInUp 0.6s ease-out;
        }

        .cart-items {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 120px 1fr 120px 150px 80px;
            gap: 20px;
            align-items: center;
            padding: 20px;
            background: white;
            border: 1px solid var(--light-color);
            border-radius: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .cart-item:hover {
            box-shadow: 0 8px 25px rgba(102, 51, 153, 0.1);
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }

        .cart-item-image {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 6px;
            background: var(--light-color);
        }

        .cart-item-info h3 {
            font-size: 15px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 8px;
        }

        .cart-item-info p {
            font-size: 13px;
            font-weight: 600;
            color: var(--primary-color);
        }

        .quantity-control {
            display: flex;
            border: 2px solid var(--light-color);
            border-radius: 6px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .quantity-control:hover {
            border-color: var(--primary-color);
            box-shadow: 0 0 12px rgba(102, 51, 153, 0.1);
        }

        .quantity-control button {
            background: white;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            color: var(--primary-color);
            font-weight: bold;
            transition: all 0.2s ease;
        }

        .quantity-control button:hover {
            background: rgba(102, 51, 153, 0.05);
        }

        .quantity-control input {
            width: 50px;
            text-align: center;
            border: none;
            font-weight: 700;
            font-size: 14px;
        }

        .cart-item > div:nth-child(4) {
            text-align: right;
        }

        .cart-item > div:nth-child(4) > div:first-child {
            font-size: 16px;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 8px;
        }

        .remove-from-cart {
            background: none;
            border: none;
            color: #e74c3c;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .remove-from-cart:hover {
            color: #c0392b;
            transform: scale(1.1);
        }

        .cart-item > div:nth-child(5) {
            text-align: center;
        }

        .cart-summary {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            padding: 30px;
            border-radius: 12px;
            border-left: 4px solid var(--primary-color);
            height: fit-content;
            position: sticky;
            top: 20px;
            box-shadow: 0 8px 30px rgba(102, 51, 153, 0.1);
        }

        .cart-summary h3 {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 25px;
            color: var(--dark-color);
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(102, 51, 153, 0.1);
            font-size: 14px;
            color: var(--dark-color);
        }

        .summary-item:last-of-type {
            border-bottom: none;
            padding-top: 15px;
            padding-bottom: 20px;
            font-size: 18px;
            font-weight: 800;
            color: var(--primary-color);
        }

        .summary-item span:first-child {
            font-weight: 600;
        }

        .summary-item span:last-child {
            font-weight: 700;
        }

        .cart-summary .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 14px;
            margin-top: 20px;
            box-shadow: 0 8px 25px rgba(102, 51, 153, 0.3);
        }

        .cart-summary .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 51, 153, 0.4);
        }

        .cart-summary > a:last-child {
            display: block;
            text-align: center;
            margin-top: 12px;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .cart-summary > a:last-child:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }

        .empty-cart {
            text-align: center;
            padding: 80px 40px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            border-radius: 12px;
        }

        .empty-cart i {
            font-size: 100px;
            color: rgba(102, 51, 153, 0.2);
            margin-bottom: 20px;
        }

        .empty-cart h3 {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 10px;
        }

        .empty-cart p {
            color: var(--gray);
            margin-bottom: 30px;
            font-size: 15px;
        }

        @media (max-width: 768px) {
            .cart-container {
                grid-template-columns: 1fr;
            }

            .cart-item {
                grid-template-columns: 100px 1fr;
                gap: 15px;
            }

            .cart-item > div:nth-child(3),
            .cart-item > div:nth-child(4),
            .cart-item > div:nth-child(5) {
                grid-column: 2;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .cart-summary {
                position: static;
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
                <li><a href="backend/api/logout.php">Logout</a></li>
            </ul>
        </div>
    </header>

    <!-- CART SECTION -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">🛒 Shopping Cart</h2>
            
            <?php if (empty($cartItems)): ?>
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>Your cart is empty</h3>
                    <p>Add some products to get started</p>
                    <a href="products.php" class="btn" style="display: inline-block; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; padding: 12px 30px; border-radius: 6px; text-decoration: none; font-weight: 700;">Continue Shopping</a>
                </div>
            <?php else: ?>
                <div class="cart-container">
                    <!-- CART ITEMS -->
                    <div class="cart-items">
                        <?php foreach ($cartItems as $item): 
                            $colors = ['667eea', '764ba2', 'FF6B6B', '28a745', 'FFA500', '17a2b8'];
                            $color = $colors[$item['product_id'] % count($colors)];
                        ?>
                            <div class="cart-item">
                                <img src="assets/images/placeholder.php?w=120&h=120&text=<?php echo urlencode(substr($item['name'], 0, 12)); ?>&color=<?php echo $color; ?>&icon=box" 
                                     alt="<?php echo htmlspecialchars($item['name']); ?>" class="cart-item-image">
                                
                                <div class="cart-item-info">
                                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <p><?php echo formatCurrency($item['price']); ?> each</p>
                                </div>
                                
                                <div class="quantity-control">
                                    <button type="button" class="decrease" onclick="updateQuantity(this, 'decrease')">-</button>
                                    <input type="number" class="qty-input" 
                                           data-product-id="<?php echo $item['product_id']; ?>" 
                                           value="<?php echo $item['quantity']; ?>" min="1">
                                    <button type="button" class="increase" onclick="updateQuantity(this, 'increase')">+</button>
                                </div>
                                
                                <div>
                                    <div style="font-weight: 600; color: var(--primary-color);">
                                        <?php echo formatCurrency($item['price'] * $item['quantity']); ?>
                                    </div>
                                    <button class="remove-from-cart" data-product-id="<?php echo $item['product_id']; ?>" 
                                            style="background: none; border: none; color: var(--danger); cursor: pointer; margin-top: 10px;">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- CART SUMMARY -->
                    <div class="cart-summary">
                        <h3 style="margin-bottom: 20px;">Order Summary</h3>
                        
                        <div class="summary-item">
                            <span>Subtotal:</span>
                            <span><?php echo formatCurrency($total); ?></span>
                        </div>
                        
                        <div class="summary-item">
                            <span>Shipping:</span>
                            <span>Free</span>
                        </div>
                        
                        <div class="summary-item">
                            <span>Tax:</span>
                            <span><?php echo formatCurrency($total * 0.1); ?></span>
                        </div>
                        
                        <div class="summary-item">
                            <span>Total:</span>
                            <span><?php echo formatCurrency($total * 1.1); ?></span>
                        </div>
                        
                        <a href="checkout.php" class="btn" style="width: 100%; text-align: center; margin-top: 20px;">
                            Proceed to Checkout
                        </a>
                        
                        <a href="products.php" style="display: block; text-align: center; margin-top: 10px; color: var(--primary-color); text-decoration: none;">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            <?php endif; ?>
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
        function updateQuantity(btn, action) {
            const input = btn.closest('.quantity-control').querySelector('input');
            let value = parseInt(input.value);
            
            if (action === 'decrease' && value > 1) {
                input.value = value - 1;
            } else if (action === 'increase') {
                input.value = value + 1;
            }
            
            updateCartItemQuantity(input);
        }
        
        function updateCartItemQuantity(input) {
            const productId = input.getAttribute('data-product-id');
            const quantity = input.value;
            
            fetch('backend/api/cart.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=update&product_id=${productId}&quantity=${quantity}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
    </script>
</body>
</html>
