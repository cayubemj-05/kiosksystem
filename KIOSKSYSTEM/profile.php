<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/includes/db.php';

// Require logged-in student
if (!isset($_SESSION['student'])) {
    header('Location: user_login.php');
    exit;
}

$sessionStudent = $_SESSION['student'];
$pdo = get_pdo();

// Load latest student data from database
$student = null;
try {
    if (!empty($sessionStudent['id'])) {
        $stmt = $pdo->prepare('SELECT * FROM students WHERE id = ? LIMIT 1');
        $stmt->execute([(int)$sessionStudent['id']]);
        $student = $stmt->fetch() ?: null;
    }
    // Fallback lookups if id not present
    if (!$student && !empty($sessionStudent['student_id'])) {
        $stmt = $pdo->prepare('SELECT * FROM students WHERE student_id = ? LIMIT 1');
        $stmt->execute([$sessionStudent['student_id']]);
        $student = $stmt->fetch() ?: null;
    } elseif (!$student && !empty($sessionStudent['email'])) {
        $stmt = $pdo->prepare('SELECT * FROM students WHERE email = ? LIMIT 1');
        $stmt->execute([$sessionStudent['email']]);
        $student = $stmt->fetch() ?: null;
    }
} catch (Throwable $e) {
    $student = null;
}

// Derive display fields with sensible fallbacks
$displayName = $student['name'] ?? ($sessionStudent['name'] ?? '—');
$displayStudentId = $student['student_id'] ?? ($sessionStudent['student_id'] ?? '—');
$displayDepartment = $student['department'] ?? ($sessionStudent['department'] ?? '—');
$displayEmail = $student['email'] ?? ($sessionStudent['email'] ?? '—');
$displayContact = '—';

// Load upcoming appointments for this student (by email or student_id)
$appointments = [];
try {
    $idForAppt = $displayStudentId !== '—' ? $displayStudentId : null;
    $emailForAppt = $displayEmail !== '—' ? $displayEmail : null;

    if ($idForAppt || $emailForAppt) {
        $sql = 'SELECT * FROM appointments WHERE status <> "cancelled" AND appt_date >= CURDATE()';
        $params = [];
        $conds = [];
        if ($idForAppt) {
            $conds[] = 'student_id = ?';
            $params[] = $idForAppt;
        }
        if ($emailForAppt) {
            $conds[] = 'email = ?';
            $params[] = $emailForAppt;
        }
        if ($conds) {
            $sql .= ' AND (' . implode(' OR ', $conds) . ')';
        }
        $sql .= ' ORDER BY appt_date ASC, time_slot ASC LIMIT 3';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $appointments = $stmt->fetchAll() ?: [];
    }
} catch (Throwable $e) {
    $appointments = [];
}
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
<body class="profile-body">
  <header class="topbar">
    <div class="container">
      <div class="topbar-row">
        <div class="topbar-left">
          <div class="brand-left">
            <div class="logo"></div>
            <div class="brand-text">
              <div class="brand-name">DALUBHASAAN NG LUNGSOD NG SAN PABLO</div>
              <div class="brand-sub">QUEUING SYSTEM</div>
            </div>
          </div>
        </div>
        <div class="topbar-right">
          <a href="home.php" class="back-circle" aria-label="Back to home">
            <span class="back-icon">&#8592;</span>
          </a>
        </div>
        <div class="profile-section">
          <div class="profile-icon active">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M20 21V19C20 16.7909 16.4183 15 12 15C7.58172 15 4 16.7909 4 19V21" stroke="#0A3C2E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z" stroke="#0A3C2E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
        </div>
      </div>
    </div>
  </header>

  <main class="profile-main">
    <div class="profile-shell">
      <header class="profile-header">
        <h1>iQueue DLSP</h1>
        <p>Dalubhasaan ng Lungsod ng San Pablo Queuing System</p>
      </header>

      <section class="profile-card" aria-label="Profile">
        <div class="profile-title-row">
          <button type="button" class="circle-back" onclick="window.location.href='home.php'" aria-label="Back">
            &#8592;
          </button>
          <h2>Profile</h2>
        </div>

        <div class="profile-inner">
          <div class="profile-avatar-block">
            <div class="avatar-circle"></div>
            <button type="button" class="edit-btn" onclick="window.location.href='edit_profile.php'">Edit</button>
          </div>
          <div class="profile-info-grid">
            <div class="label-col">
              <div>Full Name</div>
              <div>Student ID Number</div>
              <div>Program/Year Level</div>
              <div>Email Address</div>
              <div>Contact Number</div>
            </div>
            <div class="value-col">
              <div><?php echo htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8'); ?></div>
              <div><?php echo htmlspecialchars($displayStudentId, ENT_QUOTES, 'UTF-8'); ?></div>
              <div><?php echo htmlspecialchars($displayDepartment, ENT_QUOTES, 'UTF-8'); ?></div>
              <div><?php echo htmlspecialchars($displayEmail, ENT_QUOTES, 'UTF-8'); ?></div>
              <div><?php echo htmlspecialchars($displayContact, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
          </div>
        </div>
      </section>

      <section class="appointments" aria-label="Upcoming Appointments">
        <h3>Upcoming Appointments</h3>
        <div class="appointments-card">
          <div class="appointments-head">
            <div>Date</div>
            <div>Time</div>
            <div>Transaction Type</div>
            <div>Status</div>
          </div>
          <?php if ($appointments): ?>
            <?php foreach ($appointments as $appt): ?>
              <div class="appointments-row">
                <div><?php echo htmlspecialchars(date('M d, Y', strtotime($appt['appt_date'])), ENT_QUOTES, 'UTF-8'); ?></div>
                <div><?php echo htmlspecialchars($appt['time_slot'], ENT_QUOTES, 'UTF-8'); ?></div>
                <div><?php echo htmlspecialchars($appt['transaction_type'], ENT_QUOTES, 'UTF-8'); ?></div>
                <div>
                  <?php if (strcasecmp($appt['status'], 'confirmed') === 0): ?>
                    <span class="status-pill confirmed">Confirmed</span>
                  <?php else: ?>
                    <span class="status-pill"><?php echo htmlspecialchars(ucfirst($appt['status']), ENT_QUOTES, 'UTF-8'); ?></span>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="appointments-row">
              <div colspan="4">No upcoming appointments yet.</div>
            </div>
          <?php endif; ?>
        </div>
      </section>

      <section class="account-settings" aria-label="Account Settings">
        <h3>Account Settings</h3>
        <div class="settings-row">
          <button class="settings-btn" type="button" onclick="window.location.href='change_password.php'">Change Password</button>
          <button class="settings-btn" type="button" onclick="window.location.href='account_deletion.php'">Account Deletion</button>
        </div>
      </section>

      <div class="profile-logout-row">
        <a href="logout.php" class="big-logout-btn">
          <span>Log out</span>
        </a>
      </div>
    </div>
  </main>
</body>
</html>
