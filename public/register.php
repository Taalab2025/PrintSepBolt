<?php
// Start session first before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get language preference
$lang = $_SESSION['language'] ?? 'en';

// Handle registration form submission
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'customer';
    $phone = trim($_POST['phone'] ?? '');
    $companyName = trim($_POST['company_name'] ?? '');
    $terms = isset($_POST['terms']);
    
    // Validation
    if (empty($fullName) || empty($email) || empty($password) || empty($confirmPassword)) {
        $error = $lang === 'ar' ? 'يرجى ملء جميع الحقول المطلوبة' : 'Please fill in all required fields';
    } elseif ($password !== $confirmPassword) {
        $error = $lang === 'ar' ? 'كلمات المرور غير متطابقة' : 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = $lang === 'ar' ? 'كلمة المرور يجب أن تكون 6 أحرف على الأقل' : 'Password must be at least 6 characters';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = $lang === 'ar' ? 'البريد الإلكتروني غير صحيح' : 'Invalid email address';
    } elseif (!$terms) {
        $error = $lang === 'ar' ? 'يجب الموافقة على الشروط والأحكام' : 'You must agree to the terms and conditions';
    } else {
        // Demo registration success
        $success = $lang === 'ar' ? 'تم إنشاء الحساب بنجاح! يمكنك الآن تسجيل الدخول.' : 'Account created successfully! You can now login.';
        
        // In real implementation, save to database here
        // For demo, just show success message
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
    <title><?php echo $lang === 'ar' ? 'إنشاء حساب - PrintHub Egypt' : 'Register - PrintHub Egypt'; ?></title>
    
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

        .register-container {
            background: var(--white);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
            width: 100%;
            max-width: 1200px;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            min-height: 700px;
        }

        .register-left {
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

        .register-logo {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .register-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .register-subtitle {
            font-size: 1.125rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        .register-benefits {
            list-style: none;
            text-align: left;
        }

        .register-benefits li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
            font-size: 1rem;
        }

        .register-benefits i {
            color: var(--secondary);
            font-size: 1.25rem;
        }

        .register-right {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            max-height: 700px;
            overflow-y: auto;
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

        .role-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .role-option {
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            background: var(--white);
        }

        .role-option:hover {
            border-color: var(--primary);
        }

        .role-option.active {
            border-color: var(--primary);
            background: rgba(30, 64, 175, 0.05);
        }

        .role-option input {
            display: none;
        }

        .role-option i {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .role-option h4 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.25rem;
        }

        .role-option p {
            font-size: 0.875rem;
            color: var(--gray-600);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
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

        .password-strength {
            margin-top: 0.5rem;
            font-size: 0.75rem;
        }

        .strength-bar {
            height: 4px;
            background: var(--gray-200);
            border-radius: var(--radius-full);
            margin-top: 0.25rem;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            transition: all 0.3s;
            border-radius: var(--radius-full);
        }

        .strength-weak { background: var(--accent); width: 25%; }
        .strength-fair { background: var(--warning); width: 50%; }
        .strength-good { background: var(--info); width: 75%; }
        .strength-strong { background: var(--secondary); width: 100%; }

        .vendor-fields {
            display: none;
        }

        .vendor-fields.active {
            display: block;
        }

        .terms-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 2rem;
            font-size: 0.875rem;
        }

        .terms-checkbox input {
            width: 1rem;
            height: 1rem;
            margin-top: 0.125rem;
        }

        .terms-checkbox a {
            color: var(--primary);
            text-decoration: none;
        }

        .terms-checkbox a:hover {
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

        .login-link {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.875rem;
            color: var(--gray-600);
        }

        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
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
            .register-container {
                grid-template-columns: 1fr;
                max-width: 400px;
            }

            .register-left {
                display: none;
            }

            .register-right {
                padding: 2rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .role-selector {
                grid-template-columns: 1fr;
            }

            body {
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body class="<?php echo $lang; ?>">
    <div class="register-container">
        <!-- Left Side - Branding -->
        <div class="register-left">
            <a href="index.php" class="back-home">
                <i class="fas fa-arrow-left"></i>
                <?php echo $lang === 'ar' ? 'العودة للرئيسية' : 'Back to Home'; ?>
            </a>
            
            <div class="language-switcher">
                <span class="language-option <?php echo $lang === 'en' ? 'active' : ''; ?>" onclick="switchLanguage('en')">EN</span>
                <span class="language-option <?php echo $lang === 'ar' ? 'active' : ''; ?>" onclick="switchLanguage('ar')">عربي</span>
            </div>

            <div class="register-logo">
                <i class="fas fa-print"></i>
            </div>
            <h1 class="register-title">PrintHub Egypt</h1>
            <p class="register-subtitle">
                <?php echo $lang === 'ar' ? 'انضم إلى منصة الطباعة الرائدة في مصر' : 'Join Egypt\'s Leading Printing Marketplace'; ?>
            </p>
            
            <ul class="register-benefits">
                <li>
                    <i class="fas fa-users"></i>
                    <?php echo $lang === 'ar' ? 'شبكة واسعة من الموردين المعتمدين' : 'Wide network of verified vendors'; ?>
                </li>
                <li>
                    <i class="fas fa-chart-line"></i>
                    <?php echo $lang === 'ar' ? 'نمو أعمالك مع منصتنا' : 'Grow your business with our platform'; ?>
                </li>
                <li>
                    <i class="fas fa-shield-alt"></i>
                    <?php echo $lang === 'ar' ? 'معاملات آمنة ومضمونة' : 'Secure and guaranteed transactions'; ?>
                </li>
                <li>
                    <i class="fas fa-headset"></i>
                    <?php echo $lang === 'ar' ? 'دعم فني متخصص' : 'Professional technical support'; ?>
                </li>
            </ul>
        </div>

        <!-- Right Side - Registration Form -->
        <div class="register-right">
            <div class="form-header">
                <h2><?php echo $lang === 'ar' ? 'إنشاء حساب جديد' : 'Create Your Account'; ?></h2>
                <p><?php echo $lang === 'ar' ? 'انضم إلينا واستمتع بأفضل خدمات الطباعة' : 'Join us and enjoy the best printing services'; ?></p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    <div style="margin-top: 1rem;">
                        <a href="login.php" class="btn btn-primary">
                            <?php echo $lang === 'ar' ? 'تسجيل الدخول الآن' : 'Login Now'; ?>
                        </a>
                    </div>
                </div>
            <?php else: ?>

            <!-- Role Selection -->
            <div class="role-selector">
                <label class="role-option active" for="customer">
                    <input type="radio" name="role" value="customer" id="customer" checked>
                    <i class="fas fa-user"></i>
                    <h4><?php echo $lang === 'ar' ? 'عميل' : 'Customer'; ?></h4>
                    <p><?php echo $lang === 'ar' ? 'أطلب خدمات الطباعة' : 'Order printing services'; ?></p>
                </label>
                <label class="role-option" for="vendor">
                    <input type="radio" name="role" value="vendor" id="vendor">
                    <i class="fas fa-store"></i>
                    <h4><?php echo $lang === 'ar' ? 'مورد' : 'Vendor'; ?></h4>
                    <p><?php echo $lang === 'ar' ? 'قدم خدمات الطباعة' : 'Provide printing services'; ?></p>
                </label>
            </div>

            <form method="POST" action="">
                <input type="hidden" name="role" id="selectedRole" value="customer">

                <div class="form-row">
                    <div class="form-group">
                        <label for="full_name" class="form-label">
                            <?php echo $lang === 'ar' ? 'الاسم الكامل' : 'Full Name'; ?> *
                        </label>
                        <input type="text" id="full_name" name="full_name" class="form-control" 
                               placeholder="<?php echo $lang === 'ar' ? 'أدخل اسمك الكامل' : 'Enter your full name'; ?>" 
                               value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">
                            <?php echo $lang === 'ar' ? 'البريد الإلكتروني' : 'Email Address'; ?> *
                        </label>
                        <input type="email" id="email" name="email" class="form-control" 
                               placeholder="<?php echo $lang === 'ar' ? 'أدخل بريدك الإلكتروني' : 'Enter your email'; ?>" 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">
                        <?php echo $lang === 'ar' ? 'رقم الهاتف' : 'Phone Number'; ?>
                    </label>
                    <input type="tel" id="phone" name="phone" class="form-control" 
                           placeholder="<?php echo $lang === 'ar' ? '+20 123 456 7890' : '+20 123 456 7890'; ?>" 
                           value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                </div>

                <!-- Vendor-specific fields -->
                <div class="vendor-fields" id="vendorFields">
                    <div class="form-group">
                        <label for="company_name" class="form-label">
                            <?php echo $lang === 'ar' ? 'اسم الشركة' : 'Company Name'; ?> *
                        </label>
                        <input type="text" id="company_name" name="company_name" class="form-control" 
                               placeholder="<?php echo $lang === 'ar' ? 'أدخل اسم شركتك' : 'Enter your company name'; ?>" 
                               value="<?php echo htmlspecialchars($_POST['company_name'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password" class="form-label">
                            <?php echo $lang === 'ar' ? 'كلمة المرور' : 'Password'; ?> *
                        </label>
                        <div class="password-container">
                            <input type="password" id="password" name="password" class="form-control" 
                                   placeholder="<?php echo $lang === 'ar' ? 'أدخل كلمة مرور قوية' : 'Enter a strong password'; ?>" 
                                   onkeyup="checkPasswordStrength()" required>
                            <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                <i class="fas fa-eye" id="passwordIcon"></i>
                            </button>
                        </div>
                        <div class="password-strength">
                            <div class="strength-bar">
                                <div class="strength-fill" id="strengthBar"></div>
                            </div>
                            <span id="strengthText"><?php echo $lang === 'ar' ? 'قوة كلمة المرور' : 'Password strength'; ?></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password" class="form-label">
                            <?php echo $lang === 'ar' ? 'تأكيد كلمة المرور' : 'Confirm Password'; ?> *
                        </label>
                        <div class="password-container">
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" 
                                   placeholder="<?php echo $lang === 'ar' ? 'أعد إدخال كلمة المرور' : 'Re-enter your password'; ?>" required>
                            <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')">
                                <i class="fas fa-eye" id="confirmPasswordIcon"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="terms-checkbox">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">
                        <?php echo $lang === 'ar' ? 'أوافق على' : 'I agree to the'; ?>
                        <a href="terms.php" target="_blank"><?php echo $lang === 'ar' ? 'الشروط والأحكام' : 'Terms and Conditions'; ?></a>
                        <?php echo $lang === 'ar' ? 'و' : 'and'; ?>
                        <a href="privacy.php" target="_blank"><?php echo $lang === 'ar' ? 'سياسة الخصوصية' : 'Privacy Policy'; ?></a>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i>
                    <?php echo $lang === 'ar' ? 'إنشاء الحساب' : 'Create Account'; ?>
                </button>
            </form>

            <div class="divider">
                <span><?php echo $lang === 'ar' ? 'أو' : 'or'; ?></span>
            </div>

            <a href="login.php" class="btn btn-outline">
                <i class="fas fa-sign-in-alt"></i>
                <?php echo $lang === 'ar' ? 'تسجيل الدخول' : 'Sign In'; ?>
            </a>

            <div class="login-link">
                <?php echo $lang === 'ar' ? 'لديك حساب بالفعل؟' : 'Already have an account?'; ?>
                <a href="login.php"><?php echo $lang === 'ar' ? 'سجل دخولك' : 'Sign in here'; ?></a>
            </div>

            <?php endif; ?>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + 'Icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }

        function switchLanguage(lang) {
            document.cookie = `language=${lang}; path=/; max-age=31536000`;
            location.reload();
        }

        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');
            
            let strength = 0;
            let text = '';
            
            if (password.length >= 6) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            
            strengthBar.className = 'strength-fill';
            
            if (strength <= 2) {
                strengthBar.classList.add('strength-weak');
                text = '<?php echo $lang === "ar" ? "ضعيفة" : "Weak"; ?>';
            } else if (strength === 3) {
                strengthBar.classList.add('strength-fair');
                text = '<?php echo $lang === "ar" ? "متوسطة" : "Fair"; ?>';
            } else if (strength === 4) {
                strengthBar.classList.add('strength-good');
                text = '<?php echo $lang === "ar" ? "جيدة" : "Good"; ?>';
            } else {
                strengthBar.classList.add('strength-strong');
                text = '<?php echo $lang === "ar" ? "قوية" : "Strong"; ?>';
            }
            
            strengthText.textContent = text;
        }

        // Role selection handling
        document.addEventListener('DOMContentLoaded', function() {
            const roleOptions = document.querySelectorAll('.role-option');
            const vendorFields = document.getElementById('vendorFields');
            const selectedRoleInput = document.getElementById('selectedRole');
            
            roleOptions.forEach(option => {
                option.addEventListener('click', function() {
                    // Remove active class from all options
                    roleOptions.forEach(opt => opt.classList.remove('active'));
                    
                    // Add active class to clicked option
                    this.classList.add('active');
                    
                    // Get the role value
                    const role = this.querySelector('input').value;
                    selectedRoleInput.value = role;
                    
                    // Show/hide vendor fields
                    if (role === 'vendor') {
                        vendorFields.classList.add('active');
                        document.getElementById('company_name').required = true;
                    } else {
                        vendorFields.classList.remove('active');
                        document.getElementById('company_name').required = false;
                    }
                });
            });
        });
    </script>
</body>
</html>

