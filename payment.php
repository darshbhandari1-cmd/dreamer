<?php
session_start();
include 'conn.php';

// If user not logged in or cart empty, redirect
if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

// Fetch cart items
$cart_items = $_SESSION['cart'];
$watch_ids = array_keys($cart_items);

$watches_in_cart = [];
if (!empty($watch_ids)) {
    $placeholders = implode(',', array_fill(0, count($watch_ids), '?'));
    $sql = "SELECT id, watchname, price FROM watches WHERE id IN ($placeholders)";
    $stmt = $conn->prepare($sql);
    $types = str_repeat('i', count($watch_ids));
    $stmt->bind_param($types, ...$watch_ids);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $watches_in_cart[] = $row;
    }
    $stmt->close();
}

// Calculate total
$total_price = 0;
foreach ($watches_in_cart as $watch) {
    $qty = $cart_items[$watch['id']]['quantity'];
    $total_price += $watch['price'] * $qty;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment Page</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { font-family: Arial, sans-serif; background:#f4f6f9; }
    .container { max-width: 600px; margin-top: 50px; }
    .card { padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); background:#fff; }
    h2 { text-align:center; margin-bottom:20px; }
    .total { font-size: 20px; font-weight:bold; margin-bottom:20px; text-align:right; }
</style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Payment Details</h2>
        <div class="total">Total Amount: ₹ <?= number_format($total_price, 2) ?></div>

        <form action="payment_process.php" method="POST">
            <div class="mb-3">
                <label for="cardName" class="form-label">Cardholder Name</label>
                <input type="text" class="form-control" id="cardName" name="cardName" required>
            </div>

            <div class="mb-3">
                <label for="cardNumber" class="form-label">Card Number</label>
                <input type="text" class="form-control" id="cardNumber" name="cardNumber" maxlength="16" required>
            </div>

            <div class="row">
                <div class="col mb-3">
                    <label for="expiry" class="form-label">Expiry (MM/YY)</label>
                    <input type="text" class="form-control" id="expiry" name="expiry" maxlength="5" required>
                </div>
                <div class="col mb-3">
                    <label for="cvv" class="form-label">CVV</label>
                    <input type="password" class="form-control" id="cvv" name="cvv" maxlength="3" required>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100">Pay ₹ <?= number_format($total_price, 2) ?></button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
