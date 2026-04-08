<?php
include 'header.php';
include 'config.php';

// Generate CSRF token
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';
$message_type = '';
$errors = [];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security error. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message_text = trim($_POST['message'] ?? '');

        if (empty($name)) $errors[] = 'Please enter your name.';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
        if (empty($phone)) $errors[] = 'Please enter your phone number.';
        if (empty($subject)) $errors[] = 'Please select a subject.';
        if (empty($message_text) || strlen($message_text) < 10) $errors[] = 'Message must be at least 10 characters.';

        if (empty($errors)) {
            try {
                $stmt = $conn->prepare("
                    INSERT INTO contact_messages (name, email, phone, subject, message, created_at, status)
                    VALUES (?, ?, ?, ?, ?, NOW(), 'new')
                ");
                $stmt->execute([$name, $email, $phone, $subject, $message_text]);

                $message = 'Thank you! Your message has been sent successfully.';
                $message_type = 'success';
                $_POST = [];
            } catch (PDOException $e) {
                $errors[] = 'Failed to save message. Please try again later.';
            }
        }
    }
}
?>

<style>
/* Modern Minimalist Theme */
:root {
    --primary-black: #1a1a1a;
    --secondary-gray: #757575;
    --light-gray: #f8f9fa;
    --border-color: #e0e0e0;
}

body {
    background-color: #ffffff;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    color: var(--primary-black);
}

.contact-header {
    background-color: var(--primary-black);
    color: white;
    padding: 80px 0;
    margin-bottom: 50px;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.contact-info-card {
    background: #ffffff;
    padding: 25px;
    border: 1px solid var(--border-color);
    margin-bottom: 20px;
    transition: all 0.3s ease;
}

.contact-info-card:hover {
    border-color: var(--primary-black);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.contact-info-card i {
    color: var(--primary-black);
    font-size: 20px;
    margin-bottom: 15px;
}

.form-control,
.form-select {
    border: 1px solid var(--border-color);
    border-radius: 0;
    /* Square edges for luxury feel */
    padding: 12px 15px;
    transition: all 0.3s;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--primary-black);
    box-shadow: none;
    outline: none;
}

.btn-submit {
    background: var(--primary-black);
    color: white;
    border: none;
    border-radius: 0;
    padding: 15px 40px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-submit:hover {
    background: #333;
    color: white;
    transform: translateY(-2px);
}

.btn-reset {
    border-radius: 0;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.section-title {
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 30px;
    position: relative;
    padding-bottom: 10px;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 2px;
    background: var(--primary-black);
}

.alert-custom {
    border-radius: 0;
    border-left: 4px solid;
}
</style>

<div class="container-fluid p-0">
    <div class="contact-header text-center mt-4">
        <div class="container">
            <h1 class="display-5 fw-bold mt-5">Contact Us</h1>
            <p class="lead opacity-75 mt-3">Experience excellence in horology. We are here to assist you.</p>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <div class="col-lg-4 mb-5">
            <h3 class="section-title">GET IN TOUCH</h3>

            <div class="contact-info-card">
                <i class="fas fa-map-marker-alt"></i>
                <h6 class="fw-bold text-uppercase">Boutique Address</h6>
                <p class="text-muted mb-0"> 676 N Michigan Avenue, Chicago, IL 60611, United States</p>
            </div>

            <div class="contact-info-card">
                <i class="fas fa-phone"></i>
                <h6 class="fw-bold text-uppercase">Concierge Service</h6>
                <p class="mb-1"><a href="tel:+13125550175" class="text-decoration-none text-muted">+1 (312) 555-0175</a>
                </p>
                <p class="mb-0"><a href="tel:+13125550176" class="text-decoration-none text-muted">+1 (312) 555-0176</a>
                </p>
            </div>

            <div class="contact-info-card">
                <i class="fas fa-envelope"></i>
                <h6 class="fw-bold text-uppercase">Email </h6>
                <p class="mb-1"><a href="mailto:info@thewatchworld.com"
                        class="text-decoration-none text-muted">thewatchword@gmail.com</a></p>
            </div>

            <div class="contact-info-card">
                <i class="fas fa-clock"></i>
                <h6 class="fw-bold text-uppercase">Opening Hours</h6>
                <p class="text-muted mb-1">Mon - Fri: 09:00 AM - 06:00 PM</p>
                <p class="text-muted mb-0">Sat - Sun: 10:00 AM - 05:00 PM</p>
            </div>
        </div>

        <div class="col-lg-8">
            <h3 class="section-title">SEND A MESSAGE</h3>

            <?php if ($message): ?>
            <div class="alert alert-custom alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
            <div class="alert alert-custom alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <form method="POST" class="needs-validation" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-uppercase">Full Name *</label>
                        <input type="text" class="form-control" name="name"
                            value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-uppercase">Email Address *</label>
                        <input type="email" class="form-control" name="email"
                            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-uppercase">Phone Number *</label>
                        <input type="tel" class="form-control" name="phone"
                            value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-uppercase">Subject *</label>
                        <select class="form-select" name="subject" required>
                            <option value="">-- Select Inquiry Type --</option>
                            <option value="Product Information">Product Information</option>
                            <option value="Order Tracking">Order Tracking</option>
                            <option value="Feedback & Complaints">Feedback & Complaints</option>
                            <option value="General Question">General Question</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-uppercase">Your Message *</label>
                    <textarea class="form-control" name="message" rows="6"
                        required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                    <div class="form-text mt-2">Min. 10 characters, Max. 1000 characters.</div>
                </div>

                <div class="d-flex justify-content-end gap-3">
                    <button type="reset" class="btn btn-outline-secondary btn-reset px-4">Reset</button>
                    <button type="submit" class="btn btn-submit">Send Message</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>