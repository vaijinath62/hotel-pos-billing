# Hotel POS Billing System

A comprehensive Point of Sale (POS) billing solution designed for hotels, restaurants, and hospitality businesses. This system provides fast billing, easy management, and complete control over your business operations.

![PHP Version](https://img.shields.io/badge/PHP-%3E%3D5.3.7-blue)
![CodeIgniter](https://img.shields.io/badge/CodeIgniter-3.x-orange)
![License](https://img.shields.io/badge/License-MIT-green)

## 🌟 Features

### 💰 Bill Management
- **Real-time Bill Creation**: Create and manage bills instantly with live updates
- **Bill History**: Comprehensive bill history with advanced search capabilities
- **Bill Printing**: Direct thermal printer support with ESC/POS commands
- **Multiple Payment Modes**: Support for various payment methods
- **Bill Cancellation**: Cancel bills with complete audit trails
- **Table Management**: Assign bills to tables and track table status

### 🍽️ Menu Management
- **Complete Menu Control**: Manage menu items with categories, pricing, and descriptions
- **Stock Management**: Track inventory and stock levels
- **Menu Categories**: Organize items by categories for easy navigation
- **Real-time Updates**: Instant menu synchronization across all devices

### 📱 QR Menu Card
- **Contactless Digital Menu**: Generate unique QR codes for each table
- **Customer Self-Service**: Customers scan QR codes to view menu on their smartphones
- **Always Up-to-Date**: Real-time menu updates without printing new menus
- **Hygienic Solution**: Eliminates physical menu cards

### 👨‍🍳 Kitchen Management
- **Real-time Order Tracking**: Server-Sent Events (SSE) for live kitchen updates
- **Order Status**: Track order status from pending to ready
- **Kitchen Dashboard**: Dedicated interface for kitchen staff
- **Quantity Updates**: Automatic kitchen notifications when quantities change

### 📊 Reports & Analytics
- **Sales Reports**: Comprehensive sales analytics and reporting
- **Daily/Weekly/Monthly Reports**: Flexible reporting periods
- **Top Selling Items**: Track best-selling menu items
- **Financial Intelligence**: Advanced financial reporting for data-driven decisions

### 👥 Staff Management
- **User Management**: Manage staff with role-based access
- **Department Management**: Organize staff by departments
- **Activity Logging**: Complete audit trail of all system activities
- **Access Control**: Secure authentication and authorization

### 💸 Expense Management
- **Expense Tracking**: Record and categorize business expenses
- **Daily Expense Reports**: Track daily operational costs
- **Expense Analytics**: Analyze spending patterns

### 🖨️ Thermal Printer Support
- **ESC/POS Commands**: Direct thermal printer support
- **Bill Formatting**: Optimized bill layout for thermal printers
- **QR Code Printing**: Print QR codes on bills
- **Auto-print**: Direct printing without preview (configurable)

## 🛠️ Technology Stack

- **Framework**: CodeIgniter 3.x
- **Backend**: PHP (>= 5.3.7, recommended >= 7.0)
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla JS)
- **Real-time Updates**: Server-Sent Events (SSE)
- **Icons**: Font Awesome
- **Printing**: ESC/POS commands for thermal printers

## 📋 Requirements

- **Web Server**: Apache (with mod_rewrite) or Nginx
- **PHP**: Version 5.3.7 or higher (PHP 7.0+ recommended)
- **Database**: MySQL 5.6+ or MariaDB 10.0+
- **PHP Extensions**:
  - mysqli
  - mbstring
  - json
  - session
  - gd (for image processing)

## 🚀 Installation

### Step 1: Clone the Repository

```bash
git clone https://github.com/vaijinath62/hotel-pos-billing.git
cd hotel-pos-billing
```

### Step 2: Database Setup

1. Create a new MySQL database:
```sql
CREATE DATABASE hotel CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

2. Import the database schema:
```bash
# Using phpMyAdmin or MySQL command line
mysql -u your_username -p hotel < application/hotel.sql
```

Or import `application/hotel.sql` through phpMyAdmin.

### Step 3: Configure Database

Edit `application/config/database.php`:

```php
$db['default'] = array(
    'dsn'   => '',
    'hostname' => 'localhost',
    'username' => 'your_database_username',
    'password' => 'your_database_password',
    'database' => 'hotel',
    'dbdriver' => 'mysqli',
    // ... other settings
);
```

### Step 4: Configure Base URL

Edit `application/config/config.php`:

```php
$config['base_url'] = 'http://localhost/hotel/';
// Change to your actual domain for production
```

### Step 5: Set Permissions

Ensure the following directories are writable:

```bash
chmod -R 755 application/cache
chmod -R 755 application/logs
chmod -R 755 application/sessions
chmod -R 755 uploads
```

### Step 6: Access the Application

1. Open your browser and navigate to: `http://localhost/hotel/`
2. Default login credentials:
   - **Username**: Check your database `users` table
   - **Password**: Check your database `users` table

## ⚙️ Configuration

### Printer Configuration

For thermal printer support, configure your printer settings in:
- `application/controllers/Home.php` - `bill_print_direct()` method
- `application/views/bill_print.php` - Print CSS and formatting

### Session Configuration

Edit `application/config/config.php` for session settings:

```php
$config['sess_driver'] = 'files';
$config['sess_save_path'] = APPPATH . 'sessions/';
```

### Security Settings

1. **CSRF Protection**: Enabled by default in `application/config/config.php`
2. **XSS Filtering**: Enabled globally
3. **Password Encryption**: Update password hashing in `application/models/CommonModel.php`

## 📱 Usage

### Bill Dashboard

1. Navigate to **Bill Dashboard**
2. Select a table
3. Add menu items with quantities
4. Update quantities as needed (triggers kitchen notifications)
5. Click **Print Bill** to generate and print the bill

### Kitchen Orders

1. Access **Kitchen Dashboard**
2. View real-time orders via Server-Sent Events
3. Mark orders as ready when completed
4. Track order status and quantities

### Menu Management

1. Go to **Menu List**
2. Add/edit/delete menu items
3. Set prices and categories
4. Upload menu item images

### QR Menu Card

1. Generate QR codes for tables
2. Customers scan QR codes to view menu
3. Menu updates automatically reflect on customer devices

## 📁 Project Structure

```
hotel/
├── application/
│   ├── config/          # Configuration files
│   ├── controllers/     # Controllers (Home.php, Login.php)
│   ├── models/          # Models (CommonModel.php, AdvancedModel.php)
│   ├── views/           # View templates
│   │   ├── bill_dashboard.php
│   │   ├── bill_dashboard_mobile.php
│   │   ├── bill_print.php
│   │   ├── kitchen.php
│   │   ├── menu_list.php
│   │   └── ...
│   ├── hooks/           # CodeIgniter hooks
│   ├── libraries/       # Custom libraries
│   ├── helpers/         # Helper functions
│   └── hotel.sql        # Database schema
├── assets/
│   ├── css/             # Stylesheets
│   ├── js/              # JavaScript files
│   ├── images/          # Images and icons
│   └── fonts/           # Font files
├── system/              # CodeIgniter core files
├── uploads/             # Uploaded files
├── index.php            # Entry point
└── README.md            # This file
```

## 🔧 Key Features Implementation

### Real-time Kitchen Updates

The system uses Server-Sent Events (SSE) to push real-time updates to the kitchen dashboard:

```javascript
// Kitchen dashboard automatically receives updates
// when orders are added or quantities change
```

### Quantity Update Logic

When quantities are updated:
1. Original bill item is updated with new quantity
2. New entry is created for kitchen notification
3. Bill dashboard shows only unique items (no duplicates)
4. Kitchen receives fresh notification

### Thermal Printer Support

- ESC/POS command generation for thermal printers
- Optimized bill formatting (80mm width)
- QR code printing support
- Direct print functionality (Windows)

## 🐛 Troubleshooting

### Issue: Database Connection Error
- Check database credentials in `application/config/database.php`
- Ensure MySQL service is running
- Verify database exists and is accessible

### Issue: Session Errors
- Check `application/sessions/` directory permissions
- Verify session configuration in `config.php`

### Issue: Print Preview Still Shows
- Browser security prevents bypassing print dialog
- Configure printer as default in Windows
- Use server-side direct printing for advanced setup

### Issue: Kitchen Updates Not Working
- Check Server-Sent Events (SSE) support in browser
- Verify `kitchen.php` view is loading correctly
- Check browser console for errors

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the `license.txt` file for details.

## 👤 Author

**Vaijinath**

- GitHub: [@vaijinath62](https://github.com/vaijinath62)

## 🙏 Acknowledgments

- CodeIgniter Framework
- Font Awesome for icons
- All contributors and users of this project

## 📞 Support

For support, please open an issue on the [GitHub repository](https://github.com/vaijinath62/hotel-pos-billing/issues).

---

⭐ If you find this project helpful, please consider giving it a star on GitHub!

