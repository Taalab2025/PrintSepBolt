<?php
    include_once __DIR__ . 
'/../includes/config.php';
    include_once __DIR__ . 
'/../includes/header.php';

    // Placeholder for fetching real data from the database
    // In a real application, you would perform SQL queries here
    $totalOrders = 0;
    $revenue = 0;
    $averageRating = 0;
    $vendorOrders = [];

    // Simulate fetching data
    try {
        // Example: Fetch total orders for a vendor (assuming vendor_id is in session)
        $vendor_id = get_user_id(); // Assuming get_user_id() returns the current vendor's ID
        if ($vendor_id) {
            // Simulate database query for total orders
            // $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE vendor_id = :vendor_id");
            // $stmt->execute(['vendor_id' => $vendor_id]);
            // $totalOrders = $stmt->fetchColumn();
            $totalOrders = 1234; // Dummy data

            // Simulate database query for revenue
            // $stmt = $pdo->prepare("SELECT SUM(total_amount) FROM orders WHERE vendor_id = :vendor_id AND status = 'completed'");
            // $stmt->execute(['vendor_id' => $vendor_id]);
            // $revenue = $stmt->fetchColumn();
            $revenue = 25000.75; // Dummy data

            // Simulate database query for average rating
            // $stmt = $pdo->prepare("SELECT AVG(rating) FROM vendor_reviews WHERE vendor_id = :vendor_id");
            // $stmt->execute(['vendor_id' => $vendor_id]);
            // $averageRating = $stmt->fetchColumn();
            $averageRating = 4.7; // Dummy data

            // Simulate fetching recent orders for a table
            // $stmt = $pdo->prepare("SELECT * FROM orders WHERE vendor_id = :vendor_id ORDER BY order_date DESC LIMIT 10");
            // $stmt->execute(['vendor_id' => $vendor_id]);
            // $vendorOrders = $stmt->fetchAll();
            $vendorOrders = [
                ["order_id" => 1, "customer_name" => "Ahmed", "service" => "Business Cards", "amount" => 150, "status" => "Completed"],
                ["order_id" => 2, "customer_name" => "Fatma", "service" => "Brochures", "amount" => 300, "status" => "Pending"],
                ["order_id" => 3, "customer_name" => "Khaled", "service" => "Banners", "amount" => 500, "status" => "Completed"],
            ]; // Dummy data

        } else {
            // Handle case where vendor is not logged in or ID is not available
            // For now, use default dummy data
            $totalOrders = 0;
            $revenue = 0;
            $averageRating = 0;
        }
    } catch (PDOException $e) {
        // Log error and display a user-friendly message
        error_log("Database error on vendor analytics page: " . $e->getMessage());
        // Optionally, display a message to the user
        // echo "<p class='error-message'>Could not load analytics data. Please try again later.</p>";
    }

    // CSRF token for forms (if any on this page)
    $csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo ($lang == 'ar') ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __("vendor_analytics_title"); ?> | PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/vendor-analytics.css"> <!-- Custom CSS for this page -->
</head>
<body>
    <main class="container">
        <section class="vendor-analytics-section">
            <h1><?php echo __("vendor_analytics_title"); ?></h1>
            <p><?php echo __("detailed_insights"); ?></p>

            <div class="analytics-dashboard">
                <div class="metric-card">
                    <h3><?php echo __("total_orders"); ?></h3>
                    <p><?php echo $totalOrders; ?></p>
                </div>
                <div class="metric-card">
                    <h3><?php echo __("revenue"); ?></h3>
                    <p>$<?php echo number_format($revenue, 2); ?></p>
                </div>
                <div class="metric-card">
                    <h3><?php echo __("average_rating"); ?></h3>
                    <p><?php echo number_format($averageRating, 1); ?>/5</p>
                </div>
            </div>

            <div class="data-controls">
                <input type="text" placeholder="<?php echo __("search_orders"); ?>">
                <select>
                    <option><?php echo __("filter_by_service"); ?></option>
                    <!-- Options would be dynamically loaded from DB -->
                </select>
                <div class="pagination">
                    <!-- Pagination links will be generated here -->
                </div>
            </div>

            <div class="data-table">
                <h2>Recent Orders</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($vendorOrders)): ?>
                            <?php foreach ($vendorOrders as $order): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($order['service']); ?></td>
                                    <td>$<?php echo number_format($order['amount'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($order['status']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">No orders found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </section>
    </main>

    <?php
        include_once __DIR__ . 
'/../includes/footer.php';
    ?>

    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/vendor-analytics.js"></script> <!-- Custom JS for this page -->
</body>
</html>