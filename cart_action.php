<?php
session_start();

$action = $_GET['action'] ?? '';
$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    switch ($action) {
        case 'add':
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity'] += 1;
            } else {
                $_SESSION['cart'][$id] = ['quantity' => 1];
            }
            break;
        case 'remove':
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity'] -= 1;
                if ($_SESSION['cart'][$id]['quantity'] <= 0) {
                    unset($_SESSION['cart'][$id]);
                }
            }
            break;
        case 'delete':
            unset($_SESSION['cart'][$id]);
            break;
    }
}

header("Location: cart.php");
exit();
?>
