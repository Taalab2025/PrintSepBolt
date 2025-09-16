<?php
require_once 'db_config.php';

// Check if a service ID is provided in the URL
$service_id = isset($_GET['id']) ? (int)$_GET['id'] : 1; // Default to service ID 1 for demonstration

$service_data = getServiceDetails($service_id);
$service = $service_data['service'];
$specifications = $service_data['specifications'];

$all_services = getAllServices(); // For sidebar navigation

// Generate CSRF token
$csrf_token = generate_csrf_token();

$message = '';
$error = '';

// Handle form submission (dummy for now)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json'); // Indicate JSON response for AJAX

    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        echo json_encode(['success' => false, 'message' => 'CSRF token validation failed.']);
        exit();
    }

    if (isset($_POST['action']) && $_POST['action'] === 'edit_service') {
        $service_name = sanitize_input($_POST['service_name']);
        $service_description = sanitize_input($_POST['service_description']);
        $service_category = sanitize_input($_POST['service_category']);
        $service_status = sanitize_input($_POST['service_status']);

        $errors = [];
        if (!validate_input($service_name, 'text')) {
            $errors[] = 'Service Name cannot be empty.';
        }
        if (!validate_input($service_description, 'text')) {
            $errors[] = 'Service Description cannot be empty.';
        }
        if (!in_array($service_status, ['Active', 'Inactive'])) {
            $errors[] = 'Invalid Service Status.';
        }

        if (empty($errors)) {
            // In a real application, update database here
            // For demonstration, we'll just simulate success
            $service['name'] = $service_name;
            $service['description'] = $service_description;
            $service['category'] = $service_category;
            $service['status'] = $service_status;

            echo json_encode(['success' => true, 'message' => 'Service updated successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => implode('<br>', $errors)]);
        }
        exit();
    }
}

// Determine language and direction
$lang = isset($_GET['lang']) && $_GET['lang'] === 'ar' ? 'ar' : 'en';
$dir = ($lang === 'ar') ? 'rtl' : 'ltr';

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Service Details - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="admin.css"> <!-- Admin specific styles -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="#" class="navbar-brand">PrintHub Admin</a>
                <ul class="navbar-nav">
                    <li><a href="#">Dashboard</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Orders</a></li>
                    <li><a href="#">Users</a></li>
                    <li><a href="#">Settings</a></li>
                    <li><a href="#">Logout</a></li>
                    <li><a href="?lang=en">English</a></li>
                    <li><a href="?lang=ar">العربية</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container admin-content">
        <aside class="sidebar">
            <!-- Admin Sidebar Navigation -->
            <ul>
                <?php foreach ($all_services as $s): ?>
                    <li><a href="?id=<?php echo $s['id']; ?>" class="<?php echo ($s['id'] == $service_id) ? 'active' : ''; ?>">
                        <?php echo ($lang === 'ar') ? 'خدمة ' . $s['name'] : $s['name']; ?>
                    </a></li>
                <?php endforeach; ?>
                <li><a href="#">Add New Service</a></li>
                <li><a href="#">Service Categories</a></li>
                <li><a href="#">Service Specifications</a></li>
            </ul>
        </aside>

        <section class="content-area">
            <h1><?php echo ($lang === 'ar') ? 'تفاصيل الخدمة: ' : 'Service Details: '; ?><?php echo $service['name']; ?></h1>

            <div id="form-messages"></div>

            <div class="card">
                <div class="card-header">
                    <h2><?php echo ($lang === 'ar') ? 'معلومات الخدمة' : 'Service Information'; ?></h2>
                </div>
                <div class="card-body">
                    <form id="service-details-form" method="POST" action="">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <input type="hidden" name="action" value="edit_service">
                        <div class="form-group">
                            <label for="service_name"><?php echo ($lang === 'ar') ? 'اسم الخدمة:' : 'Service Name:'; ?></label>
                            <input type="text" id="service_name" name="service_name" class="form-control" value="<?php echo $service['name']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="service_description"><?php echo ($lang === 'ar') ? 'الوصف:' : 'Description:'; ?></label>
                            <textarea id="service_description" name="service_description" class="form-control" rows="5" required><?php echo $service['description']; ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="service_category"><?php echo ($lang === 'ar') ? 'الفئة:' : 'Category:'; ?></label>
                            <input type="text" id="service_category" name="service_category" class="form-control" value="<?php echo $service['category']; ?>">
                        </div>
                        <div class="form-group">
                            <label for="service_status"><?php echo ($lang === 'ar') ? 'الحالة:' : 'Status:'; ?></label>
                            <select id="service_status" name="service_status" class="form-control">
                                <option value="Active" <?php echo ($service['status'] === 'Active') ? 'selected' : ''; ?>><?php echo ($lang === 'ar') ? 'نشط' : 'Active'; ?></option>
                                <option value="Inactive" <?php echo ($service['status'] === 'Inactive') ? 'selected' : ''; ?>><?php echo ($lang === 'ar') ? 'غير نشط' : 'Inactive'; ?></option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary"><?php echo ($lang === 'ar') ? 'تحديث الخدمة' : 'Update Service'; ?></button>
                    </form>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h2><?php echo ($lang === 'ar') ? 'مواصفات الخدمة' : 'Service Specifications'; ?></h2>
                </div>
                <div class="card-body">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th><?php echo ($lang === 'ar') ? 'اسم المواصفة' : 'Specification Name'; ?></th>
                                <th><?php echo ($lang === 'ar') ? 'القيمة' : 'Value'; ?></th>
                                <th><?php echo ($lang === 'ar') ? 'الإجراءات' : 'Actions'; ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($specifications as $spec): ?>
                                <tr>
                                    <td><?php echo $spec['name']; ?></td>
                                    <td><?php echo $spec['value']; ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-info"><?php echo ($lang === 'ar') ? 'تعديل' : 'Edit'; ?></button>
                                        <button class="btn btn-sm btn-danger"><?php echo ($lang === 'ar') ? 'حذف' : 'Delete'; ?></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <button class="btn btn-success mt-3"><?php echo ($lang === 'ar') ? 'إضافة مواصفة جديدة' : 'Add New Specification'; ?></button>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 PrintHub Egypt Admin. All rights reserved.</p>
        </div>
    </footer>

    <style>
        /* Basic form styling */
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        .form-control {
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        .form-control:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .alert {
            padding: 0.75rem 1.25rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: 0.25rem;
        }
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
    </style>

    <script>
        $(document).ready(function() {
            $('#service-details-form').on('submit', function(e) {
                e.preventDefault(); // Prevent default form submission

                var formData = $(this).serialize(); // Serialize form data

                $.ajax({
                    type: 'POST',
                    url: '', // Submit to the same page
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        var messagesDiv = $('#form-messages');
                        messagesDiv.empty(); // Clear previous messages

                        if (response.success) {
                            messagesDiv.append('<div class="alert alert-success">' + response.message + '</div>');
                            // Optionally update displayed service details without full reload
                            // For example, update the h1 tag or other elements
                            // $('h1').text('Service Details: ' + $('#service_name').val());
                        } else {
                            messagesDiv.append('<div class="alert alert-danger">' + response.message + '</div>');
                        }
                        // Re-generate CSRF token for next submission (important for security)
                        // This would typically involve another AJAX call or embedding a new token
                        // For this demo, we'll just note it.
                        console.log('New CSRF token should be generated and updated.');
                    },
                    error: function(xhr, status, error) {
                        $('#form-messages').empty().append('<div class="alert alert-danger">An error occurred: ' + xhr.responseText + '</div>');
                    }
                });
            });
        });
    </script>
</body>
</html>