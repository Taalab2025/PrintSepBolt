<?php
session_start();

// Simulate a database connection
function db_connect() {
    // In a real application, this would connect to a MySQL database
    // For now, we'll just return a dummy connection status
    return true;
}

// Simulate fetching vendor data from a database
function get_vendor_settings($vendor_id) {
    // In a real application, this would fetch data based on vendor_id
    // For demonstration, we use static data
    return [
        'vendorName' => 'PrintHub Vendor',
        'email' => 'vendor@printhub.com',
        'businessName' => 'PrintHub Solutions',
        'address' => '123 Main St, Cairo, Egypt',
        'phone' => '+20123456789'
    ];
}

// Simulate updating vendor data in a database
function update_vendor_settings($vendor_id, $data) {
    // In a real application, this would update the database
    // For demonstration, we just return true
    return true; // Simulate success
}

// Generate a CSRF token
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Validate CSRF token
function validate_csrf_token($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    return true;
}

// Sanitize input data
function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

$vendor_id = 1; // Dummy vendor ID for demonstration
$settings = get_vendor_settings($vendor_id);
$csrf_token = generate_csrf_token();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        $error = 'CSRF token validation failed.';
    } else {
        if (isset($_POST['account_settings_submit'])) {
            $vendorName = sanitize_input($_POST['vendorName']);
            $email = sanitize_input($_POST['email']);
            $password = $_POST['password']; // Password would be hashed in a real app

            // Basic validation
            if (empty($vendorName) || empty($email)) {
                $error = 'Vendor Name and Email are required.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Invalid email format.';
            } else {
                // Simulate update
                if (update_vendor_settings($vendor_id, ['vendorName' => $vendorName, 'email' => $email])) {
                    $message = 'Account settings updated successfully!';
                    $settings['vendorName'] = $vendorName;
                    $settings['email'] = $email;
                } else {
                    $error = 'Failed to update account settings.';
                }
            }
        } elseif (isset($_POST['business_settings_submit'])) {
            $businessName = sanitize_input($_POST['businessName']);
            $address = sanitize_input($_POST['address']);
            $phone = sanitize_input($_POST['phone']);

            // Basic validation
            if (empty($businessName) || empty($address) || empty($phone)) {
                $error = 'Business Name, Address, and Phone are required.';
            } else {
                // Simulate update
                if (update_vendor_settings($vendor_id, ['businessName' => $businessName, 'address' => $address, 'phone' => $phone])) {
                    $message = 'Business settings updated successfully!';
                    $settings['businessName'] = $businessName;
                    $settings['address'] = $address;
                    $settings['phone'] = $phone;
                } else {
                    $error = 'Failed to update business settings.';
                }
            }
        } elseif (isset($_POST['file_upload_submit'])) {
            // Simulate file upload handling
            if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
                $fileName = $_FILES['profile_picture']['name'];
                $fileSize = $_FILES['profile_picture']['size'];
                $fileType = $_FILES['profile_picture']['type'];
                $fileNameCmps = explode(".", $fileName);
                $fileExtension = strtolower(end($fileNameCmps));

                $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg');
                if (in_array($fileExtension, $allowedfileExtensions)) {
                    $uploadFileDir = './uploads/'; // Directory to save uploaded files
                    if (!is_dir($uploadFileDir)) {
                        mkdir($uploadFileDir, 0777, true);
                    }
                    $dest_path = $uploadFileDir . $fileName;

                    if(move_uploaded_file($fileTmpPath, $dest_path)) {
                        $message = 'File uploaded successfully!';
                        // In a real app, save file path to database
                    } else {
                        $error = 'There was an error moving the uploaded file.';
                    }
                } else {
                    $error = 'Invalid file type. Only JPG, GIF, PNG, JPEG are allowed.';
                }
            } else {
                $error = 'Error uploading file. Please try again.';
            }
        }
    }
}

// Set language direction based on session or default to LTR
$lang_dir = isset($_SESSION['lang_dir']) ? $_SESSION['lang_dir'] : 'ltr';

