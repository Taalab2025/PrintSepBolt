<?php
// Start session for CSRF protection and user authentication
session_start();

// --- Configuration (replace with actual database credentials) ---
define("DB_SERVER", "localhost");
define("DB_USERNAME", "root");
define("DB_PASSWORD", "password");
define("DB_NAME", "printhub_db");

// --- Database Connection ---
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Security Functions ---
function generate_csrf_token() {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function validate_csrf_token($token) {
    if (isset($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], $token)) {
        return true;
    }
    return false;
}

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// --- Authentication Check (Placeholder) ---
// In a real application, this would check if a vendor is logged in
$is_logged_in = true; // Assume logged in for now
$vendor_name = "PrintHub Vendor"; // Default vendor name
$vendor_id = 1; // Default vendor ID

if (!$is_logged_in) {
    // Redirect to login page or show error
    header("Location: login.php");
    exit();
}

// --- Data Retrieval (Placeholders) ---
$total_sales = 0;
$total_orders = 0;
$pending_orders = 0;
$product_views = 0;
$recent_orders = [];
$product_performance = [];

// Example: Fetch total sales (replace with actual query)
$stmt = $conn->prepare("SELECT SUM(order_total) FROM orders WHERE vendor_id = ? AND order_status = 'completed'");
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$stmt->bind_result($total_sales);
$stmt->fetch();
$stmt->close();
$total_sales = $total_sales ? $total_sales : 0;

// Example: Fetch total orders
$stmt = $conn->prepare("SELECT COUNT(*) FROM orders WHERE vendor_id = ?");
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$stmt->bind_result($total_orders);
$stmt->fetch();
$stmt->close();

// Example: Fetch pending orders
$stmt = $conn->prepare("SELECT COUNT(*) FROM orders WHERE vendor_id = ? AND order_status = 'pending'");
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$stmt->bind_result($pending_orders);
$stmt->fetch();
$stmt->close();

// Example: Fetch product views (aggregate from product_views table or similar)
$stmt = $conn->prepare("SELECT SUM(views) FROM products WHERE vendor_id = ?");
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$stmt->bind_result($product_views);
$stmt->fetch();
$stmt->close();

// Example: Fetch recent orders
$stmt = $conn->prepare("SELECT order_id, customer_name, order_date, order_total, order_status FROM orders WHERE vendor_id = ? ORDER BY order_date DESC LIMIT 3");
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $recent_orders[] = $row;
}
$stmt->close();

// Example: Fetch product performance
$stmt = $conn->prepare("SELECT product_name, category, sales, views, status FROM products WHERE vendor_id = ? LIMIT 3");
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $product_performance[] = $row;
}
$stmt->close();

