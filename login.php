<?php
// ============================================================
//  Admin Login – Bangalore Smiles Dental Care
// ============================================================
session_start();
require_once __DIR__ . '/../backend/config.php';

if (isset($_SESSION[ADMIN_SESSION_KEY])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if (password_verify($password, ADMIN_PASSWORD_HASH)) {
        $_SESSION[ADMIN_SESSION_KEY] = true;
        session_regenerate_id(true);
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login – Bangalore Smiles Dental Care</title>
  <meta name="robots" content="noindex, nofollow"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="admin.css"/>
</head>
<body class="login-page">
  <div class="login-card">
    <div class="login-logo">
      <img src="../assets/images/logo.jpg" alt="Bangalore Smiles"/>
      <h1>Admin Panel</h1>
      <p>Bangalore Smiles Dental Care</p>
    </div>
    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="">
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter admin password" required autofocus/>
      </div>
      <button type="submit" class="btn-admin btn-primary-admin">Sign In</button>
    </form>
    <a href="../index.html" class="back-link">← Back to Website</a>
  </div>
</body>
</html>
