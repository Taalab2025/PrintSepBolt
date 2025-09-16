<?php
// Start session for CSRF protection and user authentication
session_start();

// Handle language switching
if (isset($_GET["lang"])) {
    $_SESSION["lang"] = $_GET["lang"];
}

// Set default language if not set
if (!isset($_SESSION["lang"])) {
    $_SESSION["lang"] = "en";
}

// Include database connection (assuming db_connect.php exists in a common 'includes' directory)
// In a real application, this would be more robust.
require_once __DIR__ . '/../includes/db_connect.php';

// Function to sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// CSRF Protection
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 1; // Default to user ID 1 for demonstration
$user_data = [];
$errors = [];
$success_message = '';

// Fetch user data from database
if ($conn) {
    $stmt = $conn->prepare("SELECT id, username, email, full_name, phone, address, role, status FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $user_data = $result->fetch_assoc();
    } else {
        $errors[] = "User not found.";
    }
    $stmt->close();
} else {
    $errors[] = "Database connection failed.";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Token validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors[] = "CSRF token validation failed.";
    } else {
        // Sanitize and validate input
        $email = sanitize_input($_POST['email']);
        $fullname = sanitize_input($_POST['fullname']);
        $phone = sanitize_input($_POST['phone']);
        $address = sanitize_input($_POST['address']);
        $role = sanitize_input($_POST['role']);
        $status = sanitize_input($_POST['status']);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format.";
        }
        // Add more validation rules as needed

        if (empty($errors)) {
            // Update user data in database
            if ($conn) {
                $stmt = $conn->prepare("UPDATE users SET email = ?, full_name = ?, phone = ?, address = ?, role = ?, status = ? WHERE id = ?");
                $stmt->bind_param("ssssssi", $email, $fullname, $phone, $address, $role, $status, $user_id);
                if ($stmt->execute()) {
                    $success_message = "User profile updated successfully!";
                    // Refresh user data after update
                    $user_data['email'] = $email;
                    $user_data['full_name'] = $fullname;
                    $user_data['phone'] = $phone;
                    $user_data['address'] = $address;
                    $user_data['role'] = $role;
                    $user_data['status'] = $status;
                } else {
                    $errors[] = "Error updating user: " . $conn->error;
                }
                $stmt->close();
            } else {
                $errors[] = "Database connection failed.";
            }
        }
    }
}

// Close database connection
if ($conn) {
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang']; ?>" dir="<?php echo ($_SESSION['lang'] == 'ar') ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin User Details - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>PrintHub Admin</h1>
            <nav>
                <ul>
                    <li><a href="#">Dashboard</a></li>
                    <li><a href="#">Users</a></li>
                    <li><a href="#">Orders</a></li>
                    <li><a href="#">Settings</a></li>
                    <li><a href="#">Logout</a></li>
                </ul>
            </nav>
        </header>

        <div class="main-content">
            <aside class="sidebar">
                <h2>Admin Menu</h2>
                <ul>
                    <li><a href="#"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="#"><i class="fas fa-users"></i> Manage Users</a></li>
                    <li><a href="#"><i class="fas fa-shopping-cart"></i> Manage Orders</a></li>
                    <li><a href="#"><i class="fas fa-cogs"></i> System Settings</a></li>
                    <li><a href="#"><i class="fas fa-chart-line"></i> Reports</a></li>
                </ul>
            </aside>

            <main class="content-area">
                <?php if (!empty($errors)): ?>
                    <div class="card" style="background-color: #f8d7da; color: #721c24; border-color: #f5c6cb;">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success_message)): ?>
                    <div class="card" style="background-color: #d4edda; color: #155724; border-color: #c3e6cb;">
                        <p><?php echo $success_message; ?></p>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <h2>User Profile: <?php echo htmlspecialchars($user_data['full_name'] ?? 'N/A'); ?></h2>
                    <form method="POST" action="">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" class="form-control" value="<?php echo htmlspecialchars($user_data['username'] ?? ''); ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="fullname">Full Name</label>
                            <input type="text" id="fullname" name="fullname" class="form-control" value="<?php echo htmlspecialchars($user_data['full_name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control" value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea id="address" name="address" class="form-control"><?php echo htmlspecialchars($user_data['address'] ?? ''); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select id="role" name="role" class="form-control">
                                <option value="admin" <?php echo (isset($user_data['role']) && $user_data['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                                <option value="vendor" <?php echo (isset($user_data['role']) && $user_data['role'] == 'vendor') ? 'selected' : ''; ?>>Vendor</option>
                                <option value="customer" <?php echo (isset($user_data['role']) && $user_data['role'] == 'customer') ? 'selected' : ''; ?>>Customer</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="status">Account Status</label>
                            <select id="status" name="status" class="form-control">
                                <option value="active" <?php echo (isset($user_data['status']) && $user_data['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo (isset($user_data['status']) && $user_data['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                <option value="suspended" <?php echo (isset($user_data['status']) && $user_data['status'] == 'suspended') ? 'selected' : ''; ?>>Suspended</option>
                            </select>
                        </div>
                        <button type="submit" class="btn">Update Profile</button>
                    </form>
                </div>

                <div class="card">
                    <h2>User Order History</h2>
                    <div id="order-history-table">
                        <!-- Data table will be dynamically loaded here via AJAX -->
                        <p>Loading order history...</p>
                    </div>
                </div>

                <div class="card">
                    <h2>User Activity Log</h2>
                    <div id="activity-log-table">
                        <!-- Dashboard widgets/statistics will go here via AJAX -->
                        <p>Loading activity log...</p>
                    </div>
                </div>
            </main>
        </div>

        <footer>
            <p>&copy; 2025 PrintHub Egypt. All rights reserved.</p>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Language Toggle
            const langToggle = document.createElement('button');
            langToggle.textContent = '<?php echo ($_SESSION["lang"] == "ar") ? "EN / AR" : "AR / EN"; ?>';
            langToggle.id = 'lang-toggle';
            langToggle.style.cssText = 'position: fixed; bottom: 20px; right: 20px; padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; z-index: 1000; font-weight: bold;';
            document.body.appendChild(langToggle);

            langToggle.addEventListener('click', function() {
                const currentLang = document.documentElement.lang;
                const newLang = (currentLang === 'ar') ? 'en' : 'ar';
                window.location.href = `?id=<?php echo $user_id; ?>&lang=${newLang}`;
            });

            // AJAX for User Order History
            function loadOrderHistory(userId) {
                fetch(`ajax_handlers/get_user_orders.php?user_id=${userId}`)
                    .then(response => response.text())
                    .then(data => {
                        document.getElementById('order-history-table').innerHTML = data;
                    })
                    .catch(error => {
                        console.error('Error loading order history:', error);
                        document.getElementById('order-history-table').innerHTML = '<p style="color: red;">Failed to load order history.</p>';
                    });
            }

            // AJAX for User Activity Log
            function loadActivityLog(userId) {
                fetch(`ajax_handlers/get_user_activity.php?user_id=${userId}`)
                    .then(response => response.text())
                    .then(data => {
                        document.getElementById('activity-log-table').innerHTML = data;
                    })
                    .catch(error => {
                        console.error('Error loading activity log:', error);
                        document.getElementById('activity-log-table').innerHTML = '<p style="color: red;">Failed to load activity log.</p>';
                    });
            }

            // Load dynamic content on page load
            const currentUserId = <?php echo $user_id; ?>;
            if (currentUserId) {
                loadOrderHistory(currentUserId);
                loadActivityLog(currentUserId);
            }
        });
    </script>
</body>
</html>
