<?php
session_start();
include 'conn.php';
include 'navibar.php';
include 'home.php';

// Search setup
$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM watches";
if (!empty($search)) {
    $searchTerm = $conn->real_escape_string($search);
    $sql .= " WHERE `watchname` LIKE '%$searchTerm%' OR `watchdescription` LIKE '%$searchTerm%'";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KVD Watches</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #333; }
    .navbar { box-shadow: 0 2px 8px #eee; }
    .gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; padding: 20px; max-width: 1200px; margin: auto; }
    .card { border-radius: 10px; background: #fff; text-align: center; padding: 15px; transition: transform 0.3s ease, box-shadow 0.3s ease; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
    .card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
    .card img { width: 100%; height: 220px; object-fit: cover; border-radius: 8px; cursor: pointer; }
    .card h3 { margin: 12px 0 8px; font-size: 1.2rem; color: #111; }
    .card p { font-size: 0.9rem; color: #555; }
  </style>
</head>
<body>

<div class="container-fluid text-center mt-4">
  <h1>Our Premium Watches ⌚</h1>
</div>

<div class="gallery">
<?php
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
?>
  <div class="card">
    <!-- Clickable Image -->
    <a href="watch_detail.php?id=<?= $row['id'] ?>">
      <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['watchname']) ?>">
    </a>

    <h3><?= htmlspecialchars($row['watchname']) ?></h3>
    <p><?= htmlspecialchars($row['watchdescription']) ?></p>
    <h5 class="text-success mb-3">₹ <?= number_format($row['price'], 2) ?></h5>

    <div class="d-flex justify-content-center gap-2">
  <?php if (isset($_SESSION['user_id'])): ?>
    <!-- Add to Cart Button -->
    <form action="add_to_cart.php" method="post">
      <input type="hidden" name="id" value="<?= $row['id'] ?>">
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-cart"></i> Add to Cart
      </button>
    </form>

    <!-- Buy Now Button -->
    <!-- <a href="checkout.php?id=<?= $row['id'] ?>" class="btn btn-success">
      <i class="bi bi-bag"></i> Buy Now
    </a> -->

  <?php else: ?>
    <!-- Login to Buy -->
    <a href="login.php" class="btn btn-secondary">
      <i class="bi bi-box-arrow-in-right"></i> Buy Now
    </a>
  <?php endif; ?>
</div>

  </div>
<?php
    }
} else {
    echo "<p class='text-center w-100'>No watches available.</p>";
}
?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'footer.php'; ?>
</body>
</html>
