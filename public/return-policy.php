<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Placeholder for language detection and loading
// Assume a function like `loadLanguage()` exists which sets up $_SESSION['lang'] and includes language files
// For now, we'll default to English and provide a simple toggle.
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en';
$direction = ($current_lang == 'ar') ? 'rtl' : 'ltr';

// Placeholder for database connection (assuming it's handled by an included config file)
// include_once 'config/database.php'; // Example path

// Placeholder for authentication check
// include_once 'includes/auth.php'; // Example path

// Placeholder for common functions
// include_once 'includes/functions.php'; // Example path

?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Policy - PrintHub Egypt</title>
    <!-- Favicon -->
    <link rel="icon" href="../assets/images/favicon.ico" type="image/x-icon">
    <!-- Main CSS file - consistent with existing pages -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <!-- Custom CSS for this page (if any) -->
    <link rel="stylesheet" href="../assets/css/return-policy.css">
    <!-- Google Fonts (example, adjust as needed for existing typography) -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for icons (example, adjust as needed) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="<?php echo $direction; ?>-layout">
    <!-- Placeholder for Header (consistent with existing pages) -->
    <?php // include_once 'includes/header.php'; ?>
    <header class="main-header">
        <div class="container">
            <div class="logo">
                <a href="index.php"><img src="../assets/images/logo.png" alt="PrintHub Egypt Logo"></a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php"><?php echo ($current_lang == 'ar') ? 'الرئيسية' : 'Home'; ?></a></li>
                    <li><a href="about.php"><?php echo ($current_lang == 'ar') ? 'عنا' : 'About Us'; ?></a></li>
                    <li><a href="services.php"><?php echo ($current_lang == 'ar') ? 'خدماتنا' : 'Services'; ?></a></li>
                    <li><a href="contact.php"><?php echo ($current_lang == 'ar') ? 'اتصل بنا' : 'Contact'; ?></a></li>
                    <li><a href="return-policy.php" class="active"><?php echo ($current_lang == 'ar') ? 'سياسة الإرجاع' : 'Return Policy'; ?></a></li>
                </ul>
            </nav>
            <div class="lang-switcher">
                <a href="?lang=en" class="<?php echo ($current_lang == 'en') ? 'active' : ''; ?>">EN</a> |
                <a href="?lang=ar" class="<?php echo ($current_lang == 'ar') ? 'active' : ''; ?>">AR</a>
            </div>
            <div class="mobile-menu-toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </header>

    <main class="container content-area">
        <h1 class="page-title"><?php echo ($current_lang == 'ar') ? 'سياسة الإرجاع والاسترداد' : 'Return and Refund Policy'; ?></h1>
        
        <section class="return-policy-section">
            <p><?php echo ($current_lang == 'ar') ? 'في PrintHub Egypt، نسعى جاهدين لضمان رضاكم التام عن جميع مشترياتكم. إذا لم تكن راضيًا تمامًا عن طلبك، فنحن هنا للمساعدة.' : 'At PrintHub Egypt, we strive to ensure your complete satisfaction with all your purchases. If you are not entirely satisfied with your order, we are here to help.'; ?></p>

            <h2><?php echo ($current_lang == 'ar') ? '1. سياسة الإرجاع' : '1. Return Policy'; ?></h2>
            <p><?php echo ($current_lang == 'ar') ? 'يمكن إرجاع معظم المنتجات الجديدة غير المفتوحة في غضون 30 يومًا من التسليم لاسترداد كامل المبلغ. يجب أن تكون المنتجات في حالتها الأصلية وتغليفها الأصلي.' : 'Most new, unopened items can be returned within 30 days of delivery for a full refund. Items must be in their original condition and original packaging.'; ?></p>
            <ul>
                <li><strong><?php echo ($current_lang == 'ar') ? 'المنتجات المخصصة:' : 'Customized Products:'; ?></strong> <?php echo ($current_lang == 'ar') ? 'نظرًا لطبيعتها المخصصة، لا يمكن إرجاع المنتجات المخصصة إلا إذا كانت معيبة أو تالفة عند الوصول، أو إذا كان هناك خطأ في الطباعة من جانبنا.' : 'Due to their personalized nature, customized products can only be returned if they are defective, damaged upon arrival, or if there is a printing error on our part.'; ?></li>
                <li><strong><?php echo ($current_lang == 'ar') ? 'المنتجات غير القابلة للإرجاع:' : 'Non-Returnable Items:'; ?></strong> <?php echo ($current_lang == 'ar') ? 'بطاقات الهدايا، والمنتجات الرقمية القابلة للتنزيل، وبعض عناصر الصحة والعناية الشخصية غير قابلة للإرجاع.' : 'Gift cards, downloadable digital products, and some health and personal care items are non-returnable.'; ?></li>
            </ul>

            <h2><?php echo ($current_lang == 'ar') ? '2. إجراءات الإرجاع' : '2. Return Procedures'; ?></h2>
            <p><?php echo ($current_lang == 'ar') ? 'لإرجاع منتج، يرجى اتباع الخطوات التالية:' : 'To return an item, please follow these steps:'; ?></p>
            <ol>
                <li><strong><?php echo ($current_lang == 'ar') ? 'الاتصال بخدمة العملاء:' : 'Contact Customer Service:'; ?></strong> <?php echo ($current_lang == 'ar') ? 'يرجى الاتصال بفريق خدمة العملاء لدينا في غضون 7 أيام من استلام طلبك لبدء عملية الإرجاع. يمكنك التواصل معنا عبر الهاتف أو البريد الإلكتروني.' : 'Please contact our customer service team within 7 days of receiving your order to initiate the return process. You can reach us via phone or email.'; ?></li>
                <li><strong><?php echo ($current_lang == 'ar') ? 'توفير تفاصيل الطلب:' : 'Provide Order Details:'; ?></strong> <?php echo ($current_lang == 'ar') ? 'كن مستعدًا لتقديم رقم طلبك، ووصفًا للمنتج الذي ترغب في إرجاعه، وسبب الإرجاع.' : 'Be prepared to provide your order number, a description of the item you wish to return, and the reason for the return.'; ?></li>
                <li><strong><?php echo ($current_lang == 'ar') ? 'تلقي تعليمات الإرجاع:' : 'Receive Return Instructions:'; ?></strong> <?php echo ($current_lang == 'ar') ? 'بعد مراجعة طلبك، سنزودك بتعليمات مفصلة حول كيفية إرجاع المنتج، بما في ذلك عنوان الشحن وأي مستندات ضرورية.' : 'After reviewing your request, we will provide you with detailed instructions on how to return the item, including the shipping address and any necessary documentation.'; ?></li>
                <li><strong><?php echo ($current_lang == 'ar') ? 'شحن المنتج:' : 'Ship the Item:'; ?></strong> <?php echo ($current_lang == 'ar') ? 'يجب عليك شحن المنتج المرتجع في غضون 14 يومًا من استلام تعليمات الإرجاع. نوصي باستخدام خدمة شحن قابلة للتتبع.' : 'You must ship the returned item within 14 days of receiving return instructions. We recommend using a trackable shipping service.'; ?></li>
            </ol>

            <h2><?php echo ($current_lang == 'ar') ? '3. سياسة الاسترداد' : '3. Refund Policy'; ?></h2>
            <p><?php echo ($current_lang == 'ar') ? 'بمجرد استلامنا وفحصنا للمنتج المرتجع، سنرسل لك بريدًا إلكترونيًا لإعلامك بأننا قد استلمنا المنتج المرتجع. سنقوم أيضًا بإعلامك بالموافقة أو الرفض على استرداد أموالك.' : 'Once your return is received and inspected, we will send you an email to notify you that we have received your returned item. We will also notify you of the approval or rejection of your refund.'; ?></p>
            <ul>
                <li><strong><?php echo ($current_lang == 'ar') ? 'المبالغ المستردة المعتمدة:' : 'Approved Refunds:'; ?></strong> <?php echo ($current_lang == 'ar') ? 'إذا تمت الموافقة على استرداد أموالك، فستتم معالجة المبلغ المسترد، وسيتم تطبيق رصيد تلقائيًا على بطاقة الائتمان الخاصة بك أو طريقة الدفع الأصلية، في غضون عدد معين من الأيام.' : 'If you are approved, then your refund will be processed, and a credit will automatically be applied to your credit card or original method of payment, within a certain amount of days.'; ?></li>
                <li><strong><?php echo ($current_lang == 'ar') ? 'المبالغ المستردة المتأخرة أو المفقودة:' : 'Late or Missing Refunds:'; ?></strong> <?php echo ($current_lang == 'ar') ? 'إذا لم تستلم المبلغ المسترد بعد، فتحقق أولاً من حسابك المصرفي مرة أخرى. ثم اتصل بشركة بطاقة الائتمان الخاصة بك، فقد يستغرق الأمر بعض الوقت قبل نشر المبلغ المسترد رسميًا. بعد ذلك، اتصل بالمصرف الذي تتعامل معه. غالبًا ما يكون هناك بعض وقت المعالجة قبل نشر المبلغ المسترد. إذا كنت قد فعلت كل هذا ولم تستلم المبلغ المسترد بعد، فيرجى الاتصال بنا.' : 'If you haven’t received a refund yet, first check your bank account again. Then contact your credit card company, it may take some time before your refund is officially posted. Next contact your bank. There is often some processing time before a refund is posted. If you’ve done all of this and you still have not received your refund yet, please contact us.'; ?></li>
            </ul>

            <h2><?php echo ($current_lang == 'ar') ? '4. تكاليف الشحن' : '4. Shipping Costs'; ?></h2>
            <p><?php echo ($current_lang == 'ar') ? 'ستكون مسؤولاً عن دفع تكاليف الشحن الخاصة بك لإرجاع المنتج الخاص بك. تكاليف الشحن غير قابلة للاسترداد. إذا استلمت مبلغًا مستردًا، فسيتم خصم تكلفة الشحن المرتجع من المبلغ المسترد.' : 'You will be responsible for paying for your own shipping costs for returning your item. Shipping costs are non-refundable. If you receive a refund, the cost of return shipping will be deducted from your refund.'; ?></p>

            <h2><?php echo ($current_lang == 'ar') ? '5. اتصل بنا' : '5. Contact Us'; ?></h2>
            <p><?php echo ($current_lang == 'ar') ? 'إذا كان لديك أي أسئلة حول كيفية إرجاع المنتج الخاص بك إلينا، فاتصل بنا على:' : 'If you have any questions on how to return your item to us, contact us at:'; ?></p>
            <p><strong><?php echo ($current_lang == 'ar') ? 'البريد الإلكتروني:' : 'Email:'; ?></strong> support@printhubegypt.com</p>
            <p><strong><?php echo ($current_lang == 'ar') ? 'الهاتف:' : 'Phone:'; ?></strong> +20 123 456 7890</p>
        </section>

    </main>

    <!-- Placeholder for Footer (consistent with existing pages) -->
    <?php // include_once 'includes/footer.php'; ?>
    <footer class="main-footer">
        <div class="container">
            <div class="footer-links">
                <ul>
                    <li><a href="about.php"><?php echo ($current_lang == 'ar') ? 'عنا' : 'About Us'; ?></a></li>
                    <li><a href="privacy-policy.php"><?php echo ($current_lang == 'ar') ? 'سياسة الخصوصية' : 'Privacy Policy'; ?></a></li>
                    <li><a href="terms-of-service.php"><?php echo ($current_lang == 'ar') ? 'شروط الخدمة' : 'Terms of Service'; ?></a></li>
                    <li><a href="contact.php"><?php echo ($current_lang == 'ar') ? 'اتصل بنا' : 'Contact'; ?></a></li>
                </ul>
            </div>
            <div class="social-media">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
            <p class="copyright">&copy; <?php echo date('Y'); ?> PrintHub Egypt. <?php echo ($current_lang == 'ar') ? 'جميع الحقوق محفوظة.' : 'All rights reserved.'; ?></p>
        </div>
    </footer>

    <!-- Main JavaScript file - consistent with existing pages -->
    <script src="../assets/js/main.js"></script>
    <!-- Custom JavaScript for this page (if any) -->
    <script src="../assets/js/return-policy.js"></script>
    <script>
        // Basic language switching logic for demonstration
        document.addEventListener('DOMContentLoaded', function() {
            const langSwitcherLinks = document.querySelectorAll('.lang-switcher a');
            langSwitcherLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const newLang = this.getAttribute('href').split('=')[1];
                    // In a real system, this would trigger a server-side update to $_SESSION['lang']
                    // and then reload the page or update content via AJAX.
                    window.location.href = window.location.pathname + '?lang=' + newLang;
                });
            });

            // Mobile menu toggle
            const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
            const mainNav = document.querySelector('.main-nav');
            if (mobileMenuToggle) {
                mobileMenuToggle.addEventListener('click', function() {
                    mainNav.classList.toggle('active');
                });
            }
        });
    </script>
</body>
</html>