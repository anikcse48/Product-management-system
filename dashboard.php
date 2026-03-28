<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

require_once 'db_connection.php';

// Get statistics
$total_users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];

$total_products = 0;
$products_check = $conn->query("SHOW TABLES LIKE 'products'");
if($products_check->num_rows > 0) {
    $total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
}

$total_orders = 0;
$total_revenue = 0;
$orders_check = $conn->query("SHOW TABLES LIKE 'orders'");
if($orders_check->num_rows > 0) {
    $total_orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
    $revenue_result = $conn->query("SELECT SUM(total_amount) as total FROM orders");
    $total_revenue = $revenue_result ? $revenue_result->fetch_assoc()['total'] : 0;
}

// ====== নতুন অংশ: গ্রাফের জন্য ডাটা কোয়েরি ======
// Product category data for graph
$category_data = [];
$category_sql = "SELECT category, COUNT(*) as count FROM products GROUP BY category";
$category_result = $conn->query($category_sql);
while($row = $category_result->fetch_assoc()) {
    $category_data[] = $row;
}

// Order status data for graph
$status_data = [];
$status_sql = "SELECT order_status, COUNT(*) as count FROM orders GROUP BY order_status";
$status_result = $conn->query($status_sql);
while($row = $status_result->fetch_assoc()) {
    $status_data[] = $row;
}

// Monthly sales data
$monthly_data = [];
$monthly_sql = "SELECT DATE_FORMAT(order_date, '%b') as month, SUM(total_amount) as total 
                FROM orders 
                WHERE order_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                GROUP BY DATE_FORMAT(order_date, '%b')
                ORDER BY order_date";
$monthly_result = $conn->query($monthly_sql);
while($row = $monthly_result->fetch_assoc()) {
    $monthly_data[] = $row;
}
// ====== নতুন অংশ শেষ ======
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo $_SESSION['username']; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="dashboard.css">
    <!-- ====== নতুন অংশ: Chart.js লাইব্রেরি ====== -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- ====== নতুন অংশ শেষ ====== -->
    
    <?php
    $base_url = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . $_SERVER['HTTP_HOST'] . '/login_system';
    ?>
    <script>
        const BASE_URL = "<?php echo $base_url; ?>";
    </script>
    
    <!-- ====== নতুন অংশ: গ্রাফের জন্য স্টাইল ====== -->
    <style>
        .graphs-section {
            margin: 30px;
        }
        
        .graphs-section h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .graphs-section h2 i {
            color: #667eea;
            font-size: 28px;
        }
        
        .graph-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .graph-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .graph-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .graph-card h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .graph-card h3 i {
            color: #667eea;
        }
        
        .graph-container {
            height: 250px;
            position: relative;
        }
        
        .view-all-link {
            text-align: right;
            margin-top: 10px;
        }
        
        .view-all-link a {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        
        .view-all-link a:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .graph-grid {
                grid-template-columns: 1fr;
            }
        
        }
        /* Recent Users Section Styling */
.recent-users-section {
    background: white;
    border-radius: 20px;
    padding: 25px;
    margin: 20px 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 15px;
}

.header-left i {
    font-size: 28px;
    color: #667eea;
    background: rgba(102, 126, 234, 0.1);
    padding: 12px;
    border-radius: 12px;
}

.header-left h2 {
    font-size: 20px;
    color: #333;
    margin: 0;
    font-weight: 600;
}

.badge {
    background: #667eea;
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
}

.view-all-link {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 10px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
}

.view-all-link:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.users-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.user-card {
    background: #f8fafc;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    transition: all 0.3s;
    border: 1px solid #eef2f6;
    position: relative;
    overflow: hidden;
}

.user-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    opacity: 0;
    transition: opacity 0.3s;
}

.user-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    border-color: transparent;
}

.user-card:hover::before {
    opacity: 1;
}

.user-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    flex-shrink: 0;
}

.user-info {
    flex: 1;
}

.user-info h3 {
    margin: 0 0 8px 0;
    font-size: 16px;
    font-weight: 600;
    color: #333;
}

.user-info .designation {
    margin: 0 0 5px 0;
    font-size: 13px;
    color: #666;
    display: flex;
    align-items: center;
    gap: 5px;
}

.user-info .designation i {
    color: #667eea;
    font-size: 12px;
}

.user-info .join-date {
    margin: 0;
    font-size: 12px;
    color: #888;
    display: flex;
    align-items: center;
    gap: 5px;
}

.user-info .join-date i {
    color: #48dbfb;
    font-size: 12px;
}

.user-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
    opacity: 0;
    transition: opacity 0.3s;
}

