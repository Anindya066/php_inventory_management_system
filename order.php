<?php
session_start();
include("DBConnect.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "user") {
    die("Access denied. Users only. <a href='login.php'>Login</a>");
}

$user_id = $_SESSION['id'];

// Fetch all products
$products = $conn->query("SELECT * FROM product");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Place Order</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 30px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        button { background: #28A745; color: white; padding: 10px; border: none; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>🛒 Place Your Order</h1>
    <form method="post" action="place_order.php">
        <label for="billing_address">Billing Address:</label><br>
        <textarea name="billing_address" required></textarea><br><br>

        <table>
            <tr>
                <th>Select</th>
                <th>Product</th>
                <th>Price</th>
                <th>Available</th>
                <th>Quantity</th>
            </tr>
            <?php while ($row = $products->fetch_assoc()) { ?>
                <tr>
                    <td><input type="checkbox" name="products[<?php echo $row['product_id']; ?>][selected]"></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['price']; ?></td>
                    <td>
                        <?php
                        $stockRes = $conn->query("SELECT available_amount FROM stock WHERE product_id={$row['product_id']}");
                        $stockRow = $stockRes->fetch_assoc();
                        echo $stockRow['available_amount'] ?? 0;
                        ?>
                    </td>
                    <td><input type="number" name="products[<?php echo $row['product_id']; ?>][amount]" min="1"></td>
                </tr>
            <?php } ?>
        </table>

        <button type="submit">Confirm Order</button>
    </form>
</body>
</html>
