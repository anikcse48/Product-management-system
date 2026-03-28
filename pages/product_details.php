<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.html");
    exit();
}

require_once '../db_connection.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get product details
$product_sql = "SELECT * FROM products WHERE id = $product_id";
$product_result = $conn->query($product_sql);
$product = $product_result->fetch_assoc();

if(!$product) {
    header("Location: products_report.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../dashboard.css">
    <style>
        .details-container {
            max-width: 800px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .details-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #667eea;
        }
        .back-btn {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        .back-btn:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }
        .print-btn {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .print-btn:hover {
            background: #218838;
            transform: translateY(-2px);
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .info-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
        }
        .info-box h3 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .info-box p {
            margin: 8px 0;
            color: #555;
        }
        .info-box strong {
            color: #333;
            width: 120px;
            display: inline-block;
        }
        .product-image {
            max-width: 100%;
            max-height: 300px;
            border-radius: 10px;
            margin-top: 20px;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-instock {
            background: #28a745;
            color: white;
        }
        .status-outofstock {
            background: #dc3545;
            color: white;
        }
        .status-lowstock {
            background: #ffc107;
            color: #856404;
        }
        
        @media print {
            .back-btn, .print-btn, .sidebar, .header {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <!-- আপনার existing sidebar -->
        </div>
        
        <div class="main-content">
            <div class="header">
                <h1>Product Details</h1>
                <div class="header-right">
                    <i class="fas fa-bell"></i>
                    <i class="fas fa-user-circle"></i>
                </div>
            </div>
            
            <div class="details-container">
                <div class="details-header">
                    <a href="products_report.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Report</a>
                    <button class="print-btn" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
                </div>
                
                <h2><?php echo $product['product_name']; ?></h2>
                
                <div class="info-grid">
                    <div class="info-box">
                        <h3><i class="fas fa-info-circle"></i> Product Information</h3>
                        <p><strong>Product ID:</strong> #<?php echo $product['id']; ?></p>
                        <p><strong>Category:</strong> <?php echo $product['category']; ?></p>
                        <p><strong>Price:</strong> $<?php echo number_format($product['price'], 2); ?></p>
                        <p><strong>Quantity in Stock:</strong> <?php echo $product['quantity']; ?></p>
                        <p><strong>Status:</strong> 
                            <?php 
                            $status_class = 'status-instock';
                            $status_text = 'In Stock';
                            if($product['quantity'] == 0) {
                                $status_class = 'status-outofstock';
                                $status_text = 'Out of Stock';
                            } elseif($product['quantity'] < 10) {
                                $status_class = 'status-lowstock';
                                $status_text = 'Low Stock';
                            }
                            ?>
                            <span class="status-badge <?php echo $status_class; ?>">
                                <?php echo $status_text; ?>
                            </span>
                        </p>
                    </div>
                    
                    <div class="info-box">
                        <h3><i class="fas fa-clock"></i> Time Information</h3>
                        <p><strong>Entry Date:</strong> <?php echo date('d M Y', strtotime($product['created_at'])); ?></p>
                        <p><strong>Entry Time:</strong> <?php echo date('h:i A', strtotime($product['created_at'])); ?></p>
                        <p><strong>Last Updated:</strong> <?php echo date('d M Y h:i A', strtotime($product['created_at'])); ?></p>
                    </div>
                </div>
                
                <div class="info-box">
                    <h3><i class="fas fa-align-left"></i> Description</h3>
                    <p><?php echo nl2br($product['description']); ?></p>
                </div>
                
                <?php if(!empty($product['image_path'])): ?>
                <div class="info-box">
                    <h3><i class="fas fa-image"></i> Product Image</h3>
                    <img src="../<?php echo $product['image_path']; ?>" alt="Product Image" class="product-image">
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="../dashboard.js"></script>
</body>
</html>