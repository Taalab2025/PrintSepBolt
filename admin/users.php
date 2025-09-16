<?php
// Start session and include necessary files
session_start();
require_once '../config/db_config.php'; // Assuming database configuration is here
require_once '../includes/functions.php'; // Assuming common functions are here

// Check if user is authenticated and has admin privileges
// This is a placeholder, actual authentication logic should be more robust
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php'); // Redirect to login page if not authenticated or not admin
    exit();
}

// Handle language switching
if (isset($_GET['lang'])) {
    switch_language($_GET['lang']);
}

// Database connection (using PDO as required)
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Initialize variables for user management
$users = [];
$search_query = $_GET['search'] ?? '';
$filter_type = $_GET['filter'] ?? 'all';
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$total_records = 0;
$total_pages = 1;
$error_message = '';
$success_message = '';

// Handle Add User form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    if (!validate_csrf_token($_POST['csrf_token'])) {
        $error_message = ($_SESSION['lang'] ?? 'en') == 'ar' ? 'خطأ في رمز CSRF.' : 'CSRF token mismatch.';
    } else {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $role = trim($_POST['role']);

        // Input validation
        if (empty($username) || empty($email) || empty($password) || empty($role)) {
            $error_message = ($_SESSION['lang'] ?? 'en') == 'ar' ? 'جميع الحقول مطلوبة.' : 'All fields are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = ($_SESSION['lang'] ?? 'en') == 'ar' ? 'صيغة البريد الإلكتروني غير صالحة.' : 'Invalid email format.';
        } elseif (!in_array($role, ['customer', 'vendor', 'admin'])) {
            $error_message = ($_SESSION['lang'] ?? 'en') == 'ar' ? 'دور غير صالح.' : 'Invalid role.';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            try {
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, :role)");
                $stmt->bindParam(':username', $username);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':password', $hashed_password);
                $stmt->bindParam(':role', $role);

                if ($stmt->execute()) {
                    $success_message = ($_SESSION['lang'] ?? 'en') == 'ar' ? 'تمت إضافة المستخدم بنجاح.' : 'User added successfully.';
                } else {
                    $error_message = ($_SESSION['lang'] ?? 'en') == 'ar' ? 'فشل إضافة المستخدم.' : 'Failed to add user.';
                }
            } catch (PDOException $e) {
                $error_message = "Database error: " . $e->getMessage();
            }
        }
    }
}

// Build SQL query for fetching users with search and filter
$sql = "SELECT * FROM users WHERE 1=1";
$count_sql = "SELECT COUNT(*) FROM users WHERE 1=1";
$params = [];

if (!empty($search_query)) {
    $sql .= " AND (username LIKE :search_query OR email LIKE :search_query)";
    $count_sql .= " AND (username LIKE :search_query OR email LIKE :search_query)";
    $params[':search_query'] = '%' . $search_query . '%';
}

if ($filter_type !== 'all') {
    $sql .= " AND role = :filter_type";
    $count_sql .= " AND role = :filter_type";
    $params[':filter_type'] = $filter_type;
}

// Get total records for pagination
$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($params);
$total_records = $count_stmt->fetchColumn();
$total_pages = ceil($total_records / $records_per_page);

// Add LIMIT and OFFSET for pagination
$offset = ($current_page - 1) * $records_per_page;
$sql .= " LIMIT :limit OFFSET :offset";
$params[':limit'] = $records_per_page;
$params[':offset'] = $offset;

