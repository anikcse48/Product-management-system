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
$filter_product_id = isset($_GET['product_id']) ? $_GET['product_id'] : '';
$filter_product_name = isset($_GET['product_name']) ? $_GET['product_name'] : '';
$filter_category = isset($_GET['category']) ? $_GET['category'] : '';
$filter_price_from = isset($_GET['price_from']) ? $_GET['price_from'] : '';
$filter_price_to = isset($_GET['price_to']) ? $_GET['price_to'] : '';
$filter_quantity = isset($_GET['quantity']) ? $_GET['quantity'] : '';

// Build WHERE clause
$where_conditions = [];
if(!empty($filter_product_id)) {
    $where_conditions[] = "id LIKE '%$filter_product_id%'";
}
if(!empty($filter_product_name)) {
    $where_conditions[] = "product_name LIKE '%$filter_product_name%'";
}
if(!empty($filter_category)) {
    $where_conditions[] = "category = '$filter_category'";
}
if(!empty($filter_price_from)) {
    $where_conditions[] = "price >= '$filter_price_from'";
}
if(!empty($filter_price_to)) {
    $where_conditions[] = "price <= '$filter_price_to'";
}
if(!empty($filter_quantity)) {
    $where_conditions[] = "quantity >= '$filter_quantity'";
}

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Get total records for pagination
$total_sql = "SELECT COUNT(*) as total FROM products $where_clause";
$total_result = $conn->query($total_sql);
$total_records = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);

// Get products with pagination
$sql = "SELECT * FROM products $where_clause ORDER BY created_at DESC LIMIT $offset, $limit";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Report</title>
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
        
        .category-badge {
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
        
        .low-stock {
            color: #dc3545;
            font-weight: bold;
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
                <li><i class="fas fa-shopping-cart"></i><span>Orders Report</span></li>
                <li class="active"><i class="fas fa-box"></i><span>Products Report</span></li>
                <li class="logout"><i class="fas fa-sign-out-alt"></i><span>Logout</span></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Product Report</h1>
                <div class="header-right">
                    <i class="fas fa-bell"></i>
                    <i class="fas fa-user-circle"></i>
                </div>
            </div>
            
            <div class="report-container">
                <h2 class="report-title">Product Reports & Analytics</h2>
                
                <!-- Summary Cards -->
                <?php
                $summary_sql = "SELECT 
                                COUNT(*) as total_products,
                                SUM(quantity) as total_stock,
                                AVG(price) as avg_price,
                                COUNT(CASE WHEN quantity = 0 THEN 1 END) as out_of_stock
                                FROM products";
                $summary_result = $conn->query($summary_sql);
                $summary = $summary_result->fetch_assoc();
                ?>
                
                <div class="summary-cards">
                    <div class="summary-card">
                        <h3>Total Products</h3>
                        <p><?php echo $summary['total_products'] ?? 0; ?></p>
                    </div>
                    <div class="summary-card">
                        <h3>Total Stock</h3>
                        <p><?php echo $summary['total_stock'] ?? 0; ?></p>
                    </div>
                    <div class="summary-card">
                        <h3>Avg Price</h3>
                        <p>$<?php echo number_format($summary['avg_price'] ?? 0, 2); ?></p>
                    </div>
                    <div class="summary-card">
                        <h3>Out of Stock</h3>
                        <p><?php echo $summary['out_of_stock'] ?? 0; ?></p>
                    </div>
                </div>
                
                <!-- Filter Section -->
                <div class="filter-section">
                    <form method="GET" action="">
                        <div class="filter-grid">
                            <div class="filter-group">
                                <label>Product ID</label>
                                <input type="text" name="product_id" value="<?php echo $filter_product_id; ?>" placeholder="Search by ID">
                            </div>
                            <div class="filter-group">
                                <label>Product Name</label>
                                <input type="text" name="product_name" value="<?php echo $filter_product_name; ?>" placeholder="Product name">
                            </div>
                            <div class="filter-group">
                                <label>Category</label>
                                <select name="category">
                                    <option value="">All Categories</option>
                                    <option value="Electronics" <?php echo $filter_category == 'Electronics' ? 'selected' : ''; ?>>Electronics</option>
                                    <option value="Clothing" <?php echo $filter_category == 'Clothing' ? 'selected' : ''; ?>>Clothing</option>
                                    <option value="Books" <?php echo $filter_category == 'Books' ? 'selected' : ''; ?>>Books</option>
                                    <option value="Furniture" <?php echo $filter_category == 'Furniture' ? 'selected' : ''; ?>>Furniture</option>
                                    <option value="Food" <?php echo $filter_category == 'Food' ? 'selected' : ''; ?>>Food</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Price From</label>
                                <input type="number" name="price_from" value="<?php echo $filter_price_from; ?>" step="0.01">
                            </div>
                            <div class="filter-group">
                                <label>Price To</label>
                                <input type="number" name="price_to" value="<?php echo $filter_price_to; ?>" step="0.01">
                            </div>
                            <div class="filter-group">
                                <label>Min Quantity</label>
                                <input type="number" name="quantity" value="<?php echo $filter_quantity; ?>">
                            </div>
                        </div>
                        <div class="filter-actions">
                            <button type="submit" class="btn-filter"><i class="fas fa-search"></i> Apply Filter</button>
                            <a href="products_report.php" class="btn-reset"><i class="fas fa-undo"></i> Reset</a>
                        </div>
                    </form>
                </div>
                
                <!-- Export Section -->
                <div class="export-section">
                    <form method="POST" action="export_products.php" style="display: inline;">
                        <input type="hidden" name="filter_product_id" value="<?php echo $filter_product_id; ?>">
                        <input type="hidden" name="filter_product_name" value="<?php echo $filter_product_name; ?>">
                        <input type="hidden" name="filter_category" value="<?php echo $filter_category; ?>">
                        <input type="hidden" name="filter_price_from" value="<?php echo $filter_price_from; ?>">
                        <input type="hidden" name="filter_price_to" value="<?php echo $filter_price_to; ?>">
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
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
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
                                    <td><?php echo $row['product_name']; ?></td>
                                    <td>
                                        <span class="category-badge">
                                            <?php echo $row['category']; ?>
                                        </span>
                                    </td>
                                    <td>$<?php echo number_format($row['price'], 2); ?></td>
                                    <td class="<?php echo $row['quantity'] == 0 ? 'low-stock' : ''; ?>">
                                        <?php echo $row['quantity']; ?>
                                        <?php if($row['quantity'] == 0): ?>
                                            <i class="fas fa-exclamation-circle" style="color: #dc3545; margin-left: 5px;"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="view-details-btn" onclick="viewProductDetails(<?php echo $row['id']; ?>)">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 30px;">
                                    <i class="fas fa-folder-open" style="font-size: 48px; color: #ccc; margin-bottom: 10px;"></i>
                                    <p>No products found</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                
                <!-- Pagination -->
                <?php if($total_pages > 1): ?>
                    <div class="pagination">
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>&product_id=<?php echo $filter_product_id; ?>&product_name=<?php echo $filter_product_name; ?>&category=<?php echo $filter_category; ?>&price_from=<?php echo $filter_price_from; ?>&price_to=<?php echo $filter_price_to; ?>&quantity=<?php echo $filter_quantity; ?>" 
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
        function viewProductDetails(productId) {
            window.location.href = 'product_details.php?id=' + productId;
        }
    </script>
</body>
</html>