<?php
// Start session for potential use with CSRF tokens or user authentication
session_start();

// Placeholder for database connection
// In a real application, this would be a separate file or a class
function getDbConnection() {
    // Simulate a database connection
    // For demonstration, we\'ll just return true to indicate success
    return true;
}

// Placeholder for input sanitization function
function sanitizeInput($data) {
    // In a real application, use functions like htmlspecialchars, stripslashes, trim
    return htmlspecialchars(stripslashes(trim($data)));
}

// Placeholder for CSRF token generation and validation
function generateCsrfToken() {
    if (empty($_SESSION[\'csrf_token\'])) {
        $_SESSION[\'csrf_token\'] = bin2hex(random_bytes(32));
    }
    return $_SESSION[\'csrf_token\'];
}

function validateCsrfToken($token) {
    if (!isset($_SESSION[\'csrf_token\']) || $token !== $_SESSION[\'csrf_token\']) {
        return false;
    }
    return true;
}

$errors = [];
$success_message = \'\';

if ($_SERVER[\'REQUEST_METHOD\'] === \'POST\') {
    // Validate CSRF token
    if (!isset($_POST[\'csrf_token\']) || !validateCsrfToken($_POST[\'csrf_token\'])) {
        $errors[] = \'Invalid CSRF token. Please try again.\';
    } else {
        // Basic server-side validation and sanitization
        $vendor_name_en = isset($_POST[\'vendor_name_en\']) ? sanitizeInput($_POST[\'vendor_name_en\']) : \'\';
        $vendor_name_ar = isset($_POST[\'vendor_name_ar\']) ? sanitizeInput($_POST[\'vendor_name_ar\']) : \'\';
        $email = isset($_POST[\'email\']) ? sanitizeInput($_POST[\'email\']) : \'\';
        $phone = isset($_POST[\'phone\']) ? sanitizeInput($_POST[\'phone\']) : \'\';
        $address = isset($_POST[\'address\']) ? sanitizeInput($_POST[\'address\']) : \'\';
        $city = isset($_POST[\'city\']) ? sanitizeInput($_POST[\'city\']) : \'\';
        $country = isset($_POST[\'country\']) ? sanitizeInput($_POST[\'country\']) : \'\';
        $username = isset($_POST[\'username\']) ? sanitizeInput($_POST[\'username\']) : \'\';
        $password = isset($_POST[\'password\']) ? $_POST[\'password\'] : \'\'; // Password will be hashed
        $confirm_password = isset($_POST[\'confirm_password\']) ? $_POST[\'confirm_password\'] : \'\';

        // Validate required fields
        if (empty($vendor_name_en)) $errors[] = \'Vendor Name (English) is required.\';
        if (empty($vendor_name_ar)) $errors[] = \'Vendor Name (Arabic) is required.\';
        if (empty($email)) $errors[] = \'Email is required.\';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = \'Invalid email format.\';
        if (empty($username)) $errors[] = \'Username is required.\';
        if (empty($password)) $errors[] = \'Password is required.\';
        if ($password !== $confirm_password) $errors[] = \'Passwords do not match.\';

        // Password strength validation (example)
        if (strlen($password) < 8) $errors[] = \'Password must be at least 8 characters long.\';

        // If no validation errors, proceed to database insertion
        if (empty($errors)) {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Simulate database connection and insertion
            if (getDbConnection()) {
                // In a real application, perform an INSERT query here
                // Example: INSERT INTO vendors (name_en, name_ar, email, phone, address, city, country, username, password_hash, logo_path) VALUES (...)

                // Handle file upload (logo)
                $logo_path = "";
                if (isset($_FILES[\"logo\"]) && $_FILES[\"logo\"][\"error\"] == 0) {
                    $target_dir = \"../uploads/vendor_logos/\"; // Ensure this directory exists and is writable
                    $target_file = $target_dir . basename($_FILES[\"logo\"][\"name\"]);
                    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                    $check = getimagesize($_FILES[\"logo\"][\"tmp_name\"]);
                    if ($check !== false) {
                        if (move_uploaded_file($_FILES[\"logo\"][\"tmp_name\"], $target_file)) {
                            $logo_path = $target_file;
                        } else {
                            $errors[] = \"Sorry, there was an error uploading your file.\";
                        }
                    } else {
                        $errors[] = \"File is not an image.\";
                    }
                }

                // If logo upload failed but other data is valid, you might still proceed or add an error
                if (empty($errors)) {
                    // Simulate successful database insert
                    $success_message = \"Vendor \'\" . $vendor_name_en . \"\' added successfully!\";
                    // Clear form fields after successful submission (optional)
                    $_POST = array(); 
                }

            } else {
                $errors[] = \"Database connection failed.\";
            }
        }
    }
}

// Generate a new CSRF token for the form
$csrf_token = generateCsrfToken();

// Include header
include \'header.php\';
?>

    <div class="container">
        <h1>Add New Vendor</h1>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success_message)): ?>
            <div class="success-message">
                <p><?php echo $success_message; ?></p>
            </div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            <!-- Vendor Information -->
            <fieldset>
                <legend>Vendor Details</legend>
                <div class="form-group">
                    <label for="vendor_name_en">Vendor Name (English)</label>
                    <input type="text" id="vendor_name_en" name="vendor_name_en" value="<?php echo isset($_POST[\"vendor_name_en\"]) ? htmlspecialchars($_POST[\"vendor_name_en\"]) : \"\"; ?>" required>
                </div>
                <div class="form-group">
                    <label for="vendor_name_ar">Vendor Name (Arabic)</label>
                    <input type="text" id="vendor_name_ar" name="vendor_name_ar" value="<?php echo isset($_POST[\"vendor_name_ar\"]) ? htmlspecialchars($_POST[\"vendor_name_ar\"]) : \"\"; ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo isset($_POST[\"email\"]) ? htmlspecialchars($_POST[\"email\"]) : \"\"; ?>" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo isset($_POST[\"phone\"]) ? htmlspecialchars($_POST[\"phone\"]) : \"\"; ?>">
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address"><?php echo isset($_POST[\"address\"]) ? htmlspecialchars($_POST[\"address\"]) : \"\"; ?></textarea>
                </div>
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" value="<?php echo isset($_POST[\"city\"]) ? htmlspecialchars($_POST[\"city\"]) : \"\"; ?>">
                </div>
                <div class="form-group">
                    <label for="country">Country</label>
                    <select id="country" name="country">
                        <option value="EG" <?php echo (isset($_POST[\"country\"]) && $_POST[\"country\"] == \"EG\") ? \"selected\" : \"\"; ?>>Egypt</option>
                        <!-- Other countries can be added dynamically -->
                    </select>
                </div>
                <div class="form-group">
                    <label for="logo">Vendor Logo</label>
                    <input type="file" id="logo" name="logo" accept="image/*">
                </div>
            </fieldset>

            <!-- Account Information -->
            <fieldset>
                <legend>Account Details</legend>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo isset($_POST[\"username\"]) ? htmlspecialchars($_POST[\"username\"]) : \"\"; ?>" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit">Add Vendor</button>
            </div>
        </form>
    </div>

<?php
// Include footer
include \'footer.php\';
?>