.user-card:hover .user-actions {
    opacity: 1;
}

.action-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s;
    background: white;
    color: #667eea;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    text-decoration: none;
}

.action-btn.edit {
    color: #48dbfb;
}

.action-btn.view {
    color: #667eea;
}

.action-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 5px 12px rgba(0,0,0,0.15);
}

.section-footer {
    text-align: center;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #eef2f6;
}

.view-all-users {
    color: #667eea;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 20px;
    border-radius: 8px;
    transition: all 0.3s;
}

.view-all-users:hover {
    background: rgba(102, 126, 234, 0.1);
    gap: 12px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .recent-users-section {
        margin: 15px;
        padding: 20px;
    }
    
    .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .users-grid {
        grid-template-columns: 1fr;
    }
    
    .user-actions {
        opacity: 1;
    }
}

/* Animation for new users */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.user-card {
    animation: slideIn 0.5s ease forwards;
}

.user-card:nth-child(1) { animation-delay: 0.1s; }
.user-card:nth-child(2) { animation-delay: 0.2s; }
.user-card:nth-child(3) { animation-delay: 0.3s; }
.user-card:nth-child(4) { animation-delay: 0.4s; }
.user-card:nth-child(5) { animation-delay: 0.5s; }
    </style>
    <!-- ====== নতুন অংশ শেষ ====== -->
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-code"></i>
                <h2>Dev<span>Panel</span></h2>
            </div>
            
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <div>
                    <h4><?php echo htmlspecialchars($_SESSION['username']); ?></h4>
                    <p><?php echo htmlspecialchars($_SESSION['designation']); ?></p>
                </div>
            </div>
            
            <!-- Menu Items -->
            <ul class="menu">
                <li class="active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </li>
                <li>
                    <i class="fas fa-user"></i>
                    <span>User Form</span>
                </li>
                <li>
                    <i class="fas fa-box"></i>
                    <span>Product Form</span>
                </li>
                <li>
                    <i class="fas fa-shopping-cart"></i>
                    <span>Order Form</span>
                </li>
                <li>
                    <i class="fas fa-file"></i>
                    <span>Invoice Form</span>
                </li>
                <li>
                    <i class="fas fa-chart-bar"></i>
                    <span>Report Form</span>
                </li>
                <li>
                    <i class="fas fa-cog"></i>
                    <span>Settings Form</span>
                </li>
                <li>
                    <i class="fas fa-envelope"></i>
                    <span>Contact Form</span>
                </li>
                <li>
                    <i class="fas fa-calendar"></i>
                    <span>Event Form</span>
                </li>
                <li>
                    <i class="fas fa-users"></i>
                    <span>Group Form</span>
                </li>
                <!-- ====== নতুন অংশ: Graph Links ====== -->
                <li>
                    <i class="fas fa-chart-pie"></i>
                    <span>Product Graphs</span>
                </li>
                <li>
                    <i class="fas fa-chart-line"></i>
                    <span>Order Graphs</span>
                </li>
                <!-- ====== নতুন অংশ শেষ ====== -->
                <li>
                    <i class="fas fa-shopping-cart"></i>
                    <span>Orders Report</span>
                </li>
                <li>
                    <i class="fas fa-box"></i>
                    <span>Products Report</span>
                </li>
                <li class="logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
                <div class="header-right">
                    <i class="fas fa-bell"></i>
                    <i class="fas fa-user-circle"></i>
                </div>
            </div>
            
            <!-- Dashboard Cards -->
            <div class="cards">
                <div class="card">
                    <i class="fas fa-users"></i>
                    <div>
                        <h3>Total Users</h3>
                        <p><?php echo $total_users; ?></p>
                    </div>
                </div>
                <div class="card">
                    <i class="fas fa-box"></i>
                    <div>
                        <h3>Products</h3>
                        <p><?php echo $total_products; ?></p>
                    </div>
                </div>
                <div class="card">
                    <i class="fas fa-shopping-cart"></i>
                    <div>
                        <h3>Orders</h3>
                        <p><?php echo $total_orders; ?></p>
                    </div>
                </div>
                <div class="card">
                    <i class="fas fa-chart-line"></i>
                    <div>
                        <h3>Revenue</h3>
                        <p>$<?php echo number_format($total_revenue, 2); ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions with Proper Icons -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin: 20px 30px;">
    
    <!-- User Form - User Icon -->
    <a href="pages/user_form.php" style="text-decoration: none;">
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; text-align: center; transition: transform 0.3s;" 
             onmouseover="this.style.transform='translateY(-5px)'" 
             onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-user-plus" style="font-size: 30px; margin-bottom: 10px;"></i>
            <h3 style="margin: 0; font-size: 16px;">Add User</h3>
        </div>
    </a>
    
    <!-- Product Form - Box Icon -->
    <a href="pages/product_form.php" style="text-decoration: none;">
        <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 20px; border-radius: 10px; text-align: center; transition: transform 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)'" 
             onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-cube" style="font-size: 30px; margin-bottom: 10px;"></i>
            <h3 style="margin: 0; font-size: 16px;">Add Product</h3>
        </div>
    </a>
    
    <!-- Order Form - Shopping Cart Icon -->
    <a href="pages/order_form.php" style="text-decoration: none;">
        <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 20px; border-radius: 10px; text-align: center; transition: transform 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)'" 
             onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-shopping-cart" style="font-size: 30px; margin-bottom: 10px;"></i>
            <h3 style="margin: 0; font-size: 16px;">New Order</h3>
        </div>
    </a>
    
    <!-- Invoice Form - File Invoice Icon -->
    <a href="pages/invoice_form.php" style="text-decoration: none;">
        <div style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; padding: 20px; border-radius: 10px; text-align: center; transition: transform 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)'" 
             onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-file-invoice" style="font-size: 30px; margin-bottom: 10px;"></i>
            <h3 style="margin: 0; font-size: 16px;">Invoice</h3>
        </div>
    </a>
    
    <!-- Report Form - Chart Bar Icon -->
    <a href="pages/report_form.php" style="text-decoration: none;">
        <div style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); color: white; padding: 20px; border-radius: 10px; text-align: center; transition: transform 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)'" 
             onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-chart-bar" style="font-size: 30px; margin-bottom: 10px;"></i>
            <h3 style="margin: 0; font-size: 16px;">Reports</h3>
        </div>
    </a>
    
    <!-- Settings Form - Cog Icon (Your requested) -->
    <a href="pages/settings_form.php" style="text-decoration: none;">
        <div style="background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%); color: white; padding: 20px; border-radius: 10px; text-align: center; transition: transform 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)'" 
             onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-cog" style="font-size: 30px; margin-bottom: 10px;"></i>
            <h3 style="margin: 0; font-size: 16px;">Settings</h3>
        </div>
    </a>
    
    <!-- Contact Form - Envelope Icon (Your requested) -->
    <a href="pages/contact_form.php" style="text-decoration: none;">
        <div style="background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); color: white; padding: 20px; border-radius: 10px; text-align: center; transition: transform 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)'" 
             onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-envelope" style="font-size: 30px; margin-bottom: 10px;"></i>
            <h3 style="margin: 0; font-size: 16px;">Contact</h3>
        </div>
    </a>
    
    <!-- Event Form - Calendar Icon (Your requested) -->
    <a href="pages/event_form.php" style="text-decoration: none;">
        <div style="background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); color: white; padding: 20px; border-radius: 10px; text-align: center; transition: transform 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)'" 
             onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-calendar-alt" style="font-size: 30px; margin-bottom: 10px;"></i>
            <h3 style="margin: 0; font-size: 16px;">Event</h3>
        </div>
    </a>
    
    <!-- Group Form - Users Icon (Your requested) -->
    <a href="pages/group_form.php" style="text-decoration: none;">
        <div style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; padding: 20px; border-radius: 10px; text-align: center; transition: transform 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)'" 
             onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-users" style="font-size: 30px; margin-bottom: 10px;"></i>
            <h3 style="margin: 0; font-size: 16px;">Group</h3>
        </div>
    </a>
    
    <!-- Dashboard - Home Icon -->
    <a href="dashboard.php" style="text-decoration: none;">
        <div style="background: linear-gradient(135deg, #5f2c82 0%, #49a09d 100%); color: white; padding: 20px; border-radius: 10px; text-align: center; transition: transform 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)'" 
             onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-home" style="font-size: 30px; margin-bottom: 10px;"></i>
            <h3 style="margin: 0; font-size: 16px;">Dashboard</h3>
        </div>
    </a>
    
    <!-- Logout - Sign Out Icon -->
    <a href="logout.php" style="text-decoration: none;" onclick="return confirm('Are you sure you want to logout?')">
        <div style="background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%); color: white; padding: 20px; border-radius: 10px; text-align: center; transition: transform 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)'" 
             onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-sign-out-alt" style="font-size: 30px; margin-bottom: 10px;"></i>
            <h3 style="margin: 0; font-size: 16px;">Logout</h3>
        </div>
    </a>
