<?php
session_start();
include 'conn.php';

// ✅ Only logged-in admins can access
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// 🗑 Delete order
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM orders WHERE id = $id");
    header("Location: orders.php");
    exit();
}

// 🔎 Search orders
$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM orders";
if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $sql .= " WHERE customer_name LIKE '%$search%' OR email LIKE '%$search%' OR product LIKE '%$search%'";
}
$sql .= " ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Orders Panel</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f9f9f9; padding:20px; }
    h1 { text-align:center; }
    table { width:100%; border-collapse: collapse; margin-top:20px; }
    th, td { border:1px solid #ccc; padding:10px; text-align:center; }
    th { background:#333; color:white; }
    tr:nth-child(even) { background:#f2f2f2; }
    .btn-delete { background:red; color:white; padding:5px 10px; text-decoration:none; border-radius:4px; }
    .btn-delete:hover { background:darkred; }
    .search-box { text-align:center; margin-bottom:20px; }
    input[type=text] { padding:8px; width:250px; }
    button { padding:8px 15px; background:blue; color:white; border:none; border-radius:4px; cursor:pointer; }
  </style>
</head>
<body>
  <h1>📦 Orders Management</h1>

  <div class="search-box">
    <form method="get">
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by name, email or product">
      <button type="submit">Search</button>
      <a href="orders.php">Reset</a>
    </form>
  </div>

  <table>
    <tr>
      <th>ID</th>
      <th>Customer</th>
      <th>Email</th>
      <th>Address</th>
      <th>Product</th>
      <th>Qty</th>
      <th>Price</th>
      <th>Total</th>
      <th>Date</th>
      <th>Action</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['customer_name']) ?></td>
      <td><?= htmlspecialchars($row['email']) ?></td>
      <td><?= nl2br(htmlspecialchars($row['address'])) ?></td>
      <td><?= htmlspecialchars($row['product']) ?></td>
      <td><?= $row['quantity'] ?></td>
      <td>$<?= number_format($row['price'], 2) ?></td>
      <td><b>$<?= number_format($row['total'], 2) ?></b></td>
      <td><?= $row['created_at'] ?></td>
      <td><a class="btn-delete" href="orders.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this order?');">Delete</a></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
