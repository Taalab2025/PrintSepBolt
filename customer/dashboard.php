<?php
// 1. Configuration and Session Management
// Adjust paths as necessary based on the actual file structure of PrintHub Egypt
require_once __DIR__ . "/../config/database.php"; // Database connection configuration
require_once __DIR__ . "/../auth/auth.php";     // Authentication functions (e.g., isLoggedIn(), getUserData())
require_once __DIR__ . "/../lang/lang.php";     // Language loading and translation functions (e.g., loadLanguage())

// Ensure user is logged in
// Assuming isLoggedIn() function exists in auth.php and returns true if a user session is active
if (!function_exists('isLoggedIn') || !isLoggedIn()) {
    // Redirect to login page if not logged in
    header('Location: ' . (__DIR__ . '/../auth/login.php')); // Adjust path as necessary
    exit();
}

// Load language specific strings
// Assuming loadLanguage() function exists in lang.php and returns an array of translated strings
$lang = [];
if (function_exists('loadLanguage')) {
    $lang = loadLanguage();
} else {
    // Fallback for language if function doesn't exist (e.g., for testing)
    $lang = [
        'direction' => 'ltr',
        'dashboard_title' => 'Customer Dashboard',
        'account_overview' => 'Account Overview',
        'name' => 'Name',
        'email' => 'Email',
        'total_orders' => 'Total Orders',
        'last_login' => 'Last Login',
        'edit_profile' => 'Edit Profile',
        'order_history' => 'Order History',
        'order_id' => 'Order ID',
        'order_date' => 'Order Date',
        'total_amount' => 'Total Amount',
        'status' => 'Status',
        'actions' => 'Actions',
        'view_details' => 'View Details',
        'previous' => 'Previous',
        'next' => 'Next',
        'no_orders_found' => 'No orders found.',
        'profile_settings' => 'Profile Settings',
        'update_profile' => 'Update Profile',
        'database_error' => 'A database error occurred. Please try again later.',
        'csrf_error' => 'Invalid CSRF token. Please try again.',
        'update_success' => 'Profile updated successfully!',
        'update_fail' => 'Failed to update profile.',
        'invalid_input' => 'Invalid input provided.',
        'search_orders' => 'Search Orders',
        'filter_status' => 'Filter by Status',
        'all_statuses' => 'All Statuses',
        'pending' => 'Pending',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        'upload_file' => 'Upload File',
        'choose_file' => 'Choose file',
        'upload' => 'Upload',
        'file_upload_success' => 'File uploaded successfully!',
        'file_upload_fail' => 'File upload failed.',
        'file_type_error' => 'Invalid file type.',
        'file_size_error' => 'File too large.',
    ];
}

// Set default direction if not set by language file
$page_direction = isset($lang['direction']) ? $lang['direction'] : 'ltr';

// 2. Page Specific Logic (Data Fetching, Form Handling, etc.)
// Retrieve user ID from session. Assuming 'user_id' is stored upon successful login.
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Initialize variables for dashboard data
$customer_name = '';
$customer_email = '';
$order_history = [];
$account_overview = [
    'total_orders' => 0,
    'last_login' => 'N/A'
];
$pagination_info = [
    'current_page' => 1,
    'total_pages' => 1,
    'items_per_page' => 10
];

// CSRF Token Generation (for forms)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

