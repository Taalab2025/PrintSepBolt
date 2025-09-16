<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include necessary configuration and database connection files
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../includes/database.php";
require_once __DIR__ . "/../includes/functions.php";

// Set default language or get from session/user preference
$lang = $_SESSION["lang"] ?? "en";

// Load translations (example - replace with actual translation loading mechanism)
$translations = loadTranslations($lang);

// Function to load translations (placeholder)
function loadTranslations($lang) {
    // In a real application, this would load from a file or database
    $data = [
        "en" => [
            "page_title" => "Customer Promotions",
            "welcome_message" => "Welcome to our Promotions!",
            "available_offers" => "Available Offers",
            "discount_code" => "Discount Code",
            "valid_until" => "Valid Until",
            "get_offer" => "Get Offer",
            "no_offers" => "No offers available at the moment. Please check back later!",
            "navigation_home" => "Home",
            "navigation_promotions" => "Promotions",
            "navigation_contact" => "Contact Us",
            "footer_text" => "© 2025 PrintHub Egypt. All rights reserved.",
            "hero_title" => "Exclusive Deals Just For You!",
            "hero_subtitle" => "Don't miss out on our latest discounts and special offers.",
            "view_all_offers" => "View All Offers",
        ],
        "ar" => [
            "page_title" => "عروض العملاء",
            "welcome_message" => "مرحباً بكم في عروضنا!",
            "available_offers" => "العروض المتاحة",
            "discount_code" => "رمز الخصم",
            "valid_until" => "صالح حتى",
            "get_offer" => "احصل على العرض",
            "no_offers" => "لا توجد عروض متاحة حالياً. يرجى التحقق لاحقاً!",
            "navigation_home" => "الرئيسية",
            "navigation_promotions" => "العروض",
            "navigation_contact" => "اتصل بنا",
            "footer_text" => "© 2025 برنت هب مصر. جميع الحقوق محفوظة.",
            "hero_title" => "عروض حصرية لك فقط!",
            "hero_subtitle" => "لا تفوت أحدث خصوماتنا وعروضنا الخاصة.",
            "view_all_offers" => "مشاهدة جميع العروض",
        ],
    ];
    return $data[$lang] ?? $data["en"];
}

// Fetch promotions from the database (placeholder)
function getPromotions() {
    global $pdo; // Assuming $pdo is your PDO database connection
    try {
        // Example query - replace with your actual promotions table and logic
        $stmt = $pdo->query("SELECT * FROM promotions WHERE status = 'active' AND valid_until >= CURDATE() ORDER BY valid_until ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Log error and return empty array or handle gracefully
        error_log("Error fetching promotions: " . $e->getMessage());
        return [];
    }
}

$promotions = getPromotions();

// CSRF Protection (example - integrate with a proper CSRF library)
$_SESSION["csrf_token"] = $_SESSION["csrf_token"] ?? bin2hex(random_bytes(32));

// Input sanitization (example - apply to all user inputs)
function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Handle form submissions (e.g., applying a discount code)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Validate CSRF token
    if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] !== $_SESSION["csrf_token"]) {
        die("CSRF token validation failed.");
    }

    // Example: Apply discount code
    if (isset($_POST["apply_discount"])) {
        $discount_code = sanitizeInput($_POST["discount_code"]);
        // Logic to validate and apply discount code
        // ...
        $_SESSION["message"] = ["type" => "success", "text" => "Discount code applied!"];
        header("Location: " . $_SERVER["PHP_SELF"]);
        exit();
    }
}

