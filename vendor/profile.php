<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include configuration and functions
require_once '../config.php';
require_once '../functions.php';

// Database connection (using PDO for security)
try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    // Log error and display a user-friendly message
    error_log('Database connection failed: ' . $e->getMessage());
    die('<h1>Error: Could not connect to the database. Please try again later.</h1>');
}

// Placeholder for language switching logic
$lang = $_SESSION['lang'] ?? 'en'; // Default to English

// Placeholder for authentication check and vendor ID retrieval
// In a real system, vendor_id would come from the authenticated user's session
$vendor_id = 1; // Dummy vendor ID for now

// Fetch vendor data
$vendor_data = [];
if ($vendor_id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM vendors WHERE id = :vendor_id");
        $stmt->execute(['vendor_id' => $vendor_id]);
        $vendor_data = $stmt->fetch();
    } catch (PDOException $e) {
        error_log('Error fetching vendor data: ' . $e->getMessage());
        // Handle error gracefully, e.g., show a message to the user
    }
}

// Handle form submission for updating vendor profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    // CSRF Protection (assuming a function `verify_csrf_token` exists)
    // if (!verify_csrf_token($_POST['csrf_token'])) {
    //     die('CSRF token validation failed.');
    // }

    // Input validation
    $business_name = filter_input(INPUT_POST, 'business_name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING);
    $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);

    // Basic validation (more comprehensive validation would be needed)
    if (empty($business_name) || empty($email)) {
        $_SESSION['error_message'] = ($lang == 'ar') ? 'الرجاء تعبئة الحقول المطلوبة.' : 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_message'] = ($lang == 'ar') ? 'صيغة البريد الإلكتروني غير صالحة.' : 'Invalid email format.';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE vendors SET business_name = :business_name, email = :email, phone = :phone, address = :address, description = :description WHERE id = :vendor_id");
            $stmt->execute([
                'business_name' => $business_name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'description' => $description,
                'vendor_id' => $vendor_id
            ]);
            $_SESSION['success_message'] = ($lang == 'ar') ? 'تم تحديث الملف الشخصي بنجاح!' : 'Profile updated successfully!';
            // Refresh vendor data after update
            $stmt = $pdo->prepare("SELECT * FROM vendors WHERE id = :vendor_id");
            $stmt->execute(['vendor_id' => $vendor_id]);
            $vendor_data = $stmt->fetch();
        } catch (PDOException $e) {
            error_log('Error updating vendor data: ' . $e->getMessage());
            $_SESSION['error_message'] = ($lang == 'ar') ? 'حدث خطأ أثناء تحديث الملف الشخصي.' : 'Error updating profile.';
        }
    }
    // Redirect to prevent form resubmission on refresh
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

// Include header (assuming a common header file)
include '../includes/header.php';
?>

