<?php

// Start session for CSRF protection
session_start();

// Generate CSRF token if not already set
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$name = $email = $subject = $message = '';
$errors = [];
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // CSRF Protection
    if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] !== $_SESSION["csrf_token"]) {
        $errors[] = "Invalid CSRF token.";
    }

    // Input Sanitization
    $name = htmlspecialchars(strip_tags(trim($_POST["name"] ?? "")));
    $email = htmlspecialchars(strip_tags(trim($_POST["email"] ?? "")));
    $subject = htmlspecialchars(strip_tags(trim($_POST["subject"] ?? "")));
    $message = htmlspecialchars(strip_tags(trim($_POST["message"] ?? "")));

    // Input Validation
    if (empty($name)) {
        $errors[] = "Name is required.";
    }
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if (empty($subject)) {
        $errors[] = "Subject is required.";
    }
    if (empty($message)) {
        $errors[] = "Message is required.";
    }

    // If no validation errors, process the form (placeholder)
    if (empty($errors)) {
        // In a real application, you would send an email, save to database, etc.
        // For now, we'll just simulate success.
        $success_message = "Thank you for your message, $name! We will get back to you shortly.";

        // Clear form fields after successful submission
        $name = $email = $subject = $message = '';

        // Regenerate CSRF token to prevent resubmission issues
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
}

?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Support - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/contact.css"> <!-- Custom CSS for contact page -->
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <!-- Placeholder for Navigation - will be similar to homepage -->
        <nav class="navbar">
            <div class="container">
                <a href="#" class="logo">PrintHub Egypt</a>
                <ul class="nav-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#" class="active">Contact</a></li>
                    <li><a href="#" class="lang-toggle" data-lang="ar">AR</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container contact-page">
        <section class="contact-hero">
            <h1>Get in Touch with PrintHub Egypt</h1>
            <p>We're here to help! Fill out the form below or reach us through other channels.</p>
        </section>

        <section class="contact-form-section">
            <div class="form-container">
                <h2>Send us a Message</h2>
                <?php if (!empty($errors)): ?>
                    <div class="alert error-message">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo $error; ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($success_message)): ?>
                    <div class="alert success-message">
                        <p><?php echo $success_message; ?></p>
                    </div>
                <?php endif; ?>
                <form action="" method="POST" class="contact-form">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION["csrf_token"]; ?>">
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Your Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($subject); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message" rows="6" required><?php echo htmlspecialchars($message); ?></textarea>
                    </div>
                    <button type="submit" class="btn-submit">Send Message</button>
                </form>
            </div>
            <div class="contact-info">
                <h2>Contact Information</h2>
                <p><i class="fas fa-map-marker-alt"></i> 123 Printing St, Cairo, Egypt</p>
                <p><i class="fas fa-envelope"></i> support@printhub.com</p>
                <p><i class="fas fa-phone"></i> +20 123 456 7890</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <!-- Placeholder for Footer - will be similar to homepage -->
        <div class="container">
            <p>&copy; 2025 PrintHub Egypt. All rights reserved.</p>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script> <!-- Placeholder for main JS -->
    <script src="../assets/js/contact.js"></script> <!-- Custom JS for contact page -->
</body>
</html>