</div>

            <!-- ====== নতুন অংশ: গ্রাফ সেকশন ====== -->
            <div class="graphs-section">
                <h2><i class="fas fa-chart-pie"></i> Quick Analytics</h2>
                
                <div class="graph-grid">
                    <!-- Product Categories Graph -->
                    <div class="graph-card">
                        <h3><i class="fas fa-boxes"></i> Products by Category</h3>
                        <div class="graph-container">
                            <canvas id="categoryChart"></canvas>
                        </div>
                        <div class="view-all-link">
                            <a href="pages/product_graphs.php"><i class="fas fa-arrow-right"></i> View Details</a>
                        </div>
                    </div>
                    
                    <!-- Order Status Graph -->
                    <div class="graph-card">
                        <h3><i class="fas fa-chart-pie"></i> Orders by Status</h3>
                        <div class="graph-container">
                            <canvas id="statusChart"></canvas>
                        </div>
                        <div class="view-all-link">
                            <a href="pages/order_graphs.php"><i class="fas fa-arrow-right"></i> View Details</a>
                        </div>
                    </div>
                    
                    <!-- Monthly Sales Graph -->
                    <div class="graph-card">
                        <h3><i class="fas fa-chart-line"></i> Monthly Sales Trend</h3>
                        <div class="graph-container">
                            <canvas id="monthlyChart"></canvas>
                        </div>
                        <div class="view-all-link">
                            <a href="pages/order_graphs.php"><i class="fas fa-arrow-right"></i> View Details</a>
                        </div>
                    </div>
                    
                    <!-- Stock Status Graph -->
                    <div class="graph-card">
                        <h3><i class="fas fa-chart-bar"></i> Stock Status</h3>
                        <div class="graph-container">
                            <canvas id="stockChart"></canvas>
                        </div>
                        <div class="view-all-link">
                            <a href="pages/product_graphs.php"><i class="fas fa-arrow-right"></i> View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ====== নতুন অংশ শেষ ====== -->
            
            <!-- Recent Users Section - Professional Design -->
