<?php
require_once __DIR__ . "/../config.php";

session_start();

// Determine language and set direction
$lang = $_GET["lang"] ?? "en"; // Default to English
if (!in_array($lang, ["en", "ar"])) {
    $lang = "en";
}
$dir = ($lang === "ar") ? "rtl" : "ltr";

// CSRF Protection
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";
$message_type = "";

// Text for bilingual support
$texts = [
    "en" => [
        "title" => "Forgot Password - PrintHub Egypt",
        "h2" => "Forgot Your Password?",
        "p_intro" => "Enter your email address below and we'll send you a link to reset your password.",
        "label_email" => "Email Address",
        "btn_send_link" => "Send Reset Link",
        "back_to_login" => "Back to Login",
        "msg_invalid_csrf" => "Invalid CSRF token.",
        "msg_invalid_email" => "Please enter a valid email address.",
        "msg_db_fail" => "Database connection failed. Please try again later.",
        "msg_reset_sent" => "A password reset link has been sent to your email address.",
        "msg_generic_reset_sent" => "If an account with that email exists, a password reset link has been sent.",
        "msg_send_fail" => "Could not generate or send reset link. Please try again."
    ],
    "ar" => [
        "title" => "نسيت كلمة المرور - برنت هب مصر",
        "h2" => "هل نسيت كلمة المرور؟",
        "p_intro" => "أدخل عنوان بريدك الإلكتروني أدناه وسنرسل لك رابطًا لإعادة تعيين كلمة المرور.",
        "label_email" => "عنوان البريد الإلكتروني",
        "btn_send_link" => "إرسال رابط إعادة التعيين",
        "back_to_login" => "العودة لتسجيل الدخول",
        "msg_invalid_csrf" => "رمز CSRF غير صالح.",
        "msg_invalid_email" => "الرجاء إدخال عنوان بريد إلكتروني صالح.",
        "msg_db_fail" => "فشل الاتصال بقاعدة البيانات. الرجاء المحاولة مرة أخرى لاحقًا.",
        "msg_reset_sent" => "تم إرسال رابط إعادة تعيين كلمة المرور إلى عنوان بريدك الإلكتروني.",
        "msg_generic_reset_sent" => "إذا كان هناك حساب بهذا البريد الإلكتروني، فقد تم إرسال رابط إعادة تعيين كلمة المرور.",
        "msg_send_fail" => "تعذر إنشاء أو إرسال رابط إعادة التعيين. الرجاء المحاولة مرة أخرى."
    ]
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST["csrf_token"]) || !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])) {
        $message = $texts[$lang]["msg_invalid_csrf"];
        $message_type = "error";
    } else {
        $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = $texts[$lang]["msg_invalid_email"];
            $message_type = "error";
        } else {
            // Simulate database connection
            if (connectDB()) {
                $user = getUserByEmail($email);

                if ($user) {
                    $token = createPasswordResetToken($user["id"], $email);
                    if ($token && sendPasswordResetEmail($email, $token)) {
                        $message = $texts[$lang]["msg_reset_sent"];
                        $message_type = "success";
                    } else {
                        $message = $texts[$lang]["msg_send_fail"];
                        $message_type = "error";
                    }
                } else {
                    // To prevent email enumeration, give a generic success message even if email not found
                    $message = $texts[$lang]["msg_generic_reset_sent"];
                    $message_type = "success";
                }
            } else {
                $message = $texts[$lang]["msg_db_fail"];
                $message_type = "error";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $texts[$lang]["title"]; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <!-- Language Switcher -->
        <div class="language-switcher">
            <a href="?lang=en" class="<?php echo ($lang === 'en') ? 'active' : ''; ?>">English</a> |
            <a href="?lang=ar" class="<?php echo ($lang === 'ar') ? 'active' : ''; ?>">العربية</a>
        </div>
        <!-- Navigation will go here -->
    </header>
    <main class="forgot-password-container">
        <div class="forgot-password-box">
            <h2><?php echo $texts[$lang]["h2"]; ?></h2>
            <p><?php echo $texts[$lang]["p_intro"]; ?></p>

            <?php if ($message): ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form action="forgot_password.php?lang=<?php echo $lang; ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION["csrf_token"]; ?>">
                <div class="form-group">
                    <label for="email"><?php echo $texts[$lang]["label_email"]; ?></label>
                    <input type="email" id="email" name="email" required>
                </div>
                <button type="submit" class="btn-primary"><?php echo $texts[$lang]["btn_send_link"]; ?></button>
            </form>
            <div class="back-to-login">
                <a href="login.php?lang=<?php echo $lang; ?>"><?php echo $texts[$lang]["back_to_login"]; ?></a>
            </div>
        </div>
    </main>
    <footer>
        <!-- Footer will go here -->
    </footer>
    <script src="../assets/js/script.js"></script>
</body>
</html>