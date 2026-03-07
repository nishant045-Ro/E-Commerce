<?php
require_once 'backend/includes/config.php';
require_once 'backend/includes/helpers.php';
require_once 'backend/api/classes.php';

$page = $_GET['page'] ?? 1;
$category_id = $_GET['category'] ?? 0;
$sort = $_GET['sort'] ?? 'newest';
$min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
$max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 10000;
$rating_filter = $_GET['rating'] ?? 0;
$search_query = $_GET['search'] ?? '';
$view_type = $_GET['view'] ?? 'grid'; // grid or list

// Get all products or filtered by category
if ($category_id) {
    $allProducts = $products->getByCategory($category_id);
} else {
    $allProducts = $products->getAll();
}

// Apply search filter
if ($search_query) {
    $search_query_lower = strtolower($search_query);
    $allProducts = array_filter($allProducts, function($product) use ($search_query_lower) {
        return strpos(strtolower($product['name']), $search_query_lower) !== false || 
               strpos(strtolower($product['description']), $search_query_lower) !== false;
    });
}

// Apply price filter
$allProducts = array_filter($allProducts, function($product) use ($min_price, $max_price) {
    $price = $product['discount_price'] ?? $product['price'];
    return $price >= $min_price && $price <= $max_price;
});

// Apply rating filter
if ($rating_filter > 0) {
    $allProducts = array_filter($allProducts, function($product) use ($rating_filter) {
        return round($product['rating']) >= $rating_filter;
    });
}

// Sorting logic
switch ($sort) {
    case 'price_low':
        usort($allProducts, fn($a, $b) => ($a['discount_price'] ?? $a['price']) - ($b['discount_price'] ?? $b['price']));
        break;
    case 'price_high':
        usort($allProducts, fn($a, $b) => ($b['discount_price'] ?? $b['price']) - ($a['discount_price'] ?? $a['price']));
        break;
    case 'rating':
        usort($allProducts, fn($a, $b) => $b['rating'] - $a['rating']);
        break;
    case 'best_seller':
        usort($allProducts, fn($a, $b) => ($b['reviews_count'] ?? 0) - ($a['reviews_count'] ?? 0));
        break;
    case 'oldest':
        usort($allProducts, fn($a, $b) => strtotime($a['created_at']) - strtotime($b['created_at']));
        break;
    default: // newest
        usort($allProducts, fn($a, $b) => strtotime($b['created_at']) - strtotime($a['created_at']));
}

// Pagination
$items_per_page = $view_type === 'list' ? 10 : 12;
$total_pages = ceil(count($allProducts) / $items_per_page);
$page = max(1, min($page, $total_pages));
$offset = ($page - 1) * $items_per_page;
$pageProducts = array_slice($allProducts, $offset, $items_per_page);

// Get categories for filter
$categories = $db->getRows("SELECT * FROM categories WHERE is_active = 1");

// Get price range for filter
$price_range = $db->getRow("SELECT MIN(COALESCE(discount_price, price)) as min_price, MAX(COALESCE(discount_price, price)) as max_price FROM products WHERE is_active = 1");
$min_product_price = $price_range['min_price'] ?? 0;
$max_product_price = $price_range['max_price'] ?? 10000;

