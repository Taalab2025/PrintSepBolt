<?php
session_start();
require_once 'config.php';

// Determine language and direction
$lang = isset($_GET['lang']) && $_GET['lang'] == 'ar' ? 'ar' : 'en';
$dir = ($lang == 'ar') ? 'rtl' : 'ltr';

$vendor_id = 1; // Assuming a logged-in vendor with ID 1 for demonstration
$business_name = $email = $phone = $address = $description = $logo_path = "";
$business_name_err = $email_err = $phone_err = $address_err = $description_err = $logo_err = "";
$password_err = $confirm_password_err = "";
$success_message = $error_message = "";

// Fetch vendor data
$sql = "SELECT business_name, email, phone, address, description, logo_path FROM vendors WHERE id = ?";
if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $vendor_id;
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) == 1) {
            mysqli_stmt_bind_result($stmt, $business_name, $email, $phone, $address, $description, $logo_path);
            mysqli_stmt_fetch($stmt);
        }
    }
    mysqli_stmt_close($stmt);
}

// Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_profile"])) {
    // CSRF protection
    if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] !== $_SESSION["csrf_token"]) {
        $error_message = "CSRF token validation failed.";
    } else {
        // Validate business name
        if (empty(trim($_POST["business_name"]))) {
            $business_name_err = "Please enter your business name.";
        } else {
            $business_name = sanitize_input($_POST["business_name"]);
        }

        // Validate email
        if (empty(trim($_POST["email"]))) {
            $email_err = "Please enter your email.";
        } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
            $email_err = "Invalid email format.";
        } else {
            $email = sanitize_input($_POST["email"]);
        }

        // Validate phone (simple validation)
        $phone = sanitize_input($_POST["phone"]);

        // Validate address
        $address = sanitize_input($_POST["address"]);

        // Validate description
        $description = sanitize_input($_POST["description"]);

        // Handle file upload for logo
        if (isset($_FILES["logo"]) && $_FILES["logo"]["error"] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $max_size = 2 * 1024 * 1024; // 2MB

            if (!in_array($_FILES["logo"]["type"], $allowed_types)) {
                $logo_err = "Only JPG, PNG, and GIF files are allowed.";
            } elseif ($_FILES["logo"]["size"] > $max_size) {
                $logo_err = "File size must be less than 2MB.";
            } else {
                $target_dir = "uploads/logos/";
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                $file_extension = pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION);
                $new_file_name = uniqid("logo_") . "." . $file_extension;
                $target_file = $target_dir . $new_file_name;

                if (move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file)) {
                    $logo_path = $target_file;
                } else {
                    $logo_err = "Error uploading your file.";
                }
            }
        }

        // Check input errors before updating in database
        if (empty($business_name_err) && empty($email_err) && empty($phone_err) && empty($address_err) && empty($description_err) && empty($logo_err)) {
            $sql = "UPDATE vendors SET business_name = ?, email = ?, phone = ?, address = ?, description = ?, logo_path = ? WHERE id = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "ssssssi", $param_business_name, $param_email, $param_phone, $param_address, $param_description, $param_logo_path, $param_id);
                $param_business_name = $business_name;
                $param_email = $email;
                $param_phone = $phone;
                $param_address = $address;
                $param_description = $description;
                $param_logo_path = $logo_path;
                $param_id = $vendor_id;

                if (mysqli_stmt_execute($stmt)) {
                    $success_message = "Profile updated successfully.";
                } else {
                    $error_message = "Something went wrong. Please try again later.";
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Handle password update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_password"])) {
    // CSRF protection
    if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] !== $_SESSION["csrf_token"]) {
        $error_message = "CSRF token validation failed.";
    } else {
        // Validate new password
        if (empty(trim($_POST["password"]))) {
            $password_err = "Please enter a new password.";
        } elseif (strlen(trim($_POST["password"])) < 6) {
            $password_err = "Password must have at least 6 characters.";
        } else {
            $password = trim($_POST["password"]);
        }

        // Validate confirm password
        if (empty(trim($_POST["confirm_password"]))) {
            $confirm_password_err = "Please confirm the new password.";
        } else {
            $confirm_password = trim($_POST["confirm_password"]);
            if (empty($password_err) && ($password != $confirm_password)) {
                $confirm_password_err = "Password did not match.";
            }
        }

        // Check input errors before updating in database
        if (empty($password_err) && empty($confirm_password_err)) {
            $sql = "UPDATE vendors SET password = ? WHERE id = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "si", $param_password, $param_id);
                $param_password = password_hash($password, PASSWORD_DEFAULT); // Creates a password hash
                $param_id = $vendor_id;

                if (mysqli_stmt_execute($stmt)) {
                    $success_message = "Password updated successfully.";
                } else {
                    $error_message = "Something went wrong. Please try again later.";
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Close connection
mysqli_close($link);

// Translation array (simplified for demonstration)
$translations = [
    'en' => [
        'page_title' => 'Vendor Profile - PrintHub Egypt',
        'dashboard' => 'Dashboard',
        'orders' => 'Orders',
        'products' => 'Products',
        'settings' => 'Settings',
        'logout' => 'Logout',
        'vendor_profile' => 'Vendor Profile',
        'business_information' => 'Business Information',
        'business_name' => 'Business Name:',
        'email' => 'Email:',
        'phone' => 'Phone:',
        'address' => 'Address:',
        'description' => 'Description:',
        'logo' => 'Business Logo:',
        'save_changes' => 'Save Changes',
        'account_settings' => 'Account Settings',
        'new_password' => 'New Password:',
        'confirm_password' => 'Confirm Password:',
        'update_password' => 'Update Password',
        'dashboard_overview' => 'Dashboard Overview',
        'total_orders' => 'Total Orders',
        'pending_orders' => 'Pending Orders',
        'revenue' => 'Revenue',
        'recent_products' => 'Recent Products',
        'product_name' => 'Product Name',
        'category' => 'Category',
        'price' => 'Price',
        'status' => 'Status',
        'actions' => 'Actions',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'all_rights_reserved' => 'All rights reserved.',
        'profile_updated_successfully' => 'Profile updated successfully.',
        'password_updated_successfully' => 'Password updated successfully.',
        'csrf_token_failed' => 'CSRF token validation failed.',
        'something_went_wrong' => 'Something went wrong. Please try again later.',
        'enter_business_name' => 'Please enter your business name.',
        'enter_email' => 'Please enter your email.',
        'invalid_email' => 'Invalid email format.',
        'enter_new_password' => 'Please enter a new password.',
        'password_min_chars' => 'Password must have at least 6 characters.',
        'confirm_new_password' => 'Please confirm the new password.',
        'password_not_match' => 'Password did not match.',
        'only_image_files' => 'Only JPG, PNG, and GIF files are allowed.',
        'file_size_limit' => 'File size must be less than 2MB.',
        'error_uploading_file' => 'Error uploading your file.',
    ],
    'ar' => [
        'page_title' => 'ملف تعريف البائع - برنت هب مصر',
        'dashboard' => 'لوحة التحكم',
        'orders' => 'الطلبات',
        'products' => 'المنتجات',
        'settings' => 'الإعدادات',
        'logout' => 'تسجيل الخروج',
        'vendor_profile' => 'ملف تعريف البائع',
        'business_information' => 'معلومات العمل',
        'business_name' => 'اسم العمل:',
        'email' => 'البريد الإلكتروني:',
        'phone' => 'الهاتف:',
        'address' => 'العنوان:',
        'description' => 'الوصف:',
        'logo' => 'شعار العمل:',
        'save_changes' => 'حفظ التغييرات',
        'account_settings' => 'إعدادات الحساب',
        'new_password' => 'كلمة المرور الجديدة:',
        'confirm_password' => 'تأكيد كلمة المرور:',
        'update_password' => 'تحديث كلمة المرور',
        'dashboard_overview' => 'نظرة عامة على لوحة التحكم',
        'total_orders' => 'إجمالي الطلبات',
        'pending_orders' => 'الطلبات المعلقة',
        'revenue' => 'الإيرادات',
        'recent_products' => 'المنتجات الأخيرة',
        'product_name' => 'اسم المنتج',
        'category' => 'الفئة',
        'price' => 'السعر',
        'status' => 'الحالة',
        'actions' => 'الإجراءات',
        'edit' => 'تعديل',
        'delete' => 'حذف',
        'all_rights_reserved' => 'جميع الحقوق محفوظة.',
        'profile_updated_successfully' => 'تم تحديث الملف الشخصي بنجاح.',
        'password_updated_successfully' => 'تم تحديث كلمة المرور بنجاح.',
        'csrf_token_failed' => 'فشل التحقق من رمز CSRF.',
        'something_went_wrong' => 'حدث خطأ ما. الرجاء المحاولة مرة أخرى لاحقًا.',
        'enter_business_name' => 'الرجاء إدخال اسم عملك.',
        'enter_email' => 'الرجاء إدخال بريدك الإلكتروني.',
        'invalid_email' => 'صيغة البريد الإلكتروني غير صالحة.',
        'enter_new_password' => 'الرجاء إدخال كلمة مرور جديدة.',
        'password_min_chars' => 'يجب أن تتكون كلمة المرور من 6 أحرف على الأقل.',
        'confirm_new_password' => 'الرجاء تأكيد كلمة المرور الجديدة.',
        'password_not_match' => 'كلمة المرور غير متطابقة.',
        'only_image_files' => 'يُسمح فقط بملفات JPG و PNG و GIF.',
        'file_size_limit' => 'يجب أن يكون حجم الملف أقل من 2 ميجابايت.',
        'error_uploading_file' => 'خطأ في تحميل ملفك.',
    ]
];

function __($key, $lang) {
    global $translations;
    return isset($translations[$lang][$key]) ? $translations[$lang][$key] : $key;
}

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __("page_title", $lang); ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="vendor_profile.css"> <!-- Page-specific CSS -->
</head>
<body>
    <header>
        <nav>
            <!-- Professional navigation will go here -->
            <div class="logo">PrintHub Egypt</div>
            <ul class="nav-links">
                <li><a href="#"><?php echo __("dashboard", $lang); ?></a></li>
                <li><a href="#"><?php echo __("orders", $lang); ?></a></li>
                <li><a href="#"><?php echo __("products", $lang); ?></a></li>
                <li><a href="#"><?php echo __("settings", $lang); ?></a></li>
                <li><a href="#"><?php echo __("logout", $lang); ?></a></li>
            </ul>
            <div class="lang-switcher">
                <a href="?lang=en" class="lang-en">EN</a> | <a href="?lang=ar" class="lang-ar">AR</a>
            </div>
        </nav>
    </header>

    <main class="container">
        <h1><?php echo __("vendor_profile", $lang); ?></h1>

        <?php if (!empty($success_message)): ?>
            <div class="alert success"><?php echo __($success_message, $lang); ?></div>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <div class="alert error"><?php echo __($error_message, $lang); ?></div>
        <?php endif; ?>

        <section class="profile-info card">
            <h2><?php echo __("business_information", $lang); ?></h2>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?lang=' . $lang; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION["csrf_token"]; ?>">
                <div class="form-group <?php echo (!empty($business_name_err)) ? 'has-error' : ''; ?>">
                    <label for="business_name"><?php echo __("business_name", $lang); ?></label>
                    <input type="text" id="business_name" name="business_name" value="<?php echo htmlspecialchars($business_name); ?>" required>
                    <span class="help-block"><?php echo __($business_name_err, $lang); ?></span>
                </div>
                <div class="form-group <?php echo (!empty($email_err)) ? 'has-error' : ''; ?>">
                    <label for="email"><?php echo __("email", $lang); ?></label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                    <span class="help-block"><?php echo __($email_err, $lang); ?></span>
                </div>
                <div class="form-group <?php echo (!empty($phone_err)) ? 'has-error' : ''; ?>">
                    <label for="phone"><?php echo __("phone", $lang); ?></label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
                    <span class="help-block"><?php echo __($phone_err, $lang); ?></span>
                </div>
                <div class="form-group <?php echo (!empty($address_err)) ? 'has-error' : ''; ?>">
                    <label for="address"><?php echo __("address", $lang); ?></label>
                    <textarea id="address" name="address"><?php echo htmlspecialchars($address); ?></textarea>
                    <span class="help-block"><?php echo __($address_err, $lang); ?></span>
                </div>
                <div class="form-group <?php echo (!empty($description_err)) ? 'has-error' : ''; ?>">
                    <label for="description"><?php echo __("description", $lang); ?></label>
                    <textarea id="description" name="description"><?php echo htmlspecialchars($description); ?></textarea>
                    <span class="help-block"><?php echo __($description_err, $lang); ?></span>
                </div>
                <div class="form-group <?php echo (!empty($logo_err)) ? 'has-error' : ''; ?>">
                    <label for="logo"><?php echo __("logo", $lang); ?></label>
                    <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/gif">
                    <?php if (!empty($logo_path)): ?>
                        <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Business Logo" style="max-width: 100px; margin-top: 10px;">
                    <?php endif; ?>
                    <span class="help-block"><?php echo __($logo_err, $lang); ?></span>
                </div>
                <button type="submit" name="update_profile" class="btn-primary"><?php echo __("save_changes", $lang); ?></button>
            </form>
        </section>

        <section class="settings card">
            <h2><?php echo __("account_settings", $lang); ?></h2>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?lang=' . $lang; ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION["csrf_token"]; ?>">
                <div class="form-group <?php echo (!empty($password_err)) ? 'has-error' : ''; ?>">
                    <label for="password"><?php echo __("new_password", $lang); ?></label>
                    <input type="password" id="password" name="password">
                    <span class="help-block"><?php echo __($password_err, $lang); ?></span>
                </div>
                <div class="form-group <?php echo (!empty($confirm_password_err)) ? 'has-error' : ''; ?>">
                    <label for="confirm_password"><?php echo __("confirm_password", $lang); ?></label>
                    <input type="password" id="confirm_password" name="confirm_password">
                    <span class="help-block"><?php echo __($confirm_password_err, $lang); ?></span>
                </div>
                <button type="submit" name="update_password" class="btn-secondary"><?php echo __("update_password", $lang); ?></button>
            </form>
        </section>

        <!-- Placeholder for Dashboard Widgets/Statistics -->
        <section class="dashboard-widgets card">
            <h2><?php echo __("dashboard_overview", $lang); ?></h2>
            <div class="widget">
                <h3><?php echo __("total_orders", $lang); ?></h3>
                <p>125</p>
            </div>
            <div class="widget">
                <h3><?php echo __("pending_orders", $lang); ?></h3>
                <p>12</p>
            </div>
            <div class="widget">
                <h3><?php echo __("revenue", $lang); ?></h3>
                <p>EGP 15,000</p>
            </div>
        </section>

        <!-- Placeholder for Data Table -->
        <section class="data-table card">
            <h2><?php echo __("recent_products", $lang); ?></h2>
            <table>
                <thead>
                    <tr>
                        <th><?php echo __("product_name", $lang); ?></th>
                        <th><?php echo __("category", $lang); ?></th>
                        <th><?php echo __("price", $lang); ?></th>
                        <th><?php echo __("status", $lang); ?></th>
                        <th><?php echo __("actions", $lang); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Business Cards</td>
                        <td>Stationery</td>
                        <td>EGP 150</td>
                        <td>Active</td>
                        <td><button><?php echo __("edit", $lang); ?></button> <button><?php echo __("delete", $lang); ?></button></td>
                    </tr>
                    <tr>
                        <td>Flyers A5</td>
                        <td>Marketing</td>
                        <td>EGP 300</td>
                        <td>Active</td>
                        <td><button><?php echo __("edit", $lang); ?></button> <button><?php echo __("delete", $lang); ?></button></td>
                    </tr>
                </tbody>
            </table>
        </section>

    </main>

    <footer>
        <!-- Professional footer will go here -->
        <p>&copy; 2025 PrintHub Egypt. <?php echo __("all_rights_reserved", $lang); ?></p>
    </footer>

    <script src="../assets/js/main.js"></script> <!-- Main JS -->
    <script src="vendor_profile.js"></script> <!-- Page-specific JS -->
</body>
</html>
