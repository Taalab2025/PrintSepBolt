<?php
// Start session, include necessary files, and handle language switching
session_start();

// Include database connection and other common functions here
require_once __DIR__ . "/config/db.php"; // Placeholder for database config
require_once __DIR__ . "/includes/functions.php"; // Placeholder for common functions

// --- Authentication Check (Placeholder) ---
// In a real system, you might include an authentication check here.
// For example: if (!isAuthenticated()) { header("Location: login.php"); exit(); }

// Language handling (example, adapt to actual implementation)
if (isset($_GET["lang"]) && ($_GET["lang"] == "en" || $_GET["lang"] == "ar")) {
    $_SESSION["lang"] = $_GET["lang"];
} else if (!isset($_SESSION["lang"])) {
    $_SESSION["lang"] = "en"; // Default language
}
$lang = $_SESSION["lang"];

// Load translations
$translations = loadTranslations($lang);

// Set RTL for Arabic
$direction = ($lang == "ar") ? "rtl" : "ltr";
$lang_attr = ($lang == "ar") ? "ar" : "en";

// --- Database Interaction (Placeholder) ---
$vendorOfferings = [];
$search_query = $_GET["search"] ?? "";
$filter_category = $_GET["category"] ?? "";
$page = $_GET["page"] ?? 1;
$limit = 5; // Items per page
$offset = ($page - 1) * $limit;

try {
    $pdo = connectDB();
    $sql = "SELECT * FROM vendor_services WHERE 1=1";
    $params = [];

    if (!empty($search_query)) {
        $sql .= " AND (service_name LIKE :search_query OR description LIKE :search_query OR vendor_name LIKE :search_query)";
        $params[":search_query"] = "%" . $search_query . "%";
    }
    if (!empty($filter_category)) {
        $sql .= " AND category = :category";
        $params[":category"] = $filter_category;
    }

    // Get total count for pagination
    $count_sql = "SELECT COUNT(*) FROM vendor_services WHERE 1=1";
    $count_params = [];
    if (!empty($search_query)) {
        $count_sql .= " AND (service_name LIKE :search_query OR description LIKE :search_query OR vendor_name LIKE :search_query)";
        $count_params[":search_query"] = "%" . $search_query . "%";
    }
    if (!empty($filter_category)) {
        $count_sql .= " AND category = :category";
        $count_params[":category"] = $filter_category;
    }

    $count_stmt = $pdo->prepare($count_sql);
    $count_stmt->execute($count_params);
    $total_items = $count_stmt->fetchColumn();
    $total_pages = ceil($total_items / $limit);

    $sql .= " LIMIT :limit OFFSET :offset";
    $params[":limit"] = $limit;
    $params[":offset"] = $offset;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $vendorOfferings = $stmt->fetchAll();

    // If no data from DB, use hardcoded dummy data
    if (empty($vendorOfferings)) {
        $vendorOfferings = [
            ["id" => 1, "vendor_name" => "PrintFast", "service_name" => "Business Cards", "description" => "High-quality business card printing with various finishes.", "price" => "150 EGP", "image" => "https://via.placeholder.com/150/0000FF/FFFFFF?text=Business+Cards", "category" => "Business Cards"],
            ["id" => 2, "vendor_name" => "EgyptPrint", "service_name" => "Brochure Printing", "description" => "Customizable brochures for marketing campaigns.", "price" => "300 EGP", "image" => "https://via.placeholder.com/150/008000/FFFFFF?text=Brochures", "category" => "Brochures & Flyers"],
            ["id" => 3, "vendor_name" => "QuickPrint", "service_name" => "Large Format Banners", "description" => "Durable banners for indoor and outdoor advertising.", "price" => "500 EGP", "image" => "https://via.placeholder.com/150/FF0000/FFFFFF?text=Banners", "category" => "Banners & Signs"],
            ["id" => 4, "vendor_name" => "PrintFast", "service_name" => "Custom Packaging", "description" => "Tailored packaging solutions for all product types.", "price" => "700 EGP", "image" => "https://via.placeholder.com/150/FFFF00/000000?text=Packaging", "category" => "Packaging & Boxes"],
            ["id" => 5, "vendor_name" => "EgyptPrint", "service_name" => "Promotional Mugs", "description" => "Branded mugs for corporate gifts and events.", "price" => "80 EGP", "image" => "https://via.placeholder.com/150/00FFFF/000000?text=Mugs", "category" => "Promotional Products"],
        ];
    }

} catch (PDOException $e) {
    error_log("Error fetching vendor offerings: " . $e->getMessage());
    // Fallback to dummy data if DB connection fails
    $vendorOfferings = [
        ["id" => 1, "vendor_name" => "PrintFast", "service_name" => "Business Cards", "description" => "High-quality business card printing with various finishes.", "price" => "150 EGP", "image" => "https://via.placeholder.com/150/0000FF/FFFFFF?text=Business+Cards", "category" => "Business Cards"],
        ["id" => 2, "vendor_name" => "EgyptPrint", "service_name" => "Brochure Printing", "description" => "Customizable brochures for marketing campaigns.", "price" => "300 EGP", "image" => "https://via.placeholder.com/150/008000/FFFFFF?text=Brochures", "category" => "Brochures & Flyers"],
        ["id" => 3, "vendor_name" => "QuickPrint", "service_name" => "Large Format Banners", "description" => "Durable banners for indoor and outdoor advertising.", "price" => "500 EGP", "image" => "https://via.placeholder.com/150/FF0000/FFFFFF?text=Banners", "category" => "Banners & Signs"],
        ["id" => 4, "vendor_name" => "PrintFast", "service_name" => "Custom Packaging", "description" => "Tailored packaging solutions for all product types.", "price" => "700 EGP", "image" => "https://via.placeholder.com/150/FFFF00/000000?text=Packaging", "category" => "Packaging & Boxes"],
        ["id" => 5, "vendor_name" => "EgyptPrint", "service_name" => "Promotional Mugs", "description" => "Branded mugs for corporate gifts and events.", "price" => "80 EGP", "image" => "https://via.placeholder.com/150/00FFFF/000000?text=Mugs", "category" => "Promotional Products"],
    ];
    $total_pages = 1;
}

