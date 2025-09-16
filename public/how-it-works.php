<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include database configuration (assuming it\'s in a common config file)
require_once __DIR__ . \'/../config/database.php\';

// Include language configuration and functions
require_once __DIR__ . \'/../includes/lang.php\';

// Set current language (example, actual implementation might vary)
$lang = getCurrentLanguage(); // Function to get current language from session or cookie

// Load translations for the page
$translations = loadTranslations($lang, \'how_it_works\'); // Function to load translations

// Include header
require_once __DIR__ . \'/../includes/header.php\';
?>

<main class=\"how-it-works-page\">
    <section class=\"hero-section\">
        <div class=\"container\">
            <h1><?php echo $translations[\'how_it_works_title\']; ?></h1>
            <p><?php echo $translations[\'how_it_works_intro\']; ?></p>
        </div>
    </section>

    <section class=\"customer-process-section\">
        <div class=\"container\">
            <h2><?php echo $translations[\'for_customers_title\']; ?></h2>
            <div class=\"process-steps\">
                <div class=\"step\">
                    <h3><?php echo $translations[\'customer_step1_title\']; ?></h3>
                    <p><?php echo $translations[\'customer_step1_desc\']; ?></p>
                </div>
                <div class=\"step\">
                    <h3><?php echo $translations[\'customer_step2_title\']; ?></h3>
                    <p><?php echo $translations[\'customer_step2_desc\']; ?></p>
                </div>
                <div class=\"step\">
                    <h3><?php echo $translations[\'customer_step3_title\']; ?></h3>
                    <p><?php echo $translations[\'customer_step3_desc\']; ?></p>
                </div>
                <div class=\"step\">
                    <h3><?php echo $translations[\'customer_step4_title\']; ?></h3>
                    <p><?php echo $translations[\'customer_step4_desc\']; ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class=\"vendor-process-section bg-light\">
        <div class=\"container\">
            <h2><?php echo $translations[\'for_vendors_title\']; ?></h2>
            <div class=\"process-steps\">
                <div class=\"step\">
                    <h3><?php echo $translations[\'vendor_step1_title\']; ?></h3>
                    <p><?php echo $translations[\'vendor_step1_desc\']; ?></p>
                </div>
                <div class=\"step\">
                    <h3><?php echo $translations[\'vendor_step2_title\']; ?></h3>
                    <p><?php echo $translations[\'vendor_step2_desc\']; ?></p>
                </div>
                <div class=\"step\">
                    <h3><?php echo $translations[\'vendor_step3_title\']; ?></h3>
                    <p><?php echo $translations[\'vendor_step3_desc\']; ?></p>
                </div>
                <div class=\"step\">
                    <h3><?php echo $translations[\'vendor_step4_title\']; ?></h3>
                    <p><?php echo $translations[\'vendor_step4_desc\']; ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class=\"features-section\">
        <div class=\"container\">
            <h2><?php echo $translations[\'key_features_title\']; ?></h2>
            <ul>
                <li><?php echo $translations[\'feature_bilingual\']; ?></li>
                <li><?php echo $translations[\'feature_responsive\']; ?></li>
                <li><?php echo $translations[\'feature_secure\']; ?></li>
                <li><?php echo $translations[\'feature_wide_range\']; ?></li>
                <li><?php echo $translations[\'feature_transparent\']; ?></li>
                <li><?php echo $translations[\'feature_quality\']; ?></li>
            </ul>
        </div>
    </section>

    <section class=\"cta-section text-center\">
        <div class=\"container\">
            <h2><?php echo $translations[\'cta_title\']; ?></h2>
            <p><?php echo $translations[\'cta_customer_text\']; ?></p>
            <a href=\"/public/register.php\" class=\"btn btn-primary\"><?php echo $translations[\'cta_customer_button\']; ?></a>
            <p><?php echo $translations[\'cta_vendor_text\']; ?></p>
            <a href=\"/public/vendor-registration.php\" class=\"btn btn-secondary\"><?php echo $translations[\'cta_vendor_button\']; ?></a>
        </div>
    </section>
</main>

<?php
// Include footer
require_once __DIR__ . \'/../includes/footer.php\';
?>
