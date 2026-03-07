 <?php
require_once 'backend/includes/config.php';
require_once 'backend/includes/helpers.php';
require_once 'backend/includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Features - E-Shop | Premium Online Shopping</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/light-blue.css">
    <style>
        .features-hero {
            background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);
            padding: 80px 0;
            text-align: center;
            border-bottom: 2px solid var(--border-color);
        }

        .features-hero h1 {
            font-size: 48px;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        .features-hero p {
            font-size: 18px;
            color: var(--text-secondary);
            max-width: 600px;
            margin: 0 auto;
        }

        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin: 60px 0;
        }

        .feature-item {
            background: var(--card-bg);
            padding: 40px 30px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 12px rgba(0, 61, 130, 0.08);
            transition: all 0.4s ease;
        }

        .feature-item:hover {
            transform: translateY(-10px);
            border-color: var(--secondary-color);
            box-shadow: 0 12px 35px rgba(0, 99, 216, 0.15);
        }

        .feature-icon {
            font-size: 52px;
            color: var(--secondary-color);
            margin-bottom: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #E3F2FD, #BBDEFB);
            border-radius: 50%;
        }

        .feature-item h3 {
            font-size: 20px;
            color: var(--primary-color);
            margin-bottom: 15px;
            font-weight: 700;
        }

        .feature-item p {
            font-size: 14px;
            color: var(--text-secondary);
            line-height: 1.8;
        }

        /* Why Choose Us Section */
        .why-choose {
            background: #F5F8FB;
            padding: 60px 0;
            margin: 60px 0;
            border-radius: 12px;
        }

        .why-choose-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .why-choose-content h2 {
            font-size: 36px;
            color: var(--primary-color);
            margin-bottom: 30px;
            font-weight: 800;
        }

        .why-choose-list {
            list-style: none;
        }

        .why-choose-item {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
            align-items: flex-start;
        }

        .why-choose-icon {
            width: 50px;
            height: 50px;
            background: var(--secondary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            flex-shrink: 0;
        }

        .why-choose-text h4 {
            color: var(--primary-color);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .why-choose-text p {
            color: var(--text-secondary);
            font-size: 14px;
        }

        .why-choose-image {
            text-align: center;
        }

        .why-choose-image img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
        }

        /* Stats Section */
        .stats-section {
            padding: 60px 0;
            background: linear-gradient(135deg, #E3F2FD, #BBDEFB);
            margin: 60px 0;
            border-radius: 12px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            text-align: center;
        }

        .stat-card {
            color: var(--primary-color);
        }

        .stat-number {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 16px;
            color: var(--text-secondary);
            font-weight: 600;
        }

        /* CTA Section */
        .features-cta {
            background: var(--primary-color);
            color: white;
            padding: 60px;
            border-radius: 12px;
            text-align: center;
            margin: 60px 0;
        }

        .features-cta h2 {
            font-size: 36px;
            margin-bottom: 20px;
            font-weight: 800;
        }

        .features-cta p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.95;
        }

        .features-cta .btn {
            background: white;
            color: var(--primary-color);
            font-weight: 700;
        }

        .features-cta .btn:hover {
            background: #F5F8FB;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .features-hero h1 {
                font-size: 36px;
            }

            .features-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .why-choose-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .features-cta {
                padding: 40px 30px;
            }

            .features-cta h2 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <?php include 'components/header.php'; ?>

    <!-- Features Hero -->
    <section class="features-hero">
        <div class="container">
            <h1>Why Choose E-Shop?</h1>
            <p>Discover what makes us the leading online shopping destination with premium products and exceptional service.</p>
        </div>
    </section>

    <!-- Main Features -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Key Features</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3>Fast Delivery</h3>
                    <p>Get your orders delivered quickly with our reliable shipping partners. Express delivery available for most items.</p>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3>Secure Shopping</h3>
                    <p>Shop with confidence using our advanced security features and encrypted payment processing technology.</p>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-undo"></i>
                    </div>
                    <h3>Easy Returns</h3>
                    <p>Hassle-free returns within 30 days of purchase. No questions asked refund policy for customer satisfaction.</p>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3>24/7 Support</h3>
                    <p>Our dedicated customer support team is available round the clock to assist you with any questions.</p>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h3>Best Prices</h3>
                    <p>Competitive pricing with regular deals, discounts, and exclusive offers for our valued customers.</p>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Quality Guarantee</h3>
                    <p>All products are carefully curated and verified for authenticity and quality before listing.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="section">
        <div class="container">
            <div class="why-choose why-choose-grid">
                <div class="why-choose-content">
                    <h2>Why Customers Love Us</h2>
                    <ul class="why-choose-list">
                        <li class="why-choose-item">
                            <div class="why-choose-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="why-choose-text">
                                <h4>Premium Products</h4>
                                <p>Carefully selected items from trusted brands and sellers worldwide.</p>
                            </div>
                        </li>
                        <li class="why-choose-item">
                            <div class="why-choose-icon">
                                <i class="fas fa-percent"></i>
                            </div>
                            <div class="why-choose-text">
                                <h4>Daily Deals</h4>
                                <p>Flash sales and exclusive discounts updated every day with incredible savings.</p>
                            </div>
                        </li>
                        <li class="why-choose-item">
                            <div class="why-choose-icon">
                                <i class="fas fa-globe"></i>
                            </div>
                            <div class="why-choose-text">
                                <h4>World Class Service</h4>
                                <p>International standard customer service with multilingual support available.</p>
                            </div>
                        </li>
                        <li class="why-choose-item">
                            <div class="why-choose-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div class="why-choose-text">
                                <h4>Mobile Friendly</h4>
                                <p>Shop anytime, anywhere with our fully optimized mobile shopping experience.</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="why-choose-image">
                    <img src="assets/images/banner.php?width=400&height=400&text=Premium+Shopping&gradient=1" alt="Premium Shopping Experience">
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Our Impact</h2>
            <div class="stats-section">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number">500K+</div>
                        <div class="stat-label">Happy Customers</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">50K+</div>
                        <div class="stat-label">Products Listed</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">1M+</div>
                        <div class="stat-label">Orders Delivered</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">4.8★</div>
                        <div class="stat-label">Average Rating</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section">
        <div class="container">
            <div class="features-cta">
                <h2>Ready to Shop?</h2>
                <p>Explore thousands of products with unbeatable prices and exceptional service.</p>
                <a href="products.php" class="btn">Start Shopping Now</a>
            </div>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>

    <script>
        // Simple animation for stats on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.feature-item').forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = 'all 0.6s ease';
            observer.observe(item);
        });
    </script>
</body>
</html>
