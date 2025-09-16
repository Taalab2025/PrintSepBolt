<?php
// Start session management
session_start();

// Placeholder for configuration file - assuming it's in a common 'config' directory or parent directory
// In a real system, this would contain database credentials, site settings, etc.
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php'; // Placeholder for common functions
require_once __DIR__ . '/../includes/db_connection.php'; // Placeholder for database connection

// Initialize language and direction
$current_lang = $_SESSION['lang'] ?? 'en'; // Default to English
$direction = ($current_lang === 'ar') ? 'rtl' : 'ltr';

// Set page title based on language
$page_titles = [
    'en' => 'Forgot Password - PrintHub Egypt',
    'ar' => 'نسيت كلمة المرور - برنت هب مصر'
];
$page_title = $page_titles[$current_lang];

// Handle language switching if requested via GET parameter (for initial load or direct link)
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'])) {
    $current_lang = $_GET['lang'];
    $_SESSION['lang'] = $current_lang;
    $direction = ($current_lang === 'ar') ? 'rtl' : 'ltr';
    // Redirect to clean URL after setting language to avoid persistent GET param
    header('Location: forgot-password.php');
    exit();
}

// Placeholder for form submission and email verification logic
$response_message = '';
$response_type = ''; // 'success' or 'error'

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response_message = ($current_lang === 'ar') ? 'البريد الإلكتروني غير صالح.' : 'Invalid email address.';
        $response_type = 'error';
    } else {
        try {
            // Use the PDO connection from db_connection.php
            $pdo = connect_db(); // Assuming connect_db() returns a PDO object

            // Check if email exists in the database
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Generate a unique token
                $token = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', strtotime('+1 hour')); // Token valid for 1 hour
                $user_id = $user['id'];

                // Store token in database (create a password_resets table if not exists)
                // Example table structure: id, user_id, token, expires_at
                $stmt = $pdo->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (:user_id, :token, :expires)");
                $stmt->execute([':user_id' => $user_id, ':token' => $token, ':expires' => $expires]);

                // Send email with reset link
                $reset_link = "http://yourdomain.com/reset-password.php?token=" . $token . "&email=" . urlencode($email);
                $subject = ($current_lang === 'ar') ? 'إعادة تعيين كلمة المرور' : 'Password Reset';
                $body = ($current_lang === 'ar') ? 
                    "لقد طلبت إعادة تعيين كلمة المرور الخاصة بك. يرجى النقر على الرابط التالي لإعادة تعيينها: " . $reset_link : 
                    "You have requested a password reset. Please click the following link to reset your password: " . $reset_link;
                
                // Placeholder for email sending function
                send_email($email, $subject, $body); // Using the placeholder function

                $response_message = ($current_lang === 'ar') ? 'تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني.' : 'A password reset link has been sent to your email address.';
                $response_type = 'success';
            } else {
                $response_message = ($current_lang === 'ar') ? 'لا يوجد حساب بهذا البريد الإلكتروني.' : 'No account found with that email address.';
                $response_type = 'error';
            }
        } catch (PDOException $e) {
            // Log error and display a generic message
            error_log("Database error: " . $e->getMessage());
            $response_message = ($current_lang === 'ar') ? 'حدث خطأ في النظام. يرجى المحاولة مرة أخرى لاحقًا.' : 'A system error occurred. Please try again later.';
            $response_type = 'error';
        }
    }

    // If it's an AJAX request, return JSON response
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => $response_type,
            'message' => $response_message
        ]);
        exit();
    }
}

// Include header and footer (assuming they are separate files for consistency)
// These files should handle the navigation, branding, and common elements.
// They should also respect the $current_lang and $direction variables.
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <!-- Placeholder for existing CSS -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/forgot-password.css"> <!-- Specific CSS for this page -->
    <!-- Placeholder for existing JS -->
    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/forgot-password.js"></script> <!-- Specific JS for this page -->
