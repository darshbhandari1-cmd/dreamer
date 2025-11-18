<?php
session_start();
include 'conn.php';

// Check POST data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $address = htmlspecialchars($_POST['address']);

    $products   = $_POST['products'] ?? [];
    $prices     = $_POST['prices'] ?? [];
    $quantities = $_POST['quantities'] ?? [];
    $images     = $_POST['images'] ?? [];

    $grand_total = 0;

    // Insert each product as separate order
    $stmt = $conn->prepare("INSERT INTO orders (customer_name,email,address,product,quantity,price,total,image) VALUES (?,?,?,?,?,?,?,?)");

    foreach ($products as $i => $product) {
        $qty   = (int)$quantities[$i];
        $price = (float)$prices[$i];
        $img   = htmlspecialchars($images[$i] ?? '');
        $total = $qty * $price;
        $grand_total += $total;

        $stmt->bind_param("sssiiids", $name, $email, $address, $product, $qty, $price, $total, $img);
        $stmt->execute();
    }
    $stmt->close();

    // Clear cart
    unset($_SESSION['cart']);
} else {
    die("Invalid access.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Confirmation</title>
<style>
body { font-family: Arial, sans-serif; background:#f4f4f4; padding:40px; }
.box { max-width:700px; margin:auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
h1 { color:green; }
img { max-width:100px; border-radius:8px; margin-right:10px; vertical-align:middle; }
.item { margin-bottom:10px; }
.total { font-weight:bold; font-size:20px; margin-top:10px; color:green; }
</style>
</head>
<body>
<div class="box">
<h1>✅ Order Confirmed</h1>
<p>Thank you, <b><?= $name ?></b>. Your order has been placed successfully.</p>

<h2>Order Summary</h2>
<?php foreach($products as $i => $product): ?>
    <div class="item">
        <?php if (!empty($images[$i])): ?>
            <img src="<?= htmlspecialchars($images[$i]) ?>" alt="<?= htmlspecialchars($product) ?>">
        <?php endif; ?>
        <b><?= htmlspecialchars($product) ?></b> - Quantity: <?= (int)$quantities[$i] ?> - Price: ₹<?= number_format((float)$prices[$i],2) ?> - Total: ₹<?= number_format((float)$prices[$i]*(int)$quantities[$i],2) ?>
    </div>
<?php endforeach; ?>
<p class="total">Grand Total: ₹<?= number_format($grand_total,2) ?></p>

<h2>Shipping Details</h2>
<p><b>Name:</b> <?= $name ?></p>
<p><b>Email:</b> <?= $email ?></p>
<p><b>Address:</b> <?= nl2br($address) ?></p>

<a href="index.php" class="btn btn-primary mt-3">Back to Home</a>
</div>
</body>
</html>