// Fetch users from database
$stmt = $pdo->prepare($sql);
foreach ($params as $key => &$val) {
    $stmt->bindParam($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../includes/header.php'; // Assuming header with navigation and design
?>

<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang'] ?? 'en'; ?>" dir="<?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - PrintHub Egypt Admin</title>
    <!-- Include existing CSS files -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/admin.css"> <!-- Admin specific CSS -->
    <!-- Add any other shared CSS files here -->
</head>
<body>
    <div class="wrapper">
        <?php // The header.php file should contain the navigation, header, and language switcher ?>

        <main class="container">
            <h1><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'إدارة المستخدمين' : 'User Management'; ?></h1>

            <?php if (!empty($error_message)): ?>
                <div class="message error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            <?php if (!empty($success_message)): ?>
                <div class="message success"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <section class="user-controls">
                <h2><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'إضافة مستخدم جديد' : 'Add New User'; ?></h2>
                <form action="" method="POST" class="add-user-form">
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

                    <div class="form-group">
                        <label for="username"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'اسم المستخدم' : 'Username'; ?>:</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="email"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'البريد الإلكتروني' : 'Email'; ?>:</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="password"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'كلمة المرور' : 'Password'; ?>:</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="role"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'الدور' : 'Role'; ?>:</label>
                        <select id="role" name="role">
                            <option value="customer"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'عميل' : 'Customer'; ?></option>
                            <option value="vendor"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'بائع' : 'Vendor'; ?></option>
                            <option value="admin"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'مسؤول' : 'Admin'; ?></option>
                        </select>
                    </div>
                    <button type="submit" name="add_user"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'إضافة مستخدم' : 'Add User'; ?></button>
                </form>
            </section>

            <section class="user-list">
                <h2><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'قائمة المستخدمين' : 'User List'; ?></h2>
                <div class="search-filter-controls">
                    <form action="" method="GET" class="search-form">
                        <input type="text" name="search" placeholder="<?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'بحث عن مستخدم...' : 'Search users...'; ?>" value="<?php echo htmlspecialchars($search_query); ?>">
                        <select name="filter">
                            <option value="all" <?php echo ($filter_type == 'all') ? 'selected' : ''; ?>><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'الكل' : 'All'; ?></option>
                            <option value="customer" <?php echo ($filter_type == 'customer') ? 'selected' : ''; ?>><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'العملاء' : 'Customers'; ?></option>
                            <option value="vendor" <?php echo ($filter_type == 'vendor') ? 'selected' : ''; ?>><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'البائعون' : 'Vendors'; ?></option>
                            <option value="admin" <?php echo ($filter_type == 'admin') ? 'selected' : ''; ?>><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'المسؤولون' : 'Admins'; ?></option>
                        </select>
                        <button type="submit"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'بحث' : 'Search'; ?></button>
                    </form>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'اسم المستخدم' : 'Username'; ?></th>
                            <th><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'البريد الإلكتروني' : 'Email'; ?></th>
                            <th><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'الدور' : 'Role'; ?></th>
                            <th><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'الإجراءات' : 'Actions'; ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($users)): ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['id']); ?></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo htmlspecialchars($user['role']); ?></td>
                                    <td>
                                        <button class="edit-user" data-id="<?php echo $user['id']; ?>" data-username="<?php echo htmlspecialchars($user['username']); ?>" data-email="<?php echo htmlspecialchars($user['email']); ?>" data-role="<?php echo htmlspecialchars($user['role']); ?>"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'تعديل' : 'Edit'; ?></button>
                                        <button class="delete-user" data-id="<?php echo $user['id']; ?>"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'حذف' : 'Delete'; ?></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'لا يوجد مستخدمون' : 'No users found.'; ?></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <div class="pagination">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search_query); ?>&filter=<?php echo urlencode($filter_type); ?>" class="<?php echo ($i == $current_page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>
                </div>
            </section>
        </main>

        <?php require_once '../includes/footer.php'; // Assuming footer is here ?>
    </div>

    <!-- Edit User Modal -->
    <div id="editUserModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h2><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'تعديل المستخدم' : 'Edit User'; ?></h2>
            <form id="edit-user-form">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <input type="hidden" name="user_id" id="edit-user-id">
                <div class="form-group">
                    <label for="edit-username"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'اسم المستخدم' : 'Username'; ?>:</label>
                    <input type="text" id="edit-username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="edit-email"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'البريد الإلكتروني' : 'Email'; ?>:</label>
                    <input type="email" id="edit-email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="edit-role"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'الدور' : 'Role'; ?>:</label>
                    <select id="edit-role" name="role">
                        <option value="customer"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'عميل' : 'Customer'; ?></option>
                        <option value="vendor"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'بائع' : 'Vendor'; ?></option>
                        <option value="admin"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'مسؤول' : 'Admin'; ?></option>
                    </select>
                </div>
                <button type="submit"><?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'حفظ التغييرات' : 'Save Changes'; ?></button>
            </form>
        </div>
    </div>

    <!-- Include existing JavaScript files -->
    <script src="../assets/js/jquery.min.js"></script> <!-- Assuming jQuery is used -->
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/admin.js"></script> <!-- Admin specific JavaScript for AJAX -->
    <!-- Add any other shared JS files here -->
    <script>
        $(document).ready(function() {
            // Delete user via AJAX
            $(document).on('click', '.delete-user', function() {
                if (confirm('<?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'هل أنت متأكد أنك تريد حذف هذا المستخدم؟' : 'Are you sure you want to delete this user?'; ?>')) {
                    var userId = $(this).data('id');
                    $.ajax({
                        url: 'ajax_handler.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            action: 'delete_user',
                            user_id: userId,
                            csrf_token: $('input[name="csrf_token"]').val()
                        },
                        success: function(response) {
                            if (response.success) {
                                alert(response.message);
                                location.reload(); // Reload page to reflect changes
                            } else {
                                alert('<?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'خطأ: ' : 'Error: '; ?>' + response.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            alert('<?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'خطأ في الاتصال: ' : 'Connection Error: '; ?>' + xhr.responseText);
                        }
                    });
                }
            });

            // Edit user functionality (open modal)
            $(document).on('click', '.edit-user', function() {
                var userId = $(this).data('id');
                var username = $(this).data('username');
                var email = $(this).data('email');
                var role = $(this).data('role');

                $('#edit-user-id').val(userId);
                $('#edit-username').val(username);
                $('#edit-email').val(email);
                $('#edit-role').val(role);
                $('#editUserModal').css('display', 'block');
            });

            // Close modal
            $('.close-button').on('click', function() {
                $('#editUserModal').css('display', 'none');
            });

            $(window).on('click', function(event) {
                if ($(event.target).is('#editUserModal')) {
                    $('#editUserModal').css('display', 'none');
                }
            });

            // Submit Edit User form via AJAX
            $('#edit-user-form').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: 'ajax_handler.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'edit_user',
                        user_id: $('#edit-user-id').val(),
                        username: $('#edit-username').val(),
                        email: $('#edit-email').val(),
                        role: $('#edit-role').val(),
                        csrf_token: $('input[name="csrf_token"]').val()
                    },
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            location.reload(); // Reload page to reflect changes
                        } else {
                            alert('<?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'خطأ: ' : 'Error: '; ?>' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('<?php echo ($_SESSION['lang'] ?? 'en') == 'ar' ? 'خطأ في الاتصال: ' : 'Connection Error: '; ?>' + xhr.responseText);
                    }
                });
            });
        });
    </script>
</body>
</html>
