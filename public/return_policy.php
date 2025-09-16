<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- Configuration and Security --- //
// Define a constant for security checks (e.g., to prevent direct access to included files)
define("PRINTHUB_EGYPT", true);

// Set default language to English if not set
if (!isset($_SESSION["lang"])) {
    $_SESSION["lang"] = "en";
}

// Handle language switching if requested
// Input sanitization for GET parameter
if (isset($_GET["lang"])) {
    $requested_lang = htmlspecialchars($_GET["lang"], ENT_QUOTES, "UTF-8");
    if (in_array($requested_lang, ["en", "ar"])) {
        $_SESSION["lang"] = $requested_lang;
    }
}

$current_lang = $_SESSION["lang"];

// --- Database Connection (Placeholder) ---
// In a real application, this would connect to a database to fetch dynamic content.
// For a static policy page, we'll use an array for translations.
/*
function connect_db() {
    $servername = "localhost";
    $username = "username";
    $password = "password";
    $dbname = "printhub_db";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch(PDOException $e) {
        // Log error and display a user-friendly message
        error_log("Database connection failed: " . $e->getMessage());
        die("<h1>Service Unavailable</h1><p>We are currently experiencing technical difficulties. Please try again later.</p>");
    }
}
$conn = connect_db();
*/

// --- Translation Function ---
// This function would ideally fetch translations from a database or a more robust i18n system.
// For this example, we use a simple array.
function __($key, $lang) {
    $translations = [
        "en" => [
            "page_title" => "Return and Refund Policy",
            "return_eligibility_title" => "1. Eligibility for Returns",
            "return_eligibility_text_1" => "Items can be returned within 14 days from the date of delivery.",
            "return_eligibility_text_2" => "Items must be unused, in their original packaging, and with all tags attached.",
            "return_eligibility_text_3" => "Custom prints, digital products, and personalized items are not eligible for return.",
            "return_process_title" => "2. Return Process",
            "return_process_text_1" => "To initiate a return, please contact our customer service team via email or phone, or fill out our online return form.",
            "return_process_text_2" => "You will need to provide your order number and the reason for your return.",
            "return_process_text_3" => "Detailed shipping instructions for returning your items will be provided upon approval of your return request.",
            "refunds_title" => "3. Refunds",
            "refunds_text_1" => "Refunds will be processed within 7-10 business days after receiving and inspecting the returned items.",
            "refunds_text_2" => "Refunds will be issued to the original payment method used for the purchase.",
            "refunds_text_3" => "Shipping costs are non-refundable, and a partial refund may be issued if items are not returned in their original condition.",
            "exchanges_title" => "4. Exchanges",
            "exchanges_text_1" => "Exchanges are subject to product availability. Please contact customer service to inquire about exchanges.",
            "exchanges_text_2" => "The process for exchanging items will be similar to the return process.",
            "contact_info_title" => "5. Contact Information",
            "contact_info_text_1" => "For any questions regarding our return and refund policy, please contact us at:",
            "contact_info_email" => "support@printhubegypt.com",
            "contact_info_phone" => "+20 123 456 7890",
            "language_switcher_en" => "English",
            "language_switcher_ar" => "العربية",
            "home" => "Home",
            "about" => "About Us",
            "services" => "Services",
            "contact" => "Contact",
            "policy" => "Return Policy",
            "copyright" => "© 2025 PrintHub Egypt. All rights reserved.",
        ],
        "ar" => [
            "page_title" => "سياسة الإرجاع والاسترداد",
            "return_eligibility_title" => "1. أهلية الإرجاع",
            "return_eligibility_text_1" => "يمكن إرجاع المنتجات خلال 14 يومًا من تاريخ التسليم.",
            "return_eligibility_text_2" => "يجب أن تكون المنتجات غير مستخدمة، في عبوتها الأصلية، ومع جميع الملصقات المرفقة.",
            "return_eligibility_text_3" => "المطبوعات المخصصة والمنتجات الرقمية والمنتجات الشخصية غير مؤهلة للإرجاع.",
            "return_process_title" => "2. عملية الإرجاع",
            "return_process_text_1" => "لبدء عملية الإرجاع، يرجى الاتصال بفريق خدمة العملاء لدينا عبر البريد الإلكتروني أو الهاتف، أو ملء نموذج الإرجاع عبر الإنترنت.",
            "return_process_text_2" => "ستحتاج إلى تقديم رقم طلبك وسبب الإرجاع.",
            "return_process_text_3" => "سيتم توفير تعليمات الشحن التفصيلية لإرجاع منتجاتك عند الموافقة على طلب الإرجاع الخاص بك.",
            "refunds_title" => "3. استرداد الأموال",
            "refunds_text_1" => "سيتم معالجة استرداد الأموال في غضون 7-10 أيام عمل بعد استلام وفحص المنتجات المرتجعة.",
            "refunds_text_2" => "سيتم إصدار المبالغ المستردة إلى طريقة الدفع الأصلية المستخدمة للشراء.",
            "refunds_text_3" => "تكاليف الشحن غير قابلة للاسترداد، وقد يتم إصدار استرداد جزئي إذا لم يتم إرجاع المنتجات في حالتها الأصلية.",
            "exchanges_title" => "4. الاستبدال",
            "exchanges_text_1" => "تخضع عمليات الاستبدال لتوفر المنتج. يرجى الاتصال بخدمة العملاء للاستفسار عن الاستبدال.",
            "exchanges_text_2" => "ستكون عملية استبدال المنتجات مشابهة لعملية الإرجاع.",
            "contact_info_title" => "5. معلومات الاتصال",
            "contact_info_text_1" => "لأي أسئلة بخصوص سياسة الإرجاع والاسترداد لدينا، يرجى الاتصال بنا على:",
            "contact_info_email" => "support@printhubegypt.com",
            "contact_info_phone" => "+20 123 456 7890",
            "language_switcher_en" => "English",
            "language_switcher_ar" => "العربية",
            "home" => "الرئيسية",
            "about" => "من نحن",
            "services" => "خدماتنا",
            "contact" => "اتصل بنا",
            "policy" => "سياسة الإرجاع",
            "copyright" => "© 2025 PrintHub Egypt. جميع الحقوق محفوظة.",
        ],
    ];
    return $translations[$lang][$key] ?? $key;
}

