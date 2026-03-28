<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.html");
    exit();
}

require_once '../db_connection.php';

// Get order statistics for charts
$daily_sales_sql = "SELECT DATE(order_date) as date, COUNT(*) as orders, SUM(total_amount) as revenue 
                    FROM orders 
                    GROUP BY DATE(order_date) 
                    ORDER BY date DESC 
                    LIMIT 7";
$daily_sales_result = $conn->query($daily_sales_sql);

$status_sql = "SELECT order_status, COUNT(*) as count FROM orders GROUP BY order_status";
$status_result = $conn->query($status_sql);

$payment_sql = "SELECT payment_method, COUNT(*) as count, SUM(total_amount) as total 
                FROM orders GROUP BY payment_method";
$payment_result = $conn->query($payment_sql);

$monthly_sql = "SELECT DATE_FORMAT(order_date, '%Y-%m') as month, 
                COUNT(*) as orders, 
                SUM(total_amount) as revenue 
                FROM orders 
                GROUP BY DATE_FORMAT(order_date, '%Y-%m') 
                ORDER BY month DESC 
                LIMIT 6";
$monthly_result = $conn->query($monthly_sql);

$hourly_sql = "SELECT HOUR(order_date) as hour, COUNT(*) as orders 
               FROM orders 
               GROUP BY HOUR(order_date)";
