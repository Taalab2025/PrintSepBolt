<?php
// Start session for CSRF protection and user authentication
session_start();

// Placeholder for database connection
// include_once '../config/database.php'; // Assuming a database config file
// $conn = connect_db();

// Placeholder for security functions
// include_once '../includes/security.php'; // Assuming a security functions file

// Function to generate CSRF token
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Function to validate CSRF token
function validate_csrf_token($token) {
    if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
        return true;
    }
    return false;
}

// Placeholder for input sanitization function
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Placeholder for fetching orders from database
function get_customer_orders($user_id, $filter_status = 'all', $search_query = '') {
    // In a real application, this would query the database
    // Example dummy data
    $all_orders = [
        ['id' => 'PH12345', 'date' => '2025-09-10', 'status' => 'processing', 'total' => '250.00', 'currency' => 'EGP', 'shipping_address' => '123 Main St, Cairo, Egypt', 'payment_method' => 'Credit Card', 'tracking_number' => 'TRK123456789', 'carrier' => 'Aramex', 'estimated_delivery' => '2025-09-15',
            'tracking_events' => [
                ['event' => 'Order Placed', 'timestamp' => 'September 10, 2025, 10:00 AM'],
                ['event' => 'Processing at Warehouse', 'timestamp' => 'September 10, 2025, 02:00 PM'],
                ['event' => 'Shipped', 'timestamp' => 'September 11, 2025, 09:00 AM'],
            ]
        ],
        ['id' => 'PH12344', 'date' => '2025-09-05', 'status' => 'shipped', 'total' => '120.50', 'currency' => 'EGP', 'shipping_address' => '456 Side Rd, Giza, Egypt', 'payment_method' => 'PayPal', 'tracking_number' => 'TRK987654321', 'carrier' => 'FedEx', 'estimated_delivery' => '2025-09-12',
            'tracking_events' => [
                ['event' => 'Order Placed', 'timestamp' => 'September 05, 2025, 09:00 AM'],
                ['event' => 'Shipped', 'timestamp' => 'September 06, 2025, 11:00 AM'],
                ['event' => 'Out for Delivery', 'timestamp' => 'September 12, 2025, 08:00 AM'],
            ]
        ],
        ['id' => 'PH12343', 'date' => '2025-09-01', 'status' => 'delivered', 'total' => '500.00', 'currency' => 'EGP', 'shipping_address' => '789 Back St, Alexandria, Egypt', 'payment_method' => 'Cash on Delivery', 'tracking_number' => 'TRK112233445', 'carrier' => 'Local Courier', 'estimated_delivery' => '2025-09-03',
            'tracking_events' => [
                ['event' => 'Order Placed', 'timestamp' => 'September 01, 2025, 01:00 PM'],
                ['event' => 'Shipped', 'timestamp' => 'September 01, 2025, 03:00 PM'],
                ['event' => 'Delivered', 'timestamp' => 'September 03, 2025, 10:00 AM'],
            ]
        ],
    ];

    $filtered_orders = [];
    foreach ($all_orders as $order) {
        $status_match = ($filter_status === 'all' || $order['status'] === $filter_status);
        $search_match = (empty($search_query) || stripos($order['id'], $search_query) !== false || stripos($order['tracking_number'], $search_query) !== false);

        if ($status_match && $search_match) {
            $filtered_orders[] = $order;
        }
    }
    return $filtered_orders;
}

// Handle form submissions (e.g., search/filter)
$filter_status = isset($_GET['status']) ? sanitize_input($_GET['status']) : 'all';
$search_query = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';

// Simulate user ID (in a real app, this would come from session/auth)
$current_user_id = 1; 
$customer_orders = get_customer_orders($current_user_id, $filter_status, $search_query);

// Get order details for AJAX request (if any)
$order_details = null;
if (isset($_GET['order_id'])) {
    $requested_order_id = sanitize_input($_GET['order_id']);
    foreach ($customer_orders as $order) {
        if ($order['id'] === $requested_order_id) {
            $order_details = $order;
            break;
        }
    }
    // If this is an AJAX request, output JSON and exit
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode($order_details);
        exit;
    }
}

