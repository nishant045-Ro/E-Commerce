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
$user = $db->getRow("SELECT * FROM users WHERE id = " . intval($user_id));
$cartItems = $cart->getItems($user_id);

if (empty($cartItems)) {
    header('Location: cart.php');
    exit;
}

$total = 0;
foreach ($cartItems as $item) {
    $total += ($item['price'] * $item['quantity']);
}

$tax = $total * 0.1;
$shipping = 0;
$finalTotal = $total + $tax + $shipping;

// Handle checkout form submission
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';
    $state = $_POST['state'] ?? '';
    $postal_code = $_POST['postal_code'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';
    
    // Validate form
    if (!$first_name || !$last_name || !$address || !$city || !$payment_method) {
        $error = 'Please fill all required fields';
    } else {
        // Create order
        $shipping_address = "$first_name $last_name, $address, $city, $state $postal_code";
        $result = $orders->create($user_id, $cartItems, $finalTotal, $shipping_address);
        
        if ($result['success']) {
            // Clear cart
            $cart->clearCart($user_id);
            
            // Update user info
            $db->query("UPDATE users SET first_name = '" . $db->escape($first_name) . "',
                                        last_name = '" . $db->escape($last_name) . "',
                                        phone = '" . $db->escape($phone) . "',
                                        address = '" . $db->escape($address) . "',
                                        city = '" . $db->escape($city) . "',
                                        state = '" . $db->escape($state) . "',
                                        postal_code = '" . $db->escape($postal_code) . "'
                        WHERE id = " . intval($user_id));
            
            header('Location: order-success.php?order_id=' . $result['order_id']);
            exit;
        } else {
            $error = 'Failed to create order. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - E-Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/light-blue.css">
    <style>
        /* Walmart-Style Checkout */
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

        .checkout-container {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 30px;
            animation: slideInUp 0.6s ease-out;
        }

        .checkout-form {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .form-section {
            padding: 30px;
            background: white;
            border: 1px solid var(--light-color);
            border-radius: 8px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .form-section:hover {
            box-shadow: 0 4px 15px rgba(102, 51, 153, 0.08);
            border-color: var(--primary-color);
        }

        .form-section h3 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 25px;
            color: var(--dark-color);
            padding-bottom: 15px;
            border-bottom: 2px solid var(--light-color);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--light-color);
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 15px rgba(102, 51, 153, 0.2);
        }

        .form-group input::placeholder {
            color: var(--gray);
        }

        .form-section:last-of-type {
            margin-bottom: 30px;
        }

        .checkout-form > .btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 15px;
            box-shadow: 0 8px 25px rgba(102, 51, 153, 0.3);
        }

        .checkout-form > .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 51, 153, 0.4);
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
            margin-bottom: 20px;
            color: var(--dark-color);
        }

        .cart-summary > div:first-of-type {
            border-bottom: 2px solid rgba(102, 51, 153, 0.1);
            padding-bottom: 20px;
            margin-bottom: 20px;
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
            font-size: 16px;
            font-weight: 800;
            color: var(--primary-color);
        }

        .summary-item span:first-child {
            font-weight: 600;
        }

        .summary-item span:last-child {
            font-weight: 700;
            text-align: right;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 6px;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        @media (max-width: 768px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }

            .form-row {
                grid-template-columns: 1fr;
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
            <a href="index.php" class="logo"><i class="fas fa-shopping-bag"></i> E-Shop</a>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="backend/api/logout.php">Logout</a></li>
            </ul>
        </div>
    </header>

    <!-- CHECKOUT SECTION -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">💳 Secure Checkout</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="checkout-container">
                <!-- CHECKOUT FORM -->
                <form method="POST" action="" class="checkout-form" data-validate>
                    <!-- Shipping Information -->
                    <div class="form-section">
                        <h3>Shipping Information</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">First Name *</label>
                                <input type="text" id="first_name" name="first_name" required 
                                       value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="last_name">Last Name *</label>
                                <input type="text" id="last_name" name="last_name" required
                                       value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required
                                   value="<?php echo htmlspecialchars($user['email']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone"
                                   value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Street Address *</label>
                            <input type="text" id="address" name="address" required
                                   value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City *</label>
                                <input type="text" id="city" name="city" required
                                       value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="state">State/Province</label>
                                <input type="text" id="state" name="state"
                                       value="<?php echo htmlspecialchars($user['state'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="postal_code">Postal Code</label>
                                <input type="text" id="postal_code" name="postal_code"
                                       value="<?php echo htmlspecialchars($user['postal_code'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment Information -->
                    <div class="form-section">
                        <h3>Payment Method</h3>
                        
                        <div class="form-group">
                            <label style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px; cursor: pointer; padding: 15px; border: 2px solid var(--light-color); border-radius: 5px;">
                                <input type="radio" name="payment_method" value="credit_card" required>
                                <i class="fas fa-credit-card"></i>
                                <span>Credit/Debit Card</span>
                            </label>
                            
                            <label style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px; cursor: pointer; padding: 15px; border: 2px solid var(--light-color); border-radius: 5px;">
                                <input type="radio" name="payment_method" value="paypal">
                                <i class="fab fa-paypal"></i>
                                <span>PayPal</span>
                            </label>
                            
                            <label style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px; cursor: pointer; padding: 15px; border: 2px solid var(--light-color); border-radius: 5px;">
                                <input type="radio" name="payment_method" value="bank_transfer">
                                <i class="fas fa-bank"></i>
                                <span>Bank Transfer</span>
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn" style="width: 100%; padding: 15px; font-size: 16px;">
                        Complete Order
                    </button>
                </form>
                
                <!-- ORDER SUMMARY -->
                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    
                    <div style="border-bottom: 1px solid var(--light-color); padding-bottom: 15px; margin-bottom: 15px; max-height: 300px; overflow-y: auto;">
                        <?php foreach ($cartItems as $item): ?>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                                <div>
                                    <div style="font-weight: 600; margin-bottom: 5px;">
                                        <?php echo htmlspecialchars($item['name']); ?>
                                    </div>
                                    <small style="color: var(--gray);">Qty: <?php echo $item['quantity']; ?></small>
                                </div>
                                <div style="font-weight: 600;">
                                    <?php echo formatCurrency($item['price'] * $item['quantity']); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="summary-item">
                        <span>Subtotal:</span>
                        <span><?php echo formatCurrency($total); ?></span>
                    </div>
                    
                    <div class="summary-item">
                        <span>Shipping:</span>
                        <span><?php echo formatCurrency($shipping); ?></span>
                    </div>
                    
                    <div class="summary-item">
                        <span>Tax (10%):</span>
                        <span><?php echo formatCurrency($tax); ?></span>
                    </div>
                    
                    <div class="summary-item">
                        <span>Total:</span>
                        <span><?php echo formatCurrency($finalTotal); ?></span>
                    </div>
                </div>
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
</body>
</html>