// Dummy categories for filter dropdown
$categories = [
    "Business Cards",
    "Brochures & Flyers",
    "Banners & Signs",
    "Packaging & Boxes",
    "Promotional Products",
    "Stationery"
];

?>
<!DOCTYPE html>
<html lang="<?php echo $lang_attr; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $translations["vendor_services_title"]; ?> | PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* RTL specific styles */
        <?php if ($lang == "ar"): ?>
        body {
            direction: rtl;
            text-align: right;
        }
        .header .nav ul {
            padding-right: 0;
            padding-left: initial;
        }
        .header .nav ul li {
            margin-right: 0;
            margin-left: 20px;
        }
        .header .auth-buttons {
            margin-left: 0;
            margin-right: auto;
        }
        .language-switcher {
            margin-left: 20px;
            margin-right: 0;
        }
        .search-filter-container .search-bar input {
            padding-right: 15px;
            padding-left: initial;
        }
        .search-filter-container .search-bar button {
            border-top-left-radius: 5px;
            border-bottom-left-radius: 5px;
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }
        .category-card .category-icon {
            margin-right: 0;
            margin-left: 15px;
        }
        .feature-item {
            text-align: right;
        }
        .footer-section h3 {
            text-align: right;
        }
        .footer-section a {
            text-align: right;
        }
        <?php endif; ?>
        /* Specific styles for vendor services page */
        .search-filter-container {
            display: flex;
            gap: 20px;
            margin-bottom: 40px;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
        }
        .search-filter-container .search-bar {
            display: flex;
            border: 1px solid #ddd;
            border-radius: 5px;
            overflow: hidden;
            width: 100%;
            max-width: 400px;
        }
        .search-filter-container .search-bar input {
            border: none;
            padding: 10px 15px;
            flex-grow: 1;
            outline: none;
        }
        .search-filter-container .search-bar button {
            background-color: #007bff; /* Blue from homepage */
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .search-filter-container .search-bar button:hover {
            background-color: #0056b3;
        }
        .search-filter-container .filter-dropdown select {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #fff;
            cursor: pointer;
            outline: none;
            min-width: 180px;
        }
        .vendor-service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .vendor-service-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .vendor-service-card:hover {
            transform: translateY(-5px);
        }
        .vendor-service-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .vendor-service-card-content {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        .vendor-service-card h3 {
            font-size: 1.8em;
            margin-bottom: 10px;
            color: #0056b3; /* Blue from homepage */
        }
        .vendor-service-card p {
            font-size: 1em;
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        .vendor-service-card .vendor-name {
            font-weight: bold;
            color: #008000; /* Green from homepage */
            margin-bottom: 5px;
        }
        .vendor-service-card .price {
            font-size: 1.2em;
            font-weight: bold;
            color: #333;
            margin-top: auto; /* Pushes price to bottom */
        }
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 40px;
            gap: 10px;
        }
        .pagination a, .pagination span {
            display: block;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            color: #007bff;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        .pagination a:hover {
            background-color: #007bff;
            color: white;
        }
        .pagination .current-page {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <a href="index.php?lang=<?php echo $lang; ?>"><?php echo $translations["printhub_egypt_title"]; ?></a>
            </div>
            <nav class="nav">
                <ul>
                    <li><a href="index.php?lang=<?php echo $lang; ?>"><?php echo $translations["home_link"]; ?></a></li>
                    <li><a href="services.php?lang=<?php echo $lang; ?>"><?php echo $translations["services_link"]; ?></a></li>
                    <li><a href="vendors.php?lang=<?php echo $lang; ?>"><?php echo $translations["vendors_link"]; ?></a></li>
                    <li><a href="about.php?lang=<?php echo $lang; ?>"><?php echo $translations["about_us_link"]; ?></a></li>
                    <li><a href="contact.php?lang=<?php echo $lang; ?>"><?php echo $translations["contact_link"]; ?></a></li>
                </ul>
            </nav>
            <div class="language-switcher">
                <span onclick="switchLanguage(\'en\')">EN</span>
                <span onclick="switchLanguage(\'ar\')">عربي</span>
            </div>
            <div class="auth-buttons">
                <a href="login.php?lang=<?php echo $lang; ?>" class="btn btn-secondary"><?php echo $translations["login_button"]; ?></a>
                <a href="register.php?lang=<?php echo $lang; ?>" class="btn btn-primary"><?php echo $translations["register_button"]; ?></a>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="main-content">
        <div class="container">
            <h1><?php echo $translations["vendor_services_title"]; ?></h1>
            <p><?php echo $translations["explore_services_text"]; ?></p>

            <div class="search-filter-container">
                <div class="search-bar">
                    <input type="text" id="serviceSearchInput" placeholder="<?php echo $translations["search_services_placeholder"]; ?>" value="<?php echo htmlspecialchars($search_query); ?>">
                    <button onclick="performServiceSearch()">Search</button>
                </div>
                <div class="filter-dropdown">
                    <select id="categoryFilter" onchange="applyFilter()">
                        <option value=""><?php echo $translations["all_categories_option"]; ?></option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo htmlspecialchars($category); ?>" <?php echo ($filter_category == $category) ? "selected" : ""; ?>><?php echo htmlspecialchars($category); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="vendor-service-grid">
                <?php if (!empty($vendorOfferings)): ?>
                    <?php foreach ($vendorOfferings as $offering): ?>
                        <div class="vendor-service-card">
                            <img src="<?php echo htmlspecialchars($offering["image"]); ?>" alt="<?php echo htmlspecialchars($offering["service_name"]); ?>">
                            <div class="vendor-service-card-content">
                                <div class="vendor-name"><?php echo htmlspecialchars($offering["vendor_name"]); ?></div>
                                <h3><?php echo htmlspecialchars($offering["service_name"]); ?></h3>
                                <p><?php echo htmlspecialchars($offering["description"]); ?></p>
                                <div class="price"><?php echo htmlspecialchars($offering["price"]); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p><?php echo $translations["no_offerings_found"]; ?></p>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($search_query); ?>&category=<?php echo htmlspecialchars($filter_category); ?>&lang=<?php echo $lang; ?>" class="<?php echo ($i == $page) ? "current-page" : ""; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><?php echo $translations["printhub_egypt_title"]; ?></h3>
                    <p><?php echo $translations["leading_marketplace_text"]; ?></p>
                    <p><?php echo $translations["connecting_customers_text"]; ?></p>
                </div>
                <div class="footer-section">
                    <h3><?php echo $translations["quick_links_title"]; ?></h3>
                    <a href="services.php?lang=<?php echo $lang; ?>"><?php echo $translations["services_link"]; ?></a>
                    <a href="vendors.php?lang=<?php echo $lang; ?>"><?php echo $translations["vendors_link"]; ?></a>
                    <a href="about.php?lang=<?php echo $lang; ?>"><?php echo $translations["about_us_link"]; ?></a>
                    <a href="contact.php?lang=<?php echo $lang; ?>"><?php echo $translations["contact_link"]; ?></a>
                </div>
                <div class="footer-section">
                    <h3><?php echo $translations["for_vendors_title"]; ?></h3>
                    <a href="register.php?lang=<?php echo $lang; ?>"><?php echo $translations["join_as_vendor_link"]; ?></a>
                    <a href="../vendor/dashboard.php?lang=<?php echo $lang; ?>"><?php echo $translations["vendor_dashboard_link"]; ?></a>
                    <a href="help.php?lang=<?php echo $lang; ?>"><?php echo $translations["help_center_link"]; ?></a>
                </div>
                <div class="footer-section">
                    <h3><?php echo $translations["contact_info_title"]; ?></h3>
                    <p><i class="fas fa-envelope"></i> info@printhub-egypt.com</p>
                    <p><i class="fas fa-phone"></i> +20 123 456 7890</p>
                    <p><i class="fas fa-map-marker-alt"></i> Cairo, Egypt</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p><?php echo $translations["copyright_text"]; ?></p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        function switchLanguage(lang) {
            document.cookie = `language=${lang}; path=/; max-age=31536000`;
            window.location.href = `?lang=${lang}&search=<?php echo htmlspecialchars($search_query); ?>&category=<?php echo htmlspecialchars($filter_category); ?>&page=<?php echo $page; ?>`;
        }

        function performServiceSearch() {
            const query = document.getElementById("serviceSearchInput").value;
            const category = document.getElementById("categoryFilter").value;
            const lang = "<?php echo $lang; ?>";
            let url = `?lang=${lang}&`;
            if (query.trim()) {
                url += `search=${encodeURIComponent(query)}&`;
            }
            if (category) {
                url += `category=${encodeURIComponent(category)}&`;
            }
            window.location.href = url.slice(0, -1); // Remove trailing &
        }

        function applyFilter() {
            performServiceSearch(); // Re-use search function for filter
        }

        // Enter key search for service search input
        document.getElementById("serviceSearchInput").addEventListener("keypress", function(e) {
            if (e.key === "Enter") {
                performServiceSearch();
            }
        });
    </script>
</body>
</html>