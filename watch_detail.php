<?php
session_start();
include 'conn.php';
include 'navibar.php';

if (!isset($_GET['id'])) {
    echo "Invalid request!";
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM watches WHERE id = $id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $watch = $result->fetch_assoc();
} else {
    echo "Watch not found!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($watch['watchname']) ?> - Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <div class="row">
        <div class="col-md-6">
            <img src="<?= htmlspecialchars($watch['image']) ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($watch['watchname']) ?>">
        </div>
        <div class="col-md-6">
            <h2><?= htmlspecialchars($watch['watchname']) ?></h2>
            <p><?= htmlspecialchars($watch['watchdescription']) ?></p>
            <h4 class="text-success">₹ <?= number_format($watch['price'], 2) ?></h4>
            <p><strong>Available Quantity:</strong> <?= intval($watch['quantity']) ?></p>

            <?php if (isset($_SESSION['user_id'])): ?>
            <form method="post" class="d-flex gap-2" action="cart_action.php">
             <input type="hidden" name="id" value="<?= $watch['id'] ?>">
            <input type="number" name="quantity" min="1" max="<?= $watch['quantity'] ?>" value="1" class="form-control w-25">
            <button type="submit" name="action" value="add" class="btn btn-primary">Add to Cart</button>
        </form>
        <?php else: ?>
            <a href="login.php" class="btn btn-secondary mt-3">Login to Buy</a>
        <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
