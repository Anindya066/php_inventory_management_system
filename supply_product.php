<?php
session_start();
include("DBConnect.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    die("Access denied. Admins only.");
}

$admin_id = $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $product_name = trim($_POST['product_name']);
    $price = floatval($_POST['price']);
    $supplier_id = intval($_POST['supplier_id']);
    $amount = intval($_POST['amount']);
    $today = date('Y-m-d');

    if (empty($product_name) || $price <= 0 || $amount <= 0 || $supplier_id <= 0) {
        die("<p style='color:red;'>All fields are required and must be valid numbers.</p>");
    }

    // Check if product already exists
    $res = $conn->query("SELECT product_id FROM product WHERE name = '$product_name' LIMIT 1");
    if ($res && $res->num_rows > 0) {
        // Existing product
        $row = $res->fetch_assoc();
        $product_id = $row['product_id'];
    } else {
        // Insert new product
        if (!$conn->query("INSERT INTO product (name, price) VALUES ('$product_name', $price)")) {
            die("Error inserting product: " . $conn->error);
        }
        $product_id = $conn->insert_id;
    }

    // Insert supply
    if (!$conn->query("INSERT INTO supplies (product_id, supplier_id, amount, supplied_date)
                       VALUES ($product_id, $supplier_id, $amount, '$today')")) {
        die("Error inserting supply: " . $conn->error);
    }

    // Update stock
    if (!$conn->query("INSERT INTO stock (product_id, available_amount)
                       VALUES ($product_id, $amount)
                       ON DUPLICATE KEY UPDATE available_amount = available_amount + $amount")) {
        die("Error updating stock: " . $conn->error);
    }

    // Track in stock_oversee
    if (!$conn->query("INSERT INTO stock_oversee (product_id, admin_id, restock_date)
                       VALUES ($product_id, $admin_id, '$today')")) {
        die("Error inserting stock oversee: " . $conn->error);
    }

    echo "<p style='color:green;'>✅ Product supplied successfully! Product ID: $product_id</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Supply Product</title>
    <style>
        body { font-family: Arial; padding: 30px; background: #f4f4f4; }
        h1 { color: #333; }
        form { background: white; padding: 20px; border-radius: 8px; width: 350px; }
        input { margin-bottom: 10px; padding: 8px; width: 100%; }
        button { background: #28A745; color: white; border: none; padding: 10px; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Supply Product</h1>
    <form method="POST">
        <label>Product Name:</label>
        <input type="text" name="product_name" required>

        <label>Price:</label>
        <input type="number" step="0.01" name="price" required>

        <label>Supplier ID:</label>
        <input type="number" name="supplier_id" required>

        <label>Amount:</label>
        <input type="number" name="amount" required>

        <button type="submit">Supply</button>
    </form>
    <p><a href="admin