$hourly_result = $conn->query($hourly_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Analytics - Graphs</title>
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
            grid-template-columns: repeat(4, 1fr);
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
            font-size: 28px;
            font-weight: bold;
        }
        
        .stat-card .small {
            font-size: 14px;
            opacity: 0.8;
        }
        
        .full-width {
            grid-column: span 2;
        }
        
        @media (max-width: 1200px) {
            .stats-row {
                grid-template-columns: repeat(2, 1fr);
            }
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
        <!-- Sidebar -->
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
                <li><a href="product_graphs.php"><i class="fas fa-chart-pie"></i><span>Product Graphs</span></a></li>
                <li class="active"><a href="order_graphs.php"><i class="fas fa-chart-line"></i><span>Order Graphs</span></a></li>
                
                <li><a href="settings_form.php"><i class="fas fa-cog"></i><span>Settings</span></a></li>
                <li class="logout"><a href="../logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Order Analytics Dashboard</h1>
                <div class="header-right">
                    <i class="fas fa-bell"></i>
                    <i class="fas fa-user-circle"></i>
                </div>
            </div>
            
            <div class="graphs-container">
                <!-- Statistics Cards -->
                <?php
                $total_orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
                $total_revenue = $conn->query("SELECT SUM(total_amount) as total FROM orders")->fetch_assoc()['total'];
                $avg_order = $conn->query("SELECT AVG(total_amount) as avg FROM orders")->fetch_assoc()['avg'];
                $today_orders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE DATE(order_date) = CURDATE()")->fetch_assoc()['total'];
                ?>
                <div class="stats-row">
                    <div class="stat-card">
                        <h4>Total Orders</h4>
                        <div class="number"><?php echo $total_orders ?? 0; ?></div>
                    </div>
                    <div class="stat-card">
                        <h4>Total Revenue</h4>
                        <div class="number">$<?php echo number_format($total_revenue ?? 0, 2); ?></div>
                    </div>
                    <div class="stat-card">
                        <h4>Avg Order Value</h4>
                        <div class="number">$<?php echo number_format($avg_order ?? 0, 2); ?></div>
                    </div>
                    <div class="stat-card">
                        <h4>Today's Orders</h4>
                        <div class="number"><?php echo $today_orders ?? 0; ?></div>
                    </div>
                </div>
                
                <!-- Graph Grid -->
                <div class="graph-grid">
                    <!-- Daily Sales - Line Chart -->
                    <div class="graph-card full-width">
                        <h3><i class="fas fa-chart-line"></i> Daily Sales (Last 7 Days)</h3>
                        <div class="graph-container">
                            <canvas id="dailySalesChart"></canvas>
                        </div>
                    </div>
                    
                    <!-- Order Status - Pie Chart -->
                    <div class="graph-card">
                        <h3><i class="fas fa-chart-pie"></i> Orders by Status</h3>
                        <div class="graph-container">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                    
                    <!-- Payment Methods - Doughnut Chart -->
                    <div class="graph-card">
                        <h3><i class="fas fa-credit-card"></i> Payment Methods</h3>
                        <div class="graph-container">
                            <canvas id="paymentChart"></canvas>
                        </div>
                    </div>
                    
                    <!-- Monthly Revenue - Bar Chart -->
                    <div class="graph-card full-width">
                        <h3><i class="fas fa-chart-bar"></i> Monthly Revenue</h3>
                        <div class="graph-container">
                            <canvas id="monthlyChart"></canvas>
                        </div>
                    </div>
                    
                    <!-- Hourly Distribution - Line Chart -->
                    <div class="graph-card full-width">
                        <h3><i class="fas fa-clock"></i> Orders by Hour of Day</h3>
                        <div class="graph-container">
                            <canvas id="hourlyChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../dashboard.js"></script>
    <script>
        // Daily Sales Chart
        const dailyCtx = document.getElementById('dailySalesChart').getContext('2d');
        new Chart(dailyCtx, {
            type: 'line',
            data: {
                labels: [<?php 
                    $daily_sales_result->data_seek(0);
                    $dates = [];
                    $orders = [];
                    $revenues = [];
                    while($row = $daily_sales_result->fetch_assoc()) {
                        $dates[] = "'" . date('d M', strtotime($row['date'])) . "'";
                        $orders[] = $row['orders'];
                        $revenues[] = $row['revenue'];
                    }
                    echo implode(',', array_reverse($dates));
                ?>],
                datasets: [
                    {
                        label: 'Orders Count',
                        data: [<?php echo implode(',', array_reverse($orders)); ?>],
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        tension: 0.4,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Revenue ($)',
                        data: [<?php echo implode(',', array_reverse($revenues)); ?>],
                        borderColor: '#48dbfb',
                        backgroundColor: 'rgba(72, 219, 251, 0.1)',
                        tension: 0.4,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Number of Orders'
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Revenue ($)'
                        },
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                }
            }
        });
        
        // Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'pie',
            data: {
                labels: [<?php 
                    $status_result->data_seek(0);
                    $statuses = [];
                    $status_counts = [];
                    while($row = $status_result->fetch_assoc()) {
                        $statuses[] = "'" . ucfirst($row['order_status']) . "'";
                        $status_counts[] = $row['count'];
                    }
                    echo implode(',', $statuses);
                ?>],
                datasets: [{
                    data: [<?php echo implode(',', $status_counts); ?>],
                    backgroundColor: ['#ffc107', '#17a2b8', '#007bff', '#28a745'],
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
        
        // Payment Chart
        const paymentCtx = document.getElementById('paymentChart').getContext('2d');
        new Chart(paymentCtx, {
            type: 'doughnut',
            data: {
                labels: [<?php 
                    $payment_result->data_seek(0);
                    $methods = [];
                    $method_counts = [];
                    while($row = $payment_result->fetch_assoc()) {
                        $methods[] = "'" . ucfirst($row['payment_method']) . "'";
                        $method_counts[] = $row['count'];
                    }
                    echo implode(',', $methods);
                ?>],
                datasets: [{
                    data: [<?php echo implode(',', $method_counts); ?>],
                    backgroundColor: ['#667eea', '#764ba2', '#f093fb', '#f5576c'],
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
        
        // Monthly Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: [<?php 
                    $monthly_result->data_seek(0);
                    $months = [];
                    $monthly_orders = [];
                    $monthly_revenues = [];
                    while($row = $monthly_result->fetch_assoc()) {
                        $months[] = "'" . $row['month'] . "'";
                        $monthly_orders[] = $row['orders'];
                        $monthly_revenues[] = $row['revenue'];
                    }
                    echo implode(',', array_reverse($months));
                ?>],
                datasets: [
                    {
                        label: 'Orders',
                        data: [<?php echo implode(',', array_reverse($monthly_orders)); ?>],
                        backgroundColor: '#667eea',
                        yAxisID: 'y'
                    },
                    {
                        label: 'Revenue ($)',
                        data: [<?php echo implode(',', array_reverse($monthly_revenues)); ?>],
                        backgroundColor: '#48dbfb',
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        beginAtZero: true
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        beginAtZero: true,
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                }
            }
        });
        
        // Hourly Chart
        const hourlyCtx = document.getElementById('hourlyChart').getContext('2d');
        new Chart(hourlyCtx, {
            type: 'line',
            data: {
                labels: Array.from({length: 24}, (_, i) => i + ':00'),
                datasets: [{
                    label: 'Orders',
                    data: [<?php 
                        $hourly_data = array_fill(0, 24, 0);
                        while($row = $hourly_result->fetch_assoc()) {
                            $hourly_data[$row['hour']] = $row['orders'];
                        }
                        echo implode(',', $hourly_data);
                    ?>],
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>