// --- HTML Structure ---
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo ($current_lang == "ar" ? "rtl" : "ltr"); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __("page_title", $current_lang); ?> - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <!-- Favicon, Google Fonts, etc. would be included here -->
</head>
<body>
    <!-- Header Section - This would typically be an included file (e.g., header.php) -->
    <header>
        <nav class="main-nav">
            <div class="language-switcher">
                <a href="?lang=en" class="<?php echo ($current_lang == "en" ? "active" : ""); ?>"><?php echo __("language_switcher_en", $current_lang); ?></a>
                <a href="?lang=ar" class="<?php echo ($current_lang == "ar" ? "active" : ""); ?>"><?php echo __("language_switcher_ar", $current_lang); ?></a>
            </div>
            <ul>
                <li><a href="index.php"><?php echo __("home", $current_lang); ?></a></li>
                <li><a href="about.php"><?php echo __("about", $current_lang); ?></a></li>
                <li><a href="services.php"><?php echo __("services", $current_lang); ?></a></li>
                <li><a href="contact.php"><?php echo __("contact", $current_lang); ?></a></li>
                <li><a href="return_policy.php" class="active"><?php echo __("policy", $current_lang); ?></a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h1><?php echo __("page_title", $current_lang); ?></h1>

        <section class="policy-section">
            <h2><?php echo __("return_eligibility_title", $current_lang); ?></h2>
            <p><?php echo __("return_eligibility_text_1", $current_lang); ?></p>
            <p><?php echo __("return_eligibility_text_2", $current_lang); ?></p>
            <p><?php echo __("return_eligibility_text_3", $current_lang); ?></p>
        </section>

        <section class="policy-section">
            <h2><?php echo __("return_process_title", $current_lang); ?></h2>
            <p><?php echo __("return_process_text_1", $current_lang); ?></p>
            <p><?php echo __("return_process_text_2", $current_lang); ?></p>
            <p><?php echo __("return_process_text_3", $current_lang); ?></p>
        </section>

        <section class="policy-section">
            <h2><?php echo __("refunds_title", $current_lang); ?></h2>
            <p><?php echo __("refunds_text_1", $current_lang); ?></p>
            <p><?php echo __("refunds_text_2", $current_lang); ?></p>
            <p><?php echo __("refunds_text_3", $current_lang); ?></p>
        </section>

        <section class="policy-section">
            <h2><?php echo __("exchanges_title", $current_lang); ?></h2>
            <p><?php echo __("exchanges_text_1", $current_lang); ?></p>
            <p><?php echo __("exchanges_text_2", $current_lang); ?></p>
        </section>

        <section class="policy-section">
            <h2><?php echo __("contact_info_title", $current_lang); ?></h2>
            <p><?php echo __("contact_info_text_1", $current_lang); ?></p>
            <p>Email: <a href="mailto:<?php echo __("contact_info_email", $current_lang); ?>"><?php echo __("contact_info_email", $current_lang); ?></a></p>
            <p>Phone: <?php echo __("contact_info_phone", $current_lang); ?></p>
        </section>

        <!-- Example of a simple form with CSRF protection placeholder -->
        <?php /*
        // CSRF Token Generation (in a real app, this would be more robust)
        if (empty($_SESSION["csrf_token"])) {
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
        }
        $csrf_token = $_SESSION["csrf_token"];
        ?>
        <section class="contact-form-section">
            <h2>Have a Question?</h2>
            <form action="submit_question.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="5" required></textarea>
                <button type="submit">Send Question</button>
            </form>
        </section>
        <?php */ ?>

    </main>

    <!-- Footer Section - This would typically be an included file (e.g., footer.php) -->
    <footer>
        <p><?php echo __("copyright", $current_lang); ?></p>
    </footer>
</body>
</html>

