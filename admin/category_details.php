<?php
// Start session and include necessary files
session_start();
require_once '../config/config.php';
require_once '../includes/functions.php';

// Check if admin is logged in
if (!is_admin_logged_in()) {
    redirect('login.php');
}

$category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$category = null;
$services = [];

if ($category_id > 0) {
    $category = get_category_by_id($category_id);
    $services = get_services_by_category($category_id);
}

// Handle form submission for category editing
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit_category') {
    // CSRF protection
    if (!verify_csrf_token($_POST['csrf_token'])) {
        die('CSRF token validation failed.');
    }

    $category_name_en = sanitize_input($_POST['category_name_en']);
    $category_name_ar = sanitize_input($_POST['category_name_ar']);
    $category_description_en = sanitize_input($_POST['category_description_en']);
    $category_description_ar = sanitize_input($_POST['category_description_ar']);

    // Basic validation
    if (empty($category_name_en) || empty($category_name_ar)) {
        $_SESSION['error_message'] = 'Category name in both languages is required.';
    } else {
        if (update_category($category_id, $category_name_en, $category_name_ar, $category_description_en, $category_description_ar)) {
            $_SESSION['success_message'] = 'Category updated successfully.';
            redirect('category_details.php?id=' . $category_id);
        } else {
            $_SESSION['error_message'] = 'Failed to update category.';
        }
    }
}

// Generate CSRF token
$csrf_token = generate_csrf_token();

// Include header
include_once '../includes/admin_header.php';
?>

<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?? 'en' ?>" dir="<?= get_text_direction() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('Admin Panel') ?> - <?= __('Category Details') ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="../assets/js/jquery-3.6.0.min.js"></script>
    <script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="//cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
</head>
<body>
    <div class="wrapper">
        <?php include_once '../includes/admin_sidebar.php'; ?>

        <div class="main-content">
            <div class="header">
                <h1><?= __('Category Details') ?></h1>
                <div class="language-switcher">
                    <a href="?lang=en" class="<?= ($_SESSION['lang'] ?? 'en') === 'en' ? 'active' : '' ?>">English</a>
                    <a href="?lang=ar" class="<?= ($_SESSION['lang'] ?? 'en') === 'ar' ? 'active' : '' ?>">العربية</a>
                </div>
            </div>

            <div class="container">
                <?php display_session_messages(); // Function to display success/error messages ?>

                <?php if ($category): ?>
                    <div class="card">
                        <div class="card-header">
                            <h2><?= __('Edit Category') ?>: <?= escape_output($category['name_en']) ?></h2>
                        </div>
                        <div class="card-body">
                            <form action="category_details.php?id=<?= $category_id ?>" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                <input type="hidden" name="action" value="edit_category">

                                <div class="form-group">
                                    <label for="category_name_en"><?= __('Category Name (English)') ?></label>
                                    <input type="text" id="category_name_en" name="category_name_en" value="<?= escape_output($category['name_en']) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="category_name_ar"><?= __('Category Name (Arabic)') ?></label>
                                    <input type="text" id="category_name_ar" name="category_name_ar" value="<?= escape_output($category['name_ar']) ?>" required dir="rtl">
                                </div>
                                <div class="form-group">
                                    <label for="category_description_en"><?= __('Description (English)') ?></label>
                                    <textarea id="category_description_en" name="category_description_en"><?= escape_output($category['description_en']) ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="category_description_ar"><?= __('Description (Arabic)') ?></label>
                                    <textarea id="category_description_ar" name="category_description_ar" dir="rtl"><?= escape_output($category['description_ar']) ?></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary"><?= __('Update Category') ?></button>
                            </form>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h2><?= __('Services in this Category') ?></h2>
                            <a href="add_service.php?category_id=<?= $category_id ?>" class="btn btn-success"><?= __('Add New Service') ?></a>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($services)): ?>
                                <div class="table-responsive">
                                    <table class="data-table">
                                        <thead>
                                            <tr>
                                                <th><?= __('ID') ?></th>
                                                <th><?= __('Name (EN)') ?></th>
                                                <th><?= __('Name (AR)') ?></th>
                                                <th><?= __('Price') ?></th>
                                                <th><?= __('Actions') ?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($services as $service): ?>
                                                <tr>
                                                    <td><?= escape_output($service['id']) ?></td>
                                                    <td><?= escape_output($service['name_en']) ?></td>
                                                    <td><?= escape_output($service['name_ar']) ?></td>
                                                    <td><?= escape_output(format_currency($service['price'])) ?></td>
                                                    <td>
                                                        <a href="edit_service.php?id=<?= $service['id'] ?>" class="btn btn-sm btn-info"><?= __('Edit') ?></a>
                                                        <a href="delete_service.php?id=<?= $service['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('<?= __('Are you sure you want to delete this service?') ?>');"><?= __('Delete') ?></a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <p><?= __('No services found for this category.') ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="alert alert-danger">
                        <p><?= __('Category not found or invalid ID.') ?></p>
                        <a href="categories.php" class="btn btn-primary"><?= __('Back to Categories') ?></a>
                    </div>
                <?php endif; ?>
            </div>

            <?php include_once '../includes/admin_footer.php'; ?>
        </div>
    </div>
    <script src="../assets/js/admin.js"></script>
</body>
</html>