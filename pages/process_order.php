<?php
session_start();
require_once '../db_connection.php';

// Create orders table
$create_orders = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100),
    customer_phone VARCHAR(20),
    order_date DATE,
    shipping_address TEXT,
    payment_method VARCHAR(50),
    order_status VARCHAR(50),
    total_amount DECIMAL(10,2),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($create_orders);

// Create order_items table
$create_items = "CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT,
    price DECIMAL(10,2),
    total DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
)";
$conn->query($create_items);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Insert order
        $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
        $customer_email = mysqli_real_escape_string($conn, $_POST['customer_email']);
        $customer_phone = mysqli_real_escape_string($conn, $_POST['customer_phone']);
        $order_date = mysqli_real_escape_string($conn, $_POST['order_date']);
        $shipping_address = mysqli_real_escape_string($conn, $_POST['shipping_address']);
        $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
        $order_status = mysqli_real_escape_string($conn, $_POST['order_status']);
        
        // Calculate total
        $total_amount = 0;
        $product_ids = $_POST['product_id'];
        $quantities = $_POST['quantity'];
        $prices = $_POST['price'];
        
        for($i = 0; $i < count($product_ids); $i++) {
            $total_amount += $quantities[$i] * $prices[$i];
        }
        
        $order_sql = "INSERT INTO orders (customer_name, customer_email, customer_phone, order_date, 
                     shipping_address, payment_method, order_status, total_amount, created_by) 
                     VALUES ('$customer_name', '$customer_email', '$customer_phone', '$order_date', 
                     '$shipping_address', '$payment_method', '$order_status', '$total_amount', {$_SESSION['user_id']})";
        
        $conn->query($order_sql);
        $order_id = $conn->insert_id;
        
        // Insert order items
        for($i = 0; $i < count($product_ids); $i++) {
            $product_id = mysqli_real_escape_string($conn, $product_ids[$i]);
            $quantity = mysqli_real_escape_string($conn, $quantities[$i]);
            $price = mysqli_real_escape_string($conn, $prices[$i]);
            $total = $quantity * $price;
            
            $item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price, total) 
                        VALUES ('$order_id', '$product_id', '$quantity', '$price', '$total')";
            $conn->query($item_sql);
        }
        
        $conn->commit();
        $_SESSION['success'] = "Order created successfully! Order ID: " . $order_id;
        header("Location: order_form.php?success=1");
        
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['error'] = "Error: " . $e->getMessage();
        header("Location: order_form.php?error=1");
    }
} else {
    header("Location: order_form.php");
}
$conn->close();
?>