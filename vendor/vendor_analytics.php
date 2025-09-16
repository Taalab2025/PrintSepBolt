<?php
// Start session (if not already started)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Placeholder for database connection
// In a real application, this would connect to your MySQL database
function connectDB() {
    // Example: $conn = new mysqli("localhost", "username", "password", "database");
    // if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
    // return $conn;
    return null; // Returning null for placeholder
}

// Placeholder for CSRF token generation and validation
function generateCSRFToken() {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function validateCSRFToken($token) {
    if (!isset($_SESSION["csrf_token"]) || $token !== $_SESSION["csrf_token"])) {
        // In a real application, this would log the error and redirect or terminate
        error_log("CSRF token validation failed.");
        return false;
    }
    return true;
}

// Placeholder for input sanitization
function sanitizeInput($data) {
    // Example: return htmlspecialchars(stripslashes(trim($data)));
    return $data; // Returning data as is for placeholder
}

// Placeholder for dynamic data retrieval
function getVendorAnalyticsData($vendorId) {
    // In a real application, this would fetch data from the database
    // For now, return dummy data
    return [
        "totalSales" => "$12,345.67",
        "ordersCompleted" => 123,
        "averageRating" => 4.5,
        "topProducts" => [
            ["name" => "Business Cards", "salesCount" => 50, "revenue" => "$1500"],
            ["name" => "Flyers", "salesCount" => 40, "revenue" => "$1200"],
            ["name" => "Brochures", "salesCount" => 30, "revenue" => "$1000"],
        ],
        "customerFeedback" => [
            '"Great quality and fast delivery!" - Customer A',
            '"Very satisfied with the service." - Customer B',
            '"Good product, but delivery was a bit slow." - Customer C',
        ],
        "salesTrend" => [
            "labels" => ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
            "data" => [1200, 1900, 3000, 5000, 2300, 3500],
        ],
    ];
}

// Simulate user authentication and get vendor ID
$vendorId = 1; // Placeholder: In a real app, this would come from session/auth
$analyticsData = getVendorAnalyticsData($vendorId);

$csrfToken = generateCSRFToken();

// Example of form handling (e.g., for a filter or update)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_POST["csrf_token"]) || !validateCSRFToken($_POST["csrf_token"])) {
        // CSRF attack detected
        die('Invalid CSRF token.');
    }
    // Process form data
    $startDate = sanitizeInput($_POST["start_date"] ?? "");
    $endDate = sanitizeInput($_POST["end_date"] ?? "");
    // In a real application, you would re-fetch analytics data based on filters
    // $analyticsData = getVendorAnalyticsDataFiltered($vendorId, $startDate, $endDate);
}