<div class="recent-users-section">
    <div class="section-header">
        <div class="header-left">
            <i class="fas fa-users"></i>
            <h2>Recent Users</h2>
            <span class="badge">Last 5 Users</span>
        </div>
        <a href="pages/user_form.php" class="view-all-link">
            <i class="fas fa-plus-circle"></i> Add New
        </a>
    </div>
    
    <div class="users-grid">
        <?php
        $recent_users = $conn->query("SELECT id, username, designation, created_at FROM users ORDER BY created_at DESC LIMIT 5");
        while($user = $recent_users->fetch_assoc()) {
            // Generate random avatar color based on username
            $colors = ['#667eea', '#764ba2', '#f093fb', '#f5576c', '#4facfe', '#00f2fe', '#43e97b', '#fa709a'];
            $color_index = crc32($user['username']) % count($colors);
            $avatar_color = $colors[$color_index];
            
            // Get initials from username
            $name_parts = explode(' ', $user['username']);
            $initials = '';
            foreach($name_parts as $part) {
                $initials .= strtoupper(substr($part, 0, 1));
            }
            $initials = substr($initials, 0, 2); // Max 2 characters
        ?>
        <div class="user-card">
            <div class="user-avatar" style="background: <?php echo $avatar_color; ?>;">
                <?php echo $initials ?: substr(strtoupper($user['username']), 0, 2); ?>
            </div>
            <div class="user-info">
                <h3><?php echo htmlspecialchars($user['username']); ?></h3>
                <p class="designation">
                    <i class="fas fa-briefcase"></i>
                    <?php echo htmlspecialchars($user['designation'] ?: 'No Designation'); ?>
                </p>
                <p class="join-date">
                    <i class="fas fa-calendar-alt"></i>
                    <?php echo date('d M Y', strtotime($user['created_at'])); ?>
                </p>
            </div>
            <div class="user-actions">
                <a href="pages/user_form.php?id=<?php echo $user['id']; ?>" class="action-btn edit" title="Edit User">
                    <i class="fas fa-edit"></i>
                </a>
                <button class="action-btn view" onclick="viewUser(<?php echo $user['id']; ?>)" title="View Details">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>
        <?php } ?>
    </div>
    
    <div class="section-footer">
        <a href="pages/users_report.php" class="view-all-users">
            <i class="fas fa-arrow-right"></i> View All Users
        </a>
    </div>
