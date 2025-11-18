<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch latest orders for this user
$sql = "SELECT o.product, o.quantity, o.price, o.total, p.payment_method, p.payment_status
        FROM orders o
        JOIN payments p ON o.id = p.order_id
        WHERE o.customer_id = ?
        ORDER BY o.id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
$grand_total = 0;
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
    $grand_total += $row['total'];
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Successful</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: Arial; background:#f4f6f9; padding:40px; }
.box { max-width:800px; margin:auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
h1 { color:green; text-align:center; margin-bottom:20px; }
.total { font-weight:bold; font-size:18px; text-align:right; margin-top:10px; }
.btn-home { margin-top:20px; display:block; width:200px; margin:auto; }
</style>
</head>
<body>
<div class="box">
    <h1>✅ Payment Successful</h1>
    <p class="text-center">Thank you for your purchase! Your order has been placed successfully.</p>

    <?php if(!empty($orders)): ?>
        <h3>Order Summary</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price per unit</th>
                    <th>Total</th>
                    <th>Payment Method</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $order): ?>
                    <tr>
                        <td><?= htmlspecialchars($order['product']) ?></td>
                        <td><?= $order['quantity'] ?></td>
                        <td>₹ <?= number_format($order['price'],2) ?></td>
                        <td>₹ <?= number_format($order['total'],2) ?></td>
                        <td><?= $order['payment_method'] ?></td>
                        <td><?= $order['payment_status'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="total">Grand Total: ₹ <?= number_format($grand_total,2) ?></div>
    <?php else: ?>
        <p class="text-center">No orders found.</p>
    <?php endif; ?>

    <a href="index.php" class="btn btn-primary btn-home">Back to Home</a>
</div>
</body>
</html>
