<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include database configuration and connection
require_once __DIR__ . '/../config/database.php';

// Include language configuration
require_once __DIR__ . '/../config/lang.php';

// Check if user is logged in, redirect if not
if (!isset($_SESSION["user_id"])) {
    header("Location: ../public/login.php"); // Adjust path as per actual login page
    exit();
}

// Set page title and other meta information
$page_title = $lang["my_favorites_title"];
$page_description = $lang["my_favorites_description"];

// Configuration for pagination
$limit = 10; // Number of items per page
$page = isset($_GET["page"]) && is_numeric($_GET["page"]) ? (int)$_GET["page"] : 1;
$offset = ($page - 1) * $limit;

// Search and Filter parameters
$search_query = isset($_GET["search"]) ? trim($_GET["search"]) : "";
$filter_type = isset($_GET["filter"]) && in_array($_GET["filter"], ["service", "vendor"]) ? $_GET["filter"] : "all";

$user_id = $_SESSION["user_id"];
$favorites = [];
$total_favorites = 0;
$error_message = "";

try {
    // Build the base query for fetching favorites
    $sql = "SELECT cf.favorite_id, cf.favorite_type, cf.created_at,
                   s.service_id, s.service_name, s.description AS service_description,
                   v.vendor_id, v.vendor_name, v.address AS vendor_address
            FROM customer_favorites cf
            LEFT JOIN services s ON cf.service_id = s.service_id
            LEFT JOIN vendors v ON cf.vendor_id = v.vendor_id
            WHERE cf.user_id = :user_id";

    $count_sql = "SELECT COUNT(cf.favorite_id) FROM customer_favorites cf WHERE cf.user_id = :user_id";

    $params = [":user_id" => $user_id];

    // Apply filter
    if ($filter_type != "all") {
        $sql .= " AND cf.favorite_type = :filter_type";
        $count_sql .= " AND cf.favorite_type = :filter_type";
        $params[":filter_type"] = $filter_type;
    }

    // Apply search query
    if (!empty($search_query)) {
        $search_param = "%" . $search_query . "%";
        $sql .= " AND (
            (cf.favorite_type = 'service' AND s.service_name LIKE :search_query)
            OR (cf.favorite_type = 'vendor' AND v.vendor_name LIKE :search_query)
        )";
        $count_sql .= " AND (
            (cf.favorite_type = 'service' AND s.service_name LIKE :search_query)
            OR (cf.favorite_type = 'vendor' AND v.vendor_name LIKE :search_query)
        )";
        $params[":search_query"] = $search_param;
    }

    // Get total count for pagination
    $stmt_count = $pdo->prepare($count_sql);
    $stmt_count->execute($params);
    $total_favorites = $stmt_count->fetchColumn();

    // Add pagination to the main query
    $sql .= " ORDER BY cf.created_at DESC LIMIT :limit OFFSET :offset";
    $params[":limit"] = $limit;
    $params[":offset"] = $offset;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $favorites = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Error fetching favorites: " . $e->getMessage());
    $error_message = $lang["error_fetching_favorites"];
}

$total_pages = ceil($total_favorites / $limit);

