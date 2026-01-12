<?php
$page_title = "Our Projects Gallery";
include 'includes/header.php';
?>

<!-- Gallery Page Content -->
<section class="page-header" style="background: linear-gradient(rgba(8, 8, 8, 0.61), rgba(0, 0, 0, 0.66)), url('assets/images/cta-bg2.jpg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1>Project Gallery</h1>
        <ul class="breadcrumb">
            <li><a href="index.php">Home</a></li>
            <li>Gallery</li>
        </ul>
    </div>
</section>

<section class="gallery-page section-padding">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="gallery-filter text-center">
                    <button class="active" data-filter="*">All Projects</button>
                    <button data-filter=".composite">Composite Panels</button>
                    <button data-filter=".cupboards">Pantry Cupboards</button>
                    <button data-filter=".cladding">Wall Cladding</button>
                    <button data-filter=".commercial">Commercial</button>
                    <button data-filter=".residential">Residential</button>
                </div>
            </div>
        </div>

        <div class="row gallery-grid">
            <div class="gallery-item composite commercial">
                <img src="assets/images/gallery/project1-thumb.jpg"
                    data-src="assets/images/gallery/project1-thumb.jpg"
                    alt="Commercial Building"
                    class="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Commercial Building</h4>
                        <p>Composite Panel Facade</p>
                    </div>
                </div>
                <a href="assets/images/gallery/project1.jpg" data-lightbox="gallery" data-title="Commercial Building Facade"></a>
            </div>

            <div class="gallery-item cupboards commercial">
                <img src="assets/images/gallery/project2-thumb.jpg"
                    data-src="assets/images/gallery/project2-thumb.jpg"
                    alt="Hotel Kitchen"
                    class="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Hotel Kitchen</h4>
                        <p>Custom Pantry Cupboards</p>
                    </div>
                </div>
                <a href="assets/images/gallery/project2.jpg" data-lightbox="gallery" data-title="Hotel Pantry Cupboards"></a>
            </div>

            <div class="gallery-item cladding residential">
                <img src="assets/images/gallery/project3-thumb.jpg"
                    data-src="assets/images/gallery/project3-thumb.jpg"
                    alt="Hotel Kitchen"
                    class="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Private Residence</h4>
                        <p>Wall Cladding Installation</p>
                    </div>
                </div>
                <a href="assets/images/gallery/project3.jpg" data-lightbox="gallery" data-title="Hotel Pantry Cupboards"></a>
            </div>

            <div class="gallery-item composite commercial">
                <img src="assets/images/gallery/project4-thumb.jpg"
                    data-src="assets/images/gallery/project4-thumb.jpg"
                    alt="Office Building Exterior"
                    class="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Corporate Office</h4>
                        <p>ACP Facade Design</p>
                    </div>
                </div>
                <a href="assets/images/gallery/project4.jpg" data-lightbox="gallery" data-title="Office Building Exterior"></a>
            </div>

            <div class="gallery-item cupboards commercial">
                <img src="assets/images/gallery/project5-thumb.jpg"
                    data-src="assets/images/gallery/project5-thumb.jpg"
                    alt="Restaurant Pantry"
                    class="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Restaurant Kitchen</h4>
                        <p>Hygienic Pantry Solution</p>
                    </div>
                </div>
                <a href="assets/images/gallery/project5.jpg" data-lightbox="gallery" data-title="Restaurant Pantry"></a>
            </div>

            <div class="gallery-item cladding commercial">
                <img src="assets/images/gallery/project6-thumb.jpg"
                    data-src="assets/images/gallery/project6-thumb.jpg"
                    alt="Shopping Mall Interior"
                    class="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Shopping Mall</h4>
                        <p>Decorative Wall Cladding</p>
                    </div>
                </div>
                <a href="assets/images/gallery/project6.jpg" data-lightbox="gallery" data-title="Shopping Mall Interior"></a>
            </div>

            <div class="gallery-item composite residential">
                <img src="assets/images/gallery/project7-thumb.jpg"
                    data-src="assets/images/gallery/project7-thumb.jpg"
                    alt="Villa Exterior"
                    class="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Luxury Villa</h4>
                        <p>Modern ACP Facade</p>
                    </div>
                </div>
                <a href="assets/images/gallery/project7.jpg" data-lightbox="gallery" data-title="Villa Exterior"></a>
            </div>

            <div class="gallery-item cupboards residential">
                <img src="assets/images/gallery/project8-thumb.jpg"
                    data-src="assets/images/gallery/project8-thumb.jpg"
                    alt="Home Kitchen"
                    class="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Residential Kitchen</h4>
                        <p>Custom Aluminum Cupboards</p>
                    </div>
                </div>
                <a href="assets/images/gallery/project8.jpg" data-lightbox="gallery" data-title="Home Kitchen"></a>
            </div>

            <div class="gallery-item cladding residential">
                <img src="assets/images/gallery/project9-thumb.jpg"
                    data-src="assets/images/gallery/project9-thumb.jpg"
                    alt="House Interior"
                    class="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <h4>Modern Home</h4>
                        <p>Decorative Wall Panels</p>
                    </div>
                </div>
                <a href="assets/images/gallery/project9.jpg" data-lightbox="gallery" data-title="House Interior"></a>
            </div>

        </div>
    </div>
</section>

<section class="gallery-cta-section" style="background: linear-gradient(rgba(8, 8, 8, 0.61), rgba(0, 0, 0, 0.66)), url('assets/images/cta-bg2.jpg'); background-size: cover; background-position: center;">
    <div class="container">
        <!-- Title Row -->
        <div class="row justify-content-center">
            <div class="col-md-12">
                <h2 style="color: white;">Want to See More of Our Work?</h2>
            </div>
        </div>
        
        <!-- Description Row -->
        <div class="row justify-content-center">
            <div class="col-md-12">
                <p style="color: white;">Contact us to discuss your specific project requirements.</p>
            </div>
        </div>
        
        <!-- Button Row -->
        <div class="row justify-content-center">
            <div class="col-md-12">
                <a href="contact.php" class="btn touch-btn-light">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>