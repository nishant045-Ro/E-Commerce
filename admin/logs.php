<?php
require_once '../backend/includes/config.php';
require_once '../backend/includes/helpers.php';
require_once '../backend/includes/auth.php';

requireAdmin();

// Simulate system logs - in production, read from actual log files
$system_logs = [
    ['time' => '2025-02-18 14:32:15', 'type' => 'INFO', 'message' => 'New order #1245 created by user admin'],
    ['time' => '2025-02-18 14:31:48', 'type' => 'INFO', 'message' => 'Product "iPhone 15" marked as out of stock'],
    ['time' => '2025-02-18 14:30:22', 'type' => 'WARNING', 'message' => 'Payment failed for order #1243 - Insufficient funds'],
    ['time' => '2025-02-18 14:29:55', 'type' => 'ERROR', 'message' => 'Database connection timeout - retrying...'],
    ['time' => '2025-02-18 14:28:10', 'type' => 'INFO', 'message' => 'Backup completed successfully - 25.3 MB'],
    ['time' => '2025-02-18 14:27:33', 'type' => 'INFO', 'message' => 'User admin@example.com logged in'],
    ['time' => '2025-02-18 14:26:45', 'type' => 'WARNING', 'message' => 'High server memory usage - 85% utilized'],
    ['time' => '2025-02-18 14:25:12', 'type' => 'INFO', 'message' => '5 new products imported from CSV'],
    ['time' => '2025-02-18 14:24:30', 'type' => 'ERROR', 'message' => 'Failed to send email notification to user@test.com'],
    ['time' => '2025-02-18 14:23:01', 'type' => 'INFO', 'message' => 'Category "Electronics" updated'],
];

$error_logs = [
    ['time' => '2025-02-18 14:29:55', 'code' => '500', 'message' => 'Database connection error on products.php line 45'],
    ['time' => '2025-02-18 14:24:30', 'code' => '403', 'message' => 'Unauthorized access attempt from 192.168.1.100'],
    ['time' => '2025-02-18 14:18:12', 'code' => '404', 'message' => 'Page not found: /admin/missing-page.php'],
    ['time' => '2025-02-18 14:10:33', 'code' => '400', 'message' => 'Invalid request parameters on checkout page'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Logs - Advanced Admin Panel</title>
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
        .header-actions { display: flex; gap: 10px; }
        .btn-icon { width: 40px; height: 40px; border-radius: 50%; background: var(--light-bg); border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--primary-color); transition: all 0.3s ease; }
        .btn-icon:hover { background: var(--primary-color); color: white; }
        .panel { background: white; border-radius: 10px; padding: 25px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0, 61, 130, 0.08); }
        .panel-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid var(--border-color); }
        .panel-header h2 { color: var(--primary-color); margin: 0; font-weight: 700; }
        .log-entry { padding: 12px 0; border-bottom: 1px solid var(--border-color); display: flex; gap: 12px; align-items: flex-start; }
        .log-entry:last-child { border-bottom: none; }
        .log-time { color: var(--text-secondary); font-size: 12px; min-width: 150px; font-weight: 600; font-family: 'Courier New', monospace; }
        .log-badge { padding: 4px 10px; border-radius: 4px; font-weight: 600; font-size: 11px; min-width: 60px; text-align: center; }
        .log-info { background: #E3F2FD; color: #003D82; }
        .log-warning { background: #FFF3E0; color: #E65100; }
        .log-error { background: #FFEBEE; color: #C62828; }
        .log-message { flex: 1; color: #333; font-size: 13px; }
        .log-code { background: #F5F5F5; padding: 4px 8px; border-radius: 3px; font-family: 'Courier New'; font-size: 11px; color: #C62828; font-weight: 600; }
        .filter-section { display: flex; gap: 15px; margin-bottom: 20px; }
        .filter-section select { padding: 8px 12px; border: 1px solid var(--border-color); border-radius: 6px; }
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
                    <div class="menu-section-title">Tools & Settings</div>
                    <a href="settings.php" class="menu-item"><i class="fas fa-cog"></i> Settings</a>
                    <a href="logs.php" class="menu-item active"><i class="fas fa-file-alt"></i> System Logs</a>
                    <a href="backup.php" class="menu-item"><i class="fas fa-database"></i> Backup</a>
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
                <h1><i class="fas fa-file-alt"></i> System Logs</h1>
                <div class="header-actions">
                    <button class="btn-icon" title="Refresh">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                    <button class="btn-icon" title="Download">
                        <i class="fas fa-download"></i>
                    </button>
                </div>
            </div>

            <!-- FILTER SECTION -->
            <div class="panel">
                <div class="filter-section">
                    <select>
                        <option>All Log Types</option>
                        <option>INFO</option>
                        <option>WARNING</option>
                        <option>ERROR</option>
                    </select>
                    <select>
                        <option>Last 24 Hours</option>
                        <option>Last 7 Days</option>
                        <option>Last 30 Days</option>
                        <option>All Time</option>
                    </select>
                    <input type="search" placeholder="Search logs..." style="padding: 8px 12px; border: 1px solid var(--border-color); border-radius: 6px; flex: 1;">
                    <button class="btn-primary"><i class="fas fa-search"></i> Search</button>
                </div>
            </div>

            <!-- SYSTEM LOGS -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-list"></i> System Activity Log</h2>
                    <span style="background: var(--light-bg); color: var(--primary-color); padding: 5px 12px; border-radius: 20px; font-weight: 600; font-size: 12px;"><?php echo count($system_logs); ?> entries</span>
                </div>
                <?php foreach ($system_logs as $log): ?>
                    <div class="log-entry">
                        <div class="log-time"><?php echo $log['time']; ?></div>
                        <div class="log-badge log-<?php echo strtolower($log['type']); ?>"><?php echo $log['type']; ?></div>
                        <div class="log-message"><?php echo htmlspecialchars($log['message']); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- ERROR LOGS -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-exclamation-triangle"></i> Error Log</h2>
                    <span style="background: var(--light-bg); color: var(--primary-color); padding: 5px 12px; border-radius: 20px; font-weight: 600; font-size: 12px;"><?php echo count($error_logs); ?> errors</span>
                </div>
                <?php foreach ($error_logs as $error): ?>
                    <div class="log-entry">
                        <div class="log-time"><?php echo $error['time']; ?></div>
                        <div class="log-code">ERROR <?php echo $error['code']; ?></div>
                        <div class="log-message"><?php echo htmlspecialchars($error['message']); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script>
        document.querySelector('[title="Refresh"]').addEventListener('click', function() {
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            setTimeout(() => { location.reload(); }, 1000);
        });
    </script>
</body>
</html>
