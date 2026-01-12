<?php

require_once '../includes/config.php';
require_once 'includes/auth_check.php';

$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add' || $_POST['action'] == 'edit') {
            $category_id = (int)$_POST['category_id'];
            $parent_id = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
            $name = sanitize_input($_POST['name']);
            $slug = generate_slug($_POST['slug'] ?: $name);
            $short_description = sanitize_input($_POST['short_description']);
            $description = $_POST['description']; // Allow HTML
            $features = $_POST['features'];
            $price = !empty($_POST['price']) ? (float)$_POST['price'] : null;
            $price_label = !empty($_POST['price_label']) ? sanitize_input($_POST['price_label']) : null;
            $is_featured = isset($_POST['is_featured']) ? 1 : 0;
            $display_order = (int)$_POST['display_order'];
            $status = $_POST['status'];
            
            // Handle specifications
            $specifications = [];
            if (!empty($_POST['spec_key']) && is_array($_POST['spec_key'])) {
                foreach ($_POST['spec_key'] as $index => $key) {
                    if (!empty($key) && !empty($_POST['spec_value'][$index])) {
                        $specifications[$key] = $_POST['spec_value'][$index];
                    }
                }
            }
            $specifications_json = json_encode($specifications);
            
            // Handle main image upload
            $image = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $upload_dir = '../' . PRODUCT_IMAGE_DIR;
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                
                if (in_array($file_ext, $allowed_exts)) {
                    $image = uniqid() . '.' . $file_ext;
                    move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image);
                }
            }
            
            // Handle gallery images
            $gallery = [];
            if (!empty($_FILES['gallery']['name'][0])) {
                $upload_dir = '../' . PRODUCT_IMAGE_DIR;
                foreach ($_FILES['gallery']['tmp_name'] as $key => $tmp_name) {
                    if ($_FILES['gallery']['error'][$key] == 0) {
                        $file_ext = strtolower(pathinfo($_FILES['gallery']['name'][$key], PATHINFO_EXTENSION));
                        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                        
                        if (in_array($file_ext, $allowed_exts)) {
                            $gallery_image = uniqid() . '.' . $file_ext;
                            move_uploaded_file($tmp_name, $upload_dir . $gallery_image);
                            $gallery[] = $gallery_image;
                        }
                    }
                }
            }
            
            // If updating and no new gallery uploaded, preserve existing gallery
            $update_gallery = false;
            if (!empty($gallery)) {
                $gallery_json = json_encode($gallery);
                $update_gallery = true;
            }
            
            if ($_POST['action'] == 'add') {
                $gallery_json = !empty($gallery) ? json_encode($gallery) : json_encode([]);
                $sql = "INSERT INTO products (category_id, parent_id, name, slug, description, short_description, image, gallery, specifications, features, price, price_label, is_featured, display_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$category_id, $parent_id, $name, $slug, $description, $short_description, $image, $gallery_json, $specifications_json, $features, $price, $price_label, $is_featured, $display_order, $status]);
                $message = 'Product added successfully!';
            } else {
                $id = (int)$_POST['id'];
                if ($image && $update_gallery) {
                    $sql = "UPDATE products SET category_id=?, parent_id=?, name=?, slug=?, description=?, short_description=?, image=?, gallery=?, specifications=?, features=?, price=?, price_label=?, is_featured=?, display_order=?, status=? WHERE id=?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$category_id, $parent_id, $name, $slug, $description, $short_description, $image, $gallery_json, $specifications_json, $features, $price, $price_label, $is_featured, $display_order, $status, $id]);
                } elseif ($image) {
                    $sql = "UPDATE products SET category_id=?, parent_id=?, name=?, slug=?, description=?, short_description=?, image=?, specifications=?, features=?, price=?, price_label=?, is_featured=?, display_order=?, status=? WHERE id=?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$category_id, $parent_id, $name, $slug, $description, $short_description, $image, $specifications_json, $features, $price, $price_label, $is_featured, $display_order, $status, $id]);
                } elseif ($update_gallery) {
                    $sql = "UPDATE products SET category_id=?, parent_id=?, name=?, slug=?, description=?, short_description=?, gallery=?, specifications=?, features=?, price=?, price_label=?, is_featured=?, display_order=?, status=? WHERE id=?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$category_id, $parent_id, $name, $slug, $description, $short_description, $gallery_json, $specifications_json, $features, $price, $price_label, $is_featured, $display_order, $status, $id]);
                } else {
                    $sql = "UPDATE products SET category_id=?, parent_id=?, name=?, slug=?, description=?, short_description=?, specifications=?, features=?, price=?, price_label=?, is_featured=?, display_order=?, status=? WHERE id=?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$category_id, $parent_id, $name, $slug, $description, $short_description, $specifications_json, $features, $price, $price_label, $is_featured, $display_order, $status, $id]);
                }
                $message = 'Product updated successfully!';
            }
        } elseif ($_POST['action'] == 'delete') {
            $id = (int)$_POST['id'];
            $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
            $stmt->execute([$id]);
            $message = 'Product deleted successfully!';
        }
    }
}

