<?php
session_start();
require_once '../db_connection.php';

// Create contacts table
$create_table = "CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    subject VARCHAR(200),
    department VARCHAR(50),
    priority VARCHAR(20),
    message TEXT,
    status VARCHAR(20) DEFAULT 'pending',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($create_table);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    $sql = "INSERT INTO contacts (name, email, phone, subject, department, priority, message, created_by) 
            VALUES ('$name', '$email', '$phone', '$subject', '$department', '$priority', '$message', {$_SESSION['user_id']})";
    
    if($conn->query($sql)) {
        // Send email notification (optional)
        $to = "admin@example.com";
        $email_subject = "New Contact Message: $subject";
        $email_message = "Name: $name\nEmail: $email\nPhone: $phone\nMessage: $message";
        mail($to, $email_subject, $email_message);
        
        $_SESSION['success'] = "Message sent successfully!";
        header("Location: contact_form.php?success=1");
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
        header("Location: contact_form.php?error=1");
    }
} else {
    header("Location: contact_form.php");
}
$conn->close();
?>