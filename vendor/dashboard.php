<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include database configuration and connection (replace with actual path to your config)
require_once __DIR__ . '/../config/database.php';

// Include authentication and authorization logic
require_once __DIR__ . '/../includes/auth.php';

// Check if vendor is logged in, otherwise redirect to login page
if (!isLoggedIn() || !isVendor()) {
    header('Location: ../login.php');
    exit();
}

// Include language switching functionality
require_once __DIR__ . '/../includes/lang.php';
$lang = getCurrentLanguage(); // Assuming this function returns 'en' or 'ar'

// Establish database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}

// Fetch dashboard data from database
$vendor_id = $_SESSION['user_id']; // Assuming vendor ID is stored in session

// Total Sales
$stmt = $pdo->prepare("SELECT SUM(total_amount) AS total_sales FROM orders WHERE vendor_id = :vendor_id AND status = 'completed'");
$stmt->execute(['vendor_id' => $vendor_id]);
$totalSales = $stmt->fetchColumn() ?? 0;

// Number of Orders
$stmt = $pdo->prepare("SELECT COUNT(order_id) AS num_orders FROM orders WHERE vendor_id = :vendor_id");
$stmt->execute(['vendor_id' => $vendor_id]);
$numOrders = $stmt->fetchColumn() ?? 0;

// Average Order Value
$stmt = $pdo->prepare("SELECT AVG(total_amount) AS avg_order_value FROM orders WHERE vendor_id = :vendor_id AND status = 'completed'");
$stmt->execute(['vendor_id' => $vendor_id]);
$avgOrderValue = $stmt->fetchColumn() ?? 0;

// Recent Orders
$stmt = $pdo->prepare("SELECT order_id, customer_name, order_date, status, total_amount FROM orders WHERE vendor_id = :vendor_id ORDER BY order_date DESC LIMIT 5");
$stmt->execute(['vendor_id' => $vendor_id]);
$recentOrders = $stmt->fetchAll();

// Function to get translated text (placeholder)
function __($key, $lang = 'en') {
    $translations = [
        'en' => [
            'dashboard' => 'Dashboard',
            'orders' => 'Orders',
            'products' => 'Products',
            'profile' => 'Profile',
            'settings' => 'Settings',
            'logout' => 'Logout',
            'total_sales' => 'Total Sales',
            'number_of_orders' => 'Number of Orders',
            'average_order_value' => 'Average Order Value',
            'recent_orders' => 'Recent Orders',
            'order_id' => 'Order ID',
            'customer' => 'Customer',
            'date' => 'Date',
            'status' => 'Status',
            'total' => 'Total',
            'action' => 'Action',
            'view_details' => 'View Details',
            'completed' => 'Completed',
            'processing' => 'Processing',
            'pending' => 'Pending',
            'welcome_vendor' => 'Welcome, Vendor!',
            'performance_metrics' => 'Performance Metrics',
            'all_rights_reserved' => 'All Rights Reserved',
            'printhub_egypt' => 'PrintHub Egypt',
        ],
        'ar' => [
            'dashboard' => 'لوحة التحكم',
            'orders' => 'الطلبات',
            'products' => 'المنتجات',
            'profile' => 'الملف الشخصي',
            'settings' => 'الإعدادات',
            'logout' => 'تسجيل الخروج',
            'total_sales' => 'إجمالي المبيعات',
            'number_of_orders' => 'عدد الطلبات',
            'average_order_value' => 'متوسط قيمة الطلب',
            'recent_orders' => 'الطلبات الأخيرة',
            'order_id' => 'رقم الطلب',
            'customer' => 'العميل',
            'date' => 'التاريخ',
            'status' => 'الحالة',
            'total' => 'الإجمالي',
            'action' => 'الإجراء',
            'view_details' => 'عرض التفاصيل',
            'completed' => 'مكتمل',
            'processing' => 'قيد المعالجة',
            'pending' => 'معلق',
            'welcome_vendor' => 'أهلاً بك، البائع!',
            'performance_metrics' => 'مقاييس الأداء',
            'all_rights_reserved' => 'جميع الحقوق محفوظة',
            'printhub_egypt' => 'برنت هب مصر',
        ],
    ];
    return $translations[$lang][$key] ?? $key;
}

