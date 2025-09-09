<?php
session_start();
include("DBConnect.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "user") {
    die("Access denied. Users only. <a href='login.php'>Login</a>");
}

$user_id = $_SESSION['id'];

// If POST, handle the order
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $billing_address = $_POST['billing_address'];
    $products_input = $_POST['products'] ?? [];

    $total_order_price = 0;
    $valid_products = [];

    foreach ($products_input as $pid => $data) {
        if (!isset($data['selected'])) continue;
        $qty = intval($data['amount'] ?? 1);
        if ($qty <= 0) continue;

        $price_res = $conn->query("SELECT price FROM product WHERE product_id = $pid");
        if (!$price_res || $price_res->num_rows === 0) continue;

        $price_row = $price_res->fetch_assoc();
        $price_total = $price_row['price'] * $qty;
        $total_order_price += $price_total;

        $valid_products[] = [
            'id' => $pid,
            'qty' => $qty,
            'price' => $price_row['price'],
            'price_total' => $price_total
        ];
    }

    if (count($valid_products) === 0) {
        die("<p style='color:red;'>No products selected!</p>");
    }

    // Insert into cart with order_date
    $order_date = date('Y-m-d');
    $conn->query("INSERT INTO cart (billing_address, total_price, order_date) 
                  VALUES ('$billing_address', $total_order_price, '$order_date')");
    $order_id = $conn->insert_id;

    // Link cart_owner
    $conn->query("INSERT INTO cart_owner (user_id, order_id) VALUES ($user_id, $order_id)");

    // Insert each product into product_ordered, reduce stock, and add to purchase_report
    foreach ($valid_products as $item) {
        $pid = $item['id'];
        $qty = $item['qty'];
        $price_total = $item['price_total'];

        // Product ordered
        $conn->query("INSERT INTO product_ordered (product_id, order_id, amount, price) 
                      VALUES ($pid, $order_id, $qty, $price_total)");

        // Update stock
        $conn->query("UPDATE stock SET available_amount = available_amount - $qty 
                      WHERE product_id = $pid");

        // Insert into purchase_report
        $type = 'online'; // adjust if needed
        $conn->query("INSERT INTO purchase_report (order_id, product_id, purchase_date, type, total_price)
                      VALUES ($order_id, $pid, '$order_date', '$type', $price_total)");
    }

    echo "<p style='color:green;'>Order placed successfully! Order ID: $order_id</p>";
    exit;
}

// GET request: show form
$products = $conn->query("SELECT * FROM product");
?>

<h2>Place Your Order</h2>
<form method="post">
    Billing Address:<br>
    <textarea name="billing_address" required></textarea><br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>Select</th>
            <th>Product</th>
            <th>Price</th>
            <th>Available</th>
            <th>Quantity</th>
        </tr>
        <?php while($row = $products->fetch_assoc()): 
            $stock_res = $conn->query("SELECT available_amount FROM stock WHERE product_id = {$row['product_id']}");
            $stock_row = $stock_res->fetch_assoc();
            $available = $stock_row['available_amount'] ?? 0;
        ?>
            <tr>
                <td><input type="checkbox" name="products[<?php echo $row['product_id']; ?>][selected]"></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['price']; ?></td>
                <td><?php echo $available; ?></td>
                <td>
                    <input type="number" name="products[<?php echo $row['product_id']; ?>][amount]" 
                           min="1" max="<?php echo $available; ?>" value="1">
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <button type="submit">Confirm Order</button>
</form>
