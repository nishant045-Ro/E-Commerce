# E-COMMERCE MINI PROJECT
## Modern, User-Friendly E-Commerce Platform for Small Businesses

A complete, production-ready e-commerce solution built with HTML, CSS, JavaScript, PHP, and MySQL. Perfect for small businesses and entrepreneurs looking to start their online store.

---

## ✨ FEATURES

### 🛍️ Customer Features
- **Product Catalog** - Browse products with advanced filtering and search
- **Smart Filtering** - Filter by categories, price range, and ratings
- **Product Details** - View detailed product information with image gallery and reviews
- **Shopping Cart** - Add/remove items, update quantities, persistent cart
- **Wishlist** - Save favorite products for later
- **Checkout** - Secure multi-step checkout process
- **User Accounts** - Registration, login, profile management
- **Order Tracking** - View order history and status
- **Reviews & Ratings** - Leave product reviews and see community feedback
- **Search Functionality** - Full-text search across products
- **Responsive Design** - Works perfectly on desktop, tablet, and mobile

### 🏢 Admin Features
- **Dashboard** - Overview of key metrics (products, orders, revenue, users)
- **Product Management** - Add, edit, delete products with full details
- **Category Management** - Organize products into categories
- **Order Management** - View and manage customer orders
- **User Management** - Manage customer accounts and roles
- **Inventory Management** - Track and update product stock

### 💻 Technical Features
- **Modern Design** - Professional, attractive UI with smooth animations
- **Mobile Responsive** - Perfect on all devices
- **Secure Password Hashing** - bcrypt password encryption
- **CSRF Protection** - Security tokens for form protection
- **Session Management** - Secure user authentication
- **Database Optimized** - Indexed queries for performance
- **Clean Code** - Well-organized, maintainable codebase

---

## 📋 PROJECT STRUCTURE

```
E-commerce/
├── assets/
│   ├── css/
│   │   └── style.css                    # Main stylesheet
│   ├── js/
│   │   └── main.js                      # Main JavaScript functionality
│   └── images/                          # Product images folder
├── backend/
│   ├── includes/
│   │   ├── config.php                   # Database configuration
│   │   ├── helpers.php                  # Utility functions
│   │   └── auth.php                     # Authentication class
│   └── api/
│       ├── classes.php                  # Products, Cart, Orders classes
│       ├── cart.php                     # Cart API endpoints
│       ├── checkout.php                 # Checkout processing
│       ├── logout.php                   # User logout
│       ├── wishlist.php                 # Wishlist management
│       ├── search.php                   # Search functionality
│       ├── products.php                 # Product reviews
│       └── newsletter.php               # Newsletter signup
├── admin/
│   ├── index.php                        # Dashboard
│   ├── products.php                     # Product management
│   ├── categories.php                   # Category management
│   ├── orders.php                       # Order management
│   └── users.php                        # User management
├── pages/                               # Additional pages folder
├── database/
│   └── schema.sql                       # Database schema
├── index.php                            # Homepage
├── products.php                         # Products listing
├── product.php                          # Product detail
├── cart.php                             # Shopping cart
├── checkout.php                         # Checkout page
├── login.php                            # User login
├── register.php                         # User registration
├── search.php                           # Search results
└── order-success.php                    # Order confirmation
```

---

## 🚀 INSTALLATION & SETUP

### Prerequisites
- PHP 7.4+ (tested with PHP 8.0+)
- MySQL 5.7+
- Apache with mod_rewrite
- XAMPP or similar local server environment

### Step 1: Database Setup

