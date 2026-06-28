# ShopFlipkart - E-Commerce Website

A fully functional e-commerce shopping website similar to Flipkart, built with PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap.

## Features

### User Features
- Home page with banner slider, categories, and featured products
- Product listing page with filters (price, category, rating)
- Product details page with images, description, price, rating, stock status
- Search functionality
- Add to cart functionality
- Update cart quantity
- Remove items from cart
- Wishlist system
- User registration and login system
- User profile page
- Order checkout page
- Order confirmation page
- Order history page
- Responsive design for mobile, tablet, and desktop

### Admin Panel
- Admin login/logout
- Dashboard with statistics (total users, orders, products, revenue)
- Add new products
- Edit/update products
- Delete products
- Upload product images
- Manage product categories
- View and manage orders
- Update order status (pending, shipped, delivered)
- Manage users
- Product inventory management

## Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Backend**: PHP (Core PHP)
- **Database**: MySQL
- **Server**: Apache (XAMPP compatible)

## Folder Structure

```
/ecommerce
├── /admin               # Admin panel files
│   ├── index.php        # Dashboard
│   ├── products.php      # Product management
│   ├── categories.php   # Category management
│   ├── orders.php       # Order management
│   ├── users.php        # User management
│   ├── reviews.php      # Review management
│   ├── login.php        # Admin login
│   ├── logout.php       # Admin logout
│   └── header.php       # Admin header
├── /assets
│   ├── /css             # CSS files
│   │   └── style.css    # Main stylesheet
│   └── /js              # JavaScript files
│       └── main.js      # Main JavaScript
├── /includes            # PHP includes
│   ├── config.php       # Configuration
│   ├── database.php     # Database connection
│   ├── header.php      # Site header
│   └── footer.php      # Site footer
├── /uploads            # Uploaded images
├── index.php           # Home page
├── products.php        # Product listing
├── product.php         # Product detail
├── cart.php           # Shopping cart
├── checkout.php        # Checkout page
├── login.php           # User login
├── register.php        # User registration
├── profile.php         # User profile
├── orders.php          # User orders
├── wishlist.php        # User wishlist
├── search.php          # Search results
├── order-success.php   # Order success page
├── cart-action.php    # Cart AJAX actions
├── wishlist-action.php# Wishlist AJAX actions
├── submit-review.php   # Submit review
├── logout.php          # User logout
└── database.sql        # Database schema
```

## Installation Steps

### 1. Install XAMPP
- Download and install XAMPP from https://www.apachefriends.org/
- Start Apache and MySQL services

### 2. Setup Database
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `shopflipkart`
3. Click on the database and import the `database.sql` file

### 3. Configure Project
1. Copy the `ecommerce` folder to your XAMPP htdocs directory:
   - `C:\xampp\htdocs\ecommerce` (Windows)
   - `/opt/lampp/htdocs/ecommerce` (Linux)

2. Update database credentials in `includes/database.php` if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'shopflipkart');
   ```

### 4. Access the Website
- **User Site**: http://localhost/ecommerce/
- **Admin Panel**: http://localhost/ecommerce/admin/
- **Admin Login**: username: `admin`, password: `admin123`

### 5. Default Admin Credentials
- Username: admin
- Password: admin123
- Email: admin@shopflipkart.com

### 6. Sample User Credentials
- Email: john@example.com
- Password: user123

## Database Tables

- `admins` - Admin users
- `users` - Registered users
- `categories` - Product categories
- `products` - Products
- `cart` - Shopping cart items
- `wishlist` - Wishlist items
- `orders` - Customer orders
- `order_items` - Order details
- `reviews` - Product reviews

## Security Features

- Prepared statements for SQL queries
- Input validation and sanitization
- Password hashing with bcrypt
- Session-based authentication
- Protected admin routes

## Demo Products

The database includes sample products across various categories like:
- Electronics (Smartphones, Laptops, Headphones)
- Fashion (Clothing, Shoes)
- Home & Furniture (TV, AC, Refrigerator)
- Books
- Sports Equipment
- Beauty Products

## Customization

### Adding Products
1. Login to Admin Panel
2. Go to Products → Add New Product
3. Fill in product details and upload image

### Changing Site Name
Edit `includes/config.php`:
```php
define('SITE_NAME', 'Your Shop Name');
```

## License

This project is for educational purposes.
