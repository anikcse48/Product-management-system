<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.html");
    exit();
}

require_once '../db_connection.php';

// Get product statistics for charts
$category_sql = "SELECT category, COUNT(*) as count, AVG(price) as avg_price 
                 FROM products GROUP BY category";
$category_result = $conn->query($category_sql);

$stock_sql = "SELECT 
              SUM(CASE WHEN quantity = 0 THEN 1 ELSE 0 END) as out_of_stock,
              SUM(CASE WHEN quantity BETWEEN 1 AND 10 THEN 1 ELSE 0 END) as low_stock,
              SUM(CASE WHEN quantity > 10 THEN 1 ELSE 0 END) as in_stock
              FROM products";
$stock_result = $conn->query($stock_sql);
$stock_data = $stock_result->fetch_assoc();

$price_range_sql = "SELECT 
                    SUM(CASE WHEN price < 50 THEN 1 ELSE 0 END) as range_0_50,
                    SUM(CASE WHEN price BETWEEN 50 AND 100 THEN 1 ELSE 0 END) as range_50_100,
                    SUM(CASE WHEN price BETWEEN 101 AND 500 THEN 1 ELSE 0 END) as range_101_500,
                    SUM(CASE WHEN price > 500 THEN 1 ELSE 0 END) as range_500_plus
                    FROM products";
$price_range_result = $conn->query($price_range_sql);
$price_data = $price_range_result->fetch_assoc();

