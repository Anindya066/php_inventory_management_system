<?php
include("DBConnect.php");

$eligible_res = $conn->query("SELECT * FROM eligible_for");

if ($eligible_res && $eligible_res->num_rows > 0) {
    while ($row = $eligible_res->fetch_assoc()) {
        $product_id = $row['product_id'];
        $discount_id = $row['discount_id'];

        $disc_res = $conn->query("SELECT percentage FROM discount WHERE discount_id = $discount_id");
        if ($disc_res && $disc_row = $disc_res->fetch_assoc()) {
            $percentage = $disc_row['percentage'];

            $prod_res = $conn->query("SELECT price FROM product WHERE product_id = $product_id");
            if ($prod_res && $prod_row = $prod_res->fetch_assoc()) {
                $original_price = $prod_row['price'];
                $discounted_price = $original_price - ($original_price * $percentage / 100);
                $conn->query("UPDATE product SET price = $discounted_price WHERE product_id = $product_id");
            }
        }
    }
    echo "Prices updated successfully.";
} else {
    echo "No eligible products for discount.";
}
?>
