<?php
// Start session and include necessary configuration files
session_start();

// Placeholder for database configuration. Assuming config/database.php defines DB_HOST, DB_NAME, DB_USER, DB_PASS, DB_CHARSET.
// Example content for config/database.php:
/*
define("DB_HOST", "localhost");
define("DB_NAME", "printhub_egypt");
define("DB_USER", "db_user");
define("DB_PASS", "db_password");
define("DB_CHARSET", "utf8mb4");
*/
require_once __DIR__ . '/config/database.php'; 

// Placeholder for common functions. Assuming includes/functions.php contains utility functions.
require_once __DIR__ . '/includes/functions.php'; 

// Placeholder for localization functions. Assuming includes/localization.php contains getCurrentLanguage() and loadLanguageFile().
// Example content for includes/localization.php:
/*
function getCurrentLanguage() {
    return $_SESSION['lang'] ?? 'en'; // Default to English
}

function loadLanguageFile($lang_code) {
    $lang_file = __DIR__ . '/lang/' . $lang_code . '.php';
    if (file_exists($lang_file)) {
        return require $lang_file;
    } else {
        return require __DIR__ . '/lang/en.php'; // Fallback to English
    }
}
*/
require_once __DIR__ . '/includes/localization.php'; 

// --- Security Measures --- //
// CSRF token generation and validation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Input validation and sanitization for order_id
$order_id = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);

if (!$order_id) {
    // Log error for debugging
    error_log("Invalid or missing order ID accessed: " . ($_GET['order_id'] ?? 'N/A'));
    // Redirect to a generic error page or display a user-friendly message
    header('Location: error.php?code=400'); 
    exit();
}

// --- Database Connection (PDO) --- //
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Log the actual error for administrators, but show a generic message to the user
    error_log("Database connection failed: " . $e->getMessage());
    die("A database error occurred. Please try again later.");
}

// --- Fetch Order Details --- //
$order_details = [];
$order_items = [];

try {
    // Fetch order details and associated user information
    $stmt = $pdo->prepare("SELECT o.*, u.username, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = :order_id");
    $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    $stmt->execute();
    $order_details = $stmt->fetch();

    if (!$order_details) {
        // Order not found, redirect to a 404 page or orders list with a message
        header('Location: error.php?code=404'); 
        exit();
    }

    // Fetch order items for the given order ID
    $stmt_items = $pdo->prepare("SELECT oi.*, p.name as product_name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = :order_id");
    $stmt_items->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    $stmt_items->execute();
    $order_items = $stmt_items->fetchAll();

} catch (PDOException $e) {
    error_log("Error fetching order details: " . $e->getMessage());
    die("Could not retrieve order details. Please try again later.");
}

// --- Localization --- //
$current_lang = getCurrentLanguage(); 
$lang = loadLanguageFile($current_lang); 

// Set page direction based on language
$page_dir = ($current_lang == 'ar' ? 'rtl' : 'ltr');

// --- HTML Structure --- //
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($current_lang); ?>" dir="<?php echo htmlspecialchars($page_dir); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($lang['order_details_title'] ?? 'Order Details'); ?> - PrintHub Egypt</title>
    <!-- Consistent CSS files -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/order-details.css"> <!-- Specific CSS for this page -->
    <!-- Add other common CSS files here if necessary -->
