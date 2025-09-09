<?php
session_start();
include("DBConnect.php");


if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    die("Access denied. Admins only. <a href='login.php'>Login</a>");
}

$admin_id = $_SESSION['id'];

if (isset($_GET['approve_id'])) {
    $pending_id = intval($_GET['approve_id']); 


    $res = $conn->query("SELECT * FROM admin_added WHERE newadmin_id=$pending_id AND admin_id IS NULL");
    if ($res && $admin = $res->fetch_assoc()) {
        $name = $conn->real_escape_string($admin['name']);
        $contact = $conn->real_escape_string($admin['contact']);
        $password = $conn->real_escape_string($admin['password']);


        $sql_insert = "INSERT INTO admin (admin_id, name, contact, password) 
                       VALUES ($pending_id, '$name', '$contact', '$password')";
        $conn->query($sql_insert) or die("Insert into admin failed: ".$conn->error);


        $sql_update = "UPDATE admin_added SET admin_id=$admin_id WHERE newadmin_id=$pending_id";
        $conn->query($sql_update) or die("Update admin_added failed: ".$conn->error);

        echo "<p style='color:green;'>✅ Admin approved successfully! Assigned Admin ID: $pending_id</p>";
    } else {
        echo "<p style='color:red;'>Admin not found or already approved.</p>";
    }
}


$result = $conn->query("SELECT * FROM admin_added WHERE admin_id IS NULL");
echo "<h1>Pending Admins</h1>";

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id = $row['newadmin_id'];
        echo "Name: ".$row['name']." | Contact: ".$row['contact']." | 
              <a href='add_admin.php?approve_id=$id'>Approve</a><br>";
    }
} else {
    echo "<p>No pending admins.</p>";
}
?>
