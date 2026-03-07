<?php
require_once 'backend/includes/config.php';
require_once 'backend/includes/helpers.php';
require_once 'backend/includes/auth.php';
require_once 'backend/api/classes.php';

// Get featured products
$featuredProducts = $products->getFeatured(8);
$allProducts = $products->getAll(12);

// Get categories
$categories = $db->getRows("SELECT * FROM categories WHERE is_active = 1 LIMIT 6");

// Get best sellers (products with most reviews)
$bestSellers = $products->getAll(6);
usort($bestSellers, fn($a, $b) => ($b['reviews_count'] ?? 0) - ($a['reviews_count'] ?? 0));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Shop - Premium Online Store | Best Deals & Offers</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/light-blue.css">
    <style>
        /* Minimal animations for dark modern theme */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Section specific styles */
        .categories-section {
            padding: 50px 0;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .category-card {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 8px rgba(0, 61, 130, 0.06);
        }

        .category-card:hover {
            transform: translateY(-5px);
            border-color: var(--secondary-color);
            background: #F5F8FB;
            box-shadow: 0 8px 20px rgba(0, 99, 216, 0.12);
        }

        .category-card i {
            font-size: 36px;
            margin-bottom: 12px;
            display: block;
            color: var(--primary-color);
        }

        .category-card h4 {
            font-size: 14px;
            font-weight: 600;
        }

        /* Promotional Banners */
        .promo-banners {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 50px;
        }
        .promo-banner {
            background: linear-gradient(135deg, #FF6B6B 0%, #FF8E72 100%);
            padding: 40px;
            border-radius: 15px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
            min-height: 250px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            cursor: pointer;
            border: 2px solid transparent;
        }
        .promo-banner:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
            z-index: 1;
        }
        .promo-banner:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 50px rgba(255, 107, 107, 0.4);
            border-color: rgba(255,255,255,0.3);
        }
        .promo-banner:hover:before {
            transform: translateX(100%);
        }
        .promo-banner:hover h3 {
            animation: pulse 0.6s ease-in-out;
        }
        .promo-banner.green {
            background: linear-gradient(135deg, #27AE60 0%, #2ECC71 100%);
        }
        .promo-banner.blue {
            background: linear-gradient(135deg, #2980B9 0%, #3498DB 100%);
        }
        .promo-banner h3 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
        }
        .promo-banner p {
            font-size: 14px;
            margin-bottom: 20px;
            opacity: 0.95;
            position: relative;
            z-index: 2;
        }
        .promo-banner .discount-badge {
            display: inline-block;
            background: rgba(255,255,255,0.3);
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            margin-bottom: 15px;
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
        }
        .promo-banner:hover .discount-badge {
            background: rgba(255,255,255,0.5);
            transform: scale(1.1);
        }

        /* Features Section Enhanced */
        .features-enhanced {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
            padding: 40px 0;
        }
        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }
        .feature-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            transform: scaleX(0);
            transition: transform 0.4s ease;
            transform-origin: left;
        }
        .feature-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15), 0 0 30px rgba(102, 51, 153, 0.15);
            border-color: var(--light-color);
        }
        .feature-card:hover:before {
            transform: scaleX(1);
        }
        .feature-card:hover i {
            animation: float 0.6s ease-in-out;
            transform: scale(1.2) rotateZ(10deg);
        }

        /* Minimal animations for dark modern theme */
        .features-enhanced {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
            padding: 40px 0;
        }

        .feature-card {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-color);
            background: #252d3d;
        }

        .feature-card i {
            font-size: 36px;
            color: var(--primary-color);
            margin-bottom: 15px;
            display: block;
        }

        .feature-card h3 {
            font-size: 16px;
            margin-bottom: 10px;
            color: var(--text-primary);
        }

        .feature-card p {
            font-size: 13px;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        /* Testimonials Section */
        .testimonials-section {
            padding: 50px 0;
            margin: 50px 0;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .testimonial-card {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-color);
            background: #252d3d;
        }

        .testimonial-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .testimonial-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
        }

        .testimonial-info h4 {
            margin: 0;
            font-size: 14px;
            color: var(--text-primary);
        }

        .testimonial-info p {
            margin: 0;
            font-size: 12px;
            color: var(--text-secondary);
        }

        .testimonial-text {
            margin-bottom: 12px;
            font-size: 13px;
            line-height: 1.6;
            color: var(--text-secondary);
        }

        .testimonial-stars {
            color: #FFD700;
            font-size: 12px;
        }

        /* Best Sellers Section */
        .best-sellers-badge {
            position: relative;
            display: inline-block;
        }

        .best-sellers-badge:before {
            content: '⭐ BEST SELLER';
            position: absolute;
            top: 10px;
            left: 10px;
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #333;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 700;
            z-index: 2;
        }

        /* Stats Section */
        .stats-section {
            padding: 50px 0;
            margin: 50px 0;
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            text-align: center;
        }

        .stat-item {
            transition: all 0.3s ease;
            padding: 20px;
        }

        .stat-item:hover {
            transform: translateY(-5px);
        }

        .stat-item h3 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
            color: var(--primary-color);
        }

        .stat-item p {
            font-size: 14px;
            color: var(--text-secondary);
        }

        /* Product Badges */
        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: linear-gradient(135deg, #FF6B6B 0%, #FF4757 100%);
            color: white;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            z-index: 10;
        }

        .status-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(40, 167, 69, 0.9);
            color: white;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            z-index: 10;
        }

        .status-badge.new {
            background: rgba(0, 212, 255, 0.9);
        }

        .status-badge.clearance {
            background: rgba(220, 53, 69, 0.9);
        }

        /* Price Display */
        .product-price-display {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin: 10px 0;
        }


        .price-current {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary-color);
        }

        .price-original {
            font-size: 11px;
            color: var(--text-secondary);
            text-decoration: line-through;
        }

        .price-savings {
            font-size: 11px;
            color: var(--success);
            font-weight: 600;
        }

        /* Flash Deals Section */
        .flash-deals-section {
            padding: 40px 0;
            margin: 40px 0;
            border: 1px solid var(--border-color);
            border-radius: 8px;
        }

        .flash-deals-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .flash-icon {
            font-size: 32px;
            color: var(--primary-color);
        }

        .flash-deals-header h2 {
            color: var(--text-primary);
            font-size: 24px;
            font-weight: 800;
            margin: 0;
        }

        .flash-deals-timer {
            margin-left: auto;
            background: var(--card-bg);
            color: var(--text-primary);
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .flash-deals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 15px;
        }

        .flash-deals-item {
            background: var(--card-bg);
            border-radius: 6px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
        }

        .flash-deals-item:hover {
            transform: translateY(-4px);
            border-color: var(--primary-color);
        }

        .flash-deals-image {
            width: 100%;
            height: 140px;
            overflow: hidden;
            background: #252d3d;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .flash-deals-image img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .flash-deals-content {
            padding: 12px;
        }

        .flash-deals-price {
            font-size: 16px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 4px;
        }

        .flash-deals-original {
            font-size: 11px;
            color: var(--text-secondary);
            text-decoration: line-through;
            margin-bottom: 6px;
        }

        .flash-deals-discount {
            display: inline-block;
            background: var(--primary-color);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 600;
        }

        /* CTA Sections */
        .cta-section {
            padding: 50px 0;
            margin: 50px 0;
            text-align: center;
        }

        .cta-section h2 {
            font-size: 28px;
            color: var(--text-primary);
            margin-bottom: 20px;
        }

        .cta-section p {
            font-size: 15px;
            color: var(--text-secondary);
            margin-bottom: 30px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Trust Badges */
        .trust-badges {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin: 50px 0;
            flex-wrap: wrap;
        }

        .trust-badge {
            text-align: center;
            flex: 1;
            min-width: 140px;
            transition: all 0.3s ease;
            padding: 18px;
        }

        .trust-badge:hover {
            transform: translateY(-4px);
        }

        .trust-badge-icon {
            font-size: 32px;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .trust-badge h4 {
            font-size: 13px;
            color: var(--text-primary);
            margin-bottom: 5px;
        }
        }

        .trust-badge h4 {
            font-size: 13px;
            color: var(--text-primary);
            margin-bottom: 5px;
        }

        .trust-badge p {
            font-size: 12px;
            color: var(--text-secondary);
        }

        /* Section Title Styling */
        .section-title {
            position: relative;
            display: inline-block;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            height: 3px;
            background: var(--primary-color);
            border-radius: 3px;
            width: 60px;
        }

        /* Price Display Improvement */
        .product-price-display {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin: 10px 0;
        }
        .price-current {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary-color);
        }
        .price-original {
            font-size: 12px;
            color: var(--gray);
            text-decoration: line-through;
            font-weight: 500;
        }
        .price-savings {
            font-size: 11px;
            color: #28a745;
            font-weight: 600;
        }

        /* Flash Deals Section */
        .flash-deals-section {
            background: linear-gradient(135deg, #FF6B6B 0%, #FF8E72 100%);
            padding: 40px;
            margin: 40px 0;
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 10px 30px rgba(255, 107, 107, 0.2);
        }
        .flash-deals-section:before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transform: translate(50%, -50%);
        }
        .flash-deals-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
            position: relative;
            z-index: 2;
        }
        .flash-icon {
            font-size: 32px;\n            color: white;\n            animation: pulse 1.5s ease-in-out infinite;\n        }\n        .flash-deals-header h2 {\n            color: white;\n            font-size: 28px;\n            font-weight: 800;\n            margin: 0;\n            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);\n        }\n        .flash-deals-timer {\n            margin-left: auto;\n            background: rgba(255,255,255,0.2);\n            color: white;\n            padding: 10px 20px;\n            border-radius: 8px;\n            font-size: 13px;\n            font-weight: 600;\n            backdrop-filter: blur(10px);\n        }\n        .flash-deals-grid {\n            display: grid;\n            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));\n            gap: 20px;\n            position: relative;\n            z-index: 2;\n        }\n        .flash-deals-item {\n            background: white;\n            border-radius: 10px;\n            overflow: hidden;\n            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);\n            box-shadow: 0 5px 15px rgba(0,0,0,0.1);\n            cursor: pointer;\n        }\n        .flash-deals-item:hover {\n            transform: translateY(-8px);\n            box-shadow: 0 15px 40px rgba(0,0,0,0.2);\n        }\n        .flash-deals-image {\n            width: 100%;\n            height: 140px;\n            overflow: hidden;\n            background: #f8f9fa;\n            display: flex;\n            align-items: center;\n            justify-content: center;\n        }\n        .flash-deals-image img {\n            max-width: 100%;\n            max-height: 100%;\n            object-fit: contain;\n        }\n        .flash-deals-content {\n            padding: 15px;\n        }\n        .flash-deals-price {\n            font-size: 18px;\n            font-weight: 700;\n            color: var(--primary-color);\n            margin-bottom: 4px;\n        }\n        .flash-deals-original {\n            font-size: 11px;\n            color: var(--gray);\n            text-decoration: line-through;\n            margin-bottom: 8px;\n        }\n        .flash-deals-discount {\n            display: inline-block;\n            background: linear-gradient(135deg, #FF6B6B 0%, #FF8E72 100%);\n            color: white;\n            padding: 4px 8px;\n            border-radius: 4px;\n            font-size: 10px;\n            font-weight: 700;\n        }

        /* Newsletter Enhanced */
        .newsletter-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 80px 20px;
            color: white;
            text-align: center;
        }
        .newsletter-content {
            max-width: 600px;
            margin: 0 auto;
        }
        .newsletter-content h2 {
            font-size: 36px;
            margin-bottom: 15px;
            font-weight: 700;
            animation: slideUp 0.8s ease-out;
        }
        .newsletter-content p {
            font-size: 16px;
            margin-bottom: 30px;
            opacity: 0.95;
            animation: slideUp 0.8s ease-out 0.1s both;
        }
        .newsletter-form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            animation: slideUp 0.8s ease-out 0.2s both;
        }
        .newsletter-form input {
            flex: 1;
            padding: 14px 20px;
            border: none;
            border-radius: 25px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .newsletter-form input:hover {
            box-shadow: 0 0 20px rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }
        .newsletter-form input:focus {
            outline: none;
            box-shadow: 0 0 30px rgba(255,255,255,0.4);
            transform: translateY(-2px);
        }
        .newsletter-form button {
            padding: 14px 40px;
            border: none;
            background: white;
            color: #667eea;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .newsletter-form button:hover {
            transform: scale(1.08) translateY(-2px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-slide-content h1 {
                font-size: 32px;
            }
            .hero-slide-content p {
                font-size: 14px;
            }
            .categories-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            .newsletter-form {
                flex-direction: column;
            }
            .flash-deals-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .flash-deals-timer {
                margin-left: 0;
                margin-top: 10px;
                align-self: flex-start;
            }
            .flash-deals-grid {
                grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
                gap: 15px;
            }
            .flash-deals-header h2 {
                font-size: 22px;
            }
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
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="#features">Features</a></li>
                <li><a href="#contact">Contact</a></li>
                <li class="nav-icon search-icon"><i class="fas fa-search"></i></li>
                <li class="nav-icon cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-badge">0</span>
                </li>
                <?php if (isLoggedIn()): ?>
                    <li class="nav-icon user-icon">
                        <i class="fas fa-user"></i>
                    </li>
                    <li><a href="backend/api/logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
        
        <!-- Search Bar -->
        <div class="search-bar" id="search-bar">
            <input type="text" class="search-input" placeholder="Search products...">
        </div>
    </header>

    <!-- HERO SLIDER -->
    <section class="hero-slider">
        <div class="hero-slide active">
            <div class="hero-slide-content">
                <h1>🎉 Summer Sale Up to 50% OFF!</h1>
                <p>Limited time offer on selected products</p>
                <a href="products.php" class="btn" style="background: white; color: var(--primary-color);">Shop Now</a>
            </div>
        </div>
        <div class="hero-slide">
            <div class="hero-slide-content">
                <h1>Exclusive New Collections</h1>
                <p>Discover the latest arrivals in fashion, electronics & home</p>
                <a href="products.php" class="btn" style="background: white; color: var(--primary-color);">Explore</a>
            </div>
        </div>
        <div class="hero-slide">
            <div class="hero-slide-content">
                <h1>Free Shipping on All Orders</h1>
                <p>No minimum purchase required • Order today, delivery tomorrow</p>
                <a href="products.php" class="btn" style="background: white; color: var(--primary-color);">Start Shopping</a>
            </div>
        </div>
        <div class="hero-controls">
            <div class="hero-dot active" onclick="showSlide(0)"></div>
            <div class="hero-dot" onclick="showSlide(1)"></div>
            <div class="hero-dot" onclick="showSlide(2)"></div>
        </div>
    </section>

    <!-- CATEGORIES SHOWCASE -->
    <section class="container categories-section">
        <h2 class="section-title" style="margin-bottom: 40px;">Shop by Category</h2>
        <div class="categories-grid">
            <?php foreach ($categories as $cat): ?>
                <a href="products.php?category=<?php echo $cat['id']; ?>" class="category-card">
                    <i class="fas fa-shopping-bags"></i>
                    <h4><?php echo htmlspecialchars($cat['name']); ?></h4>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- FLASH DEALS SECTION (Walmart Style) -->
    <section class="container">
        <div class="flash-deals-section">
            <div class="flash-deals-header">
                <i class="fas fa-bolt flash-icon"></i>
                <h2>⚡ Flash Deals</h2>
                <div class="flash-deals-timer">⏱️ Ends in 2 hours</div>
            </div>
            <div class="flash-deals-grid">
                <div class="flash-deals-item">
                    <div class="flash-deals-image">
                        <img src="assets/images/placeholder.php?w=160&h=140&text=Laptop&color=667eea&icon=laptop" alt="Laptop">
                    </div>
                    <div class="flash-deals-content">
                        <div class="flash-deals-discount">SAVE 45%</div>
                        <div class="flash-deals-price">$69.99</div>
                        <div class="flash-deals-original">Was $129.99</div>
                    </div>
                </div>
                <div class="flash-deals-item">
                    <div class="flash-deals-image">
                        <img src="assets/images/placeholder.php?w=160&h=140&text=Headphones&color=764ba2&icon=headphones" alt="Headphones">
                    </div>
                    <div class="flash-deals-content">
                        <div class="flash-deals-discount">SAVE 50%</div>
                        <div class="flash-deals-price">$49.99</div>
                        <div class="flash-deals-original">Was $99.99</div>
                    </div>
                </div>
                <div class="flash-deals-item">
                    <div class="flash-deals-image">
                        <img src="assets/images/placeholder.php?w=160&h=140&text=Smartphone&color=FF6B6B&icon=phone" alt="Smartphone">
                    </div>
                    <div class="flash-deals-content">
                        <div class="flash-deals-discount">SAVE 55%</div>
                        <div class="flash-deals-price">$149.99</div>
                        <div class="flash-deals-original">Was $329.99</div>
                    </div>
                </div>
                <div class="flash-deals-item">
                    <div class="flash-deals-image">
                        <img src="assets/images/placeholder.php?w=160&h=140&text=Camera&color=28a745&icon=camera" alt="Camera">
                    </div>
                    <div class="flash-deals-content">
                        <div class="flash-deals-discount">SAVE 60%</div>
                        <div class="flash-deals-price">$199.99</div>
                        <div class="flash-deals-original">Was $499.99</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TRENDING NOW SECTION -->
    <section class="container" style="margin: 40px 0;">
        <div style="background: url('assets/images/banner.php?w=1000&h=200&title=🔥 Trending Now&subtitle=See What Customers Love Right Now&g1=FF6B6B&g2=FF8E72') center/cover no-repeat; background-size: cover; padding: 30px; border-radius: 12px; border-left: 4px solid var(--primary-color); position: relative; overflow: hidden;">
            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.3); border-radius: 12px;"></div>
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px; position: relative; z-index: 2;">
                <div>
                    <h3 style="margin: 0; font-size: 22px; color: white; font-weight: 700;">🔥 Trending Now</h3>
                    <p style="margin: 8px 0 0 0; color: rgba(255,255,255,0.9); font-size: 14px;">Customers are loving these top picks right now</p>
                </div>
                <a href="products.php" class="btn" style="background: white; color: #FF6B6B; padding: 10px 25px; font-size: 13px; font-weight: 600; border-radius: 6px; text-decoration: none; transition: all 0.3s ease;">
                    See All <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- PROMOTIONAL BANNERS -->
    <section class="container">
        <div class="promo-banners">
            <div class="promo-banner" style="background: url('assets/images/banner.php?w=400&h=250&title=Flash Sale&subtitle=Up to 40% off&g1=FF6B6B&g2=FF8E72') center/cover no-repeat;">
                <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.25);"></div>
                <div style="position: relative; z-index: 2;">
                    <span class="discount-badge">HOT DEAL</span>
                    <h3 style="color: white; margin-bottom: 8px;">Flash Sale</h3>
                    <p style="color: rgba(255,255,255,0.9);">Up to 40% off on electronics this week only!</p>
                    <a href="products.php?category=1" class="btn" style="display: inline-block; margin-top: 10px; background: white; color: #FF6B6B; font-weight: 700;">View Deals</a>
                </div>
            </div>
            <div class="promo-banner green" style="background: url('assets/images/banner.php?w=400&h=250&title=Eco-Friendly&subtitle=Shop Green&g1=28a745&g2=20c997') center/cover no-repeat;">
                <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.25); border-radius: 10px;"></div>
                <div style="position: relative; z-index: 2;">
                    <span class="discount-badge">NEW</span>
                    <h3 style="color: white; margin-bottom: 8px;">Eco-Friendly</h3>
                    <p style="color: rgba(255,255,255,0.9);">Shop sustainable products that are good for you & the planet</p>
                    <a href="products.php" class="btn" style="display: inline-block; margin-top: 10px; background: rgba(255,255,255,0.2); border: 2px solid white; color: white; font-weight: 700;">Discover</a>
                </div>
            </div>
            <div class="promo-banner blue" style="background: url('assets/images/banner.php?w=400&h=250&title=Gift Ideas&subtitle=Perfect Gifts&g1=667eea&g2=764ba2') center/cover no-repeat;">
                <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.25); border-radius: 10px;"></div>
                <div style="position: relative; z-index: 2;">
                    <span class="discount-badge">SPECIAL</span>
                    <h3 style="color: white; margin-bottom: 8px;">Gift Ideas</h3>
                    <p style="color: rgba(255,255,255,0.9);">Perfect gifts for every occasion and budget</p>
                    <a href="products.php" class="btn" style="display: inline-block; margin-top: 10px; background: rgba(255,255,255,0.2); border: 2px solid white; color: white; font-weight: 700;">Browse Gifts</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES ENHANCED -->
    <section class="container" id="features">
        <h2 class="section-title" style="margin-bottom: 40px;">Why Shop With Us?</h2>
        <div class="features-enhanced">
            <div class="feature-card">
                <i class="fas fa-shipping-fast"></i>
                <h3>Fast & Free Shipping</h3>
                <p>Free shipping on orders over $50. Quick delivery to your doorstep within 3-5 business days.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-lock"></i>
                <h3>Secure Payments</h3>
                <p>100% secure transactions with encrypted SSL. Your payment information is always protected.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-redo"></i>
                <h3>Easy Returns</h3>
                <p>30-day money-back guarantee. No questions asked. Return process is simple and hassle-free.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-headset"></i>
                <h3>24/7 Support</h3>
                <p>Round-the-clock customer support via chat, email, and phone. We're here to help anytime.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-award"></i>
                <h3>Premium Quality</h3>
                <p>Hand-picked products from verified sellers. Quality assured with authentic guarantee.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-percent"></i>
                <h3>Best Prices</h3>
                <p>Price match guarantee. We offer competitive rates and exclusive deals for members.</p>
            </div>
        </div>
    </section>

    <!-- TRUST BADGES -->
    <section class="container">
        <div class="trust-badges">
            <div class="trust-badge">
                <div class="trust-badge-icon"><i class="fas fa-check-circle"></i></div>
                <h4>4.8 Star Rating</h4>
                <p>From 10,000+ customers</p>
            </div>
            <div class="trust-badge">
                <div class="trust-badge-icon"><i class="fas fa-users"></i></div>
                <h4>50K+ Customers</h4>
                <p>Trusted by thousands</p>
            </div>
            <div class="trust-badge">
                <div class="trust-badge-icon"><i class="fas fa-boxes"></i></div>
                <h4>100K+ Products</h4>
                <p>Huge selection to choose from</p>
            </div>
            <div class="trust-badge">
                <div class="trust-badge-icon"><i class="fas fa-globe"></i></div>
                <h4>Worldwide Shipping</h4>
                <p>Deliver to 150+ countries</p>
            </div>
        </div>
    </section>

    <!-- BEST SELLERS -->
    <section class="section" style="background-color: #f8f9fa;">
        <div class="container">
            <h2 class="section-title" style="margin-bottom: 40px;">⭐ Best Sellers This Month</h2>
            <div class="products-grid">
                <?php foreach (array_slice($bestSellers, 0, 6) as $product): 
                    $colors = ['667eea', '764ba2', 'FF6B6B', '28a745', 'FFA500', '17a2b8'];
                    $color = $colors[$product['id'] % count($colors)];
                ?>
                    <div class="product-card best-sellers-badge">
                        <div class="product-image">
                            <img src="assets/images/placeholder.php?w=250&h=250&text=<?php echo urlencode($product['name']); ?>&color=<?php echo $color; ?>&icon=box" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php if ($product['discount_price']): 
                                $discount = round(((($product['price'] - $product['discount_price']) / $product['price']) * 100));
                            ?>
                                <div class="product-badge">-<?php echo $discount; ?>%</div>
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
                                <span class="price">
                                    <?php echo formatCurrency($product['discount_price'] ?? $product['price']); ?>
                                </span>
                                <?php if ($product['discount_price']): ?>
                                    <span class="original-price" style="display: block; font-size: 12px; color: var(--gray); text-decoration: line-through; margin-top: 4px;">
                                        Was <?php echo formatCurrency($product['price']); ?>
                                    </span>
                                    <span style="display: block; font-size: 11px; color: #28a745; font-weight: 600; margin-top: 4px;">
                                        <?php $saving = round(((($product['price'] - $product['discount_price']) / $product['price']) * 100)); echo "Save $saving%"; ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="product-actions">
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-small">
                                    Details
                                </a>
                                <button class="btn btn-small btn-secondary quick-add-btn" 
                                        data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- FEATURED PRODUCTS -->
    <section class="section">
        <div class="container">
            <h2 class="section-title" style="margin-bottom: 40px;">✨ Featured Products</h2>
            <div class="products-grid">
                <?php foreach ($featuredProducts as $product): 
                    $colors = ['667eea', '764ba2', 'FF6B6B', '28a745', 'FFA500', '17a2b8'];
                    $color = $colors[$product['id'] % count($colors)];
                ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="assets/images/placeholder.php?w=250&h=250&text=<?php echo urlencode($product['name']); ?>&color=<?php echo $color; ?>&icon=box" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php if ($product['discount_price']): 
                                $discount = round(((($product['price'] - $product['discount_price']) / $product['price']) * 100));
                            ?>
                                <div class="product-badge">-<?php echo $discount; ?>%</div>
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
                                <span class="price">
                                    <?php echo formatCurrency($product['discount_price'] ?? $product['price']); ?>
                                </span>
                                <?php if ($product['discount_price']): ?>
                                    <span class="original-price" style="display: block; font-size: 12px; color: var(--gray); text-decoration: line-through; margin-top: 4px;">
                                        Was <?php echo formatCurrency($product['price']); ?>
                                    </span>
                                    <span style="display: block; font-size: 11px; color: #28a745; font-weight: 600; margin-top: 4px;">
                                        <?php $saving = round(((($product['price'] - $product['discount_price']) / $product['price']) * 100)); echo "Save $saving%"; ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="product-actions">
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-small">
                                    Details
                                </a>
                                <button class="btn btn-small btn-secondary quick-add-btn" 
                                        data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div style="text-align: center; margin-top: 40px;">
                <a href="products.php" class="btn">View All Products</a>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="testimonials-section">
        <div class="container">
            <h2 class="section-title" style="color: white; margin-bottom: 40px;">💬 What Our Customers Say</h2>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <div class="testimonial-avatar">👨</div>
                        <div class="testimonial-info">
                            <h4>John Smith</h4>
                            <p>Verified Buyer</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "Amazing service! The products arrived quickly and the quality exceeded my expectations. Highly recommend!"
                    </div>
                    <div class="testimonial-stars">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <div class="testimonial-avatar">👩</div>
                        <div class="testimonial-info">
                            <h4>Sarah Johnson</h4>
                            <p>Regular Customer</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "I love shopping here! Great selection, competitive prices, and their customer service is fantastic. Keep it up!"
                    </div>
                    <div class="testimonial-stars">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <div class="testimonial-avatar">👨</div>
                        <div class="testimonial-info">
                            <h4>Michael Brown</h4>
                            <p>Premium Member</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "Best online store I've found. Great deals, fast shipping, and easy returns. A+ experience every time!"
                    </div>
                    <div class="testimonial-stars">
                        ⭐⭐⭐⭐⭐
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS SECTION -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3>10M+</h3>
                    <p>Monthly Visitors</p>
                </div>
                <div class="stat-item">
                    <h3>50K+</h3>
                    <p>Happy Customers</p>
                </div>
                <div class="stat-item">
                    <h3>100K+</h3>
                    <p>Products Available</p>
                </div>
                <div class="stat-item">
                    <h3>24/7</h3>
                    <p>Customer Support</p>
                </div>
            </div>
        </div>
    </section>

    <!-- NEWSLETTER -->
    <section class="newsletter-section" id="contact">
        <div class="newsletter-content">
            <h2>Get Exclusive Deals!</h2>
            <p>Subscribe to our newsletter and get 10% off your first purchase. Plus, receive exclusive offers and latest updates.</p>
            <form class="newsletter-form">
                <input type="email" placeholder="Enter your email address" required>
                <button type="submit">Subscribe Now</button>
            </form>
            <p style="font-size: 12px; opacity: 0.8;">✓ We never spam. Unsubscribe anytime.</p>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3><i class="fas fa-shopping-bag"></i> E-Shop</h3>
                <p>Your trusted online shopping destination with premium products and exceptional service.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h3>Shop</h3>
                <ul>
                    <li><a href="products.php">All Products</a></li>
                    <li><a href="products.php">New Arrivals</a></li>
                    <li><a href="products.php">Best Sellers</a></li>
                    <li><a href="products.php">Special Offers</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Support</h3>
                <ul>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">Shipping Info</a></li>
                    <li><a href="#">Returns</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Company</h3>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Press</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Legal</h3>
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                    <li><a href="#">Cookie Policy</a></li>
                    <li><a href="#">Accessibility</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2026 E-Shop. All rights reserved. | Proudly serving customers worldwide | Designed with <i class="fas fa-heart" style="color: var(--primary-color);"></i></p>
        </div>
    </footer>

    <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.hero-dot');

        function showSlide(n) {
            currentSlide = n;
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
        }

        // Auto-rotate slides every 5 seconds
        setInterval(() => {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }, 5000);
    </script>

    <script src="assets/js/main.js"></script>
</body>
</html>