// Get active filters count
$active_filters = 0;
if ($category_id) $active_filters++;
if ($min_price > $min_product_price) $active_filters++;
if ($max_price < $max_product_price) $active_filters++;
if ($rating_filter > 0) $active_filters++;
if ($search_query) $active_filters++;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $search_query ? "Search Results: " . htmlspecialchars($search_query) : "Products"; ?> - E-Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/light-blue.css">
    <style>
        .breadcrumbs {
            background-color: #F5F8FB;
            padding: 15px 0;
            margin-bottom: 30px;
            border-radius: 5px;
        }
        .breadcrumbs a, .breadcrumbs span {
            color: var(--gray);
            text-decoration: none;
            font-size: 14px;
            margin: 0 10px;
        }
        .breadcrumbs a:hover {
            color: var(--primary-color);
        }
        .active-filters {
            background-color: #fff3cd;
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .active-filters .filter-tag {
            background-color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid var(--light-color);
        }
        .active-filters .filter-tag .remove {
            cursor: pointer;
            font-weight: bold;
            color: var(--primary-color);
        }
        .filters-sidebar {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 2px solid var(--light-color);
            height: fit-content;
            position: sticky;
            top: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .filters-sidebar h3 {
            font-size: 16px;
            font-weight: 700;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 12px;
            margin-bottom: 15px;
        }
        .filter-group {
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--light-color);
        }
        .filter-group:last-child {
            border-bottom: none;
        }
        .filter-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 15px;
            text-transform: uppercase;
        }
        .filter-checkbox {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-bottom: 10px;
            cursor: pointer;
            font-size: 14px;
        }
        .filter-checkbox input {
            cursor: pointer;
            width: 16px;
            height: 16px;
        }
        .price-slider-container {
            margin-top: 15px;
        }
        .price-inputs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 15px;
        }
        .price-input {
            padding: 8px;
            border: 1px solid var(--light-color);
            border-radius: 5px;
            font-size: 12px;
        }
        .reset-filters {
            width: 100%;
            padding: 10px;
            background-color: var(--light-color);
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            color: var(--dark-color);
            margin-top: 15px;
            transition: var(--transition);
        }
        .reset-filters:hover {
            background-color: var(--primary-color);
            color: white;
        }
        .products-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid var(--light-color);
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .toolbar-left {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .toolbar-right {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .view-toggle {
            display: flex;
            gap: 5px;
        }
        .view-toggle button {
            padding: 8px 12px;
            border: 1px solid var(--light-color);
            background: white;
            cursor: pointer;
            border-radius: 5px;
            transition: var(--transition);
            font-size: 14px;
        }
        .view-toggle button.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        .view-toggle button:hover {
            border-color: var(--primary-color);
        }
        .products-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .product-list-item {
            display: grid;
            grid-template-columns: 150px 1fr 200px;
            gap: 20px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            border: 1px solid var(--light-color);
            align-items: center;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .product-list-item:hover {
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }
        .product-list-image {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }
        .product-list-info h3 {
            margin-bottom: 10px;
            font-size: 16px;
        }
        .product-list-info p {
            font-size: 12px;
            color: var(--gray);
            margin-bottom: 10px;
            line-height: 1.6;
        }
        .product-list-rating {
            margin-bottom: 10px;
            font-size: 14px;
        }
        .product-list-actions {
            display: flex;
            gap: 10px;
            flex-direction: column;
            align-items: stretch;
        }
        .no-products {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 10px;
        }
        .no-products i {
            font-size: 60px;
            color: var(--light-color);
            margin-bottom: 20px;
        }
        .no-products h3 {
            color: var(--gray);
            margin-bottom: 10px;
        }
        .compare-button {
            padding: 5px 10px;
            font-size: 12px;
            background: transparent;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            border-radius: 5px;
            cursor: pointer;
            transition: var(--transition);
        }
        .compare-button:hover {
            background: var(--primary-color);
            color: white;
        }
        .compare-button.selected {
            background: var(--primary-color);
            color: white;
        }
        .filter-counter {
            background: var(--primary-color);
            color: white;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 12px;
            margin-left: 5px;
        }
        .stock-status {
            font-size: 12px;
            font-weight: 700;
            padding: 8px 12px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .stock-status.in-stock {
            background: linear-gradient(135deg, rgba(40, 167, 69, 0.15) 0%, rgba(40, 167, 69, 0.05) 100%);
            color: #155724;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }
        .stock-status.low-stock {
            background: linear-gradient(135deg, rgba(255, 193, 7, 0.15) 0%, rgba(255, 193, 7, 0.05) 100%);
            color: #856404;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }
        .stock-status.out-of-stock {
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.15) 0%, rgba(220, 53, 69, 0.05) 100%);
            color: #721c24;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }
        .product-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: linear-gradient(135deg, #FF6B6B 0%, #FF8E72 100%);
            color: white;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(255, 107, 107, 0.3);
            animation: slideInRight 0.6s ease-out;
        }
        @keyframes slideInRight {
            from {
                transform: translateX(30px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        .walmart-price-display {
            text-align: center;
            margin: 10px 0;
        }
        .walmart-price-current {
            display: block;
            font-size: 20px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 4px;
        }
        .walmart-price-original {
            display: block;
            font-size: 13px;
            color: var(--gray);
            text-decoration: line-through;
            margin-bottom: 6px;
        }
        .walmart-price-savings {
            display: block;
            font-size: 12px;
            color: #28a745;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header>
        <div class="navbar">
            <a href="index.php" class="logo">
                <i class="fas fa-shopping-bag"></i> E-Shop
            </a>
            
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li class="nav-icon search-icon"><i class="fas fa-search"></i></li>
                <li class="nav-icon cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-badge">0</span>
                </li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="backend/api/logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
        <!-- Search Bar -->
        <div class="search-bar" id="search-bar">
            <input type="text" class="search-input" placeholder="Search products...">
        </div>
    </header>

    <!-- BREADCRUMBS -->
    <section class="container">
        <div class="breadcrumbs">
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
            <span>/</span>
            <a href="products.php">Products</a>
            <?php if ($category_id): 
                $cat = $db->getRow("SELECT name FROM categories WHERE id = " . intval($category_id));
            ?>
                <span>/</span>
                <span><?php echo htmlspecialchars($cat['name']); ?></span>
            <?php endif; ?>
            <?php if ($search_query): ?>
                <span>/</span>
                <span>Search: "<?php echo htmlspecialchars($search_query); ?>"</span>
            <?php endif; ?>
        </div>
    </section>

    <!-- PRODUCTS PAGE -->
    <section class="section">
        <div class="container">
            <div style="display: grid; grid-template-columns: 250px 1fr; gap: 30px;">
                <!-- SIDEBAR FILTERS -->
                <aside>
                    <div class="filters-sidebar">
                        <h3 style="margin-bottom: 20px; color: var(--dark-color);">
                            <i class="fas fa-filter"></i> Filters
                            <?php if ($active_filters > 0): ?>
                                <span class="filter-counter"><?php echo $active_filters; ?></span>
                            <?php endif; ?>
                        </h3>
                        
                        <!-- Clear Filters -->
                        <?php if ($active_filters > 0): ?>
                            <a href="products.php" class="reset-filters">
                                <i class="fas fa-redo"></i> Clear All Filters
                            </a>
                        <?php endif; ?>
                        
                        <!-- Categories Filter -->
                        <div class="filter-group">
                            <h4 class="filter-title"><i class="fas fa-list"></i> Categories</h4>
                            <div class="filter-checkbox">
                                <input type="checkbox" id="cat-all" onchange="location.href='products.php?sort=<?php echo $sort; ?>';" <?php echo $category_id == 0 ? 'checked' : ''; ?>>
                                <label for="cat-all" style="cursor: pointer;">All Products</label>
                            </div>
                            <?php foreach ($categories as $cat): ?>
                                <div class="filter-checkbox">
                                    <input type="checkbox" id="cat-<?php echo $cat['id']; ?>" 
                                           onchange="location.href='products.php?category=<?php echo $cat['id']; ?>&sort=<?php echo $sort; ?>';"
                                           <?php echo $category_id == $cat['id'] ? 'checked' : ''; ?>>
                                    <label for="cat-<?php echo $cat['id']; ?>" style="cursor: pointer;">
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Price Range Filter -->
                        <div class="filter-group">
                            <h4 class="filter-title"><i class="fas fa-tag"></i> Price Range</h4>
                            <div class="price-inputs">
                                <input type="number" class="price-input" id="min-price" placeholder="Min" value="<?php echo $min_price; ?>">
                                <input type="number" class="price-input" id="max-price" placeholder="Max" value="<?php echo $max_price; ?>">
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-top: 10px; font-size: 12px; color: var(--gray);">
                                <span><?php echo formatCurrency($min_product_price); ?></span>
                                <span><?php echo formatCurrency($max_product_price); ?></span>
                            </div>
                            <button onclick="applyPriceFilter();" style="width: 100%; padding: 8px; margin-top: 10px; background-color: var(--primary-color); color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 12px; font-weight: 600;">
                                Apply Price
                            </button>
                        </div>
                        
                        <!-- Rating Filter -->
                        <div class="filter-group">
                            <h4 class="filter-title"><i class="fas fa-star"></i> Rating</h4>
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <div class="filter-checkbox">
                                    <input type="checkbox" id="rating-<?php echo $i; ?>" 
                                           onchange="location.href='products.php?rating=<?php echo $i; ?><?php echo $category_id ? '&category=' . $category_id : ''; ?>&sort=<?php echo $sort; ?>';"
                                           <?php echo $rating_filter == $i ? 'checked' : ''; ?>>
                                    <label for="rating-<?php echo $i; ?>" style="cursor: pointer; display: flex; align-items: center; gap: 5px;">
                                        <?php for ($j = 0; $j < $i; $j++): ?>
                                            <i class="fas fa-star" style="color: var(--warning); font-size: 12px;"></i>
                                        <?php endfor; ?>
                                        <span style="font-weight: 600;"><?php echo $i; ?> & Up</span>
                                    </label>
                                </div>
                            <?php endfor; ?>
                        </div>
                        
                        <!-- Stock Filter -->
                        <div class="filter-group">
                            <h4 class="filter-title"><i class="fas fa-boxes"></i> Stock</h4>
                            <div class="filter-checkbox">
                                <input type="checkbox" id="stock-in">
                                <label for="stock-in" style="cursor: pointer;">In Stock</label>
                            </div>
                            <div class="filter-checkbox">
                                <input type="checkbox" id="stock-low">
                                <label for="stock-low" style="cursor: pointer;">Low Stock</label>
                            </div>
                        </div>
                    </div>
                </aside>
                
                <!-- PRODUCTS GRID -->
                <div>
                    <!-- Active Filters Display -->
                    <?php if ($active_filters > 0): ?>
                        <div class="active-filters">
                            <strong>Active Filters:</strong>
                            <?php if ($category_id): 
                                $cat = $db->getRow("SELECT name FROM categories WHERE id = " . intval($category_id));
                            ?>
                                <div class="filter-tag">
                                    Category: <?php echo htmlspecialchars($cat['name']); ?>
                                    <span class="remove" onclick="location.href='products.php?sort=<?php echo $sort; ?>';">×</span>
                                </div>
                            <?php endif; ?>
                            <?php if ($min_price > $min_product_price): ?>
                                <div class="filter-tag">
                                    Min Price: <?php echo formatCurrency($min_price); ?>
                                    <span class="remove" onclick="document.getElementById('min-price').value = '0'; applyPriceFilter();">×</span>
                                </div>
                            <?php endif; ?>
                            <?php if ($max_price < $max_product_price): ?>
                                <div class="filter-tag">
                                    Max Price: <?php echo formatCurrency($max_price); ?>
                                    <span class="remove" onclick="document.getElementById('max-price').value = '10000'; applyPriceFilter();">×</span>
                                </div>
                            <?php endif; ?>
                            <?php if ($rating_filter > 0): ?>
                                <div class="filter-tag">
                                    Rating: <?php echo $rating_filter; ?>+ Stars
                                    <span class="remove" onclick="location.href='products.php?sort=<?php echo $sort; ?><?php echo $category_id ? '&category=' . $category_id : ''; ?>';">×</span>
                                </div>
                            <?php endif; ?>
                            <?php if ($search_query): ?>
                                <div class="filter-tag">
                                    Search: "<?php echo htmlspecialchars($search_query); ?>"
                                    <span class="remove" onclick="location.href='products.php';">×</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Toolbar -->
                    <div class="products-toolbar">
                        <div class="toolbar-left">
                            <span style="color: var(--gray); font-weight: 600;">
                                <i class="fas fa-info-circle"></i> 
                                <?php echo count($allProducts); ?> products found
                            </span>
                        </div>
                        <div class="toolbar-right">
                            <select onchange="location.href='products.php?sort=' + this.value + '<?php echo $category_id ? '&category=' . $category_id : ''; ?>&view=<?php echo $view_type; ?>';" 
                                    style="padding: 8px 12px; border: 1px solid var(--light-color); border-radius: 5px; font-size: 14px;">
                                <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest</option>
                                <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                                <option value="rating" <?php echo $sort === 'rating' ? 'selected' : ''; ?>>Best Rating</option>
                                <option value="best_seller" <?php echo $sort === 'best_seller' ? 'selected' : ''; ?>>Best Seller</option>
                                <option value="oldest" <?php echo $sort === 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
                            </select>
                            <div class="view-toggle">
                                <button class="<?php echo $view_type === 'grid' ? 'active' : ''; ?>" 
                                        onclick="location.href='products.php?view=grid<?php echo $category_id ? '&category=' . $category_id : ''; ?>&sort=<?php echo $sort; ?>';" 
                                        title="Grid View">
                                    <i class="fas fa-th"></i>
                                </button>
                                <button class="<?php echo $view_type === 'list' ? 'active' : ''; ?>" 
                                        onclick="location.href='products.php?view=list<?php echo $category_id ? '&category=' . $category_id : ''; ?>&sort=<?php echo $sort; ?>';" 
                                        title="List View">
                                    <i class="fas fa-list"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Products Display -->
                    <?php if (empty($pageProducts)): ?>
                        <div class="no-products">
                            <i class="fas fa-search"></i>
                            <h3>No products found</h3>
                            <p style="color: var(--gray); margin-bottom: 20px;">Try adjusting your filters or search criteria</p>
                            <a href="products.php" class="btn">Browse All Products</a>
                        </div>
                    <?php else: ?>
                        <?php if ($view_type === 'list'): ?>
                            <!-- LIST VIEW -->
                            <div class="products-list">
                                <?php foreach ($pageProducts as $product): 
                                    $colors = ['667eea', '764ba2', 'FF6B6B', '28a745', 'FFA500', '17a2b8'];
                                    $color = $colors[$product['id'] % count($colors)];
                                ?>
                                    <div class="product-list-item">
                                        <img src="assets/images/placeholder.php?w=150&h=150&text=<?php echo urlencode(substr($product['name'], 0, 15)); ?>&color=<?php echo $color; ?>&icon=box" 
                                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                             class="product-list-image">
                                        <div class="product-list-info">
                                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                            <?php if ($product['quantity'] > 0): ?>
                                                <div class="stock-status in-stock">
                                                    <i class="fas fa-check-circle"></i> In Stock (<?php echo $product['quantity']; ?>)
                                                </div>
                                            <?php else: ?>
                                                <div class="stock-status out-of-stock">
                                                    <i class="fas fa-times-circle"></i> Out of Stock
                                                </div>
                                            <?php endif; ?>
                                            <p><?php echo substr(htmlspecialchars($product['description']), 0, 100); ?>...</p>
                                            <div class="product-list-rating">
                                                <?php 
                                                    $rating = round($product['rating']);
                                                    for ($i = 0; $i < 5; $i++) {
                                                        if ($i < $rating) {
                                                            echo '<i class="fas fa-star" style="color: var(--warning); font-size: 12px;"></i>';
                                                        } else {
                                                            echo '<i class="far fa-star" style="color: var(--light-color); font-size: 12px;"></i>';
                                                        }
                                                    }
                                                ?>
                                                <span style="font-size: 12px; color: var(--gray);">(<?php echo $product['reviews_count']; ?> reviews)</span>
                                            </div>
                                        </div>
                                        <div class="product-list-actions">
                                            <div style="text-align: center;">
                                                <div class="walmart-price-display" style="margin-bottom: 15px;">
                                                    <div style="margin-bottom: 5px;">
                                                        <span class="walmart-price-current">
                                                            <?php echo formatCurrency($product['discount_price'] ?? $product['price']); ?>
                                                        </span>
                                                    </div>
                                                    <?php if ($product['discount_price']): 
                                                        $discount = round(((($product['price'] - $product['discount_price']) / $product['price']) * 100));
                                                    ?>
                                                        <div style="margin-bottom: 5px;">
                                                            <span class="walmart-price-original">
                                                                Was <?php echo formatCurrency($product['price']); ?>
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <span class="walmart-price-savings">
                                                                Save <?php echo $discount; ?>%
                                                            </span>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-small">
                                                <i class="fas fa-eye"></i> View Details
                                            </a>
                                            <button class="btn btn-small btn-secondary quick-add-btn" 
                                                    data-product-id="<?php echo $product['id']; ?>" 
                                                    <?php echo $product['quantity'] <= 0 ? 'disabled' : ''; ?>>
                                                <i class="fas fa-cart-plus"></i> Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <!-- GRID VIEW -->
                            <div class="products-grid">
                                <?php foreach ($pageProducts as $product): 
                                    $colors = ['667eea', '764ba2', 'FF6B6B', '28a745', 'FFA500', '17a2b8'];
                                    $color = $colors[$product['id'] % count($colors)];
                                ?>
                                    <div class="product-card">
                                        <div class="product-image" style="position: relative;">
                                            <img src="assets/images/placeholder.php?w=250&h=250&text=<?php echo urlencode($product['name']); ?>&color=<?php echo $color; ?>&icon=box" 
                                                 alt="<?php echo htmlspecialchars($product['name']); ?>">
                                            <?php if ($product['discount_price']): 
                                                $discount = round(((($product['price'] - $product['discount_price']) / $product['price']) * 100));
                                            ?>
                                                <div class="product-badge">-<?php echo $discount; ?>%</div>
                                            <?php endif; ?>
                                            <?php if ($product['quantity'] <= 0): ?>
                                                <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; border-radius: 10px;">
                                                    <span style="color: white; font-weight: bold; font-size: 18px;">Out of Stock</span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="product-info">
                                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                            <div class="product-rating">
                                                <?php 
                                                    $rating = round($product['rating']);
                                                    for ($i = 0; $i < 5; $i++) {
                                                        if ($i < $rating) {
                                                            echo '<i class="fas fa-star"></i>';
                                                        } else {
                                                            echo '<i class="far fa-star"></i>';
                                                        }
                                                    }
                                                ?>
                                                <span>(<?php echo $product['reviews_count']; ?>)</span>
                                            </div>
                                            <div class="product-price">
                                                <span class=\"walmart-price-current\" style=\"display: block; font-size: 18px; font-weight: 700; color: var(--primary-color); margin-bottom: 4px;\">
                                                    <?php echo formatCurrency($product['discount_price'] ?? $product['price']); ?>
                                                </span>
                                                <?php if ($product['discount_price']): 
                                                    $discount = round(((($product['price'] - $product['discount_price']) / $product['price']) * 100));
                                                ?>
                                                    <span class=\"walmart-price-original\" style=\"display: block; font-size: 11px; color: var(--gray); text-decoration: line-through; margin-bottom: 4px;\">
                                                        Was <?php echo formatCurrency($product['price']); ?>
                                                    </span>
                                                    <span class=\"walmart-price-savings\" style=\"display: block; font-size: 11px; color: #28a745; font-weight: 700;\">
                                                        Save <?php echo $discount; ?>%
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="product-actions">
                                                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-small">
                                                    View
                                                </a>
                                                <button class="btn btn-small btn-secondary quick-add-btn" 
                                                        data-product-id="<?php echo $product['id']; ?>"
                                                        <?php echo $product['quantity'] <= 0 ? 'disabled' : ''; ?>>
                                                    <i class="fas fa-cart-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <!-- PAGINATION -->
                    <?php if ($total_pages > 1): ?>
                        <div class="pagination" style="margin-top: 40px;">
                            <?php if ($page > 1): ?>
                                <a href="products.php?page=1<?php echo "&category=$category_id&sort=$sort&view=$view_type"; ?>">
                                    <i class="fas fa-chevron-left"></i> First
                                </a>
                                <a href="products.php?page=<?php echo $page - 1; ?><?php echo "&category=$category_id&sort=$sort&view=$view_type"; ?>">
                                    <i class="fas fa-chevron-left"></i> Prev
                                </a>
                            <?php endif; ?>
                            
                            <?php 
                            $start_page = max(1, $page - 2);
                            $end_page = min($total_pages, $page + 2);
                            if ($start_page > 1): ?>
                                <span style="padding: 10px;">...</span>
                            <?php endif; ?>
                            
                            <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                                <a href="products.php?page=<?php echo $i; ?><?php echo "&category=$category_id&sort=$sort&view=$view_type"; ?>" 
                                   class="<?php echo $i === $page ? 'active' : ''; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; ?>
                            
                            <?php if ($end_page < $total_pages): ?>
                                <span style="padding: 10px;">...</span>
                            <?php endif; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <a href="products.php?page=<?php echo $page + 1; ?><?php echo "&category=$category_id&sort=$sort&view=$view_type"; ?>">
                                    Next <i class="fas fa-chevron-right"></i>
                                </a>
                                <a href="products.php?page=<?php echo $total_pages; ?><?php echo "&category=$category_id&sort=$sort&view=$view_type"; ?>">
                                    Last <i class="fas fa-chevron-right"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>About E-Shop</h3>
                <p>Your trusted online shopping destination with quality products and excellent service.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="cart.php">Cart</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <p>Email: support@eshop.com</p>
                <p>Phone: 1-800-ESHOP-123</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 E-Shop. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function applyPriceFilter() {
            const min = document.getElementById('min-price').value || 0;
            const max = document.getElementById('max-price').value || 10000;
            const category = new URLSearchParams(window.location.search).get('category') || 0;
            const sort = new URLSearchParams(window.location.search).get('sort') || 'newest';
            const view = new URLSearchParams(window.location.search).get('view') || 'grid';
            window.location.href = `products.php?min_price=${min}&max_price=${max}&category=${category}&sort=${sort}&view=${view}`;
        }

        // Enter key on price inputs
        document.addEventListener('DOMContentLoaded', function() {
            const minInput = document.getElementById('min-price');
            const maxInput = document.getElementById('max-price');
            if (minInput) minInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') applyPriceFilter();
            });
            if (maxInput) maxInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') applyPriceFilter();
            });

            // Search functionality
            const searchInputs = document.querySelectorAll('.search-input');
            searchInputs.forEach(input => {
                input.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        const query = this.value;
                        window.location.href = `products.php?search=${encodeURIComponent(query)}`;
                    }
                });
            });
        });
    </script>

    <script src="assets/js/main.js"></script>
</body>
</html>