// --- Form Handling Example (Add New Product) ---
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_product') {
    if (!validate_csrf_token($_POST['csrf_token'])) {
        $message = "CSRF token validation failed.";
    } else {
        $product_name = sanitize_input($_POST['product_name']);
        $product_category = sanitize_input($_POST['product_category']);
        $product_price = filter_var($_POST['product_price'], FILTER_VALIDATE_FLOAT);

        if (empty($product_name) || empty($product_category) || $product_price === false) {
            $message = "Please fill all required fields with valid data.";
        } else {
            // Example: Insert new product into database
            $stmt = $conn->prepare("INSERT INTO products (vendor_id, product_name, category, price, status) VALUES (?, ?, ?, ?, 'active')");
            $stmt->bind_param("issd", $vendor_id, $product_name, $product_category, $product_price);
            if ($stmt->execute()) {
                $message = "Product added successfully!";
            } else {
                $message = "Error adding product: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

// Generate a new CSRF token for the form
$csrf_token = generate_csrf_token();

// --- Close database connection ---
$conn->close();
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Dashboard - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/vendor_dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>PrintHub Vendor</h3>
            </div>
            <ul class="sidebar-menu">
                <li><a href="#dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="#orders"><i class="fas fa-box-open"></i> Orders</a></li>
                <li><a href="#products"><i class="fas fa-print"></i> Products</a></li>
                <li><a href="#analytics"><i class="fas fa-chart-line"></i> Analytics</a></li>
                <li><a href="#settings"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="#logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
            <header class="main-header">
                <h1>Welcome, <?php echo htmlspecialchars($vendor_name); ?>!</h1>
                <div class="header-actions">
                    <button class="btn btn-primary" id="addProductBtn"><i class="fas fa-plus"></i> Add New Product</button>
                    <div class="language-switcher">
                        <a href="#" class="lang-btn active" data-lang="en">EN</a>
                        <a href="#" class="lang-btn" data-lang="ar">AR</a>
                    </div>
                </div>
            </header>

            <?php if (!empty($message)): ?>
                <div class="alert <?php echo (strpos($message, 'Error') !== false) ? 'alert-danger' : 'alert-success'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <section class="dashboard-overview">
                <div class="card">
                    <h3>Total Sales</h3>
                    <p class="metric">EGP <?php echo number_format($total_sales, 2); ?></p>
                    <span class="trend up"><i class="fas fa-arrow-up"></i> 12% from last month</span>
                </div>
                <div class="card">
                    <h3>Total Orders</h3>
                    <p class="metric"><?php echo $total_orders; ?></p>
                    <span class="trend down"><i class="fas fa-arrow-down"></i> 5% from last month</span>
                </div>
                <div class="card">
                    <h3>Pending Orders</h3>
                    <p class="metric"><?php echo $pending_orders; ?></p>
                    <span class="trend neutral">No change</span>
                </div>
                <div class="card">
                    <h3>Product Views</h3>
                    <p class="metric"><?php echo $product_views; ?></p>
                    <span class="trend up"><i class="fas fa-arrow-up"></i> 20% from last month</span>
                </div>
            </section>

            <section class="recent-orders">
                <h2>Recent Orders</h2>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recent_orders)): ?>
                                <?php foreach ($recent_orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo htmlspecialchars($order['order_id']); ?></td>
                                        <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                        <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                                        <td>EGP <?php echo number_format($order['order_total'], 2); ?></td>
                                        <td><span class="status <?php echo strtolower(htmlspecialchars($order['order_status'])); ?>"><?php echo htmlspecialchars($order['order_status']); ?></span></td>
                                        <td><button class="btn btn-sm btn-view">View</button></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6">No recent orders found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="product-performance">
                <h2>Product Performance</h2>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Sales</th>
                                <th>Views</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($product_performance)): ?>
                                <?php foreach ($product_performance as $product): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                                        <td><?php echo htmlspecialchars($product['category']); ?></td>
                                        <td>EGP <?php echo number_format($product['sales'], 2); ?></td>
                                        <td><?php echo htmlspecialchars($product['views']); ?></td>
                                        <td><span class="status <?php echo strtolower(htmlspecialchars($product['status'])); ?>"><?php echo htmlspecialchars($product['status']); ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5">No product performance data found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Add Product Modal/Form (Hidden by default) -->
            <div id="addProductModal" class="modal">
                <div class="modal-content">
                    <span class="close-button">&times;</span>
                    <h2>Add New Product</h2>
                    <form action="" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <input type="hidden" name="action" value="add_product">
                        <div class="form-group">
                            <label for="product_name">Product Name:</label>
                            <input type="text" id="product_name" name="product_name" required>
                        </div>
                        <div class="form-group">
                            <label for="product_category">Category:</label>
                            <input type="text" id="product_category" name="product_category" required>
                        </div>
                        <div class="form-group">
                            <label for="product_price">Price:</label>
                            <input type="number" id="product_price" name="product_price" step="0.01" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Add Product</button>
                    </form>
                </div>
            </div>

        </main>
    </div>

    <footer class="dashboard-footer">
        <p>&copy; 2025 PrintHub Egypt. All rights reserved.</p>
    </footer>

    <script src="../assets/js/vendor_dashboard.js"></script>
</body>
</html>
