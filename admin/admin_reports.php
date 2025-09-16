<?php
// Start session for security and user management
session_start();

// Basic security checks (example - replace with actual authentication)
if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    // Redirect to login page if not authenticated
    header("Location: login.php");
    exit();
}

// Handle language selection
if (isset($_GET["lang"]) && ($_GET["lang"] === "en" || $_GET["lang"] === "ar")) {
    $_SESSION["lang"] = $_GET["lang"];
} elseif (!isset($_SESSION["lang"])) {
    $_SESSION["lang"] = "en"; // Default language
}
$current_lang = $_SESSION["lang"];
$direction = ($current_lang === "ar") ? "rtl" : "ltr";

// Database connection (replace with your actual database credentials and connection method)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "printhub_egypt";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // Professional error handling: log error and display user-friendly message
    error_log("Database Connection Failed: " . $conn->connect_error);
    die("<h1>Service Unavailable</h1><p>We are currently experiencing technical difficulties. Please try again later.</p>");
}

// Function to sanitize input using mysqli_real_escape_string for database interaction
function sanitize_input($conn, $data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8'); // Encode special characters
    return mysqli_real_escape_string($conn, $data); // Escape for SQL queries
}

// CSRF Protection
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION["csrf_token"];

// --- Text Translations ---
$translations = [
    "en" => [
        "page_title" => "Admin Reports - PrintHub Egypt",
        "admin_logo" => "PrintHub Admin",
        "dashboard" => "Dashboard",
        "orders" => "Orders",
        "products" => "Products",
        "reports" => "Reports",
        "users" => "Users",
        "settings" => "Settings",
        "logout" => "Logout",
        "analytics_bi" => "Analytics & Business Intelligence",
        "total_sales" => "Total Sales",
        "new_orders" => "New Orders",
        "active_users" => "Active Users",
        "top_product" => "Top Product",
        "recent_orders" => "Recent Orders",
        "search_orders" => "Search orders...",
        "filter_by_status" => "Filter by Status",
        "pending" => "Pending",
        "completed" => "Completed",
        "cancelled" => "Cancelled",
        "order_id" => "Order ID",
        "customer" => "Customer",
        "total" => "Total",
        "status" => "Status",
        "date" => "Date",
        "actions" => "Actions",
        "view" => "View",
        "upload_report_data" => "Upload Report Data",
        "report_name" => "Report Name:",
        "select_file" => "Select File (CSV, Excel):",
        "upload_report" => "Upload Report",
        "copyright" => "&copy; 2025 PrintHub Egypt. All rights reserved.",
        "privacy_policy" => "Privacy Policy",
        "terms_of_service" => "Terms of Service",
        "vs_last_month" => "vs last month",
        "units_sold" => "units sold",
    ],
    "ar" => [
        "page_title" => "تقارير الإدارة - برنت هب مصر",
        "admin_logo" => "إدارة برنت هب",
        "dashboard" => "لوحة القيادة",
        "orders" => "الطلبات",
        "products" => "المنتجات",
        "reports" => "التقارير",
        "users" => "المستخدمون",
        "settings" => "الإعدادات",
        "logout" => "تسجيل الخروج",
        "analytics_bi" => "التحليلات وذكاء الأعمال",
        "total_sales" => "إجمالي المبيعات",
        "new_orders" => "الطلبات الجديدة",
        "active_users" => "المستخدمون النشطون",
        "top_product" => "المنتج الأكثر مبيعًا",
        "recent_orders" => "الطلبات الأخيرة",
        "search_orders" => "البحث عن الطلبات...",
        "filter_by_status" => "تصفية حسب الحالة",
        "pending" => "معلق",
        "completed" => "مكتمل",
        "cancelled" => "ملغى",
        "order_id" => "رقم الطلب",
        "customer" => "العميل",
        "total" => "الإجمالي",
        "status" => "الحالة",
        "date" => "التاريخ",
        "actions" => "الإجراءات",
        "view" => "عرض",
        "upload_report_data" => "تحميل بيانات التقرير",
        "report_name" => "اسم التقرير:",
        "select_file" => "اختر ملف (CSV, Excel):",
        "upload_report" => "تحميل التقرير",
        "copyright" => "&copy; 2025 برنت هب مصر. جميع الحقوق محفوظة.",
        "privacy_policy" => "سياسة الخصوصية",
        "terms_of_service" => "شروط الخدمة",
        "vs_last_month" => "مقارنة بالشهر الماضي",
        "units_sold" => "وحدة مباعة",
    ],
];

