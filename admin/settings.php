<?php
session_start();

// Include database configuration
require_once '../config.php';

// Check if user is logged in and has admin privileges
// This is a placeholder; actual authentication logic should be more robust
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php'); // Redirect to login page if not authenticated or not admin
    exit();
}

$settings = [];
$message = '';
$error = '';

// Function to establish PDO connection
function connectDB() {
    global $db_host, $db_name, $db_user, $db_pass;
    try {
        $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        error_log("Database connection failed: " . $e->getMessage());
        die("Database connection failed. Please try again later.");
    }
}

// Fetch existing settings
try {
    $pdo = connectDB();
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch (PDOException $e) {
    $error = "Error fetching settings: " . $e->getMessage();
    error_log($error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Protection (simple example, consider a more robust library for production)
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = "CSRF token validation failed.";
    } else {
        // Input validation and sanitization
        $siteName = filter_input(INPUT_POST, 'siteName', FILTER_SANITIZE_STRING);
        $siteEmail = filter_input(INPUT_POST, 'siteEmail', FILTER_SANITIZE_EMAIL);
        $currency = filter_input(INPUT_POST, 'currency', FILTER_SANITIZE_STRING);
        $paymentGateway = filter_input(INPUT_POST, 'paymentGateway', FILTER_SANITIZE_STRING);
        $apiKey = filter_input(INPUT_POST, 'apiKey', FILTER_SANITIZE_STRING); // API Key might need different handling
        $metaTitle = filter_input(INPUT_POST, 'metaTitle', FILTER_SANITIZE_STRING);
        $metaDescription = filter_input(INPUT_POST, 'metaDescription', FILTER_SANITIZE_STRING);

        if (empty($siteName) || empty($siteEmail) || empty($currency) || empty($paymentGateway) || empty($apiKey) || empty($metaTitle) || empty($metaDescription)) {
            $error = "All fields are required.";
        } elseif (!filter_var($siteEmail, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid site email format.";
        } else {
            try {
                $pdo->beginTransaction();

                // Update or insert settings
                $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
                $stmt->execute(['siteName', $siteName, $siteName]);
                $stmt->execute(['siteEmail', $siteEmail, $siteEmail]);
                $stmt->execute(['currency', $currency, $currency]);
                $stmt->execute(['paymentGateway', $paymentGateway, $paymentGateway]);
                $stmt->execute(['apiKey', $apiKey, $apiKey]);
                $stmt->execute(['metaTitle', $metaTitle, $metaTitle]);
                $stmt->execute(['metaDescription', $metaDescription, $metaDescription]);

                $pdo->commit();
                $message = "Settings updated successfully!";

                // Re-fetch settings to display updated values
                $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
                $settings = [];
                while ($row = $stmt->fetch()) {
                    $settings[$row["setting_key"]] = $row["setting_value"];
                }

            } catch (PDOException $e) {
                $pdo->rollBack();
                $error = "Error updating settings: " . $e->getMessage();
                error_log($error);
            }
        }
    }

    // If it's an AJAX request, return JSON response
    if (!empty($_SERVER["HTTP_X_REQUESTED_WITH"]) && strtolower($_SERVER["HTTP_X_REQUESTED_WITH"]) == "xmlhttprequest") {
        header("Content-Type: application/json");
        echo json_encode(["success" => empty($error), "message" => $message, "error" => $error]);
        exit();
    }
}

// Generate a new CSRF token for the form
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION["csrf_token"];

// Determine language and direction
if (isset($_GET["lang"])) {
    $_SESSION["lang"] = $_GET["lang"];
}
$lang = isset($_SESSION["lang"]) ? $_SESSION["lang"] : "en";
$dir = ($lang === "ar") ? "rtl" : "ltr";

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - Admin Settings</title>
    <!-- Link to existing CSS files -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/admin.css"> <!-- Assuming an admin-specific CSS file -->
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="wrapper">
        <!-- Header Section -->
        <header class="main-header">
            <!-- Placeholder for Header Content (Logo, User Info, etc.) -->
            <div class="container">
                <div class="header-content">
                    <a href="#" class="logo">PrintHub Admin</a>
                    <nav class="main-nav">
                        <ul>
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li><a href="settings.php" class="active">Settings</a></li>
                            <li><a href="users.php">Users</a></li>
                            <li><a href="products.php">Products</a></li>
                            <li><a href="orders.php">Orders</a></li>
                            <li><a href="logout.php">Logout</a></li>
                        </ul>
                    </nav>
                    <div class="language-switcher">
                        <a href="?lang=en" class="lang-en">EN</a> | <a href="?lang=ar" class="lang-ar">AR</a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Section -->
        <main class="main-content">
            <div class="container">
                <h1>System Settings</h1>
                <?php if (!empty($message)): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <div class="settings-form-container">
                    <!-- Placeholder for Settings Form -->
                    <form id="settingsForm" action="" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <!-- General Settings -->
                        <fieldset>
                            <legend>General Settings</legend>
                            <div class="form-group">
                                <label for="siteName">Site Name:</label>
                                <input type="text" id="siteName" name="siteName" value="<?php echo htmlspecialchars($settings["siteName"] ?? ""); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="siteEmail">Site Email:</label>
                                <input type="email" id="siteEmail" name="siteEmail" value="<?php echo htmlspecialchars($settings["siteEmail"] ?? ""); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="currency">Currency:</label>
                                <select id="currency" name="currency">
                                    <option value="EGP" <?php echo (($settings["currency"] ?? "") === "EGP") ? "selected" : ""; ?>>EGP - Egyptian Pound</option>
                                    <option value="USD" <?php echo (($settings["currency"] ?? "") === "USD") ? "selected" : ""; ?>>USD - US Dollar</option>
                                </select>
                            </div>
                        </fieldset>

                        <!-- Payment Settings -->
                        <fieldset>
                            <legend>Payment Settings</legend>
                            <div class="form-group">
                                <label for="paymentGateway">Payment Gateway:</label>
                                <input type="text" id="paymentGateway" name="paymentGateway" value="<?php echo htmlspecialchars($settings["paymentGateway"] ?? ""); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="apiKey">API Key:</label>
                                <input type="password" id="apiKey" name="apiKey" value="<?php echo htmlspecialchars($settings["apiKey"] ?? ""); ?>" required>
                            </div>
                        </fieldset>

                        <!-- SEO Settings -->
                        <fieldset>
                            <legend>SEO Settings</legend>
                            <div class="form-group">
                                <label for="metaTitle">Meta Title:</label>
                                <input type="text" id="metaTitle" name="metaTitle" value="<?php echo htmlspecialchars($settings["metaTitle"] ?? ""); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="metaDescription">Meta Description:</label>
                                <textarea id="metaDescription" name="metaDescription" rows="4"><?php echo htmlspecialchars($settings["metaDescription"] ?? ""); ?></textarea>
                            </div>
                        </fieldset>

                        <button type="submit" class="btn btn-primary">Save Settings</button>
                    </form>
                </div>
            </div>
        </main>

        <!-- Footer Section -->
        <footer class="main-footer">
            <!-- Placeholder for Footer Content (Copyright, Links, etc.) -->
            <div class="container">
                <p>&copy; 2025 PrintHub Egypt. All rights reserved.</p>
            </div>
        </footer>
    </div>

    <!-- Link to existing JavaScript files -->
    <script src="../assets/js/jquery.min.js"></script> <!-- Assuming jQuery is used -->
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/admin.js"></script> <!-- Assuming an admin-specific JS file -->
    <script>
        // AJAX form submission and validation logic
        $(document).ready(function() {
            $('#settingsForm').on('submit', function(e) {
                e.preventDefault();

                var form = $(this);
                var formData = form.serialize();
                var isValid = true;

                // Basic client-side validation
                form.find('input[required], select[required], textarea[required]').each(function() {
                    if (!$(this).val()) {
                        isValid = false;
                        $(this).addClass('is-invalid');
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });

                if (!isValid) {
                    alert('Please fill in all required fields.');
                    return;
                }

                // Email validation
                var emailInput = $('#siteEmail');
                var emailRegex = /^[\w.-]+@[\w.-]+\.\w+$/;
                if (!emailRegex.test(emailInput.val())) {
                    isValid = false;
                    emailInput.addClass('is-invalid');
                    alert('Please enter a valid email address.');
                    return;
                }

                if (isValid) {
                    $.ajax({
                        type: 'POST',
                        url: 'settings.php', // Submit to the same page
                        data: formData,
                        dataType: 'json', // Expect JSON response from PHP
                        success: function(response) {
                            if (response.success) {
                                $(".alert-success").text(response.message).fadeIn();
                                $(".alert-danger").fadeOut();
                                // Optionally update form fields with new values from response if needed
                            } else {
                                $(".alert-danger").text(response.error).fadeIn();
                                $(".alert-success").fadeOut();
                            }
                        },
                        error: function(xhr, status, error) {
                            $(".alert-danger").text('An AJAX error occurred: ' + error).fadeIn();
                            $(".alert-success").fadeOut();
                            console.error('AJAX Error:', status, error, xhr);
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>
