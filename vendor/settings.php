<?php
include '../header.php';
include '../navigation.php';

// Placeholder for session and authentication checks
// session_start();
// if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'vendor') {
//     header('Location: /login.php');
//     exit();
// }

// --- Database Integration Placeholder ---
// Define database connection parameters (replace with actual config)
define('DB_HOST', 'localhost');
define('DB_NAME', 'printhub_db');
define('DB_USER', 'db_user');
define('DB_PASS', 'db_password');

$pdo = null;
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Log error and display a user-friendly message
    error_log("Database connection failed: " . $e->getMessage());
    // Optionally, redirect to an error page or display a message
    // die('Database connection failed. Please try again later.');
}

// --- Security Measures Placeholder ---
// Function to generate a CSRF token
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Function to validate a CSRF token
function validateCsrfToken($token) {
    if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
        return true;
    }
    return false;
}

// Generate CSRF token for the form
$csrfToken = generateCsrfToken();

// Placeholder for fetching vendor data
$vendorData = [];
// Assuming $_SESSION['user_id'] is set after authentication
$vendorId = $_SESSION['user_id'] ?? 1; // Default to 1 for testing if session not active

if ($pdo && $vendorId) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM vendors WHERE id = :vendor_id");
        $stmt->execute(['vendor_id' => $vendorId]);
        $vendorData = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching vendor data: " . $e->getMessage());
        // Handle error appropriately
    }
}

// Placeholder for form submission handling
$errors = [];
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token first
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token. Please try again.';
    } else {
        // --- Input Validation Placeholder ---
        // Example validation for account preferences
        if (isset($_POST['vendor_name'])) {
            $vendorName = trim($_POST['vendor_name']);
            if (empty($vendorName)) {
                $errors['vendor_name'] = 'Vendor Name is required.';
            } else if (strlen($vendorName) > 255) {
                $errors['vendor_name'] = 'Vendor Name is too long.';
            }
            // Sanitize input
            $_POST['vendor_name'] = filter_var($vendorName, FILTER_SANITIZE_STRING);
        }

        if (isset($_POST['email'])) {
            $email = trim($_POST['email']);
            if (empty($email)) {
                $errors['email'] = 'Email is required.';
            } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Invalid email format.';
            }
            // Sanitize input
            $_POST['email'] = filter_var($email, FILTER_SANITIZE_EMAIL);
        }

        if (isset($_POST['phone'])) {
            $phone = trim($_POST['phone']);
            if (!empty($phone) && !preg_match('/^\+?[0-9]{7,15}$/', $phone)) {
                $errors['phone'] = 'Invalid phone number format.';
            }
            // Sanitize input
            $_POST['phone'] = filter_var($phone, FILTER_SANITIZE_STRING);
        }

        // Example validation for security settings
        if (isset($_POST['current_password'], $_POST['new_password'], $_POST['confirm_password'])) {
            $currentPassword = $_POST['current_password'];
            $newPassword = $_POST['new_password'];
            $confirmPassword = $_POST['confirm_password'];

            if (empty($currentPassword)) {
                $errors['current_password'] = 'Current password is required.';
            }
            if (empty($newPassword)) {
                $errors['new_password'] = 'New password is required.';
            } else if (strlen($newPassword) < 8) {
                $errors['new_password'] = 'Password must be at least 8 characters long.';
            }
            if (empty($confirmPassword)) {
                $errors['confirm_password'] = 'Confirm new password is required.';
            } else if ($newPassword !== $confirmPassword) {
                $errors['confirm_password'] = 'Passwords do not match.';
            }
            // In a real application, you would hash the new password before storing
            // and verify the current password against the stored hash.
        }

        if (empty($errors)) {
            // --- CRUD Operations Placeholder ---
            // Example: Update account preferences
            if (isset($_POST['vendor_name'], $_POST['email'], $_POST['phone'])) {
                try {
                    $stmt = $pdo->prepare("UPDATE vendors SET name = :name, email = :email, phone = :phone WHERE id = :id");
                    $stmt->execute([
                        'name' => $_POST['vendor_name'],
                        'email' => $_POST['email'],
                        'phone' => $_POST['phone'],
                        'id' => $vendorId
                    ]);
                    $successMessage = 'Account preferences updated successfully!';
                    // Refresh vendor data after update
                    $stmt = $pdo->prepare("SELECT * FROM vendors WHERE id = :vendor_id");
                    $stmt->execute(['vendor_id' => $vendorId]);
                    $vendorData = $stmt->fetch(PDO::FETCH_ASSOC);
                } catch (PDOException $e) {
                    error_log("Error updating account preferences: " . $e->getMessage());
                    $errors[] = 'Failed to update account preferences. Please try again.';
                }
            }
            // Similar CRUD operations for business preferences and password change
        }
    }
}

