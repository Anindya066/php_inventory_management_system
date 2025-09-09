<?php
session_start();
include("DBConnect.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    die("Access denied. Admins only. <a href='login.php'>Login</a>");
}

$admin_id = $_SESSION['id'];


if (isset($_GET['approve_id'])) {
    $pending_id = intval($_GET['approve_id']); 

  
    $res = $conn->query("SELECT * FROM user_approved WHERE new_user_id=$pending_id AND admin_id IS NULL");
    if ($res && $user = $res->fetch_assoc()) {
        $name = $conn->real_escape_string($user['name']);
        $contact = $conn->real_escape_string($user['contact']);
        $password = $conn->real_escape_string($user['password']);

        $sql_insert = "INSERT INTO user (user_id, name, contact, password) 
                       VALUES ($pending_id, '$name', '$contact', '$password')";
        $conn->query($sql_insert) or die("Insert into user failed: ".$conn->error);


        $sql_update = "UPDATE user_approved SET admin_id=$admin_id WHERE new_user_id=$pending_id";
        $conn->query($sql_update) or die("Update user_approved failed: ".$conn->error);

        echo "<p style='color:green;'>✅ User approved successfully! Assigned User ID: $pending_id</p>";
    } else {
        echo "<p style='color:red;'>User not found or already approved.</p>";
    }
}


$result = $conn->query("SELECT * FROM user_approved WHERE admin_id IS NULL");
echo "<h1>Pending Users</h1>";

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id = $row['new_user_id'];
        echo "Name: ".$row['name']." | Contact: ".$row['contact']." | 
              <a href='approve_users.php?approve_id=$id'>Approve</a><br>";
    }
} else {
    echo "<p>No pending users.</p>";
}
?>
