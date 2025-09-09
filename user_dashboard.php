<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != "user") {
    die("Access denied. Users only. <a href='login.php'>Login</a>");
}

include("DBConnect.php");

$user_id = $_SESSION['id'];

// fetch user details
$result = $conn->query("SELECT * FROM user WHERE user_id = $user_id");
$row = $result->fetch_assoc();
$name = $row['name'];
$contact = $row['contact'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <style>
        body { font-family: Arial; padding: 50px; background: #f9f9f9; }
        h1 { color: #333; }
        a {
            text-decoration: none;
            color: white;
            background: #007BFF;
            padding: 8px 15px;
            border-radius: 6px;
            margin-right: 10px;
        }
        a:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h1>Welcome, <?php echo $name; ?>!</h1>
    <p>Contact: <?php echo $contact; ?></p>
    <p>Your User ID: <?php echo $user_id; ?></p>

    <p>
        <a href="order.php">Order</a>
        <a href="logout.php">Logout</a>
    </p>
</body>
</html>