// Determine text direction based on language
$direction = (isset($lang) && $lang == 'ar') ? 'rtl' : 'ltr';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang ?? 'en'; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('dashboard', $lang); ?> | PrintHub Egypt</title>
    <!-- Consistent CSS file -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <!-- Custom CSS for dashboard (if needed, can be integrated into main.css) -->
    <style>
        body {
            font-family: Arial, sans-serif; /* Placeholder, use actual font from main.css */
            margin: 0;
            background-color: #f4f7f6; /* Light background, consistent with blue/green scheme */
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        header {
            background-color: #28a745; /* Green, consistent with scheme */
            color: #fff;
            padding: 15px 0;
            text-align: center;
        }
        header .logo {
            font-size: 24px;
            font-weight: bold;
        }
        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
            background-color: #007bff; /* Blue, consistent with scheme */
        }
        nav ul li a {
            color: #fff;
            text-decoration: none;
            padding: 15px 20px;
            display: block;
        }
        nav ul li a:hover {
            background-color: #0056b3;
        }
        .dashboard-section {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #eee;
            border-radius: 5px;
            background-color: #fdfdfd;
        }
        .dashboard-section h2 {
            color: #007bff;
            margin-top: 0;
            margin-bottom: 20px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        .metric-card {
            background-color: #e9f7ef; /* Light green */
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .metric-card h3 {
            margin-top: 0;
            color: #28a745;
        }
        .metric-card p {
            font-size: 2em;
            font-weight: bold;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f2f2f2;
            color: #555;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        table tr:hover {
            background-color: #f1f1f1;
        }
        .btn {
            background-color: #007bff;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        footer {
            text-align: center;
            padding: 20px;
            margin-top: 30px;
            background-color: #343a40; /* Dark background for footer */
            color: #fff;
            border-radius: 0 0 8px 8px;
        }
        /* RTL adjustments */
        html[dir="rtl"] body {
            direction: rtl;
            text-align: right;
        }
        html[dir="rtl"] table th, html[dir="rtl"] table td {
            text-align: right;
        }
        html[dir="rtl"] nav ul li a {
            text-align: right;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">PrintHub Egypt</div>
    </header>
    <nav>
        <ul>
            <li><a href="#"><?php echo __('dashboard', $lang); ?></a></li>
            <li><a href="#"><?php echo __('orders', $lang); ?></a></li>
            <li><a href="#"><?php echo __('products', $lang); ?></a></li>
            <li><a href="#"><?php echo __('profile', $lang); ?></a></li>
            <li><a href="#"><?php echo __('settings', $lang); ?></a></li>
            <li><a href="#"><?php echo __('logout', $lang); ?></a></li>
        </ul>
    </nav>

    <div class="container">
        <h1><?php echo __('welcome_vendor', $lang); ?></h1>

        <div class="dashboard-section">
            <h2><?php echo __('performance_metrics', $lang); ?></h2>
            <div class="metrics-grid">
                <div class="metric-card">
                    <h3><?php echo __('total_sales', $lang); ?></h3>
                    <p>$<?php echo number_format($totalSales, 2); ?></p>
                </div>
                <div class="metric-card">
                    <h3><?php echo __('number_of_orders', $lang); ?></h3>
                    <p><?php echo $numOrders; ?></p>
                </div>
                <div class="metric-card">
                    <h3><?php echo __('average_order_value', $lang); ?></h3>
                    <p>$<?php echo number_format($avgOrderValue, 2); ?></p>
                </div>
            </div>
        </div>

        <div class="dashboard-section">
            <h2><?php echo __('recent_orders', $lang); ?></h2>
            <table>
                <thead>
                    <tr>
                        <th><?php echo __('order_id', $lang); ?></th>
                        <th><?php echo __('customer', $lang); ?></th>
                        <th><?php echo __('date', $lang); ?></th>
                        <th><?php echo __('status', $lang); ?></th>
                        <th><?php echo __('total', $lang); ?></th>
                        <th><?php echo __('action', $lang); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                    <tr>
                        <td><?php echo $order["order_id"]; ?></td>
                        <td><?php echo $order["customer_name"]; ?></td>
                        <td><?php echo $order["order_date"]; ?></td>
                        <td><?php echo __($order["status"], $lang); ?></td>
                        <td>$<?php echo number_format($order["total_amount"], 2); ?></td>
                        <td><a href="#" class="btn"><?php echo __('view_details', $lang); ?></a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Placeholder for other sections like Orders Management, Products Management, etc. -->
        <div class="dashboard-section">
            <h2>Orders Management (Coming Soon)</h2>
            <p>Detailed order listing, search, filter, pagination, and order status updates will be implemented here.</p>
        </div>

        <div class="dashboard-section">
            <h2>Products Management (Coming Soon)</h2>
            <p>Product listing, add/edit/delete products, file uploads, and product variations will be implemented here.</p>
        </div>

    </div>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> <?php echo __('printhub_egypt', $lang); ?>. <?php echo __('all_rights_reserved', $lang); ?>.</p>
    </footer>

    <!-- Consistent JavaScript files (replace with actual paths) -->
    <!-- <script src="../assets/js/jquery.min.js"></script> -->
    <!-- <script src="../assets/js/main.js"></script> -->
    <script>
        // Placeholder for AJAX functionality and other dynamic scripts
        // Example: Language switching logic
        // function switchLanguage(lang) {
        //     // AJAX call to update session language and reload page or update content dynamically
        //     console.log('Switching to ' + lang);
        // }
    </script>
</body>
</html>
