<?php
// Start session, include necessary files for database, authentication, and language
session_start();
// require_once '../config/database.php'; // Placeholder for actual database config
// require_once '../includes/auth.php';    // Placeholder for actual authentication
// require_once '../includes/lang.php';    // Placeholder for actual language switching

// --- Simulated Database Connection (replace with actual PDO connection) ---
class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        // In a real application, these would come from a config file
        $host = 'localhost';
        $db   = 'printhub_db';
        $user = 'root';
        $pass = '';
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $this->pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            // Log error and display a user-friendly message
            error_log("Database connection failed: " . $e->getMessage());
            die("Database connection failed. Please try again later.");
        }
    }

    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }
}

// --- Simulated Authentication (replace with actual auth logic) ---
function isAuthenticated() {
    return isset($_SESSION['user_id']); // Check if user is logged in
}

function redirectToLogin() {
    // header('Location: ../login.php');
    // exit();
}

// if (!isAuthenticated()) {
//     redirectToLogin();
// }

// --- Simulated Language Switching (replace with actual lang logic) ---
$lang = 'en'; // Default to English
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'])) {
    $lang = $_GET['lang'];
} else if (isset($_SESSION['lang'])) {
    $lang = $_SESSION['lang'];
}
$_SESSION['lang'] = $lang;

$direction = ($lang == 'ar') ? 'rtl' : 'ltr';

// Page title
$pageTitle = ($lang == 'ar') ? 'إدارة طلبات الموردين' : 'Vendor Orders Management';

// --- Simulated Data Fetching (replace with actual database queries) ---
// This would typically fetch data based on the logged-in vendor's ID
$simulatedOrders = [
    ['order_id' => '#001', 'customer_name' => 'John Doe', 'order_date' => '2025-09-14', 'status' => 'pending', 'total' => '150.00'],
    ['order_id' => '#002', 'customer_name' => 'Jane Smith', 'order_date' => '2025-09-13', 'status' => 'processing', 'total' => '230.50'],
    ['order_id' => '#003', 'customer_name' => 'Peter Jones', 'order_date' => '2025-09-12', 'status' => 'completed', 'total' => '500.00'],
    ['order_id' => '#004', 'customer_name' => 'Alice Brown', 'order_date' => '2025-09-11', 'status' => 'cancelled', 'total' => '75.00'],
];

// Apply search and filter (simulated)
$filteredOrders = $simulatedOrders;

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $searchTerm = strtolower($_GET['search']);
    $filteredOrders = array_filter($filteredOrders, function($order) use ($searchTerm) {
        return str_contains(strtolower($order['order_id']), $searchTerm) || 
               str_contains(strtolower($order['customer_name']), $searchTerm);
    });
}

if (isset($_GET['status']) && !empty($_GET['status'])) {
    $statusCode = strtolower($_GET['status']);
    $filteredOrders = array_filter($filteredOrders, function($order) use ($statusCode) {
        return strtolower($order['status']) == $statusCode;
    });
}

// --- Simulated Pagination ---
$ordersPerPage = 2;
$totalOrders = count($filteredOrders);
$totalPages = ceil($totalOrders / $ordersPerPage);
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$currentPage = max(1, min($currentPage, $totalPages)); // Ensure current page is within bounds

$offset = ($currentPage - 1) * $ordersPerPage;
$paginatedOrders = array_slice($filteredOrders, $offset, $ordersPerPage);