// Check if it's an AJAX request
if (isset($_GET["ajax"]) && $_GET["ajax"] == "1") {
    header("Content-Type: application/json");
    ob_start(); // Start output buffering

    if (!empty($favorites)) {
        foreach ($favorites as $favorite) {
            ?>
            <div class="favorite-item" data-favorite-id="<?php echo $favorite["favorite_id"]; ?>">
                <div class="favorite-item-header">
                    <h4>
                        <?php if ($favorite["favorite_type"] == "service") : ?>
                            <?php echo htmlspecialchars($favorite["service_name"]); ?> (<?php echo $lang["service"]; ?>)
                        <?php else : ?>
                            <?php echo htmlspecialchars($favorite["vendor_name"]); ?> (<?php echo $lang["vendor"]; ?>)
                        <?php endif; ?>
                    </h4>
                    <span class="favorite-type-badge <?php echo $favorite["favorite_type"]; ?>">
                        <?php echo $lang[$favorite["favorite_type"]]; ?>
                    </span>
                </div>
                <div class="favorite-item-body">
                    <?php if ($favorite["favorite_type"] == "service") : ?>
                        <p><?php echo htmlspecialchars(substr($favorite["service_description"], 0, 150)); ?>...</p>
                    <?php else : ?>
                        <p><?php echo htmlspecialchars($favorite["vendor_address"]); ?></p>
                    <?php endif; ?>
                    <small>Added on: <?php echo date("M d, Y", strtotime($favorite["created_at"])); ?></small>
                </div>
                <div class="favorite-item-actions">
                    <?php if ($favorite["favorite_type"] == "service") : ?>
                        <a href="../public/service_details.php?id=<?php echo $favorite["service_id"]; ?>" class="btn btn-primary"><?php echo $lang["view_details"]; ?></a>
                    <?php else : ?>
                        <a href="../public/vendor_details.php?id=<?php echo $favorite["vendor_id"]; ?>" class="btn btn-primary"><?php echo $lang["view_details"]; ?></a>
                    <?php endif; ?>
                    <button class="btn btn-danger remove-favorite" data-id="<?php echo $favorite["favorite_id"]; ?>" data-type="<?php echo $favorite["favorite_type"]; ?>">
                        <i class="fas fa-trash"></i> <?php echo $lang["remove_from_favorites"]; ?>
                    </button>
                </div>
            </div>
            <?php
        }
    } else {
        echo "<p class=\"no-favorites-message\">" . $lang["no_results_found"] . "</p>";
    }

    $html_content = ob_get_clean(); // Get buffered content

    $response = [
        "success" => true,
        "html" => $html_content,
        "totalPages" => $total_pages,
        "currentPage" => $page,
        "message" => "Favorites fetched successfully."
    ];
    echo json_encode($response);
    exit();
}

// Include header (contains doctype, head, and opening body tags)
include __DIR__ . '/../includes/header.php';
?>

<div class="wrapper">
    <?php
    // Include navigation (contains main navigation bar)
    include __DIR__ . '/../includes/navigation.php';
    ?>

    <main class="main-content">
        <section class="favorites-hero">
            <div class="container">
                <h1><?php echo $lang["my_favorites_title"]; ?></h1>
                <p><?php echo $lang["my_favorites_description"]; ?></p>
            </div>
        </section>

        <section class="favorites-list container">
            <?php if (!empty($error_message)) : ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <div class="favorites-controls">
                <div class="favorites-search">
                    <input type="text" id="favoriteSearch" placeholder="<?php echo $lang["search_favorites"]; ?>" value="<?php echo htmlspecialchars($search_query); ?>">
                    <button id="searchButton"><i class="fas fa-search"></i></button>
                </div>
                <div class="favorites-filter">
                    <label for="favoriteFilter"><?php echo $lang["filter_by"]; ?>:</label>
                    <select id="favoriteFilter">
                        <option value="all" <?php echo $filter_type == "all" ? "selected" : ""; ?>><?php echo $lang["all"]; ?></option>
                        <option value="service" <?php echo $filter_type == "service" ? "selected" : ""; ?>><?php echo $lang["service"]; ?></option>
                        <option value="vendor" <?php echo $filter_type == "vendor" ? "selected" : ""; ?>><?php echo $lang["vendor"]; ?></option>
                    </select>
                </div>
            </div>

            <div class="favorites-grid" id="favoritesGrid">
                <?php if (!empty($favorites)) : ?>
                    <?php foreach ($favorites as $favorite) : ?>
                        <div class="favorite-item" data-favorite-id="<?php echo $favorite["favorite_id"]; ?>">
                            <div class="favorite-item-header">
                                <h4>
                                    <?php if ($favorite["favorite_type"] == "service") : ?>
                                        <?php echo htmlspecialchars($favorite["service_name"]); ?> (<?php echo $lang["service"]; ?>)
                                    <?php else : ?>
                                        <?php echo htmlspecialchars($favorite["vendor_name"]); ?> (<?php echo $lang["vendor"]; ?>)
                                    <?php endif; ?>
                                </h4>
                                <span class="favorite-type-badge <?php echo $favorite["favorite_type"]; ?>">
                                    <?php echo $lang[$favorite["favorite_type"]]; ?>
                                </span>
                            </div>
                            <div class="favorite-item-body">
                                <?php if ($favorite["favorite_type"] == "service") : ?>
                                    <p><?php echo htmlspecialchars(substr($favorite["service_description"], 0, 150)); ?>...</p>
                                <?php else : ?>
                                    <p><?php echo htmlspecialchars($favorite["vendor_address"]); ?></p>
                                <?php endif; ?>
                                <small>Added on: <?php echo date("M d, Y", strtotime($favorite["created_at"])); ?></small>
                            </div>
                            <div class="favorite-item-actions">
                                <?php if ($favorite["favorite_type"] == "service") : ?>
                                    <a href="../public/service_details.php?id=<?php echo $favorite["service_id"]; ?>" class="btn btn-primary"><?php echo $lang["view_details"]; ?></a>
                                <?php else : ?>
                                    <a href="../public/vendor_details.php?id=<?php echo $favorite["vendor_id"]; ?>" class="btn btn-primary"><?php echo $lang["view_details"]; ?></a>
                                <?php endif; ?>
                                <button class="btn btn-danger remove-favorite" data-id="<?php echo $favorite["favorite_id"]; ?>" data-type="<?php echo $favorite["favorite_type"]; ?>">
                                    <i class="fas fa-trash"></i> <?php echo $lang["remove_from_favorites"]; ?>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p class="no-favorites-message"><?php echo $lang["no_favorites_yet"]; ?></p>
                <?php endif; ?>
            </div>

            <?php if ($total_pages > 1) : ?>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                        <button class="page-link <?php echo ($i == $page) ? 'active' : ''; ?>" data-page="<?php echo $i; ?>">
                            <?php echo $i; ?>
                        </button>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php
    // Include footer (contains closing body and html tags)
    include __DIR__ . '/../includes/footer.php';
    ?>
