<?php
session_start();
include("DBConnect.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    die("Access denied. Admins only. <a href='login.php'>Login</a>");
}

// Fetch restock history
$result = $conn->query("
    SELECT so.product_id, p.name, so.admin_id, so.restock_date
    FROM stock_oversee so
    JOIN product p ON so.product_id = p.product_id
    ORDER BY so.restock_date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Stock Oversee</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 30px; }
        h1 { color: #333; }
        table { border-collapse: collapse; width: 80%; background: white; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #007BFF; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
    </style>
</head>
<body>
    <h1>📊 Stock Oversee (Restock History)</h1>
    <table>
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Admin ID (Restocked By)</th>
            <th>Restock Date</th>
        </tr>
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['product_id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['admin_id']}</td>
                        <td>{$row['restock_date']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No restock history available.</td></tr>";
        }
        ?>
    </table>
    <p><a href="admin_dashboard.php">⬅ Back to Dashboard</a></p>
</body>
</html>
