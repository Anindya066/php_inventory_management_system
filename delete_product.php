<?php
session_start();
include("DBConnect.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    die("Access denied. Admins only.");
}

$admin_id = $_SESSION['id'];

// Delete request
if (isset($_GET['delete_id'])) {
    $product_id = intval($_GET['delete_id']);

    // Get price and available_amount
    $res = $conn->query("SELECT p.price, s.available_amount 
                         FROM product p 
                         JOIN stock s ON p.product_id = s.product_id 
                         WHERE p.product_id = $product_id");

    if ($row = $res->fetch_assoc()) {
        $loss = $row['price'] * $row['available_amount'];

        // Insert into delete_product table
        $conn->query("INSERT INTO delete_product (product_id, admin_id, loss) 
                      VALUES ($product_id, $admin_id, $loss)");

        // Delete from product and stock tables
        $conn->query("DELETE FROM stock WHERE product_id = $product_id");
        $conn->query("DELETE FROM product WHERE product_id = $product_id");

        echo "<p style='color:green;'>Product $product_id deleted successfully! Loss: $loss</p>";
    } else {
        echo "<p style='color:red;'>Product not found.</p>";
    }
}

// Show products for deletion
$res = $conn->query("SELECT * FROM product");

echo "<h2>Delete Products</h2>";
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        echo "ID: {$row['product_id']} | Name: {$row['name']} | Price: {$row['price']} 
              <a href='delete_product.php?delete_id={$row['product_id']}'>Delete</a><br>";
    }
} else {
    echo "<p>No products available.</p>";
}
?>
