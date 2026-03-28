<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.html");
    exit();
}

require_once '../db_connection.php';

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get order details
$order_sql = "SELECT * FROM orders WHERE id = $order_id";
$order_result = $conn->query($order_sql);
$order = $order_result->fetch_assoc();

// Get order items
$items_sql = "SELECT * FROM order_items WHERE order_id = $order_id";
$items_result = $conn->query($items_sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .details-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .back-btn {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }
        .print-btn {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            float: right;
        }
    </style>
</head>
<body>
    <div class="details-container">
        <a href="orders_report.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Report</a>
        <button class="print-btn" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
        
        <h2>Order Details #ORD-<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></h2>
        <p>Created: <?php echo date('d M Y h:i A', strtotime($order['created_at'])); ?></p>
        
        <!-- Display order details here -->
    </div>
</body>
</html>