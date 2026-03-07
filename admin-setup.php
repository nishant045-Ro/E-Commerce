<?php
/**
 * ADMIN SETUP & TROUBLESHOOTING TOOL
 * Diagnoses connection issues and sets up admin user
 */

// Silence error outputs initially
@error_reporting(0);

$status = [
    'database' => false,
    'tables' => false,
    'admin_user' => false,
    'connection_error' => ''
];

$messages = [];

// Test database connection
try {
    $test_conn = new mysqli('localhost', 'root', '', 'ecommerce_db');
    
    if ($test_conn->connect_error) {
        $status['connection_error'] = $test_conn->connect_error;
        $messages[] = '<span style="color: #E74C3C;"><i class="fas fa-times-circle"></i> Database Connection Failed: ' . htmlspecialchars($test_conn->connect_error) . '</span>';
    } else {
        $status['database'] = true;
        $messages[] = '<span style="color: #27AE60;"><i class="fas fa-check-circle"></i> Database Connection: OK</span>';
        
        // Check if users table exists
        $result = $test_conn->query("SELECT 1 FROM users LIMIT 1");
        if ($result) {
            $status['tables'] = true;
            $messages[] = '<span style="color: #27AE60;"><i class="fas fa-check-circle"></i> Database Tables: OK</span>';
            
            // Check if admin user exists
            $admin_check = $test_conn->query("SELECT id, email FROM users WHERE email = 'admin@example.com'");
            if ($admin_check && $admin_check->num_rows > 0) {
                $status['admin_user'] = true;
                $messages[] = '<span style="color: #27AE60;"><i class="fas fa-check-circle"></i> Admin User Found: admin@example.com</span>';
            } else {
                $messages[] = '<span style="color: #E74C3C;"><i class="fas fa-times-circle"></i> Admin User Not Found - Need to create</span>';
            }
        } else {
            $messages[] = '<span style="color: #E74C3C;"><i class="fas fa-times-circle"></i> Database Tables Missing - Need to import schema</span>';
        }
        
        $test_conn->close();
    }
} catch (Exception $e) {
    $messages[] = '<span style="color: #E74C3C;"><i class="fas fa-times-circle"></i> Error: ' . htmlspecialchars($e->getMessage()) . '</span>';
}

