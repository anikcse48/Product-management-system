<?php
session_start();
require_once '../db_connection.php';

// Create invoices table
$create_invoices = "CREATE TABLE IF NOT EXISTS invoices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    invoice_no VARCHAR(50) UNIQUE,
    client_name VARCHAR(100) NOT NULL,
    client_email VARCHAR(100),
    client_address TEXT,
    due_date DATE,
    subtotal DECIMAL(10,2),
    tax DECIMAL(10,2),
    total DECIMAL(10,2),
    notes TEXT,
    status VARCHAR(50) DEFAULT 'pending',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($create_invoices);

// Create invoice_items table
$create_items = "CREATE TABLE IF NOT EXISTS invoice_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    invoice_id INT,
    description TEXT,
    quantity INT,
    unit_price DECIMAL(10,2),
    total DECIMAL(10,2),
    FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
)";
$conn->query($create_items);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $conn->begin_transaction();
    
    try {
        // Generate invoice number
        $invoice_no = "INV-" . date('Ymd') . "-" . rand(1000, 9999);
        
        $client_name = mysqli_real_escape_string($conn, $_POST['client_name']);
        $client_email = mysqli_real_escape_string($conn, $_POST['client_email']);
        $client_address = mysqli_real_escape_string($conn, $_POST['client_address']);
        $due_date = mysqli_real_escape_string($conn, $_POST['due_date']);
        $notes = mysqli_real_escape_string($conn, $_POST['notes']);
        
        // Calculate totals
        $subtotal = 0;
        $descriptions = $_POST['description'];
        $quantities = $_POST['quantity'];
        $unit_prices = $_POST['unit_price'];
        
        for($i = 0; $i < count($descriptions); $i++) {
            $subtotal += $quantities[$i] * $unit_prices[$i];
        }
        
        $tax = $subtotal * 0.10; // 10% tax
        $total = $subtotal + $tax;
        
        // Insert invoice
        $invoice_sql = "INSERT INTO invoices (invoice_no, client_name, client_email, client_address, 
                       due_date, subtotal, tax, total, notes, created_by) 
                       VALUES ('$invoice_no', '$client_name', '$client_email', '$client_address', 
                       '$due_date', '$subtotal', '$tax', '$total', '$notes', {$_SESSION['user_id']})";
        
        $conn->query($invoice_sql);
        $invoice_id = $conn->insert_id;
        
        // Insert invoice items
        for($i = 0; $i < count($descriptions); $i++) {
            $description = mysqli_real_escape_string($conn, $descriptions[$i]);
            $quantity = mysqli_real_escape_string($conn, $quantities[$i]);
            $unit_price = mysqli_real_escape_string($conn, $unit_prices[$i]);
            $item_total = $quantity * $unit_price;
            
            $item_sql = "INSERT INTO invoice_items (invoice_id, description, quantity, unit_price, total) 
                        VALUES ('$invoice_id', '$description', '$quantity', '$unit_price', '$item_total')";
            $conn->query($item_sql);
        }
        
        $conn->commit();
        $_SESSION['success'] = "Invoice created successfully! Invoice No: " . $invoice_no;
        header("Location: invoice_form.php?success=1");
        
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['error'] = "Error: " . $e->getMessage();
        header("Location: invoice_form.php?error=1");
    }
} else {
    header("Location: invoice_form.php");
}
$conn->close();
?>