// Database connection and data fetching
try {
    // Assuming DB_HOST, DB_NAME, DB_USER, DB_PASS are defined in database.php
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Fetch customer details
    if ($user_id) {
        $stmt = $pdo->prepare("SELECT name, email, last_login FROM users WHERE id = :user_id");
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $user_data = $stmt->fetch();
        if ($user_data) {
            $customer_name = htmlspecialchars($user_data['name']);
            $customer_email = htmlspecialchars($user_data['email']);
            $account_overview['last_login'] = $user_data['last_login'] ? date('Y-m-d H:i:s', strtotime($user_data['last_login'])) : 'N/A';
        }
    }

    // Order History Filtering, Searching, and Pagination
    $search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
    $filter_status = isset($_GET['status']) ? $_GET['status'] : 'all';
    $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $items_per_page = 10; // Can be configured

    $sql_conditions = ['user_id = :user_id'];
    $sql_params = [':user_id' => $user_id];

    if (!empty($search_query)) {
        $sql_conditions[] = '(order_id LIKE :search_query OR status LIKE :search_query)';
        $sql_params[':search_query'] = '%' . $search_query . '%';
    }

    if ($filter_status !== 'all') {
        $sql_conditions[] = 'status = :status';
        $sql_params[':status'] = $filter_status;
    }

    $where_clause = 'WHERE ' . implode(' AND ', $sql_conditions);

    // Count total orders for pagination
    $count_stmt = $pdo->prepare("SELECT COUNT(*) FROM orders " . $where_clause);
    $count_stmt->execute($sql_params);
    $total_items = $count_stmt->fetchColumn();
    $total_pages = ceil($total_items / $items_per_page);
    $offset = ($current_page - 1) * $items_per_page;

    $pagination_info = [
        'current_page' => $current_page,
        'total_pages' => $total_pages,
        'items_per_page' => $items_per_page,
        'total_items' => $total_items
    ];

    // Fetch order history
    $sql = "SELECT order_id, order_date, total_amount, status FROM orders " .
           $where_clause . " ORDER BY order_date DESC LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    if (!empty($search_query)) {
        $stmt->bindParam(':search_query', $sql_params[':search_query'], PDO::PARAM_STR);
    }
    if ($filter_status !== 'all') {
        $stmt->bindParam(':status', $sql_params[':status'], PDO::PARAM_STR);
    }
    $stmt->bindParam(':limit', $items_per_page, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $order_history = $stmt->fetchAll();

    // Fetch total orders for account overview
    $total_orders_stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = :user_id");
    $total_orders_stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $total_orders_stmt->execute();
    $account_overview['total_orders'] = $total_orders_stmt->fetchColumn();

} catch (PDOException $e) {
    // Log error for debugging purposes (e.g., to a file or a monitoring system)
    error_log("Database Error in customer/dashboard.php: " . $e->getMessage());
    // Display a user-friendly error message
    die($lang['database_error']);
}

// Handle form submissions (e.g., update profile, file upload)
$message = ''; // For displaying success/error messages

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $csrf_token) {
        die($lang['csrf_error']);
    }

    // Handle Profile Update
    if (isset($_POST['action']) && $_POST['action'] === 'update_profile') {
        $new_name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
        $new_email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);

        // Basic validation
        if (empty($new_name) || empty($new_email) || !filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
            $message = '<div class="alert alert-danger">' . $lang['update_fail'] . ' ' . $lang['invalid_input'] . '</div>';
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE users SET name = :name, email = :email WHERE id = :user_id");
                $stmt->bindParam(':name', $new_name, PDO::PARAM_STR);
                $stmt->bindParam(':email', $new_email, PDO::PARAM_STR);
                $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
                if ($stmt->execute()) {
                    $message = '<div class="alert alert-success">' . $lang['update_success'] . '</div>';
                    // Update displayed name/email immediately
                    $customer_name = htmlspecialchars($new_name);
                    $customer_email = htmlspecialchars($new_email);
                } else {
                    $message = '<div class="alert alert-danger">' . $lang['update_fail'] . '</div>';
                }
            } catch (PDOException $e) {
                error_log("Profile Update Error: " . $e->getMessage());
                $message = '<div class="alert alert-danger">' . $lang['database_error'] . '</div>';
            }
        }
    }

    // Handle File Upload
    if (isset($_POST['action']) && $_POST['action'] === 'upload_file' && isset($_FILES['user_file'])) {
        $target_dir = __DIR__ . "/../uploads/user_" . $user_id . "/"; // Dedicated folder for each user
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true); // Create directory if it doesn't exist
        }

        $original_filename = basename($_FILES['user_file']['name']);
        $file_extension = strtolower(pathinfo($original_filename, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx']; // Define allowed file types
        $max_file_size = 5 * 1024 * 1024; // 5 MB

        // Generate a unique filename to prevent overwrites and security issues
        $new_filename = uniqid('upload_', true) . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;

        // Validate file type and size
        if (!in_array($file_extension, $allowed_types)) {
            $message = '<div class="alert alert-danger">' . $lang['file_type_error'] . '</div>';
        } elseif ($_FILES['user_file']['size'] > $max_file_size) {
            $message = '<div class="alert alert-danger">' . $lang['file_size_error'] . '</div>';
        } elseif (move_uploaded_file($_FILES['user_file']['tmp_name'], $target_file)) {
            // File uploaded successfully, now record in database (optional)
            // Example: INSERT INTO user_files (user_id, filename, path, uploaded_at) VALUES (:user_id, :filename, :path, NOW())
            $message = '<div class="alert alert-success">' . $lang['file_upload_success'] . '</div>';
        } else {
            $message = '<div class="alert alert-danger">' . $lang['file_upload_fail'] . '</div>';
        }
    }
}

