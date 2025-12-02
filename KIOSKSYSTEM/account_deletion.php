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
    <div class="delete-shell">
      <header class="delete-header">
        <button type="button" class="circle-back" onclick="window.location.href='profile.php'" aria-label="Back">
          &#8592;
        </button>
        <div class="delete-title-block">
          <div class="edit-top-line">
            <?php echo htmlspecialchars($student['name'] ?? 'Mikelle M. Marasigan', ENT_QUOTES, 'UTF-8'); ?>
            <span class="dot-separator">•</span>
            <span>iQueue DLSP</span>
          </div>
          <h1>Account Deletion</h1>
        </div>
      </header>

      <section class="delete-copy">
        <p><strong>Deleting your account is permanent.</strong></p>
        <p>When you delete your account, this will permanently remove all data associated with your iQueue DLSP profile.
        This includes your personal information, appointment records, and system history.</p>
        <p>Once deleted, <strong>your account cannot be recovered.</strong></p>
        <p>Do you still want to continue?</p>
      </section>

      <div class="delete-actions">
        <button type="button" class="delete-cancel" onclick="window.location.href='profile.php'">Cancel</button>
        <button type="button" class="delete-confirm">Delete</button>
      </div>
    </div>
  </main>
</body>
</html>
