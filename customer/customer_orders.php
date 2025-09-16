<?php
require_once 'config.php';

$lang = isset($_GET["lang"]) ? $_GET["lang"] : "en";
$direction = ($lang == "ar") ? "rtl" : "ltr";
$font_class = ($lang == "ar") ? "ar" : "en";

// In a real application, you would load translations here
$translations = [
    "en" => [
        "page_title" => "PrintHub Egypt - Customer Orders",
        "home" => "Home",
        "orders" => "Orders",
        "profile" => "Profile",
        "logout" => "Logout",
        "your_orders" => "Your Orders",
        "total_orders" => "Total Orders",
        "pending" => "Pending",
        "completed" => "Completed",
        "cancelled" => "Cancelled",
        "order_history" => "Order History",
        "search_orders" => "Search orders...",
        "filter_by_status" => "Filter by Status",
        "sort_by_date" => "Sort by Date",
        "newest_first" => "Newest First",
        "oldest_first" => "Oldest First",
        "order_id" => "Order ID",
        "date" => "Date",
        "total" => "Total",
        "status" => "Status",
        "actions" => "Actions",
        "view_details" => "View Details",
        "track" => "Track",
        "track_your_order" => "Track Your Order",
        "enter_order_id" => "Enter Order ID",
        "track_order" => "Track Order",
        "all_rights_reserved" => "All rights reserved.",
        "tracking_status" => "Tracking Status",
        "tracking_details" => "Tracking Details",
        "order_not_found" => "Order not found or invalid ID."
    ],
    "ar" => [
        "page_title" => "برنت هب مصر - طلبات العملاء",
        "home" => "الرئيسية",
        "orders" => "الطلبات",
        "profile" => "الملف الشخصي",
        "logout" => "تسجيل الخروج",
        "your_orders" => "طلباتك",
        "total_orders" => "إجمالي الطلبات",
        "pending" => "قيد الانتظار",
        "completed" => "مكتملة",
        "cancelled" => "ملغاة",
        "order_history" => "سجل الطلبات",
        "search_orders" => "البحث في الطلبات...",
        "filter_by_status" => "تصفية حسب الحالة",
        "sort_by_date" => "الترتيب حسب التاريخ",
        "newest_first" => "الأحدث أولاً",
        "oldest_first" => "الأقدم أولاً",
        "order_id" => "رقم الطلب",
        "date" => "التاريخ",
        "total" => "الإجمالي",
        "status" => "الحالة",
        "actions" => "الإجراءات",
        "view_details" => "عرض التفاصيل",
        "track" => "تتبع",
        "track_your_order" => "تتبع طلبك",
        "enter_order_id" => "أدخل رقم الطلب",
        "track_order" => "تتبع الطلب",
        "all_rights_reserved" => "جميع الحقوق محفوظة.",
        "tracking_status" => "حالة التتبع",
        "tracking_details" => "تفاصيل التتبع",
        "order_not_found" => "الطلب غير موجود أو المعرف غير صالح."
    ]
];

$t = $translations[$lang];

// Fetch orders for the current customer
$customer_orders = getCustomerOrders($current_customer_id, $lang);

// Handle order tracking form submission
$tracking_result = null;
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["track_order_id"])) {
    $order_id_to_track = sanitizeInput($_POST["track_order_id"]);
    // CSRF protection (simplified for example, typically checked on every POST)
    if (!isset($_POST["csrf_token"]) || !validateCSRFToken($_POST["csrf_token"])) {
        // Handle CSRF attack, e.g., log and redirect
        $tracking_result = "CSRF token validation failed.";
    } else {
        $tracking_result = trackOrder($order_id_to_track, $lang);
        if (!$tracking_result) {
            $tracking_result = $t["order_not_found"];
        }
    }
}

