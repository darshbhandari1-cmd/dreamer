<?php
session_start();
include 'conn.php';

// If user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login to add items to cart");
    exit;
}

// Get the watch IDs from the session cart
$cart_items = $_SESSION['cart'] ?? [];
$watch_ids = array_keys($cart_items);

// Fetch watch details for all items in the cart
$watches_in_cart = [];
if (!empty($watch_ids)) {
    $placeholders = implode(',', array_fill(0, count($watch_ids), '?'));
    $sql = "SELECT id, watchname, watchdescription, image FROM watches WHERE id IN ($placeholders)";
    $stmt = $conn->prepare($sql);

    $types = str_repeat('i', count($watch_ids)); // 'i' for integer
    $stmt->bind_param($types, ...$watch_ids);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $watches_in_cart[] = $row;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shopping Cart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { font-family: Arial, sans-serif; background: #f4f6f9; }
    .cart-item { background: #fff; border-radius: 10px; padding: 15px; margin-bottom: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); display: flex; align-items: center; }
    .cart-item img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; margin-right: 20px; }
    .cart-item-details { flex-grow: 1; }
    .cart-item h5 { margin: 0; }
    .cart-item p { margin: 5px 0 0; color: #555; }
    .btn-checkout { width: 200px; margin: 20px auto; display: block; font-size: 16px; }
</style>
</head>
<body>

<div class="container my-5">
    <h1 class="text-center mb-4">Your Shopping Cart 🛒</h1>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <?php if (!empty($watches_in_cart)): ?>
                <?php foreach ($watches_in_cart as $watch): ?>
                    <div class="cart-item">
                        <img src="<?= htmlspecialchars($watch['image']) ?>" alt="<?= htmlspecialchars($watch['watchname']) ?>">
                        <div class="cart-item-details">
                            <h5><?= htmlspecialchars($watch['watchname']) ?></h5>
                            <p>Quantity: <?= htmlspecialchars($cart_items[$watch['id']]['quantity']) ?></p>
                            <p class="text-muted">ID: <?= htmlspecialchars($watch['id']) ?></p>
                        </div>
                        <div class="d-flex flex-column gap-2">
                            <a href="cart_action.php?action=add&id=<?= $watch['id'] ?>" class="btn btn-warning">Add</a>
                            <a href="cart_action.php?action=remove&id=<?= $watch['id'] ?>" class="btn btn-success">Remove</a>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Checkout Button -->
                <a href="checkout.php" class="btn btn-success btn-checkout">Checkout</a>

            <?php else: ?>
                <div class="alert alert-info text-center" role="alert">
                    Your cart is empty. Start shopping!
                </div>
            <?php endif; ?>

            <a href="index.php" class="btn btn-primary btn-checkout">Back to Home</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
