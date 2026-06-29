<?php
session_start();

$cart  = $_SESSION['cart'] ?? [];
$total = 0;
$count = 0;

foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
    $count += $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Your Cart (<?= $count ?>) — ShopNow</title>
  <?php include 'navbar.php'; ?>
</head>
<body>

<div class="page-title">
  <div class="container">
    <h1>Your Cart</h1>
    <p><?= $count ?> item<?= $count !== 1 ? 's' : '' ?> · <a href="index.php">Continue shopping</a></p>
  </div>
</div>

<main>
  <div class="container">

    <?php if (empty($cart)): ?>

      <div class="empty-cart">
        <div class="cart-icon">🛒</div>
        <h2>Your cart is empty</h2>
        <p>Looks like you haven't added anything yet.</p>
        <a href="index.php" class="btn btn-primary">Browse Products</a>
      </div>

    <?php else: ?>

      <div class="cart-layout">

        <!-- Items table -->
        <div class="cart-table-wrap">
          <table class="cart-table">
            <thead>
              <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($cart as $id => $item):
                $sub = $item['price'] * $item['quantity'];
              ?>
              <tr>
                <td>
                  <div class="cart-item-name"><?= htmlspecialchars($item['name']) ?></div>
                  <div class="cart-item-price">Unit price: $<?= number_format($item['price'], 2) ?></div>
                </td>
                <td>$<?= number_format($item['price'], 2) ?></td>
                <td><span class="qty-badge"><?= (int)$item['quantity'] ?></span></td>
                <td class="subtotal">$<?= number_format($sub, 2) ?></td>
                <td>
                  <form method="POST" action="remove_from_cart.php" style="margin:0;">
                    <input type="hidden" name="product_id" value="<?= (int)$id ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Summary sidebar -->
        <div class="cart-summary">
          <h3>Order Summary</h3>
          <div class="summary-row">
            <span>Subtotal (<?= $count ?> items)</span>
            <span>$<?= number_format($total, 2) ?></span>
          </div>
          <div class="summary-row">
            <span>Shipping</span>
            <span><?= $total >= 50 ? '<span style="color:var(--success);">Free</span>' : '$4.99' ?></span>
          </div>
          <?php if ($total < 50): ?>
          <p style="font-size:12px;color:var(--ink-soft);margin-bottom:10px;">
            Add $<?= number_format(50 - $total, 2) ?> more for free shipping.
          </p>
          <?php endif; ?>
          <div class="summary-row total">
            <span>Total</span>
            <span>$<?= number_format($total + ($total < 50 ? 4.99 : 0), 2) ?></span>
          </div>
          <button class="btn btn-primary btn-full" style="margin-top:18px;" onclick="alert('Checkout coming soon!')">
            Proceed to Checkout →
          </button>
          <a href="index.php" class="btn btn-sm btn-full" style="margin-top:10px;background:var(--canvas);color:var(--ink);border:1.5px solid var(--border);justify-content:center;">
            ← Continue Shopping
          </a>
        </div>

      </div>
    <?php endif; ?>

  </div>
</main>

<footer>
  <div class="footer-brand">🛍️ ShopNow</div>
  <p>© <?= date('Y') ?> ShopNow. All rights reserved.</p>
</footer>

</body>
</html>
