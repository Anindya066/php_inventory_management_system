<?php
session_start();
include("DBConnect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'];
    
    if ($role == "user") {
        $user_id = $_POST['user_id'];
        $password = $_POST['password'];
        $sql = "SELECT * FROM user WHERE user_id='$user_id' AND password='$password'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {
            $_SESSION['role'] = "user";
            $_SESSION['id'] = $user_id;
            header("Location: user_dashboard.php"); // must exist
            exit();
        } else {
            echo "Invalid User ID or Password";
        }
    }

    if ($role == "admin") {
        $admin_id = $_POST['admin_id'];
        $password = $_POST['password'];
        $sql = "SELECT * FROM admin WHERE admin_id='$admin_id' AND password='$password'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {
            $_SESSION['role'] = "admin";
            $_SESSION['id'] = $admin_id;
            header("Location: admin_dashboard.php"); 
            exit();
        } else {
            echo "Invalid Admin ID or Password";
        }
    }
}
?>
