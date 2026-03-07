<?php
require_once '../backend/includes/config.php';
require_once '../backend/includes/helpers.php';
require_once '../backend/includes/auth.php';
require_once '../backend/api/classes.php';

requireAdmin();

// Get all orders
$allOrders = $db->getRows("SELECT o.*, u.username, u.email FROM orders o 
                          JOIN users u ON o.user_id = u.id 
                          ORDER BY o.created_at DESC");

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? 0;
    $status = $_POST['status'] ?? '';
    
    if ($order_id && in_array($status, ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])) {
        $db->query("UPDATE orders SET status = '$status' WHERE id = " . intval($order_id));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Management - E-Shop Admin</title>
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
        
        .admin-sidebar a {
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
        
        .admin-content h1 {
            color: var(--primary-color);
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 30px;
        }
        
        .orders-table {
            background: var(--card-bg);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 61, 130, 0.08);
            overflow-x: auto;
        }
        
        .orders-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .orders-table th {
            background-color: #E3F2FD;
            padding: 15px;
            text-align: left;
            font-weight: 700;
            color: var(--primary-color);
            border-bottom: 2px solid var(--border-color);
        }
        
        .orders-table td {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 12px;
        }
        
        .status-pending { background-color: #FFF3CD; color: #856404; }
        .status-processing { background-color: #D1ECF1; color: #0C5460; }
        .status-shipped { background-color: #D4EDDA; color: #155724; }
        .status-delivered { background-color: #CCCCCC; color: #000000; }
        .status-cancelled { background-color: #F8D7DA; color: #721C24; }
    </style>
            margin-bottom: 5px;
            transition: var(--transition);
        }
        
        .admin-sidebar a.active {
            background-color: var(--primary-color);
            color: var(--white);
        }
        
        .admin-content {
            padding: 30px;
            background-color: #f8f9fa;
        }
        
        .orders-table {
            background-color: var(--white);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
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
        
        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-processing { background-color: #d1ecf1; color: #0c5460; }
        .status-shipped { background-color: #cfe2ff; color: #084298; }
        .status-delivered { background-color: #d4edda; color: #155724; }
        .status-cancelled { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- SIDEBAR -->
        <aside class="admin-sidebar">
            <div style="margin-bottom: 30px;">
                <h2 style="font-size: 22px;">E-Shop Admin</h2>
            </div>
            <nav>
                <a href="index.php"><i class="fas fa-chart-line"></i> Dashboard</a>
                <a href="products.php"><i class="fas fa-boxes"></i> Products</a>
                <a href="categories.php"><i class="fas fa-tags"></i> Categories</a>
                <a href="orders.php" class="active"><i class="fas fa-shopping-cart"></i> Orders</a>
                <a href="users.php"><i class="fas fa-users"></i> Users</a>
                <hr style="border: none; border-top: 1px solid rgba(255,255,255,0.1); margin: 20px 0;">
                <a href="../backend/api/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </aside>
        
        <!-- CONTENT -->
        <div class="admin-content">
            <h1 style="margin-bottom: 30px;">Manage Orders</h1>
            
            <div class="orders-table">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allOrders as $order): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($order['username']); ?></td>
                                <td><?php echo htmlspecialchars($order['email']); ?></td>
                                <td><?php echo formatCurrency($order['final_price']); ?></td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <select name="status" onchange="this.form.submit()" style="padding: 5px; border: 1px solid var(--light-color); border-radius: 3px;">
                                            <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                            <option value="shipped" <?php echo $order['status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                            <option value="delivered" <?php echo $order['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                            <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-small" style="padding: 6px 12px; font-size: 12px;">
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
