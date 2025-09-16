<?php
require_once 'Parsedown.php';
$Parsedown = new Parsedown();
// Include necessary configuration and functions
// require_once 'config.php'; // Placeholder for database config
// require_once 'functions.php'; // Placeholder for common functions

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Determine current language
$lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en');
$_SESSION['lang'] = $lang;

// Load content based on language
$shipping_policy_content = '';
if ($lang == 'ar') {
    $shipping_policy_content = file_get_contents('shipping_policy_ar.md');
} else {
    $shipping_policy_content = file_get_contents('shipping_policy_en.md');
}

// Placeholder for header content (from existing system)
function getHeader($current_lang) {
    $home_link = ($current_lang == 'ar') ? 'الرئيسية' : 'Home';
    $services_link = ($current_lang == 'ar') ? 'خدمات' : 'Services';
    $vendors_link = ($current_lang == 'ar') ? 'البائعون' : 'Vendors';
    $about_link = ($current_lang == 'ar') ? 'عنا' : 'About';
    $contact_link = ($current_lang == 'ar') ? 'اتصل بنا' : 'Contact';
    $login_link = ($current_lang == 'ar') ? 'تسجيل الدخول' : 'Login';
    $register_link = ($current_lang == 'ar') ? 'تسجيل' : 'Register';
    $search_placeholder = ($current_lang == 'ar') ? 'ابحث عن خدمات الطباعة...' : 'Search for printing services...';
    $request_quote = ($current_lang == 'ar') ? 'طلب عرض سعر' : 'Request Quote';
    $browse_services = ($current_lang == 'ar') ? 'تصفح الخدمات' : 'Browse Services';

    $rtl_class = ($current_lang == 'ar') ? 'rtl' : 'ltr';

    return <<<HTML
<!DOCTYPE html>
<html lang="{$current_lang}" dir="{$rtl_class}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - Shipping Policy | سياسة الشحن</title>
    <link rel="stylesheet" href="../assets/css/main.css"> <!-- Assuming main.css is in assets/css relative to public/ -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f7f6;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        h1, h2, h3 {
            color: #0056b3; /* A shade of blue */
        }
        p {
            line-height: 1.6;
            margin-bottom: 1em;
        }
        .header {
            background-color: #007bff; /* Blue from homepage */
            color: white;
            padding: 15px 0;
            text-align: center;
        }
        .header .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .header .navbar .logo a {
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
        }
        .header .navbar .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 16px;
        }
        .header .navbar .lang-switch a {
            color: white;
            text-decoration: none;
            margin-left: 10px;
            font-size: 14px;
            border: 1px solid white;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .header .navbar .auth-links a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 16px;
        }
        .hero-section {
            background-color: #007bff; /* Blue from homepage */
            color: white;
            padding: 80px 20px;
            text-align: center;
        }
        .hero-section h1 {
            color: white;
            font-size: 48px;
            margin-bottom: 20px;
        }
        .hero-section p {
            font-size: 20px;
            margin-bottom: 30px;
        }
        .search-bar {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }
        .search-bar input {
            width: 400px;
            padding: 12px 20px;
            border: none;
            border-radius: 5px 0 0 5px;
            font-size: 16px;
        }
        .search-bar button {
            background-color: #28a745; /* Green from homepage */
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
            font-size: 16px;
        }
        .action-buttons {
            margin-top: 30px;
        }
        .action-buttons a {
            background-color: #28a745; /* Green from homepage */
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 5px;
            margin: 0 10px;
            font-size: 16px;
        }
        .footer {
            background-color: #343a40; /* Dark grey/black from homepage footer */
            color: white;
            padding: 40px 0;
            text-align: center;
            margin-top: 40px;
        }
        .footer .footer-content {
            display: flex;
            justify-content: space-around;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            flex-wrap: wrap;
        }
        .footer .footer-section {
            flex: 1;
            min-width: 250px;
            margin: 20px;
            text-align: left;
        }
        .footer .footer-section h4 {
            color: #007bff;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .footer .footer-section p, .footer .footer-section a {
            color: #ccc;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .footer .footer-section a:hover {
            color: white;
        }
        .footer .footer-bottom {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #444;
            font-size: 14px;
        }
        /* RTL adjustments */
        .rtl .header .navbar .nav-links a {
            margin-left: 0;
            margin-right: 20px;
        }
        .rtl .header .navbar .lang-switch a {
            margin-left: 0;
            margin-right: 10px;
        }
        .rtl .header .navbar .auth-links a {
            margin-left: 0;
            margin-right: 20px;
        }
        .rtl .search-bar input {
            border-radius: 0 5px 5px 0;
        }
        .rtl .search-bar button {
            border-radius: 5px 0 0 5px;
        }
        .rtl .footer .footer-section {
            text-align: right;
        }
        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .header .navbar {
                flex-direction: column;
            }
            .header .navbar .nav-links, .header .navbar .auth-links, .header .navbar .lang-switch {
                margin-top: 10px;
            }
            .hero-section h1 {
                font-size: 36px;
            }
            .hero-section p {
                font-size: 16px;
            }
            .search-bar input {
                width: 80%;
                border-radius: 5px;
            }
            .search-bar button {
                border-radius: 5px;
                margin-top: 10px;
            }
            .action-buttons a {
                display: block;
                margin: 10px auto;
            }
            .footer .footer-content {
                flex-direction: column;
                align-items: center;
            }
            .footer .footer-section {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="navbar">
            <div class="logo"><a href="index.php">PrintHub Egypt</a></div>
            <div class="nav-links">
                <a href="index.php">{$home_link}</a>
                <a href="#services">{$services_link}</a>
                <a href="#vendors">{$vendors_link}</a>
                <a href="#about">{$about_link}</a>
                <a href="#contact">{$contact_link}</a>
            </div>
            <div class="lang-switch">
                <a href="?lang=en">EN</a>
                <a href="?lang=ar">عربي</a>
            </div>
            <div class="auth-links">
                <a href="#login">{$login_link}</a>
                <a href="#register">{$register_link}</a>
            </div>
        </div>
        <div class="hero-section">
            <h1>PrintHub Egypt - Shipping Policy</h1>
            <p>Your guide to understanding our delivery process.</p>
        </div>
    </div>

    <div class="container">
        <?php echo $Parsedown->text($shipping_policy_content); ?>
    </div>

    <div class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>PrintHub Egypt</h4>
                <p>Egypt's Leading Printing Marketplace</p>
                <p>Connecting customers with quality printing vendors across Egypt.</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <a href="#services">{$services_link}</a>
                <a href="#vendors">{$vendors_link}</a>
                <a href="#about">{$about_link}</a>
                <a href="#contact">{$contact_link}</a>
            </div>
            <div class="footer-section">
                <h4>For Vendors</h4>
                <a href="#join-as-vendor">Join as Vendor</a>
                <a href="#vendor-dashboard">Vendor Dashboard</a>
                <a href="#help-center">Help Center</a>
            </div>
            <div class="footer-section">
                <h4>Contact Info</h4>
                <p><i class="fas fa-envelope"></i> info@printhub-egypt.com</p>
                <p><i class="fas fa-phone"></i> +20 123 456 7890</p>
                <p><i class="fas fa-map-marker-alt"></i> Cairo, Egypt</p>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2024 PrintHub Egypt. All rights reserved.
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Placeholder for language switching logic
        $('.lang-switch a').on('click', function(e) {
            e.preventDefault();
            var lang = $(this).attr('href').split('=')[1];
            var currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('lang', lang);
            window.location.href = currentUrl.toString();
        });

        // Placeholder for other JS from existing system
    </script>
</body>
</html>
HTML;
?>