// Determine language and direction
$lang = isset($_GET['lang']) ? sanitize_input($_GET['lang']) : 'en';
$direction = ($lang === 'ar') ? 'rtl' : 'ltr';

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - Order Tracking</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/customer_order_tracking.css"> <!-- Page-specific CSS -->
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="<?php echo $direction; ?>">
    <header>
        <nav class="main-nav">
            <div class="container">
                <a href="#" class="logo">PrintHub Egypt</a>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Products</a></li>
                    <li><a href="#">My Orders</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="?lang=<?php echo ($lang === 'en' ? 'ar' : 'en'); ?>" class="lang-switcher"><?php echo ($lang === 'en' ? 'AR' : 'EN'); ?></a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container">
        <section class="order-tracking-dashboard">
            <h1><?php echo ($lang === 'en' ? 'Customer Order Tracking' : 'تتبع طلبات العملاء'); ?></h1>

            <div class="search-filter-section">
                <form class="order-search-form" method="GET" action="customer_order_tracking.php">
                    <input type="hidden" name="lang" value="<?php echo $lang; ?>">
                    <input type="text" name="search" placeholder="<?php echo ($lang === 'en' ? 'Search by Order ID or Tracking Number' : 'البحث بواسطة رقم الطلب أو رقم التتبع'); ?>" value="<?php echo htmlspecialchars($search_query); ?>">
                    <button type="submit"><i class="fas fa-search"></i> <?php echo ($lang === 'en' ? 'Search' : 'بحث'); ?></button>
                </form>

                <div class="order-filter">
                    <label for="order-status"><?php echo ($lang === 'en' ? 'Filter by Status:' : 'تصفية حسب الحالة:'); ?></label>
                    <select id="order-status" name="status" onchange="this.form.submit()">
                        <option value="all" <?php echo ($filter_status === 'all' ? 'selected' : ''); ?>><?php echo ($lang === 'en' ? 'All' : 'الكل'); ?></option>
                        <option value="pending" <?php echo ($filter_status === 'pending' ? 'selected' : ''); ?>><?php echo ($lang === 'en' ? 'Pending' : 'قيد الانتظار'); ?></option>
                        <option value="processing" <?php echo ($filter_status === 'processing' ? 'selected' : ''); ?>><?php echo ($lang === 'en' ? 'Processing' : 'قيد المعالجة'); ?></option>
                        <option value="shipped" <?php echo ($filter_status === 'shipped' ? 'selected' : ''); ?>><?php echo ($lang === 'en' ? 'Shipped' : 'تم الشحن'); ?></option>
                        <option value="delivered" <?php echo ($filter_status === 'delivered' ? 'selected' : ''); ?>><?php echo ($lang === 'en' ? 'Delivered' : 'تم التوصيل'); ?></option>
                        <option value="cancelled" <?php echo ($filter_status === 'cancelled' ? 'selected' : ''); ?>><?php echo ($lang === 'en' ? 'Cancelled' : 'ملغاة'); ?></option>
                    </select>
                </div>
            </div>

            <div class="order-list-section">
                <h2><?php echo ($lang === 'en' ? 'Your Orders' : 'طلباتك'); ?></h2>
                <div class="order-table-responsive">
                    <table class="order-table">
                        <thead>
                            <tr>
                                <th><?php echo ($lang === 'en' ? 'Order ID' : 'رقم الطلب'); ?></th>
                                <th><?php echo ($lang === 'en' ? 'Date' : 'التاريخ'); ?></th>
                                <th><?php echo ($lang === 'en' ? 'Status' : 'الحالة'); ?></th>
                                <th><?php echo ($lang === 'en' ? 'Total' : 'الإجمالي'); ?></th>
                                <th><?php echo ($lang === 'en' ? 'Actions' : 'الإجراءات'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($customer_orders)): ?>
                                <?php foreach ($customer_orders as $order): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($order['id']); ?></td>
                                        <td><?php echo htmlspecialchars($order['date']); ?></td>
                                        <td><span class="status <?php echo htmlspecialchars($order['status']); ?>"><?php echo htmlspecialchars($order['status']); ?></span></td>
                                        <td><?php echo htmlspecialchars($order['currency'] . ' ' . number_format($order['total'], 2)); ?></td>
                                        <td><button class="btn-view-details" data-order-id="<?php echo htmlspecialchars($order['id']); ?>"><?php echo ($lang === 'en' ? 'View Details' : 'عرض التفاصيل'); ?></button></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5"><?php echo ($lang === 'en' ? 'No orders found.' : 'لم يتم العثور على طلبات.'); ?></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="order-details-section" style="display: none;">
                <h2><?php echo ($lang === 'en' ? 'Order Details:' : 'تفاصيل الطلب:'); ?> <span id="detail-order-id"></span></h2>
                <div class="order-details-card">
                    <p><strong><?php echo ($lang === 'en' ? 'Order Date:' : 'تاريخ الطلب:'); ?></strong> <span id="detail-order-date"></span></p>
                    <p><strong><?php echo ($lang === 'en' ? 'Status:' : 'الحالة:'); ?></strong> <span id="detail-order-status"></span></p>
                    <p><strong><?php echo ($lang === 'en' ? 'Total:' : 'الإجمالي:'); ?></strong> <span id="detail-order-total"></span></p>
                    <p><strong><?php echo ($lang === 'en' ? 'Shipping Address:' : 'عنوان الشحن:'); ?></strong> <span id="detail-shipping-address"></span></p>
                    <p><strong><?php echo ($lang === 'en' ? 'Payment Method:' : 'طريقة الدفع:'); ?></strong> <span id="detail-payment-method"></span></p>
                </div>

                <h3><?php echo ($lang === 'en' ? 'Shipment Tracking' : 'تتبع الشحنة'); ?></h3>
                <div class="shipment-tracking-card">
                    <p><strong><?php echo ($lang === 'en' ? 'Tracking Number:' : 'رقم التتبع:'); ?></strong> <span id="tracking-number"></span></p>
                    <p><strong><?php echo ($lang === 'en' ? 'Carrier:' : 'الناقل:'); ?></strong> <span id="carrier"></span></p>
                    <p><strong><?php echo ($lang === 'en' ? 'Estimated Delivery:' : 'تاريخ التسليم المتوقع:'); ?></strong> <span id="estimated-delivery"></span></p>
                    <div class="tracking-timeline">
                        <!-- Tracking events will be populated by JavaScript/AJAX -->
                    </div>
                </div>
                <button class="btn-back-to-orders"><?php echo ($lang === 'en' ? 'Back to Orders' : 'العودة إلى الطلبات'); ?></button>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 PrintHub Egypt. <?php echo ($lang === 'en' ? 'All rights reserved.' : 'جميع الحقوق محفوظة.'); ?></p>
        </div>
    </footer>

    <script>
        // Pass PHP variables to JavaScript for initial state and AJAX calls
        const PHP_VARS = {
            lang: '<?php echo $lang; ?>',
            csrf_token: '<?php echo generate_csrf_token(); ?>'
        };
    </script>
    <script src="../assets/js/customer_order_tracking.js"></script> <!-- Page-specific JS -->
</body>
</html>