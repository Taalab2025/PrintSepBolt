<?php
session_start();

// Include necessary files
require_once 'config/db.php'; // Database connection
require_once 'includes/header.php'; // Header
require_once 'includes/functions.php'; // Common functions

// Simulate user authentication (replace with actual authentication logic)
$user_id = 1; // Example user ID
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page or handle unauthorized access
    // header('Location: login.php');
    // exit();
}

// Determine current language and direction
$lang = isset($_GET['lang']) && $_GET['lang'] == 'ar' ? 'ar' : 'en';
$dir = ($lang == 'ar') ? 'rtl' : 'ltr';

// Initialize data arrays (replace with actual database fetches)
$saved_services = [
    ['id' => 1, 'name_en' => 'Business Card Printing', 'name_ar' => 'طباعة كروت شخصية', 'category_en' => 'Printing', 'category_ar' => 'طباعة', 'vendor_en' => 'PrintFast', 'vendor_ar' => 'برنت فاست', 'price' => '50 EGP'],
    ['id' => 2, 'name_en' => 'Brochure Design', 'name_ar' => 'تصميم بروشور', 'category_en' => 'Design', 'category_ar' => 'تصميم', 'vendor_en' => 'Creative Hub', 'vendor_ar' => 'كرييتف هب', 'price' => '150 EGP'],
];

$saved_vendors = [
    ['id' => 1, 'name_en' => 'PrintFast', 'name_ar' => 'برنت فاست', 'rating' => 4.5, 'specialization_en' => 'Offset Printing', 'specialization_ar' => 'طباعة أوفست', 'location_en' => 'Cairo', 'location_ar' => 'القاهرة'],
    ['id' => 2, 'name_en' => 'Creative Hub', 'name_ar' => 'كرييتف هب', 'rating' => 4.8, 'specialization_en' => 'Graphic Design', 'specialization_ar' => 'تصميم جرافيك', 'location_en' => 'Giza', 'location_ar' => 'الجيزة'],
];

// Handle AJAX requests for removing items (simulated)
if (isset($_POST['action']) && $_POST['action'] == 'remove_favorite') {
    $type = $_POST['type']; // 'service' or 'vendor'
    $item_id = $_POST['item_id'];

    // In a real application, you would delete from the database here
    // For simulation, we just return success
    echo json_encode(['success' => true, 'message' => 'Item removed successfully.']);
    exit();
}

// Page content based on language
$page_title = ($lang == 'ar') ? 'مفضلاتي' : 'My Favorites';
$saved_services_title = ($lang == 'ar') ? 'الخدمات المحفوظة' : 'Saved Services';
$saved_vendors_title = ($lang == 'ar') ? 'الموردون المفضلون' : 'Saved Vendors';
$empty_services_message = ($lang == 'ar') ? 'لم تقم بحفظ أي خدمات بعد. ابدأ التصفح لإضافة مفضلاتك!' : 'You haven\'t saved any services yet. Start browsing to add your favorites!';
$empty_vendors_message = ($lang == 'ar') ? 'لم تقم بحفظ أي موردين بعد. ابدأ التصفح لإضافة مفضلاتك!' : 'You haven\'t saved any vendors yet. Start browsing to add your favorites!';
$browse_button_text = ($lang == 'ar') ? 'تصفح الآن' : 'Browse Now';

?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css"> <!-- Main CSS for global styles -->
    <link rel="stylesheet" href="css/customer_favorites.css"> <!-- Page-specific CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!-- Font Awesome for icons -->
