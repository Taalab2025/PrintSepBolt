<?php
// Start session for CSRF protection
session_start();

// Generate CSRF token if not already set
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Database connection details (replace with your actual credentials)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "printhub_egypt";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Handle order status update form submission (for both AJAX and non-AJAX)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_order_status"])) {
    // CSRF protection check
    if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] !== $_SESSION["csrf_token"]) {
        // If it\'s an AJAX request, return JSON error
        if (isset($_POST["ajax"]) && $_POST["ajax"] == "true") {
            header("Content-Type: application/json");
            echo json_encode(["success" => false, "message" => "CSRF token validation failed."]);
            exit();
        } else {
            die("CSRF token validation failed.");
        }
    }

    $order_id = sanitize_input($_POST["order_id"]);
    $new_status = sanitize_input($_POST["new_status"]);

    // Basic validation
    if (empty($order_id) || empty($new_status)) {
        $response = ["success" => false, "message" => "Order ID and new status are required."];
    } else {
        // Update order status in database
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
        $stmt->bind_param("si", $new_status, $order_id);

        if ($stmt->execute()) {
            $response = ["success" => true, "message" => "Order #" . $order_id . " status updated to " . $new_status . "."];
        } else {
            $response = ["success" => false, "message" => "Error updating order status: " . $conn->error];
        }
        $stmt->close();
    }

    // If it\'s an AJAX request, return JSON and exit
    if (isset($_POST["ajax"]) && $_POST["ajax"] == "true") {
        header("Content-Type: application/json");
        echo json_encode($response);
        exit();
    } else {
        // For non-AJAX requests, set messages for display on page reload
        if ($response["success"]) {
            $success_message = $response["message"];
        } else {
            $error_message = $response["message"];
        }
    }
}

// Fetch orders from the database with sorting and filtering
$sort_by = isset($_GET["sort_by"]) ? sanitize_input($_GET["sort_by"]) : "order_date";
$sort_order = isset($_GET["sort_order"]) && $_GET["sort_order"] == "asc" ? "ASC" : "DESC";
$filter_status = isset($_GET["filter_status"]) ? sanitize_input($_GET["filter_status"]) : "all";

$sql = "SELECT order_id, customer_name, order_date, total_amount, status FROM orders";
$where_clauses = [];

if ($filter_status != "all") {
    $where_clauses[] = "status = \'" . $conn->real_escape_string($filter_status) . "\' ";
}

if (!empty($where_clauses)) {
    $sql .= " WHERE " . implode(" AND ", $where_clauses);
}

$sql .= " ORDER BY " . $conn->real_escape_string($sort_by) . " " . $sort_order;

$result = $conn->query($sql);

$orders = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}

// Fetch dashboard statistics
$totalOrders = $conn->query("SELECT COUNT(*) AS count FROM orders")->fetch_assoc()["count"];
$pendingOrders = $conn->query("SELECT COUNT(*) AS count FROM orders WHERE status = \'Pending\'")->fetch_assoc()["count"];
$completedOrders = $conn->query("SELECT COUNT(*) AS count FROM orders WHERE status = \'Completed\'")->fetch_assoc()["count"];

