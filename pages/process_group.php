<?php
session_start();
require_once '../db_connection.php';

// Create groups table
$create_groups = "CREATE TABLE IF NOT EXISTS groups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    group_name VARCHAR(100) NOT NULL,
    description TEXT,
    group_type VARCHAR(50),
    permissions TEXT,
    group_leader INT,
    status VARCHAR(20),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($create_groups);

// Create group_members table
$create_members = "CREATE TABLE IF NOT EXISTS group_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    group_id INT,
    user_id INT,
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (group_id) REFERENCES groups(id) ON DELETE CASCADE
)";
$conn->query($create_members);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $conn->begin_transaction();
    
    try {
        $group_name = mysqli_real_escape_string($conn, $_POST['group_name']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $group_type = mysqli_real_escape_string($conn, $_POST['group_type']);
        $group_leader = mysqli_real_escape_string($conn, $_POST['group_leader']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        
        // Convert permissions array to JSON
        $permissions = isset($_POST['permissions']) ? json_encode($_POST['permissions']) : '';
        
        // Insert group
        $group_sql = "INSERT INTO groups (group_name, description, group_type, permissions, group_leader, status, created_by) 
                     VALUES ('$group_name', '$description', '$group_type', '$permissions', '$group_leader', '$status', {$_SESSION['user_id']})";
        $conn->query($group_sql);
        $group_id = $conn->insert_id;
        
        // Insert group members
        if(isset($_POST['members'])) {
            foreach($_POST['members'] as $user_id) {
                $user_id = mysqli_real_escape_string($conn, $user_id);
                $member_sql = "INSERT INTO group_members (group_id, user_id) VALUES ('$group_id', '$user_id')";
                $conn->query($member_sql);
            }
        }
        
        $conn->commit();
        $_SESSION['success'] = "Group created successfully!";
        header("Location: group_form.php?success=1");
        
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['error'] = "Error: " . $e->getMessage();
        header("Location: group_form.php?error=1");
    }
} else {
    header("Location: group_form.php");
}
$conn->close();
?>