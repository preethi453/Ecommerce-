<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$error = '';

$conn = new mysqli('localhost', 'root', '', 'ecommerce');
if ($conn->connect_error) {
    $error = 'Database connection failed. Please try again later.';
}

if (!$error && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $hashed);
            $stmt->fetch();
            if (password_verify($password, $hashed)) {
                $_SESSION['user_id']  = $id;
                $_SESSION['username'] = $username;
                $redirect = $_GET['redirect'] ?? 'index.php';
                header("Location: " . htmlspecialchars($redirect));
                exit;
            } else {
                $error = 'Incorrect password. Please try again.';
            }
        } else {
            $error = 'No account found with that username.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign in — ShopNow</title>
  <?php include 'navbar.php'; ?>
</head>
<body>

<div class="auth-page">
  <div class="auth-card">

    <div class="auth-logo">
      <div class="logo-icon">🛍️</div>
      ShopNow
    </div>

    <h2>Welcome back</h2>
    <p class="auth-sub">Sign in to your account to continue shopping.</p>

    <?php if ($error): ?>
      <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="form-group">
        <label class="form-label" for="username">Username</label>
        <input class="form-input" type="text" id="username" name="username"
          value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
          placeholder="Enter your username" required autofocus>
      </div>
      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <input class="form-input" type="password" id="password" name="password"
          placeholder="Enter your password" required>
      </div>

      <button type="submit" class="btn btn-primary btn-full" style="margin-top:8px;">
        Sign in →
      </button>
    </form>

    <div class="auth-footer">
      Don't have an account? <a href="register.php">Create one free</a>
    </div>

  </div>
</div>

<footer>
  <div class="footer-brand">🛍️ ShopNow</div>
  <p>© <?= date('Y') ?> ShopNow. All rights reserved.</p>
</footer>

</body>
</html>
