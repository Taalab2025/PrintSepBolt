<?php
// Start session for CSRF protection and other session-based data
session_start();

// Include necessary configuration and utility files
require_once '../config/config.php'; // Database connection, constants, etc.
require_once '../includes/functions.php'; // Helper functions

// Initialize variables for form data and errors
$errors = [];
$formData = [
    'vendor_name' => '',
    'email' => '',
    'password' => '',
    'confirm_password' => '',
    'phone_number' => '',
    'address' => '',
    'city' => '',
    'country' => '',
    'business_type' => '',
    'company_registration_number' => '',
    'tax_id_number' => '',
    'bank_name' => '',
    'account_number' => '',
    'iban' => '',
    'swift_code' => '',
];

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        // Sanitize and retrieve form data
        foreach ($formData as $key => $value) {
            if (isset($_POST[$key])) {
                $formData[$key] = sanitize_input($_POST[$key]);
            }
        }

        // Specific validation rules
        if (empty($formData['vendor_name'])) {
            $errors[] = 'Vendor/Company Name is required.';
        }
        if (!validate_email($formData['email'])) {
            $errors[] = 'Invalid email format.';
        }
        if (empty($formData['password'])) {
            $errors[] = 'Password is required.';
        } elseif (!validate_password($formData['password'])) {
            $errors[] = 'Password must be at least 8 characters long and contain at least one uppercase letter, one lowercase letter, and one number.';
        }
        if ($formData['password'] !== $formData['confirm_password']) {
            $errors[] = 'Passwords do not match.';
        }
        if (empty($formData['phone_number'])) {
            $errors[] = 'Phone Number is required.';
        }
        if (empty($formData['address'])) {
            $errors[] = 'Address is required.';
        }
        if (empty($formData['city'])) {
            $errors[] = 'City is required.';
        }
        if (empty($formData['country'])) {
            $errors[] = 'Country is required.';
        }
        if (empty($formData['business_type'])) {
            $errors[] = 'Business Type is required.';
        }

        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM vendors WHERE email = ?");
        $stmt->bind_param("s", $formData['email']);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'This email is already registered.';
        }
        $stmt->close();

        $dest_path = null;
        // File upload handling (for business license)
        if (isset($_FILES['business_license_upload']) && $_FILES['business_license_upload']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['business_license_upload']['tmp_name'];
            $fileName = $_FILES['business_license_upload']['name'];
            $fileSize = $_FILES['business_license_upload']['size'];
            $fileType = $_FILES['business_license_upload']['type'];
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));

            $allowedfileExtensions = array('jpg', 'png', 'pdf');
            if (!in_array($fileExtension, $allowedfileExtensions)) {
                $errors[] = 'Invalid file type for business license. Only JPG, PNG, PDF are allowed.';
            }
            if ($fileSize > 5 * 1024 * 1024) { // 5MB max size
                $errors[] = 'Business license file size exceeds 5MB.';
            }

            if (empty($errors)) {
                $uploadFileDir = '../uploads/licenses/';
                if (!is_dir($uploadFileDir)) {
                    mkdir($uploadFileDir, 0777, true);
                }
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                $dest_path = $uploadFileDir . $newFileName;

                if (!move_uploaded_file($fileTmpPath, $dest_path)) {
                    $errors[] = 'There was an error moving the uploaded file.';
                }
            }
        } else if (isset($_FILES['business_license_upload']) && $_FILES['business_license_upload']['error'] !== UPLOAD_ERR_NO_FILE) {
            $errors[] = 'Error uploading business license: ' . $_FILES['business_license_upload']['error'];
        }

        // If no errors, proceed with database insertion
        if (empty($errors)) {
            $hashed_password = password_hash_create($formData['password']);

            $stmt = $conn->prepare("INSERT INTO vendors (vendor_name, email, password, phone_number, address, city, country, business_type, company_registration_number, tax_id_number, bank_name, account_number, iban, swift_code, business_license_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssssssssssss", 
                $formData['vendor_name'], 
                $formData['email'], 
                $hashed_password, 
                $formData['phone_number'], 
                $formData['address'], 
                $formData['city'], 
                $formData['country'], 
                $formData['business_type'], 
                $formData['company_registration_number'], 
                $formData['tax_id_number'], 
                $formData['bank_name'], 
                $formData['account_number'], 
                $formData['iban'], 
                $formData['swift_code'], 
                $dest_path
            );

            if ($stmt->execute()) {
                $_SESSION['success_message'] = 'Registration successful! Your application is pending approval.';
                header('Location: registration_success.php');
                exit();
            } else {
                $errors[] = 'Database error: ' . $stmt->error;
            }
            $stmt->close();
        }
    }
}

