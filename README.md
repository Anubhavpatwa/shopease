# ShopEase - Complete PHP E-Commerce Website

A full-featured e-commerce platform built with PHP 8, MySQL, PDO, Bootstrap 5, and AJAX.

## Features

### Customer Module
- **Authentication**
  - User Registration
  - Login with Remember Me
  - Forgot Password
  - Password Reset
  - Change Password
  - Logout

- **Shopping Experience**
  - Home page with hero slider, featured products, new arrivals, best sellers
  - Product categories and brands
  - Advanced search with filters (category, price, brand, rating)
  - Product details with image gallery
  - Customer reviews and ratings
  - Related products
  - Wishlist management
  - Shopping cart with quantity updates
  - Coupon code system
  - GST calculation
  - Shipping charges
  - Checkout with multiple addresses
  - Multiple payment methods (COD, Razorpay, Stripe, PayPal)
  - Order tracking
  - Order history
  - Order cancellation
  - Invoice download
  - Return requests
  - Profile management
  - Address management

### Admin Panel
- **Dashboard**
  - Statistics cards (Total Orders, Today's Orders, Customers, Revenue)
  - Pending orders count
  - Cancelled orders count
  - Low stock alerts
  - Recent orders list
  - Low stock products list

- **Product Management**
  - Add/Edit/Delete products
  - Product images upload
  - Stock management
  - SKU and barcode
  - Discount pricing
  - Category and brand assignment
  - Featured, New Arrival, Best Seller flags
  - Product status

- **Category Management**
  - Add/Edit/Delete categories
  - Category images
  - Parent categories support
  - Category status

- **Brand Management**
  - Add/Edit/Delete brands
  - Brand logos
  - Brand descriptions
  - Brand status

- **Order Management**
  - View all orders
  - Filter by status
  - Update order status (Pending → Confirmed → Packed → Shipped → Out For Delivery → Delivered)
  - Cancel orders
  - Print invoices
  - View order details

- **Customer Management**
  - View all customers
  - Block/Unblock customers
  - Delete customers
  - View order history
  - View total spent

- **Coupon Management**
  - Create percentage/fixed amount coupons
  - Set minimum purchase
  - Set maximum discount
  - Usage limits
  - Validity period
  - Coupon status

- **Reports**
  - Monthly revenue chart
  - Top selling products
  - Top customers
  - Average order value
  - Conversion rate
  - Success rate

- **Banner Management**
  - Add/Edit/Delete banners
  - Banner types (Hero, Slider, Offer)
  - Position ordering
  - Validity period

- **Review Management**
  - Approve/Reject reviews
  - Hide reviews
  - Delete reviews
  - View all reviews

- **Settings**
  - Site name and logo
  - Contact information
  - GST percentage
  - Shipping charges
  - Free shipping threshold
  - Payment gateway keys (Razorpay, Stripe, PayPal)
  - Social media links

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5, SweetAlert2
- **Backend**: PHP 8, PDO, OOP PHP
- **Database**: MySQL with phpMyAdmin
- **AJAX**: Dynamic features
- **Icons**: Bootstrap Icons

## Database Schema

The project includes 18 database tables:
- users
- admins
- products
- product_images
- categories
- brands
- cart
- wishlist
- orders
- order_items
- payments
- addresses
- reviews
- coupons
- notifications
- settings
- banners
- password_reset
- remember_tokens

## Installation

### Prerequisites
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- phpMyAdmin (optional)

### Setup Instructions

1. **Clone or Download the Project**
   ```bash
   cd C:\Users\Anubhav\CascadeProjects\shopease
   ```

2. **Configure Database**
   - Open `config/config.php`
   - Update database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'shopease_db');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     ```

3. **Create Database**
   - Open phpMyAdmin
   - Create a new database named `shopease_db`
   - Import `database/schema.sql` file

4. **Configure Site URL**
   - In `config/config.php`, update:
     ```php
     define('SITE_URL', 'http://localhost/shopease');
     ```

5. **Set File Permissions**
   - Make the following directories writable:
     - `uploads/`
     - `uploads/products/`
     - `uploads/categories/`
     - `uploads/brands/`
     - `uploads/banners/`
     - `uploads/reviews/`

6. **Configure Web Server**
   - Point your web server to the project directory
   - Ensure mod_rewrite is enabled for clean URLs (optional)

### Default Admin Credentials

- **Email**: admin@shopease.com
- **Password**: password

**Important**: Change the default admin password after first login!

## Folder Structure

```
shopease/
├── admin/
│   ├── login.php
│   ├── logout.php
│   ├── dashboard.php
│   ├── products.php
│   ├── categories.php
│   ├── brands.php
│   ├── orders.php
│   ├── customers.php
│   ├── coupons.php
│   ├── reports.php
│   ├── banners.php
│   ├── reviews.php
│   ├── settings.php
│   ├── includes/
│   │   ├── header.php
│   │   └── footer.php
│   └── api/
│       └── order-details.php
├── customer/
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│   └── images/
├── includes/
│   ├── header.php
│   └── footer.php
├── config/
│   ├── config.php
│   └── database.php
├── uploads/
├── api/
│   ├── cart.php
│   ├── wishlist.php
│   ├── coupon.php
│   ├── order.php
│   └── review.php
├── classes/
│   ├── User.php
│   ├── Product.php
│   ├── Cart.php
│   ├── Order.php
│   ├── Wishlist.php
│   ├── Category.php
│   ├── Brand.php
│   ├── Review.php
│   ├── Coupon.php
│   └── Address.php
├── database/
│   └── schema.sql
├── templates/
├── index.php
├── login.php
├── register.php
├── forgot-password.php
├── reset-password.php
├── logout.php
├── product.php
├── search.php
├── cart.php
├── checkout.php
├── order-success.php
├── orders.php
├── order-details.php
├── wishlist.php
└── profile.php
```

## Usage

### Customer Side
1. Register a new account or login
2. Browse products using search and filters
3. Add products to cart
4. Apply coupon codes (if available)
5. Proceed to checkout
6. Add billing and shipping addresses
7. Select payment method
8. Place order
9. Track order status from My Orders page
10. Manage profile and addresses

### Admin Side
1. Login to admin panel at `/admin/login.php`
2. View dashboard statistics
3. Manage products, categories, and brands
4. Process orders and update status
5. Manage customers
6. Create and manage coupons
7. View reports and analytics
8. Manage banners for homepage
9. Approve/reject reviews
10. Configure site settings

## Payment Gateway Integration

The project is ready for payment gateway integration. To enable:

### Razorpay
1. Get API keys from Razorpay dashboard
2. Add keys in Admin → Settings → Razorpay Settings
3. Implement payment processing in checkout

### Stripe
1. Get API keys from Stripe dashboard
2. Add keys in Admin → Settings → Stripe Settings
3. Implement payment processing in checkout

### PayPal
1. Get API credentials from PayPal developer dashboard
2. Add credentials in Admin → Settings → PayPal Settings
3. Implement payment processing in checkout

## Security Features

- Password hashing using bcrypt
- SQL injection prevention using PDO prepared statements
- XSS protection using htmlspecialchars
- CSRF protection (can be enhanced with tokens)
- Session management
- Remember me with secure tokens
- Input validation and sanitization

## Customization

### Change Site Name
Update in `config/config.php`:
```php
define('SITE_NAME', 'Your Store Name');
```

### Change GST Percentage
Update in `config/config.php`:
```php
define('DEFAULT_GST', 18);
```

### Change Shipping Charges
Update in `config/config.php`:
```php
define('DEFAULT_SHIPPING', 50);
define('FREE_SHIPPING_THRESHOLD', 500);
```

## Troubleshooting

### Database Connection Error
- Check database credentials in `config/config.php`
- Ensure MySQL server is running
- Verify database exists

### File Upload Issues
- Check folder permissions for `uploads/` directory
- Ensure PHP has write permissions
- Check `upload_max_filesize` and `post_max_size` in php.ini

### Session Issues
- Check session save path in php.ini
- Ensure session directory is writable
- Clear browser cookies

## Support

For issues or questions, please check:
- Database schema in `database/schema.sql`
- Configuration in `config/config.php`
- Error logs in your web server error log

## License

This project is for educational purposes. Feel free to modify and use as needed.

## Credits

Built with PHP 8, MySQL, Bootstrap 5, and SweetAlert2.
