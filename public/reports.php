<?php
session_start();

// Include necessary configuration and functions
require_once '../config/config.php';
require_once '../includes/functions.php';

// Placeholder for authentication and authorization checks
// if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
//     header('Location: ../login.php');
//     exit();
// }

// Language handling
if (isset($_GET['lang']) && ($_GET['lang'] == 'en' || $_GET['lang'] == 'ar')) {
    $_SESSION['lang'] = $_GET['lang'];
} else if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en'; // Default language
}
$lang = $_SESSION['lang'];
require_once "../lang/{$lang}.php";

// Set text direction based on language
$direction = ($lang == 'ar') ? 'rtl' : 'ltr';

// Fetch placeholder data
$totalRevenue = get_total_revenue($pdo);
$totalOrders = get_total_orders($pdo);
$newCustomers = get_new_customers($pdo);

// Pagination setup (placeholder)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$startDate = $_GET['start_date'] ?? null;
$endDate = $_GET['end_date'] ?? null;

$transactions = get_transactions($pdo, $startDate, $endDate, $limit, $offset);
$totalTransactionCount = get_total_transaction_count($pdo, $startDate, $endDate);
$totalPages = ceil($totalTransactionCount / $limit);

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang_array['page_title']; ?></title>
    <!-- Main CSS file -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <!-- Additional CSS for reports page (if any) -->
    <link rel="stylesheet" href="../assets/css/reports.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="wrapper">
        <!-- Header Placeholder -->
        <header class="main-header">
            <h1><?php echo $lang_array['admin_title']; ?></h1>
            <nav>
                <ul>
                    <li><a href="#"><?php echo $lang_array['dashboard']; ?></a></li>
                    <li><a href="#"><?php echo $lang_array['orders']; ?></a></li>
                    <li><a href="#"><?php echo $lang_array['products']; ?></a></li>
                    <li><a href="#"><?php echo $lang_array['users']; ?></a></li>
                    <li><a href="#"><?php echo $lang_array['reports']; ?></a></li>
                    <li><a href="#"><?php echo $lang_array['settings']; ?></a></li>
                    <li><a href="#"><?php echo $lang_array['logout']; ?></a></li>
                </ul>
            </nav>
            <div class="language-switcher">
                <a href="?lang=en">English</a> |
                <a href="?lang=ar">العربية</a>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="main-content">
            <section class="reports-dashboard">
                <h2><?php echo $lang_array['analytics_revenue_tracking']; ?></h2>
                <div class="analytics-summary">
                    <div class="summary-card">
                        <h3><?php echo $lang_array['total_revenue']; ?></h3>
                        <p>$<span id="total-revenue"><?php echo number_format($totalRevenue, 2); ?></span></p>
                    </div>
                    <div class="summary-card">
                        <h3><?php echo $lang_array['total_orders']; ?></h3>
                        <p><span id="total-orders"><?php echo $totalOrders; ?></span></p>
                    </div>
                    <div class="summary-card">
                        <h3><?php echo $lang_array['new_customers']; ?></h3>
                        <p><span id="new-customers"><?php echo $newCustomers; ?></span></p>
                    </div>
                </div>

                <div class="report-filters">
                    <label for="date-range"><?php echo $lang_array['date_range']; ?></label>
                    <input type="date" id="start-date" value="<?php echo $startDate; ?>"> to <input type="date" id="end-date" value="<?php echo $endDate; ?>">
                    <button id="apply-filters"><?php echo $lang_array['apply_filters']; ?></button>
                </div>

                <div class="charts-container">
                    <canvas id="revenueChart"></canvas>
                    <canvas id="ordersChart"></canvas>
                </div>

                <div class="detailed-reports">
                    <h3><?php echo $lang_array['detailed_transactions']; ?></h3>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th><?php echo $lang_array['order_id']; ?></th>
                                    <th><?php echo $lang_array['customer']; ?></th>
                                    <th><?php echo $lang_array['date']; ?></th>
                                    <th><?php echo $lang_array['amount']; ?></th>
                                    <th><?php echo $lang_array['status']; ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transactions as $transaction): ?>
                                <tr>
                                    <td><?php echo $transaction['order_id']; ?></td>
                                    <td><?php echo $transaction['customer']; ?></td>
                                    <td><?php echo $transaction['date']; ?></td>
                                    <td>$<?php echo number_format($transaction['amount'], 2); ?></td>
                                    <td><?php echo $transaction['status']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>&start_date=<?php echo $startDate; ?>&end_date=<?php echo $endDate; ?>&lang=<?php echo $lang; ?>">&laquo; <?php echo $lang_array['previous']; ?></a>
                        <?php endif; ?>
                        <span>Page <?php echo $page; ?> of <?php echo $totalPages; ?></span>
                        <?php if ($page < $totalPages): ?>
                        <a href="?page=<?php echo $page + 1; ?>&start_date=<?php echo $startDate; ?>&end_date=<?php echo $endDate; ?>&lang=<?php echo $lang; ?>"><?php echo $lang_array['next']; ?> &raquo;</a>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer Placeholder -->
        <footer class="main-footer">
            <p><?php echo $lang_array['copyright']; ?></p>
        </footer>
    </div>

    <!-- Main JavaScript file -->
    <script src="../assets/js/main.js"></script>
    <!-- Chart.js for analytics charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Additional JavaScript for reports page -->
    <script src="../assets/js/reports.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var ctxRevenue = document.getElementById("revenueChart").getContext("2d");
            var revenueChart = new Chart(ctxRevenue, {
                type: "line",
                data: {
                    labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
                    datasets: [{
                        label: "<?php echo $lang_array['total_revenue']; ?>",
                        data: [1200, 1900, 3000, 5000, 2300, 3500],
                        borderColor: "rgb(75, 192, 192)",
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            function fetchReportData() {
                console.log("Fetching report data...");
                // In a real scenario, this would be an AJAX request to a PHP endpoint
                // fetch("api/reports.php?action=get_data&start_date=" + startDate + "&end_date=" + endDate + "&lang=<?php echo $lang; ?>")
                // .then(response => response.json())
                // .then(data => {
                //     // Update summary cards, charts, and table
                // })
                // .catch(error => console.error("Error fetching report data:", error));
            }

            document.getElementById("apply-filters").addEventListener("click", fetchReportData);
            fetchReportData();
        });
    </script>
</body>
</html>
