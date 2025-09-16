<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include necessary configuration and functions (placeholders)
require_once '../config/database.php'; // Placeholder for database connection
require_once '../includes/functions.php'; // Placeholder for common functions

// Database connection (PDO example - placeholder)
// try {
//     $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
//     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// } catch (PDOException $e) {
//     die("Database connection failed: " . $e->getMessage());
// }

// Security measures (placeholders)
// CSRF protection example:
// if (empty($_SESSION['csrf_token'])) {
//     $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
// }
// function generate_csrf_token() {
//     return $_SESSION['csrf_token'];
// }
// function validate_csrf_token($token) {
//     return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
// }

// Input validation example:
// function validate_input($data) {
//     $data = trim($data);
//     $data = stripslashes($data);
//     $data = htmlspecialchars($data);
//     return $data;
// }

// Set page title
$pageTitle = 'Terms and Conditions';

// Determine language direction
$lang_dir = (isset($_SESSION['lang']) && $_SESSION['lang'] == 'ar') ? 'rtl' : 'ltr';
?>
<!DOCTYPE html>
<html lang="<?php echo isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en'; ?>" dir="<?php echo $lang_dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - PrintHub Egypt</title>
    <!-- Main CSS file -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <!-- Additional CSS for terms page if needed -->
    <link rel="stylesheet" href="../assets/css/terms.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Header Placeholder -->
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="public/index.php" class="navbar-brand">PrintHub Egypt</a>
                <ul class="navbar-nav">
                    <li><a href="public/index.php">Home</a></li>
                    <li><a href="public/services.php">Services</a></li>
                    <li><a href="public/vendors.php">Vendors</a></li>
                    <li><a href="public/about.php">About</a></li>
                    <li><a href="public/contact.php">Contact</a></li>
                    <li><a href="public/login.php">Login</a></li>
                    <li><a href="public/register.php">Register</a></li>
                    <li class="lang-switch">
                        <a href="#" class="lang-btn" data-lang="en">EN</a>
                        <a href="#" class="lang-btn" data-lang="ar">عربي</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container content-area">
        <h1><?php echo $pageTitle; ?></h1>
        <section class="terms-content">
            <!-- Terms and Conditions content will go here -->
            <h2>1. Introduction</h2>
            <p>Welcome to PrintHub Egypt. These Terms and Conditions govern your use of our website and services. By accessing or using our platform, you agree to be bound by these Terms.</p>

            <h2>2. Services Offered</h2>
            <p>PrintHub Egypt provides an online marketplace connecting customers with various printing service vendors. We facilitate the process of requesting quotes, comparing offers, and placing orders for printing services.</p>

            <h2>3. User Accounts</h2>
            <p>To access certain features of our platform, you may need to register for an account. You are responsible for maintaining the confidentiality of your account information and for all activities that occur under your account.</p>

            <h2>4. Vendor Responsibilities</h2>
            <p>Vendors on PrintHub Egypt are responsible for the accuracy of their service listings, timely delivery of services, and adherence to quality standards. PrintHub Egypt is not directly involved in the transaction between customers and vendors.</p>

            <h2>5. Payments and Fees</h2>
            <p>Details regarding payment methods, pricing, and any applicable fees will be clearly communicated during the quote and ordering process. All payments are processed securely through our platform.</p>

            <h2>6. Intellectual Property</h2>
            <p>All content on the PrintHub Egypt website, including text, graphics, logos, and software, is the property of PrintHub Egypt or its licensors and is protected by intellectual property laws.</p>

            <h2>7. Limitation of Liability</h2>
            <p>PrintHub Egypt will not be liable for any direct, indirect, incidental, special, or consequential damages arising out of or in connection with your use of our platform or services.</p>

            <h2>8. Governing Law</h2>
            <p>These Terms and Conditions shall be governed by and construed in accordance with the laws of Egypt.</p>

            <h2>9. Changes to Terms</h2>
            <p>PrintHub Egypt reserves the right to modify these Terms and Conditions at any time. We will notify you of any changes by posting the updated Terms on our website.</p>

            <h2>10. Contact Us</h2>
            <p>If you have any questions about these Terms and Conditions, please contact us at info@printhub-egypt.com.</p>
            <p>Please read these terms carefully before using our services.</p>

            <!-- Placeholder for Forms with Validation -->
            <?php
            // Example: if (isset($_POST["submit_feedback"])) {
            //     $feedback = validate_input($_POST["feedback"]);
            //     if (!empty($feedback)) {
            //         // Process feedback
            //         echo "<p class=\"success\">Thank you for your feedback!</p>";
            //     } else {
            //         echo "<p class=\"error\">Feedback cannot be empty.</p>";
            //     }
            // }
            ?>
            <!-- <form action="" method="POST">
                <label for="feedback">Your Feedback:</label>
                <textarea id="feedback" name="feedback"></textarea>
                <input type="hidden" name="csrf_token" value="<?php // echo generate_csrf_token(); ?>">
                <button type="submit" name="submit_feedback">Submit</button>
            </form> -->

            <!-- Placeholder for AJAX functionality -->
            <div id="dynamic-content">
                <!-- Content loaded via AJAX would appear here -->
            </div>
            <button id="load-more-terms">Load More Terms (AJAX)</button>

            <!-- Placeholder for Search and Filtering -->
            <!-- <input type="text" id="terms-search" placeholder="Search terms...">
            <button id="apply-filter">Filter</button> -->

            <!-- Placeholder for Pagination -->
            <div class="pagination">
                <!-- <a href="#">&laquo;</a>
                <a href="#" class="active">1</a>
                <a href="#">2</a>
                <a href="#">3</a>
                <a href="#">&raquo;</a> -->
            </div>

            <!-- Placeholder for Professional Error Handling -->
            <?php
            // Example error display
            // if (isset($errors) && !empty($errors)) {
            //     echo ",<div class=\"error-messages\"><ul>";
            //     foreach ($errors as $error) {
            //         echo "<li>" . htmlspecialchars($error) . "</li>";
            //     }
            //     echo "</ul></div>";
            // }
            ?>
        </section>
    </main>

    <!-- Footer Placeholder -->
    <footer class="footer">
        <div class="container">
            <div class="footer-links">
                <ul>
                    <li><a href="public/services.php">Services</a></li>
                    <li><a href="public/vendors.php">Vendors</a></li>
                    <li><a href="public/about.php">About Us</a></li>
                    <li><a href="public/contact.php">Contact</a></li>
                </ul>
                <ul>
                    <li><a href="public/join-vendor.php">Join as Vendor</a></li>
                    <li><a href="public/vendor-dashboard.php">Vendor Dashboard</a></li>
                    <li><a href="public/help-center.php">Help Center</a></li>
                </ul>
                <div class="contact-info">
                    <p><i class="fas fa-envelope"></i> info@printhub-egypt.com</p>
                    <p><i class="fas fa-phone"></i> +20 123 456 7890</p>
                    <p><i class="fas fa-map-marker-alt"></i> Cairo, Egypt</p>
                </div>
            </div>
            <p class="copyright">&copy; 2024 PrintHub Egypt. All rights reserved.</p>
        </div>
    </footer>

    <!-- Main JavaScript file -->
    <script src="../assets/js/main.js"></script>
    <!-- Additional JavaScript for terms page if needed -->
    <script src="../assets/js/terms.js"></script>
</body>
</html>
