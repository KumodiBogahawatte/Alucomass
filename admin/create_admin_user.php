<?php
require_once '../includes/config.php';

// Change these values as needed
$username = 'admin';
$password = 'admin123';
$email = 'admin@alucomass.com';
$role = 'admin';

$hash = password_hash($password, PASSWORD_BCRYPT);

try {
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    if ($admin) {
        echo "<p style='color: orange;'>User '$username' already exists.</p>";
        echo "<p>Username: <b>{$admin['username']}</b></p>";
        echo "<p>Email: <b>{$admin['email']}</b></p>";
        echo "<p>Role: <b>{$admin['role']}</b></p>";
    } else {
        $insert = $pdo->prepare("INSERT INTO admin_users (username, password, email, role) VALUES (?, ?, ?, ?)");
        $insert->execute([$username, $hash, $email, $role]);
        echo "<p style='color: green;'>Admin user created successfully!</p>";
        echo "<p>Username: <b>$username</b></p>";
        echo "<p>Password: <b>$password</b></p>";
        echo "<p>Email: <b>$email</b></p>";
    }
} catch (PDOException $e) {
    echo "<p style='color: red;'>Database error: " . $e->getMessage() . "</p>";
}
