<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - Admin Dashboard</title>
<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION["csrf_token"];

// Simulate authentication check
// In a real system, this would check against a database or session variable
if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    // For demonstration, we'll allow access. In production, redirect to login.
    // header("Location: login.php");
    // exit();
    $_SESSION["admin_logged_in"] = true; // Simulate login for testing
}

// Include necessary configuration and functions
require_once '../config/config.php';
require_once '../includes/functions.php';







// Simulate fetching data
$totalOrders = 0;
$totalRevenue = 0;
$activeVendors = 0;
$newUsersToday = 0;

try {
    $pdo = connectDB();
    // Example: Fetch total orders
    $stmt = $pdo->query("SELECT COUNT(*) FROM orders");
    $totalOrders = $stmt->fetchColumn();

    // Example: Fetch total revenue (sum of order totals)
    $stmt = $pdo->query("SELECT SUM(total_amount) FROM orders");
    $totalRevenue = $stmt->fetchColumn();
    $totalRevenue = number_format($totalRevenue, 2); // Format as currency

    // Example: Fetch active vendors
    $stmt = $pdo->query("SELECT COUNT(*) FROM vendors WHERE status = 'active'");
    $activeVendors = $stmt->fetchColumn();

    // Example: Fetch new users today
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE DATE(created_at) = CURDATE()");
    $newUsersToday = $stmt->fetchColumn();

} catch (PDOException $e) {
    // Log error and display a user-friendly message
    error_log("Database error: " . $e->getMessage());
    // Fallback values or error message for display
    $totalOrders = "N/A";
    $totalRevenue = "N/A";
    $activeVendors = "N/A";
    $newUsersToday = "N/A";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <style>
        /* Additional styles for dashboard specific elements */
        .dashboard-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
        }
        .dashboard-card {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            flex: 1 1 calc(33% - 40px);
            min-width: 280px;
        }
        .dashboard-card h3 {
            color: #007bff;
            margin-top: 0;
        }
        .dashboard-card p {
            font-size: 1.2em;
            font-weight: bold;
        }
        .sidebar {
            width: 200px;
            background-color: #333;
            color: white;
            padding: 20px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding-top: 80px; /* Adjust for header */
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li a {
            color: white;
            text-decoration: none;
            padding: 10px 0;
            display: block;
            border-bottom: 1px solid #555;
        }
        .sidebar ul li a:hover {
            background-color: #555;
        }
        .main-content {
            margin-left: 220px; /* Adjust for sidebar width */
            padding: 20px;
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding-top: 0;
            }
            .main-content {
                margin-left: 0;
            }
            .dashboard-card {
                flex: 1 1 100%;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin Dashboard</h1>
    </div>

    <div class="sidebar">
        <ul>
            <li><a href="#">Dashboard Home</a></li>
            <li><a href="#">Vendor Management</a></li>
            <li><a href="#">User Management</a></li>
            <li><a href="#">Order Management</a></li>
            <li><a href="#">Analytics</a></li>
            <li><a href="#">Settings</a></li>
            <li><a href="#">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="container">
            <h2>Dashboard Overview</h2>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>
            <p class="rtl-text">لوحة تحكم المشرف</p>

            <div class="dashboard-container">
                <div class="dashboard-card">
                    <h3>Total Orders</h3>
                    <p><?php echo $totalOrders; ?></p>
                </div>
                <div class="dashboard-card">
                    <h3>Total Revenue</h3>
                    <p>$<?php echo $totalRevenue; ?></p>
                </div>
                <div class="dashboard-card">
                    <h3>Active Vendors</h3>
                    <p><?php echo $activeVendors; ?></p>
                </div>
                <div class="dashboard-card">
                    <h3>New Users Today</h3>
                    <p><?php echo $newUsersToday; ?></p>
                </div>
            </div>

            <h3>Vendor Management</h3>
            <p class="rtl-text">إدارة البائعين</p>
            <div class="vendor-management">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <div class="language-switcher">
                    <a href="?lang=en">English</a> | <a href="?lang=ar">العربية</a>
                </div>
                <input type="text" id="vendorSearch" placeholder="Search vendors..." class="form-control">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="vendorTableBody">
                        <?php
                        // Dummy data for vendors - replace with actual database fetch
                        $vendors = [
                            ["id" => 1, "name" => "Vendor A", "email" => "vendorA@example.com", "status" => "Active"],
                            ["id" => 2, "name" => "Vendor B", "email" => "vendorB@example.com", "status" => "Inactive"],
                            ["id" => 3, "name" => "Vendor C", "email" => "vendorC@example.com", "status" => "Active"],
                            ["id" => 4, "name" => "Vendor D", "email" => "vendorD@example.com", "status" => "Active"],
                            ["id" => 5, "name" => "Vendor E", "email" => "vendorE@example.com", "status" => "Inactive"],
                        ];

                        foreach ($vendors as $vendor) {
                            echo "<tr>";
                            echo "<td>" . $vendor["id"] . "</td>";
                            echo "<td>" . $vendor["name"] . "</td>";
                            echo "<td>" . $vendor["email"] . "</td>";
                            echo "<td>" . $vendor["status"] . "</td>";
                            echo "<td>\n                                    <button class=\"btn btn-sm btn-primary\">Edit</button>\n                                    <button class=\"btn btn-sm btn-danger\">Delete</button>\n                                  </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
                <div class="pagination">
                    <!-- Pagination links will go here -->
                    <button class="btn btn-sm btn-secondary">Previous</button>
                    <button class="btn btn-sm btn-secondary">Next</button>
                </div>
            </div>

            <h3>Analytics</h3>
            <p>Charts and graphs for analytics will go here.</p>
            <p class="rtl-text">الرسوم البيانية للتحليلات ستكون هنا.</p>

        </div>
    </div>

    <div class="footer">
        <p>&copy; 2025 PrintHub Egypt Admin</p>
    </div>
<script>
    // JavaScript for search and pagination (client-side simulation)
    document.addEventListener('DOMContentLoaded', function() {
        const vendorSearchInput = document.getElementById('vendorSearch');
        const vendorTableBody = document.getElementById('vendorTableBody');
        const rows = Array.from(vendorTableBody.querySelectorAll('tr'));

        vendorSearchInput.addEventListener('keyup', function() {
            const searchTerm = vendorSearchInput.value.toLowerCase();
            vendorTableBody.innerHTML = ''; // Clear current rows

            rows.forEach(row => {
                const name = row.children[1].textContent.toLowerCase();
                const email = row.children[2].textContent.toLowerCase();
                if (name.includes(searchTerm) || email.includes(searchTerm)) {
                    vendorTableBody.appendChild(row);
                }
            });
        });

        // Placeholder for AJAX functionality (e.g., for dynamic updates or CRUD operations)
        function performAjaxAction(action, data) {
            console.log(`Performing AJAX action: ${action} with data:`, data);
            // In a real application, you would use fetch() or XMLHttpRequest here
            // Example: fetch("api.php", { method: "POST", body: JSON.stringify(data) })
            // .then(response => response.json())
            // .then(result => console.log(result));
            alert(`AJAX action '${action}' simulated.`);
        }

        // Example of attaching event listeners for Edit/Delete buttons (delegation)
        vendorTableBody.addEventListener('click', function(event) {
            if (event.target.classList.contains('btn-primary')) {
                // Edit button clicked
                const row = event.target.closest('tr');
                const vendorId = row.children[0].textContent;
                performAjaxAction('editVendor', { id: vendorId });
            } else if (event.target.classList.contains('btn-danger')) {
                // Delete button clicked
                const row = event.target.closest('tr');
                const vendorId = row.children[0].textContent;
                if (confirm(`Are you sure you want to delete vendor ${vendorId}?`)) {
                    performAjaxAction('deleteVendor', { id: vendorId });
                    row.remove(); // Simulate removal from UI
                }
            }
        });
    });
</script>
</body>
</html>


