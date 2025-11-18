<?php
session_start();

if (isset($_POST['id'])) {
    $watch_id = $_POST['id'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$watch_id])) {
        $_SESSION['cart'][$watch_id]['quantity']++;
    } else {

        $_SESSION['cart'][$watch_id] = ['id' => $watch_id, 'quantity' => 1];
    }
    
    $_SESSION['flash_message'] = "Watch added to cart! ✅";
}

header('Location: index.php');
exit();