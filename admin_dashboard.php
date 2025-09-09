<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    die("Access denied. Admins only. <a href='login.php'>Login</a>");
}

include("DBConnect.php");

$admin_id = $_SESSION['id'];

$result = $conn->query("SELECT * FROM admin WHERE admin_id = $admin_id");
$row = $result->fetch_assoc();
$name = $row['name'];
$contact = $row['contact'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial; padding: 50px; background: #f4f4f4; }
        h1 { color: #333; }
        a { text-decoration: none; color: white; background: #28A745; padding: 8px 15px; border-radius: 6px; margin-right: 10px; }
    </style>
</head>
<body>
    <h1>Welcome, <?php echo $name; ?>!</h1>
    <p>Contact: <?php echo $contact; ?></p>
    <p>Your Admin ID: <?php echo $admin_id; ?></p>

    <p>
        <a href="approve_users.php">Approve Users</a>
        <a href="add_admin.php">Approve Admins</a>
        <a href="supply_product.php">Supply Product</a>
        <a href="stock.php">View Stock</a>
		<a href="delete_product.php">Delete Product</a>
		<a href="purchase_report.php">Generate Report</a>
		<a href="logout.php">Logout</a>

    </p>
</body>
</html>