</div>
        </div>
    </div>
    
    <script src="dashboard.js"></script>
    <script>
        // Update active menu based on current page
        const currentPage = window.location.pathname.split('/').pop();
        const menuItems = document.querySelectorAll('.menu li');
        
        menuItems.forEach(item => {
            const span = item.querySelector('span');
            if(span) {
                const text = span.textContent.trim();
                if((currentPage === 'dashboard.php' && text === 'Dashboard') ||
                   (currentPage.includes('user_form') && text === 'User Form') ||
                   (currentPage.includes('product_form') && text === 'Product Form')||
                   (currentPage === 'order_form.php' && text === 'Order Form') ||
                   (currentPage.includes('invoice_form.php') && text === 'Invoice Form') ||
                   (currentPage === 'report_form.php' && text === 'Report Form') ||
                   (currentPage.includes('settings_form.php') && text === 'Settings Form') ||
                   (currentPage === 'contact_form.php' && text === 'Contact Form') ||
                   (currentPage === 'event_form.php' && text === 'Event Form') ||
                   (currentPage.includes('group_form.php') && text === 'Group Form') ||
                   (currentPage.includes('orders_report.php') && text === 'Orders Report') ||
                   (currentPage.includes('products_report.php') && text === 'Products Report')) {
                    item.classList.add('active');
                }
            }
        });
    </script>
    
    <!-- ====== নতুন অংশ: গ্রাফের জন্য JavaScript ====== -->
    <script>
        // Product Categories Chart
        const categoryCtx = document.getElementById('categoryChart')?.getContext('2d');
        if(categoryCtx) {
            new Chart(categoryCtx, {
                type: 'doughnut',
                data: {
                    labels: [<?php 
                        $labels = [];
                        $counts = [];
                        foreach($category_data as $cat) {
                            $labels[] = "'" . $cat['category'] . "'";
                            $counts[] = $cat['count'];
                        }
                        echo implode(',', $labels);
                    ?>],
                    datasets: [{
                        data: [<?php echo implode(',', $counts); ?>],
                        backgroundColor: ['#667eea', '#764ba2', '#f093fb', '#f5576c', '#4facfe'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { font: { size: 10 } }
                        }
                    }
                }
            });
        }
        
        // Order Status Chart
        const statusCtx = document.getElementById('statusChart')?.getContext('2d');
        if(statusCtx) {
            new Chart(statusCtx, {
                type: 'pie',
                data: {
                    labels: [<?php 
                        $labels = [];
                        $counts = [];
                        foreach($status_data as $status) {
                            $labels[] = "'" . ucfirst($status['order_status']) . "'";
                            $counts[] = $status['count'];
                        }
                        echo implode(',', $labels);
                    ?>],
                    datasets: [{
                        data: [<?php echo implode(',', $counts); ?>],
                        backgroundColor: ['#ffc107', '#17a2b8', '#007bff', '#28a745'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { font: { size: 10 } }
                        }
                    }
                }
            });
        }
        
        // Monthly Sales Chart
        const monthlyCtx = document.getElementById('monthlyChart')?.getContext('2d');
        if(monthlyCtx) {
            new Chart(monthlyCtx, {
                type: 'line',
                data: {
                    labels: [<?php 
                        $months = [];
                        $totals = [];
                        foreach($monthly_data as $data) {
                            $months[] = "'" . $data['month'] . "'";
                            $totals[] = $data['total'];
                        }
                        echo implode(',', $months);
                    ?>],
                    datasets: [{
                        label: 'Revenue ($)',
                        data: [<?php echo implode(',', $totals); ?>],
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { callback: value => '$' + value }
                        }
                    }
                }
            });
        }
        
        // Stock Status Chart
        const stockCtx = document.getElementById('stockChart')?.getContext('2d');
        if(stockCtx) {
            <?php
            $stock_sql = "SELECT 
                          SUM(CASE WHEN quantity = 0 THEN 1 ELSE 0 END) as out_of_stock,
                          SUM(CASE WHEN quantity BETWEEN 1 AND 10 THEN 1 ELSE 0 END) as low_stock,
                          SUM(CASE WHEN quantity > 10 THEN 1 ELSE 0 END) as in_stock
                          FROM products";
            $stock_result = $conn->query($stock_sql);
            $stock = $stock_result->fetch_assoc();
            ?>
            new Chart(stockCtx, {
                type: 'bar',
                data: {
                    labels: ['Out of Stock', 'Low Stock', 'In Stock'],
                    datasets: [{
                        data: [<?php echo ($stock['out_of_stock'] ?? 0) . ',' . ($stock['low_stock'] ?? 0) . ',' . ($stock['in_stock'] ?? 0); ?>],
                        backgroundColor: ['#ff6b6b', '#feca57', '#48dbfb'],
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 }
                        }
                    }
                }
            });
        }
    </script>
    <!-- ====== নতুন অংশ শেষ ====== -->
</body>
</html>