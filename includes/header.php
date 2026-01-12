<?php
// config.php should define SITE_NAME, SITE_PHONE, SITE_EMAIL etc.
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | ' : ''; ?><?php echo SITE_NAME; ?></title>
    <meta name="description" content="Leading aluminum fabricators in Sri Lanka specializing in composite panels, pantry cupboards, and wall cladding solutions.">

    <!-- Favicon -->
    <link rel="icon" href="favicon.png" type="image/png">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="assets/css/about.css">
    <link rel="stylesheet" href="assets/css/contact.css">
    <link rel="stylesheet" href="assets/css/gallery.css">
    <link rel="stylesheet" href="assets/css/product.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css (already included, but ensuring correct position) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Lightbox CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css">
</head>

<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="contact-info">
                <span>
                    <i class="fas fa-phone-alt"></i>
                    <a href="tel:<?php echo str_replace([' ', '-', '(', ')'], '', SITE_PHONE); ?>">
                        <?php echo SITE_PHONE; ?>
                    </a>
                </span>
                <span>
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:<?php echo SITE_EMAIL; ?>">
                        <?php echo SITE_EMAIL; ?>
                    </a>
                </span>
            </div>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="main-header">
        <div class="container">
            <div class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </div>
            
            <div class="logo">
                <a href="index.php">
                    <!-- If you have a logo image -->
                    <img src="assets/images/logo.png" alt="Alucomass Logo">
                    <!-- <span>AlucoMass</span> -->
                </a>
            </div>

            <nav class="main-nav">
                <ul>
                    <li><a href="index.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">Home</a></li>

                    <li><a href="about.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'about.php') ? 'active' : ''; ?>">About Us</a></li>

                    <li class="dropdown">
                        <a href="#" class="<?php echo in_array(basename($_SERVER['PHP_SELF']), ['category.php', 'product.php']) ? 'active' : ''; ?>">
                            Products
                            <!-- <i class="fas fa-chevron-down"></i> -->
                        </a>
                        <ul class="dropdown-menu">
                            <?php
                            // Fetch active categories from database
                            try {
                                $stmt = $pdo->prepare("SELECT name, slug FROM categories ORDER BY display_order ASC, name ASC");
                                $stmt->execute();
                                $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                
                                if (count($categories) > 0) {
                                    foreach ($categories as $cat) {
                                        $is_active = (isset($_GET['slug']) && $_GET['slug'] == $cat['slug']) ? 'active' : '';
                                        echo '<li><a href="category.php?slug=' . urlencode($cat['slug']) . '" class="' . $is_active . '">' . htmlspecialchars($cat['name']) . '</a></li>';
                                    }
                                } else {
                                    echo '<li><a href="#">No categories available</a></li>';
                                }
                            } catch (PDOException $e) {
                                // Fallback to static links if database is not set up
                                echo '<li><a href="category.php?slug=aluminum-fabrications">Aluminum Fabrications</a></li>';
                                echo '<li><a href="category.php?slug=alucoframes-manufacturing-gi-gl-channels">AlucoFrames Manufacturing GI/GL Channels</a></li>';
                                echo '<li><a href="category.php?slug=alucosupplies">AlucoSupplies</a></li>';
                            }
                            ?>
                        </ul>
                    </li>

                    <li><a href="gallery.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'gallery.php') ? 'active' : ''; ?>">Gallery</a></li>

                    <li><a href="contact.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'active' : ''; ?>">Contact</a></li>
                </ul>
            </nav>
            
            <div class="header-icon-placeholder"></div>
        </div>
    </header>