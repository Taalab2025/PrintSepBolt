<?php
require_once 'config.php';
require_once 'functions.php';

// Initialize variables for form
$categoryId = '';
$categoryNameEn = '';
$categoryNameAr = '';
$parentCategoryId = 0;
$categoryDescriptionEn = '';
$categoryDescriptionAr = '';
$formAction = 'add'; // or 'edit'

// Handle form submission for adding/editing categories
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        set_message('danger', 'CSRF token validation failed. Please try again.');
        header('Location: admin_categories.php');
        exit();
    }

    // Sanitize and validate input
    $categoryNameEn = sanitize_input($_POST['category_name_en']);
    $categoryNameAr = sanitize_input($_POST['category_name_ar']);
    $parentCategoryId = (int)sanitize_input($_POST['parent_category_id']);
    $categoryDescriptionEn = sanitize_input($_POST['category_description_en']);
    $categoryDescriptionAr = sanitize_input($_POST['category_description_ar']);
    $categoryId = isset($_POST['category_id']) ? (int)sanitize_input($_POST['category_id']) : '';

    if (empty($categoryNameEn) || empty($categoryNameAr)) {
        set_message('danger', 'Category name (English and Arabic) cannot be empty.');
    } else {
        if (!empty($categoryId) && $categoryId > 0) {
            // Update existing category
            updateCategory($categoryId, $categoryNameEn, $categoryNameAr, $parentCategoryId, $categoryDescriptionEn, $categoryDescriptionAr);
        } else {
            // Add new category
            addCategory($categoryNameEn, $categoryNameAr, $parentCategoryId, $categoryDescriptionEn, $categoryDescriptionAr);
        }
    }
    header('Location: admin_categories.php');
    exit();
}

// Handle category deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $categoryIdToDelete = (int)sanitize_input($_GET['id']);
    deleteCategory($categoryIdToDelete);
    header('Location: admin_categories.php');
    exit();
}

// Handle category editing (populate form)
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $categoryIdToEdit = (int)sanitize_input($_GET['id']);
    $categoryToEdit = getCategoryById($categoryIdToEdit);
    if ($categoryToEdit) {
        $categoryId = $categoryToEdit['id'];
        $categoryNameEn = $categoryToEdit['name_en'];
        $categoryNameAr = $categoryToEdit['name_ar'];
        $parentCategoryId = $categoryToEdit['parent_id'];
        $categoryDescriptionEn = $categoryToEdit['description_en'];
        $categoryDescriptionAr = $categoryToEdit['description_ar'];
        $formAction = 'edit';
    } else {
        set_message('danger', 'Category not found for editing.');
    }
}

// Fetch categories from database for display and parent category dropdown
$allCategories = getAllCategories();
$hierarchicalCategories = getHierarchicalCategories();

// Function to build hierarchical dropdown options
function buildCategoryOptionsHtml($hierarchicalCategories, $selectedId = 0) {
    $html = '<option value="0">-- No Parent --</option>';
    foreach ($hierarchicalCategories as $category) {
        $indent = str_repeat('&nbsp;&nbsp;&nbsp;', $category['level']);
        $selected = ($category['id'] == $selectedId) ? 'selected' : '';
        $html .= '<option value="' . $category['id'] . '" ' . $selected . '>' . $indent . $category['name_en'] . '</option>';
    }
    return $html;
}

$parentCategoryOptions = buildCategoryOptionsHtml($hierarchicalCategories, $parentCategoryId);

// Function to display categories in table
function displayCategoriesTableHtml($allCategories) {
    $html = '';
    foreach ($allCategories as $category) {
        $html .= '<tr>';
        $html .= '<td>' . $category['id'] . '</td>';
        $html .= '<td>' . $category['name_en'] . '</td>';
        $html .= '<td>' . $category['name_ar'] . '</td>';
        $html .= '<td>' . ($category['parent_name_en'] ?: '--') . '</td>';
        $html .= '<td>
                    <a href="admin_categories.php?action=edit&id=' . $category['id'] . '" class="btn btn-sm btn-info">Edit</a>
                    <a href="admin_categories.php?action=delete&id=' . $category['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure you want to delete this category?\');">Delete</a>
                  </td>';
        $html .= '</tr>';
    }
    return $html;
}

$categoryTableRows = displayCategoriesTableHtml($allCategories);

// Generate CSRF token for forms
$csrf_token = generate_csrf_token();

// Get total number of categories for dashboard widget
$totalCategories = count($allCategories);

