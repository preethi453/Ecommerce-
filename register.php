<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$error   = '';
$success = '';

$conn = new mysqli('localhost', 'root', '', 'ecommerce');
if ($conn->connect_error) {
    $error = 'Database connection failed. Please try again later.';
}

if (!$error && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm']  ?? '';

    if (!$username || !$password || !$confirm) {
        $error = 'All fields are required.';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check if username taken
        $chk = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $chk->bind_param("s", $username);
        $chk->execute();
        $chk->store_result();

        if ($chk->num_rows > 0) {
            $error = 'That username is already taken. Please choose another.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $hashed);

            if ($stmt->execute()) {
                $success = 'Account created! You can now sign in.';
            } else {
                $error = 'Something went wrong. Please try again.';
            }
            $stmt->close();
        }
        $chk->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Create Account — ShopNow</title>
  <?php include 'navbar.php'; ?>
</head>
<body>

<div class="auth-page">
  <div class="auth-card">

    <div class="auth-logo">
      <div class="logo-icon">🛍️</div>
      ShopNow
    </div>

    <h2>Create your account</h2>
    <p class="auth-sub">Free forever. No credit card needed.</p>

    <?php if ($error): ?>
      <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success">
        ✓ <?= htmlspecialchars($success) ?>
        <a href="login.php" style="font-weight:600;color:inherit;"> Sign in →</a>
      </div>
    <?php endif; ?>

    <?php if (!$success): ?>
    <form method="POST" novalidate>
      <div class="form-group">
        <label class="form-label" for="username">Username</label>
        <input class="form-input" type="text" id="username" name="username"
          value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
          placeholder="Choose a username" required autofocus minlength="3">
      </div>
      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <input class="form-input" type="password" id="password" name="password"
          placeholder="At least 6 characters" required minlength="6">
      </div>
      <div class="form-group">
        <label class="form-label" for="confirm">Confirm password</label>
        <input class="form-input" type="password" id="confirm" name="confirm"
          placeholder="Repeat your password" required>
      </div>

      <button type="submit" class="btn btn-primary btn-full" style="margin-top:8px;">
        Create account →
      </button>
    </form>
    <?php endif; ?>

    <div class="auth-footer">
      Already have an account? <a href="login.php">Sign in</a>
    </div>

  </div>
</div>

<footer>
  <div class="footer-brand">🛍️ ShopNow</div>
  <p>© <?= date('Y') ?> ShopNow. All rights reserved.</p>
</footer>

</body>
</html>