$lang = $translations[$current_lang];

// --- Fetch Data for Dashboard Widgets ---
// Dummy Data for now
$total_sales = "$12,345.67";
$sales_trend = "12% " . $lang["vs_last_month"];
$sales_trend_class = "positive";

$new_orders = "567";
$orders_trend = "3% " . $lang["vs_last_month"];
$orders_trend_class = "negative";

$active_users = "1,234";
$users_trend = "8% " . $lang["vs_last_month"];
$users_trend_class = "positive";

$top_product = ($current_lang === "ar") ? "بطاقات العمل" : "Business Cards";
$top_product_units = "1,500 " . $lang["units_sold"];

// --- Fetch Data for Recent Orders Table ---
// Dummy Data for now
$recent_orders = [
    ["id" => "#001", "customer" => ($current_lang === "ar") ? "محمد أحمد" : "John Doe", "total" => "$150.00", "status" => ($current_lang === "ar") ? "معلق" : "Pending", "date" => "2025-09-10"],
    ["id" => "#002", "customer" => ($current_lang === "ar") ? "فاطمة علي" : "Jane Smith", "total" => "$230.50", "status" => ($current_lang === "ar") ? "مكتمل" : "Completed", "date" => "2025-09-09"],
    ["id" => "#003", "customer" => ($current_lang === "ar") ? "أحمد سعيد" : "Peter Jones", "total" => "$75.00", "status" => ($current_lang === "ar") ? "ملغى" : "Cancelled", "date" => "2025-09-08"],
    ["id" => "#004", "customer" => ($current_lang === "ar") ? "ليلى خالد" : "Alice Brown", "total" => "$300.00", "status" => ($current_lang === "ar") ? "مكتمل" : "Completed", "date" => "2025-09-07"],
    ["id" => "#005", "customer" => ($current_lang === "ar") ? "يوسف محمود" : "Bob White", "total" => "$50.00", "status" => ($current_lang === "ar") ? "معلق" : "Pending", "date" => "2025-09-06"],
];

// Handle AJAX requests (example for dynamic table updates)
if (isset($_SERVER["HTTP_X_REQUESTED_WITH"]) && strtolower($_SERVER["HTTP_X_REQUESTED_WITH"]) === "xmlhttprequest") {
    // This is an AJAX request
    header("Content-Type: application/json");

    $action = isset($_GET["action"]) ? sanitize_input($conn, $_GET["action"]) : "";

    if ($action === "get_orders") {
        // In a real scenario, fetch data from DB based on sort/filter parameters
        // For now, return dummy data
        echo json_encode(["orders" => $recent_orders]);
    } else {
        echo json_encode(["error" => "Invalid AJAX action"]);
    }
    exit();
}

