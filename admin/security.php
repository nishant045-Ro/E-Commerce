<?php
require_once '../backend/includes/config.php';
require_once '../backend/includes/helpers.php';
require_once '../backend/includes/auth.php';

requireAdmin();

// Security alerts
$security_issues = [
    ['level' => 'warning', 'title' => 'SSL Certificate', 'message' => 'SSL certificate expires in 45 days'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security - Advanced Admin Panel</title>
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
        .panel-header { margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid var(--border-color); }
        .panel-header h2 { color: var(--primary-color); margin: 0; font-weight: 700; }
        .security-item { padding: 15px 0; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; }
        .security-item:last-child { border-bottom: none; }
        .security-label { color: var(--primary-color); font-weight: 600; }
        .toggle-switch { position: relative; display: inline-block; width: 50px; height: 24px; }
        .toggle-switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 24px; }
        .slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; }
        input:checked + .slider { background-color: #27AE60; }
        input:checked + .slider:before { transform: translateX(26px); }
        .alert-box { padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid; display: flex; align-items: center; gap: 12px; }
        .alert-warning { background: #FFF3E0; border-left-color: #E65100; color: #E65100; }
        .alert-success { background: #E8F5E9; border-left-color: #2E7D32; color: #2E7D32; }
        .btn-primary { background: var(--primary-color); color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .btn-primary:hover { background: #002d62; }
        .btn-danger { background: #FFEBEE; color: #C62828; padding: 8px 16px; border: 1px solid #C62828; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .btn-danger:hover { background: #C62828; color: white; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: var(--primary-color); font-weight: 600; }
        .form-group input { width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 6px; font-family: inherit; }
        .form-group input:focus { outline: none; border-color: var(--secondary-color); box-shadow: 0 0 0 3px rgba(0, 153, 216, 0.1); }
        .security-score { padding: 20px; margin-bottom: 20px; border-radius: 8px; background: #E8F5E9; border-left: 4px solid #27AE60; }
        .security-score-value { font-size: 32px; font-weight: 800; color: #27AE60; display: block; }
        .security-score-label { color: var(--text-secondary); font-weight: 600; }
        @media (max-width: 1024px) { 
            .admin-wrapper { grid-template-columns: 1fr; }
            .advanced-sidebar { width: 100%; height: auto; position: relative; }
            .admin-main { margin-left: 0; padding: 20px; }
            .security-item { flex-direction: column; align-items: flex-start; }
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
                    <a href="security.php" class="menu-item active"><i class="fas fa-lock"></i> Security</a>
                    <a href="activity.php" class="menu-item"><i class="fas fa-history"></i> Activity Log</a>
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
                <h1><i class="fas fa-lock"></i> Security Settings</h1>
            </div>

            <!-- SECURITY ALERTS -->
            <?php if (!empty($security_issues)): ?>
                <?php foreach ($security_issues as $issue): ?>
                    <div class="alert-box alert-<?php echo $issue['level']; ?>">
                        <i class="fas fa-<?php echo $issue['level'] === 'warning' ? 'exclamation-triangle' : 'check-circle'; ?>"></i>
                        <div>
                            <strong><?php echo htmlspecialchars($issue['title']); ?></strong>
                            <p style="margin: 5px 0 0 0; font-size: 13px;"><?php echo htmlspecialchars($issue['message']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert-box alert-success">
                    <i class="fas fa-shield-alt"></i>
                    <span>✓ No active security issues detected</span>
                </div>
            <?php endif; ?>

            <!-- SECURITY SCORE -->
            <div class="panel">
                <div class="security-score">
                    <span class="security-score-label">Security Score</span>
                    <span class="security-score-value">95/100</span>
                </div>
            </div>

            <!-- AUTHENTICATION SETTINGS -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-user-shield"></i> Authentication</h2>
                </div>

                <div class="security-item">
                    <span class="security-label">Two-Factor Authentication (2FA)</span>
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="security-item">
                    <span class="security-label">Force Password Change Every 90 Days</span>
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="security-item">
                    <span class="security-label">Session Timeout (minutes)</span>
                    <input type="number" value="30" style="width: 100px; padding: 8px 12px; border: 1px solid var(--border-color); border-radius: 6px;">
                </div>

                <div class="security-item">
                    <span class="security-label">Max Login Attempts</span>
                    <input type="number" value="5" style="width: 100px; padding: 8px 12px; border: 1px solid var(--border-color); border-radius: 6px;">
                </div>
            </div>

            <!-- DATA PROTECTION -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-shield-alt"></i> Data Protection</h2>
                </div>

                <div class="security-item">
                    <span class="security-label">HTTPS / SSL</span>
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="security-item">
                    <span class="security-label">Data Encryption</span>
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="security-item">
                    <span class="security-label">Automatic Backups</span>
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <!-- ACCESS CONTROL -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-lock-open"></i> Access Control</h2>
                </div>

                <div class="security-item">
                    <span class="security-label">IP Whitelist</span>
                    <label class="toggle-switch">
                        <input type="checkbox">
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="security-item">
                    <span class="security-label">Disable Admin on Public Network</span>
                    <label class="toggle-switch">
                        <input type="checkbox">
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="security-item">
                    <span class="security-label">Geo-blocking</span>
                    <label class="toggle-switch">
                        <input type="checkbox">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <!-- CHANGE PASSWORD -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-key"></i> Change Password</h2>
                </div>
                <form method="POST">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" placeholder="Enter current password" required>
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" placeholder="Enter new password" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" placeholder="Confirm new password" required>
                    </div>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> Update Password
                    </button>
                </form>
            </div>

            <!-- ACTIVE SESSIONS -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-globe"></i> Active Sessions</h2>
                </div>
                <div style="padding: 15px 0; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <strong>Current Session</strong><br>
                        <small>IP: 192.168.1.100 | Last Activity: 2 minutes ago</small>
                    </div>
                    <span style="background: #E8F5E9; color: #2E7D32; padding: 4px 10px; border-radius: 4px; font-weight: 600; font-size: 11px;">ACTIVE</span>
                </div>
                <div style="padding: 15px 0; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <strong>Laptop Session</strong><br>
                        <small>IP: 203.0.113.45 | Last Login: 2 days ago</small>
                    </div>
                    <button class="btn-danger">Logout</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle switch functionality
        document.querySelectorAll('.toggle-switch input').forEach(toggle => {
            toggle.addEventListener('change', function() {
                console.log('Toggle changed:', this.checked);
            });
        });
    </script>
</body>
</html>
