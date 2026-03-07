<?php
require_once '../backend/includes/config.php';
require_once '../backend/includes/helpers.php';
require_once '../backend/includes/auth.php';
require_once '../backend/api/classes.php';

requireAdmin();

// Handle Add/Edit Product
$error = '';
$success = '';
$product = null;
$edit_id = $_GET['edit'] ?? 0;

if ($edit_id) {
    $product = $products->getById($edit_id);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'save') {
        $id = $_POST['id'] ?? 0;
        $name = $_POST['name'] ?? '';
        $category_id = $_POST['category_id'] ?? 0;
        $price = $_POST['price'] ?? 0;
        $discount_price = $_POST['discount_price'] ?? null;
        $quantity = $_POST['quantity'] ?? 0;
        $description = $_POST['description'] ?? '';
        
        if (!$name || !$category_id || !$price) {
            $error = 'Please fill all required fields';
        } else {
            if ($id) {
                // Update product
                $sql = "UPDATE products SET 
                        name = '" . $db->escape($name) . "',
                        category_id = " . intval($category_id) . ",
                        price = " . floatval($price) . ",
                        discount_price = " . ($discount_price ? floatval($discount_price) : 'NULL') . ",
                        quantity = " . intval($quantity) . ",
                        description = '" . $db->escape($description) . "'
                        WHERE id = " . intval($id);
                
                if ($db->query($sql)) {
                    $success = 'Product updated successfully';
                    header('Refresh: 2; url=products.php');
                } else {
                    $error = 'Failed to update product';
                }
            } else {
                // Add new product
                $sql = "INSERT INTO products (name, category_id, price, discount_price, quantity, description, image, is_active)
                        VALUES ('" . $db->escape($name) . "', " . intval($category_id) . ", " . floatval($price) . ",
                                " . ($discount_price ? floatval($discount_price) : 'NULL') . ", " . intval($quantity) . ",
                                '" . $db->escape($description) . "', 'default.jpg', 1)";
                
                if ($db->query($sql)) {
                    $success = 'Product added successfully';
                    header('Refresh: 2; url=products.php');
                } else {
                    $error = 'Failed to add product';
                }
            }
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        if ($db->query("DELETE FROM products WHERE id = " . intval($id))) {
            $success = 'Product deleted successfully';
        } else {
            $error = 'Failed to delete product';
        }
    }
}

// Get all products
$allProducts = $products->getAll();
$categories = $db->getRows("SELECT * FROM categories WHERE is_active = 1");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Management - E-Shop Admin</title>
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
            color: var(--card-bg);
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
        
        .admin-sidebar nav a {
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
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .admin-header h1 {
            color: var(--primary-color);
            font-size: 32px;
            font-weight: 800;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .alert-danger {
            background-color: #ffebee;
            color: #c62828;
            border-left: 4px solid #c62828;
        }
        
        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #2e7d32;
        }
        
        .products-table {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 61, 130, 0.08);
            overflow-x: auto;
        }
        
        .products-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .products-table th {
            background-color: #E3F2FD;
            padding: 15px;
            text-align: left;
            font-weight: 700;
            color: var(--primary-color);
            border-bottom: 2px solid var(--border-color);
        }
        
        .products-table td {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .form-container {
            background-color: var(--card-bg);
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 61, 130, 0.08);
        }
        
        .form-container h2 {
            color: var(--primary-color);
            margin-bottom: 25px;
            font-weight: 700;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            color: var(--text-primary);
            font-family: inherit;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(0, 153, 216, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 12px;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 20px;
            background: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.3s ease;
            gap: 8px;
            font-size: 14px;
        }
        
        .btn:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 61, 130, 0.2);
        }
        
        .btn-secondary {
            background: var(--border-color);
            color: var(--text-primary);
        }
        
        .btn-secondary:hover {
            background: var(--text-secondary);
            color: white;
        }
        
        .btn-small {
            padding: 8px 12px;
            font-size: 12px;
            margin-right: 5px;
        }
        
        .btn-danger {
            background: #E74C3C;
        }
        
        .btn-danger:hover {
            background: #C0392B;
        }
    </style>
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- SIDEBAR -->
        <aside class="admin-sidebar">
            <div style="margin-bottom: 30px;">
                <h2 style="font-size: 24px; margin-bottom: 10px;">
                    E-Shop Admin
                </h2>
            </div>
            <nav>
                <a href="index.php"><i class="fas fa-dashboard"></i> Dashboard</a>
                <a href="products.php" class="active"><i class="fas fa-boxes"></i> Products</a>
                <a href="categories.php"><i class="fas fa-tags"></i> Categories</a>
                <a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
                <a href="users.php"><i class="fas fa-users"></i> Users</a>
                <hr style="border: none; border-top: 1px solid rgba(255,255,255,0.1); margin: 20px 0;">
                <a href="../backend/api/logout.php"><i class="fas fa-logout"></i> Logout</a>
            </nav>
        </aside>
        
        <!-- CONTENT -->
        <div class="admin-content">
            <div class="admin-header">
                <h1>Manage Products</h1>
                <a href="products.php?add=1" class="btn">
                    <i class="fas fa-plus"></i> Add New Product
                </a>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if ($_GET['add'] ?? false): ?>
                <!-- ADD/EDIT FORM -->
                <div class="form-container">
                    <h2><?php echo $edit_id ? 'Edit Product' : 'Add New Product'; ?></h2>
                    
                    <form method="POST" action="" style="max-width: 600px;">
                        <input type="hidden" name="action" value="save">
                        <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                        
                        <div class="form-group">
                            <label><i class="fas fa-box"></i> Product Name *</label>
                            <input type="text" name="name" placeholder="Enter product name" required value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-tag"></i> Category *</label>
                            <select name="category_id" required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" 
                                            <?php echo $product && $product['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-dollar-sign"></i> Price *</label>
                                <input type="number" name="price" step="0.01" placeholder="0.00" required value="<?php echo $product['price'] ?? ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label><i class="fas fa-percent"></i> Discount Price</label>
                                <input type="number" name="discount_price" step="0.01" placeholder="0.00" value="<?php echo $product['discount_price'] ?? ''; ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-cubes"></i> Stock Quantity *</label>
                            <input type="number" name="quantity" placeholder="0" required value="<?php echo $product['quantity'] ?? ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-align-left"></i> Description</label>
                            <textarea name="description" placeholder="Enter product description" style="min-height: 120px;"></textarea>
                        </div>
                        
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn"><i class="fas fa-save"></i> Save Product</button>
                            <a href="products.php" class="btn btn-secondary" style="text-decoration: none;"><i class="fas fa-times"></i> Cancel</a>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <!-- PRODUCTS TABLE -->
                <div class="products-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($allProducts as $prod): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($prod['name']); ?></td>
                                    <td><?php echo htmlspecialchars($prod['category_name']); ?></td>
                                    <td><?php echo formatCurrency($prod['price']); ?></td>
                                    <td><?php echo $prod['quantity']; ?></td>
                                    <td>
                                        <span class="status-badge" style="background-color: <?php echo $prod['is_active'] ? '#d4edda' : '#f8d7da'; ?>;">
                                            <?php echo $prod['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="products.php?edit=<?php echo $prod['id']; ?>" class="btn btn-small">Edit</a>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this product?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $prod['id']; ?>">
                                            <button type="submit" class="btn btn-small btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
