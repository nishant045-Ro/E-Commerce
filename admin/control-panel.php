<?php
require_once '../backend/includes/config.php';
require_once '../backend/includes/helpers.php';
require_once '../backend/includes/auth.php';
require_once '../backend/api/classes.php';

requireAdmin();

// Get system health data
$serverStatus = [
    'php_version' => phpversion(),
    'memory_limit' => ini_get('memory_limit'),
    'max_upload' => ini_get('upload_max_filesize'),
    'max_execution_time' => ini_get('max_execution_time'),
    'server_time' => date('Y-m-d H:i:s'),
    'server_os' => php_uname(),
];

// Get site analytics
$dailyVisitors = $db->getRow("SELECT COUNT(DISTINCT user_id) as count FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 1 DAY)");
$weeklyRevenue = $db->getRow("SELECT SUM(final_price) as total FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
$monthlyOrders = $db->getRow("SELECT COUNT(*) as count FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)");

$stats = [
    'total_products' => $db->getRow("SELECT COUNT(*) as count FROM products")['count'],
    'active_products' => $db->getRow("SELECT COUNT(*) as count FROM products WHERE is_active = 1")['count'],
    'total_categories' => $db->getRow("SELECT COUNT(*) as count FROM categories")['count'],
    'total_users' => $db->getRow("SELECT COUNT(*) as count FROM users")['count'],
    'admin_users' => $db->getRow("SELECT COUNT(*) as count FROM users WHERE role = 'admin'")['count'],
    'total_orders' => $db->getRow("SELECT COUNT(*) as count FROM orders")['count'],
    'pending_orders' => $db->getRow("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'")['count'],
    'total_revenue' => $db->getRow("SELECT SUM(final_price) as total FROM orders WHERE status = 'delivered'")['total'] ?? 0,
];

// Get database info
$db_info = [
    'version' => $db->getRow("SELECT VERSION() as version")['version'],
    'tables' => $db->getRows("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE()"),
];

// Check site problems
$problems = [];
if ($stats['pending_orders'] > 10) {
    $problems[] = ['type' => 'warning', 'msg' => 'High number of pending orders (' . $stats['pending_orders'] . ')'];
}
if ($stats['active_products'] < 5) {
    $problems[] = ['type' => 'error', 'msg' => 'Low product count - please add more products'];
}

// Get recent activity
$recentOrders = $db->getRows("SELECT o.id, o.status, o.final_price, u.username, o.created_at FROM orders o 
                             LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 10");
$recentUsers = $db->getRows("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Admin Control Panel - E-Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/light-blue.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .admin-wrapper {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 100vh;
        }

        /* ===== ADVANCED SIDEBAR ===== */
        .advanced-sidebar {
            background: linear-gradient(180deg, var(--primary-color) 0%, #002d62 100%);
            color: white;
            padding: 0;
            position: fixed;
            width: 280px;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 0 10px 30px rgba(0, 61, 130, 0.3);
        }

        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.15);
            text-align: center;
        }

        .sidebar-header h1 {
            font-size: 22px;
            margin-bottom: 5px;
            font-weight: 800;
        }

        .sidebar-header p {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.7);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .admin-user-info {
            padding: 15px 25px;
            background: rgba(255, 255, 255, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            font-size: 13px;
        }

        .admin-user-info small {
            color: rgba(255, 255, 255, 0.7);
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-section {
            margin-bottom: 25px;
        }

        .menu-section-title {
            padding: 10px 25px;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 25px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            cursor: pointer;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding-left: 30px;
        }

        .menu-item.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border-left-color: var(--secondary-color);
        }

        .menu-item i {
            width: 20px;
            text-align: center;
        }

        /* ===== MAIN CONTENT ===== */
        .admin-main {
            margin-left: 280px;
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 61, 130, 0.08);
        }

        .page-header h1 {
            color: var(--primary-color);
            font-size: 28px;
            margin: 0;
        }

        .header-actions {
            display: flex;
            gap: 10px;
        }

        .btn-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--light-bg);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            transition: all 0.3s ease;
            font-size: 16px;
        }

        .btn-icon:hover {
            background: var(--primary-color);
            color: white;
        }

        /* ===== ALERTS ===== */
        .alerts-section {
            margin-bottom: 30px;
        }

        .alert-box {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-left: 4px solid;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-error {
            background: #FFEBEE;
            border-left-color: #C62828;
            color: #B71C1C;
        }

        .alert-warning {
            background: #FFF3E0;
            border-left-color: #E65100;
            color: #E65100;
        }

        .alert-success {
            background: #E8F5E9;
            border-left-color: #2E7D32;
            color: #2E7D32;
        }

        .alert-info {
            background: #E3F2FD;
            border-left-color: #003D82;
            color: #003D82;
        }

        /* ===== STATUS GRID ===== */
        .status-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .status-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 61, 130, 0.08);
            border-top: 4px solid var(--secondary-color);
            transition: all 0.3s ease;
        }

        .status-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 61, 130, 0.12);
        }

        .status-card .label {
            color: var(--text-secondary);
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .status-card .value {
            color: var(--primary-color);
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .status-card .status {
            font-size: 11px;
            color: var(--text-secondary);
        }

        /* ===== PANELS ===== */
        .panel {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0, 61, 130, 0.08);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--border-color);
        }

        .panel-header h2 {
            color: var(--primary-color);
            margin: 0;
            font-weight: 700;
        }

        .panel-header .count {
            background: var(--light-bg);
            color: var(--primary-color);
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 12px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .info-table td:first-child {
            color: var(--text-secondary);
            font-weight: 600;
            width: 40%;
        }

        .info-table td:last-child {
            color: var(--primary-color);
            font-weight: 600;
        }

        /* ===== ACTIVITY TABLE ===== */
        .activity-table {
            width: 100%;
            border-collapse: collapse;
        }

        .activity-table th {
            background: var(--light-bg);
            padding: 12px;
            text-align: left;
            font-weight: 700;
            color: var(--primary-color);
            border-bottom: 2px solid var(--border-color);
        }

        .activity-table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
        }

        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 11px;
        }

        .status-pending { background: #FFF3E0; color: #E65100; }
        .status-processing { background: #E3F2FD; color: #003D82; }
        .status-shipped { background: #E8F5E9; color: #2E7D32; }
        .status-delivered { background: #F3E5F5; color: #6A1B9A; }

        /* ===== SYSTEM INFO ===== */
        .system-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .system-box {
            background: linear-gradient(135deg, #E3F2FD, #BBDEFB);
            padding: 15px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        .system-box strong {
            color: var(--primary-color);
            display: block;
            margin-bottom: 5px;
        }

        .system-box code {
            background: white;
            padding: 8px 12px;
            border-radius: 4px;
            display: block;
            margin-top: 5px;
            color: #666;
            font-size: 12px;
            word-break: break-all;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .admin-wrapper {
                grid-template-columns: 1fr;
            }

            .advanced-sidebar {
                width: 100%;
                height: auto;
                position: relative;
                display: flex;
                flex-direction: column;
            }

            .admin-main {
                margin-left: 0;
                padding: 20px;
            }

            .status-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .status-grid {
                grid-template-columns: 1fr;
            }

            .system-grid {
                grid-template-columns: 1fr;
            }

            .page-header {
                flex-direction: column;
                text-align: center;
            }

            .header-actions {
                justify-content: center;
                margin-top: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- ADVANCED SIDEBAR -->
        <aside class="advanced-sidebar">
            <div class="sidebar-header">
                <h1><i class="fas fa-shield-alt"></i> ADMIN</h1>
                <p>Control Center</p>
            </div>

            <div class="admin-user-info">
                <strong>Logged In As:</strong><br>
                <small><?php echo htmlspecialchars($_SESSION['user']['username']); ?></small><br>
                <strong style="color: white; margin-top: 8px;">Role:</strong><br>
                <small><?php echo strtoupper($_SESSION['user']['role']); ?></small>
            </div>

            <div class="sidebar-menu">
                <!-- Dashboard Section -->
                <div class="menu-section">
                    <div class="menu-section-title">Dashboard</div>
                    <a href="control-panel.php" class="menu-item active">
                        <i class="fas fa-chart-line"></i> Control Panel
                    </a>
                    <a href="analytics.php" class="menu-item">
                        <i class="fas fa-analytics"></i> Analytics
                    </a>
                </div>

                <!-- Management Section -->
                <div class="menu-section">
                    <div class="menu-section-title">Management</div>
                    <a href="products.php" class="menu-item">
                        <i class="fas fa-boxes"></i> Products
                    </a>
                    <a href="categories.php" class="menu-item">
                        <i class="fas fa-tags"></i> Categories
                    </a>
                    <a href="orders.php" class="menu-item">
                        <i class="fas fa-shopping-cart"></i> Orders
                    </a>
                    <a href="users.php" class="menu-item">
                        <i class="fas fa-users"></i> Users
                    </a>
                </div>

                <!-- Tools Section -->
                <div class="menu-section">
                    <div class="menu-section-title">Tools & Settings</div>
                    <a href="settings.php" class="menu-item">
                        <i class="fas fa-cog"></i> Settings
                    </a>
                    <a href="logs.php" class="menu-item">
                        <i class="fas fa-file-alt"></i> System Logs
                    </a>
                    <a href="backup.php" class="menu-item">
                        <i class="fas fa-database"></i> Backup
                    </a>
                    <a href="reports.php" class="menu-item">
                        <i class="fas fa-chart-bar"></i> Reports
                    </a>
                </div>

                <!-- Security Section -->
                <div class="menu-section">
                    <div class="menu-section-title">Security</div>
                    <a href="security.php" class="menu-item">
                        <i class="fas fa-lock"></i> Security
                    </a>
                    <a href="activity.php" class="menu-item">
                        <i class="fas fa-history"></i> Activity Log
                    </a>
                </div>

                <!-- Exit -->
                <div class="menu-section">
                    <a href="../backend/api/logout.php" class="menu-item" style="color: #ff6b6b;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="admin-main">
            <!-- PAGE HEADER -->
            <div class="page-header">
                <h1><i class="fas fa-tachometer-alt"></i> Advanced Control Panel</h1>
                <div class="header-actions">
                    <button class="btn-icon" title="Refresh">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                    <button class="btn-icon" title="Settings">
                        <i class="fas fa-cog"></i>
                    </button>
                </div>
            </div>

            <!-- ALERTS SECTION -->
            <?php if (!empty($problems)): ?>
                <div class="alerts-section">
                    <?php foreach ($problems as $problem): ?>
                        <div class="alert-box alert-<?php echo $problem['type']; ?>">
                            <i class="fas fa-<?php echo $problem['type'] === 'error' ? 'exclamation-circle' : 'exclamation-triangle'; ?>"></i>
                            <span><?php echo $problem['msg']; ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert-box alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span>✓ All systems operational - Site is running smoothly</span>
                </div>
            <?php endif; ?>

            <!-- STATUS GRID -->
            <div class="status-grid">
                <div class="status-card">
                    <div class="label">Total Products</div>
                    <div class="value"><?php echo $stats['total_products']; ?></div>
                    <div class="status"><span style="color: #27AE60;"><?php echo $stats['active_products']; ?></span> Active</div>
                </div>
                <div class="status-card">
                    <div class="label">Total Orders</div>
                    <div class="value"><?php echo $stats['total_orders']; ?></div>
                    <div class="status"><span style="color: #E74C3C;"><?php echo $stats['pending_orders']; ?></span> Pending</div>
                </div>
                <div class="status-card">
                    <div class="label">Registered Users</div>
                    <div class="value"><?php echo $stats['total_users']; ?></div>
                    <div class="status"><span style="color: #003D82;"><?php echo $stats['admin_users']; ?></span> Admins</div>
                </div>
                <div class="status-card">
                    <div class="label">Total Revenue</div>
                    <div class="value">$<?php echo number_format($stats['total_revenue'], 0); ?></div>
                    <div class="status">Completed Orders</div>
                </div>
            </div>

            <!-- TWO COLUMN LAYOUT -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;">
                <!-- DATABASE INFO -->
                <div class="panel">
                    <div class="panel-header">
                        <h2><i class="fas fa-database"></i> Database Status</h2>
                    </div>
                    <table class="info-table">
                        <tr>
                            <td>MySQL Version:</td>
                            <td><?php echo htmlspecialchars($db_info['version']); ?></td>
                        </tr>
                        <tr>
                            <td>Tables:</td>
                            <td><?php echo count($db_info['tables']); ?></td>
                        </tr>
                        <tr>
                            <td>Database Host:</td>
                            <td><?php echo DB_HOST; ?></td>
                        </tr>
                        <tr>
                            <td>Database Name:</td>
                            <td><?php echo DB_NAME; ?></td>
                        </tr>
                    </table>
                </div>

                <!-- SERVER INFO -->
                <div class="panel">
                    <div class="panel-header">
                        <h2><i class="fas fa-server"></i> Server Status</h2>
                    </div>
                    <table class="info-table">
                        <tr>
                            <td>PHP Version:</td>
                            <td><?php echo htmlspecialchars($serverStatus['php_version']); ?></td>
                        </tr>
                        <tr>
                            <td>Server Time:</td>
                            <td><?php echo htmlspecialchars($serverStatus['server_time']); ?></td>
                        </tr>
                        <tr>
                            <td>Memory Limit:</td>
                            <td><?php echo htmlspecialchars($serverStatus['memory_limit']); ?></td>
                        </tr>
                        <tr>
                            <td>Max Upload:</td>
                            <td><?php echo htmlspecialchars($serverStatus['max_upload']); ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- SYSTEM INFORMATION -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-info-circle"></i> System Information</h2>
                </div>
                <div class="system-grid">
                    <div class="system-box">
                        <strong>Operating System:</strong>
                        <code><?php echo htmlspecialchars($serverStatus['server_os']); ?></code>
                    </div>
                    <div class="system-box">
                        <strong>Max Execution Time:</strong>
                        <code><?php echo htmlspecialchars($serverStatus['max_execution_time']); ?> seconds</code>
                    </div>
                </div>
            </div>

            <!-- RECENT ORDERS -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-shopping-cart"></i> Recent Orders</h2>
                    <div class="count"><?php echo count($recentOrders); ?></div>
                </div>
                <table class="activity-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['username'] ?? 'Guest'); ?></td>
                                <td><strong>$<?php echo number_format($order['final_price'], 2); ?></strong></td>
                                <td><span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- RECENT USERS -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-user-plus"></i> Recent Registrations</h2>
                    <div class="count"><?php echo count($recentUsers); ?></div>
                </div>
                <table class="activity-table">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Join Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentUsers as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo ucfirst($user['role']); ?></td>
                                <td><?php echo $user['is_active'] ? '<span class="status-badge status-delivered">Active</span>' : '<span class="status-badge" style="background: #FFEBEE; color: #C62828;">Inactive</span>'; ?></td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Refresh button functionality
        document.querySelector('[title="Refresh"]').addEventListener('click', function() {
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            setTimeout(() => {
                location.reload();
            }, 500);
        });
    </script>
</body>
</html>
