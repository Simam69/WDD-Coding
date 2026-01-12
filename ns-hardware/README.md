# 🔧 Hardware Shop - Hardware E-commerce Website

A modern, responsive e-commerce website for selling hardware products including hand tools, power tools, fasteners, plumbing supplies, electrical components, and safety equipment.

## Features

### 🏪 Customer Features
- **Modern Homepage** - Attractive landing page with hero section and product showcase
- **Product Catalog** - Browse headwear by categories with detailed product information
- **Shopping Cart** - Add products to cart and manage quantities
- **User Accounts** - Customer registration and login system
- **Order History** - View past purchases and order details
- **Responsive Design** - Works perfectly on desktop, tablet, and mobile devices

### 👨‍💼 Admin Features
- **Admin Dashboard** - Comprehensive management interface with quick stats
- **Product Management** - Add, edit, and delete headwear products
- **Inventory Tracking** - Monitor stock levels with low stock warnings
- **Category Management** - Organize products by headwear types
- **Supplier Management** - Track supplier information and relationships
- **Customer Management** - View and manage customer accounts
- **Order Management** - Process and track customer orders

### 🎯 Headwear-Specific Features
- **Product Categories** - Baseball Caps, Beanies, Fedoras, Sun Hats, Bucket Hats, Visors
- **Product Attributes** - Color, size, material, brand tracking
- **Sample Products** - Pre-loaded with realistic headwear inventory
- **Seasonal Considerations** - Built with seasonal headwear trends in mind

## Quick Start

### Prerequisites
- Web server (Apache/Nginx)
- PHP 7.0 or higher
- MySQL 5.6 or higher

### Installation

1. **Download/Clone the files** to your web server directory

2. **Set up the database:**
   - Visit `http://yoursite.com/setup.php` in your browser
   - This will automatically create the database and sample data

3. **Configure database connection** (if needed):
   - Edit `db.php` if your MySQL credentials are different from the defaults

4. **Access the website:**
   - Visit `http://yoursite.com/index.php` to see the store
   - Login as admin using the credentials below

### Default Admin Account
- **Email:** admin@hardware.com
- **Password:** admin123

⚠️ **Important:** Change the admin password after first login!

## File Structure

```
headwear-ecommerce/
├── index.php              # Homepage with product catalog
├── login.php              # User login page
├── register.php           # User registration page
├── dashboard.php          # Admin dashboard
├── products.php           # Product management (admin)
├── add_product.php        # Add new products (admin)
├── suppliers.php          # Supplier management (admin)
├── customers.php          # Customer management (admin)
├── orders.php             # Order management (admin)
├── cart.php               # Shopping cart
├── checkout.php           # Checkout process
├── order_history.php      # Customer order history
├── add_to_cart.php        # Add to cart handler
├── logout.php             # Logout handler
├── db.php                 # Database connection
├── schema.sql             # Database schema and sample data
├── style.css              # Modern responsive styling
├── setup.php              # Database setup script
└── README.md              # This file
```

## Database Schema

The system uses 6 main tables:

- **users** - User accounts (admin/customer)
- **categories** - Headwear categories
- **suppliers** - Supplier information
- **products** - Product catalog with headwear-specific fields
- **customers** - Customer profiles
- **orders** & **order_items** - Order tracking

## Customization

### Adding New Product Categories
1. Go to Admin Dashboard
2. Use phpMyAdmin or similar to add categories to the `categories` table
3. Categories will automatically appear in product forms and navigation

### Styling
- Edit `style.css` to customize colors, fonts, and layout
- The design uses CSS Grid and Flexbox for responsive layouts
- Color scheme can be easily changed by updating CSS variables

### Adding Features
- The codebase is modular and well-commented
- Add new pages by following the existing patterns
- All forms include CSRF protection and input validation

## Sample Products Included

The setup includes sample headwear products:
- Classic Baseball Cap ($24.99)
- Wool Beanie ($19.99)
- Vintage Fedora ($89.99)
- Wide Brim Sun Hat ($34.99)
- Bucket Hat ($22.99)
- Sports Visor ($16.99)

## Security Features

- Password hashing (upgrade to password_hash() for production)
- SQL injection protection with escaped queries
- Session management for user authentication
- Admin-only access controls
- Input validation and sanitization

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Production Deployment

Before going live:

1. **Update database credentials** in `db.php`
2. **Change admin password** from default
3. **Use HTTPS** for secure transactions
4. **Implement proper password hashing** (replace MD5 with password_hash())
5. **Add payment processing** integration
6. **Set up email notifications** for orders
7. **Configure backup systems**

## Support

This is a complete, functional headwear e-commerce system ready for customization and deployment. The code is well-documented and follows PHP best practices for easy maintenance and extension.

## License

Open source - feel free to modify and use for your headwear business!

---

**Happy selling! 🧢**