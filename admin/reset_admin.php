<?php
require_once __DIR__ . '/config/database.php';

// Set your own new admin password here
$newPassword = "ChangeThis@2026";

$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "UPDATE users SET password = ? WHERE email = ? AND role = 'admin'"
);

$stmt->execute([
    $hashedPassword,
    'admin@example.com'
]);

if ($stmt->rowCount() > 0) {
    echo "Admin password updated successfully!";
} else {
    echo "No password change made. Check the admin account.";
}
?>