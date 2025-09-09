<?php
session_start();
include("DBConnect.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    die("Access denied. Admins only. <a href='login.php'>Login</a>");
}

// Fetch stock with product details
$result = $conn->query("
    SELECT p.product_id, p.name, p.price, st.available_amount
    FROM product p
    LEFT JOIN stock st ON p.product_id = st.product_id
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Stock</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 30px; }
        h1 { color: #333; }
        table { border-collapse: collapse; width: 80%; background: white; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #28A745; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
    </style>
</head>
<body>
    <h1>📦 Stock</h1>
    <table>
        <tr>
            <th>Product ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Available Amount</th>
        </tr>
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['product_id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['price']}</td>
                        <td>" . ($row['available_amount'] ?? 0) . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No stock available.</td></tr>";
        }
        ?>
    </table>
    <p><a href="admin_dashboard.php">⬅ Back to Dashboard</a></p>
</body>
</html>