</div>

<script src="../assets/js/favorites.js"></script>

<?php
// Placeholder for other necessary files
// config/database.php
// config/lang.php
// includes/header.php
// includes/navigation.php
// includes/footer.php
// assets/css/favorites.css
// assets/js/favorites.js
// api/add_favorite.php
// api/remove_favorite.php

// --- config/database.php ---
/*
<?php
// config.php (example)

define('DB_HOST', 'localhost');
define('DB_NAME', 'printhub_db');
define('DB_USER', 'db_user');
define('DB_PASS', 'db_password');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Database connection error: " . $e->getMessage(), 0);
    die("Connection failed: Please try again later.");
}
?>
*/

// --- config/lang.php ---
/*
<?php
// config/lang.php (example)

// Default language
if (!isset($_SESSION["lang"])) {
    $_SESSION["lang"] = "en";
}

// Switch language if requested
if (isset($_GET["lang"]) && in_array($_GET["lang"], ["en", "ar"])) {
    $_SESSION["lang"] = $_GET["lang"];
}

$lang = [];

if ($_SESSION["lang"] == "en") {
    $lang = [
        "home" => "Home",
        "services" => "Services",
        "vendors" => "Vendors",
        "about" => "About",
        "contact" => "Contact",
        "login" => "Login",
        "register" => "Register",
        "dashboard" => "Dashboard",
        "favorites" => "Favorites",
        "logout" => "Logout",
        "search_placeholder" => "Search for printing services...",
        "my_favorites_title" => "My Favorites",
        "my_favorites_description" => "Manage your saved services and vendors.",
        "about_us" => "About Us",
        "footer_about_text" => "PrintHub Egypt is your premier platform for connecting with top printing service providers across Egypt.",
        "quick_links" => "Quick Links",
        "privacy_policy" => "Privacy Policy",
        "contact_us" => "Contact Us",
        "follow_us" => "Follow Us",
        "all_rights_reserved" => "All Rights Reserved",
        "no_favorites_yet" => "You haven't added any favorites yet.",
        "add_to_favorites" => "Add to Favorites",
        "remove_from_favorites" => "Remove from Favorites",
        "view_details" => "View Details",
        "search_favorites" => "Search Favorites",
        "filter_by" => "Filter by",
        "all" => "All",
        "service" => "Service",
        "vendor" => "Vendor",
        "load_more" => "Load More",
        "confirm_remove" => "Are you sure you want to remove this from your favorites?",
        "favorite_added_success" => "Added to favorites successfully!",
        "favorite_removed_success" => "Removed from favorites successfully!",
        "error_adding_favorite" => "Error adding favorite.",
        "error_removing_favorite" => "Error removing favorite.",
        "error_fetching_favorites" => "Error fetching favorites.",
        "no_results_found" => "No results found."
    ];
} elseif ($_SESSION["lang"] == "ar") {
    $lang = [
        "home" => "الرئيسية",
        "services" => "الخدمات",
        "vendors" => "الموردين",
        "about" => "عنا",
        "contact" => "اتصل بنا",
        "login" => "تسجيل الدخول",
        "register" => "التسجيل",
        "dashboard" => "لوحة التحكم",
        "favorites" => "المفضلة",
        "logout" => "تسجيل الخروج",
        "search_placeholder" => "ابحث عن خدمات الطباعة...",
        "my_favorites_title" => "مفضلاتي",
        "my_favorites_description" => "إدارة خدماتك ومورديك المحفوظة.",
        "about_us" => "عنا",
        "footer_about_text" => "برينت هب مصر هي بوابتك الرئيسية للتواصل مع أفضل مزودي خدمات الطباعة في جميع أنحاء مصر.",
        "quick_links" => "روابط سريعة",
        "privacy_policy" => "سياسة الخصوصية",
        "contact_us" => "اتصل بنا",
        "follow_us" => "تابعنا",
        "all_rights_reserved" => "جميع الحقوق محفوظة",
        "no_favorites_yet" => "لم تقم بإضافة أي مفضلات بعد.",
        "add_to_favorites" => "أضف إلى المفضلة",
        "remove_from_favorites" => "إزالة من المفضلة",
        "view_details" => "عرض التفاصيل",
        "search_favorites" => "البحث في المفضلة",
        "filter_by" => "تصفية حسب",
        "all" => "الكل",
        "service" => "خدمة",
        "vendor" => "مورد",
        "load_more" => "تحميل المزيد",
        "confirm_remove" => "هل أنت متأكد أنك تريد إزالة هذا من مفضلاتك؟",
        "favorite_added_success" => "تمت الإضافة إلى المفضلة بنجاح!",
        "favorite_removed_success" => "تمت الإزالة من المفضلة بنجاح!",
        "error_adding_favorite" => "خطأ في إضافة المفضلة.",
        "error_removing_favorite" => "خطأ في إزالة المفضلة.",
        "error_fetching_favorites" => "خطأ في جلب المفضلة.",
        "no_results_found" => "لم يتم العثور على نتائج."
    ];
}
?>
*/

