<?php
// admin/seed_windows_admins.php
// Script to ensure Window Admin accounts exist with the correct usernames and passwords.
// Safe to run multiple times - will update existing accounts if needed.

declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';

$pdo = get_pdo();

// Ensure users table exists
$pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  window_label VARCHAR(100) DEFAULT NULL,
  role VARCHAR(50) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uniq_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL);

$tempPassword = 'Dlsp@123';
$passwordHash = password_hash($tempPassword, PASSWORD_DEFAULT);

// Window admin accounts based on the seeding output
$accounts = [
    ['username' => 'jmmcuenca', 'window_label' => 'Window 1'],
    ['username' => 'ehcosico', 'window_label' => 'Window 2'],
    ['username' => 'eedejaresco', 'window_label' => 'Window 3'],
    ['username' => 'ambobadilla', 'window_label' => 'Window 4'],
    ['username' => 'rsansebuche', 'window_label' => 'Window 5'],
    ['username' => 'aelumalang', 'window_label' => 'Window 6'],
    ['username' => 'mdecastro', 'window_label' => 'Window 6'],
];

$created = 0;
$updated = 0;

foreach ($accounts as $account) {
    $check = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
    $check->execute([$account['username']]);
    
    if ($check->fetch()) {
        // Update existing account
        $stmt = $pdo->prepare('UPDATE users SET password_hash = ?, window_label = ?, role = "window" WHERE username = ?');
        $stmt->execute([$passwordHash, $account['window_label'], $account['username']]);
        $updated++;
    } else {
        // Insert new account
        $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, window_label, role) VALUES (?, ?, ?, "window")');
        $stmt->execute([$account['username'], $passwordHash, $account['window_label']]);
        $created++;
    }
}

header('Content-Type: text/plain');
echo "Seeding complete\n";
echo "Created: {$created}\n";
echo "Updated: {$updated}\n";
echo "\n";
echo "Accounts (temp password: {$tempPassword})\n";

// Group accounts by window for display
$windowGroups = [];
foreach ($accounts as $account) {
    $window = $account['window_label'];
    if (!isset($windowGroups[$window])) {
        $windowGroups[$window] = [];
    }
    $windowGroups[$window][] = $account['username'];
}

foreach ($windowGroups as $window => $usernames) {
    echo "{$window}: " . implode(', ', $usernames) . "\n";
}

