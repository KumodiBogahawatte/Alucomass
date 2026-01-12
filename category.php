<?php 
require_once 'includes/config.php';

// Get category by slug from URL
$category_slug = isset($_GET['slug']) ? $_GET['slug'] : '';

if (empty($category_slug)) {
    header('Location: index.php');
    exit;
}

// Fetch category details
$stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ?");
$stmt->execute([$category_slug]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    header('Location: index.php');
    exit;
}

$page_title = $category['name'];

// Fetch all parent products in this category
$stmt = $pdo->prepare("
    SELECT * FROM products 
    WHERE category_id = ? AND parent_id IS NULL
    ORDER BY display_order ASC, name ASC
");
$stmt->execute([$category['id']]);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<!-- Category Page Header -->
<section class="page-header" style="background: linear-gradient(rgba(8, 8, 8, 0.61), rgba(0, 0, 0, 0.66)), url('assets/images/cta-bg2.jpg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1><?php echo htmlspecialchars($category['name']); ?></h1>
        <ul class="breadcrumb">
            <li><a href="index.php">Home</a></li>
            <li><?php echo htmlspecialchars($category['name']); ?></li>
        </ul>
    </div>
</section>

<!-- Category Description -->
<?php if (!empty($category['description'])): ?>
<section class="category-intro section-padding">
    <div class="container">
        <div class="section-header">
            <h2>About <?php echo htmlspecialchars($category['name']); ?></h2>
            <span class="section-divider"></span>
        </div>
        <div class="category-description">
            <p><?php echo nl2br(htmlspecialchars($category['description'])); ?></p>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Products Grid -->
<section class="products-section section-padding" style="padding-top: 40px;">
    <div class="container">
        <?php if (count($products) > 0): ?>
            <div class="products-grid">
                <?php foreach ($products as $product): 
                    // Decode gallery images
                    $gallery_raw = !empty($product['gallery']) ? json_decode($product['gallery'], true) : [];
                    $product_image = !empty($gallery_raw) && isset($gallery_raw[0]) ? PRODUCT_IMAGE_DIR . $gallery_raw[0] : 'assets/images/products/default.jpg';
                ?>
                <div class="product-card">
                    <div class="product-image">
                        <a href="product.php?slug=<?php echo urlencode($product['slug']); ?>">
                            <img src="<?php echo htmlspecialchars($product_image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <div class="image-overlay">
                                <span class="view-details">View Details</span>
                            </div>
                        </a>
                        <?php if ($product['is_featured']): ?>
                            <span class="featured-badge">Featured</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-content">
                        <h3><a href="product.php?slug=<?php echo urlencode($product['slug']); ?>"><?php echo htmlspecialchars($product['name']); ?></a></h3>
                        <?php if (!empty($product['short_description'])): ?>
                            <p class="product-excerpt"><?php echo htmlspecialchars(substr($product['short_description'], 0, 100)) . '...'; ?></p>
                        <?php endif; ?>
                        <?php if (!empty($product['price'])): ?>
                            <div class="price">
                                LKR <?php echo number_format($product['price'], 2); ?>
                                <?php if (!empty($product['price_label'])): ?>
                                    <span style="font-size: 13px; font-weight: 400; color: #666;"> <?php echo htmlspecialchars($product['price_label']); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <a href="product.php?slug=<?php echo urlencode($product['slug']); ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-products">
                <p>No products available in this category at the moment.</p>
                <a href="index.php" class="btn btn-primary">Back to Home</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
