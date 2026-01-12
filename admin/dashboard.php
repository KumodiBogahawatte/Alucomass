<?php

require_once '../includes/config.php';
require_once 'includes/auth_check.php';

// Get statistics
$stats = [
    'categories' => $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn(),
    'products' => $pdo->query("SELECT COUNT(*) FROM products WHERE parent_id IS NULL")->fetchColumn(),
    'sub_products' => $pdo->query("SELECT COUNT(*) FROM products WHERE parent_id IS NOT NULL")->fetchColumn(),
    'featured' => $pdo->query("SELECT COUNT(*) FROM products WHERE is_featured = 1")->fetchColumn()
];

$page_title = "Dashboard";
include 'includes/header.php';
?>

<div class="dashboard-container">
    <h1>Dashboard</h1>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-folder"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['categories']; ?></h3>
                <p>Categories</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['products']; ?></h3>
                <p>Products</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-list"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['sub_products']; ?></h3>
                <p>Sub Products</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['featured']; ?></h3>
                <p>Featured Products</p>
            </div>
        </div>
    </div>
    
    <div class="quick-actions">
        <h2>Quick Actions</h2>
        <div class="action-buttons">
            <a href="categories.php" class="action-btn">
                <i class="fas fa-folder-open"></i> Manage Categories
            </a>
            <a href="products.php" class="action-btn">
                <i class="fas fa-boxes"></i> Manage Products
            </a>
            <a href="products.php?action=add" class="action-btn primary">
                <i class="fas fa-plus-circle"></i> Add New Product
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>