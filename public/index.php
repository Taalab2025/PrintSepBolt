<?php
// Start session first before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get language preference
$lang = $_SESSION['language'] ?? 'en';

// Simple category data (no database dependency for now)
$categories = [
    [
        'id' => 1,
        'name_en' => 'Business Cards',
        'name_ar' => 'كروت شخصية',
        'description_en' => 'Professional business cards for networking and branding',
        'description_ar' => 'كروت شخصية احترافية للتواصل والعلامة التجارية'
    ],
    [
        'id' => 2,
        'name_en' => 'Brochures & Flyers',
        'name_ar' => 'كتيبات ومنشورات',
        'description_en' => 'Marketing materials and promotional content',
        'description_ar' => 'مواد تسويقية ومحتوى ترويجي'
    ],
    [
        'id' => 3,
        'name_en' => 'Banners & Signs',
        'name_ar' => 'لافتات وعلامات',
        'description_en' => 'Large format printing for advertising and events',
        'description_ar' => 'طباعة كبيرة الحجم للإعلان والفعاليات'
    ],
    [
        'id' => 4,
        'name_en' => 'Packaging & Boxes',
        'name_ar' => 'تغليف وصناديق',
        'description_en' => 'Custom packaging solutions for products',
        'description_ar' => 'حلول تغليف مخصصة للمنتجات'
    ],
    [
        'id' => 5,
        'name_en' => 'Promotional Products',
        'name_ar' => 'منتجات ترويجية',
        'description_en' => 'Branded merchandise and corporate gifts',
        'description_ar' => 'منتجات ترويجية وهدايا الشركات'
    ],
    [
        'id' => 6,
        'name_en' => 'Stationery',
        'name_ar' => 'قرطاسية',
        'description_en' => 'Office supplies and branded stationery items',
        'description_ar' => 'لوازم مكتبية وقرطاسية ذات علامة تجارية'
    ]
];

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $_SESSION['role'] ?? '';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang === 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- SEO Meta Tags -->
    <title>PrintHub Egypt - Your Gateway to Quality Printing Services | بوابتك للطباعة الجودة</title>
    <meta name="description" content="Egypt's premier printing marketplace. Compare quotes from multiple vendors for business cards, banners, brochures, and more. Get the best prices instantly.">
    <meta name="keywords" content="printing services egypt, business cards cairo, طباعة مصر, كروت شخصية, printing marketplace">
    <meta name="author" content="PrintHub Egypt">

    <!-- Open Graph / Social Media -->
    <meta property="og:title" content="PrintHub Egypt - Compare Printing Quotes Instantly">
    <meta property="og:description" content="Find the best printing services in Egypt. Compare prices from multiple vendors.">
    <meta property="og:image" content="../assets/images/og-image.jpg">
    <meta property="og:url" content="https://pm.taalabprojs.com">
    <meta property="og:type" content="website">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/images/favicon.ico">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Professional CSS -->
    <style>
        /* Professional CSS Variables */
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
            background-color: var(--white);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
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

        .navbar-link:hover {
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

        /* Buttons */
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

        .btn-secondary {
            background: var(--secondary);
            color: var(--white);
        }

        .btn-secondary:hover {
            background: #047857;
            transform: translateY(-1px);
            box-shadow: var(--shadow-lg);
        }

        .btn-lg {
            padding: 1rem 2rem;
            font-size: 1rem;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--info) 100%);
            color: var(--white);
            padding: 5rem 0;
            text-align: center;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.1;
        }

        .hero p {
            font-size: 1.25rem;
            margin-bottom: 3rem;
            opacity: 0.9;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .search-container {
            max-width: 600px;
            margin: 0 auto 3rem;
            position: relative;
            display: flex;
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
        }

        .search-input {
            flex: 1;
            padding: 1.25rem 1.5rem;
            font-size: 1rem;
            border: none;
            outline: none;
            color: var(--gray-800);
        }

        .search-btn {
            background: var(--secondary);
            color: var(--white);
            border: none;
            padding: 1.25rem 2rem;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }

        .search-btn:hover {
            background: #047857;
        }

        .hero-actions {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Categories Section */
        .categories {
            padding: 5rem 0;
            background: var(--gray-50);
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 1rem;
        }

        .section-subtitle {
            font-size: 1.125rem;
            color: var(--gray-600);
            max-width: 600px;
            margin: 0 auto;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
        }

        .category-card {
            background: var(--white);
            border-radius: var(--radius-xl);
            padding: 2.5rem;
            text-align: center;
            box-shadow: var(--shadow);
            transition: all 0.3s;
            border: 1px solid var(--gray-200);
        }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary);
        }

        .category-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--info));
            border-radius: var(--radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: var(--white);
        }

        .category-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 1rem;
        }

        .category-description {
            color: var(--gray-600);
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        /* Features Section */
        .features {
            padding: 5rem 0;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-top: 4rem;
        }

        .feature-item {
            text-align: center;
            padding: 2rem 1rem;
        }

        .feature-number {
            width: 70px;
            height: 70px;
            background: var(--primary);
            color: var(--white);
            border-radius: var(--radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0 auto 1.5rem;
        }

        .feature-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--gray-900);
        }

        .feature-description {
            color: var(--gray-600);
            line-height: 1.6;
        }

        /* Footer */
        .footer {
            background: var(--gray-900);
            color: var(--white);
            padding: 4rem 0 2rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-section h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--white);
        }

        .footer-section p,
        .footer-section a {
            color: var(--gray-300);
            text-decoration: none;
            margin-bottom: 0.75rem;
            display: block;
            line-height: 1.6;
        }

        .footer-section a:hover {
            color: var(--white);
        }

        .footer-bottom {
            border-top: 1px solid var(--gray-700);
            padding-top: 2rem;
            text-align: center;
            color: var(--gray-400);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .navbar-menu {
                display: none;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .hero-actions {
                flex-direction: column;
                align-items: center;
            }

            .categories-grid {
                grid-template-columns: 1fr;
            }

            .search-container {
                flex-direction: column;
            }

            .search-btn {
                padding: 1rem;
            }

            .container {
                padding: 0 0.75rem;
            }
        }

        /* Utility Classes */
        .d-flex { display: flex; }
        .align-items-center { align-items: center; }
        .justify-content-center { justify-content: center; }
        .gap-1 { gap: 0.25rem; }
        .gap-2 { gap: 0.5rem; }
        .gap-3 { gap: 0.75rem; }
        .text-center { text-align: center; }
        .mb-0 { margin-bottom: 0; }
        .mb-1 { margin-bottom: 0.25rem; }
        .mb-2 { margin-bottom: 0.5rem; }
        .mb-3 { margin-bottom: 0.75rem; }
        .mb-4 { margin-bottom: 1rem; }
    </style>
</head>
<body class="<?php echo $lang; ?>">
    <!-- Navigation Header -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-container">
                <!-- Logo -->
                <a href="index.php" class="navbar-brand">
                    <i class="fas fa-print"></i>
                    <span>PrintHub Egypt</span>
                </a>

                <!-- Navigation Menu -->
                <ul class="navbar-menu">
                    <li><a href="index.php" class="navbar-link">Home</a></li>
                    <li><a href="services.php" class="navbar-link">Services</a></li>
                    <li><a href="vendors.php" class="navbar-link">Vendors</a></li>
                    <li><a href="about.php" class="navbar-link">About</a></li>
                    <li><a href="contact.php" class="navbar-link">Contact</a></li>
                </ul>

                <!-- Right Side Menu -->
                <div class="navbar-actions">
                    <!-- Language Switcher -->
                    <div class="language-switcher">
                        <span class="language-option <?php echo $lang === 'en' ? 'active' : ''; ?>" onclick="switchLanguage('en')">EN</span>
                        <span class="language-option <?php echo $lang === 'ar' ? 'active' : ''; ?>" onclick="switchLanguage('ar')">عربي</span>
                    </div>

                    <!-- Auth Links -->
                    <?php if ($isLoggedIn): ?>
                        <a href="../<?php echo $userRole; ?>/dashboard.php" class="btn btn-outline">Dashboard</a>
                        <a href="logout.php" class="btn btn-primary">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline">Login</a>
                        <a href="register.php" class="btn btn-primary">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1><?php echo $lang === 'ar' ? 'اكتشف أفضل خدمات الطباعة في مصر' : 'Discover the Best Printing Services in Egypt'; ?></h1>
            <p><?php echo $lang === 'ar' ? 'قارن الأسعار من عدة موردين واحصل على أفضل عروض الطباعة لمشروعك' : 'Compare prices from multiple vendors and get the best printing deals for your project'; ?></p>
            
            <div class="search-container">
                <input type="text" class="search-input" placeholder="<?php echo $lang === 'ar' ? 'ابحث عن خدمات الطباعة...' : 'Search for printing services...'; ?>" id="searchInput">
                <button class="search-btn" onclick="performSearch()">
                    <i class="fas fa-search"></i> <?php echo $lang === 'ar' ? 'بحث' : 'Search'; ?>
                </button>
            </div>

            <div class="hero-actions">
                <a href="quote-request.php" class="btn btn-secondary btn-lg">
                    <i class="fas fa-quote-left"></i> <?php echo $lang === 'ar' ? 'طلب عرض سعر' : 'Request Quote'; ?>
                </a>
                <a href="services.php" class="btn btn-outline btn-lg">
                    <i class="fas fa-th-large"></i> <?php echo $lang === 'ar' ? 'تصفح الخدمات' : 'Browse Services'; ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Service Categories -->
    <section class="categories">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php echo $lang === 'ar' ? 'فئات الخدمات' : 'Service Categories'; ?></h2>
                <p class="section-subtitle"><?php echo $lang === 'ar' ? 'اختر من مجموعة واسعة من خدمات الطباعة المتخصصة' : 'Choose from a wide range of specialized printing services'; ?></p>
            </div>

            <div class="categories-grid">
                <?php foreach ($categories as $cat): ?>
                    <div class="category-card">
                        <div class="category-icon">
                            <?php
                            $icons = ['fas fa-id-card', 'fas fa-file-alt', 'fas fa-flag', 'fas fa-box', 'fas fa-gift', 'fas fa-paperclip'];
                            echo '<i class="' . $icons[($cat['id'] - 1) % count($icons)] . '"></i>';
                            ?>
                        </div>
                        <h3 class="category-title">
                            <?php echo $lang === 'ar' ? htmlspecialchars($cat['name_ar']) : htmlspecialchars($cat['name_en']); ?>
                        </h3>
                        <p class="category-description">
                            <?php echo $lang === 'ar' ? htmlspecialchars($cat['description_ar']) : htmlspecialchars($cat['description_en']); ?>
                        </p>
                        <a href="services.php?category=<?php echo $cat['id']; ?>" class="btn btn-primary">
                            <i class="fas fa-arrow-right"></i> <?php echo $lang === 'ar' ? 'عرض الخدمات' : 'View Services'; ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="features">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php echo $lang === 'ar' ? 'كيف يعمل' : 'How It Works'; ?></h2>
                <p class="section-subtitle"><?php echo $lang === 'ar' ? 'احصل على أفضل عروض الطباعة في خطوات بسيطة' : 'Get the best printing deals in simple steps'; ?></p>
            </div>

            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-number">1</div>
                    <h3 class="feature-title"><?php echo $lang === 'ar' ? 'ابحث عن الخدمة' : 'Find Service'; ?></h3>
                    <p class="feature-description"><?php echo $lang === 'ar' ? 'تصفح فئات الخدمات أو ابحث عن خدمات طباعة محددة' : 'Browse service categories or search for specific printing services'; ?></p>
                </div>
                <div class="feature-item">
                    <div class="feature-number">2</div>
                    <h3 class="feature-title"><?php echo $lang === 'ar' ? 'اطلب عرض سعر' : 'Request Quote'; ?></h3>
                    <p class="feature-description"><?php echo $lang === 'ar' ? 'أرسل طلب عرض سعر مع تفاصيل مشروعك وملفات التصميم' : 'Send quote request with your project details and design files'; ?></p>
                </div>
                <div class="feature-item">
                    <div class="feature-number">3</div>
                    <h3 class="feature-title"><?php echo $lang === 'ar' ? 'قارن العروض' : 'Compare Quotes'; ?></h3>
                    <p class="feature-description"><?php echo $lang === 'ar' ? 'استلم عروض أسعار من عدة موردين وقارن بينها' : 'Receive quotes from multiple vendors and compare them'; ?></p>
                </div>
                <div class="feature-item">
                    <div class="feature-number">4</div>
                    <h3 class="feature-title"><?php echo $lang === 'ar' ? 'اختر واطلب' : 'Choose & Order'; ?></h3>
                    <p class="feature-description"><?php echo $lang === 'ar' ? 'اختر أفضل عرض وأكمل طلبك مع المورد المختار' : 'Select the best offer and complete your order with chosen vendor'; ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>PrintHub Egypt</h3>
                    <p><?php echo $lang === 'ar' ? 'منصة الطباعة الرائدة في مصر' : "Egypt's Leading Printing Marketplace"; ?></p>
                    <p><?php echo $lang === 'ar' ? 'ربط العملاء بموردي الطباعة عالية الجودة في جميع أنحاء مصر' : 'Connecting customers with quality printing vendors across Egypt.'; ?></p>
                </div>
                <div class="footer-section">
                    <h3><?php echo $lang === 'ar' ? 'روابط سريعة' : 'Quick Links'; ?></h3>
                    <a href="services.php"><?php echo $lang === 'ar' ? 'الخدمات' : 'Services'; ?></a>
                    <a href="vendors.php"><?php echo $lang === 'ar' ? 'الموردين' : 'Vendors'; ?></a>
                    <a href="about.php"><?php echo $lang === 'ar' ? 'من نحن' : 'About Us'; ?></a>
                    <a href="contact.php"><?php echo $lang === 'ar' ? 'اتصل بنا' : 'Contact'; ?></a>
                </div>
                <div class="footer-section">
                    <h3><?php echo $lang === 'ar' ? 'للموردين' : 'For Vendors'; ?></h3>
                    <a href="register.php"><?php echo $lang === 'ar' ? 'انضم كمورد' : 'Join as Vendor'; ?></a>
                    <a href="../vendor/dashboard.php"><?php echo $lang === 'ar' ? 'لوحة تحكم المورد' : 'Vendor Dashboard'; ?></a>
                    <a href="help.php"><?php echo $lang === 'ar' ? 'مركز المساعدة' : 'Help Center'; ?></a>
                </div>
                <div class="footer-section">
                    <h3><?php echo $lang === 'ar' ? 'معلومات الاتصال' : 'Contact Info'; ?></h3>
                    <p><i class="fas fa-envelope"></i> info@printhub-egypt.com</p>
                    <p><i class="fas fa-phone"></i> +20 123 456 7890</p>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo $lang === 'ar' ? 'القاهرة، مصر' : 'Cairo, Egypt'; ?></p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 PrintHub Egypt. <?php echo $lang === 'ar' ? 'جميع الحقوق محفوظة' : 'All rights reserved'; ?>.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        function switchLanguage(lang) {
            // Simple language switching without API call for now
            document.cookie = `language=${lang}; path=/; max-age=31536000`;
            location.reload();
        }

        function performSearch() {
            const query = document.getElementById('searchInput').value;
            if (query.trim()) {
                window.location.href = `services.php?search=${encodeURIComponent(query)}`;
            }
        }

        // Enter key search
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });
    </script>
</body>
</html>

