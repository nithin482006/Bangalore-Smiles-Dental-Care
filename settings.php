<?php
// Settings page
session_start();
require_once __DIR__ . '/../backend/config.php';
if (!isset($_SESSION[ADMIN_SESSION_KEY])) { header('Location: login.php'); exit; }

$msg = '';
$msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = trim($_POST['current_password'] ?? '');
    $new     = trim($_POST['new_password'] ?? '');
    $confirm = trim($_POST['confirm_password'] ?? '');

    if (!password_verify($current, ADMIN_PASSWORD_HASH)) {
        $msg = 'Current password is incorrect.'; $msgType = 'error';
    } elseif (strlen($new) < 8) {
        $msg = 'New password must be at least 8 characters.'; $msgType = 'error';
    } elseif ($new !== $confirm) {
        $msg = 'New passwords do not match.'; $msgType = 'error';
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $msg = "Password hash generated successfully. Update ADMIN_PASSWORD_HASH in backend/config.php with:<br><code style='font-size:.85em;word-break:break-all'>{$hash}</code>";
        $msgType = 'success';
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Settings – Bangalore Smiles Admin</title>
  <meta name="robots" content="noindex,nofollow"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="admin.css"/>
</head>
<body>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <img src="../assets/images/logo.jpg" alt="Logo" onerror="this.style.display='none'"/>
    <div><span class="brand-name">Bangalore Smiles</span><span class="brand-sub">Admin Panel</span></div>
  </div>
  <nav class="sidebar-nav">
    <a href="dashboard.php" class="nav-item">📋 Appointments</a>
    <a href="settings.php" class="nav-item active">⚙️ Settings</a>
    <a href="../index.html" class="nav-item" target="_blank">🌐 View Website</a>
    <a href="logout.php" class="nav-item nav-logout">🚪 Logout</a>
  </nav>
</aside>
<main class="main-content">
  <header class="dash-header">
    <div class="dash-header-left">
      <button class="sidebar-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
      <div><h1>Settings</h1><p>Manage admin password and clinic configuration</p></div>
    </div>
  </header>

  <div class="settings-grid">
    <!-- Clinic Info -->
    <div class="settings-card">
      <h3>Clinic Information</h3>
      <div class="info-row"><label>Clinic Name</label><span><?= CLINIC_NAME ?></span></div>
      <div class="info-row"><label>Phone</label><span><?= CLINIC_PHONE ?></span></div>
      <div class="info-row"><label>WhatsApp</label><span>+<?= CLINIC_WHATSAPP ?></span></div>
      <div class="info-row"><label>Email</label><span><?= CLINIC_EMAIL ?></span></div>
      <div class="info-row"><label>Address</label><span><?= CLINIC_ADDRESS ?></span></div>
      <p class="settings-note">To change clinic details, edit <code>backend/config.php</code></p>
    </div>

    <!-- Change Password -->
    <div class="settings-card">
      <h3>Change Admin Password</h3>
      <?php if ($msg): ?>
        <div class="settings-msg <?= $msgType ?>"><?= $msg ?></div>
      <?php endif; ?>
      <form method="POST" class="settings-form">
        <div class="form-group-admin">
          <label>Current Password</label>
          <input type="password" name="current_password" required autocomplete="current-password"/>
        </div>
        <div class="form-group-admin">
          <label>New Password</label>
          <input type="password" name="new_password" minlength="8" required autocomplete="new-password"/>
        </div>
        <div class="form-group-admin">
          <label>Confirm New Password</label>
          <input type="password" name="confirm_password" required autocomplete="new-password"/>
        </div>
        <button type="submit" class="btn-admin btn-primary-admin">Generate New Hash</button>
      </form>
      <p class="settings-note">After generating the hash, copy it into <code>ADMIN_PASSWORD_HASH</code> in <code>backend/config.php</code></p>
    </div>
  </div>
</main>
</body>
</html>