// Get top products by stock
$top_products_sql = "SELECT product_name, quantity FROM products ORDER BY quantity DESC LIMIT 5";
$top_products_result = $conn->query($top_products_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Analytics - Graphs</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .graphs-container {
            padding: 30px;
        }
        
        .graph-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .graph-header h1 {
            color: #333;
            font-size: 28px;
        }
        
        .date-range {
            background: white;
            padding: 10px 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .graph-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .graph-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .graph-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .graph-card h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .graph-card h3 i {
            color: #667eea;
            font-size: 24px;
        }
        
        .graph-container {
            height: 300px;
            position: relative;
        }
        
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .stat-card h4 {
            font-size: 14px;
            margin-bottom: 10px;
            opacity: 0.9;
        }
        
        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
        }
        
        .export-buttons {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 20px;
        }
        
        .export-btn {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
        }
        
        .export-btn:hover {
            background: #667eea;
            color: white;
        }
        
        .full-width {
            grid-column: span 2;
        }
        
        @media (max-width: 1200px) {
            .graph-grid {
                grid-template-columns: 1fr;
            }
            .full-width {
                grid-column: span 1;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar (same as before) -->
        <div class="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-code"></i>
                <h2>Dev<span>Panel</span></h2>
            </div>
            
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <div>
                    <h4><?php echo $_SESSION['username']; ?></h4>
                    <p><?php echo $_SESSION['designation']; ?></p>
                </div>
            </div>
            
            <ul class="menu">
                <li><a href="../dashboard.php"><i class="fas fa-home"></i><span>Dashboard</span></a></li>
                <li><a href="user_form.php"><i class="fas fa-user"></i><span>User Form</span></a></li>
                <li><a href="product_form.php"><i class="fas fa-box"></i><span>Product Form</span></a></li>
                <li><a href="order_form.php"><i class="fas fa-shopping-cart"></i><span>Order Form</span></a></li>
                <li><a href="invoice_form.php"><i class="fas fa-file"></i><span>Invoice Form</span></a></li>
                
                <li style="background: #34495e; padding: 10px 25px;">
                    <span style="color: #95a5a6;">📊 REPORTS</span>
                </li>
                <li><a href="orders_report.php"><i class="fas fa-chart-bar"></i><span>Order Report</span></a></li>
                <li><a href="products_report.php"><i class="fas fa-box"></i><span>Product Report</span></a></li>
                <li class="active"><a href="product_graphs.php"><i class="fas fa-chart-pie"></i><span>Product Graphs</span></a></li>
                <li><a href="order_graphs.php"><i class="fas fa-chart-line"></i><span>Order Graphs</span></a></li>
                
                <li><a href="settings_form.php"><i class="fas fa-cog"></i><span>Settings</span></a></li>
                <li class="logout"><a href="../logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Product Analytics Dashboard</h1>
                <div class="header-right">
                    <i class="fas fa-bell"></i>
                    <i class="fas fa-user-circle"></i>
                </div>
            </div>
            
            <div class="graphs-container">
                <!-- Statistics Cards -->
                <div class="stats-row">
                    <?php
                    $total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
                    $total_stock = $conn->query("SELECT SUM(quantity) as total FROM products")->fetch_assoc()['total'];
                    $avg_price = $conn->query("SELECT AVG(price) as avg FROM products")->fetch_assoc()['avg'];
                    ?>
                    <div class="stat-card">
                        <h4>Total Products</h4>
                        <div class="number"><?php echo $total_products ?? 0; ?></div>
                    </div>
                    <div class="stat-card">
                        <h4>Total Stock</h4>
                        <div class="number"><?php echo $total_stock ?? 0; ?></div>
                    </div>
                    <div class="stat-card">
                        <h4>Avg Price</h4>
                        <div class="number">$<?php echo number_format($avg_price ?? 0, 2); ?></div>
                    </div>
                </div>
                
                <!-- Graph Grid -->
                <div class="graph-grid">
                    <!-- Category Distribution - Pie Chart -->
                    <div class="graph-card">
                        <h3><i class="fas fa-chart-pie"></i> Products by Category</h3>
                        <div class="graph-container">
                            <canvas id="categoryChart"></canvas>
                        </div>
                    </div>
                    
                    <!-- Stock Status - Doughnut Chart -->
                    <div class="graph-card">
                        <h3><i class="fas fa-boxes"></i> Stock Status</h3>
                        <div class="graph-container">
                            <canvas id="stockChart"></canvas>
                        </div>
                    </div>
                    
                    <!-- Price Distribution - Bar Chart -->
                    <div class="graph-card full-width">
                        <h3><i class="fas fa-chart-bar"></i> Price Distribution</h3>
                        <div class="graph-container">
                            <canvas id="priceChart"></canvas>
                        </div>
                    </div>
                    
                    <!-- Top Products - Horizontal Bar -->
                    <div class="graph-card full-width">
                        <h3><i class="fas fa-crown"></i> Top 5 Products by Stock</h3>
                        <div class="graph-container">
                            <canvas id="topProductsChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Export Buttons -->
                <div class="export-buttons">
                    <button class="export-btn" onclick="exportAsPNG()">
                        <i class="fas fa-download"></i> Export as PNG
                    </button>
                    <button class="export-btn" onclick="exportAsPDF()">
                        <i class="fas fa-file-pdf"></i> Export as PDF
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../dashboard.js"></script>
    <script>
        // Category Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(categoryCtx, {
            type: 'pie',
            data: {
                labels: [<?php 
                    $categories = [];
                    $counts = [];
                    while($row = $category_result->fetch_assoc()) {
                        $categories[] = "'" . $row['category'] . "'";
                        $counts[] = $row['count'];
                    }
                    echo implode(',', $categories);
                ?>],
                datasets: [{
                    data: [<?php echo implode(',', $counts); ?>],
                    backgroundColor: [
                        '#667eea', '#764ba2', '#f093fb', '#f5576c', '#4facfe', '#00f2fe'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
        // Stock Chart
        const stockCtx = document.getElementById('stockChart').getContext('2d');
        new Chart(stockCtx, {
            type: 'doughnut',
            data: {
                labels: ['Out of Stock', 'Low Stock (1-10)', 'In Stock (>10)'],
                datasets: [{
                    data: [
                        <?php echo $stock_data['out_of_stock'] ?? 0; ?>,
                        <?php echo $stock_data['low_stock'] ?? 0; ?>,
                        <?php echo $stock_data['in_stock'] ?? 0; ?>
                    ],
                    backgroundColor: ['#ff6b6b', '#feca57', '#48dbfb'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
        // Price Distribution Chart
        const priceCtx = document.getElementById('priceChart').getContext('2d');
        new Chart(priceCtx, {
            type: 'bar',
            data: {
                labels: ['$0-50', '$50-100', '$101-500', '$500+'],
                datasets: [{
                    label: 'Number of Products',
                    data: [
                        <?php echo $price_data['range_0_50'] ?? 0; ?>,
                        <?php echo $price_data['range_50_100'] ?? 0; ?>,
                        <?php echo $price_data['range_101_500'] ?? 0; ?>,
                        <?php echo $price_data['range_500_plus'] ?? 0; ?>
                    ],
                    backgroundColor: '#667eea',
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            display: true,
                            color: '#f0f0f0'
                        }
                    }
                }
            }
        });
        
        // Top Products Chart
        const topCtx = document.getElementById('topProductsChart').getContext('2d');
        new Chart(topCtx, {
            type: 'bar',
            data: {
                labels: [<?php 
                    $top_products_result->data_seek(0);
                    $products = [];
                    $quantities = [];
                    while($row = $top_products_result->fetch_assoc()) {
                        $products[] = "'" . addslashes($row['product_name']) . "'";
                        $quantities[] = $row['quantity'];
                    }
                    echo implode(',', $products);
                ?>],
                datasets: [{
                    label: 'Stock Quantity',
                    data: [<?php echo implode(',', $quantities); ?>],
                    backgroundColor: '#48dbfb',
                    borderRadius: 5
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
        
        function exportAsPNG() {
            // This would require html2canvas library
            alert('PNG export feature coming soon!');
        }
        
        function exportAsPDF() {
            // This would require jsPDF library
            alert('PDF export feature coming soon!');
        }
    </script>
</body>
</html>