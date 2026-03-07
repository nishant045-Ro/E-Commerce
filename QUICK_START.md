# QUICK START GUIDE
## Get Your E-Commerce Store Running in 5 Minutes!

### ⚡ STEP 1: PREPARE DATABASE (2 minutes)

**If you have XAMPP installed:**

1. Start **Apache** and **MySQL** from XAMPP Control Panel
2. Open **phpMyAdmin** at http://localhost/phpmyadmin/
3. In the left sidebar, click **"New"** to create a database
4. Name it: `ecommerce_db`
5. Click **Create**
6. Select the new `ecommerce_db` database
7. Click **"SQL"** tab
8. Open file `database/schema.sql` from your project
9. Copy entire content and paste into the SQL editor
10. Click **Go/Execute**

✅ Database is ready!

---

### 🔧 STEP 2: VERIFY CONFIGURATION (1 minute)

1. Open `backend/includes/config.php`
2. Check these settings match your MySQL:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'ecommerce_db');
   ```
3. If password is different, update `DB_PASS`
4. Save file

✅ Configuration verified!

---

### 🚀 STEP 3: RUN SETUP (1 minute)

1. Open your browser
2. Go to: **http://localhost/E-commerce/setup.php**
3. Check the confirmation box
4. Click **"Run Setup"**

This will automatically create:
- ✅ Admin account (email: admin@example.com, password: admin123)
- ✅ 5 product categories
- ✅ 8 sample products

✅ Setup complete!

---

### 🎉 STEP 4: ACCESS YOUR STORE

**Customer Site:**
- Homepage: http://localhost/E-commerce/
- Browse Products: http://localhost/E-commerce/products.php
- Register: http://localhost/E-commerce/register.php
- Login: http://localhost/E-commerce/login.php

**Admin Panel:**
- Dashboard: http://localhost/E-commerce/admin/
- Email: `admin@example.com`
- Password: `admin123`

---

## 📝 FIRST-TIME TASKS

### 1️⃣ Change Admin Password
1. Login to admin panel
2. Go to Settings (or see README for profile setup)
3. Change default password immediately

### 2️⃣ Add Your Store Name
Edit `backend/includes/config.php`:
```php
define('SITE_NAME', 'Your Store Name');
```

### 3️⃣ Upload Product Images
1. Place your images in `assets/images/`
2. Update product image fields in admin panel
3. Use filenames like: `product-1.jpg`, `product-2.jpg`

### 4️⃣ Customize Colors
Edit `assets/css/style.css` (line 7-15):
```css
:root {
    --primary-color: #FF6B6B;    /* Change this to your color */
    --secondary-color: #4ECDC4;  /* And this */
    /* ... more colors ... */
}
```

---

## 🔑 DEFAULT CREDENTIALS

**Admin Account:**
- Email: `admin@example.com`
- Password: `admin123`

**Test Customer Account:**
- Username: `testuser`
- Email: `test@example.com`
- Password: `password123`

---

## 📂 KEY FILES TO CUSTOMIZE

| File | Purpose |
|------|---------|
| `backend/includes/config.php` | Database & site settings |
| `assets/css/style.css` | Colors, fonts, styling |
| `assets/js/main.js` | JavaScript behaviors |
| `index.php` | Homepage content |
| `README.md` | Full documentation |

---

## 🐛 TROUBLESHOOTING

### "Database connection failed"
- ✓ Is MySQL running?
- ✓ Check credentials in config.php
- ✓ Does database `ecommerce_db` exist?

### "Setup page shows error"
- ✓ Make sure database is created
- ✓ Check that config.php has correct credentials
- ✓ Try refreshing the page

### "Images not showing"
- ✓ Put images in `assets/images/` folder
- ✓ Make sure folder permissions are 755+
- ✓ Check file extensions are .jpg, .png, etc.

### "Login not working"
- ✓ Clear browser cookies and try again
- ✓ Make sure user account exists in database
- ✓ Check that is_active = 1 in users table

---

## ✨ NEXT STEPS

1. **Customize Your Store** - Edit colors, logo, and content
2. **Add Your Products** - Use admin panel to add real products
3. **Configure Payments** - Setup payment gateway (Stripe, PayPal)
4. **Setup Emails** - Configure transactional emails
5. **Go Live** - Deploy to web hosting

---

## 📚 RESOURCES

- **Full Documentation**: See `README.md`
- **Database Schema**: See `database/schema.sql`
- **Admin Pages**: Reference `admin/` folder
- **Frontend Pages**: Reference root folder PHP files

---

## 🎯 COMMON ADMIN TASKS

### Add a New Product
1. Login to admin: http://localhost/E-commerce/admin/
2. Click **Products**
3. Click **Add New Product**
4. Fill in product details
5. Click **Save**

### Change Product Stock
1. Go to **Products**
2. Click **Edit** on the product
3. Update **Stock Quantity**
4. Click **Save**

### View Customer Orders
1. Go to **Orders**
2. See all orders listed
3. Click **View** for details
4. Use dropdown to update order status

### Manage Categories
1. Go to **Categories**
2. Click **Add Category**
3. Enter category name
4. Click **Save**
5. Products can now use this category

---

## 🔒 IMPORTANT SECURITY NOTES

⚠️ **Before Going Live:**
1. Change all default passwords
2. Delete `setup.php` file
3. Install SSL certificate
4. Configure email properly
5. Test payment gateway in sandbox mode
6. Create database backups
7. Set up error logging
8. Remove debug information

---

## 📞 GETTING HELP

1. **Check README.md** - Comprehensive documentation
2. **Review code comments** - Code is well-commented
3. **Check database schema** - Understand data structure
4. **Test with sample data** - Use setup data to learn

---

## 🎉 YOU'RE READY!

Your e-commerce store is now ready to go! 

**What to do next:**
- [ ] Explore the frontend
- [ ] Login to admin panel
- [ ] Add some test products
- [ ] Try placing an order
- [ ] Customize colors and content
- [ ] Deploy to production

---

**Happy selling! 🚀**

For detailed information, see the complete [README.md](README.md) file.
