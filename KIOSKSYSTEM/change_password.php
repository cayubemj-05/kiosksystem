<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$student = $_SESSION['student'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>iQueue DLSP - Profile</title>
  <link rel="icon" type="image/jpeg" href="favicon.php" />
  <link rel="stylesheet" href="assets/css/landing.css" />
  <link rel="stylesheet" href="assets/css/profile.css" />
</head>
<body class="edit-profile-body">
  <main class="edit-main">
    <div class="edit-shell">
      <header class="edit-header">
        <button type="button" class="circle-back" onclick="window.location.href='profile.php'" aria-label="Back">
          &#8592;
        </button>
        <div class="edit-title-block">
          <div class="edit-top-line">
            <?php echo htmlspecialchars($student['name'] ?? 'Admin 1', ENT_QUOTES, 'UTF-8'); ?>
            <span class="dot-separator">•</span>
            <span>iQueue DLSP</span>
          </div>
          <h1>Change Password</h1>
          <p>Your password must be at least 6 characters and should include a combination of numbers, letters and special characters (!$@%).</p>
        </div>
        <div class="edit-avatar-circle"></div>
      </header>

      <form class="edit-form" method="post" action="password_updated.php">
        <div class="password-row">
          <input type="password" class="edit-input" placeholder="Current Password" />
        </div>
        <div class="password-row">
          <input type="password" class="edit-input" placeholder="New Password" />
        </div>
        <div class="password-row">
          <input type="password" class="edit-input" placeholder="Re-type New Password" />
        </div>
        <div class="edit-extra-text" style="text-align:left; margin-top:6px;">
          <button type="button" style="background:none;border:none;padding:0;margin:0;color:#0A3C2E;font-weight:600;cursor:pointer;text-decoration:underline;" onclick="window.location.href='forgot_password.php'">Forgot Password?</button>
        </div>
        <div class="edit-save-row" style="margin-top:14px;">
          <button type="submit" class="edit-save-btn">Change Password</button>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