</head>
<body>
    <?php 
    // Placeholder for header inclusion. In a real system, this would be a separate file.
    // include __DIR__ . '/../includes/header.php'; 
    ?>
    <!-- Header Placeholder -->
    <header class="main-header">
        <!-- Content from existing header.php or similar -->
        <div class="container">
            <div class="logo">PrintHub Egypt</div>
            <nav class="main-nav">
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Login</a></li>
                    <li><a href="#">Register</a></li>
                    <li class="lang-switcher">
                        <a href="#" data-lang="en">EN</a>
                        <a href="#" data-lang="ar">AR</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container forgot-password-page">
        <section class="forgot-password-section">
            <h1 class="page-title">Forgot Your Password?</h1>
            <p class="page-description">Enter your email address below and we'll send you a link to reset your password.</p>

            <form id="forgotPasswordForm" class="form-card">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="your.email@example.com" required>
                    <div class="error-message" id="emailError"></div>
                </div>
                <button type="submit" class="btn btn-primary">Send Reset Link</button>
            </form>

            <div id="responseMessage" class="response-message"></div>

            <p class="back-to-login"><a href="login.php">Back to Login</a></p>
        </section>
    </main>

    <?php 
    // Placeholder for footer inclusion. In a real system, this would be a separate file.
    // include __DIR__ . '/../includes/footer.php'; 
    ?>
    <!-- Footer Placeholder -->
    <footer class="main-footer">
        <!-- Content from existing footer.php or similar -->
        <div class="container">
            <p>&copy; 2025 PrintHub Egypt. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Client-side language switching for demonstration. Server-side would handle actual content.
        document.documentElement.lang = '<?php echo $current_lang; ?>';
        document.documentElement.dir = '<?php echo $direction; ?>';
        document.title = '<?php echo $page_title; ?>';

        // Update text content based on language
        const translations = {
            en: {
                pageTitle: 'Forgot Your Password?',
                pageDescription: 'Enter your email address below and we\'ll send you a link to reset your password.',
                emailLabel: 'Email Address',
                emailPlaceholder: 'your.email@example.com',
                sendLinkBtn: 'Send Reset Link',
                backToLogin: 'Back to Login',
                invalidEmail: 'Invalid email address.',
                noAccount: 'No account found with that email address.',
                resetLinkSent: 'A password reset link has been sent to your email address.',
                systemError: 'A system error occurred. Please try again later.'
            },
            ar: {
                pageTitle: 'نسيت كلمة المرور؟',
                pageDescription: 'أدخل عنوان بريدك الإلكتروني أدناه وسنرسل لك رابطًا لإعادة تعيين كلمة المرور.',
                emailLabel: 'عنوان البريد الإلكتروني',
                emailPlaceholder: 'بريدك.الإلكتروني@مثال.كوم',
                sendLinkBtn: 'إرسال رابط إعادة التعيين',
                backToLogin: 'العودة لتسجيل الدخول',
                invalidEmail: 'البريد الإلكتروني غير صالح.',
                noAccount: 'لا يوجد حساب بهذا البريد الإلكتروني.',
                resetLinkSent: 'تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني.',
                systemError: 'حدث خطأ في النظام. يرجى المحاولة مرة أخرى لاحقًا.'
            }
        };

        function updateContent(lang) {
            const t = translations[lang];
            document.querySelector('.page-title').textContent = t.pageTitle;
            document.querySelector('.page-description').textContent = t.pageDescription;
            document.querySelector('label[for="email"]').textContent = t.emailLabel;
            document.querySelector('#email').placeholder = t.emailPlaceholder;
            document.querySelector('.btn-primary').textContent = t.sendLinkBtn;
            document.querySelector('.back-to-login a').textContent = t.backToLogin;

            // Update response message if present
            const responseMessageElement = document.getElementById('responseMessage');
            if (responseMessageElement.dataset.messageKey) {
                responseMessageElement.textContent = t[responseMessageElement.dataset.messageKey];
            }
        }

        // Initial content update based on server-set language
        updateContent('<?php echo $current_lang; ?>');

        document.querySelectorAll('.lang-switcher a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const lang = this.dataset.lang;
                // This would typically trigger a server-side language change and page reload
                // For this example, we'll update client-side and redirect to simulate server behavior
                window.location.href = `forgot-password.php?lang=${lang}`;
            });
        });

        // Display server-side response message
        const serverResponseMessage = '<?php echo $response_message; ?>';
        const serverResponseType = '<?php echo $response_type; ?>';
        if (serverResponseMessage) {
            const responseMessageElement = document.getElementById('responseMessage');
            responseMessageElement.textContent = serverResponseMessage;
            responseMessageElement.className = `response-message ${serverResponseType}`;
            responseMessageElement.style.display = 'block';

            // Map server messages to translation keys for client-side updates
            let messageKey = '';
            if (serverResponseMessage.includes('Invalid email')) messageKey = 'invalidEmail';
            else if (serverResponseMessage.includes('No account')) messageKey = 'noAccount';
            else if (serverResponseMessage.includes('reset link has been sent')) messageKey = 'resetLinkSent';
            else if (serverResponseMessage.includes('system error')) messageKey = 'systemError';
            responseMessageElement.dataset.messageKey = messageKey;
        }

        // AJAX form submission
        document.getElementById('forgotPasswordForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const emailError = document.getElementById('emailError');
            const responseMessage = document.getElementById('responseMessage');

            emailError.textContent = '';
            responseMessage.textContent = '';
            responseMessage.className = 'response-message';
            responseMessage.style.display = 'none';

            if (!email) {
                emailError.textContent = translations['<?php echo $current_lang; ?>'].invalidEmail;
                return;
            }

            // Simulate AJAX request
            fetch('forgot-password.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest' // Indicate AJAX request
                },
                body: `email=${encodeURIComponent(email)}`
            })
            .then(response => response.json()) // Expect JSON response
            .then(data => {
                if (data.status === 'success') {
                    responseMessage.textContent = data.message;
                    responseMessage.className = 'response-message success';
                    responseMessage.style.display = 'block';
                    document.getElementById('email').value = ''; // Clear email field
                } else {
                    responseMessage.textContent = data.message;
                    responseMessage.className = 'response-message error';
                    responseMessage.style.display = 'block';
                }
                // No need to call updateContent here as the message is directly from server
            })
            .catch(error => {
                console.error('Error:', error);
                responseMessage.textContent = translations['<?php echo $current_lang; ?>'].systemError;
                responseMessage.className = 'response-message error';
                responseMessage.style.display = 'block';
            });
        });
    </script>
</body>
</html>
