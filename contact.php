<?php 
$page_title = "Contact Us";
include 'includes/header.php'; 

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    $errors = [];
    
    // Validate inputs
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required';
    }
    
    if (empty($errors)) {
        // Save to database instead of sending email
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_submissions (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $subject, $message]);
            $success = "Thank you for your message! We will get back to you soon.";
        } catch (PDOException $e) {
            $errors[] = "There was a problem submitting your message. Please try again later.";
        }
    }
}
?>

<!-- Contact Page Content -->
<section class="page-header" style="background: linear-gradient(rgba(8, 8, 8, 0.61), rgba(0, 0, 0, 0.66)), url('assets/images/cta-bg2.jpg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1>Contact Us</h1>
        <ul class="breadcrumb">
            <li><a href="index.php">Home</a></li>
            <li>Contact</li>
        </ul>
    </div>
</section>

<section class="contact-section section-padding">
    <div class="container">
<section class="contact-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="contact-contact-info">
                    <h2>Get in Touch</h2>
                    <p>Have questions about our products or services? Reach out to us using the contact information below or fill out the form.</p>
                    
                    <ul class="contact-details">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h4>Address</h4>
                                <p><?php echo SITE_ADDRESS; ?></p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <div>
                                <h4>Phone</h4>
                                <p><?php echo SITE_PHONE; ?></p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h4>Email</h4>
                                <p><?php echo SITE_EMAIL; ?></p>
                            </div>
                        </li>
                    </ul>
                    
                    <div class="working-hours">
                        <h4>Working Hours</h4>
                        <p>Monday - Friday: 8:30 AM - 5:30 PM</p>
                        <p>Saturday: 9:00 AM - 1:00 PM</p>
                        <p>Sunday: Closed</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="contact-form">
                    <h2>Send Us a Message</h2>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($success)): ?>
                        <div class="alert alert-success">
                            <?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form id="contactForm" method="post" action="contact.php" data-parsley-validate>
                        <div class="form-group">
                            <input type="text" name="name" class="form-control" placeholder="Your Name *" required data-parsley-error-message="Please enter your name">
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" class="form-control" placeholder="Your Email *" required data-parsley-type="email" data-parsley-error-message="Please enter a valid email">
                        </div>
                        <div class="form-group">
                            <input type="text" name="phone" class="form-control" placeholder="Your Phone (Optional)">
                        </div>
                        <div class="form-group">
                            <input type="text" name="subject" class="form-control" placeholder="Subject *" required data-parsley-error-message="Please enter a subject">
                        </div>
                        <div class="form-group">
                            <textarea name="message" class="form-control" rows="5" placeholder="Your Message *" required data-parsley-error-message="Please enter your message"></textarea>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
    </div>
</section>

<!-- Google Map -->
<section class="google-map">
    <div class="container">
        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.5936535846654!2d79.90725827912229!3d6.697143703864452!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae249fc7b2d4bed%3A0xff5be82dd05af5a0!2sAlucoMass%20(Pvt)%20Ltd!5e0!3m2!1sen!2slk!4v1754551688849!5m2!1sen!2slk" 
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                title="AlucoMass Location Map">
            </iframe>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>