</head>
<body>
    <!-- Header (Consistent with existing pages) -->
    <header>
        <?php include __DIR__ . '/includes/header.php'; ?> 
    </header>

    <!-- Navigation (Consistent with existing pages) -->
    <nav>
        <?php include __DIR__ . '/includes/navigation.php'; ?> 
    </nav>

    <main class="container">
        <h1><?php echo htmlspecialchars($lang['order_details_heading'] ?? 'Order Details'); ?> #<?php echo htmlspecialchars($order_details['id']); ?></h1>

        <div class="order-info card">
            <p><strong><?php echo htmlspecialchars($lang['order_date'] ?? 'Order Date'); ?>:</strong> <?php echo htmlspecialchars(date('Y-m-d H:i:s', strtotime($order_details['order_date']))); ?></p>
            <p><strong><?php echo htmlspecialchars($lang['status'] ?? 'Status'); ?>:</strong> <span class="status-<?php echo htmlspecialchars(strtolower($order_details['status'])); ?>"><?php echo htmlspecialchars($lang['status_' . strtolower($order_details['status'])] ?? $order_details['status']); ?></span></p>
            <p><strong><?php echo htmlspecialchars($lang['total_amount'] ?? 'Total Amount'); ?>:</strong> <?php echo htmlspecialchars(number_format($order_details['total_amount'], 2)); ?> EGP</p>
            <p><strong><?php echo htmlspecialchars($lang['customer_name'] ?? 'Customer Name'); ?>:</strong> <?php echo htmlspecialchars($order_details['username']); ?></p>
            <p><strong><?php echo htmlspecialchars($lang['customer_email'] ?? 'Customer Email'); ?>:</strong> <?php echo htmlspecialchars($order_details['email']); ?></p>
            <!-- Add more order details as needed, e.g., shipping address, payment method -->
        </div>

        <h2><?php echo htmlspecialchars($lang['order_items'] ?? 'Order Items'); ?></h2>
        <div class="order-items-table card">
            <table>
                <thead>
                    <tr>
                        <th><?php echo htmlspecialchars($lang['item_name'] ?? 'Item Name'); ?></th>
                        <th><?php echo htmlspecialchars($lang['quantity'] ?? 'Quantity'); ?></th>
                        <th><?php echo htmlspecialchars($lang['unit_price'] ?? 'Unit Price'); ?></th>
                        <th><?php echo htmlspecialchars($lang['subtotal'] ?? 'Subtotal'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($order_items)): ?>
                        <?php foreach ($order_items as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                                <td><?php echo htmlspecialchars(number_format($item['unit_price'], 2)); ?></td>
                                <td><?php echo htmlspecialchars(number_format($item['quantity'] * $item['unit_price'], 2)); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4"><?php echo htmlspecialchars($lang['no_items_found'] ?? 'No items found for this order.'); ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- AJAX functionality for dynamic updates (e.g., update order status) -->
        <div class="ajax-section card">
            <h3><?php echo htmlspecialchars($lang['update_order_status'] ?? 'Update Order Status'); ?></h3>
            <form id="updateOrderForm">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id); ?>">
                <label for="status_select"><?php echo htmlspecialchars($lang['new_status'] ?? 'New Status'); ?>:</label>
                <select id="status_select" name="new_status" class="form-control">
                    <option value="pending" <?php echo ($order_details['status'] == 'pending' ? 'selected' : ''); ?>><?php echo htmlspecialchars($lang['status_pending'] ?? 'Pending'); ?></option>
                    <option value="processing" <?php echo ($order_details['status'] == 'processing' ? 'selected' : ''); ?>><?php echo htmlspecialchars($lang['status_processing'] ?? 'Processing'); ?></option>
                    <option value="completed" <?php echo ($order_details['status'] == 'completed' ? 'selected' : ''); ?>><?php echo htmlspecialchars($lang['status_completed'] ?? 'Completed'); ?></option>
                    <option value="cancelled" <?php echo ($order_details['status'] == 'cancelled' ? 'selected' : ''); ?>><?php echo htmlspecialchars($lang['status_cancelled'] ?? 'Cancelled'); ?></option>
                </select>
                <button type="submit" class="btn btn-primary"><?php echo htmlspecialchars($lang['update_status'] ?? 'Update Status'); ?></button>
            </form>
            <div id="updateMessage" class="mt-2"></div>
        </div>

        <!-- Placeholder for other functionality like file uploads (if applicable to order details, e.g., proof of delivery) -->
        <!-- Placeholder for search/filtering capabilities (if applicable to order items within an order) -->

    </main>

    <!-- Footer (Consistent with existing pages) -->
    <footer>
        <?php include __DIR__ . '/includes/footer.php'; ?> 
    </footer>

    <!-- Consistent JavaScript files -->
    <script src="../assets/js/jquery.min.js"></script> <!-- Example: jQuery for AJAX -->
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/order-details.js"></script> <!-- Specific JS for this page -->
    <!-- Add other common JS files here -->

    <script>
        // AJAX functionality for updating order status
        $(document).ready(function() {
            $('#updateOrderForm').submit(function(e) {
                e.preventDefault();
                
                // Basic client-side validation
                var newStatus = $('#status_select').val();
                if (!newStatus) {
                    $('#updateMessage').html('<p class="text-danger">Please select a new status.</p>');
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: 'api/update_order.php', // Placeholder API endpoint for updating order status
                    data: $(this).serialize(),
                    dataType: 'json', // Expect JSON response
                    success: function(response) {
                        if (response.success) {
                            $('#updateMessage').html('<p class="text-success"> ' + response.message + '</p>');
                            // Optionally update status on page without full reload
                            $('.status-' + $('.order-info .status-*').attr('class').split(' ')[0].replace('status-', '')).removeClass().addClass('status-' + newStatus).text(newStatus.charAt(0).toUpperCase() + newStatus.slice(1));
                            // For full localization update, a page reload might be simpler: location.reload();
                        } else {
                            $('#updateMessage').html('<p class="text-danger">Error: ' + response.message + '</p>');
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#updateMessage').html('<p class="text-danger">An AJAX error occurred: ' + xhr.responseText + '</p>');
                    }
                });
            });
        });
    </script>
</body>
</html>
