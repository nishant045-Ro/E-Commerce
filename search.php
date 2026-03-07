<?php
require_once 'backend/includes/config.php';
require_once 'backend/includes/helpers.php';
require_once 'backend/api/classes.php';

$query = $_GET['q'] ?? '';
$results = [];

if ($query) {
    $results = $products->search($query);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - E-Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/light-blue.css">
    <style>
        /* Walmart-Style Search Results */
        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .search-results {
            animation: slideInUp 0.6s ease-out;
        }

        .section-title {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 30px;
            color: var(--dark-color);
            position: relative;
        }

        .results-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.08) 100%);
            border-radius: 8px;
            border-left: 4px solid var(--primary-color);
        }

        .results-count {
            font-size: 15px;
            color: var(--gray);
            font-weight: 600;
        }

        .results-highlight {
            font-size: 16px;
            font-weight: 700;
            color: var(--primary-color);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .product-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border: 1px solid var(--light-color);
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(102, 51, 153, 0.15);
            border-color: var(--primary-color);
        }

        .product-image {
            width: 100%;
            height: 200px;
            overflow: hidden;
            background-color: var(--light-color);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.08);
        }

        .product-info {
            padding: 15px;
        }

        .product-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 10px;
            min-height: 40px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-price {
            margin-bottom: 12px;
        }

        .product-price .price {
            font-size: 18px;
            font-weight: 800;
            color: var(--primary-color);
            display: block;
            margin-bottom: 4px;
        }

        .product-price .savings {
            font-size: 12px;
            color: #28a745;
            font-weight: 700;
            background: rgba(40, 167, 69, 0.1);
            padding: 3px 8px;
            border-radius: 3px;
            display: inline-block;
        }

        .product-actions {
            display: flex;
            gap: 8px;
        }

        .product-actions .btn {
            flex: 1;
            padding: 10px;
            font-size: 12px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
        }

        .product-actions .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 51, 153, 0.3);
        }

        .empty-state {
            text-align: center;
            padding: 80px 40px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            border-radius: 12px;
        }

        .empty-state i {
            font-size: 100px;
            color: rgba(102, 51, 153, 0.2);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 10px;
        }

        .empty-state p {
            color: var(--gray);
            margin-bottom: 30px;
            font-size: 15px;
        }

        .empty-state .btn {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 12px 30px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .empty-state .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 51, 153, 0.3);
        }

        .breadcrumb {
            margin-bottom: 30px;
            font-size: 13px;
            color: var(--gray);
        }

        .breadcrumb a {
            color: var(--primary-color);
            text-decoration: none;
            margin: 0 4px;
            font-weight: 600;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 15px;
            }

            .results-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header>
        <div class="navbar">
            <a href="index.php" class="logo"><i class="fas fa-shopping-bag"></i> E-Shop</a>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
            </ul>
        </div>
    </header>

    <!-- SEARCH RESULTS -->
    <section class="section">
        <div class="container">
            <div class="breadcrumb">
                <a href="index.php">Home</a> / <span>Search Results</span>
            </div>

            <h2 class="section-title">
                🔍 Search Results for "<?php echo htmlspecialchars($query); ?>"
            </h2>
            
            <?php if (empty($results)): ?>
                <div class="empty-state">
                    <i class="fas fa-search"></i>
                    <h3>No products found</h3>
                    <p>We couldn't find any products matching "<?php echo htmlspecialchars($query); ?>"<br>Try using different keywords</p>
                    <a href="products.php" class="btn">Browse All Products</a>
                </div>
            <?php else: ?>
                <div class="results-info">
                    <div class="results-count">
                        Found <span class="results-highlight"><?php echo count($results); ?></span> product<?php echo count($results) !== 1 ? 's' : ''; ?>
                    </div>
                </div>
                <div class="products-grid">
                    <?php foreach ($results as $product): 
                        $colors = ['667eea', '764ba2', 'FF6B6B', '28a745', 'FFA500', '17a2b8'];
                        $color = $colors[$product['id'] % count($colors)];
                    ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="assets/images/placeholder.php?w=200&h=200&text=<?php echo urlencode($product['name']); ?>&color=<?php echo $color; ?>&icon=box" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php if ($product['discount_price']): 
                                    $discount = round(((($product['price'] - $product['discount_price']) / $product['price']) * 100));
                                ?>
                                    <div style="position: absolute; top: 10px; right: 10px; background: linear-gradient(135deg, #FF6B6B, #FF8E72); color: white; padding: 8px 12px; border-radius: 6px; font-weight: 700; font-size: 12px;">-<?php echo $discount; ?>%</div>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <div class="product-price">
                                    <span class="price">
                                        <?php echo formatCurrency($product['discount_price'] ?? $product['price']); ?>
                                    </span>
                                    <?php if ($product['discount_price']): ?>
                                        <span class="savings">Save <?php echo $discount; ?>%</span>
                                    <?php endif; ?>
                                </div>
                                <div class="product-actions">
                                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-bottom">
            <p>&copy; 2026 E-Shop. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