// Handle admin creation
$created = false;
$create_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_admin') {
    try {
        $conn = new mysqli('localhost', 'root', '', 'ecommerce_db');
        
        if ($conn->connect_error) {
            $create_error = 'Database connection failed: ' . $conn->connect_error;
        } else {
            // Check if admin exists
            $check = $conn->query("SELECT id FROM users WHERE email = 'admin@example.com'");
            
            if ($check && $check->num_rows > 0) {
                $create_error = 'Admin user already exists. Try logging in with: admin@example.com / admin123';
            } else {
                // Hash password
                $password = 'admin123';
                $hashed = password_hash($password, PASSWORD_BCRYPT);
                
                // Create admin user
                $email = 'admin@example.com';
                $username = 'admin';
                $first_name = 'Admin';
                $last_name = 'User';
                
                $stmt = $conn->prepare("INSERT INTO users (username, email, password, first_name, last_name, role, is_active) VALUES (?, ?, ?, ?, ?, 'admin', 1)");
                
                if ($stmt) {
                    $stmt->bind_param('sssss', $username, $email, $hashed, $first_name, $last_name);
                    
                    if ($stmt->execute()) {
                        $created = true;
                        $status['admin_user'] = true;
                    } else {
                        $create_error = 'Error creating admin: ' . $stmt->error;
                    }
                    $stmt->close();
                } else {
                    $create_error = 'Prepare failed: ' . $conn->error;
                }
            }
            
            $conn->close();
        }
    } catch (Exception $e) {
        $create_error = 'Exception: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Setup & Troubleshooting - E-Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .setup-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        .setup-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .setup-header h1 {
            color: #2C3E50;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .setup-header p {
            color: #95A5A6;
            font-size: 14px;
        }
        .status-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 5px solid #FF6B6B;
        }
        .status-section h3 {
            color: #2C3E50;
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 16px;
        }
        .status-item {
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }
        .status-item:last-child {
            border-bottom: none;
        }
        .status-item i {
            margin-right: 8px;
            font-size: 16px;
        }
        .action-section {
            background: #ecf0f1;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .action-section h3 {
            color: #2C3E50;
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 16px;
        }
        .action-section p {
            color: #555;
            font-size: 13px;
            margin-bottom: 15px;
            line-height: 1.6;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: transform 0.2s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        .btn-secondary {
            background: white;
            color: #667eea;
            padding: 12px 30px;
            border: 2px solid #667eea;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
        }
        .btn-secondary:hover {
            background: #667eea;
            color: white;
        }
        .success-box {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .error-box {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .credentials-box {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            font-size: 13px;
        }
        .credentials-box strong {
            color: #856404;
            display: block;
            margin-bottom: 5px;
        }
        .credentials-box code {
            background: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-family: monospace;
            color: #333;
        }
        .troubleshooting {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            border-left: 5px solid #2196F3;
        }
        .troubleshooting h3 {
            color: #1976D2;
            margin-top: 0;
            font-size: 16px;
        }
        .troubleshooting ol {
            color: #555;
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
            padding-left: 20px;
        }
        .troubleshooting li {
            margin-bottom: 10px;
        }
        .troubleshooting code {
            background: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
            color: #d32f2f;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-header">
            <h1><i class="fas fa-lock-open"></i> Admin Setup & Troubleshooting</h1>
            <p>Diagnose connection issues and set up your admin account</p>
        </div>

        <!-- Status Section -->
        <div class="status-section">
            <h3><i class="fas fa-heartbeat"></i> System Status</h3>
            <?php foreach ($messages as $msg): ?>
                <div class="status-item"><?php echo $msg; ?></div>
            <?php endforeach; ?>
        </div>

        <!-- Success Message -->
        <?php if ($created): ?>
            <div class="success-box">
                <i class="fas fa-check-circle"></i> <strong>Admin Account Created Successfully!</strong>
                <p style="margin: 10px 0 0 0;">You can now login with the credentials below.</p>
            </div>
        <?php endif; ?>

        <!-- Error Message -->
        <?php if ($create_error): ?>
            <div class="error-box">
                <i class="fas fa-exclamation-circle"></i> <strong>Error:</strong> <?php echo htmlspecialchars($create_error); ?>
            </div>
        <?php endif; ?>

        <!-- Action Section -->
        <div class="action-section">
            <h3><i class="fas fa-tools"></i> Next Steps</h3>
            
            <?php if (!$status['database']): ?>
                <p><strong style="color: #E74C3C;">✗ Database Connection Failed</strong></p>
                <p>The database connection failed. Make sure:</p>
                <ul style="color: #555; font-size: 13px; margin: 10px 0;">
                    <li>MySQL/MariaDB is running in XAMPP</li>
                    <li>Database name is <code>ecommerce_db</code></li>
                    <li>Database credentials in <code>backend/includes/config.php</code> are correct</li>
                </ul>
                <p style="font-size: 13px; color: #666; margin-top: 15px;">
                    <strong>Default credentials:</strong><br>
                    Host: <code>localhost</code><br>
                    User: <code>root</code><br>
                    Password: (empty)<br>
                    Database: <code>ecommerce_db</code>
                </p>
            <?php elseif (!$status['tables']): ?>
                <p><strong style="color: #E74C3C;">✗ Database Tables Not Found</strong></p>
                <p>The database exists but the tables haven't been created. Please:</p>
                <ol style="color: #555; font-size: 13px;">
                    <li>Open phpMyAdmin: <code>http://localhost/phpmyadmin/</code></li>
                    <li>Go to <code>ecommerce_db</code> database</li>
                    <li>Click "Import" tab</li>
                    <li>Select <code>database/schema.sql</code> file</li>
                    <li>Click "Go" to import</li>
                    <li>Refresh this page</li>
                </ol>
            <?php elseif (!$status['admin_user']): ?>
                <p><strong style="color: #F39C12;">⚠ Admin User Not Found</strong></p>
                <p>Click the button below to create the admin account automatically:</p>
                <form method="POST" style="margin-top: 15px;">
                    <input type="hidden" name="action" value="create_admin">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-user-plus"></i> Create Admin Account
                    </button>
                </form>
            <?php else: ?>
                <p><strong style="color: #27AE60;">✓ All Systems OK!</strong></p>
                <p>Your admin account is ready. You can now login:</p>
                <div class="credentials-box">
                    <strong>Login Credentials:</strong>
                    Email: <code>admin@example.com</code><br>
                    Password: <code>admin123</code>
                </div>
                <p style="margin-top: 20px;">
                    <a href="login.php" class="btn-primary" style="text-decoration: none; display: inline-block;">
                        <i class="fas fa-sign-in-alt"></i> Go to Login
                    </a>
                    <a href="admin/" class="btn-secondary" style="text-decoration: none; display: inline-block; margin-left: 10px;">
                        <i class="fas fa-tachometer-alt"></i> Go to Admin Panel
                    </a>
                </p>
            <?php endif; ?>
        </div>

        <!-- Troubleshooting Guide -->
        <div class="troubleshooting">
            <h3><i class="fas fa-question-circle"></i> Still Having Issues?</h3>
            <ol>
                <li><strong>Check XAMPP Services:</strong> Make sure Apache and MySQL are running in XAMPP Control Panel</li>
                <li><strong>Verify Database Import:</strong> Check in phpMyAdmin that all 8 tables exist (users, products, categories, cart, orders, order_items, reviews, wishlist)</li>
                <li><strong>Check File Permissions:</strong> Make sure files in <code>backend/includes/</code> are readable</li>
                <li><strong>Clear Browser Cache:</strong> Press Ctrl+Shift+Delete and clear all cache, then try again</li>
                <li><strong>Check PHP Error Log:</strong> Look in XAMPP logs if you see errors</li>
                <li><strong>Verify Config File:</strong> Open <code>backend/includes/config.php</code> and verify database credentials match your XAMPP setup</li>
            </ol>
        </div>

        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
            <a href="index.php" class="btn-secondary">
                <i class="fas fa-home"></i> Back to Home
            </a>
        </div>
    </div>
</body>
</html>
