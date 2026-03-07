<?php
require_once '../backend/includes/config.php';
require_once '../backend/includes/helpers.php';
require_once '../backend/includes/auth.php';

requireAdmin();

// Get backup history
$backups = [
    ['file' => 'backup_2025-02-18_14-30-00.sql', 'size' => '25.3 MB', 'date' => '2025-02-18 14:30:00', 'status' => 'Complete'],
    ['file' => 'backup_2025-02-17_14-30-00.sql', 'size' => '24.8 MB', 'date' => '2025-02-17 14:30:00', 'status' => 'Complete'],
    ['file' => 'backup_2025-02-16_14-30-00.sql', 'size' => '24.5 MB', 'date' => '2025-02-16 14:30:00', 'status' => 'Complete'],
    ['file' => 'backup_2025-02-15_14-30-00.sql', 'size' => '24.2 MB', 'date' => '2025-02-15 14:30:00', 'status' => 'Complete'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Backup - Advanced Admin Panel</title>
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
        .btn-primary { background: var(--primary-color); color: white; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; transition: all 0.3s ease; }
        .btn-primary:hover { background: #002d62; }
        .btn-secondary { background: var(--light-bg); color: var(--primary-color); padding: 8px 16px; border: 1px solid var(--border-color); border-radius: 6px; cursor: pointer; font-weight: 600; transition: all 0.3s ease; }
        .btn-secondary:hover { background: var(--secondary-color); color: white; }
        .btn-danger { background: #FFEBEE; color: #C62828; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-weight: 600; font-size: 12px; }
        .btn-danger:hover { background: #C62828; color: white; }
        .backup-card { background: linear-gradient(135deg, #E3F2FD, #BBDEFB); padding: 20px; border-radius: 8px; margin-bottom: 15px; border-left: 4px solid var(--primary-color); }
        .backup-info { display: flex; justify-content: space-between; align-items: center; }
        .backup-details strong { color: var(--primary-color); display: block; margin-bottom: 5px; }
        .backup-details small { color: var(--text-secondary); }
        .backup-actions { display: flex; gap: 8px; }
        .status-badge { display: inline-block; padding: 4px 10px; border-radius: 4px; font-weight: 600; font-size: 11px; background: #E8F5E9; color: #2E7D32; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: var(--primary-color); font-weight: 600; }
        .form-group input, .form-group select { width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 6px; font-family: inherit; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: var(--secondary-color); box-shadow: 0 0 0 3px rgba(0, 153, 216, 0.1); }
        .alert-box { padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid; display: flex; align-items: center; gap: 12px; }
        .alert-info { background: #E3F2FD; border-left-color: #003D82; color: #003D82; }
        .alert-success { background: #E8F5E9; border-left-color: #2E7D32; color: #2E7D32; }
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
                    <a href="logs.php" class="menu-item"><i class="fas fa-file-alt"></i> System Logs</a>
                    <a href="backup.php" class="menu-item active"><i class="fas fa-database"></i> Backup</a>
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
                <h1><i class="fas fa-database"></i> Database Backup & Restore</h1>
            </div>

            <div class="alert-box alert-info">
                <i class="fas fa-info-circle"></i>
                <span>Regular backups are crucial for protecting your data. Set up automatic daily backups to ensure your database is always protected.</span>
            </div>

            <!-- CREATE BACKUP SECTION -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-download"></i> Create New Backup</h2>
                </div>
                <form method="POST" style="display: grid; grid-template-columns: 1fr 200px; gap: 20px; align-items: flex-end;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Backup Name (Optional)</label>
                        <input type="text" placeholder="e.g., Pre-Sale-Backup" value="">
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%;">
                        <i class="fas fa-plus"></i> Create Backup
                    </button>
                </form>
            </div>

            <!-- BACKUP SETTINGS -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-cogs"></i> Automatic Backup Settings</h2>
                </div>
                <form method="POST">
                    <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>
                                <input type="checkbox" checked> Enable Automatic Backups
                            </label>
                        </div>
                        <div class="form-group">
                            <label>Backup Frequency</label>
                            <select>
                                <option>Daily</option>
                                <option>Every 2 Days</option>
                                <option>Weekly</option>
                                <option>Monthly</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Backup Time</label>
                        <input type="time" value="02:00">
                    </div>
                    <div class="form-group">
                        <label>Keep Backups For</label>
                        <select>
                            <option>7 Days</option>
                            <option>14 Days</option>
                            <option>30 Days</option>
                            <option>90 Days</option>
                            <option>Forever</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> Save Backup Settings
                    </button>
                </form>
            </div>

            <!-- BACKUP HISTORY -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-history"></i> Backup History</h2>
                    <span style="background: var(--light-bg); color: var(--primary-color); padding: 5px 12px; border-radius: 20px; font-weight: 600; font-size: 12px;"><?php echo count($backups); ?> backups</span>
                </div>

                <?php foreach ($backups as $backup): ?>
                    <div class="backup-card">
                        <div class="backup-info">
                            <div class="backup-details">
                                <strong><i class="fas fa-file"></i> <?php echo htmlspecialchars($backup['file']); ?></strong>
                                <small>Created: <?php echo $backup['date']; ?> | Size: <?php echo $backup['size']; ?></small>
                            </div>
                            <div class="backup-actions">
                                <span class="status-badge"><?php echo $backup['status']; ?></span>
                                <button class="btn-secondary" title="Download">
                                    <i class="fas fa-download"></i>
                                </button>
                                <button class="btn-secondary" title="Restore">
                                    <i class="fas fa-undo"></i>
                                </button>
                                <button class="btn-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- RESTORE FROM FILE -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-upload"></i> Restore From File</h2>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Select SQL File to Restore</label>
                        <input type="file" accept=".sql" required>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox"> I understand this will overwrite current data
                        </label>
                    </div>
                    <button type="submit" class="btn-primary" onclick="return confirm('Are you sure? This will replace all current data!');">
                        <i class="fas fa-history"></i> Restore Backup
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
