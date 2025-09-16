<?php
session_start();
include 'config.php'; // Assuming a config file for DB connection and other settings
// include 'auth.php'; // Assuming an authentication file - placeholder for now

// Language switching logic
$lang = isset($_GET['lang']) ? $_GET['lang'] : 'en';

// CSRF token generation and validation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$response = ['status' => 'error', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF token validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $response['message'] = ($lang == 'ar' ? 'خطأ: رمز CSRF غير صالح.' : 'Error: Invalid CSRF token.');
    } else {
        // Input validation
        $errors = [];

        $business_name = filter_input(INPUT_POST, 'business_name', FILTER_SANITIZE_STRING);
        $business_type = filter_input(INPUT_POST, 'business_type', FILTER_SANITIZE_STRING);
        $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING);
        $city = filter_input(INPUT_POST, 'city', FILTER_SANITIZE_STRING);
        $country = filter_input(INPUT_POST, 'country', FILTER_SANITIZE_STRING);
        $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $website = filter_input(INPUT_POST, 'website', FILTER_SANITIZE_URL);
        $contact_person = filter_input(INPUT_POST, 'contact_person', FILTER_SANITIZE_STRING);
        $contact_person_title = filter_input(INPUT_POST, 'contact_person_title', FILTER_SANITIZE_STRING);

        if (empty($business_name)) $errors[] = ($lang == 'ar' ? 'اسم العمل مطلوب.' : 'Business Name is required.');
        if (empty($business_type)) $errors[] = ($lang == 'ar' ? 'نوع العمل مطلوب.' : 'Business Type is required.');
        if (empty($address)) $errors[] = ($lang == 'ar' ? 'العنوان مطلوب.' : 'Address is required.');
        if (empty($city)) $errors[] = ($lang == 'ar' ? 'المدينة مطلوبة.' : 'City is required.');
        if (empty($country)) $errors[] = ($lang == 'ar' ? 'البلد مطلوب.' : 'Country is required.');
        if (empty($phone) || !preg_match('/^[0-9]{10,}$/', $phone)) $errors[] = ($lang == 'ar' ? 'رقم هاتف صالح مطلوب.' : 'Valid Phone Number is required.');
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = ($lang == 'ar' ? 'عنوان بريد إلكتروني صالح مطلوب.' : 'Valid Email Address is required.');
        if (empty($contact_person)) $errors[] = ($lang == 'ar' ? 'شخص الاتصال مطلوب.' : 'Contact Person is required.');

        // File upload handling
        $business_license_path = null;
        if (isset($_FILES['business_license']) && $_FILES['business_license']['error'] === UPLOAD_ERR_OK) {
            $file_tmp_path = $_FILES['business_license']['tmp_name'];
            $file_name = $_FILES['business_license']['name'];
            $file_size = $_FILES['business_license']['size'];
            $file_type = $_FILES['business_license']['type'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            $allowed_ext = ['pdf'];
            $max_size = 2 * 1024 * 1024; // 2MB

            if (!in_array($file_ext, $allowed_ext)) {
                $errors[] = ($lang == 'ar' ? 'ملف رخصة العمل يجب أن يكون بصيغة PDF.' : 'Business license file must be a PDF.');
            }
            if ($file_size > $max_size) {
                $errors[] = ($lang == 'ar' ? 'حجم ملف رخصة العمل يجب أن يكون أقل من 2 ميجابايت.' : 'Business license file size must be less than 2MB.');
            }

            if (empty($errors)) {
                $upload_dir = 'uploads/licenses/'; // Ensure this directory exists and is writable
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                $business_license_path = $upload_dir . uniqid('license_') . '.' . $file_ext;
                if (!move_uploaded_file($file_tmp_path, $business_license_path)) {
                    $errors[] = ($lang == 'ar' ? 'فشل في تحميل ملف رخصة العمل.' : 'Failed to upload business license file.');
                }
            }
        }

        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO vendors (business_name, business_type, address, city, country, phone, email, website, contact_person, contact_person_title, business_license_path, registration_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
                $stmt->execute([
                    $business_name,
                    $business_type,
                    $address,
                    $city,
                    $country,
                    $phone,
                    $email,
                    $website,
                    $contact_person,
                    $contact_person_title,
                    $business_license_path
                ]);

                $response['status'] = 'success';
                $response['message'] = ($lang == 'ar' ? 'تم تسجيل عملك بنجاح!' : 'Your business has been registered successfully!');
                // Regenerate CSRF token after successful submission to prevent resubmission
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                $response['new_csrf_token'] = $_SESSION['csrf_token'];

            } catch (PDOException $e) {
                $response['message'] = ($lang == 'ar' ? 'خطأ في قاعدة البيانات: ' : 'Database error: ') . $e->getMessage();
            }
        } else {
            $response['message'] = implode('<br>', $errors);
        }
    }
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo ($lang == 'ar' ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($lang == 'ar' ? 'تسجيل الموردين' : 'Vendor Registration'); ?> - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css"> <!-- Assuming main.css is in assets/css relative to public/ -->
    <link rel="stylesheet" href="../assets/css/vendor-registration.css"> <!-- Specific CSS for this page -->
    <!-- Add other common CSS files here -->
</head>
<body>
    <header>
        <!-- Placeholder for common header content (logo, language switcher, login/logout) -->
        <nav>
            <ul>
                <li><a href="index.php?lang=<?php echo $lang; ?>"><?php echo ($lang == 'ar' ? 'الرئيسية' : 'Home'); ?></a></li>
                <li><a href="about.php?lang=<?php echo $lang; ?>"><?php echo ($lang == 'ar' ? 'عنا' : 'About Us'); ?></a></li>
                <li><a href="contact.php?lang=<?php echo $lang; ?>"><?php echo ($lang == 'ar' ? 'اتصل بنا' : 'Contact'); ?></a></li>
                <li><a href="vendor-registration.php?lang=<?php echo $lang; ?>"><?php echo ($lang == 'ar' ? 'تسجيل الموردين' : 'Vendor Registration'); ?></a></li>
                <!-- Language Switcher -->
                <li><a href="<?php echo basename($_SERVER['PHP_SELF']); ?>?lang=<?php echo ($lang == 'ar' ? 'en' : 'ar'); ?>"><?php echo ($lang == 'ar' ? 'English' : 'العربية'); ?></a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h1><?php echo ($lang == 'ar' ? 'تسجيل الموردين' : 'Vendor Registration'); ?></h1>
        <p><?php echo ($lang == 'ar' ? 'يرجى ملء النموذج أدناه لتسجيل عملك كمورد.' : 'Please fill out the form below to register your business as a vendor.'); ?></p>

        <div id="responseMessage" class="response-message"></div>

        <form id="vendorRegistrationForm" action="" method="POST" enctype="multipart/form-data">
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

            <!-- Business Information -->
            <fieldset>
                <legend><?php echo ($lang == 'ar' ? 'معلومات العمل' : 'Business Information'); ?></legend>

                <div class="form-group">
                    <label for="business_name"><?php echo ($lang == 'ar' ? 'اسم العمل' : 'Business Name'); ?>:</label>
                    <input type="text" id="business_name" name="business_name" required value="<?php echo isset($business_name) ? htmlspecialchars($business_name) : ''; ?>">
                    <span class="error-message" id="business_name_error"></span>
                </div>

                <div class="form-group">
                    <label for="business_type"><?php echo ($lang == 'ar' ? 'نوع العمل' : 'Business Type'); ?>:</label>
                    <select id="business_type" name="business_type" required>
                        <option value=""><?php echo ($lang == 'ar' ? 'اختر نوع العمل' : 'Select Business Type'); ?></option>
                        <option value="manufacturer" <?php echo (isset($business_type) && $business_type == 'manufacturer') ? 'selected' : ''; ?>><?php echo ($lang == 'ar' ? 'مصنع' : 'Manufacturer'); ?></option>
                        <option value="supplier" <?php echo (isset($business_type) && $business_type == 'supplier') ? 'selected' : ''; ?>><?php echo ($lang == 'ar' ? 'مورد' : 'Supplier'); ?></option>
                        <option value="service_provider" <?php echo (isset($business_type) && $business_type == 'service_provider') ? 'selected' : ''; ?>><?php echo ($lang == 'ar' ? 'مقدم خدمة' : 'Service Provider'); ?></option>
                        <option value="other" <?php echo (isset($business_type) && $business_type == 'other') ? 'selected' : ''; ?>><?php echo ($lang == 'ar' ? 'أخرى' : 'Other'); ?></option>
                    </select>
                    <span class="error-message" id="business_type_error"></span>
                </div>

                <div class="form-group">
                    <label for="address"><?php echo ($lang == 'ar' ? 'العنوان' : 'Address'); ?>:</label>
                    <input type="text" id="address" name="address" required value="<?php echo isset($address) ? htmlspecialchars($address) : ''; ?>">
                    <span class="error-message" id="address_error"></span>
                </div>

                <div class="form-group">
                    <label for="city"><?php echo ($lang == 'ar' ? 'المدينة' : 'City'); ?>:</label>
                    <input type="text" id="city" name="city" required value="<?php echo isset($city) ? htmlspecialchars($city) : ''; ?>">
                    <span class="error-message" id="city_error"></span>
                </div>

                <div class="form-group">
                    <label for="country"><?php echo ($lang == 'ar' ? 'البلد' : 'Country'); ?>:</label>
                    <input type="text" id="country" name="country" value="<?php echo isset($country) ? htmlspecialchars($country) : 'Egypt'; ?>" required>
                    <span class="error-message" id="country_error"></span>
                </div>

                <div class="form-group">
                    <label for="phone"><?php echo ($lang == 'ar' ? 'رقم الهاتف' : 'Phone Number'); ?>:</label>
                    <input type="tel" id="phone" name="phone" pattern="[0-9]{10,}" title="Please enter a valid phone number (e.g., 01XXXXXXXXX)" required value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>">
                    <span class="error-message" id="phone_error"></span>
                </div>

                <div class="form-group">
                    <label for="email"><?php echo ($lang == 'ar' ? 'البريد الإلكتروني' : 'Email'); ?>:</label>
                    <input type="email" id="email" name="email" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                    <span class="error-message" id="email_error"></span>
                </div>

                <div class="form-group">
                    <label for="website"><?php echo ($lang == 'ar' ? 'الموقع الإلكتروني (اختياري)' : 'Website (Optional)'); ?>:</label>
                    <input type="url" id="website" name="website" value="<?php echo isset($website) ? htmlspecialchars($website) : ''; ?>">
                    <span class="error-message" id="website_error"></span>
                </div>

                <div class="form-group">
                    <label for="contact_person"><?php echo ($lang == 'ar' ? 'شخص الاتصال' : 'Contact Person'); ?>:</label>
                    <input type="text" id="contact_person" name="contact_person" required value="<?php echo isset($contact_person) ? htmlspecialchars($contact_person) : ''; ?>">
                    <span class="error-message" id="contact_person_error"></span>
                </div>

                <div class="form-group">
                    <label for="contact_person_title"><?php echo ($lang == 'ar' ? 'المسمى الوظيفي لشخص الاتصال' : 'Contact Person Title'); ?>:</label>
                    <input type="text" id="contact_person_title" name="contact_person_title" value="<?php echo isset($contact_person_title) ? htmlspecialchars($contact_person_title) : ''; ?>">
                    <span class="error-message" id="contact_person_title_error"></span>
                </div>

                <div class="form-group">
                    <label for="business_license"><?php echo ($lang == 'ar' ? 'رخصة العمل (ملف PDF)' : 'Business License (PDF File)'); ?>:</label>
                    <input type="file" id="business_license" name="business_license" accept=".pdf">
                    <span class="error-message" id="business_license_error"></span>
                </div>

            </fieldset>

            <button type="submit"><?php echo ($lang == 'ar' ? 'تسجيل' : 'Register'); ?></button>
        </form>

    </main>

    <footer>
        <!-- Placeholder for common footer content (copyright, links) -->
        <p>&copy; <?php echo date('Y'); ?> PrintHub Egypt. All rights reserved.</p>
    </footer>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="../assets/js/main.js"></script> <!-- Assuming main.js is in assets/js relative to public/ -->
    <script src="../assets/js/vendor-registration.js"></script> <!-- Specific JS for this page -->
    <!-- Add other common JS files here -->
</body>
</html>

