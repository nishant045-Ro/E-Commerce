<?php
require_once '../backend/includes/config.php';
require_once '../backend/includes/helpers.php';
require_once '../backend/includes/auth.php';
require_once '../backend/api/classes.php';

requireAdmin();

// Get all categories
$allCategories = $db->getRows("SELECT * FROM categories");

// Handle add/edit category
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'save') {
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $id = $_POST['id'] ?? 0;
        
        if (!$name) {
            echo '<div class="alert alert-danger">Category name is required</div>';
        } elseif ($id) {
            $db->query("UPDATE categories SET name = '" . $db->escape($name) . "', 
                      description = '" . $db->escape($description) . "' WHERE id = " . intval($id));
            header('Refresh: 1; url=categories.php');
        } else {
            $db->query("INSERT INTO categories (name, description, slug, is_active) 
                      VALUES ('" . $db->escape($name) . "', '" . $db->escape($description) . "', 
                              '" . strtolower(str_replace(' ', '-', $name)) . "', 1)");
            header('Refresh: 1; url=categories.php');
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        $db->query("DELETE FROM categories WHERE id = " . intval($id));
        header('Refresh: 1; url=categories.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories Management - E-Shop Admin</title>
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
            color: white;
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
        
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .category-card {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 10px rgba(0, 61, 130, 0.08);
            transition: all 0.3s ease;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            border-color: var(--secondary-color);
            box-shadow: 0 8px 20px rgba(0, 99, 216, 0.12);
        }
        
        .category-card h3 {
            color: var(--primary-color);
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .category-card p {
            color: var(--text-secondary);
            margin-bottom: 15px;
            font-size: 13px;
            line-height: 1.6;
        }
        
        .category-card .buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 16px;
            background: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.3s ease;
            font-size: 13px;
        }
        
        .btn:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 61, 130, 0.2);
        }
        
        .btn-small {
            padding: 8px 12px;
            font-size: 12px;
        }
        
        .btn-danger {
            background: #E74C3C;
        }
        
        .btn-danger:hover {
            background: #C0392B;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }
        
        .modal-content {
            background-color: var(--card-bg);
            margin: 10% auto;
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--border-color);
        }
        
        .modal-header h2 {
            color: var(--primary-color);
            margin: 0;
            font-weight: 700;
        }
        
        .close-modal {
            font-size: 28px;
            font-weight: bold;
            color: var(--text-secondary);
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .close-modal:hover {
            color: var(--primary-color);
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
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-family: inherit;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(0, 153, 216, 0.1);
        }
    </style>
    </style>
</head>
<body>
    <div class="admin-container">
        <aside class="admin-sidebar">
            <h2 style="font-size: 22px; margin-bottom: 30px;">E-Shop Admin</h2>
            <nav>
                <a href="index.php"><i class="fas fa-chart-line"></i> Dashboard</a>
                <a href="products.php"><i class="fas fa-boxes"></i> Products</a>
                <a href="categories.php" class="active"><i class="fas fa-tags"></i> Categories</a>
                <a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
                <a href="users.php"><i class="fas fa-users"></i> Users</a>
                <hr style="border: none; border-top: 1px solid rgba(255,255,255,0.1); margin: 20px 0;">
                <a href="../backend/api/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </aside>
        
        <div class="admin-content">
            <div class="admin-header">
                <h1>Manage Categories</h1>
                <button onclick="openCategoryModal()" class="btn"><i class="fas fa-plus"></i> Add Category</button>
            </div>
            
            <div class="categories-grid">
                <?php foreach ($allCategories as $cat): ?>
                    <div class="category-card">
                        <h3><?php echo htmlspecialchars($cat['name']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($cat['description'] ?? '', 0, 50)); ?>...</p>
                        <div class="buttons">
                            <button class="btn btn-small" onclick="editCategory(<?php echo $cat['id']; ?>, '<?php echo htmlspecialchars($cat['name']); ?>')">Edit</button>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this category?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                                <button type="submit" class="btn btn-small btn-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="categoryModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add New Category</h2>
                <span class="close-modal" onclick="closeCategoryModal()">&times;</span>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" id="categoryId" value="0">
                
                <div class="form-group">
                    <label>Category Name *</label>
                    <input type="text" name="name" id="categoryName" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" id="categoryDesc"></textarea>
                </div>
                
                <button type="submit" class="btn">Save Category</button>
            </form>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function openCategoryModal() {
            document.getElementById('categoryId').value = '0';
            document.getElementById('categoryName').value = '';
            document.getElementById('categoryDesc').value = '';
            document.getElementById('modalTitle').textContent = 'Add New Category';
            openModal('categoryModal');
        }
        
        function editCategory(id, name) {
            document.getElementById('categoryId').value = id;
            document.getElementById('categoryName').value = name;
            document.getElementById('modalTitle').textContent = 'Edit Category';
            openModal('categoryModal');
        }
        
        function closeCategoryModal() {
            closeModal('categoryModal');
        }
    </script>
</body>
</html>
