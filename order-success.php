<?php
require_once 'backend/includes/config.php';
require_once 'backend/includes/helpers.php';
require_once 'backend/includes/auth.php';
require_once 'backend/api/classes.php';

requireLogin();

$order_id = $_GET['order_id'] ?? 0;
$order = $orders->getOrder($order_id);
$orderItems = $orders->getItems($order_id);

if (!$order || $order['user_id'] != $_SESSION['user_id']) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed - E-Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/light-blue.css">
    <style>
        /* Walmart-Style Order Success */
        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        @keyframes confetti {
            from { opacity: 1; transform: translateY(-400px) rotate(0deg); }
            to { opacity: 0; transform: translateY(400px) rotate(360deg); }
        }

        .success-container {
            max-width: 700px;
            margin: 0 auto;
            animation: slideInUp 0.6s ease-out;
        }

        .success-icon {
            font-size: 120px;
            color: #28a745;
            margin-bottom: 20px;
            animation: bounce 0.6s ease-out;
        }

        .success-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .success-header h1 {
            font-size: 36px;
            font-weight: 800;
            color: var(--dark-color);
            margin-bottom: 10px;
        }

        .success-header p {
            font-size: 16px;
            color: var(--gray);
            margin-bottom: 5px;
        }

        .order-details {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            border-left: 4px solid var(--primary-color);
        }

        .order-details h3 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 25px;
            color: var(--dark-color);
        }

        .order-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .detail-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid var(--light-color);
            transition: all 0.3s ease;
        }

        .detail-box:hover {
            box-shadow: 0 4px 15px rgba(102, 51, 153, 0.1);
            border-color: var(--primary-color);
        }

        .detail-label {
            font-size: 12px;
            color: var(--gray);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .detail-value {
            font-size: 18px;
            font-weight: 800;
            color: var(--primary-color);
        }

        .status-badge {
            display: inline-block;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .items-table thead {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-bottom: 2px solid var(--light-color);
        }

        .items-table th {
            padding: 15px 20px;
            text-align: left;
            font-weight: 700;
            color: var(--dark-color);
            font-size: 14px;
        }

        .items-table td {
            padding: 15px 20px;
            border-bottom: 1px solid var(--light-color);
            color: var(--dark-color);
            font-size: 14px;
        }

        .items-table tr:last-child td {
            border-bottom: none;
        }

        .items-table tbody tr:hover {
            background: rgba(102, 126, 234, 0.03);
        }

        .actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .actions .btn {
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 700;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 13px;
        }

        .actions .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 0 8px 25px rgba(102, 51, 153, 0.3);
        }

        .actions .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 51, 153, 0.4);
        }

        .actions .btn-secondary {
            background: white;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .actions .btn-secondary:hover {
            background: rgba(102, 51, 153, 0.05);
            transform: translateY(-3px);
        }

        .next-steps {
            background: #f0f7ff;
            padding: 25px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
            margin-top: 30px;
        }

        .next-steps h4 {
            font-size: 16px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 15px;
        }

        .next-steps ol {
            margin: 0;
            padding-left: 20px;
            color: var(--gray);
        }

        .next-steps li {
            margin-bottom: 10px;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .order-details h3 {
                font-size: 16px;
            }

            .detail-box {
                padding: 15px;
            }

            .detail-value {
                font-size: 16px;
            }

            .success-header h1 {
                font-size: 28px;
            }

            .success-icon {
                font-size: 80px;
            }

            .items-table th,
            .items-table td {
                padding: 12px 10px;
                font-size: 13px;
            }

            .actions {
                flex-direction: column;
            }

            .actions .btn {
                width: 100%;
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

    <!-- ORDER SUCCESS -->
    <section class="section">
        <div class="container">
            <div class="success-container">
                <div class="success-header">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h1>Order Confirmed! 🎉</h1>
                    <p>Thank you for your purchase. Your order has been received and will be processed shortly.</p>
                </div>
                
                <div class="order-details">
                    <h3>Order Details</h3>
                    
                    <div class="order-grid">
                        <div class="detail-box">
                            <div class="detail-label">Order Number</div>
                            <div class="detail-value"><?php echo htmlspecialchars($order['order_number']); ?></div>
                        </div>
                        
                        <div class="detail-box">
                            <div class="detail-label">Order Date</div>
                            <div class="detail-value" style="font-size: 14px;">
                                <?php echo date('M d, Y', strtotime($order['created_at'])); ?>
                            </div>
                        </div>
                        
                        <div class="detail-box">
                            <div class="detail-label">Total Amount</div>
                            <div class="detail-value">
                                <?php echo formatCurrency($order['final_price']); ?>
                            </div>
                        </div>
                        
                        <div class="detail-box">
                            <div class="detail-label">Status</div>
                            <div style="margin-top: 5px;">
                                <span class="status-badge">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 20px; color: var(--dark-color);">Order Items</h3>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th style="text-align: center;">Qty</th>
                            <th style="text-align: right;">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orderItems as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                <td style="text-align: center;">
                                    <span style="background: var(--light-color); padding: 4px 10px; border-radius: 4px; font-weight: 700;">
                                        <?php echo $item['quantity']; ?>
                                    </span>
                                </td>
                                <td style="text-align: right; font-weight: 700; color: var(--primary-color);">
                                    <?php echo formatCurrency($item['price'] * $item['quantity']); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div class="next-steps">
                    <h4>📦 What's Next?</h4>
                    <ol>
                        <li>You'll receive an email confirmation with your order details</li>
                        <li>Your order will be prepared and shipped within 1-2 business days</li>
                        <li>You'll get a tracking number via email when your package ships</li>
                        <li>Delivery typically takes 3-5 business days</li>
                    </ol>
                </div>
                
                <div class="actions" style="margin-top: 40px;">
                    <a href="index.php" class="btn btn-primary">Continue Shopping</a>
                    <a href="backend/api/logout.php" class="btn btn-secondary">Sign Out</a>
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
