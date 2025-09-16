<?php
// Start session and include necessary files
session_start();
require_once '../config/config.php'; // Database connection and configuration
require_once '../includes/functions.php'; // Common functions
require_once '../includes/auth.php'; // Authentication and authorization

// Check if user is logged in and has admin privileges
if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../public/login.php');
    exit();
}

// Handle user management actions (add, edit, delete)
// This section will be expanded with actual database interactions and form handling

$pageTitle = 'Admin Users Management';
$currentLang = isset($_COOKIE['lang']) ? $_COOKIE['lang'] : 'en';
$direction = ($currentLang == 'ar') ? 'rtl' : 'ltr';

// Fetch users from database (placeholder)
$users = [
    ['id' => 1, 'name' => 'John Doe', 'email' => 'john.doe@example.com', 'role' => 'Admin', 'status' => 'Active'],
    ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane.smith@example.com', 'role' => 'Vendor', 'status' => 'Active'],
    ['id' => 3, 'name' => 'Peter Jones', 'email' => 'peter.jones@example.com', 'role' => 'Customer', 'status' => 'Inactive'],
];

?>
<!DOCTYPE html>
<html lang="<?php echo $currentLang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/admin.css"> <!-- Admin specific styles -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<body class="<?php echo $direction; ?>-layout">
    <header class="main-header">
        <div class="container">
            <div class="logo">
                <a href="#">PrintHub Egypt</a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="admin_dashboard.php">Dashboard</a></li>
                    <li><a href="admin_users.php" class="active">Users</a></li>
                    <li><a href="admin_products.php">Products</a></li>
                    <li><a href="admin_orders.php">Orders</a></li>
                    <li><a href="admin_settings.php">Settings</a></li>
                    <li><a href="../public/logout.php">Logout</a></li>
                </ul>
            </nav>
            <div class="lang-switcher">
                <a href="#" data-lang="en" class="<?php echo ($currentLang == 'en') ? 'active' : ''; ?>">EN</a>
                <a href="#" data-lang="ar" class="<?php echo ($currentLang == 'ar') ? 'active' : ''; ?>">AR</a>
            </div>
        </div>
    </header>

    <main class="admin-content container">
        <h1><?php echo ($currentLang == 'en') ? 'User Management' : 'إدارة المستخدمين'; ?></h1>

        <div class="dashboard-widgets">
            <div class="widget">
                <h3><?php echo ($currentLang == 'en') ? 'Total Users' : 'إجمالي المستخدمين'; ?></h3>
                <p>1500</p>
            </div>
            <div class="widget">
                <h3><?php echo ($currentLang == 'en') ? 'Active Users' : 'المستخدمون النشطون'; ?></h3>
                <p>1200</p>
            </div>
            <div class="widget">
                <h3><?php echo ($currentLang == 'en') ? 'New Users (Last 30 Days)' : 'المستخدمون الجدد (آخر 30 يومًا)'; ?></h3>
                <p>50</p>
            </div>
        </div>

        <section class="user-list-section card">
            <h2><?php echo ($currentLang == 'en') ? 'User Listing' : 'قائمة المستخدمين'; ?></h2>
            <div class="table-controls">
                <input type="text" id="userSearch" placeholder="<?php echo ($currentLang == 'en') ? 'Search users...' : 'البحث عن مستخدمين...'; ?>">
                <select id="userRoleFilter">
                    <option value="all"><?php echo ($currentLang == 'en') ? 'All Roles' : 'جميع الأدوار'; ?></option>
                    <option value="Admin">Admin</option>
                    <option value="Vendor">Vendor</option>
                    <option value="Customer">Customer</option>
                </select>
                <button class="btn btn-primary" id="addUserBtn"><?php echo ($currentLang == 'en') ? 'Add New User' : 'إضافة مستخدم جديد'; ?></button>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th><?php echo ($currentLang == 'en') ? 'Name' : 'الاسم'; ?></th>
                            <th><?php echo ($currentLang == 'en') ? 'Email' : 'البريد الإلكتروني'; ?></th>
                            <th><?php echo ($currentLang == 'en') ? 'Role' : 'الدور'; ?></th>
                            <th><?php echo ($currentLang == 'en') ? 'Status' : 'الحالة'; ?></th>
                            <th><?php echo ($currentLang == 'en') ? 'Actions' : 'الإجراءات'; ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['id']); ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['role']); ?></td>
                                <td><?php echo htmlspecialchars($user['status']); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info edit-user" data-id="<?php echo $user['id']; ?>"><?php echo ($currentLang == 'en') ? 'Edit' : 'تعديل'; ?></button>
                                    <button class="btn btn-sm btn-danger delete-user" data-id="<?php echo $user['id']; ?>"><?php echo ($currentLang == 'en') ? 'Delete' : 'حذف'; ?></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="user-form-section card" style="display: none;">
            <h2><?php echo ($currentLang == 'en') ? 'Add/Edit User' : 'إضافة/تعديل مستخدم'; ?></h2>
            <form id="userForm">
                <input type="hidden" id="userId" name="userId">
                <div class="form-group">
                    <label for="userName"><?php echo ($currentLang == 'en') ? 'Name:' : 'الاسم:'; ?></label>
                    <input type="text" id="userName" name="userName" required>
                </div>
                <div class="form-group">
                    <label for="userEmail"><?php echo ($currentLang == 'en') ? 'Email:' : 'البريد الإلكتروني:'; ?></label>
                    <input type="email" id="userEmail" name="userEmail" required>
                </div>
                <div class="form-group">
                    <label for="userPassword"><?php echo ($currentLang == 'en') ? 'Password:' : 'كلمة المرور:'; ?></label>
                    <input type="password" id="userPassword" name="userPassword">
                    <small><?php echo ($currentLang == 'en') ? 'Leave blank to keep current password' : 'اتركه فارغًا للاحتفاظ بكلمة المرور الحالية'; ?></small>
                </div>
                <div class="form-group">
                    <label for="userRole"><?php echo ($currentLang == 'en') ? 'Role:' : 'الدور:'; ?></label>
                    <select id="userRole" name="userRole" required>
                        <option value="Admin">Admin</option>
                        <option value="Vendor">Vendor</option>
                        <option value="Customer">Customer</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="userStatus"><?php echo ($currentLang == 'en') ? 'Status:' : 'الحالة:'; ?></label>
                    <select id="userStatus" name="userStatus" required>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success"><?php echo ($currentLang == 'en') ? 'Save User' : 'حفظ المستخدم'; ?></button>
                <button type="button" class="btn btn-secondary" id="cancelFormBtn"><?php echo ($currentLang == 'en') ? 'Cancel' : 'إلغاء'; ?></button>
            </form>
        </section>
    </main>

    <footer class="main-footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> PrintHub Egypt. All rights reserved.</p>
        </div>
    </footer>

    <script>
        $(document).ready(function() {
            // Language switcher
            $('.lang-switcher a').on('click', function(e) {
                e.preventDefault();
                var lang = $(this).data('lang');
                document.cookie = "lang=" + lang + "; path=/; expires=" + new Date(new Date().getTime() + 365 * 24 * 60 * 60 * 1000).toUTCString();
                location.reload();
            });

            // Show/Hide Add User Form
            $('#addUserBtn').on('click', function() {
                $('.user-list-section').hide();
                $('.user-form-section').show();
                $('#userForm')[0].reset();
                $('#userId').val('');
                $('#userPassword').attr('required', 'required'); // Password required for new user
            });

            $('#cancelFormBtn').on('click', function() {
                $('.user-form-section').hide();
                $('.user-list-section').show();
            });

            // Edit User (AJAX placeholder)
            $('.edit-user').on('click', function() {
                var userId = $(this).data('id');
                // In a real application, you would fetch user data via AJAX
                // For now, populate with dummy data or existing row data
                var row = $(this).closest('tr');
                $('#userId').val(userId);
                $('#userName').val(row.find('td:eq(1)').text());
                $('#userEmail').val(row.find('td:eq(2)').text());
                $('#userRole').val(row.find('td:eq(3)').text());
                $('#userStatus').val(row.find('td:eq(4)').text());
                $('#userPassword').removeAttr('required'); // Password not required for edit
                $('.user-list-section').hide();
                $('.user-form-section').show();
            });

            // Delete User (AJAX placeholder)
            $('.delete-user').on('click', function() {
                var userId = $(this).data('id');
                if (confirm('Are you sure you want to delete this user?')) {
                    // AJAX call to delete user
                    alert('Deleting user ' + userId);
                    // On success, remove row from table or reload list
                }
            });

            // Form Submission (AJAX placeholder)
            $('#userForm').on('submit', function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                alert('Form submitted: ' + formData);
                // AJAX call to save user
                // On success, hide form, show list, and refresh user list
                $('.user-form-section').hide();
                $('.user-list-section').show();
            });

            // Search and Filter (AJAX placeholder)
            $('#userSearch, #userRoleFilter').on('keyup change', function() {
                var searchTerm = $('#userSearch').val().toLowerCase();
                var roleFilter = $('#userRoleFilter').val();

                $('.data-table tbody tr').each(function() {
                    var row = $(this);
                    var name = row.find('td:eq(1)').text().toLowerCase();
                    var email = row.find('td:eq(2)').text().toLowerCase();
                    var role = row.find('td:eq(3)').text();

                    var matchesSearch = (name.includes(searchTerm) || email.includes(searchTerm));
                    var matchesRole = (roleFilter === 'all' || role === roleFilter);

                    if (matchesSearch && matchesRole) {
                        row.show();
                    } else {
                        row.hide();
                    }
                });
            });
        });
    </script>
</body>
</html>