$conn->close();
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Orders - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/admin.css"> <!-- Specific admin styling -->
    <script>
        function setLanguage(lang) {
            document.documentElement.lang = lang;
            document.documentElement.dir = (lang === \'ar\') ? \'rtl\' : \'ltr\';
            // In a real application, you would also load translated content here
            // For now, we\'ll just change the direction and language attribute
        }

        function sortTable(column) {
            const currentSortBy = \'<?php echo $sort_by; ?>\';
            const currentSortOrder = \'<?php echo $sort_order; ?>\';
            let newSortOrder = \'asc\';

            if (column === currentSortBy) {
                newSortOrder = (currentSortOrder === \'ASC\') ? \'desc\' : \'asc\';
            }

            const urlParams = new URLSearchParams(window.location.search);
            urlParams.set(\'sort_by\', column);
            urlParams.set(\'sort_order\', newSortOrder);
            window.location.search = urlParams.toString();
        }

        function filterTable() {
            const filterStatus = document.getElementById(\'filterStatus\').value;
            const urlParams = new URLSearchParams(window.location.search);
            urlParams.set(\'filter_status\', filterStatus);
            window.location.search = urlParams.toString();
        }

        async function updateOrderStatus(orderId, newStatus, csrfToken) {
            const formData = new FormData();
            formData.append(\'update_order_status\', \'true\'); // Indicate this is a status update action
            formData.append(\'order_id\', orderId);
            formData.append(\'new_status\', newStatus);
            formData.append(\'csrf_token\', csrfToken);
            formData.append(\'ajax\', \'true\'); // Indicate AJAX request

            try {
                const response = await fetch(\'admin_orders.php\', {
                    method: \'POST\',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    alert(result.message);
                    location.reload(); // Reload to reflect changes and update dashboard stats
                } else {
                    alert(\'Error: \' + result.message);
                }
            } catch (error) {
                console.error(\'Error:\', error);
                alert(\'An error occurred while updating the status.\');
            }
        }
    </script>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="#" class="logo">PrintHub Admin</a>
                <ul class="nav-links">
                    <li><a href="#">Dashboard</a></li>
                    <li><a href="#">Orders</a></li>
                    <li><a href="#">Products</a></li>
                    <li><a href="#">Users</a></li>
                    <li><a href="#">Settings</a></li>
                </ul>
                <div class="language-switcher">
                    <button onclick="setLanguage(\'en\')">English</button>
                    <button onclick="setLanguage(\'ar\')">العربية</button>
                </div>
            </div>
        </nav>
    </header>

    <main class="container">
        <h1>Admin Orders Management</h1>

        <?php if (isset($success_message)): ?>
            <div class="alert success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <?php if (isset($error_message)): ?>
            <div class="alert error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="order-dashboard">
            <!-- Dashboard widgets will go here -->
            <div class="widget">
                <h3>Total Orders</h3>
                <p><?php echo $totalOrders; ?></p>
            </div>
            <div class="widget">
                <h3>Pending Orders</h3>
                <p><?php echo $pendingOrders; ?></p>
            </div>
            <div class="widget">
                <h3>Completed Orders</h3>
                <p><?php echo $completedOrders; ?></p>
            </div>
        </div>

        <div class="order-list">
            <h2>Order Listing</h2>

            <div class="table-controls">
                <label for="filterStatus">Filter by Status:</label>
                <select id="filterStatus" onchange="filterTable()">
                    <option value="all" <?php echo ($filter_status == \'all\') ? \'selected\' : \'\'; ?>>All</option>
                    <option value="Pending" <?php echo ($filter_status == \'Pending\') ? \'selected\' : \'\'; ?>>Pending</option>
                    <option value="Processing" <?php echo ($filter_status == \'Processing\') ? \'selected\' : \'\'; ?>>Processing</option>
                    <option value="Completed" <?php echo ($filter_status == \'Completed\') ? \'selected\' : \'\'; ?>>Completed</option>
                    <option value="Cancelled" <?php echo ($filter_status == \'Cancelled\') ? \'selected\' : \'\'; ?>>Cancelled</option>
                </select>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th onclick="sortTable(\'order_id\')">Order ID <?php echo ($sort_by == \'order_id\') ? ($sort_order == \'ASC\' ? \'&#9650;\' : \'&#9660;\') : \'\'; ?></th>
                        <th onclick="sortTable(\'customer_name\')">Customer <?php echo ($sort_by == \'customer_name\') ? ($sort_order == \'ASC\' ? \'&#9650;\' : \'&#9660;\') : \'\'; ?></th>
                        <th onclick="sortTable(\'order_date\')">Date <?php echo ($sort_by == \'order_date\') ? ($sort_order == \'ASC\' ? \'&#9650;\' : \'&#9660;\') : \'\'; ?></th>
                        <th onclick="sortTable(\'total_amount\')">Total <?php echo ($sort_by == \'total_amount\') ? ($sort_order == \'ASC\' ? \'&#9650;\' : \'&#9660;\') : \'\'; ?></th>
                        <th onclick="sortTable(\'status\')">Status <?php echo ($sort_by == \'status\') ? ($sort_order == \'ASC\' ? \'&#9650;\' : \'&#9660;\') : \'\'; ?></th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($orders) > 0): ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($order[\'order_id\']); ?></td>
                                <td><?php echo htmlspecialchars($order[\'customer_name\']); ?></td>
                                <td><?php echo htmlspecialchars($order[\'order_date\']); ?></td>
                                <td>$<?php echo htmlspecialchars(number_format($order[\'total_amount\'], 2)); ?></td>
                                <td>
                                    <select name="new_status" onchange="updateOrderStatus(<?php echo $order[\'order_id\']; ?>, this.value, \'<?php echo $_SESSION[\'csrf_token\']; ?>\')">
                                        <option value="Pending" <?php echo ($order[\'status\'] == \'Pending\') ? \'selected\' : \'\'; ?>>Pending</option>
                                        <option value="Processing" <?php echo ($order[\'status\'] == \'Processing\') ? \'selected\' : \'\'; ?>>Processing</option>
                                        <option value="Completed" <?php echo ($order[\'status\'] == \'Completed\') ? \'selected\' : \'\'; ?>>Completed</option>
                                        <option value="Cancelled" <?php echo ($order[\'status\'] == \'Cancelled\') ? \'selected\' : \'\'; ?>>Cancelled</option>
                                    </select>
                                </td>
                                <td><button>View Details</button></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">No orders found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 PrintHub Egypt. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
