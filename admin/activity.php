<?php
require_once '../backend/includes/config.php';
require_once '../backend/includes/helpers.php';
require_once '../backend/includes/auth.php';

requireAdmin();

// Activity log data
$activities = [
    ['user' => 'admin', 'action' => 'Created new product', 'details' => 'iPhone 15 Pro', 'timestamp' => '2025-02-18 14:32:15', 'ip' => '192.168.1.100'],
    ['user' => 'admin', 'action' => 'Updated order status', 'details' => 'Order #1245 → Shipped', 'timestamp' => '2025-02-18 14:30:22', 'ip' => '192.168.1.100'],
    ['user' => 'john_doe', 'action' => 'Placed order', 'details' => 'Order #1244', 'timestamp' => '2025-02-18 14:28:10', 'ip' => '203.0.113.45'],
    ['user' => 'admin', 'action' => 'Deleted product', 'details' => 'Product ID #89', 'timestamp' => '2025-02-18 14:25:45', 'ip' => '192.168.1.100'],
    ['user' => 'admin', 'action' => 'Added new category', 'details' => 'Smart Home', 'timestamp' => '2025-02-18 14:23:30', 'ip' => '192.168.1.100'],
    ['user' => 'jane_smith', 'action' => 'Updated profile', 'details' => 'Changed email address', 'timestamp' => '2025-02-18 14:20:00', 'ip' => '198.51.100.23'],
    ['user' => 'admin', 'action' => 'Logged in', 'details' => 'Admin Panel Access', 'timestamp' => '2025-02-18 14:15:00', 'ip' => '192.168.1.100'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Log - Advanced Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/light-blue.css">
    <style>
        body { background-color: #f0f4f8; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .admin-wrapper { display: grid; grid-template-columns: 280px 1fr; min-height: 100vh; }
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
        .sidebar-header { padding: 30px 25px; border-bottom: 2px solid rgba(255, 255, 255, 0.15); text-align: center; }
        .sidebar-header h1 { font-size: 22px; margin-bottom: 5px; font-weight: 800; }
        .sidebar-header p { font-size: 11px; color: rgba(255, 255, 255, 0.7); text-transform: uppercase; }
        .admin-user-info { padding: 15px 25px; background: rgba(255, 255, 255, 0.1); border-bottom: 1px solid rgba(255, 255, 255, 0.15); font-size: 13px; }
        .admin-user-info small { color: rgba(255, 255, 255, 0.7); }
        .sidebar-menu { padding: 20px 0; }
        .menu-section { margin-bottom: 25px; }
        .menu-section-title { padding: 10px 25px; font-size: 11px; color: rgba(255, 255, 255, 0.5); text-transform: uppercase; letter-spacing: 1px; font-weight: 700; }
        .menu-item { display: flex; align-items: center; gap: 12px; padding: 12px 25px; color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: all 0.3s ease; border-left: 3px solid transparent; cursor: pointer; }
        .menu-item:hover { background: rgba(255, 255, 255, 0.1); color: white; padding-left: 30px; }
        .menu-item.active { background: rgba(255, 255, 255, 0.15); color: white; border-left-color: var(--secondary-color); }
        .menu-item i { width: 20px; text-align: center; }
        .admin-main { margin-left: 280px; padding: 30px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0, 61, 130, 0.08); }
        .page-header h1 { color: var(--primary-color); font-size: 28px; margin: 0; }
        .panel { background: white; border-radius: 10px; padding: 25px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0, 61, 130, 0.08); }
        .panel-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid var(--border-color); }
        .panel-header h2 { color: var(--primary-color); margin: 0; font-weight: 700; }
        .activity-item { padding: 15px 0; border-bottom: 1px solid var(--border-color); display: flex; align-items: flex-start; gap: 15px; }
        .activity-item:last-child { border-bottom: none; }
        .activity-icon { width: 40px; height: 40px; border-radius: 50%; background: var(--light-bg); display: flex; align-items: center; justify-content: center; color: var(--primary-color); font-size: 16px; flex-shrink: 0; }
        .activity-detail { flex: 1; }
        .activity-detail strong { color: var(--primary-color); display: block; margin-bottom: 3px; }
        .activity-detail small { color: var(--text-secondary); }
        .activity-meta { text-align: right; }
        .activity-meta .time { color: var(--text-secondary); font-size: 12px; display: block; }
        .activity-meta .ip { color: var(--text-secondary); font-size: 11px; display: block; margin-top: 3px; font-family: monospace; }
        .filter-section { display: flex; gap: 15px; margin-bottom: 20px; }
        .filter-section select, .filter-section input { padding: 8px 12px; border: 1px solid var(--border-color); border-radius: 6px; }
        .btn-primary { background: var(--primary-color); color: white; padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .btn-primary:hover { background: #002d62; }
        @media (max-width: 1024px) { 
            .admin-wrapper { grid-template-columns: 1fr; }
            .advanced-sidebar { width: 100%; height: auto; position: relative; }
            .admin-main { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <aside class="advanced-sidebar">
            <div class="sidebar-header">
                <h1><i class="fas fa-shield-alt"></i> ADMIN</h1>
                <p>Control Center</p>
            </div>
            <div class="admin-user-info">
                <strong>Logged In As:</strong><br>
                <small><?php echo htmlspecialchars($_SESSION['user']['username']); ?></small>
            </div>
            <div class="sidebar-menu">
                <div class="menu-section">
                    <div class="menu-section-title">Dashboard</div>
                    <a href="control-panel.php" class="menu-item"><i class="fas fa-chart-line"></i> Control Panel</a>
                    <a href="analytics.php" class="menu-item"><i class="fas fa-analytics"></i> Analytics</a>
                </div>
                <div class="menu-section">
                    <div class="menu-section-title">Management</div>
                    <a href="products.php" class="menu-item"><i class="fas fa-boxes"></i> Products</a>
                    <a href="categories.php" class="menu-item"><i class="fas fa-tags"></i> Categories</a>
                    <a href="orders.php" class="menu-item"><i class="fas fa-shopping-cart"></i> Orders</a>
                    <a href="users.php" class="menu-item"><i class="fas fa-users"></i> Users</a>
                </div>
                <div class="menu-section">
                    <div class="menu-section-title">Security</div>
                    <a href="activity.php" class="menu-item active"><i class="fas fa-history"></i> Activity Log</a>
                </div>
                <div class="menu-section">
                    <a href="../backend/api/logout.php" class="menu-item" style="color: #ff6b6b;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </aside>

        <div class="admin-main">
            <div class="page-header">
                <h1><i class="fas fa-history"></i> Activity Log</h1>
            </div>

            <!-- FILTERS -->
            <div class="panel">
                <div class="filter-section">
                    <select>
                        <option>All Users</option>
                        <option>admin</option>
                        <option>john_doe</option>
                        <option>jane_smith</option>
                    </select>
                    <select>
                        <option>All Actions</option>
                        <option>Create</option>
                        <option>Update</option>
                        <option>Delete</option>
                        <option>Login</option>
                    </select>
                    <input type="date" value="2025-02-01">
                    <input type="date" value="2025-02-18">
                    <button class="btn-primary"><i class="fas fa-filter"></i> Filter</button>
                </div>
            </div>

            <!-- ACTIVITY LOG -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-list"></i> User Activity Timeline</h2>
                    <span style="background: var(--light-bg); color: var(--primary-color); padding: 5px 12px; border-radius: 20px; font-weight: 600; font-size: 12px;"><?php echo count($activities); ?> activities</span>
                </div>

                <?php foreach ($activities as $activity): ?>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-<?php 
                                if (strpos($activity['action'], 'Created') !== false) echo 'plus';
                                elseif (strpos($activity['action'], 'Updated') !== false) echo 'edit';
                                elseif (strpos($activity['action'], 'Deleted') !== false) echo 'trash';
                                elseif (strpos($activity['action'], 'Login') !== false) echo 'sign-in-alt';
                                elseif (strpos($activity['action'], 'Placed') !== false) echo 'shopping-cart';
                                else echo 'info-circle';
                            ?>"></i>
                        </div>
                        <div class="activity-detail">
                            <strong><?php echo htmlspecialchars($activity['user']); ?></strong>
                            <p style="margin: 5px 0 0 0; color: #666;"><?php echo htmlspecialchars($activity['action']); ?></p>
                            <small><?php echo htmlspecialchars($activity['details']); ?></small>
                        </div>
                        <div class="activity-meta">
                            <div class="time"><?php echo htmlspecialchars($activity['timestamp']); ?></div>
                            <div class="ip"><i class="fas fa-globe"></i> <?php echo htmlspecialchars($activity['ip']); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>
