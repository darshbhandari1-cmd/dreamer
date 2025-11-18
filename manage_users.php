<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}
// ---- Pagination ----
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// ---- Search ----
$search = $_GET['search'] ?? '';
$where = "";
if (!empty($search)) {
    $where = "WHERE username LIKE ? OR email LIKE ?";
}

// ---- Total Count ----
$totalRes = null;
if (!empty($where)) {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM users $where");
    $searchLike = "%" . $search . "%";
    $stmt->bind_param("ss", $searchLike, $searchLike);
    $stmt->execute();
    $totalRes = $stmt->get_result();
    $stmt->close();
} else {
    $totalRes = $conn->query("SELECT COUNT(*) as total FROM users");
}
$totalRow = $totalRes->fetch_assoc();
$total = $totalRow['total'];
$pages = ceil($total / $limit);

// ---- Fetch Data ----
$sql = "SELECT * FROM users $where ORDER BY id DESC LIMIT $start, $limit";
if (!empty($where)) {
    $stmt = $conn->prepare($sql);
    $searchLike = "%" . $search . "%";
    $stmt->bind_param("ss", $searchLike, $searchLike);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    $result = $conn->query($sql);
}

// ---- Add/Update ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';
    $id = $_POST['id'] ?? null;

    if ($id) {
        // Update (password optional)
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $sql = "UPDATE users SET username=?, email=?, password=?, role=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssi", $username, $email, $hashed, $role, $id);
        } else {
            $sql = "UPDATE users SET username=?, email=?, role=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $username, $email, $role, $id);
        }
    } else {
        // Add New
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO users (username,email,password,role) VALUES (?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $username, $email, $hashed, $role);
    }
    $stmt->execute();
    $stmt->close();
    header("Location: manage_users.php");
    exit();
}

// ---- Delete ----
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_users.php");
    exit();
}

// ---- Edit ----
$editData = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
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
<title>Admin Panel - Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background-color: #f8f9fa; }
    .sidebar { height: 100vh; background-color: #343a40; color: white; }
    .sidebar a { color: #adb5bd; display: block; padding: 15px; text-decoration: none; font-weight: 500; }
    .sidebar a.active, .sidebar a:hover { background-color: #495057; color: white; }
</style>
</head>
<body>
<div class="d-flex">
    <div class="sidebar p-3">
    <h3 class="text-center mb-4">Admin Panel</h3>
    <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
    <a href="admin.php" class="<?= ($currentPage=='admin.php')?'active':'' ?>">Manage Watches</a>
    <a href="manage_users.php" class="<?= ($currentPage=='manage_users.php')?'active':'' ?>">Manage Users</a>
    <a href="admin_payments.php" class="<?= ($currentPage=='admin_payments.php')?'active':'' ?>">Manage Payments</a>
    <a href="logout.php">Logout</a>
</div>

    <div class="content flex-grow-1 p-3">
        <h2>Manage Users</h2>
        <form method="GET" class="d-flex mb-3" style="max-width:400px;">
            <input type="text" name="search" class="form-control me-2" placeholder="Search users..." value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-dark">Search</button>
        </form>

        <!-- Users Table -->
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= $row['role'] ?></td>
                        <td>
                            <a href="manage_users.php?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="manage_users.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php } } else { ?>
                    <tr><td colspan="5" class="text-center">No users found</td></tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <ul class="pagination">
            <?php for ($i=1; $i <= $pages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="manage_users.php?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>

        <!-- Add/Edit Form -->
        <div class="card mt-4 p-3">
            <h4><?= $editData ? "Edit User" : "Add User" ?></h4>
            <form method="POST">
                <?php if ($editData): ?>
                    <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required value="<?= $editData['username'] ?? '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required value="<?= $editData['email'] ?? '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password <?= $editData ? '(leave blank if not changing)' : '' ?></label>
                    <input type="password" name="password" class="form-control" <?= $editData ? '' : 'required' ?>>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        <option value="user" <?= (($editData['role'] ?? '') == 'user') ? 'selected' : '' ?>>User</option>
                        <option value="admin" <?= (($editData['role'] ?? '') == 'admin') ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary"><?= $editData ? 'Update User' : 'Add User' ?></button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
