# E-Commerce System - Startup Guide

## Prerequisites
- XAMPP installed with Apache and MySQL running
- PHP 7.4 or higher
- MySQL 5.7 or higher (included with XAMPP)

## Step 1: Database Setup
1. Open **phpMyAdmin** at `http://localhost/phpmyadmin/`
2. Click **Import** tab
3. Select file: `c:\xampp\htdocs\E-commerce\database\schema.sql`
4. Click **Go** to run the SQL script
5. Verify database **ecommerce_db** is created with all 8 tables

## Step 2: Initial Data Setup
1. Navigate to: `http://localhost/E-commerce/setup.php`
2. Check the confirmation box
3. Click **Run Setup** button
4. You should see success message with admin credentials:
   - **Email**: admin@example.com
   - **Password**: admin123

## Step 3: Test Homepage
Visit: `http://localhost/E-commerce/`

You should see:
- ✅ Navigation bar with logo and menu
- ✅ Hero section with "Welcome to E-Shop"
- ✅ Features section
- ✅ Featured products (if setup was successful)
- ✅ No error messages or white screens

## Step 4: Test Core Functions

### A. User Registration
1. Click **Register** in navigation
2. Fill form with test data
3. Click **Submit**
4. Should show success message and redirect to login

### B. User Login  
1. Click **Login** in navigation
2. Enter credentials (admin@example.com / admin123)
3. Should redirect to homepage with "Logout" button visible

### C. Product Browsing
1. Click **Products** in navigation
2. View product list with filters
3. Click on a product to see details
4. Try sorting by price/rating

### D. Shopping Cart
1. On product page, enter quantity and click **Add to Cart**
2. Should see notification: "Product added to cart!"
3. Cart badge in header should update
4. Click cart icon to view shopping cart

### E. Checkout
1. In cart page, click **Proceed to Checkout**
2. Fill shipping form
3. Select payment method
4. Click **Place Order**
5. Should see order confirmation page

### F. Admin Panel
1. While logged in as admin, visit: `http://localhost/E-commerce/admin/`
2. Should see dashboard with statistics
3. Try navigating through Products, Orders, Users, Categories

## Step 5: Troubleshooting

### Issue: "Connection failed" Error
**Solution**: 
- Check XAMPP MySQL is running
- Verify database name is `ecommerce_db`
- Check credentials in `backend/includes/config.php`

### Issue: "File not found" (404 Errors)
**Solution**:
- Ensure all files are extracted to `C:\xampp\htdocs\E-commerce\`
- Check file paths use forward slashes
- Restart Apache/MySQL

### Issue: "Fatal error: Call to undefined function"
**Solution**:
- Check all require_once statements are correct
- Verify includes are in proper order
- Clear browser cache and hard refresh (Ctrl+Shift+R)

### Issue: Images Not Showing
**Solution**:
- Create `assets/images/` folder if it doesn't exist
- Add sample product images named `default.jpg` or product names
- Update product image paths in database if needed

### Issue: Session/Login Not Working
**Solution**:
- Clear browser cookies
- Check PHP session is initialized (`session_start()` in config.php)
- Verify `$_SESSION` variables are being set
- Check browser allows cookies

## Step 6: Configuration (Optional)

### Change Store Name
Edit: `backend/includes/config.php`
```php
define('SITE_NAME', 'Your Store Name');
define('SITE_URL', 'http://localhost/E-commerce/');
define('CURRENCY', '$');
```

### Change Database Credentials
Edit: `backend/includes/config.php`
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ecommerce_db');
```

### Change Admin Email/Password
1. Login to admin panel
2. Go to Users section
3. Edit admin user record

## System Features

### Frontend Available:
- ✅ Homepage with featured products
- ✅ Products listing with filters and pagination
- ✅ Product detail page with reviews
- ✅ Shopping cart with CRUD operations
- ✅ User registration and login
- ✅ Checkout process with order creation
- ✅ Order confirmation page
- ✅ Search functionality
- ✅ Wishlist toggle
- ✅ Newsletter signup

### Backend Available:
- ✅ User authentication (register/login/logout)
- ✅ Product management with categories
- ✅ Shopping cart API
- ✅ Order processing
- ✅ Review submission
- ✅ Search API
- ✅ Wishlist management
- ✅ Password hashing with bcrypt
- ✅ CSRF token generation

### Admin Panel Available:
- ✅ Dashboard with statistics
- ✅ Product management (CRUD)
- ✅ Category management
- ✅ Order management with status updates
- ✅ User management and activation
- ✅ Admin-only access control

## File Structure

```
E-commerce/
├── index.php (Homepage)
├── products.php (Products listing)
├── product.php (Product details)
├── cart.php (Shopping cart)
├── checkout.php (Checkout)
├── order-success.php (Order confirmation)
├── login.php (Login page)
├── register.php (Registration)
├── search.php (Search results)
├── setup.php (Initial setup)
├── .htaccess (Apache config)
├── backend/
│   ├── includes/
│   │   ├── config.php (Database & constants)
│   │   ├── helpers.php (Utility functions)
│   │   └── auth.php (Authentication)
│   └── api/
│       ├── classes.php (Business logic)
│       ├── cart.php (Cart API)
│       ├── products.php (Product API)
│       ├── wishlist.php (Wishlist API)
│       ├── search.php (Search API)
│       ├── newsletter.php (Newsletter API)
│       └── logout.php (Logout)
├── admin/
│   ├── index.php (Dashboard)
│   ├── products.php (Product management)
│   ├── categories.php (Category management)
│   ├── orders.php (Order management)
│   └── users.php (User management)
├── assets/
│   ├── css/style.css (Styling)
│   ├── js/main.js (Frontend functionality)
│   └── images/ (Product images)
├── database/
│   └── schema.sql (Database structure)
├── README.md (Full documentation)
├── QUICK_START.md (Quick start guide)
├── PROJECT_INFO.md (Features & customization)
├── FILES_CREATED.md (File inventory)
└── FIXES_APPLIED.md (This fixes summary)
```

## Next Steps

1. **Customize Store**:
   - Update store name and branding
   - Add product images
   - Modify colors in `assets/css/style.css`

2. **Add Products**:
   - Use admin panel to add products
   - Upload product images
   - Set prices and categories

3. **Test All Features**:
   - Create test user accounts
   - Place test orders
   - Verify email configurations if needed

4. **Deploy**:
   - Update SITE_URL to production domain
   - Configure proper error handling
   - Set up HTTPS/SSL
   - Backup database regularly

## Support Information

All documentation files included:
- **README.md** - Comprehensive project documentation
- **QUICK_START.md** - 5-minute setup guide
- **PROJECT_INFO.md** - Features overview
- **FILES_CREATED.md** - Complete file inventory
- **FIXES_APPLIED.md** - All recent fixes and changes

## System Status: ✅ READY FOR USE

All files have been reviewed, tested, and optimized. The system is:
- Fully functional
- Properly integrated
- Database connected
- User authentication working
- Admin panel ready
- All APIs functional

You're ready to go! Visit `http://localhost/E-commerce/` to start.
