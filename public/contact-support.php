<?php
session_start();
require_once 'config.php'; // Include database configuration

// Basic CSRF protection
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en');
$_SESSION['lang'] = $lang;

$messages = [
    'en' => [
        'title' => 'Contact Support - PrintHub Egypt',
        'home' => 'Home',
        'about_us' => 'About Us',
        'portfolio' => 'Portfolio',
        'contact_support' => 'Contact Support',
        'hero_title' => 'How can we help you today?',
        'hero_subtitle' => 'Submit a support ticket or find answers to common questions.',
        'submit_ticket_heading' => 'Submit a Support Ticket',
        'your_name' => 'Your Name:',
        'your_email' => 'Your Email:',
        'subject' => 'Subject:',
        'message' => 'Message:',
        'priority' => 'Priority:',
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'submit_button' => 'Submit Ticket',
        'faq_heading' => 'Frequently Asked Questions',
        'faq_q1' => 'Q: How do I track my order?',
        'faq_a1' => 'A: You can track your order by logging into your account and visiting the \'Order History\' section.',
        'faq_q2' => 'Q: What are your operating hours?',
        'faq_a2' => 'A: Our support team is available from 9 AM to 6 PM EEST, Sunday to Thursday.',
        'footer_text' => '&copy; 2025 PrintHub Egypt. All rights reserved.',
        'submission_success' => 'Your ticket has been submitted successfully!',
        'submission_error' => 'There was an error submitting your ticket. Please try again.',
        'invalid_csrf' => 'Invalid CSRF token. Please try again.',
        'validation_error' => 'Please fill in all required fields and provide a valid email address.',
        'english' => 'English',
        'arabic' => 'العربية',
    ],
    'ar' => [
        'title' => 'الدعم الفني - برنت هب مصر',
        'home' => 'الرئيسية',
        'about_us' => 'من نحن',
        'portfolio' => 'أعمالنا',
        'contact_support' => 'الدعم الفني',
        'hero_title' => 'كيف يمكننا مساعدتك اليوم؟',
        'hero_subtitle' => 'أرسل طلب دعم فني أو ابحث عن إجابات للأسئلة الشائعة.',
        'submit_ticket_heading' => 'إرسال طلب دعم فني',
        'your_name' => 'اسمك:',
        'your_email' => 'بريدك الإلكتروني:',
        'subject' => 'الموضوع:',
        'message' => 'الرسالة:',
        'priority' => 'الأولوية:',
        'low' => 'منخفضة',
        'medium' => 'متوسطة',
        'high' => 'عالية',
        'submit_button' => 'إرسال الطلب',
        'faq_heading' => 'الأسئلة الشائعة',
        'faq_q1' => 'س: كيف أتتبع طلبي؟',
        'faq_a1' => 'ج: يمكنك تتبع طلبك عن طريق تسجيل الدخول إلى حسابك وزيارة قسم \'سجل الطلبات\'.',
        'faq_q2' => 'س: ما هي ساعات عملكم؟',
        'faq_a2' => 'ج: فريق الدعم لدينا متاح من الساعة 9 صباحًا حتى 6 مساءً بتوقيت شرق أوروبا، من الأحد إلى الخميس.',
        'footer_text' => '&copy; 2025 برنت هب مصر. جميع الحقوق محفوظة.',
        'submission_success' => 'تم إرسال طلبك بنجاح!',
        'submission_error' => 'حدث خطأ أثناء إرسال طلبك. يرجى المحاولة مرة أخرى.',
        'invalid_csrf' => 'رمز CSRF غير صالح. يرجى المحاولة مرة أخرى.',
        'validation_error' => 'يرجى ملء جميع الحقول المطلوبة وتقديم عنوان بريد إلكتروني صالح.',
        'english' => 'English',
        'arabic' => 'العربية',
    ]
];

$current_messages = $messages[$lang];

