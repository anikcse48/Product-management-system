<?php
session_start();
require_once '../db_connection.php';

// Create products table if not exists
$create_table = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(200) NOT NULL,
    category VARCHAR(100),
    price DECIMAL(10,2) NOT NULL,
    quantity INT DEFAULT 0,
    description TEXT,
    image_path VARCHAR(255),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($create_table);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Handle file upload
    $target_dir = "../uploads/products/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $image_path = "";
    if(isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $target_file = $target_dir . time() . "_" . basename($_FILES["image"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Check file size (5MB max)
        if ($_FILES["image"]["size"] > 5000000) {
            $_SESSION['error'] = "File too large. Max 5MB allowed.";
            header("Location: product_form.php?error=file_size");
            exit();
        }
        
        // Allow certain file formats
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            $_SESSION['error'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
            header("Location: product_form.php?error=file_type");
            exit();
        }
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = "uploads/products/" . time() . "_" . $_FILES["image"]["name"];
        }
    }
    
    $sql = "INSERT INTO products (product_name, category, price, quantity, description, image_path, created_by) 
            VALUES ('$product_name', '$category', '$price', '$quantity', '$description', '$image_path', {$_SESSION['user_id']})";
    
    if($conn->query($sql)) {
        $_SESSION['success'] = "Product added successfully!";
        header("Location: product_form.php?success=1");
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
        header("Location: product_form.php?error=1");
    }
} else {
    header("Location: product_form.php");
}
$conn->close();
?>