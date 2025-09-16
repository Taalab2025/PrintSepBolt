<?php

// Start session and include necessary files
session_start();
require_once __DIR__ . 
'/../config/database.php'; // Database connection
require_once __DIR__ . '/../includes/functions.php'; // Common functions
require_once __DIR__ . '/../includes/auth.php'; // Authentication and authorization

// Ensure user is logged in and has admin privileges
if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php'); // Redirect to login page if not authorized
}

// Initialize variables
$vendors = [];
$errors = [];
$success_message = '';

// Handle AJAX requests for vendor approval/rejection
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    header('Content-Type: application/json');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
        $action = $_POST['action'];
        $vendor_id = filter_input(INPUT_POST, 'vendor_id', FILTER_SANITIZE_NUMBER_INT);

        if (!isValidCSRFToken($_POST['csrf_token'])) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid CSRF token.']);
            exit();
        }

        switch ($action) {
            case 'approve':
                if (approveVendor($vendor_id)) {
                    echo json_encode(['status' => 'success', 'message' => 'Vendor approved successfully.']);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Failed to approve vendor.']);
                }
                break;
            case 'reject':
                if (rejectVendor($vendor_id)) {
                    echo json_encode(['status' => 'success', 'message' => 'Vendor rejected successfully.']);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Failed to reject vendor.']);
                }
                break;
            case 'delete':
                if (deleteVendor($vendor_id)) {
                    echo json_encode(['status' => 'success', 'message' => 'Vendor deleted successfully.']);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Failed to delete vendor.']);
                }
                break;
            case 'suspend':
                if (suspendVendor($vendor_id)) {
                    echo json_encode(['status' => 'success', 'message' => 'Vendor suspended successfully.']);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Failed to suspend vendor.']);
                }
                break;
            default:
                echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
                break;
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
    }
    exit();
}

// Generate CSRF token for form submissions
$csrf_token = generateCSRFToken();

// Fetch vendors from the database
try {
    $stmt = $pdo->prepare("SELECT * FROM vendors ORDER BY created_at DESC");
    $stmt->execute();
    $vendors = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Database error fetching vendors: " . $e->getMessage());
    $errors[] = "Error fetching vendor data. Please try again later.";
}

// Helper functions (conceptual - these would be in includes/functions.php or a dedicated VendorManager class)
function approveVendor($vendor_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE vendors SET status = 'approved' WHERE id = ?");
        return $stmt->execute([$vendor_id]);
    } catch (PDOException $e) {
        error_log("Error approving vendor: " . $e->getMessage());
        return false;
    }
}

function rejectVendor($vendor_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE vendors SET status = 'rejected' WHERE id = ?");
        return $stmt->execute([$vendor_id]);
    } catch (PDOException $e) {
        error_log("Error rejecting vendor: " . $e->getMessage());
        return false;
    }
}

function deleteVendor($vendor_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("DELETE FROM vendors WHERE id = ?");
        return $stmt->execute([$vendor_id]);
    } catch (PDOException $e) {
        error_log("Error deleting vendor: " . $e->getMessage());
        return false;
    }
}

function suspendVendor($vendor_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE vendors SET status = 'suspended' WHERE id = ?");
        return $stmt->execute([$vendor_id]);
    } catch (PDOException $e) {
        error_log("Error suspending vendor: " . $e->getMessage());
        return false;
    }
}

function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function isValidCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    // This would typically check a 'role' column in the users table
    // For conceptual purposes, assume user_id 1 is admin
    return isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'admin';
}

?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Vendors - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* General Body Styling */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }

        /* Main Container */
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        /* Header & Navigation (Conceptual - assuming main.css handles this) */
        header {
            background-color: #007bff; /* Blue from scheme */
            color: #fff;
            padding: 15px 0;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            margin: 0;
            font-size: 2em;
        }

        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
        }

        nav ul li a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            transition: background-color 0.3s ease;
        }

        nav ul li a:hover {
            background-color: #0056b3;
            border-radius: 4px;
        }

        /* Section Titles */
        h2 {
            color: #007bff;
            border-bottom: 2px solid #28a745; /* Green from scheme */
            padding-bottom: 10px;
            margin-top: 30px;
            margin-bottom: 20px;
            font-size: 1.8em;
        }

        /* Dashboard Widgets */
        .dashboard-widgets {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .widget {
            background-color: #e9f7ef; /* Light green */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .widget:hover {
            transform: translateY(-5px);
        }

        .widget h3 {
            color: #28a745;
            margin-top: 0;
            font-size: 1.2em;
        }

        .widget p {
            font-size: 2.5em;
            font-weight: bold;
            color: #007bff;
            margin: 10px 0;
        }

        /* Data Table Styling */
        .data-table-container {
            overflow-x: auto;
            margin-top: 20px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            overflow: hidden;
        }

        .data-table th,
        .data-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .data-table th {
            background-color: #007bff;
            color: #fff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.9em;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8f8f8;
        }

        .data-table tbody tr:hover {
            background-color: #eef;
        }

        .data-table .status-pending {
            color: #ffc107;
            font-weight: bold;
        }

        .data-table .status-approved {
            color: #28a745;
            font-weight: bold;
        }

        .data-table .status-rejected {
            color: #dc3545;
            font-weight: bold;
        }

        .data-table .status-suspended {
            color: #6c757d;
            font-weight: bold;
        }

        /* Action Buttons */
        .action-btn {
            background-color: #28a745; /* Green */
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9em;
            margin-right: 5px;
            transition: background-color 0.3s ease;
        }

        .action-btn.approve {
            background-color: #28a745;
        }

        .action-btn.approve:hover {
            background-color: #218838;
        }

        .action-btn.reject {
            background-color: #dc3545;
        }

        .action-btn.reject:hover {
            background-color: #c82333;
        }

        .action-btn.edit {
            background-color: #007bff;
        }

        .action-btn.edit:hover {
            background-color: #0056b3;
        }

        .action-btn.delete {
            background-color: #6c757d;
        }

        .action-btn.delete:hover {
            background-color: #5a6268;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 1em;
        }

        .form-group input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s ease;
        }

        .form-group input[type="submit"]:hover {
            background-color: #0056b3;
        }

        /* Alerts */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Footer (Conceptual - assuming main.css handles this) */
        footer {
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            background-color: #333;
            color: #fff;
            box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1);
        }

        /* RTL Support */
        html[dir="rtl"] body {
            direction: rtl;
            text-align: right;
        }

        html[dir="rtl"] .data-table th,
        html[dir="rtl"] .data-table td {
            text-align: right;
        }

        html[dir="rtl"] .action-btn {
            margin-left: 5px;
            margin-right: 0;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-widgets {
                grid-template-columns: 1fr;
            }

            .data-table th,
            .data-table td {
                padding: 8px 10px;
                font-size: 0.8em;
            }

            .action-btn {
                padding: 6px 10px;
                font-size: 0.8em;
            }
        }

        @media (max-width: 480px) {
            .container {
                margin: 10px;
                padding: 15px;
            }

            header h1 {
                font-size: 1.5em;
            }

            nav ul {
                flex-direction: column;
            }

            nav ul li a {
                padding: 8px 10px;
                text-align: center;
            }
        }
    </style>
