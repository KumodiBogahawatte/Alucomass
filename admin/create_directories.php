<?php
// Run this file once to create necessary directories

$directories = [
    'assets/uploads',
    'assets/uploads/products',
    'assets/uploads/categories'
];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
        echo "Created directory: $dir<br>";
    } else {
        echo "Directory already exists: $dir<br>";
    }
}

echo "<br>All directories created successfully!<br>";
echo '<a href="admin/login.php">Go to Admin Login</a>';
?>