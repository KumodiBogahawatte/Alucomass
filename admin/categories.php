<?php

require_once '../includes/config.php';
require_once 'includes/auth_check.php';

$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add' || $_POST['action'] == 'edit') {
            $name = sanitize_input($_POST['name']);
            $slug = generate_slug($_POST['slug'] ?: $name);
            $description = sanitize_input($_POST['description']);
            $display_order = (int)$_POST['display_order'];
            
            // Handle image upload
            $image = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $upload_dir = '../' . CATEGORY_IMAGE_DIR;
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
            
            if ($_POST['action'] == 'add') {
                $sql = "INSERT INTO categories (name, slug, description, image, display_order) VALUES (?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$name, $slug, $description, $image, $display_order]);
                $message = 'Category added successfully!';
            } else {
                $id = (int)$_POST['id'];
                if ($image) {
                    $sql = "UPDATE categories SET name=?, slug=?, description=?, image=?, display_order=? WHERE id=?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$name, $slug, $description, $image, $display_order, $id]);
                } else {
                    $sql = "UPDATE categories SET name=?, slug=?, description=?, display_order=? WHERE id=?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$name, $slug, $description, $display_order, $id]);
                }
                $message = 'Category updated successfully!';
            }
        } elseif ($_POST['action'] == 'delete') {
            $id = (int)$_POST['id'];
            $stmt = $pdo->prepare("DELETE FROM categories WHERE id=?");
            $stmt->execute([$id]);
            $message = 'Category deleted successfully!';
        }
    }
}

// Get all categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY display_order ASC")->fetchAll();

// Get category for editing
$edit_category = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit_category = $stmt->fetch();
}

$page_title = "Categories";
include 'includes/header.php';
?>

<div class="page-header">
    <h1><?php echo $edit_category ? 'Edit Category' : 'Categories'; ?></h1>
    <?php if (!$edit_category): ?>
        <button class="btn btn-primary" onclick="toggleForm()">
            <i class="fas fa-plus"></i> Add New Category
        </button>
    <?php endif; ?>
</div>

<?php if ($message): ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="category-form-container" id="categoryForm" style="display: <?php echo $edit_category ? 'block' : 'none'; ?>">
    <div class="form-card">
        <h2><?php echo $edit_category ? 'Edit Category' : 'Add New Category'; ?></h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo $edit_category ? 'edit' : 'add'; ?>">
            <?php if ($edit_category): ?>
                <input type="hidden" name="id" value="<?php echo $edit_category['id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label>Category Name *</label>
                <input type="text" name="name" required minlength="3" maxlength="255" value="<?php echo $edit_category ? $edit_category['name'] : ''; ?>" class="form-control">
                <small class="form-text">3-255 characters required</small>
            </div>
            
            <div class="form-group">
                <label>Slug (URL-friendly name)</label>
                <input type="text" name="slug" pattern="[a-z0-9-]+" value="<?php echo $edit_category ? $edit_category['slug'] : ''; ?>" placeholder="Leave empty to auto-generate" class="form-control">
                <small class="form-text">Only lowercase letters, numbers, and hyphens</small>
            </div>
            
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="4" maxlength="1000" class="form-control"><?php echo $edit_category ? $edit_category['description'] : ''; ?></textarea>
                <small class="form-text">Maximum 1000 characters</small>
            </div>
            
            <div class="form-group">
                <label>Category Image (for cards/thumbnails)</label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" class="form-control">
                <small class="form-text">Used for category cards. Recommended: 800x600px or 4:3 ratio (Max 5MB)</small>
                <?php if ($edit_category && $edit_category['image']): ?>
                    <img src="../<?php echo CATEGORY_IMAGE_DIR . $edit_category['image']; ?>" alt="Current image" style="max-width: 200px; margin-top: 10px;">
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Display Order</label>
                <input type="number" name="display_order" min="0" value="<?php echo $edit_category ? $edit_category['display_order'] : '0'; ?>" class="form-control">
                <small class="form-text">Lower numbers appear first</small>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?php echo $edit_category ? 'Update Category' : 'Add Category'; ?>
                </button>
                <?php if ($edit_category): ?>
                    <a href="categories.php" class="btn btn-secondary">Cancel</a>
                <?php else: ?>
                    <button type="button" class="btn btn-secondary" onclick="toggleForm()">Cancel</button>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Products</th>
                <th>Order</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category): 
                $product_count = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
                $product_count->execute([$category['id']]);
                $count = $product_count->fetchColumn();
            ?>
                <tr>
                    <td>
                        <?php if ($category['image']): ?>
                            <img src="../<?php echo CATEGORY_IMAGE_DIR . $category['image']; ?>" alt="<?php echo $category['name']; ?>" class="table-thumb">
                        <?php else: ?>
                            <div class="no-image">No Image</div>
                        <?php endif; ?>
                    </td>
                    <td><strong><?php echo $category['name']; ?></strong></td>
                    <td><?php echo $category['slug']; ?></td>
                    <td><?php echo $count; ?> products</td>
                    <td><?php echo $category['display_order']; ?></td>
                    <td class="actions">
                        <a href="categories.php?edit=<?php echo $category['id']; ?>" class="btn-icon btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this category?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                            <button type="submit" class="btn-icon btn-delete" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
function toggleForm() {
    const form = document.getElementById('categoryForm');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}

// Form validation
const categoryForm = document.querySelector('form[method="POST"]');
if (categoryForm) {
    categoryForm.addEventListener('submit', function(e) {
        let isValid = true;
        let errorMessages = [];
        
        // Validate category name
        const name = categoryForm.querySelector('[name="name"]');
        if (name && name.value.trim().length < 3) {
            isValid = false;
            errorMessages.push('Category name must be at least 3 characters');
            name.classList.add('error');
        }
        
        // Validate slug pattern if provided
        const slug = categoryForm.querySelector('[name="slug"]');
        if (slug && slug.value && !/^[a-z0-9-]+$/.test(slug.value)) {
            isValid = false;
            errorMessages.push('Slug can only contain lowercase letters, numbers, and hyphens');
            slug.classList.add('error');
        }
        
        // Validate file upload
        const imageInput = categoryForm.querySelector('[name="image"]');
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
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fix the following errors:\\n\\n' + errorMessages.join('\\n'));
            return false;
        }
    });
    
    // Remove error class on input
    categoryForm.querySelectorAll('input, select, textarea').forEach(field => {
        field.addEventListener('input', function() {
            this.classList.remove('error');
        });
    });
}
</script>

<?php include 'includes/footer.php'; ?>