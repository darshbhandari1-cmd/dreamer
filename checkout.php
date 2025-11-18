<?php
session_start();
include 'conn.php';

// Ensure cart is not empty
$cart_items = $_SESSION['cart'] ?? [];
if (empty($cart_items)) {
    header("Location: cart.php?error=Your cart is empty");
    exit;
}

// Fetch watch details
$watch_ids = array_keys($cart_items);
$placeholders = implode(',', array_fill(0, count($watch_ids), '?'));
$sql = "SELECT id, watchname, price, image FROM watches WHERE id IN ($placeholders)";
$stmt = $conn->prepare($sql);
$types = str_repeat('i', count($watch_ids));
$stmt->bind_param($types, ...$watch_ids);
$stmt->execute();
$result = $stmt->get_result();

$watches_in_cart = [];
$grand_total = 0;
while ($row = $result->fetch_assoc()) {
    $row['quantity'] = $cart_items[$row['id']]['quantity'] ?? 1;
    $row['total'] = $row['price'] * $row['quantity'];
    $grand_total += $row['total'];
    $watches_in_cart[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: Arial; background:#f4f4f4; }
.container { max-width: 800px; margin:50px auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
.cart-item { display:flex; margin-bottom:15px; }
.cart-item img { width:100px; height:100px; object-fit:cover; margin-right:15px; border-radius:8px; }
.cart-item-details { flex:1; }
.total { font-weight:bold; font-size:20px; margin-top:10px; color:green; }
#cardDetails { display:none; }
</style>
</head>
<body>
<div class="container">
<h1 class="text-center mb-4">Checkout 🛒</h1>

<form method="POST" action="payment_process.php">
    <h2>Shipping Details</h2>
    <label for="name">Full Name</label>
    <input type="text" name="name" id="name" class="form-control mb-2" required>

    <label for="email">Email Address</label>
    <input type="email" name="email" id="email" class="form-control mb-2" required>

    <label for="address">Shipping Address</label>
    <textarea name="address" id="address" class="form-control mb-3" rows="3" required></textarea>

    <h2>Order Summary</h2>
    <?php foreach($watches_in_cart as $watch): ?>
        <div class="cart-item">
            <img src="<?= htmlspecialchars($watch['image']) ?>" alt="<?= htmlspecialchars($watch['watchname']) ?>">
            <div class="cart-item-details">
                <h5><?= htmlspecialchars($watch['watchname']) ?></h5>
                <p>Quantity: <?= $watch['quantity'] ?></p>
                <p>Price: ₹<?= number_format($watch['price'],2) ?> × <?= $watch['quantity'] ?> = ₹<?= number_format($watch['total'],2) ?></p>
            </div>
        </div>
        <input type="hidden" name="products[]" value="<?= htmlspecialchars($watch['watchname']) ?>">
        <input type="hidden" name="prices[]" value="<?= $watch['price'] ?>">
        <input type="hidden" name="quantities[]" value="<?= $watch['quantity'] ?>">
    <?php endforeach; ?>

    <p class="total">Grand Total: ₹<?= number_format($grand_total, 2) ?></p>
    <input type="hidden" name="grand_total" value="<?= $grand_total ?>">

    <label for="payment_method">Payment Method</label>
    <select name="payment_method" id="payment_method" class="form-control mb-3" required>
        <option value="COD">Cash on Delivery</option>
        <option value="Online">Online Payment</option>
    </select>

    <!-- Card Details for Online Payment -->
    <div id="cardDetails">
        <div class="mb-3">
            <label for="cardName" class="form-label">Cardholder Name</label>
            <input type="text" class="form-control" id="cardName" name="cardName">
        </div>
        <div class="mb-3">
            <label for="cardNumber" class="form-label">Card Number</label>
            <input type="text" class="form-control" id="cardNumber" name="cardNumber" maxlength="16">
        </div>
        <div class="row">
            <div class="col mb-3">
                <label for="expiry" class="form-label">Expiry (MM/YY)</label>
                <input type="text" class="form-control" id="expiry" name="expiry" maxlength="5">
            </div>
            <div class="col mb-3">
                <label for="cvv" class="form-label">CVV</label>
                <input type="password" class="form-control" id="cvv" name="cvv" maxlength="3">
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-success mt-3 w-100">Place Order</button>
</form>
</div>

<script>
document.getElementById('payment_method').addEventListener('change', function() {
    if(this.value === 'Online'){
        document.getElementById('cardDetails').style.display = 'block';
        document.getElementById('cardName').required = true;
        document.getElementById('cardNumber').required = true;
        document.getElementById('expiry').required = true;
        document.getElementById('cvv').required = true;
    } else {
        document.getElementById('cardDetails').style.display = 'none';
        document.getElementById('cardName').required = false;
        document.getElementById('cardNumber').required = false;
        document.getElementById('expiry').required = false;
        document.getElementById('cvv').required = false;
    }
});
</script>

</body>
</html>