// 3. HTML Structure (Includes Header, Navigation, Content, Footer)
// Adjust paths as necessary for header and footer files
require_once __DIR__ . "/../includes/header.php"; // Assumed to contain common HTML head, navigation, and opening body/main tags
?>

<main class="container customer-dashboard <?php echo $page_direction === 'rtl' ? 'rtl' : ''; ?>">
    <h1 class="mb-4 text-center"><?php echo $lang['dashboard_title']; ?></h1>

    <?php if (!empty($message)): ?>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <?php echo $message; // Display success/error messages ?>
            </div>
        </div>
    <?php endif; ?>

    <section class="account-overview card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="card-title"><?php echo $lang['account_overview']; ?></h2>
            <p><strong><?php echo $lang['name']; ?>:</strong> <?php echo $customer_name; ?></p>
            <p><strong><?php echo $lang['email']; ?>:</strong> <?php echo $customer_email; ?></p>
            <p><strong><?php echo $lang['total_orders']; ?>:</strong> <?php echo $account_overview['total_orders']; ?></p>
            <p><strong><?php echo $lang['last_login']; ?>:</strong> <?php echo $account_overview['last_login']; ?></p>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#profileEditModal">
                <?php echo $lang['edit_profile']; ?>
            </button>
        </div>
    </section>

    <section class="order-history card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="card-title mb-3"><?php echo $lang['order_history']; ?></h2>

            <!-- Search and Filter Form -->
            <form class="row g-3 align-items-center mb-4" method="GET" action="customer/dashboard.php">
                <div class="col-md-6">
                    <label for="search_orders" class="visually-hidden"><?php echo $lang['search_orders']; ?></label>
                    <input type="text" class="form-control" id="search_orders" name="search" placeholder="<?php echo $lang['search_orders']; ?>..." value="<?php echo htmlspecialchars($search_query); ?>">
                </div>
                <div class="col-md-4">
                    <label for="filter_status" class="visually-hidden"><?php echo $lang['filter_status']; ?></label>
                    <select class="form-select" id="filter_status" name="status">
                        <option value="all" <?php echo $filter_status === 'all' ? 'selected' : ''; ?>><?php echo $lang['all_statuses']; ?></option>
                        <option value="pending" <?php echo $filter_status === 'pending' ? 'selected' : ''; ?>><?php echo $lang['pending']; ?></option>
                        <option value="completed" <?php echo $filter_status === 'completed' ? 'selected' : ''; ?>><?php echo $lang['completed']; ?></option>
                        <option value="cancelled" <?php echo $filter_status === 'cancelled' ? 'selected' : ''; ?>><?php echo $lang['cancelled']; ?></option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success w-100"><?php echo $lang['search_orders']; ?></button>
                </div>
            </form>

            <?php if (!empty($order_history)): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th><?php echo $lang['order_id']; ?></th>
                                <th><?php echo $lang['order_date']; ?></th>
                                <th><?php echo $lang['total_amount']; ?></th>
                                <th><?php echo $lang['status']; ?></th>
                                <th><?php echo $lang['actions']; ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order_history as $order): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                                    <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                                    <td><?php echo htmlspecialchars(number_format($order['total_amount'], 2)); ?> EGP</td>
                                    <td><span class="badge bg-<?php
                                        switch ($order['status']) {
                                            case 'pending': echo 'warning'; break;
                                            case 'completed': echo 'success'; break;
                                            case 'cancelled': echo 'danger'; break;
                                            default: echo 'info'; break;
                                        }
                                    ?>"><?php echo htmlspecialchars($lang[strtolower($order['status'])]); ?></span></td>
                                    <td><a href="order_details.php?id=<?php echo $order['order_id']; ?>" class="btn btn-sm btn-info"><?php echo $lang['view_details']; ?></a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <?php if ($pagination_info['current_page'] > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $pagination_info['current_page'] - 1; ?>&search=<?php echo htmlspecialchars($search_query); ?>&status=<?php echo htmlspecialchars($filter_status); ?>" aria-label="<?php echo $lang['previous']; ?>">
                                    <span aria-hidden="true">&laquo;</span>
                                    <span class="visually-hidden"><?php echo $lang['previous']; ?></span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $pagination_info['total_pages']; $i++): ?>
                            <li class="page-item <?php echo ($i === $pagination_info['current_page']) ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($search_query); ?>&status=<?php echo htmlspecialchars($filter_status); ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($pagination_info['current_page'] < $pagination_info['total_pages']): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $pagination_info['current_page'] + 1; ?>&search=<?php echo htmlspecialchars($search_query); ?>&status=<?php echo htmlspecialchars($filter_status); ?>" aria-label="<?php echo $lang['next']; ?>">
                                    <span aria-hidden="true">&raquo;</span>
                                    <span class="visually-hidden"><?php echo $lang['next']; ?></span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php else: ?>
                <p class="text-center"><?php echo $lang['no_orders_found']; ?></p>
            <?php endif; ?>
        </div>
    </section>

    <!-- File Upload Section -->
    <section class="file-upload card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="card-title mb-3"><?php echo $lang['upload_file']; ?></h2>
            <form action="customer/dashboard.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="hidden" name="action" value="upload_file">
                <div class="mb-3">
                    <label for="user_file" class="form-label"><?php echo $lang['choose_file']; ?></label>
                    <input class="form-control" type="file" id="user_file" name="user_file">
                </div>
                <button type="submit" class="btn btn-primary"><?php echo $lang['upload']; ?></button>
            </form>
        </div>
    </section>