?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= ($lang == "ar") ? "rtl" : "ltr" ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $translations["page_title"] ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/promotions.css"> <!-- Specific CSS for promotions page -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts for professional typography -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&family=Cairo:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <div class="logo">
                <a href="index.php">PrintHub Egypt</a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php"><?= $translations["navigation_home"] ?></a></li>
                    <li><a href="promotions.php" class="active"><?= $translations["navigation_promotions"] ?></a></li>
                    <li><a href="contact.php"><?= $translations["navigation_contact"] ?></a></li>
                    <li class="lang-switcher">
                        <a href="?lang=<?= ($lang == "en") ? "ar" : "en" ?>"><?= ($lang == "en") ? "العربية" : "English" ?></a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero-section">
            <div class="container">
                <h1><?= $translations["hero_title"] ?></h1>
                <p><?= $translations["hero_subtitle"] ?></p>
                <a href="#promotions-list" class="btn btn-primary"><?= $translations["view_all_offers"] ?></a>
            </div>
        </section>

        <section id="promotions-list" class="promotions-section">
            <div class="container">
                <h2><?= $translations["available_offers"] ?></h2>
                <?php if (!empty($promotions)): ?>
                    <div class="promotions-grid">
                        <?php foreach ($promotions as $promotion): ?>
                            <div class="promotion-card">
                                <div class="card-header">
                                    <h3><?= htmlspecialchars($promotion["title"]) ?></h3>
                                </div>
                                <div class="card-body">
                                    <p><?= htmlspecialchars($promotion["description"]) ?></p>
                                    <div class="discount-info">
                                        <span class="label"><?= $translations["discount_code"] ?>:</span>
                                        <span class="code"><?= htmlspecialchars($promotion["code"]) ?></span>
                                    </div>
                                    <div class="validity-info">
                                        <span class="label"><?= $translations["valid_until"] ?>:</span>
                                        <span class="date"><?= date("M d, Y", strtotime($promotion["valid_until"])) ?></span>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button class="btn btn-secondary copy-code" data-code="<?= htmlspecialchars($promotion["code"]) ?>"><?= $translations["get_offer"] ?></button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="no-offers-message"><?= $translations["no_offers"] ?></p>
                <?php endif; ?>
            </div>
        </section>

        <!-- Example of a dashboard widget for promotions statistics -->
        <section class="promotions-dashboard-widgets">
            <div class="container">
                <h2>Promotions Overview</h2>
                <div class="widget-grid">
                    <div class="widget-card">
                        <h3>Total Active Promotions</h3>
                        <p class="widget-value">15</p>
                    </div>
                    <div class="widget-card">
                        <h3>Total Discounts Applied</h3>
                        <p class="widget-value">1,234</p>
                    </div>
                    <div class="widget-card">
                        <h3>Average Discount Value</h3>
                        <p class="widget-value">15%</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Modern form for applying a discount code manually -->
        <section class="apply-discount-form-section">
            <div class="container">
                <h2>Apply a Discount Code</h2>
                <form action="" method="POST" class="modern-form">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION["csrf_token"] ?>">
                    <div class="form-group">
                        <label for="discount_code">Enter your discount code:</label>
                        <input type="text" id="discount_code" name="discount_code" placeholder="e.g., SAVEBIG25" required>
                        <div class="form-error" id="discount_code_error"></div>
                    </div>
                    <button type="submit" name="apply_discount" class="btn btn-primary">Apply Code</button>
                </form>
            </div>
        </section>

    </main>

    <footer class="main-footer">
        <div class="container">
            <p><?= $translations["footer_text"] ?></p>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/promotions.js"></script> <!-- Specific JS for promotions page -->
    <script>
        // AJAX example for dynamic updates (e.g., fetching more promotions)
        document.addEventListener("DOMContentLoaded", function() {
            const copyButtons = document.querySelectorAll(".copy-code");
            copyButtons.forEach(button => {
                button.addEventListener("click", function() {
                    const code = this.dataset.code;
                    navigator.clipboard.writeText(code).then(() => {
                        alert("Discount code '" + code + "' copied to clipboard!");
                    }).catch(err => {
                        console.error("Failed to copy: ", err);
                    });
                });
            });

            // Example of form validation (client-side)
            const discountForm = document.querySelector(".modern-form");
            if (discountForm) {
                discountForm.addEventListener("submit", function(event) {
                    const discountCodeInput = document.getElementById("discount_code");
                    const discountCodeError = document.getElementById("discount_code_error");
                    if (discountCodeInput.value.trim() === "") {
                        discountCodeError.textContent = "Discount code cannot be empty.";
                        event.preventDefault(); // Prevent form submission
                    } else {
                        discountCodeError.textContent = "";
                    }
                });
            }

            // Language switcher logic to persist language preference
            const langSwitcher = document.querySelector(".lang-switcher a");
            if (langSwitcher) {
                langSwitcher.addEventListener("click", function(event) {
                    event.preventDefault();
                    const newLang = this.href.split("lang=")[1];
                    fetch("ajax_set_language.php?lang=" + newLang)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                window.location.reload();
                            } else {
                                console.error("Failed to set language.");
                            }
                        })
                        .catch(error => console.error("Error:", error));
                });
            }
        });

        // Placeholder for AJAX endpoint to set language
        // In a real application, you would create a file like ajax_set_language.php:
        /*
        <?php
        session_start();
        if (isset($_GET["lang"])) {
            $_SESSION["lang"] = ($_GET["lang"] === "ar") ? "ar" : "en";
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "message" => "Language not provided."]);
        }
        ?>
        */
    </script>
