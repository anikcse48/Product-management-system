<?php
session_start();
require_once 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Encrypt password using MD5 (you should use password_hash in production)
    $encrypted_password = md5($password);
    
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$encrypted_password'";
    $result = $conn->query($sql);
    
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['designation'] = $row['designation'];
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>
                alert('Invalid username or password!');
                window.location.href='index.html';
              </script>";
    }
}
$conn->close();
?>