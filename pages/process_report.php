<?php
session_start();
require_once '../db_connection.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $report_type = $_POST['report_type'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $format = $_POST['format'];
    $charts = $_POST['charts'];
    $group_by = $_POST['group_by'];
    
    // Generate report based on type
    switch($report_type) {
        case 'sales':
            $sql = "SELECT DATE(order_date) as date, COUNT(*) as order_count, SUM(total_amount) as total_sales 
                   FROM orders 
                   WHERE order_date BETWEEN '$from_date' AND '$to_date' 
                   GROUP BY DATE(order_date)";
            $result = $conn->query($sql);
            
            // Create CSV or PDF based on format
            if($format == 'csv') {
                header('Content-Type: text/csv');
                header('Content-Disposition: attachment; filename="sales_report_' . date('Ymd') . '.csv"');
                
                $output = fopen('php://output', 'w');
                fputcsv($output, array('Date', 'Order Count', 'Total Sales'));
                
                while($row = $result->fetch_assoc()) {
                    fputcsv($output, $row);
                }
                fclose($output);
                exit();
            } else {
                // For PDF, you'd need a PDF library like TCPDF or FPDF
                $_SESSION['info'] = "PDF generation requires additional library";
                header("Location: report_form.php?info=1");
            }
            break;
            
        case 'inventory':
            $sql = "SELECT * FROM products ORDER BY quantity ASC";
            $result = $conn->query($sql);
            
            if($format == 'csv') {
                header('Content-Type: text/csv');
                header('Content-Disposition: attachment; filename="inventory_report_' . date('Ymd') . '.csv"');
                
                $output = fopen('php://output', 'w');
                fputcsv($output, array('Product Name', 'Category', 'Price', 'Quantity'));
                
                while($row = $result->fetch_assoc()) {
                    fputcsv($output, array($row['product_name'], $row['category'], $row['price'], $row['quantity']));
                }
                fclose($output);
                exit();
            }
            break;
            
        default:
            $_SESSION['error'] = "Invalid report type";
            header("Location: report_form.php?error=1");
    }
    
} else {
    header("Location: report_form.php");
}
$conn->close();
?>