?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - Vendor Analytics</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Basic RTL support for development */
        [dir="rtl"] body {
            direction: rtl;
            text-align: right;
        }
        [dir="rtl"] .navbar-nav .nav-link {
            margin-left: 0;
            margin-right: 1rem;
        }
        [dir="rtl"] .form-check-input {
            margin-left: 0.5em;
            margin-right: -1.25em;
        }

        /* Custom styles for PrintHub theme */
        :root {
            --primary-blue: #007bff;
            --secondary-green: #28a745;
            --light-gray: #f8f9fa;
            --dark-text: #343a40;
            --card-shadow: 0 .125rem .25rem rgba(0,0,0,.075);
        }

        body {
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--light-gray);
            color: var(--dark-text);
        }

        .navbar-brand {
            font-weight: bold;
            color: var(--primary-blue) !important;
        }

        .navbar-nav .nav-link.active {
            color: var(--primary-blue) !important;
            border-bottom: 2px solid var(--primary-blue);
        }

        .btn-outline-success {
            color: var(--secondary-green);
            border-color: var(--secondary-green);
        }
        .btn-outline-success:hover {
            background-color: var(--secondary-green);
            color: white;
        }

        .btn-primary {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .card {
            border: none;
            border-radius: .5rem;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease-in-out;
        }

        .card:hover {
            box-shadow: 0 .25rem .5rem rgba(0,0,0,.1);
            transform: translateY(-2px);
        }

        .card-title {
            color: var(--primary-blue);
            font-weight: 600;
        }

        .fs-3 {
            font-size: 1.75rem !important;
            font-weight: bold;
        }

        .table thead th {
            background-color: var(--primary-blue);
            color: white;
            border-bottom: none;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }

        .list-group-item {
            border-color: rgba(0,0,0,.075);
        }

        footer {
            background-color: #e9ecef !important;
            color: var(--dark-text);
        }

        footer a {
            color: var(--primary-blue) !important;
        }
        footer a:hover {
            color: var(--secondary-green) !important;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .navbar-nav {
                text-align: center;
            }
            .d-flex {
                justify-content: center;
                margin-top: 1rem;
            }
            .col-md-4 {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Header and Navigation (Placeholder - will be dynamically included or replicated from homepage) -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">PrintHub</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Orders</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Analytics</a>
                        </li>
                    </ul>
                    <div class="d-flex">
                        <button class="btn btn-outline-success me-2" type="button" onclick="setLanguage('ar')">AR</button>
                        <button class="btn btn-outline-success" type="button" onclick="setLanguage('en')">EN</button>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="container mt-4">
        <h1 class="mb-4">Vendor Analytics Dashboard</h1>

        <!-- Filter Form (Example) -->
        <section class="mb-4">
            <h2>Filter Data</h2>
            <div class="card shadow-sm p-3">
                <form id="filterForm" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label for="startDate" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="startDate" name="start_date">
                        </div>
                        <div class="col-md-4">
                            <label for="endDate" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="endDate" name="end_date">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">Apply Filter</button>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <!-- Performance Metrics Section -->
        <section class="mb-5">
            <h2>Performance Overview</h2>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Total Sales</h5>
                            <p class="card-text fs-3" id="totalSales"><?php echo $analyticsData["totalSales"]; ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Orders Completed</h5>
                            <p class="card-text fs-3" id="ordersCompleted"><?php echo $analyticsData["ordersCompleted"]; ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Average Rating</h5>
                            <p class="card-text fs-3" id="averageRating"><?php echo $analyticsData["averageRating"]; ?> <i class="fas fa-star text-warning"></i></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sales Trend Chart (Placeholder) -->
        <section class="mb-5">
            <h2>Sales Trend</h2>
            <div class="card shadow-sm p-3">
                <canvas id="salesChart"></canvas>
            </div>
        </section>

        <!-- Top Products Table (Placeholder) -->
        <section class="mb-5">
            <h2>Top Selling Products</h2>
            <div class="card shadow-sm p-3">
                <div class="table-responsive">
                    <table class="table table-hover" id="topProductsTable">
                        <thead>
                            <tr>
                                <th data-sort="productName">Product Name <i class="fas fa-sort"></i></th>
                                <th data-sort="salesCount">Sales Count <i class="fas fa-sort"></i></th>
                                <th data-sort="revenue">Revenue <i class="fas fa-sort"></i></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($analyticsData["topProducts"] as $product): ?>
                                <tr>
                                    <td><?php echo $product["name"]; ?></td>
                                    <td><?php echo $product["salesCount"]; ?></td>
                                    <td><?php echo $product["revenue"]; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Customer Feedback (Placeholder) -->
        <section class="mb-5">
            <h2>Recent Customer Feedback</h2>
            <div class="card shadow-sm p-3">
                <ul class="list-group list-group-flush" id="customerFeedbackList">
                    <?php foreach ($analyticsData["customerFeedback"] as $feedback): ?>
                        <li class="list-group-item"><?php echo $feedback; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

    </main>

    <!-- Footer (Placeholder - will be dynamically included or replicated from homepage) -->
    <footer class="bg-light text-center text-lg-start mt-5">
        <div class="container p-4">
            <div class="row">
                <div class="col-lg-6 col-md-12 mb-4 mb-md-0">
                    <h5 class="text-uppercase">PrintHub Egypt</h5>
                    <p>
                        Your trusted partner for all printing needs.
                    </p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <h5 class="text-uppercase">Links</h5>
                    <ul class="list-unstyled mb-0">
                        <li><a href="#" class="text-dark">About Us</a></li>
                        <li><a href="#" class="text-dark">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <h5 class="text-uppercase">Social Media</h5>
                    <ul class="list-unstyled mb-0">
                        <li><a href="#" class="text-dark"><i class="fab fa-facebook-f"></i> Facebook</a></li>
                        <li><a href="#" class="text-dark"><i class="fab fa-twitter"></i> Twitter</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
            © 2025 PrintHub Egypt
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Language switching functionality
        function setLanguage(lang) {
            document.documentElement.setAttribute('lang', lang);
            document.documentElement.setAttribute('dir', lang === 'ar' ? 'rtl' : 'ltr');
            localStorage.setItem('language', lang);
            // In a real application, you would also load translated content here
            // For now, this just switches the directionality.
        }

        // Apply saved language preference on load
        document.addEventListener('DOMContentLoaded', () => {
            const savedLang = localStorage.getItem('language') || 'en';
            setLanguage(savedLang);
        });

        // Example Chart.js for Sales Trend
        let salesChart;
        function renderSalesChart(labels, data) {
            const ctx = document.getElementById('salesChart').getContext('2d');
            if (salesChart) {
                salesChart.destroy(); // Destroy existing chart before re-rendering
            }
            salesChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Monthly Sales',
                        data: data,
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        borderColor: 'rgba(75, 192, 192, 1)',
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
        }

        // Initial chart render
        renderSalesChart(<?php echo json_encode($analyticsData["salesTrend"]["labels"]); ?>,
                         <?php echo json_encode($analyticsData["salesTrend"]["data"]); ?>);

        // Simulate AJAX call for filtering data
        document.getElementById('filterForm').addEventListener('submit', function(event) {
            event.preventDefault();
            const formData = new FormData(this);
            const startDate = formData.get('start_date');
            const endDate = formData.get('end_date');

            // In a real application, you would send an AJAX request to a PHP endpoint
            // Example: fetch('api/analytics.php', { method: 'POST', body: formData })
            // .then(response => response.json())
            // .then(data => updateDashboard(data));

            // Simulate data update for demonstration
            console.log('Filtering data from', startDate, 'to', endDate);
            const simulatedData = {
                totalSales: '$15,000.00',
                ordersCompleted: 150,
                averageRating: 4.7,
                topProducts: [
                    { name: 'Custom T-shirts', salesCount: 70, revenue: '$2500' },
                    { name: 'Business Cards', salesCount: 60, revenue: '$1800' },
                    { name: 'Posters', salesCount: 45, revenue: '$1300' },
                ],
                customerFeedback: [
                    '"Excellent service and product!" - Customer D',
                    '"Very happy with the quick turnaround." - Customer E',
                ],
                salesTrend: {
                    labels: ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    data: [2500, 3200, 4100, 3800, 4500, 5000],
                },
            };
            updateDashboard(simulatedData);
        });

        function updateDashboard(data) {
            document.getElementById('totalSales').innerText = data.totalSales;
            document.getElementById('ordersCompleted').innerText = data.ordersCompleted;
            document.getElementById('averageRating').innerHTML = data.averageRating + ' <i class="fas fa-star text-warning"></i>';

            // Update Top Products Table
            const productTableBody = document.querySelector('#topProductsTable tbody');
            productTableBody.innerHTML = '';
            data.topProducts.forEach(product => {
                const row = productTableBody.insertRow();
                row.insertCell().innerText = product.name;
                row.insertCell().innerText = product.salesCount;
                row.insertCell().innerText = product.revenue;
            });

            // Update Customer Feedback List
            const feedbackList = document.getElementById('customerFeedbackList');
            feedbackList.innerHTML = '';
            data.customerFeedback.forEach(feedback => {
                const li = document.createElement('li');
                li.className = 'list-group-item';
                li.innerText = feedback;
                feedbackList.appendChild(li);
            });

            // Update Sales Chart
            renderSalesChart(data.salesTrend.labels, data.salesTrend.data);
        }

        // Table Sorting Functionality
        document.querySelectorAll('#topProductsTable th[data-sort]').forEach(header => {
            header.addEventListener('click', () => {
                const table = header.closest('table');
                const tbody = table.querySelector('tbody');
                const rows = Array.from(tbody.querySelectorAll('tr'));
                const index = Array.from(header.parentNode.children).indexOf(header);
                const sortType = header.dataset.sort;
                const isAsc = header.classList.contains('asc');

                const sortedRows = rows.sort((a, b) => {
                    let aText = a.children[index].innerText;
                    let bText = b.children[index].innerText;

                    if (sortType === 'salesCount') {
                        aText = parseInt(aText);
                        bText = parseInt(bText);
                    } else if (sortType === 'revenue') {
                        aText = parseFloat(aText.replace(/[^0-9.-]+/g," "));
                        bText = parseFloat(bText.replace(/[^0-9.-]+/g," "));
                    }

                    return isAsc ? aText > bText ? -1 : 1 : aText > bText ? 1 : -1;
                });

                // Clear existing sort indicators
                table.querySelectorAll('th i').forEach(icon => {
                    icon.className = 'fas fa-sort';
                });

                // Update sort indicator on clicked header
                const sortIcon = header.querySelector('i');
                if (isAsc) {
                    header.classList.remove('asc');
                    header.classList.add('desc');
                    sortIcon.className = 'fas fa-sort-down';
                } else {
                    header.classList.remove('desc');
                    header.classList.add('asc');
                    sortIcon.className = 'fas fa-sort-up';
                }

                sortedRows.forEach(row => tbody.appendChild(row));
            });
        });

    </script>
</body>
</html>