</body>
</html>


<style>
    /* General Body and Typography */
    body {
        font-family: 'Roboto', sans-serif; /* English font */
        margin: 0;
        padding: 0;
        background-color: #f4f7f6; /* Light background */
        color: #333;
        line-height: 1.6;
    }

    body[dir="rtl"] {
        font-family: 'Cairo', sans-serif; /* Arabic font */
        direction: rtl;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Header */
    .main-header {
        background-color: #ffffff;
        padding: 15px 0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .main-header .container {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo a {
        font-size: 28px;
        font-weight: 700;
        color: #007bff; /* Blue from homepage */
        text-decoration: none;
    }

    .main-nav ul {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
    }

    .main-nav ul li {
        margin-left: 30px;
    }

    body[dir="rtl"] .main-nav ul li {
        margin-left: 0;
        margin-right: 30px;
    }

    .main-nav ul li a {
        text-decoration: none;
        color: #555;
        font-weight: 500;
        font-size: 17px;
        padding: 5px 0;
        transition: color 0.3s ease;
    }

    .main-nav ul li a:hover,
    .main-nav ul li a.active {
        color: #28a745; /* Green from homepage */
        border-bottom: 2px solid #28a745;
    }

    .lang-switcher a {
        color: #007bff !important;
        border-bottom: none !important;
        font-weight: 700 !important;
    }

    /* Hero Section */
    .hero-section {
        background: linear-gradient(to right, #007bff, #28a745); /* Blue to Green gradient */
        color: #ffffff;
        text-align: center;
        padding: 80px 20px;
        border-radius: 8px;
        margin: 30px auto;
        max-width: 1200px;
        box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2);
    }

    .hero-section h1 {
        font-size: 48px;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .hero-section p {
        font-size: 22px;
        margin-bottom: 30px;
        opacity: 0.9;
    }

    .btn {
        display: inline-block;
        padding: 12px 25px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 600;
        transition: background-color 0.3s ease, transform 0.2s ease;
        border: none;
        cursor: pointer;
        font-size: 16px;
    }

    .btn-primary {
        background-color: #ffffff;
        color: #007bff;
    }

    .btn-primary:hover {
        background-color: #e2e6ea;
        transform: translateY(-2px);
    }

    .btn-secondary {
        background-color: #28a745;
        color: #ffffff;
    }

    .btn-secondary:hover {
        background-color: #218838;
        transform: translateY(-2px);
    }

    /* Promotions Section */
    .promotions-section {
        padding: 50px 0;
    }

    .promotions-section h2 {
        text-align: center;
        font-size: 36px;
        color: #007bff;
        margin-bottom: 40px;
        position: relative;
    }

    .promotions-section h2::after {
        content: '';
        width: 80px;
        height: 4px;
        background-color: #28a745;
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        border-radius: 2px;
    }

    .promotions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
    }

    .promotion-card {
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    .promotion-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }

    .promotion-card .card-header {
        background-color: #007bff;
        color: #ffffff;
        padding: 20px;
        text-align: center;
    }

    .promotion-card .card-header h3 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
    }

    .promotion-card .card-body {
        padding: 20px;
        flex-grow: 1;
    }

    .promotion-card .card-body p {
        font-size: 16px;
        color: #666;
        margin-bottom: 15px;
    }

    .discount-info,
    .validity-info {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 15px;
    }

    .discount-info .label,
    .validity-info .label {
        font-weight: 600;
        color: #333;
    }

    .discount-info .code {
        background-color: #e9ecef;
        padding: 5px 10px;
        border-radius: 5px;
        font-family: 'Courier New', monospace;
        font-weight: 700;
        color: #dc3545; /* Red for emphasis */
    }

    .validity-info .date {
        color: #6c757d;
    }

    .promotion-card .card-footer {
        padding: 20px;
        background-color: #f8f9fa;
        text-align: center;
        border-top: 1px solid #eee;
    }

    .no-offers-message {
        text-align: center;
        font-size: 18px;
        color: #6c757d;
        padding: 50px 0;
    }

    /* Dashboard Widgets */
    .promotions-dashboard-widgets {
        background-color: #e9f7ef; /* Light green background */
        padding: 50px 0;
        margin-top: 40px;
        border-top: 1px solid #d4edda;
    }

    .promotions-dashboard-widgets h2 {
        text-align: center;
        font-size: 32px;
        color: #28a745;
        margin-bottom: 30px;
    }

    .widget-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
    }

    .widget-card {
        background-color: #ffffff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        text-align: center;
        transition: transform 0.2s ease;
    }

    .widget-card:hover {
        transform: translateY(-3px);
    }

    .widget-card h3 {
        font-size: 20px;
        color: #007bff;
        margin-bottom: 10px;
    }

    .widget-card .widget-value {
        font-size: 36px;
        font-weight: 700;
        color: #28a745;
    }

    /* Modern Form Design */
    .apply-discount-form-section {
        padding: 50px 0;
        background-color: #f0f8ff; /* Light blue background */
        margin-top: 40px;
        border-top: 1px solid #cce5ff;
    }

    .apply-discount-form-section h2 {
        text-align: center;
        font-size: 32px;
        color: #007bff;
        margin-bottom: 30px;
    }

    .modern-form {
        max-width: 500px;
        margin: 0 auto;
        background-color: #ffffff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
    }

    .form-group input[type="text"] {
        width: calc(100% - 20px);
        padding: 12px 10px;
        border: 1px solid #ced4da;
        border-radius: 5px;
        font-size: 16px;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-group input[type="text"]:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        outline: none;
    }

    .form-error {
        color: #dc3545;
        font-size: 14px;
        margin-top: 5px;
    }

    .modern-form .btn-primary {
        width: 100%;
        padding: 12px;
        font-size: 18px;
        background-color: #007bff;
        color: #ffffff;
    }

    .modern-form .btn-primary:hover {
        background-color: #0056b3;
    }

    /* Footer */
    .main-footer {
        background-color: #343a40; /* Dark background */
        color: #ffffff;
        text-align: center;
        padding: 25px 0;
        margin-top: 50px;
        font-size: 15px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .main-header .container {
            flex-direction: column;
        }

        .main-nav ul {
            margin-top: 15px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .main-nav ul li {
            margin: 0 15px 10px 15px;
        }

        body[dir="rtl"] .main-nav ul li {
            margin: 0 15px 10px 15px;
        }

        .hero-section {
            padding: 60px 15px;
        }

        .hero-section h1 {
            font-size: 36px;
        }

        .hero-section p {
            font-size: 18px;
        }

        .promotions-grid {
            grid-template-columns: 1fr;
        }

        .promotions-section h2 {
            font-size: 30px;
        }

        .widget-grid {
            grid-template-columns: 1fr;
        }

        .promotions-dashboard-widgets h2,
        .apply-discount-form-section h2 {
            font-size: 28px;
        }

        .modern-form {
            padding: 20px;
        }
    }

    @media (max-width: 480px) {
        .logo a {
            font-size: 24px;
        }

        .main-nav ul li {
            margin: 0 10px 10px 10px;
        }

        body[dir="rtl"] .main-nav ul li {
            margin: 0 10px 10px 10px;
        }

        .hero-section h1 {
            font-size: 30px;
        }

        .hero-section p {
            font-size: 16px;
        }

        .btn {
            padding: 10px 20px;
            font-size: 14px;
        }

        .promotion-card .card-header h3 {
            font-size: 20px;
        }

        .discount-info .code {
            font-size: 14px;
        }

        .widget-card h3 {
            font-size: 18px;
        }

        .widget-card .widget-value {
            font-size: 30px;
        }
    }
</style>