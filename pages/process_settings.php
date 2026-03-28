<?php
session_start();
require_once '../db_connection.php';

// Create settings table
$create_table = "CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE,
    setting_value TEXT,
    updated_by INT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
$conn->query($create_table);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Process and save each setting
    $settings = $_POST;
    
    foreach($settings as $key => $value) {
        if($key != 'submit') { // Skip submit button
            $key = mysqli_real_escape_string($conn, $key);
            $value = mysqli_real_escape_string($conn, $value);
            
            // Check if setting exists
            $check = "SELECT id FROM settings WHERE setting_key = '$key'";
            $result = $conn->query($check);
            
            if($result->num_rows > 0) {
                // Update existing setting
                $sql = "UPDATE settings SET setting_value = '$value', updated_by = {$_SESSION['user_id']} 
                       WHERE setting_key = '$key'";
            } else {
                // Insert new setting
                $sql = "INSERT INTO settings (setting_key, setting_value, updated_by) 
                       VALUES ('$key', '$value', {$_SESSION['user_id']})";
            }
            
            $conn->query($sql);
        }
    }
    
    $_SESSION['success'] = "Settings saved successfully!";
    header("Location: settings_form.php?success=1");
    
} else {
    header("Location: settings_form.php");
}
$conn->close();
?>