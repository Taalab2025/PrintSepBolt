<?php
// Start session and include necessary files
// TODO: Integrate existing session management if different from default PHP session_start()
session_start();
require_once 'db_config.php';
require_once 'Database.php';
require_once 'security_utils.php';

// Generate CSRF token
generateCsrfToken();

// Placeholder for language switching logic
$lang = isset($_GET['lang']) && $_GET['lang'] == 'ar' ? 'ar' : 'en';

// Placeholder for authentication check
$isLoggedIn = false; // TODO: Replace with actual authentication check based on existing system

// Placeholder for order tracking logic
$order_id = '';
$tracking_number = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!validateCsrfToken($_POST["csrf_token"])) {
        $error_message = ($lang == "ar") ? "خطأ في التحقق من CSRF." : "CSRF validation failed.";
    } else {
        $tracking_number = isset($_POST["tracking_number"]) ? sanitizeInput($_POST["tracking_number"]) : '';
    }
} else if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $order_id = isset($_GET["order_id"]) ? sanitizeInput($_GET["order_id"]) : '';
}
$order_details = null;
$shipment_details = [];
$error_message = '';



?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo ($lang == 'ar' ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($lang == 'ar' ? 'تتبع الطلب - برنت هب مصر' : 'Order Tracking - PrintHub Egypt'); ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/order-tracking.css"> <!-- Custom CSS for this page -->
    <!-- Add any other shared CSS or font links here -->
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="index.php?lang=<?php echo $lang; ?>" class="navbar-brand">PrintHub Egypt</a>
                <ul class="nav-links">
                    <li><a href="index.php?lang=<?php echo $lang; ?>"><?php echo ($lang == 'ar' ? 'الرئيسية' : 'Home'); ?></a></li>
                    <li><a href="services.php?lang=<?php echo $lang; ?>"><?php echo ($lang == 'ar' ? 'الخدمات' : 'Services'); ?></a></li>
                    <li><a href="vendors.php?lang=<?php echo $lang; ?>"><?php echo ($lang == 'ar' ? 'البائعون' : 'Vendors'); ?></a></li>
                    <li><a href="about.php?lang=<?php echo $lang; ?>"><?php echo ($lang == 'ar' ? 'عنا' : 'About'); ?></a></li>
                    <li><a href="contact.php?lang=<?php echo $lang; ?>"><?php echo ($lang == 'ar' ? 'اتصل بنا' : 'Contact'); ?></a></li>
                </ul>
                <div class="nav-auth">
                    <a href="order-tracking.php?lang=en" class="lang-switcher <?php echo ($lang == 'en' ? 'active' : ''); ?>">EN</a>
                    <a href="order-tracking.php?lang=ar" class="lang-switcher <?php echo ($lang == 'ar' ? 'active' : ''); ?>">عربي</a>
                    <?php if ($isLoggedIn): ?>
                        <a href="profile.php?lang=<?php echo $lang; ?>"><?php echo ($lang == 'ar' ? 'ملفي الشخصي' : 'My Profile'); ?></a>
                        <a href="logout.php?lang=<?php echo $lang; ?>"><?php echo ($lang == 'ar' ? 'تسجيل الخروج' : 'Logout'); ?></a>
                    <?php else: ?>
                        <a href="login.php?lang=<?php echo $lang; ?>">Login</a>
                        <a href="register.php?lang=<?php echo $lang; ?>">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <main class="container content-area">
        <h1><?php echo ($lang == 'ar' ? 'تتبع طلبك' : 'Track Your Order'); ?></h1>

        <form action="order-tracking.php?lang=<?php echo $lang; ?>" method="POST" class="tracking-form">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <div class="form-group">
                <label for="tracking_number"><?php echo ($lang == 'ar' ? 'أدخل رقم التتبع أو معرف الطلب:' : 'Enter Tracking Number or Order ID:'); ?></label>
                <input type="text" id="tracking_number" name="tracking_number" class="form-control" placeholder="<?php echo ($lang == 'ar' ? 'رقم التتبع أو معرف الطلب' : 'Tracking Number or Order ID'); ?>" value="<?php echo htmlspecialchars($tracking_number); ?>">
            </div>
            <button type="submit" class="btn btn-primary"><?php echo ($lang == 'ar' ? 'تتبع الطلب' : 'Track Order'); ?></button>
        </form>

        <div id="tracking-results"></div>



    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> PrintHub Egypt. <?php echo ($lang == 'ar' ? 'جميع الحقوق محفوظة.' : 'All rights reserved.'); ?></p>
        </div>
    </footer>

    <!-- Add any shared JavaScript files here -->
    <script src="../assets/js/jquery.min.js"></script> <!-- Example: jQuery -->
    <script src="../assets/js/bootstrap.bundle.min.js"></script> <!-- Example: Bootstrap JS -->
    <script src="../assets/js/main.js"></script> <!-- Example: Main JS -->
    <script src="../assets/js/order-tracking.js"></script> <!-- Custom JS for this page -->
</body>
</html>
