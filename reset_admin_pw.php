<?php
// reset_admin_pw.php
// Put this file in your project root and open it in the browser once.
// DELETE this file after use.

include __DIR__ . '/db/dbconnect.php'; // adjust if different path

// Set the new password here:
$new_password = 'NewAdmin@123';

// Username to reset (change if your admin username differs)
$admin_username = 'admin';

$hashed = password_hash($new_password, PASSWORD_DEFAULT);

// Prepare and run update
$stmt = $conn->prepare("UPDATE `login` SET `password` = ? WHERE `username` = ?");
$stmt->bind_param('ss', $hashed, $admin_username);
if ($stmt->execute()) {
    echo "Password for user '$admin_username' updated successfully.<br>";
    echo "New password: $new_password<br>";
    echo "Now delete this file (reset_admin_pw.php) for security.";
} else {
    echo "Update failed: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>
