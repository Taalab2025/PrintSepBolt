<?php
// Start session (assuming session management is consistent with existing system)
session_start();

// Placeholder for language detection and setting direction
// In a real system, this would involve checking a session variable, cookie, or URL parameter
$current_lang = $_SESSION["lang"] ?? "en"; // Default to English
$dir = ($current_lang == "ar") ? "rtl" : "ltr";

// Placeholder for authentication check (integrate with actual system's auth)
// if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
//     header('Location: ../login.php'); // Redirect to login page if not authenticated or not admin
//     exit();
// }

// Include database configuration
require_once '../db_config.php';

// Function to get a PDO connection (defined in db_config.php)
$pdo = getDbConnection();

// Placeholder for CSRF token generation
// if (empty($_SESSION['csrf_token'])) {
//     $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
// }

?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Management - PrintHub Egypt Admin</title>
    <!-- Consistent CSS from existing system -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <!-- Additional CSS for admin panel -->
    <link rel="stylesheet" href="../assets/css/admin.css"> 
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="../index.php" class="navbar-brand">PrintHub Egypt Admin</a>
                <ul class="navbar-nav">
                    <li class="nav-item"><a href="dashboard.php" class="nav-link">Dashboard</a></li>
                    <li class="nav-item"><a href="vendors.php" class="nav-link active">Vendors</a></li>
                    <li class="nav-item"><a href="orders.php" class="nav-link">Orders</a></li>
                    <li class="nav-item"><a href="products.php" class="nav-link">Products</a></li>
                    <li class="nav-item"><a href="settings.php" class="nav-link">Settings</a></li>
                    <li class="nav-item language-switcher">
                        <a href="?lang=en" class="nav-link <?php echo ($current_lang == 'en') ? 'active' : ''; ?>">EN</a>
                        <a href="?lang=ar" class="nav-link <?php echo ($current_lang == 'ar') ? 'active' : ''; ?>">عربي</a>
                    </li>
                    <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container admin-content">
        <h1>Vendor Management</h1>
        
        <!-- Vendor Listing Section -->
        <section id="vendor-list">
            <h2>All Vendors</h2>
            <div class="filter-search-pagination">
                <input type="text" id="vendor-search" placeholder="Search vendors...">
                <select id="vendor-filter-status">
                    <option value="all">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                    <option value="suspended">Suspended</option>
                </select>
                <button id="add-vendor-btn">Add New Vendor</button>
            </div>
            <div class="table-responsive">
                <table class="vendor-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Company Name</th>
                            <th>Contact Person</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Vendor data will be loaded here via AJAX -->
                        <tr>
                            <td colspan="6" class="text-center">Loading vendors...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="pagination">
                <!-- Pagination controls will be loaded here -->
            </div>
        </section>

        <!-- Vendor Details/Edit Form Section (initially hidden) -->
        <section id="vendor-details-form" style="display:none;">
            <h2>Vendor Details</h2>
            <form id="vendor-form">
                <input type="hidden" id="vendor-id" name="vendor_id">
                <!-- <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>"> -->
                <div class="form-group">
                    <label for="company-name">Company Name:</label>
                    <input type="text" id="company-name" name="company_name" required>
                </div>
                <div class="form-group">
                    <label for="contact-person">Contact Person:</label>
                    <input type="text" id="contact-person" name="contact_person" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="phone-number">Phone Number:</label>
                    <input type="text" id="phone-number" name="phone_number">
                </div>
                <div class="form-group">
                    <label for="address">Address:</label>
                    <textarea id="address" name="address"></textarea>
                </div>
                <div class="form-group">
                    <label for="city">City:</label>
                    <input type="text" id="city" name="city">
                </div>
                <div class="form-group">
                    <label for="country">Country:</label>
                    <input type="text" id="country" name="country">
                </div>
                <div class="form-group">
                    <label for="website">Website:</label>
                    <input type="url" id="website" name="website">
                </div>
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea id="description" name="description"></textarea>
                </div>
                <div class="form-group">
                    <label for="status">Status:</label>
                    <select id="status" name="status">
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Save Vendor</button>
                <button type="button" class="btn btn-secondary" id="cancel-edit-btn">Cancel</button>
            </form>
        </section>

    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 PrintHub Egypt. All rights reserved.</p>
        </div>
    </footer>

    <!-- Consistent JavaScript from existing system -->
    <script src="../assets/js/jquery.min.js"></script> <!-- Assuming jQuery is used -->
    <script src="../assets/js/main.js"></script>
    <!-- Additional JavaScript for admin panel -->
    <script src="../assets/js/admin-vendors.js"></script>
</body>
</html>