// --- includes/header.php ---
/*
<!DOCTYPE html>
<html lang="<?php echo $_SESSION["lang"] ?? "en"; ?>" dir="<?php echo ($_SESSION["lang"] ?? "en") == "ar" ? "rtl" : "ltr"; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? "PrintHub Egypt"; ?></title>
    <meta name="description" content="<?php echo $page_description ?? "PrintHub Egypt - Your Gateway to Quality Printing Services"; ?>">
    <!-- Favicon -->
    <link rel="icon" href="../assets/images/favicon.ico" type="image/x-icon">
    <!-- Main CSS file -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Custom styles for favorites page (if any) -->
    <link rel="stylesheet" href="../assets/css/favorites.css">
</head>
<body class="<?php echo ($_SESSION["lang"] ?? "en") == "ar" ? "rtl-layout" : "ltr-layout"; ?>">
*/

// --- includes/navigation.php ---
/*
<header class="main-header">
    <div class="container">
        <div class="logo">
            <a href="../public/index.php">PrintHub Egypt</a>
        </div>
        <nav class="main-nav">
            <ul>
                <li><a href="../public/index.php"><?php echo $lang["home"]; ?></a></li>
                <li><a href="../public/services.php"><?php echo $lang["services"]; ?></a></li>
                <li><a href="../public/vendors.php"><?php echo $lang["vendors"]; ?></a></li>
                <li><a href="../public/about.php"><?php echo $lang["about"]; ?></a></li>
                <li><a href="../public/contact.php"><?php echo $lang["contact"]; ?></a></li>
                <?php if (isset($_SESSION["user_id"])) : ?>
                    <li><a href="customer/dashboard.php"><?php echo $lang["dashboard"]; ?></a></li>
                    <li><a href="customer/favorites.php" class="active"><?php echo $lang["favorites"]; ?></a></li>
                    <li><a href="../public/logout.php"><?php echo $lang["logout"]; ?></a></li>
                <?php else : ?>
                    <li><a href="../public/login.php"><?php echo $lang["login"]; ?></a></li>
                    <li><a href="../public/register.php"><?php echo $lang["register"]; ?></a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <div class="header-actions">
            <div class="language-switcher">
                <a href="?lang=en" class="<?php echo ($_SESSION["lang"] ?? "en") == "en" ? "active" : ""; ?>">EN</a>
                <span>|</span>
                <a href="?lang=ar" class="<?php echo ($_SESSION["lang"] ?? "en") == "ar" ? "active" : ""; ?>">عربي</a>
            </div>
            <div class="search-bar-header">
                <input type="text" placeholder="<?php echo $lang["search_placeholder"]; ?>">
                <button><i class="fas fa-search"></i></button>
            </div>
        </div>
    </div>
</header>
*/

