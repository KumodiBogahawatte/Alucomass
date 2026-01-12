<?php 
require_once 'includes/config.php';

// Get product by slug from URL
$product_slug = isset($_GET['slug']) ? $_GET['slug'] : '';

if (empty($product_slug)) {
    header('Location: index.php');
    exit;
}

// Fetch product details with category info
$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name, c.slug as category_slug 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.slug = ?
");
$stmt->execute([$product_slug]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: index.php');
    exit;
}

$page_title = $product['name'];

// Decode JSON fields
$specifications = !empty($product['specifications']) ? json_decode($product['specifications'], true) : [];
$gallery_raw = !empty($product['gallery']) ? json_decode($product['gallery'], true) : [];
// Add full path to gallery images
$gallery = [];
if (!empty($gallery_raw)) {
    foreach ($gallery_raw as $img) {
        $gallery[] = PRODUCT_IMAGE_DIR . $img;
    }
}
$main_image = !empty($gallery) && isset($gallery[0]) ? $gallery[0] : 'assets/images/products/default.jpg';

// Fetch sub-products if this is a parent product
$stmt = $pdo->prepare("
    SELECT * FROM products 
    WHERE parent_id = ? 
    ORDER BY display_order ASC, name ASC
");
$stmt->execute([$product['id']]);
$sub_products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch related products from the same category
$stmt = $pdo->prepare("
    SELECT * FROM products 
    WHERE category_id = ? AND id != ? AND parent_id IS NULL 
    ORDER BY is_featured DESC, display_order ASC 
    LIMIT 3
");
$stmt->execute([$product['category_id'], $product['id']]);
$related_products = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<!-- Product Page Header -->
<section class="page-header" style="background: linear-gradient(rgba(8, 8, 8, 0.61), rgba(0, 0, 0, 0.66)), url('assets/images/cta-bg2.jpg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <ul class="breadcrumb">
            <li><a href="index.php">Home</a></li>
            <li><a href="category.php?slug=<?php echo urlencode($product['category_slug']); ?>"><?php echo htmlspecialchars($product['category_name']); ?></a></li>
            <li><?php echo htmlspecialchars($product['name']); ?></li>
        </ul>
    </div>
</section>

<section class="product-detail section-padding">
    <div class="container">
        <div class="row">
            <!-- Product Images -->
            <div class="col-lg-6">
                <div class="product-images">
                    <div class="main-image">
                        <img src="<?php echo htmlspecialchars($main_image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-fluid" id="mainProductImage">
                    </div>
                    <?php if (count($gallery) > 1): ?>
                    <div class="thumbnail-images">
                        <?php foreach ($gallery as $index => $image): ?>
                        <a href="#" data-image="<?php echo htmlspecialchars($image); ?>" class="thumbnail-link">
                            <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?> - Image <?php echo $index + 1; ?>">
                        </a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="col-lg-6">
                <div class="product-info">
                    <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                    
                    <?php if (!empty($product['price'])): ?>
                    <div class="price">
                        Starting from LKR <?php echo number_format($product['price'], 2); ?>
                        <?php if (!empty($product['price_label'])): ?>
                            <?php echo htmlspecialchars($product['price_label']); ?>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($product['short_description'])): ?>
                    <div class="short-description">
                        <p><?php echo nl2br(htmlspecialchars($product['short_description'])); ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($specifications) && is_array($specifications)): ?>
                    <div class="product-meta">
                        <?php foreach ($specifications as $spec): ?>
                            <?php if (isset($spec['key']) && isset($spec['value'])): ?>
                            <div class="meta-item">
                                <span class="label"><?php echo htmlspecialchars($spec['key']); ?>:</span>
                                <span class="value"><?php echo htmlspecialchars($spec['value']); ?></span>
                            </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="product-actions">
                        <a href="tel:<?php echo SITE_PHONE; ?>" class="btn btn-secondary">
                            <i class="fas fa-phone-alt"></i> Call Now
                        </a>
                        <a href="contact.php" class="btn btn-quote">Get a Quote</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product Description -->
        <?php if (!empty($product['description']) || !empty($specifications)): ?>
        <div class="product-tabs section-padding-top">
            <div class="tab-content" id="productTabsContent">
                <?php if (!empty($product['description'])): ?>
                <div class="tab-pane fade show active" id="description" role="tabpanel">
                    <h3>Product Description</h3>
                    <div class="description-content">
                        <?php 
                        // Split description and features
                        $desc_parts = explode('Key Features:', $product['description']);
                        $main_description = trim($desc_parts[0]);
                        $features_text = isset($desc_parts[1]) ? trim($desc_parts[1]) : '';
                        
                        // Output main description paragraphs
                        echo nl2br(htmlspecialchars($main_description));
                        
                        // Output features if they exist
                        if (!empty($features_text)) {
                            echo '<h4>Key Features</h4>';
                            echo '<ul>';
                            $features = array_filter(array_map('trim', explode("\n", $features_text)));
                            foreach ($features as $feature) {
                                if (!empty($feature)) {
                                    // Remove leading dash or bullet if present
                                    $feature = preg_replace('/^[-•*]\s*/', '', $feature);
                                    echo '<li>' . htmlspecialchars($feature) . '</li>';
                                }
                            }
                            echo '</ul>';
                        }
                        ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($specifications) && is_array($specifications) && count($specifications) > 0): ?>
                <div class="tab-pane fade" id="specs" role="tabpanel">
                    <h3>Technical Specifications</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <?php foreach ($specifications as $spec): ?>
                                    <?php if (isset($spec['key']) && isset($spec['value'])): ?>
                                    <tr>
                                        <th><?php echo htmlspecialchars($spec['key']); ?></th>
                                        <td><?php echo htmlspecialchars($spec['value']); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Sub Products -->
        <?php if (count($sub_products) > 0): ?>
        <div class="sub-products section-padding-top">
            <div class="section-header">
                <h2>Product Variants</h2>
                <span class="section-divider"></span>
            </div>
            <div class="variants-wrapper">
                <?php foreach ($sub_products as $sub_product): 
                    $sub_gallery_raw = !empty($sub_product['gallery']) ? json_decode($sub_product['gallery'], true) : [];
                    $sub_image = !empty($sub_gallery_raw) && isset($sub_gallery_raw[0]) ? PRODUCT_IMAGE_DIR . $sub_gallery_raw[0] : 'assets/images/products/default.jpg';
                    $sub_specs = !empty($sub_product['specifications']) ? json_decode($sub_product['specifications'], true) : [];
                ?>
                <div class="variant-card">
                    <div class="variant-image">
                        <img src="<?php echo htmlspecialchars($sub_image); ?>" alt="<?php echo htmlspecialchars($sub_product['name']); ?>">
                    </div>
                    <div class="variant-info">
                        <div>
                            <h4><?php echo htmlspecialchars($sub_product['name']); ?></h4>
                            <?php if (!empty($sub_product['price'])): ?>
                                <div class="variant-price">
                                    LKR <?php echo number_format($sub_product['price'], 2); ?>
                                    <?php if (!empty($sub_product['price_label'])): ?>
                                        <?php echo htmlspecialchars($sub_product['price_label']); ?>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($sub_product['short_description'])): ?>
                                <p class="variant-desc"><?php echo htmlspecialchars($sub_product['short_description']); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($sub_specs) && is_array($sub_specs)): ?>
                            <ul class="variant-specs">
                                <?php foreach (array_slice($sub_specs, 0, 4) as $spec): ?>
                                    <?php if (isset($spec['key']) && isset($spec['value'])): ?>
                                        <li><strong><?php echo htmlspecialchars($spec['key']); ?>:</strong> <?php echo htmlspecialchars($spec['value']); ?></li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                    <div class="variant-actions">
                        <a href="product.php?slug=<?php echo urlencode($sub_product['slug']); ?>" class="btn btn-secondary btn-sm">View Details</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Related Products -->
        <?php if (count($related_products) > 0): ?>
        <div class="related-products section-padding-top">
            <div class="section-header">
                <h2>Related Products</h2>
                <span class="section-divider"></span>
            </div>
            <div class="products-wrapper">
                <?php foreach ($related_products as $related): 
                    $related_gallery_raw = !empty($related['gallery']) ? json_decode($related['gallery'], true) : [];
                    $related_image = !empty($related_gallery_raw) && isset($related_gallery_raw[0]) ? PRODUCT_IMAGE_DIR . $related_gallery_raw[0] : 'assets/images/products/default.jpg';
                ?>
                <div class="product-card">
                    <div class="product-image">
                        <a href="product.php?slug=<?php echo urlencode($related['slug']); ?>">
                            <img src="<?php echo htmlspecialchars($related_image); ?>" alt="<?php echo htmlspecialchars($related['name']); ?>">
                            <div class="image-overlay"></div>
                        </a>
                    </div>
                    <div class="product-content">
                        <h3><?php echo htmlspecialchars($related['name']); ?></h3>
                        <?php if (!empty($related['short_description'])): ?>
                            <p class="product-excerpt"><?php echo htmlspecialchars(substr($related['short_description'], 0, 100)) . '...'; ?></p>
                        <?php endif; ?>
                        <?php if (!empty($related['price'])): ?>
                            <div class="price">
                                LKR <?php echo number_format($related['price'], 2); ?>
                                <?php if (!empty($related['price_label'])): ?>
                                    <span style="font-size: 13px; font-weight: 400; color: #666;"> <?php echo htmlspecialchars($related['price_label']); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <a href="product.php?slug=<?php echo urlencode($related['slug']); ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
// Image gallery thumbnail click
document.addEventListener('DOMContentLoaded', function() {
    const thumbnails = document.querySelectorAll('.thumbnail-link');
    const mainImage = document.getElementById('mainProductImage');
    
    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', function(e) {
            e.preventDefault();
            const newImage = this.getAttribute('data-image');
            mainImage.src = newImage;
            
            // Update active thumbnail
            thumbnails.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
