    <?php
    session_start();
    include 'conn.php';

    if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
        header('Location: login.php');
        exit();
    }

    // ---- Pagination Settings ----
    $limit = 5;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $start = ($page - 1) * $limit;

    // ---- Search ----
    $search = $_GET['search'] ?? '';
    $where = "";
    if (!empty($search)) {
        $where = "WHERE watchname LIKE ? OR watchdescription LIKE ?";
    }

    // ---- Total Count ----
    $totalRes = null;
    if (!empty($where)) {
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM watches $where");
        $searchTermLike = "%" . $search . "%";
        $stmt->bind_param("ss", $searchTermLike, $searchTermLike);
        $stmt->execute();
        $totalRes = $stmt->get_result();
        $stmt->close();
    } else {
        $totalRes = $conn->query("SELECT COUNT(*) as total FROM watches");
    }
    $totalRow = $totalRes->fetch_assoc();
    $total = $totalRow['total'];
    $pages = ceil($total / $limit);

    // ---- Fetch Data ----
    $result = null;
    $sql = "SELECT * FROM watches $where ORDER BY id DESC LIMIT $start, $limit";
    if (!empty($where)) {
        $stmt = $conn->prepare($sql);
        $searchTermLike = "%" . $search . "%";
        $stmt->bind_param("ss", $searchTermLike, $searchTermLike);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
    } else {
        $result = $conn->query($sql);
    }

    // ---- Add/Update ----
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $watchname = $_POST['watchname'] ?? '';
        $watchdescription = $_POST['watchdescription'] ?? '';
        $quantity = intval($_POST['quantity'] ?? 0);
        $price = floatval($_POST['price'] ?? 0);   // ✅ Price defined
        $id = $_POST['id'] ?? null;

        $target_file = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = "images/";
            $target_file = $upload_dir . basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
        }

        if ($id) {
            // ✅ Update record
            if ($target_file) {
                $sql = "UPDATE watches 
                        SET watchname=?, watchdescription=?, quantity=?, image=?, price=? 
                        WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssissi", $watchname, $watchdescription, $quantity, $target_file, $price, $id);
            } else {
                $sql = "UPDATE watches 
                        SET watchname=?, watchdescription=?, quantity=?, price=? 
                        WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssidi", $watchname, $watchdescription, $quantity, $price, $id);
            }
        } else {
            // ✅ Insert new record
            $sql = "INSERT INTO watches (watchname, watchdescription, quantity, image, price) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssisd", $watchname, $watchdescription, $quantity, $target_file, $price);
        }

        $stmt->execute();
        $stmt->close();
        header("Location: admin.php");
        exit();
    }


    // ---- Delete ----
    if (isset($_GET['delete'])) {
        $id = intval($_GET['delete']);
        $stmt = $conn->prepare("DELETE FROM watches WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        header("Location: admin.php");
        exit();
    }

    // ---- Edit ----
    $editData = null;
    if (isset($_GET['edit'])) {
        $id = intval($_GET['edit']);
        $stmt = $conn->prepare("SELECT * FROM watches WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $editRes = $stmt->get_result();
        $editData = $editRes->fetch_assoc();
        $stmt->close();
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <title>Admin Panel - Watches</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { height: 100vh; background-color: #343a40; color: white; }
        .sidebar a { color: #adb5bd; display: block; padding: 15px; text-decoration: none; font-weight: 500; }
        .sidebar a.active, .sidebar a:hover { background-color: #495057; color: white; }
        img { max-width: 100px; border-radius: 5px; }
    </style>
    </head>
    <body>
    <div class="d-flex">
        <div class="sidebar p-3">
            <h3 class="text-center mb-4">Admin Panel</h3>
            <a href="admin.php" class="active">Manage Watches</a>
            <a href="admin_payments.php">Manage Payments</a>
            <a href="manage_users.php">Manage Users</a>
            <a href="logout.php">Logout</a>
        </div>

        <div class="content flex-grow-1 p-3">
            <h2>Manage Watches</h2>
            <form method="GET" class="d-flex mb-3" style="max-width:400px;">
                <input type="text" name="search" class="form-control me-2" placeholder="Search watches..." value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-dark">Search</button>
            </form>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['watchname']) ?></td>
                            <td><img src="<?= htmlspecialchars($row['image']) ?>" alt="watch"></td>
                            <td><?= htmlspecialchars($row['watchdescription']) ?></td>
                            <td><?= $row['price'] ?></td>      <!-- Price first -->
                            <td><?= $row['quantity'] ?></td>  <!-- Quantity after -->
                            <td>
                                <a href="admin.php?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="admin.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php } } else { ?>
                        <tr><td colspan="6" class="text-center">No records found</td></tr>
                    <?php } ?>
                </tbody>
            </table>

            <ul class="pagination">
                <?php for ($i=1; $i <= $pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="admin.php?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>

            <div class="card mt-4 p-3">
                <h4><?= $editData ? "Edit Watch" : "Add Watch" ?></h4>
                <form method="POST" enctype="multipart/form-data">
                    <?php if ($editData): ?>
                        <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Watch Name</label>
                        <input type="text" name="watchname" class="form-control" required value="<?= $editData['watchname'] ?? '' ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Upload Image</label>
                        <input type="file" name="image" class="form-control" <?= $editData ? '' : 'required' ?>>
                        <?php if ($editData && !empty($editData['image'])): ?>
                            <img src="<?= $editData['image'] ?>" class="mt-2" style="max-width:80px;">
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="watchdescription" class="form-control" rows="3"><?= $editData['watchdescription'] ?? '' ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" class="form-control" required min="0" value="<?= $editData['quantity'] ?? 0 ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price (USD)</label>
                        <input type="number" name="price" class="form-control" required step="0.01" min="0" value="<?= $editData['price'] ?? '0.00' ?>">
                    </div>


                    <button type="submit" class="btn btn-primary"><?= $editData ? 'Update Watch' : 'Add Watch' ?></button>
                </form>
            </div>
        </div>
    </div>
    </body>
    </html>
