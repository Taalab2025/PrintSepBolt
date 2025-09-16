<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lang = $_SESSION['language'] ?? 'en';
$isLoggedIn = isset($_SESSION['user_id']);

// Handle form submission
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service = $_POST['service'] ?? '';
    $quantity = $_POST['quantity'] ?? '';
    $details = $_POST['details'] ?? '';
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    
    if (empty($service) || empty($quantity) || empty($name) || empty($email)) {
        $error = $lang === 'ar' ? 'يرجى ملء جميع الحقول المطلوبة' : 'Please fill in all required fields';
    } else {
        // Demo success message
        $success = $lang === 'ar' ? 'تم إرسال طلب العرض بنجاح! سنتواصل معك قريباً.' : 'Quote request sent successfully! We will contact you soon.';
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang === 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang === 'ar' ? 'طلب عرض سعر - PrintHub Egypt' : 'Request Quote - PrintHub Egypt'; ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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

        body {
            font-family: var(--font-en);
            line-height: 1.6;
            color: var(--gray-800);
            background-color: var(--gray-50);
        }

        body.ar {
            font-family: var(--font-ar);
            direction: rtl;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Navigation */
        .navbar {
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow-sm);
        }

        .navbar-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 0;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
        }

        .navbar-brand i {
            font-size: 2rem;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 2rem;
            list-style: none;
        }

        .navbar-link {
            color: var(--gray-700);
            font-weight: 500;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: var(--radius);
            transition: all 0.2s;
        }

        .navbar-link:hover, .navbar-link.active {
            color: var(--primary);
            background-color: var(--gray-50);
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .language-switcher {
            display: flex;
            background: var(--gray-100);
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
        }

        .language-option.active {
            background: var(--primary);
            color: var(--white);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: var(--radius-md);
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.875rem;
            white-space: nowrap;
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
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: var(--white);
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--info) 100%);
            color: var(--white);
            padding: 3rem 0;
            text-align: center;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .page-header p {
            font-size: 1.125rem;
            opacity: 0.9;
        }

        /* Quote Form Section */
        .quote-section {
            padding: 4rem 0;
        }

        .quote-container {
            max-width: 800px;
            margin: 0 auto;
            background: var(--white);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
        }

        .quote-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--info) 100%);
            color: var(--white);
            padding: 2rem;
            text-align: center;
        }

        .quote-header h2 {
            font-size: 1.875rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .quote-header p {
            opacity: 0.9;
        }

        .quote-form {
            padding: 2rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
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

        select.form-control {
            cursor: pointer;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .file-upload {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-upload input[type="file"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-upload-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 2rem;
            border: 2px dashed var(--gray-300);
            border-radius: var(--radius-md);
            background: var(--gray-50);
            color: var(--gray-600);
            cursor: pointer;
            transition: all 0.2s;
        }

        .file-upload-label:hover {
            border-color: var(--primary);
            background: rgba(30, 64, 175, 0.05);
            color: var(--primary);
        }

        .file-upload-label i {
            font-size: 1.5rem;
        }

        .service-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .service-option {
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-lg);
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            background: var(--white);
        }

        .service-option:hover {
            border-color: var(--primary);
        }

        .service-option.selected {
            border-color: var(--primary);
            background: rgba(30, 64, 175, 0.05);
        }

        .service-option input {
            display: none;
        }

        .service-option i {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .service-option h4 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.25rem;
        }

        .service-option p {
            font-size: 0.875rem;
            color: var(--gray-600);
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

        .quote-benefits {
            background: var(--gray-50);
            padding: 2rem;
            border-top: 1px solid var(--gray-200);
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .benefit-item i {
            color: var(--secondary);
            font-size: 1.25rem;
        }

        .benefit-item span {
            font-weight: 500;
            color: var(--gray-700);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .navbar-menu {
                display: none;
            }

            .page-header h1 {
                font-size: 2rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .service-options {
                grid-template-columns: 1fr;
            }

            .benefits-grid {
                grid-template-columns: 1fr;
            }

            .quote-form {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body class="<?php echo $lang; ?>">
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-container">
                <a href="index.php" class="navbar-brand">
                    <i class="fas fa-print"></i>
                    <span>PrintHub Egypt</span>
                </a>

                <ul class="navbar-menu">
                    <li><a href="index.php" class="navbar-link"><?php echo $lang === 'ar' ? 'الرئيسية' : 'Home'; ?></a></li>
                    <li><a href="services.php" class="navbar-link"><?php echo $lang === 'ar' ? 'الخدمات' : 'Services'; ?></a></li>
                    <li><a href="quote-request.php" class="navbar-link active"><?php echo $lang === 'ar' ? 'طلب عرض سعر' : 'Request Quote'; ?></a></li>
                    <li><a href="about.php" class="navbar-link"><?php echo $lang === 'ar' ? 'من نحن' : 'About'; ?></a></li>
                    <li><a href="contact.php" class="navbar-link"><?php echo $lang === 'ar' ? 'اتصل بنا' : 'Contact'; ?></a></li>
                </ul>

                <div class="navbar-actions">
                    <div class="language-switcher">
                        <span class="language-option <?php echo $lang === 'en' ? 'active' : ''; ?>" onclick="switchLanguage('en')">EN</span>
                        <span class="language-option <?php echo $lang === 'ar' ? 'active' : ''; ?>" onclick="switchLanguage('ar')">عربي</span>
                    </div>

                    <?php if ($isLoggedIn): ?>
                        <a href="../<?php echo $_SESSION['role']; ?>/dashboard.php" class="btn btn-outline"><?php echo $lang === 'ar' ? 'لوحة التحكم' : 'Dashboard'; ?></a>
                        <a href="logout.php" class="btn btn-primary"><?php echo $lang === 'ar' ? 'تسجيل الخروج' : 'Logout'; ?></a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline"><?php echo $lang === 'ar' ? 'تسجيل الدخول' : 'Login'; ?></a>
                        <a href="register.php" class="btn btn-primary"><?php echo $lang === 'ar' ? 'إنشاء حساب' : 'Register'; ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1><?php echo $lang === 'ar' ? 'طلب عرض سعر' : 'Request a Quote'; ?></h1>
            <p><?php echo $lang === 'ar' ? 'احصل على أفضل الأسعار لخدمات الطباعة من موردين متعددين' : 'Get the best prices for printing services from multiple vendors'; ?></p>
        </div>
    </section>

    <!-- Quote Form Section -->
    <section class="quote-section">
        <div class="container">
            <div class="quote-container">
                <div class="quote-header">
                    <h2><?php echo $lang === 'ar' ? 'أخبرنا عن مشروعك' : 'Tell Us About Your Project'; ?></h2>
                    <p><?php echo $lang === 'ar' ? 'املأ النموذج أدناه وسنرسل لك عروض أسعار من أفضل الموردين' : 'Fill out the form below and we\'ll send you quotes from the best vendors'; ?></p>
                </div>

                <div class="quote-form">
                    <?php if ($error): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                        </div>
                    <?php else: ?>

                    <form method="POST" action="" enctype="multipart/form-data">
                        <!-- Service Selection -->
                        <div class="form-group full-width">
                            <label class="form-label"><?php echo $lang === 'ar' ? 'اختر نوع الخدمة *' : 'Select Service Type *'; ?></label>
                            <div class="service-options">
                                <label class="service-option">
                                    <input type="radio" name="service" value="business-cards" required>
                                    <i class="fas fa-id-card"></i>
                                    <h4><?php echo $lang === 'ar' ? 'كروت شخصية' : 'Business Cards'; ?></h4>
                                    <p><?php echo $lang === 'ar' ? 'كروت احترافية للأعمال' : 'Professional business cards'; ?></p>
                                </label>
                                <label class="service-option">
                                    <input type="radio" name="service" value="brochures" required>
                                    <i class="fas fa-book-open"></i>
                                    <h4><?php echo $lang === 'ar' ? 'كتيبات' : 'Brochures'; ?></h4>
                                    <p><?php echo $lang === 'ar' ? 'كتيبات تسويقية' : 'Marketing brochures'; ?></p>
                                </label>
                                <label class="service-option">
                                    <input type="radio" name="service" value="banners" required>
                                    <i class="fas fa-flag"></i>
                                    <h4><?php echo $lang === 'ar' ? 'لافتات' : 'Banners'; ?></h4>
                                    <p><?php echo $lang === 'ar' ? 'لافتات إعلانية' : 'Advertising banners'; ?></p>
                                </label>
                                <label class="service-option">
                                    <input type="radio" name="service" value="packaging" required>
                                    <i class="fas fa-box"></i>
                                    <h4><?php echo $lang === 'ar' ? 'تغليف' : 'Packaging'; ?></h4>
                                    <p><?php echo $lang === 'ar' ? 'حلول التغليف' : 'Packaging solutions'; ?></p>
                                </label>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="quantity" class="form-label"><?php echo $lang === 'ar' ? 'الكمية *' : 'Quantity *'; ?></label>
                                <input type="number" id="quantity" name="quantity" class="form-control" 
                                       placeholder="<?php echo $lang === 'ar' ? 'مثال: 1000' : 'e.g., 1000'; ?>" 
                                       min="1" required>
                            </div>

                            <div class="form-group">
                                <label for="budget" class="form-label"><?php echo $lang === 'ar' ? 'الميزانية المتوقعة' : 'Expected Budget'; ?></label>
                                <select id="budget" name="budget" class="form-control">
                                    <option value=""><?php echo $lang === 'ar' ? 'اختر الميزانية' : 'Select Budget'; ?></option>
                                    <option value="under-500"><?php echo $lang === 'ar' ? 'أقل من 500 جنيه' : 'Under EGP 500'; ?></option>
                                    <option value="500-1000"><?php echo $lang === 'ar' ? '500 - 1000 جنيه' : 'EGP 500 - 1000'; ?></option>
                                    <option value="1000-5000"><?php echo $lang === 'ar' ? '1000 - 5000 جنيه' : 'EGP 1000 - 5000'; ?></option>
                                    <option value="over-5000"><?php echo $lang === 'ar' ? 'أكثر من 5000 جنيه' : 'Over EGP 5000'; ?></option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="details" class="form-label"><?php echo $lang === 'ar' ? 'تفاصيل إضافية' : 'Additional Details'; ?></label>
                            <textarea id="details" name="details" class="form-control" 
                                      placeholder="<?php echo $lang === 'ar' ? 'أخبرنا عن متطلباتك الخاصة، المواد المفضلة، المقاسات، إلخ...' : 'Tell us about your specific requirements, preferred materials, sizes, etc...'; ?>"></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label"><?php echo $lang === 'ar' ? 'رفع ملف التصميم (اختياري)' : 'Upload Design File (Optional)'; ?></label>
                            <div class="file-upload">
                                <input type="file" name="design_file" accept=".pdf,.jpg,.jpeg,.png,.ai,.psd">
                                <div class="file-upload-label">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span><?php echo $lang === 'ar' ? 'اسحب الملف هنا أو انقر للاختيار' : 'Drag file here or click to select'; ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="name" class="form-label"><?php echo $lang === 'ar' ? 'الاسم *' : 'Your Name *'; ?></label>
                                <input type="text" id="name" name="name" class="form-control" 
                                       placeholder="<?php echo $lang === 'ar' ? 'أدخل اسمك الكامل' : 'Enter your full name'; ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label"><?php echo $lang === 'ar' ? 'البريد الإلكتروني *' : 'Email Address *'; ?></label>
                                <input type="email" id="email" name="email" class="form-control" 
                                       placeholder="<?php echo $lang === 'ar' ? 'أدخل بريدك الإلكتروني' : 'Enter your email'; ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="phone" class="form-label"><?php echo $lang === 'ar' ? 'رقم الهاتف' : 'Phone Number'; ?></label>
                            <input type="tel" id="phone" name="phone" class="form-control" 
                                   placeholder="<?php echo $lang === 'ar' ? '+20 123 456 7890' : '+20 123 456 7890'; ?>">
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">
                            <i class="fas fa-paper-plane"></i>
                            <?php echo $lang === 'ar' ? 'إرسال طلب العرض' : 'Send Quote Request'; ?>
                        </button>
                    </form>

                    <?php endif; ?>
                </div>

                <div class="quote-benefits">
                    <div class="benefits-grid">
                        <div class="benefit-item">
                            <i class="fas fa-clock"></i>
                            <span><?php echo $lang === 'ar' ? 'رد سريع خلال 24 ساعة' : 'Quick response within 24 hours'; ?></span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-users"></i>
                            <span><?php echo $lang === 'ar' ? 'عروض من موردين متعددين' : 'Quotes from multiple vendors'; ?></span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-shield-alt"></i>
                            <span><?php echo $lang === 'ar' ? 'جودة مضمونة' : 'Quality guaranteed'; ?></span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-dollar-sign"></i>
                            <span><?php echo $lang === 'ar' ? 'أفضل الأسعار' : 'Best prices'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function switchLanguage(lang) {
            document.cookie = `language=${lang}; path=/; max-age=31536000`;
            location.reload();
        }

        // Service option selection
        document.addEventListener('DOMContentLoaded', function() {
            const serviceOptions = document.querySelectorAll('.service-option');
            
            serviceOptions.forEach(option => {
                option.addEventListener('click', function() {
                    serviceOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                });
            });

            // File upload handling
            const fileInput = document.querySelector('input[type="file"]');
            const fileLabel = document.querySelector('.file-upload-label span');
            
            if (fileInput) {
                fileInput.addEventListener('change', function() {
                    if (this.files.length > 0) {
                        fileLabel.textContent = this.files[0].name;
                    }
                });
            }
        });
    </script>
</body>
</html>

