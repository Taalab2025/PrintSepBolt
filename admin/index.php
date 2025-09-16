<?php
session_start();
// Include necessary files
require_once '../includes/db_config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Check if admin is logged in
if (!is_admin_logged_in()) {
    redirect('login.php');
}

// Set language based on session or default to English
$lang = $_SESSION['lang'] ?? 'en';
$direction = ($lang === 'ar') ? 'rtl' : 'ltr';

// Sample data for dashboard (replace with actual database queries)
$total_sales = get_total_sales(); // Function to fetch total sales from DB
$new_orders = get_new_orders();   // Function to fetch new orders from DB
$active_vendors = get_active_vendors(); // Function to fetch active vendors from DB
$registered_users = get_registered_users(); // Function to fetch registered users from DB

// Dashboard content based on language
$dashboard_title = ($lang === 'en') ? 'Admin Dashboard' : 'لوحة تحكم المدير';
$sales_label = ($lang === 'en') ? 'Total Sales' : 'إجمالي المبيعات';
$orders_label = ($lang === 'en') ? 'New Orders' : 'طلبات جديدة';
$vendors_label = ($lang === 'en') ? 'Active Vendors' : 'البائعون النشطون';
$users_label = ($lang === 'en') ? 'Registered Users' : 'المستخدمون المسجلون';
$view_details_label = ($lang === 'en') ? 'View Details' : 'عرض التفاصيل';
$vendor_management_label = ($lang === 'en') ? 'Vendor Management' : 'إدارة البائعين';
$user_controls_label = ($lang === 'en') ? 'User Controls' : 'التحكم بالمستخدمين';
$analytics_label = ($lang === 'en') ? 'Analytics' : 'التحليلات';
$logout_label = ($lang === 'en') ? 'Logout' : 'تسجيل الخروج';
$english_label = ($lang === 'en') ? 'English' : 'الإنجليزية';
$arabic_label = ($lang === 'en') ? 'Arabic' : 'العربية';

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $dashboard_title; ?> - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css"> <!-- Main CSS for global styles -->
    <link rel="stylesheet" href="../assets/css/admin.css"> <!-- Admin specific styles -->
    <?php if ($lang === 'ar'): ?>
        <link rel="stylesheet" href="../assets/css/rtl.css"> <!-- RTL specific overrides -->
    <?php endif; ?>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="wrapper">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>PrintHub Admin</h3>
            </div>
            <ul class="list-unstyled components">
                <li class="active">
                    <a href="index.php"><i class="fas fa-tachometer-alt"></i> <?php echo $dashboard_title; ?></a>
                </li>
                <li>
                    <a href="vendors.php"><i class="fas fa-store"></i> <?php echo $vendor_management_label; ?></a>
                </li>
                <li>
                    <a href="users.php"><i class="fas fa-users"></i> <?php echo $user_controls_label; ?></a>
                </li>
                <li>
                    <a href="analytics.php"><i class="fas fa-chart-line"></i> <?php echo $analytics_label; ?></a>
                </li>
                <li>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> <?php echo $logout_label; ?></a>
                </li>
            </ul>
        </aside>

        <div id="content">
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn btn-info">
                        <i class="fas fa-align-left"></i>
                        <span>Toggle Sidebar</span>
                    </button>
                    <div class="d-flex align-items-center">
                        <div class="language-switcher me-3">
                            <a href="?lang=en" class="btn btn-sm <?php echo ($lang === 'en') ? 'btn-primary' : 'btn-outline-primary'; ?>"><?php echo $english_label; ?></a>
                            <a href="?lang=ar" class="btn btn-sm <?php echo ($lang === 'ar') ? 'btn-primary' : 'btn-outline-primary'; ?>"><?php echo $arabic_label; ?></a>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                Admin User
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                <li><a class="dropdown-item" href="#">Profile</a></li>
                                <li><a class="dropdown-item" href="logout.php"><?php echo $logout_label; ?></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="container-fluid">
                <h2><?php echo $dashboard_title; ?></h2>
                <div class="row dashboard-widgets">
                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                        <div class="card widget-card blue-gradient">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $sales_label; ?></h5>
                                <p class="card-text display-4">$<?php echo number_format($total_sales, 2); ?></p>
                                <a href="#" class="card-link"><?php echo $view_details_label; ?> <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                        <div class="card widget-card green-gradient">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $orders_label; ?></h5>
                                <p class="card-text display-4"><?php echo $new_orders; ?></p>
                                <a href="#" class="card-link"><?php echo $view_details_label; ?> <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                        <div class="card widget-card blue-gradient">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $vendors_label; ?></h5>
                                <p class="card-text display-4"><?php echo $active_vendors; ?></p>
                                <a href="#" class="card-link"><?php echo $view_details_label; ?> <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                        <div class="card widget-card green-gradient">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $users_label; ?></h5>
                                <p class="card-text display-4"><?php echo $registered_users; ?></p>
                                <a href="#" class="card-link"><?php echo $view_details_label; ?> <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header">
                                Sales Overview
                            </div>
                            <div class="card-body">
                                <canvas id="salesChart"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header">
                                Order Status
                            </div>
                            <div class="card-body">
                                <canvas id="orderStatusChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header">
                                Recent Activities
                            </div>
                            <div class="card-body">
                                <p>Placeholder for recent activities table/list.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sidebar toggle
        $(document).ready(function () {
            $('#sidebarCollapse').on('click', function () {
                $('.sidebar').toggleClass('active');
            });
        });

        // Chart.js data (replace with dynamic data from PHP)
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                datasets: [{
                    label: 'Monthly Sales',
                    data: [12000, 19000, 30000, 50000, 23000, 40000, 60000],
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    fill: true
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

        const orderStatusCtx = document.getElementById('orderStatusChart').getContext('2d');
        const orderStatusChart = new Chart(orderStatusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Processing', 'Completed', 'Cancelled'],
                datasets: [{
                    data: [300, 50, 100, 20],
                    backgroundColor: [
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 99, 132, 0.7)'
                    ],
                    borderColor: [
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 99, 132, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
            }
        });

        // AJAX for dynamic content updates (example)
        function updateDashboardData() {
            $.ajax({
                url: 'api/dashboard_data.php', // API endpoint to fetch updated data
                method: 'GET',
                dataType: 'json',
                success: function(data) {
                    // Update widget data
                    $('.widget-card.blue-gradient .card-text').eq(0).text('$' + data.total_sales.toFixed(2));
                    $('.widget-card.green-gradient .card-text').eq(0).text(data.new_orders);
                    $('.widget-card.blue-gradient .card-text').eq(1).text(data.active_vendors);
                    $('.widget-card.green-gradient .card-text').eq(1).text(data.registered_users);

                    // Update charts
                    salesChart.data.datasets[0].data = data.sales_data;
                    salesChart.update();

                    orderStatusChart.data.datasets[0].data = data.order_status_data;
                    orderStatusChart.update();
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching dashboard data:', error);
                }
            });
        }

        // Call update function periodically
        // setInterval(updateDashboardData, 30000); // Update every 30 seconds
        // Initial call
        // updateDashboardData();

    </script>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Font Awesome for icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>

<?php
// Placeholder functions for database interaction
function get_total_sales() { return 123456.78; }
function get_new_orders() { return 789; }
function get_active_vendors() { return 123; }
function get_registered_users() { return 4567; }

// Placeholder for authentication functions (defined in auth.php)
function is_admin_logged_in() { return true; } // For testing, assume logged in
function redirect($url) { /* header("Location: $url"); exit(); */ }

?>