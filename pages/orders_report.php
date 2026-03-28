<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.html");
    exit();
}

require_once '../db_connection.php';

// Pagination variables
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Filter variables
$filter_order_id = isset($_GET['order_id']) ? $_GET['order_id'] : '';
$filter_customer = isset($_GET['customer']) ? $_GET['customer'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$filter_date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$filter_date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';
$filter_payment = isset($_GET['payment_method']) ? $_GET['payment_method'] : '';

// Build WHERE clause
$where_conditions = [];
if(!empty($filter_order_id)) {
    $where_conditions[] = "id LIKE '%$filter_order_id%'";
}
if(!empty($filter_customer)) {
    $where_conditions[] = "(customer_name LIKE '%$filter_customer%' OR customer_email LIKE '%$filter_customer%')";
}
if(!empty($filter_status)) {
    $where_conditions[] = "order_status = '$filter_status'";
}
if(!empty($filter_payment)) {
    $where_conditions[] = "payment_method = '$filter_payment'";
}
if(!empty($filter_date_from)) {
    $where_conditions[] = "order_date >= '$filter_date_from'";
}
if(!empty($filter_date_to)) {
    $where_conditions[] = "order_date <= '$filter_date_to'";
}

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Get total records for pagination
$total_sql = "SELECT COUNT(*) as total FROM orders $where_clause";
$total_result = $conn->query($total_sql);
$total_records = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);

