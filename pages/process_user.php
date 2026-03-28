<?php
session_start();
require_once '../db_connection.php';

// Error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Get form data
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']); // You should use password_hash() in production
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    // Check if username already exists
    $check_sql = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
    $check_result = $conn->query($check_sql);
    
    if($check_result->num_rows > 0) {
        $_SESSION['error'] = "Username or Email already exists!";
        header("Location: user_form.php?error=exists");
        exit();
    }
    
    // Insert query
    $sql = "INSERT INTO users (username, password, designation, email, phone, address, fullname) 
            VALUES ('$username', '$password', '$designation', '$email', '$phone', '$address', '$fullname')";
    
    if($conn->query($sql)) {
        $_SESSION['success'] = "User added successfully!";
        header("Location: user_form.php?success=1");
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
        header("Location: user_form.php?error=1");
    }
} else {
    header("Location: user_form.php");
}
$conn->close();
?>