// Include header (simulated)
// require_once '../includes/header.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - PrintHub Egypt</title>
    <!-- Consistent CSS from existing system -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/vendor.css"> <!-- Specific styles for vendor pages -->
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Basic Blue/Green Color Scheme (simulated from existing system) */
        :root {
            --primary-blue: #007bff;
            --secondary-green: #28a745;
            --light-blue: #e9f7ff;
            --text-color: #333;
            --heading-color: #0056b3;
            --border-color: #dee2e6;
            --background-color: #f8f9fa;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: var(--text-color);
            background-color: var(--background-color);
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        header {
            background-color: var(--primary-blue);
            color: #fff;
            padding: 15px 0;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 2em;
        }

        nav {
            background-color: #343a40;
            padding: 10px 0;
        }

        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
        }

        nav ul li {
            margin: 0 15px;
        }

        nav ul li a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }

        footer {
            background-color: #343a40;
            color: #fff;
            text-align: center;
            padding: 15px 0;
            position: relative;
            bottom: 0;
            width: 100%;
            margin-top: 20px;
        }

        .section-title {
            color: var(--heading-color);
            margin-bottom: 20px;
            border-bottom: 2px solid var(--secondary-green);
            padding-bottom: 10px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            nav ul {
                flex-direction: column;
            }

            nav ul li {
                margin: 5px 0;
            }

            .container {
                width: 95%;
                margin: 10px auto;
                padding: 10px;
            }
        }

        /* RTL adjustments */
        html[dir="rtl"] body {
            direction: rtl;
            text-align: right;
        }
        html[dir="rtl"] .section-title {
            border-bottom: 2px solid var(--secondary-green);
            border-right: none;
            border-left: none; /* Adjust if needed for specific designs */
        }
    </style>
