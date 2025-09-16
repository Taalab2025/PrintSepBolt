<?php
// Start session first before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get language preference
$lang = $_SESSION['language'] ?? 'en';

// Handle login form submission
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = $lang === 'ar' ? 'يرجى ملء جميع الحقول' : 'Please fill in all fields';
    } else {
        // Simple demo login (replace with actual authentication)
        if ($email === 'admin@printhub.com' && $password === 'admin123') {
            $_SESSION['user_id'] = 1;
            $_SESSION['role'] = 'admin';
            $_SESSION['username'] = 'admin';
            $_SESSION['email'] = $email;
            header('Location: ../admin/dashboard.php');
            exit;
        } elseif ($email === 'vendor@example.com' && $password === 'vendor123') {
            $_SESSION['user_id'] = 2;
            $_SESSION['role'] = 'vendor';
            $_SESSION['username'] = 'demo_vendor';
            $_SESSION['email'] = $email;
            header('Location: ../vendor/dashboard.php');
            exit;
        } elseif ($email === 'customer@example.com' && $password === 'customer123') {
            $_SESSION['user_id'] = 3;
            $_SESSION['role'] = 'customer';
            $_SESSION['username'] = 'demo_customer';
            $_SESSION['email'] = $email;
            header('Location: ../customer/dashboard.php');
            exit;
        } else {
            $error = $lang === 'ar' ? 'بيانات الدخول غير صحيحة' : 'Invalid email or password';
        }
    }
}

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'];
    header("Location: ../$role/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang === 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang === 'ar' ? 'تسجيل الدخول - PrintHub Egypt' : 'Login - PrintHub Egypt'; ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1e40af;
            --primary-dark: #1e3a8a;
            --secondary: #059669;
            --accent: #dc2626;
            --warning: #d97706;
            --info: #0284c7;
            --light: #f8fafc;
            --dark: #1e293b;
            --white: #ffffff;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            
            --font-en: 'Inter', system-ui, -apple-system, sans-serif;
            --font-ar: 'Cairo', 'Noto Sans Arabic', sans-serif;
            
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            
            --radius-sm: 0.375rem;
            --radius: 0.5rem;
            --radius-md: 0.75rem;
            --radius-lg: 1rem;
            --radius-xl: 1.5rem;
            --radius-full: 9999px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-en);
            line-height: 1.6;
            color: var(--gray-800);
            background: linear-gradient(135deg, var(--primary) 0%, var(--info) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        body.ar {
            font-family: var(--font-ar);
            direction: rtl;
        }

        .login-container {
            background: var(--white);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
            width: 100%;
            max-width: 1000px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 600px;
        }

        .login-left {
            background: linear-gradient(135deg, var(--primary) 0%, var(--info) 100%);
            color: var(--white);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
        }

        .login-logo {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .login-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .login-subtitle {
            font-size: 1.125rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        .login-features {
            list-style: none;
            text-align: left;
        }

        .login-features li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
            font-size: 1rem;
        }

        .login-features i {
            color: var(--secondary);
            font-size: 1.25rem;
        }

        .login-right {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-header h2 {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: var(--gray-600);
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--gray-700);
            font-size: 0.875rem;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-md);
            font-size: 1rem;
            transition: all 0.2s;
            background: var(--white);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
        }

        .form-control.error {
            border-color: var(--accent);
        }

        .password-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray-500);
            cursor: pointer;
            font-size: 1rem;
        }

        .password-toggle:hover {
            color: var(--gray-700);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            font-size: 0.875rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .remember-me input {
            width: 1rem;
            height: 1rem;
        }

        .forgot-password {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.875rem 1.5rem;
            font-weight: 600;
            border-radius: var(--radius-md);
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 1rem;
            width: 100%;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: var(--shadow-lg);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--gray-300);
            color: var(--gray-700);
        }

        .btn-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .divider {
            text-align: center;
            margin: 1.5rem 0;
            position: relative;
            color: var(--gray-500);
            font-size: 0.875rem;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--gray-200);
            z-index: 1;
        }

        .divider span {
            background: var(--white);
            padding: 0 1rem;
            position: relative;
            z-index: 2;
        }

        .signup-link {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.875rem;
            color: var(--gray-600);
        }

        .signup-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 0.875rem 1rem;
            border-radius: var(--radius-md);
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
        }

        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #059669;
        }

        .demo-credentials {
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-md);
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }

        .demo-credentials h4 {
            color: var(--gray-800);
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .demo-credentials p {
            color: var(--gray-600);
            margin: 0.25rem 0;
            cursor: pointer;
            padding: 0.25rem;
            border-radius: var(--radius-sm);
            transition: all 0.2s;
        }

        .demo-credentials p:hover {
            background: var(--gray-100);
        }

        .language-switcher {
            position: absolute;
            top: 1rem;
            right: 1rem;
            display: flex;
            background: rgba(255, 255, 255, 0.2);
            border-radius: var(--radius-full);
            padding: 0.25rem;
        }

        .language-option {
            padding: 0.5rem 1rem;
            border-radius: var(--radius-full);
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s;
            font-size: 0.875rem;
            color: var(--white);
        }

        .language-option.active {
            background: rgba(255, 255, 255, 0.3);
        }

        .back-home {
            position: absolute;
            top: 1rem;
            left: 1rem;
            color: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .back-home:hover {
            color: rgba(255, 255, 255, 0.8);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 400px;
            }

            .login-left {
                display: none;
            }

            .login-right {
                padding: 2rem;
            }

            body {
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body class="<?php echo $lang; ?>">
    <div class="login-container">
        <!-- Left Side - Branding -->
        <div class="login-left">
            <a href="index.php" class="back-home">
                <i class="fas fa-arrow-left"></i>
                <?php echo $lang === 'ar' ? 'العودة للرئيسية' : 'Back to Home'; ?>
            </a>
            
            <div class="language-switcher">
                <span class="language-option <?php echo $lang === 'en' ? 'active' : ''; ?>" onclick="switchLanguage('en')">EN</span>
                <span class="language-option <?php echo $lang === 'ar' ? 'active' : ''; ?>" onclick="switchLanguage('ar')">عربي</span>
            </div>

            <div class="login-logo">
                <i class="fas fa-print"></i>
            </div>
            <h1 class="login-title">PrintHub Egypt</h1>
            <p class="login-subtitle">
                <?php echo $lang === 'ar' ? 'منصة الطباعة الرائدة في مصر' : "Egypt's Leading Printing Marketplace"; ?>
            </p>
            
            <ul class="login-features">
                <li>
                    <i class="fas fa-check-circle"></i>
                    <?php echo $lang === 'ar' ? 'مقارنة الأسعار من عدة موردين' : 'Compare prices from multiple vendors'; ?>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <?php echo $lang === 'ar' ? 'خدمات طباعة عالية الجودة' : 'High-quality printing services'; ?>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <?php echo $lang === 'ar' ? 'تسليم سريع وموثوق' : 'Fast and reliable delivery'; ?>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <?php echo $lang === 'ar' ? 'دعم عملاء على مدار الساعة' : '24/7 customer support'; ?>
                </li>
            </ul>
        </div>

        <!-- Right Side - Login Form -->
        <div class="login-right">
            <div class="form-header">
                <h2><?php echo $lang === 'ar' ? 'تسجيل الدخول' : 'Welcome Back'; ?></h2>
                <p><?php echo $lang === 'ar' ? 'سجل دخولك للوصول إلى حسابك' : 'Sign in to access your account'; ?></p>
            </div>

            <!-- Demo Credentials -->
            <div class="demo-credentials">
                <h4><?php echo $lang === 'ar' ? 'بيانات تجريبية للاختبار:' : 'Demo Credentials for Testing:'; ?></h4>
                <p onclick="fillCredentials('admin@printhub.com', 'admin123')">
                    <strong><?php echo $lang === 'ar' ? 'مدير:' : 'Admin:'; ?></strong> admin@printhub.com / admin123
                </p>
                <p onclick="fillCredentials('vendor@example.com', 'vendor123')">
                    <strong><?php echo $lang === 'ar' ? 'مورد:' : 'Vendor:'; ?></strong> vendor@example.com / vendor123
                </p>
                <p onclick="fillCredentials('customer@example.com', 'customer123')">
                    <strong><?php echo $lang === 'ar' ? 'عميل:' : 'Customer:'; ?></strong> customer@example.com / customer123
                </p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="email" class="form-label">
                        <?php echo $lang === 'ar' ? 'البريد الإلكتروني' : 'Email Address'; ?>
                    </label>
                    <input type="email" id="email" name="email" class="form-control" 
                           placeholder="<?php echo $lang === 'ar' ? 'أدخل بريدك الإلكتروني' : 'Enter your email'; ?>" 
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        <?php echo $lang === 'ar' ? 'كلمة المرور' : 'Password'; ?>
                    </label>
                    <div class="password-container">
                        <input type="password" id="password" name="password" class="form-control" 
                               placeholder="<?php echo $lang === 'ar' ? 'أدخل كلمة المرور' : 'Enter your password'; ?>" required>
                        <button type="button" class="password-toggle" onclick="togglePassword()">
                            <i class="fas fa-eye" id="passwordIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        <?php echo $lang === 'ar' ? 'تذكرني' : 'Remember me'; ?>
                    </label>
                    <a href="forgot-password.php" class="forgot-password">
                        <?php echo $lang === 'ar' ? 'نسيت كلمة المرور؟' : 'Forgot password?'; ?>
                    </a>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i>
                    <?php echo $lang === 'ar' ? 'تسجيل الدخول' : 'Sign In'; ?>
                </button>
            </form>

            <div class="divider">
                <span><?php echo $lang === 'ar' ? 'أو' : 'or'; ?></span>
            </div>

            <a href="register.php" class="btn btn-outline">
                <i class="fas fa-user-plus"></i>
                <?php echo $lang === 'ar' ? 'إنشاء حساب جديد' : 'Create New Account'; ?>
            </a>

            <div class="signup-link">
                <?php echo $lang === 'ar' ? 'ليس لديك حساب؟' : "Don't have an account?"; ?>
                <a href="register.php"><?php echo $lang === 'ar' ? 'سجل الآن' : 'Sign up now'; ?></a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('passwordIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                passwordIcon.className = 'fas fa-eye';
            }
        }

        function switchLanguage(lang) {
            document.cookie = `language=${lang}; path=/; max-age=31536000`;
            location.reload();
        }

        function fillCredentials(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
</body>
</html>

