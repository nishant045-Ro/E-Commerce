<?php
require_once '../backend/includes/config.php';
require_once '../backend/includes/helpers.php';
require_once '../backend/includes/auth.php';

requireAdmin();

// Sample report data
$sales_report = [
    ['month' => 'January', 'orders' => 145, 'revenue' => 8750, 'avg_order' => 60.34],
    ['month' => 'February', 'orders' => 182, 'revenue' => 11240, 'avg_order' => 61.76],
];

$customer_report = [
    ['metric' => 'Total Customers', 'value' => 542, 'change' => '+12%'],
    ['metric' => 'New Customers (Month)', 'value' => 45, 'change' => '+5%'],
    ['metric' => 'Repeat Customers', 'value' => 126, 'change' => '+8%'],
    ['metric' => 'Customer Retention Rate', 'value' => '78%', 'change' => '+2%'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Advanced Admin Panel</title>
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
        .report-card { background: linear-gradient(135deg, #E3F2FD, #BBDEFB); padding: 20px; border-radius: 8px; margin-bottom: 15px; border-left: 4px solid var(--primary-color); display: flex; justify-content: space-between; align-items: center; }
        .report-info strong { color: var(--primary-color); display: block; font-size: 24px; margin: 10px 0; }
        .report-change { color: #27AE60; font-weight: 600; font-size: 14px; }
        .report-change.negative { color: #E74C3C; }
        .table-responsive { overflow-x: auto; }
        .activity-table { width: 100%; border-collapse: collapse; }
        .activity-table th { background: var(--light-bg); padding: 12px; text-align: left; font-weight: 700; color: var(--primary-color); border-bottom: 2px solid var(--border-color); }
        .activity-table td { padding: 12px; border-bottom: 1px solid var(--border-color); }
        .btn-primary { background: var(--primary-color); color: white; padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .btn-primary:hover { background: #002d62; }
        .filter-section { display: flex; gap: 15px; margin-bottom: 20px; }
        .filter-section select, .filter-section input { padding: 8px 12px; border: 1px solid var(--border-color); border-radius: 6px; }
        .report-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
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
                <h1><i class="fas fa-chart-bar"></i> Business Reports</h1>
                <div class="header-actions">
                    <button class="btn-icon" title="Export PDF">
                        <i class="fas fa-file-pdf"></i>
                    </button>
                    <button class="btn-icon" title="Export CSV">
                        <i class="fas fa-file-csv"></i>
                    </button>
                </div>
            </div>

            <!-- REPORT FILTERS -->
            <div class="panel">
                <div class="filter-section">
                    <input type="date" value="2025-01-01" id="from-date">
                    <input type="date" value="2025-02-18" id="to-date">
                    <select>
                        <option>All Categories</option>
                        <option>Electronics</option>
                        <option>Clothing</option>
                        <option>Books</option>
                    </select>
                    <button class="btn-primary"><i class="fas fa-filter"></i> Filter</button>
                </div>
            </div>

            <!-- CUSTOMER METRICS -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-users"></i> Customer Metrics</h2>
                </div>
                <div class="report-grid">
                    <?php foreach ($customer_report as $metric): ?>
                        <div class="report-card">
                            <div class="report-info">
                                <small><?php echo htmlspecialchars($metric['metric']); ?></small>
                                <strong><?php echo htmlspecialchars($metric['value']); ?></strong>
                            </div>
                            <div class="report-change <?php echo strpos($metric['change'], '-') ? 'negative' : ''; ?>">
                                <?php echo htmlspecialchars($metric['change']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- SALES REPORT -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-cash-register"></i> Sales Report</h2>
                </div>
                <div class="table-responsive">
                    <table class="activity-table">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Orders</th>
                                <th>Total Revenue</th>
                                <th>Average Order Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sales_report as $sale): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($sale['month']); ?></td>
                                    <td><strong><?php echo $sale['orders']; ?></strong></td>
                                    <td><strong style="color: #27AE60;">$<?php echo number_format($sale['revenue'], 2); ?></strong></td>
                                    <td>$<?php echo number_format($sale['avg_order'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- PRODUCT PERFORMANCE -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-star"></i> Product Performance</h2>
                </div>
                <div class="table-responsive">
                    <table class="activity-table">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Views</th>
                                <th>Sales</th>
                                <th>Conversion Rate</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>iPhone 15 Pro</td>
                                <td>2,340</td>
                                <td>186</td>
                                <td>7.95%</td>
                                <td><strong style="color: #27AE60;">$27,900</strong></td>
                            </tr>
                            <tr>
                                <td>Samsung Galaxy S24</td>
                                <td>1,890</td>
                                <td>142</td>
                                <td>7.51%</td>
                                <td><strong style="color: #27AE60;">$21,300</strong></td>
                            </tr>
                            <tr>
                                <td>MacBook Air M3</td>
                                <td>1,245</td>
                                <td>98</td>
                                <td>7.87%</td>
                                <td><strong style="color: #27AE60;">$98,000</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ORDER SUMMARY -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-box"></i> Order Summary</h2>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
                    <div class="report-card">
                        <strong>Pending</strong>
                        <h3 style="margin: 10px 0; color: #E65100;">42</h3>
                    </div>
                    <div class="report-card">
                        <strong>Processing</strong>
                        <h3 style="margin: 10px 0; color: #003D82;">28</h3>
                    </div>
                    <div class="report-card">
                        <strong>Shipped</strong>
                        <h3 style="margin: 10px 0; color: #2E7D32;">156</h3>
                    </div>
                    <div class="report-card">
                        <strong>Delivered</strong>
                        <h3 style="margin: 10px 0; color: #6A1B9A;">1,340</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
