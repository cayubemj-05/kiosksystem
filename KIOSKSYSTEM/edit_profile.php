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
            <?php echo htmlspecialchars($student['name'] ?? 'Mikelle M. Marasigan', ENT_QUOTES, 'UTF-8'); ?>
            <span class="dot-separator">•</span>
            <span>iQueue DLSP</span>
          </div>
          <h1>Edit Profile</h1>
          <p>Note that only your email address and contact number could be updated.</p>
        </div>
        <div class="edit-avatar-circle"></div>
      </header>

      <form class="edit-form" method="post" action="#">
        <input type="email" class="edit-input" placeholder="New Email Address" />
        <input type="text" class="edit-input" placeholder="New Contact Number" />
        <input type="text" class="edit-input" placeholder="6-digit Code Authentication" />
        <div class="edit-extra-text">
          <span>Didn't receive the code?</span>
          <button type="button" class="resend-link">Resend Code</button>
        </div>
        <div class="edit-save-row">
          <button type="submit" class="edit-save-btn">Save</button>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