?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - Admin Categories</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Admin specific styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        header {
            background-color: #28a745; /* Green from blue/green scheme */
            color: #fff;
            padding: 15px 0;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        header h1 {
            margin: 0;
            font-size: 2em;
        }
        nav {
            background-color: #007bff; /* Blue from blue/green scheme */
            padding: 10px 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
        }
        nav ul li {
            margin: 0 15px;
        }
        nav ul li a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            padding: 5px 10px;
            transition: background-color 0.3s ease;
        }
        nav ul li a:hover {
            background-color: #0056b3; /* Darker blue on hover */
            border-radius: 5px;
        }
        .content-section {
            padding: 30px 0;
        }
        .card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            padding: 20px;
            margin-bottom: 20px;
        }
        .card h2 {
            color: #28a745;
            margin-top: 0;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        footer {
            background-color: #343a40;
            color: #fff;
            text-align: center;
            padding: 20px 0;
            margin-top: 30px;
            box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1);
        }
        /* Form and Table Styles */
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 1em;
        }
        .form-control:focus {
            border-color: #28a745;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s ease;
        }
        .btn-primary {
            background-color: #007bff;
            color: #fff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .btn-info {
            background-color: #17a2b8;
            color: #fff;
        }
        .btn-info:hover {
            background-color: #117a8b;
        }
        .btn-danger {
            background-color: #dc3545;
            color: #fff;
        }
        .btn-danger:hover {
            background-color: #bd2130;
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 0.8em;
        }
        .table-responsive {
            overflow-x: auto;
        }
        .category-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .category-table th,
        .category-table td {
            border: 1px solid #eee;
            padding: 12px 15px;
            text-align: left;
        }
        .category-table th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
            text-transform: uppercase;
            font-size: 0.9em;
        }
        .category-table tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .category-table tbody tr:hover {
            background-color: #e9ecef;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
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
        .dashboard-widget {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .widget-item {
            background-color: #007bff;
            color: #fff;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            flex: 1;
            min-width: 200px;
            margin: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .widget-item h3 {
            margin-top: 0;
            font-size: 1.2em;
        }
        .widget-item p {
            font-size: 2em;
            margin: 5px 0 0;
        }
        /* Responsive adjustments */
        @media (max-width: 768px) {
            nav ul {
                flex-direction: column;
                align-items: center;
            }
            nav ul li {
                margin: 5px 0;
            }
            .container {
                margin: 10px;
                padding: 15px;
            }
            .dashboard-widget {
                flex-direction: column;
                align-items: center;
            }
            .widget-item {
                width: 90%;
            }
        }
        /* RTL support */
        html[dir="rtl"] body {
            direction: rtl;
            text-align: right;
        }
        html[dir="rtl"] nav ul li a {
            /* Adjustments for RTL if needed */
        }
        html[dir="rtl"] .form-group label {
            text-align: right;
        }
        html[dir="rtl"] .category-table th,
        html[dir="rtl"] .category-table td {
            text-align: right;
        }
    </style>
</head>
<body>
    <header>
        <h1>PrintHub Egypt Admin Panel</h1>
    </header>
    <nav>
        <ul>
            <li><a href="#">Dashboard</a></li>
            <li><a href="#">Orders</a></li>
            <li><a href="#">Products</a></li>
            <li><a href="admin_categories.php">Categories</a></li>
            <li><a href="#">Users</a></li>
            <li><a href="#">Settings</a></li>
        </ul>
    </nav>
    <div class="container">
        <div class="content-section">
            <?php display_messages(); // Display success/error messages ?>

            <div class="dashboard-widget">
                <div class="widget-item">
                    <h3>Total Categories</h3>
                    <p><?php echo $totalCategories; ?></p>
                </div>
                <!-- More widgets can be added here -->
            </div>

            <div class="card">
                <h2><?php echo ($formAction === 'edit') ? 'Edit Category' : 'Add New Category'; ?></h2>
                <form action="admin_categories.php" method="POST" class="category-form">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <?php if ($formAction === 'edit'): ?>
                        <input type="hidden" name="category_id" value="<?php echo htmlspecialchars($categoryId); ?>">
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="categoryName">Category Name (English):</label>
                        <input type="text" id="categoryName" name="category_name_en" class="form-control" value="<?php echo htmlspecialchars($categoryNameEn); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="categoryNameAr">Category Name (Arabic):</label>
                        <input type="text" id="categoryNameAr" name="category_name_ar" class="form-control" value="<?php echo htmlspecialchars($categoryNameAr); ?>" required dir="rtl">
                    </div>
                    <div class="form-group">
                        <label for="parentCategory">Parent Category:</label>
                        <select id="parentCategory" name="parent_category_id" class="form-control">
                            <?php echo $parentCategoryOptions; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="categoryDescription">Description (English):</label>
                        <textarea id="categoryDescription" name="category_description_en" class="form-control" rows="3"><?php echo htmlspecialchars($categoryDescriptionEn); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="categoryDescriptionAr">Description (Arabic):</label>
                        <textarea id="categoryDescriptionAr" name="category_description_ar" class="form-control" rows="3" dir="rtl"><?php echo htmlspecialchars($categoryDescriptionAr); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Category</button>
                </form>
            </div>

            <div class="card">
                <h2>Existing Categories</h2>
                <div class="table-responsive">
                    <table class="category-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name (EN)</th>
                                <th>Name (AR)</th>
                                <th>Parent</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php echo $categoryTableRows; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <footer>
        <p>&copy; 2025 PrintHub Egypt. All rights reserved.</p>
    </footer>
</body>
</html>