// Placeholder for translation function
function __($text) {
    global $lang;
    $translations = [
        'en' => [
            'Vendor Settings' => 'Vendor Settings',
            'Account Preferences' => 'Account Preferences',
            'Business Preferences' => 'Business Preferences',
            'Security Settings' => 'Security Settings',
            'Vendor Name:' => 'Vendor Name:',
            'Email:' => 'Email:',
            'Phone Number:' => 'Phone Number:',
            'Save Account Changes' => 'Save Account Changes',
            'Business Name:' => 'Business Name:',
            'Business Address:' => 'Business Address:',
            'Tax ID:' => 'Tax ID:',
            'Preferred Currency:' => 'Preferred Currency:',
            'EGP - Egyptian Pound' => 'EGP - Egyptian Pound',
            'USD - US Dollar' => 'USD - US Dollar',
            'Current Password:' => 'Current Password:',
            'New Password:' => 'New Password:',
            'Confirm New Password:' => 'Confirm New Password:',
            'Change Password' => 'Change Password',
            'Vendor Name is required.' => 'Vendor Name is required.',
            'Email is required.' => 'Email is required.',
            'Invalid email format.' => 'Invalid email format.',
            'Invalid phone number format.' => 'Invalid phone number format.',
            'Current password is required.' => 'Current password is required.',
            'New password is required.' => 'New password is required.',
            'Password must be at least 8 characters long.' => 'Password must be at least 8 characters long.',
            'Confirm new password is required.' => 'Confirm new password is required.',
            'Passwords do not match.' => 'Passwords do not match.',
            'Invalid CSRF token. Please try again.' => 'Invalid CSRF token. Please try again.',
            'Failed to update account preferences. Please try again.' => 'Failed to update account preferences. Please try again.',
            'Account preferences updated successfully!' => 'Account preferences updated successfully!',
            'Business Logo:' => 'Business Logo:',
            'Upload Logo' => 'Upload Logo',
            'Search Products:' => 'Search Products:',
            'Filter by Category:' => 'Filter by Category:',
            'All Categories' => 'All Categories',
            'Product Name' => 'Product Name',
            'Price' => 'Price',
            'Stock' => 'Stock',
            'Actions' => 'Actions',
            'Edit' => 'Edit',
            'Delete' => 'Delete',
            'Previous' => 'Previous',
            'Next' => 'Next',
        ],
        'ar' => [
            'Vendor Settings' => 'إعدادات البائع',
            'Account Preferences' => 'تفضيلات الحساب',
            'Business Preferences' => 'تفضيلات العمل',
            'Security Settings' => 'إعدادات الأمان',
            'Vendor Name:' => 'اسم البائع:',
            'Email:' => 'البريد الإلكتروني:',
            'Phone Number:' => 'رقم الهاتف:',
            'Save Account Changes' => 'حفظ تغييرات الحساب',
            'Business Name:' => 'اسم العمل:',
            'Business Address:' => 'عنوان العمل:',
            'Tax ID:' => 'الرقم الضريبي:',
            'Preferred Currency:' => 'العملة المفضلة:',
            'EGP - Egyptian Pound' => 'جنيه مصري',
            'USD - US Dollar' => 'دولار أمريكي',
            'Current Password:' => 'كلمة المرور الحالية:',
            'New Password:' => 'كلمة المرور الجديدة:',
            'Confirm New Password:' => 'تأكيد كلمة المرور الجديدة:',
            'Change Password' => 'تغيير كلمة المرور',
            'Vendor Name is required.' => 'اسم البائع مطلوب.',
            'Email is required.' => 'البريد الإلكتروني مطلوب.',
            'Invalid email format.' => 'صيغة البريد الإلكتروني غير صالحة.',
            'Invalid phone number format.' => 'صيغة رقم الهاتف غير صالحة.',
            'Current password is required.' => 'كلمة المرور الحالية مطلوبة.',
            'New password is required.' => 'كلمة المرور الجديدة مطلوبة.',
            'Password must be at least 8 characters long.' => 'يجب أن تكون كلمة المرور 8 أحرف على الأقل.',
            'Confirm new password is required.' => 'تأكيد كلمة المرور الجديدة مطلوب.',
            'Passwords do not match.' => 'كلمات المرور غير متطابقة.',
            'Invalid CSRF token. Please try again.' => 'رمز CSRF غير صالح. الرجاء المحاولة مرة أخرى.',
            'Failed to update account preferences. Please try again.' => 'فشل تحديث تفضيلات الحساب. الرجاء المحاولة مرة أخرى.',
            'Account preferences updated successfully!' => 'تم تحديث تفضيلات الحساب بنجاح!',
            'Business Logo:' => 'شعار العمل:',
            'Upload Logo' => 'تحميل الشعار',
            'Search Products:' => 'البحث عن المنتجات:',
            'Filter by Category:' => 'التصفية حسب الفئة:',
            'All Categories' => 'جميع الفئات',
            'Product Name' => 'اسم المنتج',
            'Price' => 'السعر',
            'Stock' => 'المخزون',
            'Actions' => 'الإجراءات',
            'Edit' => 'تعديل',
            'Delete' => 'حذف',
            'Previous' => 'السابق',
            'Next' => 'التالي',
        ]
    ];
    return $translations[$lang][$text] ?? $text;
}