</head>
<body>
    <!-- Simulated Header -->
    <header>
        <h1>PrintHub Egypt</h1>
        <p><?php echo ($lang == 'ar') ? 'لوحة تحكم المورد' : 'Vendor Dashboard'; ?></p>
    </header>

    <!-- Simulated Navigation -->
    <nav>
        <ul>
            <li><a href="dashboard.php"><?php echo ($lang == 'ar') ? 'لوحة القيادة' : 'Dashboard'; ?></a></li>
            <li><a href="orders.php"><?php echo ($lang == 'ar') ? 'الطلبات' : 'Orders'; ?></a></li>
            <li><a href="products.php"><?php echo ($lang == 'ar') ? 'المنتجات' : 'Products'; ?></a></li>
            <li><a href="settings.php"><?php echo ($lang == 'ar') ? 'الإعدادات' : 'Settings'; ?></a></li>
            <li><a href="../logout.php"><?php echo ($lang == 'ar') ? 'تسجيل الخروج' : 'Logout'; ?></a></li>
        </ul>
    </nav>

    <div class="container">
        <h2 class="section-title"><?php echo $pageTitle; ?></h2>

        <!-- Order Management Section -->
        <div class="order-management-section">
            <h3><?php echo ($lang == 'ar') ? 'قائمة الطلبات' : 'Order List'; ?></h3>
            <!-- Search and Filter Form -->
            <form action="orders.php" method="GET" class="search-filter-form">
                <input type="text" name="search" placeholder="<?php echo ($lang == 'ar') ? 'البحث عن طلب...' : 'Search orders...'; ?>" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                <select name="status">
                    <option value=""><?php echo ($lang == 'ar') ? 'جميع الحالات' : 'All Statuses'; ?></option>
                    <option value="pending" <?php echo (($_GET['status'] ?? '') == 'pending') ? 'selected' : ''; ?>><?php echo ($lang == 'ar') ? 'معلق' : 'Pending'; ?></option>
                    <option value="processing" <?php echo (($_GET['status'] ?? '') == 'processing') ? 'selected' : ''; ?>><?php echo ($lang == 'ar') ? 'قيد المعالجة' : 'Processing'; ?></option>
                    <option value="completed" <?php echo (($_GET['status'] ?? '') == 'completed') ? 'selected' : ''; ?>><?php echo ($lang == 'ar') ? 'مكتمل' : 'Completed'; ?></option>
                    <option value="cancelled" <?php echo (($_GET['status'] ?? '') == 'cancelled') ? 'selected' : ''; ?>><?php echo ($lang == 'ar') ? 'ملغى' : 'Cancelled'; ?></option>
                </select>
                <button type="submit"><i class="fas fa-search"></i> <?php echo ($lang == 'ar') ? 'بحث' : 'Search'; ?></button>
            </form>

            <!-- Orders Table (Placeholder for dynamic content) -->
            <div class="orders-table-responsive">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th><?php echo ($lang == 'ar') ? 'معرف الطلب' : 'Order ID'; ?></th>
                            <th><?php echo ($lang == 'ar') ? 'العميل' : 'Customer'; ?></th>
                            <th><?php echo ($lang == 'ar') ? 'تاريخ الطلب' : 'Order Date'; ?></th>
                            <th><?php echo ($lang == 'ar') ? 'الحالة' : 'Status'; ?></th>
                            <th><?php echo ($lang == 'ar') ? 'المجموع' : 'Total'; ?></th>
                            <th><?php echo ($lang == 'ar') ? 'الإجراءات' : 'Actions'; ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($paginatedOrders)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center;"><?php echo ($lang == 'ar') ? 'لا توجد طلبات لعرضها.' : 'No orders to display.'; ?></td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($paginatedOrders as $order): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                                    <td><span class="status-badge <?php echo htmlspecialchars($order['status']); ?>"><?php echo ($lang == 'ar') ? ucfirst($order['status']) : ucfirst($order['status']); ?></span></td>
                                    <td>$<?php echo htmlspecialchars($order['total']); ?></td>
                                    <td>
                                        <a href="order_details.php?id=<?php echo urlencode($order['order_id']); ?>" class="btn btn-info"><i class="fas fa-eye"></i> <?php echo ($lang == 'ar') ? 'عرض' : 'View'; ?></a>
                                        <button class="btn btn-success update-status-btn" data-order-id="<?php echo htmlspecialchars($order['order_id']); ?>" data-current-status="<?php echo htmlspecialchars($order['status']); ?>"><i class="fas fa-edit"></i> <?php echo ($lang == 'ar') ? 'تحديث الحالة' : 'Update Status'; ?></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination (Placeholder) -->
            <div class="pagination">
                <?php if ($currentPage > 1): ?>
                    <a href="?page=<?php echo $currentPage - 1; ?>&search=<?php echo htmlspecialchars($_GET["search"] ?? ""); ?>&status=<?php echo htmlspecialchars($_GET["status"] ?? ""); ?>">&laquo;</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($_GET["search"] ?? ""); ?>&status=<?php echo htmlspecialchars($_GET["status"] ?? ""); ?>" class="<?php echo ($i == $currentPage) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                    <a href="?page=<?php echo $currentPage + 1; ?>&search=<?php echo htmlspecialchars($_GET["search"] ?? ""); ?>&status=<?php echo htmlspecialchars($_GET["status"] ?? ""); ?>">&raquo;</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Simulated Footer -->
    <footer>
        <p>&copy; <?php echo date('Y'); ?> PrintHub Egypt. <?php echo ($lang == 'ar') ? 'جميع الحقوق محفوظة.' : 'All rights reserved.'; ?></p>
    </footer>

    <!-- Consistent JavaScript from existing system -->
    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script>
        // AJAX for status updates (simulated)
        $(document).ready(function() {
            $('.update-status-btn').on('click', function() {
                var orderId = $(this).data('order-id');
                var currentStatus = $(this).data('current-status');
                var newStatus = prompt('<?php echo ($lang == 'ar') ? 'أدخل الحالة الجديدة للطلب ' : 'Enter new status for order '; ?>' + orderId + ' (current: ' + currentStatus + '):');
                if (newStatus) {
                    // Simulate AJAX call
                    console.log('Updating order ' + orderId + ' to status: ' + newStatus);
                    alert('<?php echo ($lang == 'ar') ? 'تم تحديث حالة الطلب بنجاح (محاكاة).' : 'Order status updated successfully (simulated).'; ?>');
                    // In a real scenario, you would send an AJAX request here:
                    /*
                    $.ajax({
                        url: 'api/update_order_status.php',
                        method: 'POST',
                        data: { order_id: orderId, status: newStatus },
                        success: function(response) {
                            alert('Order status updated successfully.');
                            location.reload(); // Reload to see changes
                        },
                        error: function() {
                            alert('Error updating order status.');
                        }
                    });
                    */
                }
            });
        });

        // Language switching (simulated)
        function switchLanguage(lang) {
            window.location.href = window.location.pathname + '?lang=' + lang;
        }
    </script>
</body>
</html>
