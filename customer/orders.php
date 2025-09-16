<?php
session_start();

// Assume language is set in session or default to English
$lang = $_SESSION["lang"] ?? "en";

// Include language files (placeholder)
$lang_file = ($lang == "ar") ? "lang_ar.php" : "lang_en.php";
// include_once $lang_file; // Placeholder for actual language file inclusion

// Placeholder for authentication check
// if (!isset($_SESSION["user_id"]) || !$_SESSION["logged_in"]) {
//     header("Location: /login.php");
//     exit();
// }

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION["csrf_token"];

// Database connection
include_once "../config.php";

$pdo = null; // Initialize PDO object to null
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // In a real application, log this error and show a user-friendly message
    die("Database connection failed: " . $e->getMessage());
}

$page_title = ($lang == "ar") ? "طلباتي" : "My Orders";
$direction = ($lang == "ar") ? "rtl" : "ltr";

// Get parameters for search, filter, and pagination
$search_query = $_GET["search"] ?? "";
$status_filter = $_GET["status"] ?? "";
$page = (int)($_GET["page"] ?? 1);
$limit = 5; // Items per page
$offset = ($page - 1) * $limit;

// Mock customer ID for now, replace with $_SESSION["user_id"]
$customer_id = $_SESSION["user_id"] ?? 1;

// Build SQL query for orders
$sql = "SELECT order_id, order_date, total_amount, status, tracking_number FROM orders WHERE customer_id = :customer_id";
$params = [":customer_id" => $customer_id];

if (!empty($search_query)) {
    $sql .= " AND (order_id LIKE :search_query OR tracking_number LIKE :search_query)";
    $params[":search_query"] = "%".$search_query."%";
}

if (!empty($status_filter)) {
    $sql .= " AND status = :status_filter";
    $params[":status_filter"] = $status_filter;
}

$sql .= " ORDER BY order_date DESC LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
$stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
foreach ($params as $key => &$val) {
    if ($key === ":limit" || $key === ":offset") continue;
    $stmt->bindParam($key, $val);
}
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get total number of orders for pagination
$count_sql = "SELECT COUNT(*) FROM orders WHERE customer_id = :customer_id";
$count_params = [":customer_id" => $customer_id];
if (!empty($search_query)) {
    $count_sql .= " AND (order_id LIKE :search_query OR tracking_number LIKE :search_query)";
    $count_params[":search_query"] = "%".$search_query."%";
}
if (!empty($status_filter)) {
    $count_sql .= " AND status = :status_filter";
    $count_params[":status_filter"] = $status_filter;
}

$count_stmt = $pdo->prepare($count_sql);
foreach ($count_params as $key => &$val) {
    $count_stmt->bindParam($key, $val);
}
$count_stmt->execute();
$total_orders = $count_stmt->fetchColumn();
$total_pages = ceil($total_orders / $limit);

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - <?php echo $page_title; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/customer_orders.css"> <!-- Custom CSS for this page -->
    <!-- Add any other global CSS or font links here -->
</head>
<body>
    <?php // include_once "../includes/header.php"; // Placeholder for header inclusion ?>

    <header class="main-header">
        <div class="container">
            <div class="logo">PrintHub Egypt</div>
            <nav class="main-nav">
                <ul>
                    <li><a href="/index.php"><?php echo ($lang == "ar") ? "الرئيسية" : "Home"; ?></a></li>
                    <li><a href="/products.php"><?php echo ($lang == "ar") ? "المنتجات" : "Products"; ?></a></li>
                    <li><a href="/customer/orders.php" class="active"><?php echo ($lang == "ar") ? "طلباتي" : "My Orders"; ?></a></li>
                    <li><a href="/contact.php"><?php echo ($lang == "ar") ? "اتصل بنا" : "Contact"; ?></a></li>
                    <li><a href="/logout.php"><?php echo ($lang == "ar") ? "تسجيل الخروج" : "Logout"; ?></a></li>
                </ul>
            </nav>
            <div class="language-switcher">
                <a href="?lang=en" class="<?php echo ($lang == "en") ? "active" : ""; ?>">EN</a> |
                <a href="?lang=ar" class="<?php echo ($lang == "ar") ? "active" : ""; ?>">AR</a>
            </div>
        </div>
    </header>

    <main class="container content-area">
        <h1><?php echo $page_title; ?></h1>

        <div class="order-controls">
            <form action="" method="GET" class="search-filter-form">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="text" name="search" placeholder="<?php echo ($lang == 'ar') ? 'بحث بالطلب أو التتبع' : 'Search by Order ID or Tracking'; ?>" value="<?php echo htmlspecialchars($search_query); ?>">
                <select name="status">
                    <option value=""><?php echo ($lang == 'ar') ? 'كل الحالات' : 'All Statuses'; ?></option>
                    <option value="Pending" <?php echo ($status_filter == 'Pending') ? 'selected' : ''; ?>><?php echo ($lang == 'ar') ? 'معلق' : 'Pending'; ?></option>
                    <option value="Processing" <?php echo ($status_filter == 'Processing') ? 'selected' : ''; ?>><?php echo ($lang == 'ar') ? 'قيد المعالجة' : 'Processing'; ?></option>
                    <option value="Completed" <?php echo ($status_filter == 'Completed') ? 'selected' : ''; ?>><?php echo ($lang == 'ar') ? 'مكتمل' : 'Completed'; ?></option>
                    <option value="Cancelled" <?php echo ($status_filter == 'Cancelled') ? 'selected' : ''; ?>><?php echo ($lang == 'ar') ? 'ملغي' : 'Cancelled'; ?></option>
                </select>
                <button type="submit"><?php echo ($lang == 'ar') ? 'بحث' : 'Search'; ?></button>
            </form>
        </div>

        <div id="order-list">
            <?php if (!empty($orders)): ?>
                <?php foreach ($orders as $order): ?>
                    <div class="order-item">
                        <h3><?php echo ($lang == 'ar') ? 'رقم الطلب' : 'Order ID'; ?>: <?php echo htmlspecialchars($order["order_id"]); ?></h3>
                        <p><?php echo ($lang == 'ar') ? 'التاريخ' : 'Date'; ?>: <?php echo htmlspecialchars($order["order_date"]); ?></p>
                        <p><?php echo ($lang == 'ar') ? 'الإجمالي' : 'Total'; ?>: $<?php echo htmlspecialchars(number_format($order["total_amount"], 2)); ?></p>
                        <p><?php echo ($lang == 'ar') ? 'الحالة' : 'Status'; ?>: <span class="status"><?php echo htmlspecialchars($order["status"]); ?></span></p>
                        <p><?php echo ($lang == 'ar') ? 'التتبع' : 'Tracking'; ?>: <?php echo htmlspecialchars($order["tracking_number"] ?? ($lang == 'ar' ? 'لا يوجد' : 'N/A')); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p><?php echo ($lang == 'ar') ? 'لم يتم العثور على طلبات.' : 'No orders found.'; ?></p>
            <?php endif; ?>
        </div>

        <div class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($search_query); ?>&status=<?php echo htmlspecialchars($status_filter); ?>" class="<?php echo ($i == $page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
        </div>
    </main>

    <?php // include_once "../includes/footer.php"; // Placeholder for footer inclusion ?>

    <footer class="main-footer">
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> PrintHub Egypt. All rights reserved.</p>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script> <!-- Global JS -->
    <script src="../assets/js/customer_orders.js"></script> <!-- Custom JS for this page -->
</body>
</html>