// Determine language and direction (for bilingual support)
$lang = isset($_GET['lang']) && $_GET['lang'] === 'ar' ? 'ar' : 'en';
$direction = $lang === 'ar' ? 'rtl' : 'ltr';

// Page title and meta description
$pageTitle = $lang === 'ar' ? 'تسجيل بائع جديد - PrintHub Egypt' : 'Vendor Registration - PrintHub Egypt';
$metaDescription = $lang === 'ar' ? 'سجل كبائع في PrintHub Egypt وانضم إلى سوق الطباعة الرائد.' : 'Register as a vendor on PrintHub Egypt and join the leading printing marketplace.';

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <meta name="description" content="<?php echo $metaDescription; ?>">
    <link rel="stylesheet" href="../assets/css/main.css"> <!-- Main CSS for global styles -->
    <link rel="stylesheet" href="../assets/css/vendor-registration.css"> <!-- Page-specific styles -->
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts (e.g., Roboto, Noto Sans Arabic) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@400;700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <div class="logo">
                <a href="/">PrintHub Egypt</a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="/" class="nav-link"><?php echo $lang === 'ar' ? 'الرئيسية' : 'Home'; ?></a></li>
                    <li><a href="/public/login.php" class="nav-link"><?php echo $lang === 'ar' ? 'تسجيل الدخول' : 'Login'; ?></a></li>
                    <li><a href="/public/register.php" class="nav-link"><?php echo $lang === 'ar' ? 'التسجيل' : 'Register'; ?></a></li>
                    <li><a href="?lang=en" class="lang-switcher <?php echo $lang === 'en' ? 'active' : ''; ?>">EN</a></li>
                    <li><a href="?lang=ar" class="lang-switcher <?php echo $lang === 'ar' ? 'active' : ''; ?>">AR</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <section class="vendor-registration-section">
                <h1 class="section-title"><?php echo $lang === 'ar' ? 'تسجيل بائع جديد' : 'Vendor Registration'; ?></h1>
                <p class="section-description"><?php echo $lang === 'ar' ? 'انضم إلى PrintHub Egypt كبائع وابدأ في بيع خدمات الطباعة الخاصة بك.' : 'Join PrintHub Egypt as a vendor and start selling your printing services.'; ?></p>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form action="vendor_registration.php" method="POST" class="registration-form" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                    <!-- Personal Information -->
                    <fieldset class="form-fieldset">
                        <legend class="fieldset-legend"><?php echo $lang === 'ar' ? 'المعلومات الشخصية' : 'Personal Information'; ?></legend>
                        <div class="form-group">
                            <label for="vendor_name"><?php echo $lang === 'ar' ? 'اسم البائع / الشركة' : 'Vendor / Company Name'; ?> <span class="required">*</span></label>
                            <input type="text" id="vendor_name" name="vendor_name" value="<?php echo htmlspecialchars($formData['vendor_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email"><?php echo $lang === 'ar' ? 'البريد الإلكتروني' : 'Email'; ?> <span class="required">*</span></label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($formData['email']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="password"><?php echo $lang === 'ar' ? 'كلمة المرور' : 'Password'; ?> <span class="required">*</span></label>
                            <input type="password" id="password" name="password" required>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password"><?php echo $lang === 'ar' ? 'تأكيد كلمة المرور' : 'Confirm Password'; ?> <span class="required">*</span></label>
                            <input type="password" id="confirm_password" name="confirm_password" required>
                        </div>
                        <div class="form-group">
                            <label for="phone_number"><?php echo $lang === 'ar' ? 'رقم الهاتف' : 'Phone Number'; ?> <span class="required">*</span></label>
                            <input type="tel" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($formData['phone_number']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="address"><?php echo $lang === 'ar' ? 'العنوان' : 'Address'; ?> <span class="required">*</span></label>
                            <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($formData['address']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="city"><?php echo $lang === 'ar' ? 'المدينة' : 'City'; ?> <span class="required">*</span></label>
                            <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($formData['city']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="country"><?php echo $lang === 'ar' ? 'الدولة' : 'Country'; ?> <span class="required">*</span></label>
                            <input type="text" id="country" name="country" value="<?php echo htmlspecialchars($formData['country']); ?>" required>
                        </div>
                    </fieldset>

                    <!-- Business Information -->
                    <fieldset class="form-fieldset">
                        <legend class="fieldset-legend"><?php echo $lang === 'ar' ? 'معلومات العمل' : 'Business Information'; ?></legend>
                        <div class="form-group">
                            <label for="business_type"><?php echo $lang === 'ar' ? 'نوع العمل' : 'Business Type'; ?> <span class="required">*</span></label>
                            <select id="business_type" name="business_type" required>
                                <option value=""><?php echo $lang === 'ar' ? 'اختر نوع العمل' : 'Select Business Type'; ?></option>
                                <option value="individual" <?php echo $formData['business_type'] === 'individual' ? 'selected' : ''; ?>><?php echo $lang === 'ar' ? 'فردي' : 'Individual'; ?></option>
                                <option value="company" <?php echo $formData['business_type'] === 'company' ? 'selected' : ''; ?>><?php echo $lang === 'ar' ? 'شركة' : 'Company'; ?></option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="company_registration_number"><?php echo $lang === 'ar' ? 'رقم تسجيل الشركة' : 'Company Registration Number'; ?></label>
                            <input type="text" id="company_registration_number" name="company_registration_number" value="<?php echo htmlspecialchars($formData['company_registration_number']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="tax_id_number"><?php echo $lang === 'ar' ? 'الرقم الضريبي' : 'Tax ID Number'; ?></label>
                            <input type="text" id="tax_id_number" name="tax_id_number" value="<?php echo htmlspecialchars($formData['tax_id_number']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="business_license_upload"><?php echo $lang === 'ar' ? 'تحميل رخصة العمل' : 'Business License Upload'; ?></label>
                            <input type="file" id="business_license_upload" name="business_license_upload" accept=".pdf,.jpg,.png">
                        </div>
                    </fieldset>

                    <!-- Banking Information -->
                    <fieldset class="form-fieldset">
                        <legend class="fieldset-legend"><?php echo $lang === 'ar' ? 'المعلومات المصرفية' : 'Banking Information'; ?></legend>
                        <div class="form-group">
                            <label for="bank_name"><?php echo $lang === 'ar' ? 'اسم البنك' : 'Bank Name'; ?></label>
                            <input type="text" id="bank_name" name="bank_name" value="<?php echo htmlspecialchars($formData['bank_name']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="account_number"><?php echo $lang === 'ar' ? 'رقم الحساب' : 'Account Number'; ?></label>
                            <input type="text" id="account_number" name="account_number" value="<?php echo htmlspecialchars($formData['account_number']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="iban"><?php echo $lang === 'ar' ? 'رقم الحساب المصرفي الدولي (IBAN)' : 'IBAN'; ?></label>
                            <input type="text" id="iban" name="iban" value="<?php echo htmlspecialchars($formData['iban']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="swift_code"><?php echo $lang === 'ar' ? 'رمز سويفت (SWIFT Code)' : 'SWIFT Code'; ?></label>
                            <input type="text" id="swift_code" name="swift_code" value="<?php echo htmlspecialchars($formData['swift_code']); ?>">
                        </div>
                    </fieldset>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><?php echo $lang === 'ar' ? 'تسجيل' : 'Register'; ?></button>
                        <button type="reset" class="btn btn-secondary"><?php echo $lang === 'ar' ? 'إعادة تعيين' : 'Reset'; ?></button>
                    </div>
                </form>
            </section>
        </div>
    </main>

    <footer class="main-footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> PrintHub Egypt. <?php echo $lang === 'ar' ? 'جميع الحقوق محفوظة.' : 'All rights reserved.'; ?></p>
            <div class="footer-links">
                <a href="#"><?php echo $lang === 'ar' ? 'سياسة الخصوصية' : 'Privacy Policy'; ?></a>
                <a href="#"><?php echo $lang === 'ar' ? 'شروط الخدمة' : 'Terms of Service'; ?></a>
            </div>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script> <!-- Main JS for global scripts -->
    <script src="../assets/js/vendor-registration.js"></script> <!-- Page-specific scripts -->
</body>
</html>
