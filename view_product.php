<?php
include 'conn.php';

if (!isset($_GET['id'])) {
    die("Product not found!");
}
$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM watches WHERE id=$id");

if ($result->num_rows == 0) {
    die("Product not found!");
}
$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($product['watchname']) ?> - KVD Watches</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
<?php include 'navibar.php'; ?>

<div class="container my-5">
  <div class="row">
    <div class="col-md-6">
      <img src="<?= htmlspecialchars($product['image']) ?>" class="img-fluid rounded shadow">
    </div>
    <div class="col-md-6">
      <h2><?= htmlspecialchars($product['watchname']) ?></h2>
      <p class="text-muted"><?= htmlspecialchars($product['watchdescription']) ?></p>
      <h3 class="text-success">₹ <?= number_format($product['price'], 2) ?></h3>

      <div class="mt-4 d-flex gap-2">
        <form action="add_to_cart.php" method="post">
          <input type="hidden" name="id" value="<?= $product['id'] ?>">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-cart-fill"></i> Add to Cart
          </button>
        </form>
        <a href="checkout.php?id=<?= $product['id'] ?>" class="btn btn-success">
          <i class="bi bi-bag-fill"></i> Buy Now
        </a>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
