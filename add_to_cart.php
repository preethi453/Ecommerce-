<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = (int)$_POST['product_id'];
    $name  = htmlspecialchars(strip_tags($_POST['product_name']  ?? ''));
    $price = (float)($_POST['product_price'] ?? 0);

    if ($product_id > 0 && $name && $price >= 0) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += 1;
        } else {
            $_SESSION['cart'][$product_id] = [
                'name'     => $name,
                'price'    => $price,
                'quantity' => 1,
            ];
        }
    }
}

// Support AJAX (fetch) and form POST
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) || !empty($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'json')) {
    header('Content-Type: application/json');
    $count = 0;
    foreach ($_SESSION['cart'] as $i) $count += $i['quantity'];
    echo json_encode(['ok' => true, 'count' => $count]);
} else {
    header("Location: cart.php");
}
exit;
