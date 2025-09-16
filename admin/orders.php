<?php
// Start session and include necessary files
session_start();
require_once __DIR__ . "/../config/config.php"; // Assuming config.php is in the parent directory
require_once __DIR__ . "/../includes/db_connect.php"; // Assuming db_connect.php handles PDO connection
require_once __DIR__ . "/../includes/functions.php"; // Common functions

// Check if user is logged in and has admin privileges
// (Authentication logic will be similar to existing pages)
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: " . BASE_URL . "/public/login.php"); // Redirect to login page if not authorized
    exit();
}

$pageTitle = "Order Management";

// Handle language switching
if (isset($_GET["lang"])) {
    switch_language($_GET["lang"]);
}

// Pagination settings
$limit = 10; // Number of orders per page
$page = isset($_GET["page"]) && is_numeric($_GET["page"]) ? (int)$_GET["page"] : 1;
$offset = ($page - 1) * $limit;

// Search and filter parameters
$search_query = isset($_GET["search"]) ? sanitize_input($_GET["search"]) : "";
$status_filter = isset($_GET["status"]) ? sanitize_input($_GET["status"]) : "";

$sql = "SELECT * FROM orders WHERE 1=1";
$count_sql = "SELECT COUNT(*) FROM orders WHERE 1=1";
$params = [];

if (!empty($search_query)) {
    $sql .= " AND (order_id LIKE :search_query OR customer_name LIKE :search_query)";
    $count_sql .= " AND (order_id LIKE :search_query OR customer_name LIKE :search_query)";
    $params[":search_query"] = "%" . $search_query . "%";
}

if (!empty($status_filter)) {
    $sql .= " AND status = :status_filter";
    $count_sql .= " AND status = :status_filter";
    $params[":status_filter"] = $status_filter;
}

$sql .= " ORDER BY order_date DESC LIMIT :limit OFFSET :offset";

// Fetch total number of orders for pagination
try {
    $stmt_count = $pdo->prepare($count_sql);
    $stmt_count->execute($params);
    $total_orders = $stmt_count->fetchColumn();
    $total_pages = ceil($total_orders / $limit);
} catch (PDOException $e) {
    error_log("Database error counting orders: " . $e->getMessage());
    $total_orders = 0;
    $total_pages = 1;
    $errorMessage = "Could not retrieve order count. Please try again later.";
}

// Fetch orders from the database
try {
    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => &$val) {
        $stmt->bindParam($key, $val);
    }
    $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
    $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Database error fetching orders: " . $e->getMessage());
    $orders = []; // Ensure $orders is an empty array on error
    $errorMessage = "Could not retrieve orders. Please try again later.";
}

include __DIR__ . "/../includes/header.php"; // Include existing header
?>

<main class="admin-container">
    <h1>Order Management</h1>

    <div class="order-controls">
        <form action="" method="GET" class="search-filter-form">
            <input type="text" name="search" placeholder="Search by Order ID or Customer" value="<?php echo htmlspecialchars($search_query); ?>">
            <select name="status">
                <option value="">All Statuses</option>
                <option value="pending" <?php echo $status_filter == "pending" ? "selected" : ""; ?>>Pending</option>
                <option value="processing" <?php echo $status_filter == "processing" ? "selected" : ""; ?>>Processing</option>
                <option value="completed" <?php echo $status_filter == "completed" ? "selected" : ""; ?>>Completed</option>
                <option value="cancelled" <?php echo $status_filter == "cancelled" ? "selected" : ""; ?>>Cancelled</option>
            </select>
            <button type="submit" class="btn btn-primary">Apply</button>
            <a href="orders.php" class="btn btn-outline">Reset</a>
        </form>
    </div>

    <?php if (isset($errorMessage)): ?>
        <p style="color: var(--accent);">Error: <?php echo $errorMessage; ?></p>
    <?php endif; ?>

    <?php if (!empty($orders)): ?>
        <table class="order-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Order Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($order["order_id"]); ?></td>
                        <td><?php echo htmlspecialchars($order["customer_name"]); ?></td>
                        <td><?php echo htmlspecialchars($order["order_date"]); ?></td>
                        <td><?php echo htmlspecialchars($order["total_amount"]); ?></td>
                        <td><span class="status-<?php echo strtolower(htmlspecialchars($order["status"])); ?>"><?php echo htmlspecialchars($order["status"]); ?></span></td>
                        <td>
                            <a href="order_details.php?id=<?php echo $order["order_id"]; ?>" class="btn btn-primary btn-sm">View</a>
                            <button class="btn btn-secondary btn-sm">Edit</button>
                            <button class="btn btn-accent btn-sm">Delete</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($search_query); ?>&status=<?php echo htmlspecialchars($status_filter); ?>" class="btn <?php echo $i == $page ? "btn-primary" : "btn-outline"; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
        </div>

    <?php else: ?>
        <p>No orders found.</p>
    <?php endif; ?>
</main>

<?php include __DIR__ . "/../includes/footer.php"; // Include existing footer ?>

<!-- Include existing JavaScript files -->
<script src="../assets/js/main.js"></script>
<script>
    // Admin specific JavaScript for dynamic updates, etc.
    // AJAX functionality can be added here for dynamic table updates without full page reload
</script>

