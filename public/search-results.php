<?php
// Include database configuration and utility functions
require_once __DIR__ . 
    '/../config/database.php'; // Assuming config is in parent directory
require_once __DIR__ . 
    '/../includes/functions.php'; // Assuming functions are in parent directory

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Generate CSRF token for form submission
$csrf_token = generate_csrf_token();

// Initialize language
$current_lang = get_current_language();
$dir = ($current_lang === 'ar') ? 'rtl' : 'ltr';

// Database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("<h1>Service Unavailable</h1><p>We are currently experiencing technical difficulties. Please try again later.</p>");
}

// --- Search and Filtering Logic ---
$search_query = sanitize_input($_GET['query'] ?? '');
$category_filter = sanitize_input($_GET['category'] ?? '');
$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
$page = ($page < 1) ? 1 : $page;
$limit = 10; // Number of results per page
$offset = ($page - 1) * $limit;

// Base SQL query for services
$sql = "SELECT service_id, service_name_en, service_name_ar, service_description_en, service_description_ar, price FROM services WHERE 1=1";
$params = [];

// Add search query condition
if (!empty($search_query)) {
    $sql .= " AND (service_name_en LIKE :search_query_en OR service_name_ar LIKE :search_query_ar OR service_description_en LIKE :search_query_en2 OR service_description_ar LIKE :search_query_ar2)";
    $params[':search_query_en'] = '%' . $search_query . '%';
    $params[':search_query_ar'] = '%' . $search_query . '%';
    $params[':search_query_en2'] = '%' . $search_query . '%';
    $params[':search_query_ar2'] = '%' . $search_query . '%';
}

// Add category filter condition
if (!empty($category_filter)) {
    $sql .= " AND category_id = :category_id";
    $params[':category_id'] = $category_filter;
}

// Count total results for pagination
$count_sql = "SELECT COUNT(*) FROM services WHERE 1=1";
$count_params = [];
if (!empty($search_query)) {
    $count_sql .= " AND (service_name_en LIKE :search_query_en OR service_name_ar LIKE :search_query_ar OR service_description_en LIKE :search_query_en2 OR service_description_ar LIKE :search_query_ar2)";
    $count_params[':search_query_en'] = '%' . $search_query . '%';
    $count_params[':search_query_ar'] = '%' . $search_query . '%';
    $count_params[':search_query_en2'] = '%' . $search_query . '%';
    $count_params[':search_query_ar2'] = '%' . $search_query . '%';
}
if (!empty($category_filter)) {
    $count_sql .= " AND category_id = :category_id";
    $count_params[':category_id'] = $category_filter;
}