</main>

<!-- Profile Edit Modal -->
<div class="modal fade" id="profileEditModal" tabindex="-1" aria-labelledby="profileEditModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="profileEditModalLabel"><?php echo $lang['edit_profile']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="profileEditForm" action="customer/dashboard.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="action" value="update_profile">
                    <div class="mb-3">
                        <label for="modalName" class="form-label"><?php echo $lang['name']; ?></label>
                        <input type="text" class="form-control" id="modalName" name="name" value="<?php echo $customer_name; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="modalEmail" class="form-label"><?php echo $lang['email']; ?></label>
                        <input type="email" class="form-control" id="modalEmail" name="email" value="<?php echo $customer_email; ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary"><?php echo $lang['update_profile']; ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
// Include footer with common HTML and JavaScript links
require_once __DIR__ . "/../includes/footer.php"; // Assumed to contain closing body/html tags and JS scripts
?>

<script>
// AJAX for profile update (example - requires jQuery or similar for simplicity)
// This is a client-side example. In a real application, you'd handle the AJAX request
// and response more robustly, likely with a dedicated API endpoint.
/*
$(document).ready(function() {
    $('#profileEditForm').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: 'customer/dashboard.php', // Or a dedicated API endpoint
            data: formData,
            success: function(response) {
                // Assuming response contains a JSON object with success/message
                var res = JSON.parse(response);
                if (res.success) {
                    alert(res.message);
                    $('#profileEditModal').modal('hide');
                    // Optionally update the displayed name/email without full page reload
                    $('#customer_name_display').text(res.new_name);
                    $('#customer_email_display').text(res.new_email);
                } else {
                    alert(res.message);
                }
            },
            error: function() {
                alert('An error occurred during profile update.');
            }
        });
    });
});
*/

// AJAX for order filtering/search (example - can be enhanced)
// This example uses a full page reload for simplicity, but could be AJAXified
// by fetching only the table content and replacing it.
/*
$(document).ready(function() {
    $('#filter_status, #search_orders').on('change keyup', function() {
        // This would trigger an AJAX call to fetch filtered orders
        // For now, it's part of the GET form submission
    });
});
*/
</script>
