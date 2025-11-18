    <?php
    session_start();
    include 'conn.php';

    // Only allow admin
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        header("Location: login.php");
        exit;
    }

    // Confirm payment
    if (isset($_GET['confirm'])) {
        $payment_id = intval($_GET['confirm']);
        $stmt = $conn->prepare("UPDATE payments SET payment_status='Success' WHERE id=?");
        $stmt->bind_param("i", $payment_id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['flash_message'] = "Payment confirmed successfully.";
        header("Location: admin_payments.php");
        exit;
    }

    // Fetch all payments with order info
    $sql = "SELECT p.id AS payment_id, p.order_id, p.amount, p.payment_method, p.payment_status,
            o.customer_name, o.email, o.product, o.quantity, o.total, o.created_at
            FROM payments p
            JOIN orders o ON p.order_id=o.id
            ORDER BY p.id DESC";

    $result = $conn->query($sql);
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <title>Admin Panel - Payments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
    <div class="container mt-5">
    <h2 class="mb-4">Payments Management</h2>

    <!-- Back Button -->
    <div class="mb-3">
        <a href="admin.php" class="btn btn-secondary">⬅ Back to Admin Panel</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Payment ID</th>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Amount Paid</th>
                <th>Payment Method</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['payment_id'] ?></td>
                <td><?= $row['order_id'] ?></td>
                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['product']) ?></td>
                <td><?= $row['quantity'] ?></td>
                <td>₹ <?= number_format($row['total'],2) ?></td>
                <td>₹ <?= number_format($row['amount'],2) ?></td>
                <td><?= $row['payment_method'] ?></td>
                <td>
                    <?php if($row['payment_status']=='Success'): ?>
                        <span class="badge bg-success">Success</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Pending</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($row['payment_status']=='Pending'): ?>
                        <a href="admin_payments.php?confirm=<?= $row['payment_id'] ?>" class="btn btn-sm btn-primary">Confirm</a>
                    <?php else: ?>
                        <button class="btn btn-sm btn-secondary" disabled>Confirmed</button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