1. Open **phpMyAdmin** (http://localhost/phpmyadmin/)
2. Create a new database named `ecommerce_db`
3. Select the database and go to the "SQL" tab
4. Copy and paste the contents of `database/schema.sql`
5. Click "Go" to execute

Or from command line:
```bash
mysql -u root -p < database/schema.sql
```

### Step 2: Configuration

1. Open `backend/includes/config.php`
2. Update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'ecommerce_db');
   ```

### Step 3: Directory Permissions

Ensure the `assets/images/` folder is writable:
```bash
chmod 755 assets/images/
```

### Step 4: Access Your Store

Open your browser and go to:
- **Customer Site**: http://localhost/E-commerce/
- **Admin Panel**: http://localhost/E-commerce/admin/ (use admin credentials)

### Default Admin Credentials

You need to manually insert an admin user:

1. Go to phpMyAdmin
2. Select `ecommerce_db` → `users` table
3. Insert new record with:
   - username: `admin`
   - email: `admin@example.com`
   - password: (use the bcrypt hash of your password)
   - role: `admin`
   - is_active: `1`

Or use this PHP snippet to hash a password:
```php
echo password_hash('password123', PASSWORD_BCRYPT);
```

---

## 🎨 COLOR SCHEME & STYLING

The project uses a modern color palette defined in CSS:
- **Primary**: #FF6B6B (Red/Pink)
- **Secondary**: #4ECDC4 (Teal)
- **Dark**: #2C3E50 (Dark Blue)
- **Light**: #ECF0F1 (Light Gray)
- **Success**: #27AE60 (Green)
- **Danger**: #E74C3C (Red)
- **Warning**: #F39C12 (Orange)

These can be customized in `assets/css/style.css`.

---

## 📱 KEY PAGES DESCRIPTION

### Customer Pages

**Home Page (index.php)**
- Hero section with featured products
- Featured products display
- New arrivals
- Newsletter signup
- Features/benefits section

**Products Page (products.php)**
- Product grid with pagination
- Category filtering
- Price range filtering
- Sorting (newest, price, rating)
- Responsive layout

**Product Detail (product.php)**
- Product images and details
- Reviews and ratings
- Add to cart/wishlist
- Stock availability
- Customer reviews section

**Shopping Cart (cart.php)**
- View cart items
- Update quantities
- Remove items
- Cart summary with totals
- Proceed to checkout

**Checkout (checkout.php)**
- Shipping information form
- Payment method selection
- Order summary
- Real-time total calculation

**Order Success (order-success.php)**
- Order confirmation details
- Order number and items
- Next steps information

### Admin Pages

**Dashboard (admin/index.php)**
- Key statistics (products, orders, users, revenue)
- Recent orders table
- Quick navigation

**Products Management (admin/products.php)**
- View all products
- Add new products
- Edit product details
- Delete products
- Stock management

---

## 🔐 SECURITY FEATURES

- **Password Hashing**: bcrypt password encryption
- **CSRF Tokens**: Protection against CSRF attacks
- **Input Sanitization**: All user inputs are escaped and sanitized
- **SQL Injection Prevention**: Parameterized queries
- **Session Management**: Secure session handling
- **Role-Based Access**: Admin-only endpoints

---

## 💡 USAGE EXAMPLES

### Add Product via Admin Panel

1. Login to admin at `/admin/`
2. Go to Products → Add New Product
3. Fill in details:
   - Product Name
   - Category
   - Price & Discount Price
   - Stock Quantity
   - Description
4. Click Save

### Customer Registration

1. Go to `/register.php`
2. Fill registration form
3. Email validation check
4. Automatic login

### Place Order

1. Browse products on `/products.php`
2. Click "Add to Cart"
3. Review cart at `/cart.php`
4. Proceed to checkout
5. Fill shipping & payment info
6. Complete order

---

## 🔧 CUSTOMIZATION

### Change Logo/Store Name
Edit `backend/includes/config.php`:
```php
define('SITE_NAME', 'Your Store Name');
```

### Modify Colors
Edit `assets/css/style.css` CSS variables section:
```css
:root {
    --primary-color: #FF6B6B;
    --secondary-color: #4ECDC4;
    /* ... more colors ... */
}
```

### Add New Product Categories
1. Access admin panel → Categories
2. Add new category
3. Set category name and description

### Configure Email Settings
Add to `backend/includes/config.php` for future email functionality:
```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-password');
```

---

## 📊 DATABASE SCHEMA

### Main Tables

**users**
- User accounts with addresses and roles

**categories**
- Product categories with descriptions

**products**
- Product catalog with pricing and inventory

**cart**
- Shopping cart items per user

**orders**
- Customer orders with status tracking

**order_items**
- Individual items in each order

**reviews**
- Product reviews and ratings

**wishlist**
- User's saved products

---

## 🐛 TROUBLESHOOTING

**Database Connection Error**
- Verify MySQL is running
- Check credentials in `config.php`
- Ensure database `ecommerce_db` exists

**White Screen Error**
- Check `error_log` in root directory
- Enable debug mode temporarily
- Check PHP version compatibility

**Login Issues**
- Clear browser cookies
- Verify database has user records
- Check password hashing

**Images Not Loading**
- Ensure `assets/images/` folder exists
- Check folder permissions (755+)
- Use image paths like `assets/images/product.jpg`

---

## 📝 COMMON TASKS

### Add New Product
```
Admin Panel → Products → Add New Product → Fill Details → Save
```

### Edit Product Stock
```
Admin Panel → Products → Click Product → Update Quantity → Save
```

### View Orders
```
Admin Panel → Orders → See All Customer Orders
```

### Manage Users
```
Admin Panel → Users → View/Block User Accounts
```

---

## 🎯 FUTURE ENHANCEMENTS

- Payment Gateway Integration (Stripe, PayPal)
- Email Notifications (Order confirmations, updates)
- Advanced Analytics & Reporting
- Inventory Alerts
- Customer Support Chat
- Multi-language Support
- Advanced Product Filters
- Bulk Import/Export

---

## 📄 LICENSE

This project is provided as-is for educational and commercial use.

---

## 🤝 SUPPORT

For issues or questions:
1. Check this documentation
2. Review the code comments
3. Check database schema in `database/schema.sql`
4. Ensure all files are in correct locations

---

## ✅ CHECKLIST FOR LAUNCH

- [ ] Database created and schema imported
- [ ] Config.php updated with correct paths
- [ ] Admin user account created
- [ ] Sample products added
- [ ] SSL certificate installed (for production)
- [ ] Backup system configured
- [ ] Email notifications setup
- [ ] Payment gateway configured
- [ ] Security audit completed
- [ ] Performance optimization done

---

## VERSION HISTORY

**v1.0.0** (Feb 2026)
- Initial release
- Core features implemented
- Admin panel
- User authentication
- Shopping cart & checkout

---

## THANK YOU!

Built with ❤️ for small business owners. Happy selling!

For more information, visit the project files or modify as needed for your business.
