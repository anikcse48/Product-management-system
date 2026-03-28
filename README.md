# DevPanel - Complete Management System

A full-featured login system with dashboard, forms, reports, and analytics.

## 🚀 Features

| Feature | Description |
|---------|-------------|
| **Authentication** | Secure login, session management, logout |
| **Dashboard** | Statistics cards, quick actions, recent users |
| **Forms** | User, Product, Order, Invoice, Contact, Event, Group, Settings |
| **Reports** | Order/Product reports with Excel/CSV/DB export |
| **Analytics** | Interactive charts for products and orders (Chart.js) |
| **UI** | Responsive sidebar, modern gradient design, Font Awesome icons |

## 🛠️ Tech Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Libraries**: Chart.js, Font Awesome

## 📁 Project Structure
login_system/
├── index.html # Login page
├── dashboard.php # Main dashboard
├── dashboard.css/js # Styles & scripts
├── db_connection.php # Database config
├── logout.php # Logout handler
├── pages/ # All forms & reports
│ ├── user_form.php
│ ├── product_form.php
│ ├── order_form.php
│ ├── orders_report.php
│ ├── product_graphs.php
│ └── ... (process files)
└── uploads/ # Image uploads

text

## 🗄️ Database Tables

| Table | Purpose |
|-------|---------|
| users | User accounts |
| products | Product inventory |
| orders | Order management |
| invoices | Billing records |
| contacts | Messages |
| events | Event management |
| groups | User groups |
| settings | System config |

## ⚙️ Installation

### 1. Prerequisites
- XAMPP / WAMP / MAMP
- PHP 7.4+, MySQL 5.7+

### 2. Setup
```bash
# Clone to htdocs
git clone https://github.com/yourusername/login_system.git

# Start XAMPP
# Apache on port 80/8080
# MySQL on port 3306
3. Database
sql
CREATE DATABASE user_login_system;
USE user_login_system;
-- Run the provided SQL script
4. Configure
Edit db_connection.php:

php
$servername = "localhost";  // or your IP
$username = "root";
$password = "";
$dbname = "user_login_system";
5. Access
text
http://localhost/login_system/index.html
Default Login:

Username: admin

Password: admin123

🔧 Configuration
Change Base URL (for IP access)
php
$base_url = "http://your-ip:8080/login_system";
Enable Debug Mode
In pages/settings_form.php → General tab

📊 Reports & Export
Report	Export Options
Order Report	Excel (.xls), CSV, SQL
Product Report	Excel (.xls), CSV, SQL
Analytics	Interactive Chart.js graphs
🔒 Security Notes
Current (Learning)
MD5 password hashing

Session authentication

Basic SQL injection prevention

For Production ⚠️
php
// Use password_hash() instead of MD5
$hash = password_hash($password, PASSWORD_DEFAULT);

// Use prepared statements
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);

// Force HTTPS
if(empty($_SERVER['HTTPS'])) {
    header("Location: https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
}
🐛 Common Issues
Problem	Solution
Table doesn't exist	Run SQL script in phpMyAdmin
Connection failed	Check XAMPP services & db_connection.php
404 error	Verify file paths (../ or ./)
Export not working	Ensure export files exist in pages/
📱 Browser Support
Chrome 60+ | Firefox 55+ | Safari 12+ | Edge 79+

📄 License
Educational purpose only. Free to use and modify.

👨‍💻 Author
DevPanel Team

Quick Start:

Start XAMPP

Import SQL database

Open http://localhost/login_system

Login with admin / admin123
