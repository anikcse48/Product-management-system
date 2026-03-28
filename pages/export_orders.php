<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.html");
    exit();
}

require_once '../db_connection.php';

if(isset($_POST['export_excel']) || isset($_POST['export_csv']) || isset($_POST['export_db'])) {
    
    // Get filter values
    $filter_order_id = $_POST['filter_order_id'] ?? '';
    $filter_customer = $_POST['filter_customer'] ?? '';
    $filter_status = $_POST['filter_status'] ?? '';
    $filter_date_from = $_POST['filter_date_from'] ?? '';
    $filter_date_to = $_POST['filter_date_to'] ?? '';
    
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
    if(!empty($filter_date_from)) {
        $where_conditions[] = "order_date >= '$filter_date_from'";
    }
    if(!empty($filter_date_to)) {
        $where_conditions[] = "order_date <= '$filter_date_to'";
    }
    
    $where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";
    
    // Get data
    $sql = "SELECT * FROM orders $where_clause ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    // Excel Export
    if(isset($_POST['export_excel'])) {
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="orders_report_'.date('Y-m-d').'.xls"');
        
        echo "Order ID\tEntry Date\tEntry Time\tCustomer Name\tCustomer Email\tPhone\tOrder Date\tTotal Amount\tPayment Method\tOrder Status\tShipping Address\n";
        
        while($row = $result->fetch_assoc()) {
            echo $row['id'] . "\t";
            echo date('Y-m-d', strtotime($row['created_at'])) . "\t";
            echo date('H:i:s', strtotime($row['created_at'])) . "\t";
            echo $row['customer_name'] . "\t";
            echo $row['customer_email'] . "\t";
            echo $row['customer_phone'] . "\t";
            echo $row['order_date'] . "\t";
            echo $row['total_amount'] . "\t";
            echo $row['payment_method'] . "\t";
            echo $row['order_status'] . "\t";
            echo $row['shipping_address'] . "\n";
        }
    }
    
    // CSV Export
    if(isset($_POST['export_csv'])) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="orders_report_'.date('Y-m-d').'.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Order ID', 'Entry Date', 'Entry Time', 'Customer Name', 'Customer Email', 'Phone', 'Order Date', 'Total Amount', 'Payment Method', 'Order Status', 'Shipping Address']);
        
        while($row = $result->fetch_assoc()) {
            fputcsv($output, [
                $row['id'],
                date('Y-m-d', strtotime($row['created_at'])),
                date('H:i:s', strtotime($row['created_at'])),
                $row['customer_name'],
                $row['customer_email'],
                $row['customer_phone'],
                $row['order_date'],
                $row['total_amount'],
                $row['payment_method'],
                $row['order_status'],
                $row['shipping_address']
            ]);
        }
        fclose($output);
    }
    
    // Database Export (SQL)
    if(isset($_POST['export_db'])) {
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="orders_backup_'.date('Y-m-d').'.sql"');
        
        echo "-- Orders Export - " . date('Y-m-d H:i:s') . "\n";
        echo "-- Filter applied: " . ($where_clause ?: 'No filter') . "\n\n";
        
        while($row = $result->fetch_assoc()) {
            $sql = "INSERT INTO orders (id, customer_name, customer_email, customer_phone, order_date, shipping_address, payment_method, order_status, total_amount, created_by, created_at) VALUES (";
            $sql .= "'" . addslashes($row['id']) . "', ";
            $sql .= "'" . addslashes($row['customer_name']) . "', ";
            $sql .= "'" . addslashes($row['customer_email']) . "', ";
            $sql .= "'" . addslashes($row['customer_phone']) . "', ";
            $sql .= "'" . addslashes($row['order_date']) . "', ";
            $sql .= "'" . addslashes($row['shipping_address']) . "', ";
            $sql .= "'" . addslashes($row['payment_method']) . "', ";
            $sql .= "'" . addslashes($row['order_status']) . "', ";
            $sql .= "'" . addslashes($row['total_amount']) . "', ";
            $sql .= "'" . addslashes($row['created_by']) . "', ";
            $sql .= "'" . addslashes($row['created_at']) . "');\n";
            
            echo $sql;
        }
    }
    
    exit();
} else {
    header("Location: orders_report.php");
    exit();
}
?>