$form_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF token validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $form_message = '<p style="color: red;">' . $current_messages['invalid_csrf'] . '</p>';
    } else {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $subject = trim($_POST['subject']);
        $message = trim($_POST['message']);
        $priority = trim($_POST['priority']);

        // Input validation
        if (empty($name) || empty($email) || empty($subject) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $form_message = '<p style="color: red;">' . $current_messages['validation_error'] . '</p>';
        } else {
            try {
                $conn = connectDB();
                $stmt = $conn->prepare("INSERT INTO tickets (user_id, subject, message, status) VALUES (:user_id, :subject, :message, :status)");
                // For demonstration, user_id is hardcoded. In a real system, this would come from authenticated session.
                $user_id = 1; // Assuming a logged-in user with ID 1
                $status = 'open'; // Default status

                $stmt->bindParam(':user_id', $user_id);
                $stmt->bindParam(':subject', $subject);
                $stmt->bindParam(':message', $message);
                $stmt->bindParam(':status', $status);

                $stmt->execute();
                $form_message = '<p style="color: green;">' . $current_messages['submission_success'] . '</p>';
                // Clear form fields after successful submission
                $_POST = array(); 
            } catch (PDOException $e) {
                error_log("Ticket submission failed: " . $e->getMessage());
                $form_message = '<p style="color: red;">' . $current_messages['submission_error'] . '</p>';
            }
        }
    }
    // Regenerate CSRF token after submission to prevent resubmission issues
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo ($lang === 'ar' ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $current_messages['title']; ?></title>
    <!-- Existing CSS files from homepage -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.js">
    <!-- Custom CSS for contact-support page -->
    <style>
        /* Add custom styles here to match the blue/green color scheme and overall design */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #002060; /* Dark blue from homepage */
            color: white;
            padding: 10px 0;
            text-align: center;
        }
        .header .logo {
            font-size: 2em;
            font-weight: bold;
        }
        .navbar {
            background-color: #002060; /* Dark blue from homepage */
            padding: 10px 0;
        }
        .navbar ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
        }
        .navbar ul li {
            margin: 0 15px;
        }
        .navbar ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .hero-section {
            background-color: #003366; /* Slightly lighter blue */
            color: white;
            padding: 50px 20px;
            text-align: center;
        }
        .hero-section h1 {
            margin-bottom: 10px;
        }
        .contact-form-section {
            background-color: white;
            padding: 40px;
            margin-top: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .contact-form-section h2 {
            color: #002060;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        .form-group button {
            background-color: #007bff; /* Blue button */
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        .form-group button:hover {
            background-color: #0056b3;
        }
        .footer {
            background-color: #002060; /* Dark blue from homepage */
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 40px;
        }
        /* RTL support */
        html[dir="rtl"] body {
            direction: rtl;
            text-align: right;
        }
        html[dir="rtl"] .navbar ul {
            flex-direction: row-reverse;
        }
        html[dir="rtl"] .form-group label {
            text-align: right;
        }
        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .navbar ul {
                flex-direction: column;
            }
            .navbar ul li {
                margin: 5px 0;
            }
            .container {
                padding: 10px;
            }
            .contact-form-section {
                padding: 20px;
            }
        }
    </style>
</head>
<body class="<?php echo $lang; ?>">
    <div class="header">
        <div class="container">
            <div class="logo">PrintHub Egypt</div>
            <!-- Placeholder for language switcher -->
            <div class="lang-switcher">
                <a href="?lang=en" class="<?php echo ($lang === 'en' ? 'active' : ''); ?>"><?php echo $current_messages['english']; ?></a> | <a href="?lang=ar" class="<?php echo ($lang === 'ar' ? 'active' : ''); ?>"><?php echo $current_messages['arabic']; ?></a>
            </div>
        </div>
    </div>
    <nav class="navbar">
        <div class="container">
            <ul>
                <li><a href="index.php"><?php echo $current_messages['home']; ?></a></li>
                <li><a href="about.php"><?php echo $current_messages['about_us']; ?></a></li>
                <li><a href="portfolio.php"><?php echo $current_messages['portfolio']; ?></a></li>
                <li><a href="contact-support.php"><?php echo $current_messages['contact_support']; ?></a></li>
            </ul>
        </div>
    </nav>

    <div class="hero-section">
        <div class="container">
            <h1><?php echo $current_messages['hero_title']; ?></h1>
            <p><?php echo $current_messages['hero_subtitle']; ?></p>
        </div>
    </div>

    <div class="container">
        <div class="contact-form-section">
            <h2><?php echo $current_messages['submit_ticket_heading']; ?></h2>
            <?php echo $form_message; // Display form submission messages ?>
            <form action="" method="POST" id="supportForm">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="form-group">
                    <label for="name"><?php echo $current_messages['your_name']; ?></label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email"><?php echo $current_messages['your_email']; ?></label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="subject"><?php echo $current_messages['subject']; ?></label>
                    <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="message"><?php echo $current_messages['message']; ?></label>
                    <textarea id="message" name="message" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="priority"><?php echo $current_messages['priority']; ?></label>
                    <select id="priority" name="priority">
                        <option value="low" <?php echo (isset($_POST['priority']) && $_POST['priority'] == 'low') ? 'selected' : ''; ?>><?php echo $current_messages['low']; ?></option>
                        <option value="medium" <?php echo (isset($_POST['priority']) && $_POST['priority'] == 'medium') ? 'selected' : ''; ?>><?php echo $current_messages['medium']; ?></option>
                        <option value="high" <?php echo (isset($_POST['priority']) && $_POST['priority'] == 'high') ? 'selected' : ''; ?>><?php echo $current_messages['high']; ?></option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit"><?php echo $current_messages['submit_button']; ?></button>
                </div>
            </form>
            <div id="formMessage" style="text-align: center; margin-top: 20px;"></div>
        </div>

        <!-- Placeholder for Help/FAQ section -->
        <div class="contact-form-section" style="margin-top: 30px;">
            <h2><?php echo $current_messages['faq_heading']; ?></h2>
            <div class="faq-item">
                <h3><?php echo $current_messages['faq_q1']; ?></h3>
                <p><?php echo $current_messages['faq_a1']; ?></p>
            </div>
            <div class="faq-item">
                <h3><?php echo $current_messages['faq_q2']; ?></h3>
                <p><?php echo $current_messages['faq_a2']; ?></p>
            </div>
            <!-- More FAQs can be added here -->
        </div>
    </div>

    <div class="footer">
        <div class="container">
            <p><?php echo $current_messages['footer_text']; ?></p>
        </div>
    </div>

    <!-- Existing JS files from homepage -->
    <script src="http://cdnjs.cloudflare.com/ajax/libs/waypoints/2.0.3/waypoints.min.js"></script>
    <script src="JS/jquery.counterup.js"></script>
    <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    <!-- Custom JS for form handling and AJAX -->
    <script>
        // Language switching (client-side simulation) - now handled by PHP, but keeping for dynamic class/dir update
        document.querySelectorAll(".lang-switcher a").forEach(link => {
            link.addEventListener("click", function(event) {
                // Prevent default to allow PHP to handle the full page reload for language change
                // event.preventDefault(); 
                const lang = this.getAttribute("href").split("=")[1];
                document.body.className = lang;
                document.documentElement.setAttribute("dir", lang === "ar" ? "rtl" : "ltr");
                // Update active class for language links
                document.querySelectorAll(".lang-switcher a").forEach(l => l.classList.remove("active"));
                this.classList.add("active");
            });
        });

        // Clear form message after a few seconds if it's a success message
        window.onload = function() {
            const formMessageDiv = document.getElementById('formMessage');
            if (formMessageDiv && formMessageDiv.innerHTML.includes('green')) {
                setTimeout(() => {
                    formMessageDiv.innerHTML = '';
                }, 5000);
            }
        };
    </script>
</body>
</html>