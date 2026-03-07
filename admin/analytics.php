<?php
require_once '../backend/includes/config.php';
require_once '../backend/includes/helpers.php';
require_once '../backend/includes/auth.php';

requireAdmin();

// Get analytics data
$daily_sales = $db->getRows("SELECT DATE(created_at) as date, COUNT(*) as orders, SUM(final_price) as revenue 
                             FROM orders GROUP BY DATE(created_at) ORDER BY created_at DESC LIMIT 30");

$category_sales = $db->getRows("SELECT c.name, COUNT(oi.id) as sales, SUM(oi.quantity) as quantity
                                FROM order_items oi 
                                JOIN products p ON oi.product_id = p.id 
                                JOIN categories c ON p.category_id = c.id 
                                GROUP BY c.id ORDER BY sales DESC LIMIT 10");

$top_products = $db->getRows("SELECT p.id, p.name, SUM(oi.quantity) as sold, SUM(oi.price * oi.quantity) as revenue
                              FROM order_items oi 
                              JOIN products p ON oi.product_id = p.id 
                              GROUP BY p.id ORDER BY sold DESC LIMIT 10");

$hourly_orders = $db->getRows("SELECT HOUR(created_at) as hour, COUNT(*) as count 
                               FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                               GROUP BY HOUR(created_at) ORDER BY hour ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - Advanced Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/light-blue.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .sidebar-header p { font-size: 11px; color: rgba(255, 255, 255, 0.7); text-transform: uppercase; letter-spacing: 1px; }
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
        .chart-container { position: relative; height: 300px; margin: 20px 0; }
        .table-responsive { overflow-x: auto; }
        .activity-table { width: 100%; border-collapse: collapse; }
        .activity-table th { background: var(--light-bg); padding: 12px; text-align: left; font-weight: 700; color: var(--primary-color); border-bottom: 2px solid var(--border-color); }
        .activity-table td { padding: 12px; border-bottom: 1px solid var(--border-color); }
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
                    <a href="control-panel.php" class="menu-item">
                        <i class="fas fa-chart-line"></i> Control Panel
                    </a>
                    <a href="analytics.php" class="menu-item active">
                        <i class="fas fa-analytics"></i> Analytics
                    </a>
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
                <h1><i class="fas fa-chart-bar"></i> Analytics Dashboard</h1>
            </div>

            <!-- Daily Sales Chart -->
            <div class="panel">
                <div class="panel-header">
                    <h2>Daily Sales (Last 30 Days)</h2>
                </div>
                <div class="chart-container">
                    <canvas id="dailySalesChart"></canvas>
                </div>
            </div>

            <!-- Top Categories -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="panel">
                    <div class="panel-header">
                        <h2>Top Categories</h2>
                    </div>
                    <div class="chart-container">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>

                <!-- Hourly Orders -->
                <div class="panel">
                    <div class="panel-header">
                        <h2>Orders (Last 24 Hours)</h2>
                    </div>
                    <div class="chart-container">
                        <canvas id="hourlyChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Top Products Table -->
            <div class="panel">
                <div class="panel-header">
                    <h2>Top 10 Products</h2>
                </div>
                <div class="table-responsive">
                    <table class="activity-table">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Total Sold</th>
                                <th>Revenue</th>
                                <th>Avg. Per Order</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($top_products as $product): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td><strong><?php echo $product['sold']; ?> units</strong></td>
                                    <td><strong style="color: #27AE60;">$<?php echo number_format($product['revenue'], 2); ?></strong></td>
                                    <td><?php echo number_format($product['revenue'] / max($product['sold'], 1), 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Daily Sales Chart
        const dailySalesCtx = document.getElementById('dailySalesChart').getContext('2d');
        const dailyData = <?php echo json_encode($daily_sales); ?>;
        new Chart(dailySalesCtx, {
            type: 'line',
            data: {
                labels: dailyData.map(d => d.date),
                datasets: [{
                    label: 'Revenue',
                    data: dailyData.map(d => d.revenue),
                    borderColor: '#003D82',
                    backgroundColor: 'rgba(0, 61, 130, 0.1)',
                    tension: 0.3,
                    fill: true
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });

        // Category Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        const categoryData = <?php echo json_encode($category_sales); ?>;
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: categoryData.map(c => c.name),
                datasets: [{
                    data: categoryData.map(c => c.sales),
                    backgroundColor: ['#003D82', '#0099D8', '#5DADE2', '#85C1E2', '#AED6F1', '#D6EAF8']
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });

        // Hourly Chart
        const hourlyCtx = document.getElementById('hourlyChart').getContext('2d');
        const hourlyData = <?php echo json_encode($hourly_orders); ?>;
        new Chart(hourlyCtx, {
            type: 'bar',
            data: {
                labels: hourlyData.map(d => d.hour + ':00'),
                datasets: [{
                    label: 'Orders',
                    data: hourlyData.map(d => d.count),
                    backgroundColor: '#0099D8'
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    </script>
</body>
</html>