// --- includes/footer.php ---
/*
<footer class="main-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section about">
                <h3><?php echo $lang["about_us"]; ?></h3>
                <p><?php echo $lang["footer_about_text"]; ?></p>
            </div>
            <div class="footer-section links">
                <h3><?php echo $lang["quick_links"]; ?></h3>
                <ul>
                    <li><a href="../public/about.php"><?php echo $lang["about"]; ?></a></li>
                    <li><a href="../public/services.php"><?php echo $lang["services"]; ?></a></li>
                    <li><a href="../public/contact.php"><?php echo $lang["contact"]; ?></a></li>
                    <li><a href="../public/privacy.php"><?php echo $lang["privacy_policy"]; ?></a></li>
                </ul>
            </div>
            <div class="footer-section contact">
                <h3><?php echo $lang["contact_us"]; ?></h3>
                <p><i class="fas fa-envelope"></i> info@printhubegypt.com</p>
                <p><i class="fas fa-phone"></i> +20 123 456 7890</p>
            </div>
            <div class="footer-section social">
                <h3><?php echo $lang["follow_us"]; ?></h3>
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?php echo date("Y"); ?> PrintHub Egypt. <?php echo $lang["all_rights_reserved"]; ?>.
        </div>
    </div>
</footer>
</body>
</html>
*/

// --- assets/css/favorites.css ---
/*
/* assets/css/favorites.css */

/* Hero Section */
.favorites-hero {
    background-color: var(--primary-blue);
    color: #fff;
    padding: 60px 0;
    text-align: center;
}

.favorites-hero h1 {
    font-size: 3em;
    margin-bottom: 10px;
}

.favorites-hero p {
    font-size: 1.2em;
    opacity: 0.9;
}

/* Favorites List Section */
.favorites-list {
    padding: 40px 0;
}

.favorites-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}

.favorites-search input[type="text"] {
    width: 250px;
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1em;
}

.favorites-filter select {
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1em;
    background-color: #fff;
}

.favorites-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.favorite-item {
    background-color: #fff;
    border: 1px solid #eee;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform 0.2s ease-in-out;
}

.favorite-item:hover {
    transform: translateY(-5px);
}

