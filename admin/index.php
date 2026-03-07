<?php
require_once '../backend/includes/config.php';
require_once '../backend/includes/helpers.php';
require_once '../backend/includes/auth.php';
require_once '../backend/api/classes.php';

requireAdmin();

// Get dashboard statistics
$totalProducts = $db->getRow("SELECT COUNT(*) as count FROM products")['count'];
$totalOrders = $db->getRow("SELECT COUNT(*) as count FROM orders")['count'];
$totalUsers = $db->getRow("SELECT COUNT(*) as count FROM users")['count'];
$totalRevenue = $db->getRow("SELECT SUM(final_price) as total FROM orders WHERE status = 'delivered'")['total'] ?? 0;

// Get recent orders
$recentOrders = $db->getRows("SELECT o.*, u.username FROM orders o 
                             JOIN users u ON o.user_id = u.id 
                             ORDER BY o.created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - E-Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/light-blue.css">
    <style>
        .admin-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }
        
        .admin-sidebar {
            background-color: var(--primary-color);
            color: white;
            padding: 20px;
            position: sticky;
            top: 0;
            max-height: 100vh;
            overflow-y: auto;
        }
        
        .admin-sidebar h2 {
            color: white;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid rgba(255,255,255,0.2);
        }
        
        .admin-sidebar nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
        }
        
        .admin-sidebar a:hover,
        .admin-sidebar a.active {
            background-color: var(--secondary-color);
            color: white;
        }
        
        .admin-sidebar hr {
            border: none;
            border-top: 1px solid rgba(255,255,255,0.2);
            margin: 20px 0;
        }
        
        .admin-content {
            padding: 30px;
            background-color: var(--light-bg);
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--border-color);
        }
        
        .admin-header h1 {
            color: var(--primary-color);
            font-size: 32px;
            font-weight: 800;
            margin: 0;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background-color: var(--card-bg);
            padding: 25px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 10px rgba(0, 61, 130, 0.08);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--secondary-color);
            box-shadow: 0 8px 20px rgba(0, 99, 216, 0.12);
        }
        
        .stat-card .icon {
            font-size: 36px;
            color: var(--secondary-color);
            margin-bottom: 12px;
        }
        
        .stat-card .label {
            color: var(--text-secondary);
            font-size: 13px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-card .value {
            font-size: 28px;
            font-weight: 800;
            color: var(--primary-color);
        }
        
        .recent-orders {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 61, 130, 0.08);
        }
        
        .recent-orders h2 {
            color: var(--primary-color);
            margin-bottom: 20px;
            font-weight: 700;
        }
        
        .orders-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .orders-table th {
            background-color: #E3F2FD;
            padding: 12px;
            text-align: left;
            font-weight: 700;
            color: var(--primary-color);
            border-bottom: 2px solid var(--border-color);
        }
        
        .orders-table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 12px;
        }
    </style>
        
        .orders-table {
            background-color: var(--white);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .orders-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .orders-table th {
            background-color: var(--light-color);
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid var(--light-color);
        }
        
        .orders-table td {
            padding: 15px;
            border-bottom: 1px solid var(--light-color);
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-processing {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .status-shipped {
            background-color: #cfe2ff;
            color: #084298;
        }
        
        .status-delivered {
            background-color: #d4edda;
            color: #155724;
        }
        
        @media (max-width: 768px) {
            .admin-container {
                grid-template-columns: 1fr;
            }
            
            .admin-sidebar {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- SIDEBAR -->
        <aside class="admin-sidebar">
            <div style="margin-bottom: 30px;">
                <h2 style="font-size: 24px; margin-bottom: 10px;">
                    <i class="fas fa-admin"></i> E-Shop Admin
                </h2>
                <p style="color: var(--gray); font-size: 12px;">Logged in as: <?php echo $_SESSION['username']; ?></p>
            </div>
            
            <nav>
                <a href="index.php" class="active">
                    <i class="fas fa-dashboard"></i> Dashboard
                </a>
                <a href="products.php">
                    <i class="fas fa-boxes"></i> Products
                </a>
                <a href="categories.php">
                    <i class="fas fa-tags"></i> Categories
                </a>
                <a href="orders.php">
                    <i class="fas fa-shopping-cart"></i> Orders
                </a>
                <a href="users.php">
                    <i class="fas fa-users"></i> Users
                </a>
                <a href="settings.php">
                    <i class="fas fa-cog"></i> Settings
                </a>
                <hr style="border: none; border-top: 1px solid rgba(255,255,255,0.1); margin: 20px 0;">
                <a href="../backend/api/logout.php">
                    <i class="fas fa-logout"></i> Logout
                </a>
            </nav>
        </aside>
        
        <!-- CONTENT -->
        <div class="admin-content">
            <div class="admin-header">
                <h1>Dashboard</h1>
                <input type="text" placeholder="Search..." style="padding: 10px 15px; border: 1px solid var(--light-color); border-radius: 5px; width: 250px;">
            </div>
            
            <!-- STATS -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon" style="color: var(--primary-color);">
                        <i class="fas fa-products"></i>
                    </div>
                    <div class="label">Total Products</div>
                    <div class="value"><?php echo $totalProducts; ?></div>
                </div>
                
                <div class="stat-card">
                    <div class="icon" style="color: var(--secondary-color);">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="label">Total Orders</div>
                    <div class="value"><?php echo $totalOrders; ?></div>
                </div>
                
                <div class="stat-card">
                    <div class="icon" style="color: var(--success);">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="label">Total Users</div>
                    <div class="value"><?php echo $totalUsers; ?></div>
                </div>
                
                <div class="stat-card">
                    <div class="icon" style="color: var(--warning);">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="label">Total Revenue</div>
                    <div class="value"><?php echo formatCurrency($totalRevenue); ?></div>
                </div>
            </div>
            
            <!-- RECENT ORDERS -->
            <h2 style="margin-bottom: 20px;">Recent Orders</h2>
            <div class="orders-table">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                <td><?php echo htmlspecialchars($order['username']); ?></td>
                                <td><?php echo formatCurrency($order['final_price']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $order['status']; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-small" style="font-size: 12px;">
                                        View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
