<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['product_id'];
    unset($_SESSION['cart'][$id]);
}

header("Location: cart.php");
exit;