</head>
<body class="en">
    <?php
    // Include header and navigation
    include __DIR__ . '/../includes/header.php';
    include __DIR__ . '/../includes/admin_nav.php';
    ?>

    <div class="container">
        <h2>Vendor Management</h2>

        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="dashboard-widgets">
            <div class="widget">
                <h3>Total Vendors</h3>
                <p><?php echo count($vendors); ?></p>
            </div>
            <div class="widget">
                <h3>Pending Approvals</h3>
                <p><?php echo count(array_filter($vendors, fn($v) => $v['status'] === 'pending')); ?></p>
            </div>
            <div class="widget">
                <h3>Approved Vendors</h3>
                <p><?php echo count(array_filter($vendors, fn($v) => $v['status'] === 'approved')); ?></p>
            </div>
            <div class="widget">
                <h3>Suspended Vendors</h3>
                <p><?php echo count(array_filter($vendors, fn($v) => $v['status'] === 'suspended')); ?></p>
            </div>
        </div>

        <div class="data-table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Joined Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($vendors)): ?>
                        <tr>
                            <td colspan="6">No vendors found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($vendors as $vendor): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($vendor['id']); ?></td>
                                <td><?php echo htmlspecialchars($vendor['name']); ?></td>
                                <td><?php echo htmlspecialchars($vendor['email']); ?></td>
                                <td><span class="status-<?php echo htmlspecialchars($vendor['status']); ?>"><?php echo htmlspecialchars(ucfirst($vendor['status'])); ?></span></td>
                                <td><?php echo htmlspecialchars($vendor['created_at']); ?></td>
                                <td>
                                    <?php if ($vendor['status'] === 'pending'): ?>
                                        <button class="action-btn approve" data-id="<?php echo $vendor['id']; ?>">Approve</button>
                                        <button class="action-btn reject" data-id="<?php echo $vendor['id']; ?>">Reject</button>
                                    <?php elseif ($vendor['status'] === 'approved'): ?>
                                        <button class="action-btn suspend" data-id="<?php echo $vendor['id']; ?>">Suspend</button>
                                    <?php elseif ($vendor['status'] === 'suspended'): ?>
                                        <button class="action-btn approve" data-id="<?php echo $vendor['id']; ?>">Activate</button>
                                    <?php endif; ?>
                                    <button class="action-btn edit" data-id="<?php echo $vendor['id']; ?>">Edit</button>
                                    <button class="action-btn delete" data-id="<?php echo $vendor['id']; ?>">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php
    // Include footer
    include __DIR__ . '/../includes/footer.php';
    ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Language toggle (conceptual)
            const htmlElement = document.querySelector('html');
            const bodyElement = document.querySelector('body');
            // For demonstration, let's assume a language toggle button exists somewhere
            // For now, we'll manually set it or derive from a global setting
            const currentLang = 'en'; // Or 'ar'

            if (currentLang === 'ar') {
                htmlElement.setAttribute('dir', 'rtl');
                bodyElement.classList.remove('en');
                bodyElement.classList.add('ar');
            } else {
                htmlElement.setAttribute('dir', 'ltr');
                bodyElement.classList.remove('ar');
                bodyElement.classList.add('en');
            }

            // AJAX functionality for vendor actions
            document.querySelectorAll('.action-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const vendorId = this.dataset.id;
                    let action = '';

                    if (this.classList.contains('approve')) {
                        action = 'approve';
                    } else if (this.classList.contains('reject')) {
                        action = 'reject';
                    } else if (this.classList.contains('delete')) {
                        action = 'delete';
                    } else if (this.classList.contains('suspend')) {
                        action = 'suspend';
                    } else if (this.classList.contains('edit')) {
                        alert('Edit functionality for Vendor ID: ' + vendorId + ' (Not implemented in this demo)');
                        return;
                    }

                    if (action && confirm(`Are you sure you want to ${action} vendor ID ${vendorId}?`)) {
                        // Send an AJAX request to the PHP backend
                        fetch(window.location.href, { // Send to the same PHP page
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: `action=${action}&vendor_id=${vendorId}&csrf_token=<?php echo $csrf_token; ?>`
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'success') {
                                alert(data.message);
                                location.reload(); // Reload page to reflect changes
                            } else {
                                alert('Error: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('An error occurred during the operation.');
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>
