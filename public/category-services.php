<?php
session_start();

// Include configuration and functions files
require_once 'config.php'; // Assumed to contain DB connection and other global configs
require_once 'functions.php'; // Assumed to contain language switching and other utility functions

// Language switching logic
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$current_lang = $_SESSION['lang'] ?? 'en';

// Set page direction based on language
$page_dir = ($current_lang == 'ar') ? 'rtl' : 'ltr';

// Placeholder for authentication check
// if (!isset($_SESSION['user_id'])) {
//     header('Location: login.php');
//     exit();
// }

// Database connection (assuming PDO connection is established in config.php)
$pdo = connectDB(); // Function from config.php or functions.php

// CSRF Token generation and validation (placeholder)
// if (empty($_SESSION['csrf_token'])) {
//     $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
// }
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
//         // CSRF token mismatch, handle error
//         die('CSRF token validation failed');
//     }
// }

// Fetch categories (example)
$categories = [];
try {
    $stmt = $pdo->query("SELECT id, name_en, name_ar FROM categories");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Log error and display user-friendly message
    error_log("Error fetching categories: " . $e->getMessage());
    // Professional error handling: redirect to a generic error page or display a message
    // header('Location: error.php?code=500');
    // exit();
}

// Filtering and Pagination Logic
$category_id = $_GET['category_id'] ?? null;
$search_query = $_GET['search'] ?? '';
$service_type = $_GET['type'] ?? '';
$price_range = $_GET['price_range'] ?? 1000; // Default max price
$page = $_GET['page'] ?? 1;
$limit = 10; // Services per page
$offset = ($page - 1) * $limit;

// Input validation (placeholder)
// $category_id = filter_var($category_id, FILTER_VALIDATE_INT);
// if ($category_id === false && $category_id !== null) { /* handle invalid category_id */ }
// $search_query = htmlspecialchars($search_query, ENT_QUOTES, 'UTF-8');
// $service_type = htmlspecialchars($service_type, ENT_QUOTES, 'UTF-8');
// $price_range = filter_var($price_range, FILTER_VALIDATE_FLOAT);
// if ($price_range === false) { /* handle invalid price_range */ }
// $page = filter_var($page, FILTER_VALIDATE_INT);
// if ($page === false || $page < 1) { $page = 1; }

$services = [];
$category_name = ['en' => 'All Categories', 'ar' => 'جميع الفئات'];
$total_services = 0;

$sql = "SELECT id, title_en, title_ar, description_en, description_ar, price FROM services WHERE 1=1 ";
$count_sql = "SELECT COUNT(*) FROM services WHERE 1=1 ";
$params = [];

if ($category_id) {
    $sql .= " AND category_id = :category_id";
    $count_sql .= " AND category_id = :category_id";
    $params[':category_id'] = $category_id;

    try {
        $stmt = $pdo->prepare("SELECT name_en, name_ar FROM categories WHERE id = :category_id");
        $stmt->execute([':category_id' => $category_id]);
        $cat = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($cat) {
            $category_name['en'] = $cat['name_en'];
            $category_name['ar'] = $cat['name_ar'];
        }
    } catch (PDOException $e) {
        error_log("Error fetching category name: " . $e->getMessage());
    }
}

if (!empty($search_query)) {
    $sql .= " AND (title_en LIKE :search_query OR title_ar LIKE :search_query OR description_en LIKE :search_query OR description_ar LIKE :search_query)";
    $count_sql .= " AND (title_en LIKE :search_query OR title_ar LIKE :search_query OR description_en LIKE :search_query OR description_ar LIKE :search_query)";
    $params[':search_query'] = '%' . $search_query . '%';
}

if (!empty($service_type)) {
    $sql .= " AND type = :service_type"; // Assuming a 'type' column in services table
    $count_sql .= " AND type = :service_type";
    $params[':service_type'] = $service_type;
}

if ($price_range) {
    $sql .= " AND price <= :price_range";
    $count_sql .= " AND price <= :price_range";
    $params[':price_range'] = $price_range;
}

// Get total services for pagination
try {
    $stmt = $pdo->prepare($count_sql);
    $stmt->execute($params);
    $total_services = $stmt->fetchColumn();
} catch (PDOException $e) {
    error_log("Error counting services: " . $e->getMessage());
}

$total_pages = ceil($total_services / $limit);

$sql .= " LIMIT :limit OFFSET :offset";
$params[':limit'] = $limit;
$params[':offset'] = $offset;

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching services: " . $e->getMessage());
}

// CRUD Operations (placeholders)
// if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
//     switch ($_POST['action']) {
//         case 'add_service':
//             // Validate input, perform INSERT operation
//             break;
//         case 'update_service':
//             // Validate input, perform UPDATE operation
//             break;
//         case 'delete_service':
//             // Validate input, perform DELETE operation
//             break;
//     }
// }

