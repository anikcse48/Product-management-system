<?php
session_start();
require_once '../db_connection.php';

// Create events table
$create_table = "CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_type VARCHAR(50),
    event_title VARCHAR(200) NOT NULL,
    description TEXT,
    start_date DATE,
    start_time TIME,
    end_date DATE,
    end_time TIME,
    location VARCHAR(255),
    organizer VARCHAR(100),
    capacity INT,
    registration_deadline DATE,
    image_path VARCHAR(255),
    status VARCHAR(50),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($create_table);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $event_type = mysqli_real_escape_string($conn, $_POST['event_type']);
    $event_title = mysqli_real_escape_string($conn, $_POST['event_title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
    $start_time = mysqli_real_escape_string($conn, $_POST['start_time']);
    $end_date = mysqli_real_escape_string($conn, $_POST['end_date']);
    $end_time = mysqli_real_escape_string($conn, $_POST['end_time']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $organizer = mysqli_real_escape_string($conn, $_POST['organizer']);
    $capacity = mysqli_real_escape_string($conn, $_POST['capacity']);
    $registration_deadline = mysqli_real_escape_string($conn, $_POST['registration_deadline']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Handle image upload
    $target_dir = "../uploads/events/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $image_path = "";
    if(isset($_FILES["event_image"]) && $_FILES["event_image"]["error"] == 0) {
        $target_file = $target_dir . time() . "_" . basename($_FILES["event_image"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        if ($_FILES["event_image"]["size"] <= 5000000) {
            if(in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
                if (move_uploaded_file($_FILES["event_image"]["tmp_name"], $target_file)) {
                    $image_path = "uploads/events/" . time() . "_" . $_FILES["event_image"]["name"];
                }
            }
        }
    }
    
    $sql = "INSERT INTO events (event_type, event_title, description, start_date, start_time, 
            end_date, end_time, location, organizer, capacity, registration_deadline, image_path, status, created_by) 
            VALUES ('$event_type', '$event_title', '$description', '$start_date', '$start_time', 
            '$end_date', '$end_time', '$location', '$organizer', '$capacity', '$registration_deadline', 
            '$image_path', '$status', {$_SESSION['user_id']})";
    
    if($conn->query($sql)) {
        $_SESSION['success'] = "Event created successfully!";
        header("Location: event_form.php?success=1");
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
        header("Location: event_form.php?error=1");
    }
} else {
    header("Location: event_form.php");
}
$conn->close();
?>