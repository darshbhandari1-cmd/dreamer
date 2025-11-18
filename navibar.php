<nav class="navbar navbar-expand-lg" style="background-color: #fff; box-shadow: 0 2px 8px #eee;">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="images/logo.png" alt="KVD Logo" style="height:48px; margin-right:10px;">
            <span style="font-size:1.7rem; font-weight:700; color:#2f4f8f;">KVD Watches</span>
        </a>

        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link fw-bold mx-2" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link fw-bold mx-2" href="cart.php">Cart 🛒</a></li>
                <li class="nav-item"><a class="nav-link fw-bold mx-2" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link fw-bold mx-2" href="about.php">About</a></li>
            </ul>
        </div>

        <div class="d-flex align-items-center ms-auto">
            <form class="d-flex me-3" role="search" action="index.php" method="get">
                <input class="form-control rounded-pill" type="search" name="search" placeholder="Search" aria-label="Search" style="min-width:200px;">
            </form>

            <?php if (isset($_SESSION['email'])): ?>
    <span class="me-3 fw-bold d-none d-lg-block" style="color:#2f4f8f;">
        Welcome(<?= htmlspecialchars($_SESSION['email']); ?>)
    </span>
    <a href="logout.php" class="btn btn-sm btn-warning fw-bold">Logout</a>
<?php else: ?>
    <a href="login.php" class="btn btn-sm btn-primary fw-bold me-2">Login</a>
    <a href="register.php" class="btn btn-sm btn-success fw-bold">Register</a>
<?php endif; ?>
        </div>
    </div>
</nav>

<?php if (isset($_SESSION['flash_message'])): ?>
    <div class="alert alert-success alert-dismissible fade show text-center mb-0" role="alert">
        <?= htmlspecialchars($_SESSION['flash_message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['flash_message']); ?>
<?php endif; ?>