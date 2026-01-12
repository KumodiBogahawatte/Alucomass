<!-- Footer -->
<footer class="main-footer">
    <div class="footer-top">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-widget about-widget">
                    <div class="footer-logo">
                        <a href="index.php">
                            <img src="assets/images/logo-white.png" alt="Alucomass Logo">
                            <!-- <span>Alucomass</span> -->
                        </a>
                    </div>
                    <p>Leading aluminum fabricators in Sri Lanka specializing in composite panels, pantry cupboards, and wall cladding solutions.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div class="footer-widget links-widget">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="products/composite-panels.php">Products</a></li>
                        <li><a href="gallery.php">Gallery</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-widget products-widget">
                    <h3>Our Products</h3>
                    <ul>
                        <?php
                        try {
                            $stmt = $pdo->prepare("SELECT name, slug FROM categories ORDER BY display_order ASC, name ASC");
                            $stmt->execute();
                            $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            if (count($categories) > 0) {
                                foreach ($categories as $cat) {
                                    echo '<li><a href="/Alucomass/category.php?slug=' . urlencode($cat['slug']) . '">' . htmlspecialchars($cat['name']) . '</a></li>';
                                }
                            } else {
                                echo '<li><a href="#">No categories available</a></li>';
                            }
                        } catch (PDOException $e) {
                            // Fallback to static links if database is not set up
                            echo '<li><a href="/Alucomass/category.php?slug=aluminum-fabrications">Aluminum Fabrications</a></li>';
                            echo '<li><a href="/Alucomass/category.php?slug=alucosupplies">AlucoSupplies</a></li>';
                        }
                        ?>
                    </ul>
                </div>

                <div class="footer-widget contact-widget">
                    <h3>Contact Us</h3>
                    <ul class="footer-contact-info">
                        <li>
                            <i class="fas fa-map-marker-alt"></i><span style="margin-right:8px"></span>
                            <a href="https://maps.app.goo.gl/BVwktDEBFdWN15JYA" target="_blank" rel="noopener noreferrer">
                                <span><?php echo SITE_ADDRESS; ?></span>
                            </a>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i><span style="margin-right:8px"></span>
                            <a href="tel:<?php echo str_replace([' ', '-', '(', ')'], '', SITE_PHONE); ?>">
                                <span><?php echo SITE_PHONE; ?></span>
                            </a>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i><span style="margin-right:8px"></span>
                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?php echo SITE_EMAIL; ?>" target="_blank" rel="noopener noreferrer">
                                <span><?php echo SITE_EMAIL; ?></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-content">
                <p>&copy; <?php echo date('Y'); ?> Alucomass (Pvt) Ltd. All Rights Reserved.</p>
                <p>Designed & Developed by SLTDS</p>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top -->
<div class="back-to-top">
    <i class="fas fa-arrow-up"></i>
</div>

<!-- Load JavaScript efficiently -->
<script>
    // Function to load scripts dynamically
    function loadScript(src, async = true) {
        return new Promise(function(resolve, reject) {
            const script = document.createElement('script');
            script.src = src;
            script.async = async;
            script.onload = resolve;
            script.onerror = reject;
            document.body.appendChild(script);
        });
    }

    // Load critical JS first
    window.addEventListener('DOMContentLoaded', function() {
        // Load jQuery and other libraries
        Promise.all([
            loadScript('https://code.jquery.com/jquery-3.6.0.min.js'),
            loadScript('https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js'),
            loadScript('https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js'),
            loadScript('https://cdnjs.cloudflare.com/ajax/libs/parsley.js/2.9.2/parsley.min.js'),
            loadScript('https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js') // Add Isotope for filtering
        ]).then(function() {
            // Now load your main JS
            loadScript('assets/js/main.js');
            // Load gallery-specific JS if on gallery page
            <?php if (basename($_SERVER['PHP_SELF']) == 'gallery.php'): ?>
                loadScript('assets/js/gallery.js');
            <?php endif; ?>
        }).catch(function(error) {
            console.error('Script loading failed:', error);
        });
    });
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/parsley.js/2.9.2/parsley.min.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/about.js"></script>

<!-- Google Maps API (if you use it) -->
<!-- <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer></script> -->

</body>

</html>