try {
    $stmt_count = $pdo->prepare($count_sql);
    foreach ($count_params as $key => &$val) {
        $stmt_count->bindParam($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt_count->execute();
    $total_results = $stmt_count->fetchColumn();
} catch (PDOException $e) {
    error_log("Error counting services: " . $e->getMessage());
    $total_results = 0;
}

$total_pages = ceil($total_results / $limit);

// Add pagination to main query
$sql .= " LIMIT :limit OFFSET :offset";
$params[':limit'] = $limit;
$params[':offset'] = $offset;

$services = [];
try {
    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => &$val) {
        $stmt->bindParam($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->execute();
    $services = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching services: " . $e->getMessage());
    $_SESSION['error_message'] = "Could not retrieve services. Please try again later.";
}

// Fetch categories for the filter dropdown
$categories = [];
try {
    $stmt_categories = $pdo->query("SELECT category_id, category_name_en, category_name_ar FROM categories ORDER BY category_name_en");
    $categories = $stmt_categories->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching categories: " . $e->getMessage());
}

// Handle AJAX request
if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
    header('Content-Type: application/json');
    echo json_encode([
        'services' => $services,
        'total_results' => $total_results,
        'total_pages' => $total_pages,
        'page' => $page,
        'current_lang' => $current_lang
    ]);
    exit();
}

?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($current_lang === 'ar') ? 'نتائج البحث - برنت هب مصر' : 'Search Results - PrintHub Egypt'; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/search-results.css">
</head>
<body class="<?php echo $current_lang; ?>">
    <header>
        <div class="container">
            <h1>PrintHub Egypt</h1>
            <nav>
                <ul>
                    <li><a href="index.php?lang=<?php echo $current_lang; ?>"><?php echo ($current_lang === 'ar') ? 'الرئيسية' : 'Home'; ?></a></li>
                    <li><a href="#"><?php echo ($current_lang === 'ar') ? 'خدماتنا' : 'Services'; ?></a></li>
                    <li><a href="#"><?php echo ($current_lang === 'ar') ? 'من نحن' : 'About Us'; ?></a></li>
                    <li><a href="#"><?php echo ($current_lang === 'ar') ? 'اتصل بنا' : 'Contact'; ?></a></li>
                    <li><a href="#" class="lang-switch" data-lang="<?php echo ($current_lang === 'ar') ? 'en' : 'ar'; ?>"><?php echo ($current_lang === 'ar') ? 'English' : 'العربية'; ?></a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="search-section">
            <h2><?php echo ($current_lang === 'ar') ? 'نتائج البحث' : 'Search Results'; ?></h2>
            <div class="search-form">
                <form action="search-results.php" method="GET">
                    <input type="hidden" name="lang" value="<?php echo $current_lang; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="text" name="query" placeholder="<?php echo ($current_lang === 'ar') ? 'ابحث عن خدمات...' : 'Search for services...'; ?>" value="<?php echo htmlspecialchars($search_query); ?>">
                    <select name="category">
                        <option value=""><?php echo ($current_lang === 'ar') ? 'جميع الفئات' : 'All Categories'; ?></option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo htmlspecialchars($category['category_id']); ?>" <?php echo ($category_filter == $category['category_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars(($current_lang === 'ar') ? $category['category_name_ar'] : $category['category_name_en']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit"><?php echo ($current_lang === 'ar') ? 'بحث' : 'Search'; ?></button>
                </form>
            </div>
            <div class="filter-options">
                <?php if (isset($_SESSION['error_message'])): ?>
                    <p class="error-message"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></p>
                <?php endif; ?>
            </div>
            <div class="service-listings">
                <?php if (!empty($services)): ?>
                    <?php foreach ($services as $service): ?>
                        <div class="service-item">
                            <h3><?php echo htmlspecialchars(($current_lang === 'ar') ? $service['service_name_ar'] : $service['service_name_en']); ?></h3>
                            <p><?php echo htmlspecialchars(($current_lang === 'ar') ? $service['service_description_ar'] : $service['service_description_en']); ?></p>
                            <p><strong><?php echo ($current_lang === 'ar') ? 'السعر:' : 'Price:'; ?></strong> $<?php echo htmlspecialchars(number_format($service['price'], 2)); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p><?php echo ($current_lang === 'ar') ? 'لا توجد خدمات مطابقة لمعايير البحث الخاصة بك.' : 'No services found matching your criteria.'; ?></p>
                <?php endif; ?>
            </div>
            <div class="pagination">
                <?php if ($total_pages > 1): ?>
                    <nav>
                        <ul>
                            <?php if ($page > 1): ?>
                                <li><a href="?query=<?php echo urlencode($search_query); ?>&category=<?php echo urlencode($category_filter); ?>&page=<?php echo $page - 1; ?>&lang=<?php echo $current_lang; ?>"><?php echo ($current_lang === 'ar') ? 'السابق' : 'Previous'; ?></a></li>
                            <?php endif; ?>
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li <?php echo ($i == $page) ? 'class="active"' : ''; ?>><a href="?query=<?php echo urlencode($search_query); ?>&category=<?php echo urlencode($category_filter); ?>&page=<?php echo $i; ?>&lang=<?php echo $current_lang; ?>"><?php echo $i; ?></a></li>
                            <?php endfor; ?>
                            <?php if ($page < $total_pages): ?>
                                <li><a href="?query=<?php echo urlencode($search_query); ?>&category=<?php echo urlencode($category_filter); ?>&page=<?php echo $page + 1; ?>&lang=<?php echo $current_lang; ?>"><?php echo ($current_lang === 'ar') ? 'التالي' : 'Next'; ?></a></li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> PrintHub Egypt. All rights reserved.</p>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/search-results.js"></script>
</body>
</html>