<div class="container">
    <aside class="sidebar">
        <nav class="vendor-nav">
            <ul>
                <li><a href="#dashboard"><i class="fas fa-tachometer-alt"></i> <?php echo ($lang == 'ar') ? 'لوحة التحكم' : 'Dashboard'; ?></a></li>
                <li><a href="#profile"><i class="fas fa-user-edit"></i> <?php echo ($lang == 'ar') ? 'إدارة الملف الشخصي' : 'Manage Profile'; ?></a></li>
                <li><a href="#products"><i class="fas fa-box-open"></i> <?php echo ($lang == 'ar') ? 'إدارة المنتجات' : 'Manage Products'; ?></a></li>
                <li><a href="#orders"><i class="fas fa-receipt"></i> <?php echo ($lang == 'ar') ? 'الطلبات' : 'Orders'; ?></a></li>
                <li><a href="#settings"><i class="fas fa-cog"></i> <?php echo ($lang == 'ar') ? 'الإعدادات' : 'Settings'; ?></a></li>
                <li><a href="#logout"><i class="fas fa-sign-out-alt"></i> <?php echo ($lang == 'ar') ? 'تسجيل الخروج' : 'Logout'; ?></a></li>
            </ul>
        </nav>
    </aside>
    <section class="profile-content">
        <header class="profile-header">
            <h2><?php echo ($lang == 'ar') ? 'ملف تعريف البائع' : 'Vendor Profile'; ?></h2>
            <div class="language-switcher">
                <a href="?lang=en" class="lang-btn <?php echo ($lang == 'en') ? 'active' : ''; ?>">English</a>
                <a href="?lang=ar" class="lang-btn <?php echo ($lang == 'ar') ? 'active' : ''; ?>">العربية</a>
            </div>
        </header>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
        <?php endif; ?>

        <div id="profile" class="profile-section active">
            <h3><?php echo ($lang == 'ar') ? 'معلومات العمل' : 'Business Information'; ?></h3>
            <form class="profile-form" method="POST">
                <!-- CSRF Token (assuming a function `generate_csrf_token` exists) -->
                <!-- <input type="hidden" name="csrf_token" value="<?php // echo generate_csrf_token(); ?>"> -->
                <input type="hidden" name="update_profile" value="1">

                <div class="form-group">
                    <label for="business_name"><?php echo ($lang == 'ar') ? 'اسم العمل' : 'Business Name'; ?>:</label>
                    <input type="text" id="business_name" name="business_name" value="<?php echo htmlspecialchars($vendor_data['business_name'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email"><?php echo ($lang == 'ar') ? 'البريد الإلكتروني' : 'Email'; ?>:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($vendor_data['email'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="phone"><?php echo ($lang == 'ar') ? 'رقم الهاتف' : 'Phone Number'; ?>:</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($vendor_data['phone'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="address"><?php echo ($lang == 'ar') ? 'العنوان' : 'Address'; ?>:</label>
                    <textarea id="address" name="address"><?php echo htmlspecialchars($vendor_data['address'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="description"><?php echo ($lang == 'ar') ? 'الوصف' : 'Description'; ?>:</label>
                    <textarea id="description" name="description"><?php echo htmlspecialchars($vendor_data['description'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="logo"><?php echo ($lang == 'ar') ? 'شعار العمل' : 'Business Logo'; ?>:</label>
                    <input type="file" id="logo" name="logo">
                    <?php if (!empty($vendor_data['logo_url'])): ?>
                        <img src="<?php echo htmlspecialchars($vendor_data['logo_url']); ?>" alt="Business Logo" class="current-logo">
                    <?php endif; ?>
                </div>
                <button type="submit" class="btn btn-primary"><?php echo ($lang == 'ar') ? 'حفظ التغييرات' : 'Save Changes'; ?></button>
            </form>
        </div>

        <div id="products" class="profile-section">
            <h3><?php echo ($lang == 'ar') ? 'منتجاتي' : 'My Products'; ?></h3>
            <p><?php echo ($lang == 'ar') ? 'قائمة المنتجات ستظهر هنا.' : 'List of products will be displayed here.'; ?></p>
            <!-- Product listing with search, filter, pagination -->
        </div>

        <div id="orders" class="profile-section">
            <h3><?php echo ($lang == 'ar') ? 'طلباتي' : 'My Orders'; ?></h3>
            <p><?php echo ($lang == 'ar') ? 'قائمة الطلبات ستظهر هنا.' : 'List of orders will be displayed here.'; ?></p>
            <!-- Order listing with search, filter, pagination -->
        </div>

        <div id="settings" class="profile-section">
            <h3><?php echo ($lang == 'ar') ? 'الإعدادات' : 'Settings'; ?></h3>
            <p><?php echo ($lang == 'ar') ? 'إعدادات الحساب ستظهر هنا.' : 'Account settings will be displayed here.'; ?></p>
        </div>

    </section>
</div>

<?php
// Include footer (assuming a common footer file)
include '../includes/footer.php';
?>

<!-- Common JavaScript files -->
<script src="../assets/js/jquery.min.js"></script>
<script src="../assets/js/main.js"></script>
<!-- Vendor profile specific JavaScript -->
<script src="../assets/js/vendor-profile.js"></script>
