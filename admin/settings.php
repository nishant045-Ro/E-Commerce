<?php
require_once '../backend/includes/config.php';
require_once '../backend/includes/helpers.php';
require_once '../backend/includes/auth.php';

requireAdmin();

// Handle setting updates
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $setting = $_POST['setting'] ?? '';
    $value = $_POST['value'] ?? '';
    
    if ($setting && $value) {
        // For demo purposes - in production, store in database
        $message = '<div class="alert-box alert-success"><i class="fas fa-check-circle"></i> Setting updated successfully!</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Advanced Admin Panel</title>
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
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: var(--primary-color); font-weight: 600; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-family: inherit;
            font-size: 14px;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(0, 153, 216, 0.1);
        }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .btn-primary {
            background: var(--primary-color);
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: #002d62;
        }
        .settings-nav { display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 2px solid var(--border-color); }
        .settings-nav .tab { padding: 10px 20px; cursor: pointer; border-bottom: 3px solid transparent; color: var(--text-secondary); font-weight: 600; transition: all 0.3s ease; }
        .settings-nav .tab.active { color: var(--primary-color); border-bottom-color: var(--secondary-color); }
        .setting-section { display: none; }
        .setting-section.active { display: block; }
        .alert-box { padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid; display: flex; align-items: center; gap: 12px; }
        .alert-success { background: #E8F5E9; border-left-color: #2E7D32; color: #2E7D32; }
        @media (max-width: 1024px) { 
            .admin-wrapper { grid-template-columns: 1fr; }
            .advanced-sidebar { width: 100%; height: auto; position: relative; }
            .admin-main { margin-left: 0; padding: 20px; }
            .form-row { grid-template-columns: 1fr; }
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
                    <a href="settings.php" class="menu-item active"><i class="fas fa-cog"></i> Settings</a>
                    <a href="logs.php" class="menu-item"><i class="fas fa-file-alt"></i> System Logs</a>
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
                <h1><i class="fas fa-sliders-h"></i> Site Settings</h1>
            </div>

            <?php echo $message; ?>

            <!-- Settings Tabs -->
            <div class="panel">
                <div class="settings-nav">
                    <div class="tab active" onclick="showTab('general')"><i class="fas fa-cog"></i> General</div>
                    <div class="tab" onclick="showTab('store')"><i class="fas fa-store"></i> Store</div>
                    <div class="tab" onclick="showTab('email')"><i class="fas fa-envelope"></i> Email</div>
                    <div class="tab" onclick="showTab('payment')"><i class="fas fa-credit-card"></i> Payment</div>
                    <div class="tab" onclick="showTab('security')"><i class="fas fa-lock"></i> Security</div>
                </div>

                <!-- GENERAL SETTINGS -->
                <div id="general" class="setting-section active">
                    <form method="POST">
                        <div class="form-group">
                            <label>Site Name</label>
                            <input type="text" name="setting" value="site_name" hidden>
                            <input type="text" placeholder="Your Store Name" value="E-Shop">
                        </div>
                        <div class="form-group">
                            <label>Site Description</label>
                            <textarea placeholder="Brief description of your store" rows="4">Premium E-commerce Platform</textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Site URL</label>
                                <input type="text" placeholder="http://localhost/E-commerce" value="http://localhost/E-commerce">
                            </div>
                            <div class="form-group">
                                <label>Time Zone</label>
                                <select>
                                    <option>UTC</option>
                                    <option>EST</option>
                                    <option>PST</option>
                                    <option>IST</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save General Settings</button>
                    </form>
                </div>

                <!-- STORE SETTINGS -->
                <div id="store" class="setting-section">
                    <form method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Currency</label>
                                <select>
                                    <option>USD - US Dollar</option>
                                    <option>EUR - Euro</option>
                                    <option>GBP - British Pound</option>
                                    <option>INR - Indian Rupee</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Currency Symbol</label>
                                <input type="text" value="$">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Tax Rate (%)</label>
                                <input type="number" step="0.01" value="10">
                            </div>
                            <div class="form-group">
                                <label>Shipping Cost Default ($)</label>
                                <input type="number" step="0.01" value="5">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Free Shipping Above ($)</label>
                            <input type="number" step="0.01" value="50">
                        </div>
                        <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save Store Settings</button>
                    </form>
                </div>

                <!-- EMAIL SETTINGS -->
                <div id="email" class="setting-section">
                    <form method="POST">
                        <div class="form-group">
                            <label>SMTP Host</label>
                            <input type="text" placeholder="smtp.gmail.com">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>SMTP Port</label>
                                <input type="number" value="587">
                            </div>
                            <div class="form-group">
                                <label>SMTP Username</label>
                                <input type="email" placeholder="your@email.com">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>SMTP Password</label>
                            <input type="password" placeholder="••••••••">
                        </div>
                        <div class="form-group">
                            <label>From Email Address</label>
                            <input type="email" value="noreply@eshop.com">
                        </div>
                        <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save Email Settings</button>
                    </form>
                </div>

                <!-- PAYMENT SETTINGS -->
                <div id="payment" class="setting-section">
                    <form method="POST">
                        <div class="form-group">
                            <label>Payment Gateway</label>
                            <select>
                                <option>Stripe</option>
                                <option>PayPal</option>
                                <option>Square</option>
                                <option>Razorpay</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>API Key</label>
                            <input type="password" placeholder="••••••••••••••••">
                        </div>
                        <div class="form-group">
                            <label>Secret Key</label>
                            <input type="password" placeholder="••••••••••••••••">
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox"> Enable Test Mode
                            </label>
                        </div>
                        <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save Payment Settings</button>
                    </form>
                </div>

                <!-- SECURITY SETTINGS -->
                <div id="security" class="setting-section">
                    <form method="POST">
                        <div class="form-group">
                            <label>
                                <input type="checkbox" checked> Enable HTTPS
                            </label>
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" checked> Enable Two-Factor Authentication
                            </label>
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" checked> Force Users to Change Password Every 90 Days
                            </label>
                        </div>
                        <div class="form-group">
                            <label>Session Timeout (minutes)</label>
                            <input type="number" value="30">
                        </div>
                        <div class="form-group">
                            <label>Max Login Attempts</label>
                            <input type="number" value="5">
                        </div>
                        <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save Security Settings</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all sections
            document.querySelectorAll('.setting-section').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.tab').forEach(el => el.classList.remove('active'));
            
            // Show selected section
            document.getElementById(tabName).classList.add('active');
            event.target.closest('.tab').classList.add('active');
        }
    </script>
</body>
</html>