.favorite-item-header {
    padding: 15px;
    background-color: var(--light-gray);
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.favorite-item-header h4 {
    margin: 0;
    font-size: 1.2em;
    color: var(--primary-blue);
}

.favorite-item-body {
    padding: 15px;
    flex-grow: 1;
}

.favorite-item-body p {
    font-size: 0.95em;
    line-height: 1.6;
    color: #555;
}

.favorite-item-actions {
    padding: 15px;
    border-top: 1px solid #eee;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.favorite-item-actions .btn {
    padding: 8px 15px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 0.9em;
    transition: background-color 0.2s ease;
}

.favorite-item-actions .btn-primary {
    background-color: var(--primary-green);
    color: #fff;
}

.favorite-item-actions .btn-primary:hover {
    background-color: #218838;
}

.favorite-item-actions .btn-danger {
    background-color: #dc3545;
    color: #fff;
}

.favorite-item-actions .btn-danger:hover {
    background-color: #c82333;
}

.no-favorites-message {
    text-align: center;
    padding: 50px 0;
    font-size: 1.3em;
    color: #777;
}

.pagination {
    display: flex;
    justify-content: center;
    margin-top: 40px;
}

.pagination button {
    background-color: var(--primary-blue);
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1em;
    transition: background-color 0.2s ease;
}

.pagination button:hover {
    background-color: #0056b3;
}

.pagination button:disabled {
    background-color: #cccccc;
    cursor: not-allowed;
}

/* RTL adjustments */
.rtl-layout .favorites-controls {
    flex-direction: row-reverse;
}

.rtl-layout .favorite-item-actions {
    justify-content: flex-start;
}

/* Responsive Design */
@media (max-width: 768px) {
    .favorites-hero h1 {
        font-size: 2.5em;
    }

    .favorites-hero p {
        font-size: 1em;
    }

    .favorites-controls {
        flex-direction: column;
        align-items: stretch;
    }

    .favorites-search input[type="text"],
    .favorites-filter select {
        width: 100%;
    }

    .favorites-grid {
        grid-template-columns: 1fr;
    }
}
*/

// --- assets/js/favorites.js ---
/*
// assets/js/favorites.js

document.addEventListener("DOMContentLoaded", function() {
    const favoritesGrid = document.getElementById("favoritesGrid");
    const favoriteSearch = document.getElementById("favoriteSearch");
    const favoriteFilter = document.getElementById("favoriteFilter");
    const searchButton = document.getElementById("searchButton");
    const paginationContainer = document.querySelector(".pagination");

    let currentPage = <?php echo $page; ?>;
    let currentSearchQuery = "<?php echo htmlspecialchars($search_query); ?>";
    let currentFilterType = "<?php echo htmlspecialchars($filter_type); ?>";

    function fetchFavorites(page, searchQuery, filterType) {
        const url = new URL(window.location.origin + window.location.pathname);
        url.searchParams.set("page", page);
        if (searchQuery) url.searchParams.set("search", searchQuery);
        else url.searchParams.delete("search");
        if (filterType && filterType !== "all") url.searchParams.set("filter", filterType);
        else url.searchParams.delete("filter");

        // Update URL without reloading page
        window.history.pushState({ page, searchQuery, filterType }, "", url);

        fetch(url.toString() + "&ajax=1") // Add an AJAX flag to the request
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    favoritesGrid.innerHTML = data.html;
                    updatePagination(data.totalPages, data.currentPage);
                    attachRemoveFavoriteListeners();
                } else {
                    favoritesGrid.innerHTML = `<p class="no-favorites-message">${data.message}</p>`;
                    paginationContainer.innerHTML = '';
                }
            })
            .catch(error => {
                console.error("Error fetching favorites:", error);
                favoritesGrid.innerHTML = `<p class="no-favorites-message"><?php echo $lang["error_fetching_favorites"]; ?></p>`;
                paginationContainer.innerHTML = '';
            });
    }

    function updatePagination(totalPages, currentPage) {
        paginationContainer.innerHTML = '';
        if (totalPages > 1) {
            for (let i = 1; i <= totalPages; i++) {
                const button = document.createElement("button");
                button.classList.add("page-link");
                if (i === currentPage) {
                    button.classList.add("active");
                }
                button.dataset.page = i;
                button.textContent = i;
                paginationContainer.appendChild(button);
            }
        }
    }

    function attachRemoveFavoriteListeners() {
        document.querySelectorAll(".remove-favorite").forEach(button => {
            button.addEventListener("click", function() {
                if (confirm("<?php echo $lang["confirm_remove"]; ?>")) {
                    const favoriteId = this.dataset.id;
                    fetch("../api/remove_favorite.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded",
                        },
                        body: `favorite_id=${favoriteId}`,
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            fetchFavorites(currentPage, currentSearchQuery, currentFilterType); // Reload favorites
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(error => {
                        console.error("Error removing favorite:", error);
                        alert("<?php echo $lang["error_removing_favorite"]; ?>");
                    });
                }
            });
        });
    }

    // Event Listeners
    searchButton.addEventListener("click", function() {
        currentSearchQuery = favoriteSearch.value;
        currentPage = 1;
        fetchFavorites(currentPage, currentSearchQuery, currentFilterType);
    });

    favoriteSearch.addEventListener("keypress", function(e) {
        if (e.key === "Enter") {
            searchButton.click();
        }
    });

    favoriteFilter.addEventListener("change", function() {
        currentFilterType = this.value;
        currentPage = 1;
        fetchFavorites(currentPage, currentSearchQuery, currentFilterType);
    });

    if (paginationContainer) {
        paginationContainer.addEventListener("click", function(e) {
            if (e.target.classList.contains("page-link")) {
                currentPage = parseInt(e.target.dataset.page);
                fetchFavorites(currentPage, currentSearchQuery, currentFilterType);
            }
        });
    }

    // Initial attachment of listeners
    attachRemoveFavoriteListeners();
});

// Function to add a favorite (can be called from other pages)
function addFavorite(itemId, itemType) {
    fetch("../api/add_favorite.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: `item_id=${itemId}&item_type=${itemType}`,
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            // Optionally, update UI on the current page if it shows favorite status
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error("Error adding favorite:", error);
        alert("<?php echo $lang["error_adding_favorite"]; ?>");
    });
}
*/

// --- api/add_favorite.php ---
/*
<?php
// api/add_favorite.php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/lang.php";

$response = ["success" => false, "message" => $lang["error_adding_favorite"]];

if (!isset($_SESSION["user_id"])) {
    $response["message"] = "User not authenticated.";
    echo json_encode($response);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = $_SESSION["user_id"];
    $item_id = filter_input(INPUT_POST, "item_id", FILTER_VALIDATE_INT);
    $item_type = filter_input(INPUT_POST, "item_type", FILTER_SANITIZE_STRING);

    if (!$item_id || !in_array($item_type, ["service", "vendor"])) {
        $response["message"] = "Invalid item ID or type.";
        echo json_encode($response);
        exit();
    }

    try {
        // Check if already favorited
        $check_sql = "SELECT favorite_id FROM customer_favorites WHERE user_id = :user_id";
        if ($item_type == "service") {
            $check_sql .= " AND service_id = :item_id AND favorite_type = 'service'";
        } else {
            $check_sql .= " AND vendor_id = :item_id AND favorite_type = 'vendor'";
        }
        $stmt_check = $pdo->prepare($check_sql);
        $stmt_check->execute([":user_id" => $user_id, ":item_id" => $item_id]);

        if ($stmt_check->fetch()) {
            $response["message"] = "Item already in favorites.";
            echo json_encode($response);
            exit();
        }

        $sql = "INSERT INTO customer_favorites (user_id, service_id, vendor_id, favorite_type, created_at)
                VALUES (:user_id, :service_id, :vendor_id, :favorite_type, NOW())";
        $stmt = $pdo->prepare($sql);

        $service_id = ($item_type == "service") ? $item_id : NULL;
        $vendor_id = ($item_type == "vendor") ? $item_id : NULL;

        $stmt->execute([
            ":user_id" => $user_id,
            ":service_id" => $service_id,
            ":vendor_id" => $vendor_id,
            ":favorite_type" => $item_type
        ]);

        $response["success"] = true;
        $response["message"] = $lang["favorite_added_success"];
    } catch (PDOException $e) {
        error_log("Add favorite error: " . $e->getMessage());
        $response["message"] = $lang["error_adding_favorite"] . " " . $e->getMessage(); // For debugging, remove in production
    }
}

echo json_encode($response);
?>
*/

// --- api/remove_favorite.php ---
/*
<?php
// api/remove_favorite.php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/lang.php";

$response = ["success" => false, "message" => $lang["error_removing_favorite"]];

if (!isset($_SESSION["user_id"])) {
    $response["message"] = "User not authenticated.";
    echo json_encode($response);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = $_SESSION["user_id"];
    $favorite_id = filter_input(INPUT_POST, "favorite_id", FILTER_VALIDATE_INT);

    if (!$favorite_id) {
        $response["message"] = "Invalid favorite ID.";
        echo json_encode($response);
        exit();
    }

    try {
        $sql = "DELETE FROM customer_favorites WHERE favorite_id = :favorite_id AND user_id = :user_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([":favorite_id" => $favorite_id, ":user_id" => $user_id]);

        if ($stmt->rowCount() > 0) {
            $response["success"] = true;
            $response["message"] = $lang["favorite_removed_success"];
        } else {
            $response["message"] = "Favorite not found or not authorized to remove.";
        }
    } catch (PDOException $e) {
        error_log("Remove favorite error: " . $e->getMessage());
        $response["message"] = $lang["error_removing_favorite"] . " " . $e->getMessage(); // For debugging, remove in production
    }
}

echo json_encode($response);
?>
*/
?>