?>
<!DOCTYPE html>
<html lang="en" dir="<?php echo $lang_dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Settings - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <style>
        /* Basic styling for vendor settings page */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background-color: #f4f7f6;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h1, h2 {
            color: #007bff; /* Blue from homepage */
            border-bottom: 2px solid #28a745; /* Green from homepage */
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .settings-section {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #eee;
            border-radius: 5px;
            background-color: #fdfdfd;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group textarea,
        .form-group input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-group button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .form-group button:hover {
            background-color: #0056b3;
        }
        .nav-bar {
            background-color: #007bff;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .nav-bar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: bold;
        }
        .nav-bar a:hover {
            text-decoration: underline;
        }
        .footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 30px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-bar {
                flex-direction: column;
            }
            .nav-bar a {
                margin: 10px 0;
            }
            .container {
                margin: 10px;
                padding: 15px;
            }
        }

        /* RTL support */
        html[dir="rtl"] body {
            direction: rtl;
            text-align: right;
        }
        html[dir="rtl"] .nav-bar a {
            margin-left: 0;
            margin-right: 20px;
        }
        html[dir="rtl"] .form-group label {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="nav-bar">
        <div>PrintHub Egypt</div>
        <div>
            <a href="#">Dashboard</a>
            <a href="#">Orders</a>
            <a href="#">Products</a>
            <a href="#">Settings</a>
            <a href="#">Logout</a>
            <button onclick="toggleLanguage()">AR/EN</button>
        </div>
    </div>

    <div class="container">
        <h1>Vendor Settings</h1>

        <?php if ($message): ?>
            <div style="color: green; margin-bottom: 15px;"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div style="color: red; margin-bottom: 15px;"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="settings-section">
            <h2>Account Settings</h2>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <div class="form-group">
                    <label for="vendorName">Vendor Name:</label>
                    <input type="text" id="vendorName" name="vendorName" value="<?php echo htmlspecialchars($settings['vendorName']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($settings['email']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" value="" placeholder="Leave blank to keep current password">
                </div>
                <div class="form-group">
                    <button type="submit" name="account_settings_submit">Save Account Settings</button>
                </div>
            </form>
        </div>

        <div class="settings-section">
            <h2>Business Settings</h2>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <div class="form-group">
                    <label for="businessName">Business Name:</label>
                    <input type="text" id="businessName" name="businessName" value="<?php echo htmlspecialchars($settings['businessName']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="address">Address:</label>
                    <textarea id="address" name="address" rows="3" required><?php echo htmlspecialchars($settings['address']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number:</label>
                    <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($settings['phone']); ?>" required>
                </div>
                <div class="form-group">
                    <button type="submit" name="business_settings_submit">Save Business Settings</button>
                </div>
            </form>
        </div>

        <div class="settings-section">
            <h2>Profile Picture</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <div class="form-group">
                    <label for="profile_picture">Upload Profile Picture:</label>
                    <input type="file" id="profile_picture" name="profile_picture">
                </div>
                <div class="form-group">
                    <button type="submit" name="file_upload_submit">Upload Picture</button>
                </div>
            </form>
        </div>

        <!-- Placeholder for Dashboard Widgets/Data Tables -->
        <div class="settings-section">
            <h2>Dashboard Overview</h2>
            <p>This section would dynamically display vendor statistics, recent orders, or product performance data fetched from the database via AJAX or server-side rendering.</p>
            <p>Example: A data table showing recent orders with sorting and filtering capabilities.</p>
            <p>Example: Charts displaying sales trends over time.</p>
        </div>

    </div>

    <div class="footer">
        <p>&copy; 2025 PrintHub Egypt. All rights reserved.</p>
    </div>

    <script>
        function toggleLanguage() {
            const html = document.documentElement;
            if (html.lang === 'en') {
                html.lang = 'ar';
                html.dir = 'rtl';
                // In a real application, you would load Arabic translations here
                // For this example, we'll just change the direction
                // Store preference in session/cookie for persistence
                // This is a client-side change, server-side would handle actual content translation
                fetch('set_language.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ lang_dir: 'rtl' }) });
            } else {
                html.lang = 'en';
                html.dir = 'ltr';
                // Load English translations
                // Store preference in session/cookie for persistence
                fetch('set_language.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ lang_dir: 'ltr' }) });
            }
        }
    </script>
</body>
</html>