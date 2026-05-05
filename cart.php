<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['action'])) {

    $id = (int) $_POST['product_id'];

    if ($_POST['action'] == 'add') {

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]++;
        } else {
            $_SESSION['cart'][$id] = 1;
        }

    } elseif ($_POST['action'] == 'increase') {

        $_SESSION['cart'][$id]++;

    } elseif ($_POST['action'] == 'decrease') {

        $_SESSION['cart'][$id]--;

        if ($_SESSION['cart'][$id] <= 0) {
            unset($_SESSION['cart'][$id]);
        }
    }
}

/* ✅ SMART REDIRECT */
$redirect = $_POST['redirect_page'] ?? 'product.php';

if ($redirect == 'view_cart.php') {
    header("Location: view_cart.php");
} else {
    header("Location: dashboard.php?page=$redirect");
}

exit();
?>