// Generate CSRF token for the form
$csrf_token = generateCSRFToken();

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t["page_title"]; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="<?php echo $font_class; ?>">
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="#" class="navbar-brand">PrintHub</a>
                <ul class="nav-links">
                    <li><a href="?lang=<?php echo $lang; ?>"><?php echo $t["home"]; ?></a></li>
                    <li><a href="?lang=<?php echo $lang; ?>"><?php echo $t["orders"]; ?></a></li>
                    <li><a href="?lang=<?php echo $lang; ?>"><?php echo $t["profile"]; ?></a></li>
                    <li><a href="?lang=<?php echo $lang; ?>"><?php echo $t["logout"]; ?></a></li>
                    <li class="lang-switcher">
                        <a href="?lang=en">EN</a> | <a href="?lang=ar">AR</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container content-area">
        <h1><?php echo $t["your_orders"]; ?></h1>
        <div class="dashboard-summary">
            <div class="widget">
                <h3><?php echo $t["total_orders"]; ?></h3>
                <p><?php echo count($customer_orders); ?></p>
            </div>
            <div class="widget">
                <h3><?php echo $t["pending"]; ?></h3>
                <p><?php echo count(array_filter($customer_orders, function($order) { return $order["status"] == "pending"; })); ?></p>
            </div>
            <div class="widget">
                <h3><?php echo $t["completed"]; ?></h3>
                <p><?php echo count(array_filter($customer_orders, function($order) { return $order["status"] == "completed"; })); ?></p>
            </div>
        </div>

        <section class="order-history">
            <h2><?php echo $t["order_history"]; ?></h2>
            <div class="filter-sort-controls">
                <input type="text" placeholder="<?php echo $t["search_orders"]; ?>">
                <select>
                    <option><?php echo $t["filter_by_status"]; ?></option>
                    <option value="pending"><?php echo $t["pending"]; ?></option>
                    <option value="completed"><?php echo $t["completed"]; ?></option>
                    <option value="cancelled">Cancelled</option>
                </select>
                <select>
                    <option><?php echo $t["sort_by_date"]; ?></option>
                    <option value="newest"><?php echo $t["newest_first"]; ?></option>
                    <option value="oldest"><?php echo $t["oldest_first"]; ?></option>
                </select>
            </div>
            <div class="order-table-responsive">
                <table class="order-table">
                    <thead>
                        <tr>
                            <th><?php echo $t["order_id"]; ?></th>
                            <th><?php echo $t["date"]; ?></th>
                            <th><?php echo $t["total"]; ?></th>
                            <th><?php echo $t["status"]; ?></th>
                            <th><?php echo $t["actions"]; ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customer_orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order["id"]; ?></td>
                            <td><?php echo $order["date"]; ?></td>
                            <td><?php echo $order["total"]; ?></td>
                            <td><span class="status <?php echo $order["status"]; ?>"><?php echo $t[$order["status"]]; ?></span></td>
                            <td><a href="#"><?php echo $t["view_details"]; ?></a> | <a href="#"><?php echo $t["track"]; ?></a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="order-tracking">
            <h2><?php echo $t["track_your_order"]; ?></h2>
            <form class="track-order-form" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="text" name="track_order_id" placeholder="<?php echo $t["enter_order_id"]; ?>" required>
                <button type="submit" class="btn btn-primary"><?php echo $t["track_order"]; ?></button>
            </form>
            <div class="tracking-results">
                <?php if ($tracking_result && is_string($tracking_result)): ?>
                    <p class="alert alert-danger"><?php echo $tracking_result; ?></p>
                <?php elseif ($tracking_result && is_array($tracking_result)): ?>
                    <h3><?php echo $t["tracking_status"]; ?>: <?php echo $tracking_result["status"]; ?></h3>
                    <p><?php echo $t["tracking_details"]; ?>: <?php echo $tracking_result["details"][$lang]; ?></p>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 PrintHub Egypt. <?php echo $t["all_rights_reserved"]; ?></p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
</body>
</html>