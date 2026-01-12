<?php
require_once '../includes/config.php';

$username = 'admin';
$new_hash = '$2y$10$ZqvEPLfR3pUG2RDi7DTrcOog3JrqHHrLuHxIqgYdQpGyF/EzHF9ZW'; // password: admin123

try {
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    if ($admin) {
        $update = $pdo->prepare("UPDATE admin_users SET password = ? WHERE username = ?");
        $update->execute([$new_hash, $username]);
        echo "Password for 'admin' has been reset to admin123.";
    } else {
        $insert = $pdo->prepare("INSERT INTO admin_users (username, password, email, role) VALUES (?, ?, ?, 'admin')");
        $insert->execute([$username, $new_hash, 'admin@alucomass.com']);
        echo "Admin user created with username 'admin' and password 'admin123'.";
    }
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}
