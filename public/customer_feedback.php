<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - Customer Feedback</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/customer_feedback.css">
    <script>
        function setLanguage(lang) {
            document.documentElement.lang = lang;
            if (lang === 'ar') {
                document.documentElement.dir = 'rtl';
                document.getElementById('pageTitle').innerText = 'مركز طباعة مصر - ملاحظات العملاء';
                document.getElementById('feedbackHeading').innerText = 'ملاحظات العملاء والدعم';
                document.getElementById('feedbackParagraph').innerText = 'نحن نقدر ملاحظاتك! يرجى استخدام النموذج أدناه لمشاركة أفكارك أو اقتراحاتك أو الإبلاغ عن أي مشكلات.';
                document.getElementById('nameLabel').innerText = 'اسمك:';
                document.getElementById('emailLabel').innerText = 'بريدك الإلكتروني:';
                document.getElementById('subjectLabel').innerText = 'الموضوع:';
                document.getElementById('messageLabel').innerText = 'رسالتك:';
                document.getElementById('attachmentLabel').innerText = 'إرفاق ملف (اختياري):';
                document.getElementById('submitBtn').innerText = 'إرسال الملاحظات';
                document.getElementById('footerText').innerText = '© 2025 مركز طباعة مصر. جميع الحقوق محفوظة.';
            } else {
                document.documentElement.dir = 'ltr';
                document.getElementById('pageTitle').innerText = 'PrintHub Egypt - Customer Feedback';
                document.getElementById('feedbackHeading').innerText = 'Customer Feedback & Support';
                document.getElementById('feedbackParagraph').innerText = 'We value your feedback! Please use the form below to share your thoughts, suggestions, or report any issues.';
                document.getElementById('nameLabel').innerText = 'Your Name:';
                document.getElementById('emailLabel').innerText = 'Your Email:';
                document.getElementById('subjectLabel').innerText = 'Subject:';
                document.getElementById('messageLabel').innerText = 'Your Message:';
                document.getElementById('attachmentLabel').innerText = 'Attach File (Optional):';
                document.getElementById('submitBtn').innerText = 'Submit Feedback';
                document.getElementById('footerText').innerText = '© 2025 PrintHub Egypt. All rights reserved.';
            }
        }
        // Set default language based on browser or user preference
        document.addEventListener('DOMContentLoaded', () => {
            const userLang = navigator.language || navigator.userLanguage;
            if (userLang.startsWith('ar')) {
                setLanguage('ar');
            } else {
                setLanguage('en');
            }
        });
    </script>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="#" class="logo">PrintHub Egypt</a>
                <ul class="nav-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Feedback</a></li>
                </ul>
                <div class="language-switcher">
                    <button onclick="setLanguage('en')">English</button>
                    <button onclick="setLanguage('ar')">العربية</button>
                </div>
            </div>
        </nav>
    </header>

    <main class="container">
        <section class="feedback-section">
            <h1 id="feedbackHeading">Customer Feedback & Support</h1>
            <p id="feedbackParagraph">We value your feedback! Please use the form below to share your thoughts, suggestions, or report any issues.</p>

            <div class="form-container">
                <form action="process_feedback.php" method="POST" class="feedback-form" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php session_start(); echo htmlspecialchars($_SESSION["csrf_token"] ?? ""); ?>">
                    <div class="form-group">
                        <label for="name" id="nameLabel">Your Name:</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email" id="emailLabel">Your Email:</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="subject" id="subjectLabel">Subject:</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>
                    <div class="form-group">
                        <label for="message" id="messageLabel">Your Message:</label>
                        <textarea id="message" name="message" rows="8" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="attachment" id="attachmentLabel">Attach File (Optional):</label>
                        <input type="file" id="attachment" name="attachment">
                    </div>
                    <button type="submit" class="btn-submit" id="submitBtn">Submit Feedback</button>
                </form>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p id="footerText">&copy; 2025 PrintHub Egypt. All rights reserved.</p>
            <div class="social-links">
                <a href="#">Facebook</a>
                <a href="#">Twitter</a>
                <a href="#">Instagram</a>
            </div>
        </div>
    </footer>
    <script src="../assets/js/customer_feedback.js"></script>
</body>
</html>