?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $page_dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($current_lang == 'ar') ? 'خدمات الفئة - برنت هب مصر' : 'Category Services - PrintHub Egypt'; ?></title>
    <!-- Consistent CSS from existing system -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <!-- Additional CSS for category services page, if any -->
    <link rel="stylesheet" href="../assets/css/category-services.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="<?php echo $page_dir; ?>">
    <header>
        <div class="container">
            <div class="logo">
                <a href="index.php"><img src="../assets/images/logo.png" alt="PrintHub Egypt Logo"></a>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php"><?php echo ($current_lang == 'ar') ? 'الرئيسية' : 'Home'; ?></a></li>
                    <li><a href="about.php"><?php echo ($current_lang == 'ar') ? 'من نحن' : 'About Us'; ?></a></li>
                    <li><a href="services.php"><?php echo ($current_lang == 'ar') ? 'خدماتنا' : 'Services'; ?></a></li>
                    <li><a href="contact.php"><?php echo ($current_lang == 'ar') ? 'اتصل بنا' : 'Contact'; ?></a></li>
                    <li><a href="?lang=ar" class="lang-switch" data-lang="ar">العربية</a></li>
                    <li><a href="?lang=en" class="lang-switch" data-lang="en">English</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="category-hero">
            <h1><?php echo $category_name[$current_lang]; ?> <?php echo ($current_lang == 'ar') ? 'خدمات' : 'Services'; ?></h1>
            <p><?php echo ($current_lang == 'ar') ? 'استكشف مجموعتنا الواسعة من الخدمات ضمن هذه الفئة.' : 'Explore our wide range of services within this category.'; ?></p>
        </section>

        <section class="filter-sidebar">
            <h2><?php echo ($current_lang == 'ar') ? 'تصفية الخدمات' : 'Filter Services'; ?></h2>
            <form action="" method="GET">
                <input type="hidden" name="category_id" value="<?php echo htmlspecialchars($category_id); ?>">
                <!-- <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>"> -->
                <div class="form-group">
                    <label for="search"><?php echo ($current_lang == 'ar') ? 'بحث:' : 'Search:'; ?></label>
                    <input type="text" id="search" name="search" placeholder="<?php echo ($current_lang == 'ar') ? 'ابحث عن الخدمات...' : 'Search services...'; ?>" value="<?php echo htmlspecialchars($search_query); ?>">
                </div>
                <div class="form-group">
                    <label for="type"><?php echo ($current_lang == 'ar') ? 'نوع الخدمة:' : 'Service Type:'; ?></label>
                    <select id="type" name="type">
                        <option value=""><?php echo ($current_lang == 'ar') ? 'جميع الأنواع' : 'All Types'; ?></option>
                        <option value="digital" <?php echo ($service_type == 'digital') ? 'selected' : ''; ?>><?php echo ($current_lang == 'ar') ? 'الطباعة الرقمية' : 'Digital Printing'; ?></option>
                        <option value="offset" <?php echo ($service_type == 'offset') ? 'selected' : ''; ?>><?php echo ($current_lang == 'ar') ? 'طباعة الأوفست' : 'Offset Printing'; ?></option>
                        <option value="design" <?php echo ($service_type == 'design') ? 'selected' : ''; ?>><?php echo ($current_lang == 'ar') ? 'خدمات التصميم' : 'Design Services'; ?></option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="price_range"><?php echo ($current_lang == 'ar') ? 'نطاق السعر:' : 'Price Range:'; ?></label>
                    <input type="range" id="price_range" name="price_range" min="0" max="1000" value="<?php echo htmlspecialchars($price_range); ?>">
                    <span id="price_value"><?php echo htmlspecialchars($price_range); ?> EGP</span>
                </div>
                <button type="submit" class="btn btn-primary"><?php echo ($current_lang == 'ar') ? 'تطبيق الفلاتر' : 'Apply Filters'; ?></button>
            </form>
        </section>

        <section class="service-list">
            <?php if (!empty($services)): ?>
                <?php foreach ($services as $service): ?>
                    <div class="service-item">
                        <h3><?php echo htmlspecialchars($service['title_' . $current_lang]); ?></h3>
                        <p><?php echo htmlspecialchars($service['description_' . $current_lang]); ?></p>
                        <span class="price"><?php echo ($current_lang == 'ar') ? 'ابتداءً من' : 'Starting from'; ?> <?php echo htmlspecialchars($service['price']); ?> EGP</span>
                        <a href="service-detail.php?id=<?php echo htmlspecialchars($service['id']); ?>" class="btn btn-secondary"><?php echo ($current_lang == 'ar') ? 'عرض التفاصيل' : 'View Details'; ?></a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p><?php echo ($current_lang == 'ar') ? 'لا توجد خدمات متاحة في هذه الفئة.' : 'No services available in this category.'; ?></p>
            <?php endif; ?>
            <!-- Pagination -->
            <div class="pagination">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?category_id=<?php echo htmlspecialchars($category_id); ?>&search=<?php echo htmlspecialchars($search_query); ?>&type=<?php echo htmlspecialchars($service_type); ?>&price_range=<?php echo htmlspecialchars($price_range); ?>&page=<?php echo $i; ?>" class="<?php echo ($i == $page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> PrintHub Egypt. <?php echo ($current_lang == 'ar') ? 'جميع الحقوق محفوظة.' : 'All rights reserved.'; ?></p>
            <div class="social-media">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </footer>

    <!-- Consistent JavaScript from existing system -->
    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <!-- Additional JavaScript for category services page, if any -->
    <script src="../assets/js/category-services.js"></script>
    <script>
        $(document).ready(function() {
            // Language switching logic is now handled by PHP, but keep this for potential AJAX language switching
            $(".lang-switch").on("click", function(e) {
                e.preventDefault();
                var lang = $(this).data("lang");
                window.location.href = "?lang=" + lang + "&category_id=<?php echo htmlspecialchars($category_id); ?>";
            });

            // Price range display update
            $("#price_range").on("input", function() {
                $("#price_value").text($(this).val() + " EGP");
            });

            // AJAX filtering placeholder
            $("form").on("submit", function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                console.log("Filtering with: " + formData);
                // $.ajax({
                //     url: "api/filter-services.php",
                //     method: "GET",
                //     data: formData,
                //     success: function(response) {
                //         $(".service-list").html(response); // Update service list
                //     },
                //     error: function() {
                //         alert("Error applying filters.");
                //     }
                // });
            });
        });
    </script>
</body>
</html>