// Get all categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

// Get all main products (for parent selection)
$main_products = $pdo->query("SELECT id, name, category_id FROM products WHERE parent_id IS NULL ORDER BY name ASC")->fetchAll();

// Get filter parameters
$filter_category = isset($_GET['category']) ? (int)$_GET['category'] : null;
$filter_status = isset($_GET['status']) ? $_GET['status'] : null;

// Build query
$sql = "SELECT p.*, c.name as category_name, 
        pp.name as parent_name,
        (SELECT COUNT(*) FROM products WHERE parent_id = p.id) as sub_product_count
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        LEFT JOIN products pp ON p.parent_id = pp.id
        WHERE 1=1";

$params = [];

if ($filter_category) {
    $sql .= " AND p.category_id = ?";
    $params[] = $filter_category;
}

if ($filter_status) {
    $sql .= " AND p.status = ?";
    $params[] = $filter_status;
}

$sql .= " ORDER BY p.display_order ASC, p.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get product for editing
$edit_product = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit_product = $stmt->fetch();
    if ($edit_product) {
        $edit_product['specifications'] = !empty($edit_product['specifications']) ? json_decode($edit_product['specifications'], true) : [];
        $edit_product['gallery'] = !empty($edit_product['gallery']) ? json_decode($edit_product['gallery'], true) : [];
    }
}

$page_title = "Products";
include 'includes/header.php';
?>

<div class="page-header">
    <h1><?php echo $edit_product ? 'Edit Product' : 'Products'; ?></h1>
    <?php if (!$edit_product): ?>
        <a href="products.php?action=add" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Product
        </a>
    <?php endif; ?>
</div>