?>

<div class="container settings-page">
    <h1><?php echo __("Vendor Settings"); ?></h1>

    <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($successMessage); ?></div>
    <?php endif; ?>

    <?php if (!empty($errors) && !is_array($errors)): // General errors not tied to specific fields ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="settings-tabs">
        <button class="tab-button active" onclick="openTab(event, 'account-preferences')"><?php echo __("Account Preferences"); ?></button>
        <button class="tab-button" onclick="openTab(event, 'business-preferences')"><?php echo __("Business Preferences"); ?></button>
        <button class="tab-button" onclick="openTab(event, 'security-settings')"><?php echo __("Security Settings"); ?></button>
    </div>

    <div id="account-preferences" class="tab-content active">
        <h2><?php echo __("Account Preferences"); ?></h2>
        <form id="account-form" action="" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <div class="form-group">
                <label for="vendor_name"><?php echo __("Vendor Name:"); ?></label>
                <input type="text" id="vendor_name" name="vendor_name" value="<?php echo htmlspecialchars($vendorData['name'] ?? ''); ?>" required>
                <span class="error-message" id="vendor_name_error"><?php echo $errors['vendor_name'] ?? ''; ?></span>
            </div>
            <div class="form-group">
                <label for="email"><?php echo __("Email:"); ?></label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($vendorData['email'] ?? ''); ?>" required>
                <span class="error-message" id="email_error"><?php echo $errors['email'] ?? ''; ?></span>
            </div>
            <div class="form-group">
                <label for="phone"><?php echo __("Phone Number:"); ?></label>
                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($vendorData['phone'] ?? ''); ?>">
                <span class="error-message" id="phone_error"><?php echo $errors['phone'] ?? ''; ?></span>
            </div>
            <button type="submit" class="btn btn-primary"><?php echo __("Save Account Changes"); ?></button>
        </form>
    </div>

    <div id="business-preferences" class="tab-content">
        <h2><?php echo __("Business Preferences"); ?></h2>
        <form id="business-form" action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <div class="form-group">
                <label for="business_name"><?php echo __("Business Name:"); ?></label>
                <input type="text" id="business_name" name="business_name" value="<?php echo htmlspecialchars($vendorData['business_name'] ?? ''); ?>" required>
                <span class="error-message" id="business_name_error"><?php echo $errors['business_name'] ?? ''; ?></span>
            </div>
            <div class="form-group">
                <label for="address"><?php echo __("Business Address:"); ?></label>
                <textarea id="address" name="address" rows="3"><?php echo htmlspecialchars($vendorData['address'] ?? ''); ?></textarea>
                <span class="error-message" id="address_error"><?php echo $errors['address'] ?? ''; ?></span>
            </div>
            <div class="form-group">
                <label for="tax_id"><?php echo __("Tax ID:"); ?></label>
                <input type="text" id="tax_id" name="tax_id" value="<?php echo htmlspecialchars($vendorData['tax_id'] ?? ''); ?>">
                <span class="error-message" id="tax_id_error"><?php echo $errors['tax_id'] ?? ''; ?></span>
            </div>
            <div class="form-group">
                <label for="currency"><?php echo __("Preferred Currency:"); ?></label>
                <select id="currency" name="currency">
                    <option value="EGP" <?php echo (isset($vendorData['currency']) && $vendorData['currency'] == 'EGP') ? 'selected' : ''; ?>><?php echo __("EGP - Egyptian Pound"); ?></option>
                    <option value="USD" <?php echo (isset($vendorData['currency']) && $vendorData['currency'] == 'USD') ? 'selected' : ''; ?>><?php echo __("USD - US Dollar"); ?></option>
                    <!-- Add more currency options as needed -->
                </select>
            </div>
            <div class="form-group">
                <label for="business_logo"><?php echo __("Business Logo:"); ?></label>
                <input type="file" id="business_logo" name="business_logo" accept="image/*">
                <?php if (!empty($vendorData['logo_url'])): ?>
                    <img src="<?php echo htmlspecialchars($vendorData['logo_url']); ?>" alt="Business Logo" style="max-width: 150px; margin-top: 10px;">
                <?php endif; ?>
                <span class="error-message" id="business_logo_error"><?php echo $errors['business_logo'] ?? ''; ?></span>
            </div>
            <button type="submit" class="btn btn-primary"><?php echo __("Save Business Changes"); ?></button>
        </form>
    </div>

    <div id="security-settings" class="tab-content">
        <h2><?php echo __("Security Settings"); ?></h2>
        <form id="security-form" action="" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <div class="form-group">
                <label for="current_password"><?php echo __("Current Password:"); ?></label>
                <input type="password" id="current_password" name="current_password" required>
                <span class="error-message" id="current_password_error"><?php echo $errors['current_password'] ?? ''; ?></span>
            </div>
            <div class="form-group">
                <label for="new_password"><?php echo __("New Password:"); ?></label>
                <input type="password" id="new_password" name="new_password" required>
                <span class="error-message" id="new_password_error"><?php echo $errors['new_password'] ?? ''; ?></span>
            </div>
            <div class="form-group">
                <label for="confirm_password"><?php echo __("Confirm New Password:"); ?></label>
                <input type="password" id="confirm_password" name="confirm_password" required>
                <span class="error-message" id="confirm_password_error"><?php echo $errors['confirm_password'] ?? ''; ?></span>
            </div>
            <button type="submit" class="btn btn-primary"><?php echo __("Change Password"); ?></button>
        </form>
    </div>

    <!-- Placeholder for Products Management (AJAX, Search, Filter, Pagination) -->
    <div id="products-management" class="tab-content">
        <h2><?php echo __("Product Management"); ?></h2>
        <div class="product-controls">
            <div class="search-filter">
                <label for="product-search"><?php echo __("Search Products:"); ?></label>
                <input type="text" id="product-search" placeholder="<?php echo __("Product Name"); ?>...">

                <label for="category-filter"><?php echo __("Filter by Category:"); ?></label>
                <select id="category-filter">
                    <option value="all"><?php echo __("All Categories"); ?></option>
                    <!-- Categories will be loaded via AJAX -->
                </select>
            </div>
        </div>
        <div class="product-list">
            <table>
                <thead>
                    <tr>
                        <th><?php echo __("Product Name"); ?></th>
                        <th><?php echo __("Price"); ?></th>
                        <th><?php echo __("Stock"); ?></th>
                        <th><?php echo __("Actions"); ?></th>
                    </tr>
                </thead>
                <tbody id="product-table-body">
                    <!-- Product data will be loaded via AJAX -->
                    <tr>
                        <td>Product A</td>
                        <td>100 EGP</td>
                        <td>50</td>
                        <td>
                            <button class="btn btn-sm"><?php echo __("Edit"); ?></button>
                            <button class="btn btn-sm btn-danger"><?php echo __("Delete"); ?></button>
                        </td>
                    </tr>
                    <tr>
                        <td>Product B</td>
                        <td>250 EGP</td>
                        <td>20</td>
                        <td>
                            <button class="btn btn-sm"><?php echo __("Edit"); ?></button>
                            <button class="btn btn-sm btn-danger"><?php echo __("Delete"); ?></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="pagination">
            <button class="btn" id="prev-page"><?php echo __("Previous"); ?></button>
            <span id="page-info">Page 1 of 5</span>
            <button class="btn" id="next-page"><?php echo __("Next"); ?></button>
        </div>
    </div>

