<?php
include 'conn.php';

// Fetch all watches
$sql = "SELECT * FROM watches";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Watches Listing</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <h1 class="mb-4">Our Watches</h1>
  <div class="row">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($watch = $result->fetch_assoc()): ?>
            <div class="col-md-3 mb-4">
              <div class="card h-100 shadow-sm">
                <img src="<?= htmlspecialchars($watch['image']) ?>" 
                     class="card-img-top" 
                     alt="<?= htmlspecialchars($watch['watchname']) ?>" 
                     style="height:220px; object-fit:cover;">
                <div class="card-body">
                  <h5 class="card-title"><?= htmlspecialchars($watch['watchname']) ?></h5>
                  <p class="card-text">₹<?= number_format($watch['price'], 2) ?></p>
                  <a href="checkout.php?id=<?= $watch['id'] ?>" class="btn btn-primary btn-sm">View</a>
                  <a href="checkout.php?id=<?= $watch['id'] ?>" class="btn btn-primary btn-sm">Buy Now</a>
                    <form action="add_to_cart.php" method="post" class="d-inline">
                        <input type="hidden" name="id" value="<?= $watch['id'] ?>">
                        <button type="submit" class="btn btn-success btn-sm">Add to Cart</button>
                </div>
              </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No watches found.</p>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
