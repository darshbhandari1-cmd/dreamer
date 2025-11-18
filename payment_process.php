<?php
session_start();
include 'conn.php';

// Ensure user is logged in and cart is not empty
if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$cart_items = $_SESSION['cart'];

// Collect form data
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$address = $_POST['address'] ?? '';
$products = $_POST['products'] ?? [];
$prices = $_POST['prices'] ?? [];
$quantities = $_POST['quantities'] ?? [];
$grand_total = $_POST['grand_total'] ?? 0;
$payment_method = $_POST['payment_method'] ?? 'COD';

// Validate required fields
if (!$name || !$email || !$address || empty($products)) {
    die("Missing required data.");
}

// Insert each product into orders table
$order_ids = [];
for ($i = 0; $i < count($products); $i++) {
    $product_name = $products[$i];
    $price = (float)$prices[$i];
    $quantity = (int)$quantities[$i];
    $total = $price * $quantity;

    $stmt = $conn->prepare("INSERT INTO orders (customer_id, customer_name, email, address, product, quantity, price, total) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssiddd", $user_id, $name, $email, $address, $product_name, $quantity, $price, $total);
    $stmt->execute();
    $order_ids[] = $stmt->insert_id;
    $stmt->close();
}

// Insert payment record
$status = ($payment_method === 'Online') ? 'Success' : 'Pending';
foreach ($order_ids as $order_id) {
    $stmt = $conn->prepare("INSERT INTO payments (user_id, order_id, amount, payment_method, payment_status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $user_id, $order_id, $grand_total, $payment_method, $status);
    $stmt->execute();
    $stmt->close();
}

// Clear cart
unset($_SESSION['cart']);

// Redirect to payment success page
header("Location: payment_success.php");
exit;
?>
