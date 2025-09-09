<?php
session_start();
include("DBConnect.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    die("Access denied. Admins only. <a href='login.php'>Login</a>");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report_date = $_POST['report_date'];

    // Fetch total per order for the given date
    $query = "
        SELECT order_id, SUM(total_price) AS total_price, type
        FROM purchase_report
        WHERE DATE(purchase_date) = '$report_date'
        GROUP BY order_id, type
    ";

    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        echo "<h2>Purchase Report for $report_date</h2>";
        echo "<table border='1' cellpadding='8'>
                <tr>
                    <th>Order ID</th>
                    <th>Total Price</th>
                    <th>Type</th>
                </tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['order_id']}</td>
                    <td>{$row['total_price']}</td>
                    <td>{$row['type']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No orders found for $report_date.</p>";
    }
}
?>

<h2>Generate Daily Purchase Report</h2>
<form method="post">
    Select Date: <input type="date" name="report_date" required>
    <button type="submit">Generate Report</button>
</form>