</div>

<script>
    // Global language variable for JavaScript
    const currentLang = "<?php echo $lang; ?>";

    function openTab(evt, tabName) {
        var i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tab-content");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }
        tablinks = document.getElementsByClassName("tab-button");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" active", "");
        }
        document.getElementById(tabName).style.display = "block";
        evt.currentTarget.className += " active";

        // If product management tab is opened, load products
        if (tabName === 'products-management') {
            loadProducts();
        }
    }

    // Basic client-side validation example (can be expanded)
    document.getElementById('account-form').addEventListener('submit', function(event) {
        let isValid = true;
        const vendorName = document.getElementById('vendor_name');
        const email = document.getElementById('email');
        const phone = document.getElementById('phone');

        if (vendorName.value.trim() === '') {
            document.getElementById('vendor_name_error').textContent = '<?php echo __("Vendor Name is required."); ?>';
            isValid = false;
        } else {
            document.getElementById('vendor_name_error').textContent = '';
        }

        if (email.value.trim() === '') {
            document.getElementById('email_error').textContent = '<?php echo __("Email is required."); ?>';
            isValid = false;
        } else if (!/^[\w-]+(?:\.[\w-]+)*@(?:[\w-]+\.)+[a-zA-Z]{2,7}$/.test(email.value)) {
            document.getElementById('email_error').textContent = '<?php echo __("Invalid email format."); ?>';
            isValid = false;
        } else {
            document.getElementById('email_error').textContent = '';
        }

        // Basic phone validation (can be improved with regex for specific formats)
        if (phone.value.trim() !== '' && !/^\+?[0-9]{7,15}$/.test(phone.value)) {
            document.getElementById('phone_error').textContent = '<?php echo __("Invalid phone number format."); ?>';
            isValid = false;
        } else {
            document.getElementById('phone_error').textContent = '';
        }

        if (!isValid) {
            event.preventDefault(); // Prevent form submission if validation fails
        }
    });

    document.getElementById('security-form').addEventListener('submit', function(event) {
        let isValid = true;
        const currentPassword = document.getElementById('current_password');
        const newPassword = document.getElementById('new_password');
        const confirmPassword = document.getElementById('confirm_password');

        if (currentPassword.value.trim() === '') {
            document.getElementById('current_password_error').textContent = '<?php echo __("Current password is required."); ?>';
            isValid = false;
        } else {
            document.getElementById('current_password_error').textContent = '';
        }

        if (newPassword.value.trim() === '') {
            document.getElementById('new_password_error').textContent = '<?php echo __("New password is required."); ?>';
            isValid = false;
        } else if (newPassword.value.length < 8) {
            document.getElementById('new_password_error').textContent = '<?php echo __("Password must be at least 8 characters long."); ?>';
            isValid = false;
        } else {
            document.getElementById('new_password_error').textContent = '';
        }

        if (confirmPassword.value.trim() === '') {
            document.getElementById('confirm_password_error').textContent = '<?php echo __("Confirm new password is required."); ?>';
            isValid = false;
        } else if (newPassword.value !== confirmPassword.value) {
            document.getElementById('confirm_password_error').textContent = '<?php echo __("Passwords do not match."); ?>';
            isValid = false;
        } else {
            document.getElementById('confirm_password_error').textContent = '';
        }

        if (!isValid) {
            event.preventDefault();
        }
    });

    // --- AJAX Functionality Placeholder ---
    function loadProducts(page = 1, searchTerm = '', category = 'all') {
        console.log(`Loading products: Page ${page}, Search: ${searchTerm}, Category: ${category}`);
        // In a real application, this would make an AJAX call to a PHP endpoint
        // Example:
        // fetch(`/api/vendor/products.php?page=${page}&search=${searchTerm}&category=${category}&lang=${currentLang}`)
        //     .then(response => response.json())
        //     .then(data => {
        //         // Update product table body with data.products
        //         // Update pagination controls with data.currentPage, data.totalPages
        //     })
        //     .catch(error => console.error('Error loading products:', error));

        // Simulate AJAX response
        const dummyProducts = [
            { name: 'Business Cards', price: '100 EGP', stock: 50 },
            { name: 'Flyers', price: '200 EGP', stock: 120 },
            { name: 'Brochures', price: '350 EGP', stock: 75 },
            { name: 'Posters', price: '150 EGP', stock: 90 },
        ];
        const productTableBody = document.getElementById('product-table-body');
        productTableBody.innerHTML = ''; // Clear existing products

        dummyProducts.forEach(product => {
            const row = productTableBody.insertRow();
            row.innerHTML = `
                <td>${product.name}</td>
                <td>${product.price}</td>
                <td>${product.stock}</td>
                <td>
                    <button class="btn btn-sm"><?php echo __("Edit"); ?></button>
                    <button class="btn btn-sm btn-danger"><?php echo __("Delete"); ?></button>
                </td>
            `;
        });
        document.getElementById('page-info').textContent = `Page ${page} of 5`;
    }

    // Event listeners for search, filter, pagination
    document.getElementById('product-search').addEventListener('input', function() {
        loadProducts(1, this.value, document.getElementById('category-filter').value);
    });

    document.getElementById('category-filter').addEventListener('change', function() {
        loadProducts(1, document.getElementById('product-search').value, this.value);
    });

    document.getElementById('prev-page').addEventListener('click', function() {
        // Logic to go to previous page
        console.log('Go to previous page');
    });

    document.getElementById('next-page').addEventListener('click', function() {
        // Logic to go to next page
        console.log('Go to next page');
    });

    // --- File Upload Handling Placeholder ---
    document.getElementById('business-form').addEventListener('submit', function(event) {
        // This form already has enctype="multipart/form-data"
        // PHP will handle the file upload via $_FILES superglobal
        // Client-side validation for file type/size can be added here
        const fileInput = document.getElementById('business_logo');
        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            const maxSize = 2 * 1024 * 1024; // 2MB

            if (!allowedTypes.includes(file.type)) {
                document.getElementById('business_logo_error').textContent = 'Invalid file type. Only JPG, PNG, GIF are allowed.';
                event.preventDefault();
            } else if (file.size > maxSize) {
                document.getElementById('business_logo_error').textContent = 'File size exceeds 2MB limit.';
                event.preventDefault();
            } else {
                document.getElementById('business_logo_error').textContent = '';
            }
        }
    });

    // Initialize the first tab as active on page load
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('account-preferences').style.display = 'block';
        // Add 'Product Management' tab to the list of tabs
        const settingsTabs = document.querySelector('.settings-tabs');
        const productTabButton = document.createElement('button');
        productTabButton.className = 'tab-button';
        productTabButton.setAttribute('onclick', 'openTab(event, \'products-management\')');
        productTabButton.textContent = '<?php echo __("Product Management"); ?>';
        settingsTabs.appendChild(productTabButton);
    });
</script>

<?php
include '../footer.php';
?>