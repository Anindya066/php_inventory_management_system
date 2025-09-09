<?php
include("DBConnect.php");

$sql = "SELECT ps.product_id, ps.supplier_id, s.supplied_date 
        FROM product_supplied ps
        JOIN supplies s ON ps.product_id = s.product_id AND ps.supplier_id = s.supplier_id";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $product_id = $row['product_id'];
        $supplier_id = $row['supplier_id'];
        $supplied_date = $row['supplied_date'];

        $expiry_date = date('Y-m-d', strtotime("+1 month", strtotime($supplied_date)));

        $update_sql = "UPDATE product_supplied 
                       SET expiry_date='$expiry_date' 
                       WHERE product_id=$product_id AND supplier_id=$supplier_id";

        $conn->query($update_sql);
    }
    echo "Expiry dates updated successfully.";
} else {
    echo "No product supplies found.";
}
?>