?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang["page_title"]; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/admin.css"> <!-- Custom CSS for admin panel -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Cairo:wght@400;700&display=swap" rel="stylesheet"> <!-- Added Cairo for Arabic -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="admin-reports-page">
    <header class="main-header">
        <nav class="navbar">
            <div class="container">
                <a href="#" class="logo"><?php echo $lang["admin_logo"]; ?></a>
                <ul class="nav-links">
                    <li><a href="#"><?php echo $lang["dashboard"]; ?></a></li>
                    <li><a href="#"><?php echo $lang["orders"]; ?></a></li>
                    <li><a href="#"><?php echo $lang["products"]; ?></a></li>
                    <li><a href="#" class="active"><?php echo $lang["reports"]; ?></a></li>
                    <li><a href="#"><?php echo $lang["users"]; ?></a></li>
                    <li><a href="#"><?php echo $lang["settings"]; ?></a></li>
                </ul>
                <div class="user-actions">
                    <a href="?lang=en" class="lang-switch <?php echo ($current_lang === 'en') ? 'active' : ''; ?>">EN</a>
                    <a href="?lang=ar" class="lang-switch <?php echo ($current_lang === 'ar') ? 'active' : ''; ?>">AR</a>
                    <button class="btn btn-primary"><?php echo $lang["logout"]; ?></button>
                </div>
            </div>
        </nav>
    </header>

    <main class="main-content container">
        <section class="reports-dashboard">
            <h1><?php echo $lang["analytics_bi"]; ?></h1>
            <div class="dashboard-grid">
                <!-- Dashboard widgets -->
                <div class="widget card">
                    <h2><?php echo $lang["total_sales"]; ?></h2>
                    <p class="metric"><?php echo $total_sales; ?></p>
                    <p class="trend <?php echo $sales_trend_class; ?>"><i class="fas fa-arrow-up"></i> <?php echo $sales_trend; ?></p>
                </div>
                <div class="widget card">
                    <h2><?php echo $lang["new_orders"]; ?></h2>
                    <p class="metric"><?php echo $new_orders; ?></p>
                    <p class="trend <?php echo $orders_trend_class; ?>"><i class="fas fa-arrow-down"></i> <?php echo $orders_trend; ?></p>
                </div>
                <div class="widget card">
                    <h2><?php echo $lang["active_users"]; ?></h2>
                    <p class="metric"><?php echo $active_users; ?></p>
                    <p class="trend <?php echo $users_trend_class; ?>"><i class="fas fa-arrow-up"></i> <?php echo $users_trend; ?></p>
                </div>
                <div class="widget card">
                    <h2><?php echo $lang["top_product"]; ?></h2>
                    <p class="metric"><?php echo $top_product; ?></p>
                    <p class="trend"><?php echo $top_product_units; ?></p>
                </div>
            </div>

            <div class="data-tables card">
                <h2><?php echo $lang["recent_orders"]; ?></h2>
                <div class="table-controls">
                    <input type="text" id="orderSearch" placeholder="<?php echo $lang["search_orders"]; ?>">
                    <select id="orderStatusFilter">
                        <option value="all"><?php echo $lang["filter_by_status"]; ?></option>
                        <option value="pending"><?php echo $lang["pending"]; ?></option>
                        <option value="completed"><?php echo $lang["completed"]; ?></option>
                        <option value="cancelled"><?php echo $lang["cancelled"]; ?></option>
                    </select>
                </div>
                <table class="responsive-table" id="ordersTable">
                    <thead>
                        <tr>
                            <th data-sort="id"><?php echo $lang["order_id"]; ?></th>
                            <th data-sort="customer"><?php echo $lang["customer"]; ?></th>
                            <th data-sort="total"><?php echo $lang["total"]; ?></th>
                            <th data-sort="status"><?php echo $lang["status"]; ?></th>
                            <th data-sort="date"><?php echo $lang["date"]; ?></th>
                            <th><?php echo $lang["actions"]; ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order["id"]); ?></td>
                            <td><?php echo htmlspecialchars($order["customer"]); ?></td>
                            <td><?php echo htmlspecialchars($order["total"]); ?></td>
                            <td><span class="status <?php echo strtolower(str_replace(' ', '', $order["status"])); ?>"><?php echo htmlspecialchars($order["status"]); ?></span></td>
                            <td><?php echo htmlspecialchars($order["date"]); ?></td>
                            <td><button class="btn btn-sm btn-info"><?php echo $lang["view"]; ?></button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Example of a form with validation and file upload -->
            <div class="card mt-4">
                <h2><?php echo $lang["upload_report_data"]; ?></h2>
                <form action="admin_reports.php" method="POST" enctype="multipart/form-data" class="report-upload-form">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="form-group">
                        <label for="reportName"><?php echo $lang["report_name"]; ?></label>
                        <input type="text" id="reportName" name="report_name" required>
                    </div>
                    <div class="form-group">
                        <label for="reportFile"><?php echo $lang["select_file"]; ?></label>
                        <input type="file" id="reportFile" name="report_file" accept=".csv, .xls, .xlsx" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><?php echo $lang["upload_report"]; ?></button>
                </form>
            </div>

        </section>
    </main>

    <footer class="main-footer">
        <div class="container">
            <p><?php echo $lang["copyright"]; ?></p>
            <div class="footer-links">
                <a href="#"><?php echo $lang["privacy_policy"]; ?></a>
                <a href="#"><?php echo $lang["terms_of_service"]; ?></a>
            </div>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/admin.js"></script> <!-- Custom JS for admin panel -->
</body>
</html>