// Get orders with pagination
$sql = "SELECT * FROM orders $where_clause ORDER BY created_at DESC LIMIT $offset, $limit";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Report</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../dashboard.css">
    <style>
        .report-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin: 30px;
        }
        
        .report-title {
            color: #333;
            margin-bottom: 25px;
            text-align: center;
            font-size: 24px;
        }
        
        .filter-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
        }
        
        .filter-group label {
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
            font-size: 14px;
        }
        
        .filter-group input,
        .filter-group select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }
        
        .filter-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        .btn-filter {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-filter:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }
        
        .btn-reset {
            background: #6c757d;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-reset:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        .btn-export {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            margin-right: 10px;
        }
        
        .btn-export:hover {
            background: #218838;
            transform: translateY(-2px);
        }
        
        .export-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }
        
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .report-table th {
            background: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 14px;
        }
        
        .report-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
        }
        
        .report-table tr:hover {
            background: #f5f5f5;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
            display: inline-block;
        }
        
        .status-pending {
            background: #ffc107;
            color: #856404;
        }
        
        .status-processing {
            background: #17a2b8;
            color: white;
        }
        
        .status-shipped {
            background: #007bff;
            color: white;
        }
        
        .status-delivered {
            background: #28a745;
            color: white;
        }
        
        .payment-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            background: #e9ecef;
            color: #495057;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            gap: 5px;
        }
        
        .pagination a {
            padding: 8px 12px;
            border: 1px solid #ddd;
            color: #667eea;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .pagination a.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        
        .pagination a:hover {
            background: #667eea;
            color: white;
        }
        
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .summary-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        
        .summary-card h3 {
            font-size: 14px;
            margin-bottom: 10px;
            opacity: 0.9;
        }
        
        .summary-card p {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }
        
        .view-details-btn {
            background: #17a2b8;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
        }
        
        .view-details-btn:hover {
            background: #138496;
        }
        
        .entry-info {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        
        .entry-info i {
            margin-right: 5px;
            color: #667eea;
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
                <li><i class="fas fa-home"></i><span>Dashboard</span></li>
                <li><i class="fas fa-user"></i><span>User Form</span></li>
                <li><i class="fas fa-box"></i><span>Product Form</span></li>
                <li><i class="fas fa-shopping-cart"></i><span>Order Form</span></li>
                <li><i class="fas fa-file"></i><span>Invoice Form</span></li>
                <li><i class="fas fa-chart-bar"></i><span>Report Form</span></li>
                <li><i class="fas fa-cog"></i><span>Settings Form</span></li>
                <li><i class="fas fa-envelope"></i><span>Contact Form</span></li>
                <li><i class="fas fa-calendar"></i><span>Event Form</span></li>
                <li><i class="fas fa-users"></i><span>Group Form</span></li>
                <li class="active"><i class="fas fa-shopping-cart"></i><span>Orders Report</span></li>
                <li><i class="fas fa-box"></i><span>Products Report</span></li>
                <li class="logout"><i class="fas fa-sign-out-alt"></i><span>Logout</span></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Order Report</h1>
                <div class="header-right">
                    <i class="fas fa-bell"></i>
                    <i class="fas fa-user-circle"></i>
                </div>
            </div>
            
            <div class="report-container">
                <h2 class="report-title">Order Reports & Analytics</h2>
                
                <!-- Summary Cards -->
                <?php
                $summary_sql = "SELECT 
                                COUNT(*) as total_orders,
                                SUM(total_amount) as total_revenue,
                                AVG(total_amount) as avg_order_value,
                                COUNT(CASE WHEN order_status = 'pending' THEN 1 END) as pending_orders
                                FROM orders";
                $summary_result = $conn->query($summary_sql);
                $summary = $summary_result->fetch_assoc();
                ?>
                
                <div class="summary-cards">
                    <div class="summary-card">
                        <h3>Total Orders</h3>
                        <p><?php echo $summary['total_orders'] ?? 0; ?></p>
                    </div>
                    <div class="summary-card">
                        <h3>Total Revenue</h3>
                        <p>$<?php echo number_format($summary['total_revenue'] ?? 0, 2); ?></p>
                    </div>
                    <div class="summary-card">
                        <h3>Avg Order Value</h3>
                        <p>$<?php echo number_format($summary['avg_order_value'] ?? 0, 2); ?></p>
                    </div>
                    <div class="summary-card">
                        <h3>Pending Orders</h3>
                        <p><?php echo $summary['pending_orders'] ?? 0; ?></p>
                    </div>
                </div>
                
                <!-- Filter Section -->
                <div class="filter-section">
                    <form method="GET" action="">
                        <div class="filter-grid">
                            <div class="filter-group">
                                <label>Order ID</label>
                                <input type="text" name="order_id" value="<?php echo $filter_order_id; ?>" placeholder="Search by Order ID">
                            </div>
                            <div class="filter-group">
                                <label>Customer</label>
                                <input type="text" name="customer" value="<?php echo $filter_customer; ?>" placeholder="Name or Email">
                            </div>
                            <div class="filter-group">
                                <label>Status</label>
                                <select name="status">
                                    <option value="">All Status</option>
                                    <option value="pending" <?php echo $filter_status == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="processing" <?php echo $filter_status == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="shipped" <?php echo $filter_status == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                    <option value="delivered" <?php echo $filter_status == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Payment Method</label>
                                <select name="payment_method">
                                    <option value="">All Methods</option>
                                    <option value="cash" <?php echo $filter_payment == 'cash' ? 'selected' : ''; ?>>Cash on Delivery</option>
                                    <option value="card" <?php echo $filter_payment == 'card' ? 'selected' : ''; ?>>Credit Card</option>
                                    <option value="bkash" <?php echo $filter_payment == 'bkash' ? 'selected' : ''; ?>>bKash</option>
                                    <option value="nagad" <?php echo $filter_payment == 'nagad' ? 'selected' : ''; ?>>Nagad</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>From Date</label>
                                <input type="date" name="date_from" value="<?php echo $filter_date_from; ?>">
                            </div>
                            <div class="filter-group">
                                <label>To Date</label>
                                <input type="date" name="date_to" value="<?php echo $filter_date_to; ?>">
                            </div>
                        </div>
                        <div class="filter-actions">
                            <button type="submit" class="btn-filter"><i class="fas fa-search"></i> Apply Filter</button>
                            <a href="orders_report.php" class="btn-reset"><i class="fas fa-undo"></i> Reset</a>
                        </div>
                    </form>
                </div>
                
                <!-- Export Section -->
                <div class="export-section">
                    <form method="POST" action="export_orders.php" style="display: inline;">
                        <input type="hidden" name="filter_order_id" value="<?php echo $filter_order_id; ?>">
                        <input type="hidden" name="filter_customer" value="<?php echo $filter_customer; ?>">
                        <input type="hidden" name="filter_status" value="<?php echo $filter_status; ?>">
                        <input type="hidden" name="filter_date_from" value="<?php echo $filter_date_from; ?>">
                        <input type="hidden" name="filter_date_to" value="<?php echo $filter_date_to; ?>">
                        <button type="submit" name="export_excel" class="btn-export"><i class="fas fa-file-excel"></i> Export to Excel</button>
                        <button type="submit" name="export_csv" class="btn-export"><i class="fas fa-file-csv"></i> Export to CSV</button>
                        <button type="submit" name="export_db" class="btn-export"><i class="fas fa-database"></i> Export Database</button>
                    </form>
                </div>
                
                <!-- Report Table -->
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Entry ID</th>
                            <th>Entry Date & Time</th>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $row['id']; ?></td>
                                    <td>
                                        <?php echo date('d M Y', strtotime($row['created_at'])); ?>
                                        <div class="entry-info">
                                            <i class="fas fa-clock"></i> <?php echo date('h:i A', strtotime($row['created_at'])); ?>
                                        </div>
                                    </td>
                                    <td>ORD-<?php echo str_pad($row['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                    <td>
                                        <?php echo $row['customer_name']; ?>
                                        <div class="entry-info">
                                            <i class="fas fa-envelope"></i> <?php echo $row['customer_email']; ?>
                                        </div>
                                    </td>
                                    <td>$<?php echo number_format($row['total_amount'], 2); ?></td>
                                    <td>
                                        <span class="payment-badge">
                                            <?php echo ucfirst($row['payment_method']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        $status_class = '';
                                        switch($row['order_status']) {
                                            case 'pending':
                                                $status_class = 'status-pending';
                                                break;
                                            case 'processing':
                                                $status_class = 'status-processing';
                                                break;
                                            case 'shipped':
                                                $status_class = 'status-shipped';
                                                break;
                                            case 'delivered':
                                                $status_class = 'status-delivered';
                                                break;
                                        }
                                        ?>
                                        <span class="status-badge <?php echo $status_class; ?>">
                                            <?php echo ucfirst($row['order_status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="view-details-btn" onclick="viewOrderDetails(<?php echo $row['id']; ?>)">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 30px;">
                                    <i class="fas fa-folder-open" style="font-size: 48px; color: #ccc; margin-bottom: 10px;"></i>
                                    <p>No orders found</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                
                <!-- Pagination -->
                <?php if($total_pages > 1): ?>
                    <div class="pagination">
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>&order_id=<?php echo $filter_order_id; ?>&customer=<?php echo $filter_customer; ?>&status=<?php echo $filter_status; ?>&date_from=<?php echo $filter_date_from; ?>&date_to=<?php echo $filter_date_to; ?>" 
                               class="<?php echo $page == $i ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="../dashboard.js"></script>
    <script>
        function viewOrderDetails(orderId) {
            window.location.href = 'order_details.php?id=' + orderId;
        }
    </script>
</body>
</html>