<?php
// navbar.php – include on every page
// Expects session_start() to already be called
$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
$current = basename($_SERVER['PHP_SELF']);
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">

<nav class="navbar">
  <div class="navbar-inner">
    <a href="index.php" class="navbar-brand" style="text-decoration:none;">
      <div class="logo-icon">🛍️</div>
      ShopNow
    </a>

    <div class="navbar-links">
      <?php if (isset($_SESSION['username'])): ?>
        <span class="welcome-text">Hi, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span>
        <a href="cart.php">
          🛒 Cart
          <?php if ($cart_count > 0): ?>
            <span class="cart-count"><?= $cart_count ?></span>
          <?php endif; ?>
        </a>
        <a href="logout.php">Sign out</a>
      <?php else: ?>
        <a href="login.php" <?= $current==='login.php' ? 'class="nav-btn"' : '' ?>>Sign in</a>
        <a href="register.php" class="nav-btn">Create account</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