</head>
<body>
    <?php include 'includes/header.php'; // Include the header component ?>

    <main class="container" dir="<?php echo $dir; ?>">
        <h1 class="page-title"><?php echo $page_title; ?></h1>

        <div class="tabs-container">
            <div class="tabs-nav">
                <button class="tab-button active" data-tab="services"><?php echo $saved_services_title; ?></button>
                <button class="tab-button" data-tab="vendors"><?php echo $saved_vendors_title; ?></button>
            </div>

            <div id="services-tab" class="tab-content active">
                <?php if (empty($saved_services)): ?>
                    <div class="empty-state">
                        <p><?php echo $empty_services_message; ?></p>
                        <a href="#" class="btn btn-primary"><?php echo $browse_button_text; ?></a>
                    </div>
                <?php else: ?>
                    <div class="table-controls">
                        <input type="text" class="search-input" placeholder="<?php echo ($lang == 'ar') ? 'بحث عن خدمة...' : 'Search for service...'; ?>">
                        <select class="filter-select">
                            <option value=""><?php echo ($lang == 'ar') ? 'جميع الفئات' : 'All Categories'; ?></option>
                            <!-- Populate dynamically from database -->
                            <option value="Printing"><?php echo ($lang == 'ar') ? 'طباعة' : 'Printing'; ?></option>
                            <option value="Design"><?php echo ($lang == 'ar') ? 'تصميم' : 'Design'; ?></option>
                        </select>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th data-sort="name"><?php echo ($lang == 'ar') ? 'اسم الخدمة' : 'Service Name'; ?> <i class="fas fa-sort"></i></th>
                                    <th data-sort="category"><?php echo ($lang == 'ar') ? 'الفئة' : 'Category'; ?> <i class="fas fa-sort"></i></th>
                                    <th data-sort="vendor"><?php echo ($lang == 'ar') ? 'المورد' : 'Vendor'; ?> <i class="fas fa-sort"></i></th>
                                    <th data-sort="price"><?php echo ($lang == 'ar') ? 'السعر' : 'Price'; ?> <i class="fas fa-sort"></i></th>
                                    <th><?php echo ($lang == 'ar') ? 'الإجراء' : 'Action'; ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($saved_services as $service): ?>
                                    <tr data-id="<?php echo $service['id']; ?>" data-type="service">
                                        <td><?php echo ($lang == 'ar') ? $service['name_ar'] : $service['name_en']; ?></td>
                                        <td><?php echo ($lang == 'ar') ? $service['category_ar'] : $service['category_en']; ?></td>
                                        <td><?php echo ($lang == 'ar') ? $service['vendor_ar'] : $service['vendor_en']; ?></td>
                                        <td><?php echo $service['price']; ?></td>
                                        <td>
                                            <a href="service_details.php?id=<?php echo $service['id']; ?>" class="btn btn-sm btn-info"><?php echo ($lang == 'ar') ? 'عرض التفاصيل' : 'View Details'; ?></a>
                                            <button class="btn btn-sm btn-danger remove-favorite" data-id="<?php echo $service['id']; ?>" data-type="service"><i class="fas fa-trash"></i> <?php echo ($lang == 'ar') ? 'إزالة' : 'Remove'; ?></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination-controls">
                        <!-- Pagination links here -->
                    </div>
                <?php endif; ?>
            </div>

            <div id="vendors-tab" class="tab-content">
                <?php if (empty($saved_vendors)): ?>
                    <div class="empty-state">
                        <p><?php echo $empty_vendors_message; ?></p>
                        <a href="#" class="btn btn-primary"><?php echo $browse_button_text; ?></a>
                    </div>
                <?php else: ?>
                    <div class="table-controls">
                        <input type="text" class="search-input" placeholder="<?php echo ($lang == 'ar') ? 'بحث عن مورد...' : 'Search for vendor...'; ?>">
                        <select class="filter-select">
                            <option value=""><?php echo ($lang == 'ar') ? 'جميع التخصصات' : 'All Specializations'; ?></option>
                            <!-- Populate dynamically from database -->
                            <option value="Offset Printing"><?php echo ($lang == 'ar') ? 'طباعة أوفست' : 'Offset Printing'; ?></option>
                            <option value="Graphic Design"><?php echo ($lang == 'ar') ? 'تصميم جرافيك' : 'Graphic Design'; ?></option>
                        </select>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th data-sort="name"><?php echo ($lang == 'ar') ? 'اسم المورد' : 'Vendor Name'; ?> <i class="fas fa-sort"></i></th>
                                    <th data-sort="rating"><?php echo ($lang == 'ar') ? 'التقييم' : 'Rating'; ?> <i class="fas fa-sort"></i></th>
                                    <th data-sort="specialization"><?php echo ($lang == 'ar') ? 'التخصص' : 'Specialization'; ?> <i class="fas fa-sort"></i></th>
                                    <th data-sort="location"><?php echo ($lang == 'ar') ? 'الموقع' : 'Location'; ?> <i class="fas fa-sort"></i></th>
                                    <th><?php echo ($lang == 'ar') ? 'الإجراء' : 'Action'; ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($saved_vendors as $vendor): ?>
                                    <tr data-id="<?php echo $vendor['id']; ?>" data-type="vendor">
                                        <td><?php echo ($lang == 'ar') ? $vendor['name_ar'] : $vendor['name_en']; ?></td>
                                        <td><?php echo $vendor['rating']; ?> <i class="fas fa-star"></i></td>
                                        <td><?php echo ($lang == 'ar') ? $vendor['specialization_ar'] : $vendor['specialization_en']; ?></td>
                                        <td><?php echo ($lang == 'ar') ? $vendor['location_ar'] : $vendor['location_en']; ?></td>
                                        <td>
                                            <a href="vendor_profile.php?id=<?php echo $vendor['id']; ?>" class="btn btn-sm btn-info"><?php echo ($lang == 'ar') ? 'عرض الملف الشخصي' : 'View Profile'; ?></a>
                                            <button class="btn btn-sm btn-danger remove-favorite" data-id="<?php echo $vendor['id']; ?>" data-type="vendor"><i class="fas fa-trash"></i> <?php echo ($lang == 'ar') ? 'إزالة' : 'Remove'; ?></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination-controls">
                        <!-- Pagination links here -->
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Dashboard Widgets (Optional) -->
        <div class="dashboard-widgets">
            <div class="widget">
                <h3><?php echo ($lang == 'ar') ? 'إجمالي الخدمات المحفوظة' : 'Total Saved Services'; ?></h3>
                <p><?php echo count($saved_services); ?></p>
            </div>
            <div class="widget">
                <h3><?php echo ($lang == 'ar') ? 'إجمالي الموردين المفضلين' : 'Total Saved Vendors'; ?></h3>
                <p><?php echo count($saved_vendors); ?></p>
            </div>
        </div>

    </main>

    <?php include 'includes/footer.php'; // Include the footer component ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/customer_favorites.js"></script>
</body>
</html>
