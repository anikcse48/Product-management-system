<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.html");
    exit();
}

require_once '../db_connection.php';

if(isset($_POST['export_excel']) || isset($_POST['export_csv']) || isset($_POST['export_db'])) {
    
    // Get filter values
    $filter_product_id = $_POST['filter_product_id'] ?? '';
    $filter_product_name = $_POST['filter_product_name'] ?? '';
    $filter_category = $_POST['filter_category'] ?? '';
    $filter_price_from = $_POST['filter_price_from'] ?? '';
    $filter_price_to = $_POST['filter_price_to'] ?? '';
    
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
    
    $where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";
    
    // Get data
    $sql = "SELECT * FROM products $where_clause ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    // Excel Export
    if(isset($_POST['export_excel'])) {
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="products_report_'.date('Y-m-d').'.xls"');
        
        echo "Product ID\tEntry Date\tEntry Time\tProduct Name\tCategory\tPrice\tQuantity\tDescription\n";
        
        while($row = $result->fetch_assoc()) {
            echo $row['id'] . "\t";
            echo date('Y-m-d', strtotime($row['created_at'])) . "\t";
            echo date('H:i:s', strtotime($row['created_at'])) . "\t";
            echo $row['product_name'] . "\t";
            echo $row['category'] . "\t";
            echo $row['price'] . "\t";
            echo $row['quantity'] . "\t";
            echo $row['description'] . "\n";
        }
    }
    
    // CSV Export
    if(isset($_POST['export_csv'])) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="products_report_'.date('Y-m-d').'.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Product ID', 'Entry Date', 'Entry Time', 'Product Name', 'Category', 'Price', 'Quantity', 'Description']);
        
        while($row = $result->fetch_assoc()) {
            fputcsv($output, [
                $row['id'],
                date('Y-m-d', strtotime($row['created_at'])),
                date('H:i:s', strtotime($row['created_at'])),
                $row['product_name'],
                $row['category'],
                $row['price'],
                $row['quantity'],
                $row['description']
            ]);
        }
        fclose($output);
    }
    
    // Database Export (SQL)
    if(isset($_POST['export_db'])) {
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="products_backup_'.date('Y-m-d').'.sql"');
        
        echo "-- Products Export - " . date('Y-m-d H:i:s') . "\n";
        echo "-- Filter applied: " . ($where_clause ?: 'No filter') . "\n\n";
        
        while($row = $result->fetch_assoc()) {
            $sql = "INSERT INTO products (id, product_name, category, price, quantity, description, image_path, created_by, created_at) VALUES (";
            $sql .= "'" . addslashes($row['id']) . "', ";
            $sql .= "'" . addslashes($row['product_name']) . "', ";
            $sql .= "'" . addslashes($row['category']) . "', ";
            $sql .= "'" . addslashes($row['price']) . "', ";
            $sql .= "'" . addslashes($row['quantity']) . "', ";
            $sql .= "'" . addslashes($row['description']) . "', ";
            $sql .= "'" . addslashes($row['image_path']) . "', ";
            $sql .= "'" . addslashes($row['created_by']) . "', ";
            $sql .= "'" . addslashes($row['created_at']) . "');\n";
            
            echo $sql;
        }
    }
    
    exit();
} else {
    header("Location: products_report.php");
    exit();
}
?>