<?php if ($message): ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<?php if (isset($_GET['action']) && $_GET['action'] == 'add' || $edit_product): ?>
<div class="form-card">
    <h2><?php echo $edit_product ? 'Edit Product' : 'Add New Product'; ?></h2>
    <form method="POST" enctype="multipart/form-data" id="productForm">
        <input type="hidden" name="action" value="<?php echo $edit_product ? 'edit' : 'add'; ?>">
        <?php if ($edit_product): ?>
            <input type="hidden" name="id" value="<?php echo $edit_product['id']; ?>">
        <?php endif; ?>
        
        <div class="form-row">
            <div class="form-group">
                <label>Category *</label>
                <select name="category_id" required id="categorySelect" onchange="updateParentProducts()">
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($edit_product && $edit_product['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo $cat['name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Parent Product (Optional - for sub-products)</label>
                <select name="parent_id" id="parentSelect">
                    <option value="">None (Main Product)</option>
                    <?php foreach ($main_products as $prod): ?>
                        <option value="<?php echo $prod['id']; ?>" data-category="<?php echo $prod['category_id']; ?>" <?php echo ($edit_product && $edit_product['parent_id'] == $prod['id']) ? 'selected' : ''; ?>>
                            <?php echo $prod['name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Product Name *</label>
                <input type="text" name="name" required minlength="3" maxlength="255" value="<?php echo $edit_product ? $edit_product['name'] : ''; ?>" class="form-control">
                <small class="form-text">3-255 characters required</small>
            </div>
            
            <div class="form-group">
                <label>Slug (URL-friendly name)</label>
                <input type="text" name="slug" pattern="[a-z0-9-]+" value="<?php echo $edit_product ? $edit_product['slug'] : ''; ?>" placeholder="Leave empty to auto-generate" class="form-control">
                <small class="form-text">Only lowercase letters, numbers, and hyphens</small>
            </div>
        </div>
        
        <div class="form-group">
            <label>Short Description</label>
            <input type="text" name="short_description" maxlength="500" value="<?php echo $edit_product ? $edit_product['short_description'] : ''; ?>" class="form-control">
            <small class="form-text">Maximum 500 characters</small>
        </div>
        
        <div class="form-group">
            <label>Full Description</label>
            <textarea name="description" rows="6"><?php echo $edit_product ? $edit_product['description'] : ''; ?></textarea>
        </div>
        
        <div class="form-group">
            <label>Features (One per line)</label>
            <textarea name="features" rows="5" placeholder="Enter features, one per line"><?php echo $edit_product ? $edit_product['features'] : ''; ?></textarea>
        </div>
        
        <div class="form-group">
            <label>Specifications</label>
            <div id="specificationsContainer">
                <?php if ($edit_product && !empty($edit_product['specifications'])): ?>
                    <?php 
                    $specs = is_string($edit_product['specifications']) 
                        ? json_decode($edit_product['specifications'], true) 
                        : $edit_product['specifications'];
                    if (is_array($specs)):
                        foreach ($specs as $spec):
                            if (isset($spec['key']) && isset($spec['value'])):
                    ?>
                        <div class="spec-row">
                            <input type="text" name="spec_key[]" placeholder="Specification Name" value="<?php echo htmlspecialchars($spec['key']); ?>">
                            <input type="text" name="spec_value[]" placeholder="Value" value="<?php echo htmlspecialchars($spec['value']); ?>">
                            <button type="button" class="btn-remove" onclick="removeSpec(this)">×</button>
                        </div>
                    <?php 
                            endif;
                        endforeach;
                    endif;
                    ?>
                <?php else: ?>
                    <div class="spec-row">
                        <input type="text" name="spec_key[]" placeholder="Specification Name">
                        <input type="text" name="spec_value[]" placeholder="Value">
                        <button type="button" class="btn-remove" onclick="removeSpec(this)">×</button>
                    </div>
                <?php endif; ?>
            </div>
            <button type="button" class="btn btn-secondary btn-sm" onclick="addSpecification()">+ Add Specification</button>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Main Product Image (for product details)</label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" class="form-control">
                <small class="form-text">Main product display image. Recommended: 1200x800px or 3:2 ratio (Max 5MB)</small>
                <?php if ($edit_product && $edit_product['image']): ?>
                    <img src="../<?php echo PRODUCT_IMAGE_DIR . $edit_product['image']; ?>" alt="Current image" class="preview-image">
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Gallery Images (Multiple)</label>
                <input type="file" name="gallery[]" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" multiple class="form-control">
                <small class="form-text">Additional product images. Recommended: 800x520px (Max 5MB each)</small>
                <?php if ($edit_product && !empty($edit_product['gallery'])): ?>
                    <div class="gallery-preview">
                        <?php foreach ($edit_product['gallery'] as $img): ?>
                            <img src="../<?php echo PRODUCT_IMAGE_DIR . $img; ?>" alt="Gallery image">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Price (LKR)</label>
                <input type="number" step="0.01" min="0" name="price" value="<?php echo $edit_product ? $edit_product['price'] : ''; ?>" placeholder="Leave empty for quote-only" class="form-control">
                <small class="form-text">Leave empty for quote-only products</small>
            </div>
            
            <div class="form-group">
                <label>Price Label</label>
                <input type="text" name="price_label" maxlength="100" value="<?php echo $edit_product && $edit_product['price_label'] ? htmlspecialchars($edit_product['price_label']) : ''; ?>" placeholder="e.g., per unit, per sqft, per meter" class="form-control">
                <small class="form-text">e.g., per unit, per sqft, per meter</small>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Display Order</label>
                <input type="number" name="display_order" min="0" value="<?php echo $edit_product ? $edit_product['display_order'] : '0'; ?>" class="form-control">
                <small class="form-text">Lower numbers appear first</small>
            </div>
            
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="active" <?php echo ($edit_product && $edit_product['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo ($edit_product && $edit_product['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="is_featured" value="1" <?php echo ($edit_product && $edit_product['is_featured']) ? 'checked' : ''; ?>>
                Feature this product on homepage
            </label>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <?php echo $edit_product ? 'Update Product' : 'Add Product'; ?>
            </button>
            <a href="products.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
<?php else: ?>

<div class="filter-bar">
    <form method="GET" class="filter-form">
        <select name="category" onchange="this.form.submit()">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo $filter_category == $cat['id'] ? 'selected' : ''; ?>>
                    <?php echo $cat['name']; ?>
                </option>
            <?php endforeach; ?>
        </select>
        
        <select name="status" onchange="this.form.submit()">
            <option value="">All Status</option>
            <option value="active" <?php echo $filter_status == 'active' ? 'selected' : ''; ?>>Active</option>
            <option value="inactive" <?php echo $filter_status == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
        </select>
        
        <?php if ($filter_category || $filter_status): ?>
            <a href="products.php" class="btn btn-secondary btn-sm">Clear Filters</a>
        <?php endif; ?>
    </form>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Type</th>
                <th>Status</th>
                <th>Order</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td>
                        <?php if ($product['image']): ?>
                            <img src="../<?php echo PRODUCT_IMAGE_DIR . $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="table-thumb">
                        <?php else: ?>
                            <div class="no-image">No Image</div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?php echo $product['name']; ?></strong>
                        <?php if ($product['sub_product_count'] > 0): ?>
                            <br><small><?php echo $product['sub_product_count']; ?> sub-products</small>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $product['category_name']; ?></td>
                    <td>
                        <?php if ($product['price']): ?>
                            <strong>LKR <?php echo number_format($product['price'], 2); ?></strong>
                            <?php if ($product['price_label']): ?>
                                <br><small style="color: #666;"><?php echo htmlspecialchars($product['price_label']); ?></small>
                            <?php endif; ?>
                        <?php else: ?>
                            <span style="color: #999; font-style: italic;">Quote only</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($product['parent_id']): ?>
                            <span class="badge badge-secondary">Variant</span>
                            <?php if ($product['parent_name']): ?>
                                <small style="color: #666;"> of <?php echo htmlspecialchars($product['parent_name']); ?></small>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="badge badge-primary">Main Product</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="badge badge-<?php echo $product['status'] == 'active' ? 'success' : 'danger'; ?>">
                            <?php echo ucfirst($product['status']); ?>
                        </span>
                    </td>
                    <td><?php echo $product['display_order']; ?></td>
                    <td>
                        <div class="actions">
                            <a href="products.php?edit=<?php echo $product['id']; ?>" class="btn-icon btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                <button type="submit" class="btn-icon btn-delete" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php endif; ?>

<script>
// Form validation
const productForm = document.getElementById('productForm');
if (productForm) {
    productForm.addEventListener('submit', function(e) {
        let isValid = true;
        let errorMessages = [];
        
        // Validate product name
        const name = productForm.querySelector('[name="name"]');
        if (name && name.value.trim().length < 3) {
            isValid = false;
            errorMessages.push('Product name must be at least 3 characters');
            name.classList.add('error');
        }
        
        // Validate category
        const category = productForm.querySelector('[name="category_id"]');
        if (category && !category.value) {
            isValid = false;
            errorMessages.push('Please select a category');
            category.classList.add('error');
        }
        
        // Validate slug pattern if provided
        const slug = productForm.querySelector('[name="slug"]');
        if (slug && slug.value && !/^[a-z0-9-]+$/.test(slug.value)) {
            isValid = false;
            errorMessages.push('Slug can only contain lowercase letters, numbers, and hyphens');
            slug.classList.add('error');
        }
        
        // Validate file uploads
        const imageInput = productForm.querySelector('[name="image"]');
        if (imageInput && imageInput.files.length > 0) {
            const file = imageInput.files[0];
            const maxSize = 5 * 1024 * 1024; // 5MB
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            
            if (file.size > maxSize) {
                isValid = false;
                errorMessages.push('Image file size must be less than 5MB');
                imageInput.classList.add('error');
            }
            if (!allowedTypes.includes(file.type)) {
                isValid = false;
                errorMessages.push('Image must be JPG, PNG, GIF, or WEBP format');
                imageInput.classList.add('error');
            }
        }
        
        // Validate gallery images
        const galleryInput = productForm.querySelector('[name="gallery[]"]');
        if (galleryInput && galleryInput.files.length > 0) {
            const maxSize = 5 * 1024 * 1024;
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            
            Array.from(galleryInput.files).forEach((file, index) => {
                if (file.size > maxSize) {
                    isValid = false;
                    errorMessages.push(`Gallery image ${index + 1} is too large (max 5MB)`);
                    galleryInput.classList.add('error');
                }
                if (!allowedTypes.includes(file.type)) {
                    isValid = false;
                    errorMessages.push(`Gallery image ${index + 1} must be JPG, PNG, GIF, or WEBP`);
                    galleryInput.classList.add('error');
                }
            });
        }
        
        // Validate price if price label is provided
        const price = productForm.querySelector('[name="price"]');
        const priceLabel = productForm.querySelector('[name="price_label"]');
        if (priceLabel && priceLabel.value && (!price || !price.value)) {
            isValid = false;
            errorMessages.push('Price is required when price label is provided');
            if (price) price.classList.add('error');
        }
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fix the following errors:\n\n' + errorMessages.join('\n'));
            return false;
        }
    });
    
    // Remove error class on input
    productForm.querySelectorAll('input, select, textarea').forEach(field => {
        field.addEventListener('input', function() {
            this.classList.remove('error');
        });
    });
}

function addSpecification() {
    const container = document.getElementById('specificationsContainer');
    const newRow = document.createElement('div');
    newRow.className = 'spec-row';
    newRow.innerHTML = `
        <input type="text" name="spec_key[]" placeholder="Specification Name">
        <input type="text" name="spec_value[]" placeholder="Value">
        <button type="button" class="btn-remove" onclick="removeSpec(this)">×</button>
    `;
    container.appendChild(newRow);
}

function removeSpec(button) {
    button.parentElement.remove();
}

function updateParentProducts() {
    const categorySelect = document.getElementById('categorySelect');
    const parentSelect = document.getElementById('parentSelect');
    const selectedCategory = categorySelect.value;
    
    // Show/hide parent products based on selected category
    Array.from(parentSelect.options).forEach(option => {
        if (option.value === '') {
            option.style.display = 'block';
        } else {
            const productCategory = option.getAttribute('data-category');
            option.style.display = productCategory === selectedCategory ? 'block' : 'none';
        }
    });
    
    // Reset parent selection if current selection is not visible
    const currentSelection = parentSelect.options[parentSelect.selectedIndex];
    if (currentSelection && currentSelection.style.display === 'none') {
        parentSelect.value = '';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateParentProducts();
});
</script>

<?php include 'includes/footer.php'; ?>