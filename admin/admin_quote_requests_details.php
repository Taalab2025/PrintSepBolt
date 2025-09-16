<?php
// Start session to manage user login state and other session variables
session_start();

// Include necessary configuration files and helper functions.
// These files would typically contain database connection details, common utility functions,
// and potentially security configurations.
// require_once '../config/database.php'; // For database connection (e.g., PDO object)
// require_once '../includes/functions.php'; // For general utility functions (e.g., sanitization, validation)
// require_once '../includes/security.php'; // For security-related functions (e.g., CSRF token generation/validation)

// --- Security Checks ---
// 1. Authentication: Check if the admin is logged in.
//    If not, redirect to the login page to prevent unauthorized access.
// if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
//     header('Location: login.php');
//     exit();
// }

// 2. Authorization: Optionally, check if the logged-in admin has the necessary permissions
//    to view and manage quote requests. This might involve checking roles or specific permissions.
// if (!hasPermission('manage_quotes')) {
//     // Redirect to an access denied page or dashboard with an error message
//     header('Location: dashboard.php?error=access_denied');
//     exit();
// }

// 3. CSRF Protection: Implement CSRF token validation for all POST requests that modify data.
//    This helps prevent Cross-Site Request Forgery attacks.
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
//         // Log the CSRF attempt and handle the error (e.g., redirect, show error message)
//         die('CSRF token validation failed.');
//     }
//     // Regenerate CSRF token after successful validation for subsequent requests
//     // $_SESSION['csrf_token'] = generateCsrfToken();
// }
// else {
//     // Generate a new CSRF token for GET requests to be included in forms
//     // $_SESSION['csrf_token'] = generateCsrfToken();
// }

// --- Data Fetching and Processing ---
// Get the quote ID from the URL parameter. Use null coalescing operator for safety.
// 4. Input Sanitization: Sanitize the input to prevent SQL injection and other vulnerabilities.
// $quote_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT) ?? null;
// $quote_details = [];

// Fetch quote request details from the database if a valid ID is provided.
// Use prepared statements to prevent SQL injection.
// if ($quote_id) {
//     try {
//         $stmt = $pdo->prepare("SELECT * FROM quote_requests WHERE id = :quote_id");
//         $stmt->bindParam(':quote_id', $quote_id, PDO::PARAM_INT);
//         $stmt->execute();
//         $quote_details = $stmt->fetch(PDO::FETCH_ASSOC);

//         // Handle case where quote is not found
//         if (!$quote_details) {
//             // Redirect or display an error message
//             header('Location: quote_requests.php?error=not_found');
//             exit();
//         }
//     } catch (PDOException $e) {
//         // Log error and display a user-friendly message (professional error handling)
//         error_log("Database error fetching quote details: " . $e->getMessage());
//         die('An error occurred while fetching quote details. Please try again later.');
//     }
// }

// --- Quote Management Actions (POST requests) ---
// Handle form submissions for updating quote status, assigning vendors, etc.
// 5. Proper Form Handling and Validation: Validate all incoming POST data.
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $action = filter_input(INPUT_POST, 'action', FILTER_SANITIZE_STRING) ?? '';
//     $quote_id_post = filter_input(INPUT_POST, 'quote_id', FILTER_SANITIZE_NUMBER_INT) ?? null;

//     // Ensure the quote_id from the form matches the one being viewed to prevent tampering
//     if ($quote_id_post !== $quote_id) {
//         die('Invalid request.'); // Or redirect with an error
//     }

//     switch ($action) {
//         case 'update_status':
//             $new_status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);
//             // Validate $new_status against allowed values (e.g., 'pending', 'approved', 'rejected')
//             // if (!isValidStatus($new_status)) { /* handle error */ }

//             // Update status in database using prepared statements
//             // $stmt = $pdo->prepare("UPDATE quote_requests SET status = :status WHERE id = :id");
//             // $stmt->bindParam(':status', $new_status);
//             // $stmt->bindParam(':id', $quote_id_post);
//             // $stmt->execute();
//             // Log success/failure
//             break;

//         case 'assign_vendor':
//             $assigned_vendor_id = filter_input(INPUT_POST, 'assigned_vendor', FILTER_SANITIZE_NUMBER_INT);
//             // Validate $assigned_vendor_id (e.g., check if vendor exists)

//             // Update assigned vendor in database
//             // $stmt = $pdo->prepare("UPDATE quote_requests SET assigned_vendor_id = :vendor_id WHERE id = :id");
//             // $stmt->bindParam(':vendor_id', $assigned_vendor_id);
//             // $stmt->bindParam(':id', $quote_id_post);
//             // $stmt->execute();
//             break;

//         case 'add_admin_notes':
//             $admin_notes = filter_input(INPUT_POST, 'admin_notes', FILTER_SANITIZE_STRING);
//             // Update admin notes in database
//             // $stmt = $pdo->prepare("UPDATE quote_requests SET admin_notes = :notes WHERE id = :id");
//             // $stmt->bindParam(':notes', $admin_notes);
//             // $stmt->bindParam(':id', $quote_id_post);
//             // $stmt->execute();
//             break;

//         case 'upload_file':
//             // Handle file uploads (requires proper configuration and security checks)
//             // Example: move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
//             // Store file path in database, associate with quote_id
//             break;

//         case 'send_message':
//             // Logic to send a message to the customer (e.g., email, in-app notification)
//             // This would involve fetching customer details and using a mailing/notification system.
//             break;

//         default:
//             // Handle unknown action (log error, redirect)
//             break;
//     }
//     // Redirect to prevent form resubmission and show updated data
//     // header('Location: admin_quote_requests_details.php?id=' . $quote_id_post . '&lang=' . $lang);
//     // exit();
// }

// --- Language and Direction Setup ---
// Determine the current language and set text direction (LTR for English, RTL for Arabic).
$lang = $_GET['lang'] ?? 'en'; // Default language is English
$direction = ($lang === 'ar') ? 'rtl' : 'ltr';

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($lang === 'en') ? 'Quote Request Details - Admin' : 'تفاصيل طلب عرض الأسعار - الإدارة'; ?> - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/admin.css"> <!-- Admin specific styles -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts for better typography -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        /* General Body and Typography */
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            background-color: #f4f7f6; /* Light grey background */
            color: #333;
            line-height: 1.6;
        }

        /* Container for content */
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15); /* Enhanced shadow */
        }

        /* Header Styling */
        header {
            background-color: #0056b3; /* Primary Blue */
            color: #fff;
            padding: 20px 25px;
            text-align: center;
            border-bottom: 6px solid #28a745; /* Accent Green */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        header h1 {
            margin: 0;
            font-size: 2.2em;
            font-weight: 700;
        }

        /* Navigation Bar */
        nav {
            background-color: #004085; /* Darker Blue */
            padding: 12px 25px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            flex-wrap: wrap; /* Allow navigation items to wrap on smaller screens */
        }
        nav a {
            color: #fff;
            text-decoration: none;
            margin: 5px 15px;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        nav a:hover {
            color: #28a745; /* Green on hover */
            text-decoration: none;
        }
        nav div:last-child {
            display: flex;
            align-items: center;
        }
        nav div:last-child a {
            margin-left: 10px;
        }

        /* Main Content Headings */
        h2 {
            color: #0056b3;
            font-size: 1.8em;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        /* Quote Details Card */
        .quote-details-card {
            background-color: #fefefe;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08); /* Subtle shadow */
        }
        .quote-details-card h3 {
            color: #0056b3;
            margin-top: 0;
            font-size: 1.5em;
            margin-bottom: 15px;
        }
        .quote-details-card p {
            margin-bottom: 8px;
            font-size: 1.05em;
        }
        .quote-details-card p strong {
            color: #555;
        }

        /* Form Group Styling */
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
        }
        .form-group input[type="text"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 1em;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .form-group input[type="text"]:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
            outline: none;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Button Styling */
        .quote-actions button {
            background-color: #28a745; /* Green button */
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            margin-right: 10px;
            font-size: 1em;
            font-weight: 500;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .quote-actions button:hover {
            background-color: #218838; /* Darker green on hover */
            transform: translateY(-1px);
        }
        .quote-actions .btn-secondary {
            background-color: #007bff; /* Blue secondary button */
        }
        .quote-actions .btn-secondary:hover {
            background-color: #0056b3;
        }

        /* Dashboard Widget */
        .dashboard-widget {
            background-color: #e9f7ef; /* Light green tint */
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: center;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
        }
        .dashboard-widget h4 {
            color: #0056b3;
            margin-top: 0;
            font-size: 1.4em;
            margin-bottom: 10px;
        }
        .dashboard-widget p {
            font-size: 1.3em;
            font-weight: 700;
            color: #333;
            margin: 5px 0;
        }

        /* File Upload Area */
        .file-upload-area {
            border: 2px dashed #a7d9b5; /* Green dashed border */
            background-color: #f8fdf9;
            padding: 30px;
            text-align: center;
            border-radius: 8px;
            margin-top: 25px;
            transition: border-color 0.3s ease;
        }
        .file-upload-area:hover {
            border-color: #28a745;
        }
        .file-upload-area p {
            margin: 0 0 15px 0;
            color: #666;
            font-size: 1.1em;
        }
        .file-upload-area input[type="file"] {
            display: none;
        }
        .file-upload-area label {
            background-color: #007bff; /* Blue button */
            color: #fff;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
            display: inline-block;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }
        .file-upload-area label:hover {
            background-color: #0056b3;
        }

        /* Footer Styling */
        .footer {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 25px;
            margin-top: 40px;
            font-size: 0.9em;
            box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
        }

        /* RTL adjustments */
        html[dir="rtl"] body {
            direction: rtl;
            text-align: right;
        }
        html[dir="rtl"] nav a {
            margin: 5px 15px;
        }
        html[dir="rtl"] nav div:last-child a {
            margin-left: 0;
            margin-right: 10px;
        }
        html[dir="rtl"] .quote-actions button {
            margin-right: 0;
            margin-left: 10px;
        }
        html[dir="rtl"] .form-group label {
            text-align: right;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                margin: 10px;
                padding: 15px;
            }
            header h1 {
                font-size: 1.8em;
            }
            nav {
                flex-direction: column;
                align-items: flex-start;
            }
            nav div {
                width: 100%;
                text-align: center;
            }
            nav div:first-child a,
            nav div:last-child a {
                margin: 5px 10px;
            }
            nav div:last-child {
                justify-content: center;
                margin-top: 10px;
            }
            .quote-actions button {
                display: block;
                width: 100%;
                margin-bottom: 10px;
                margin-right: 0;
                margin-left: 0;
            }
            html[dir="rtl"] .quote-actions button {
                margin-left: 0;
            }
        }

        @media (max-width: 480px) {
            header h1 {
                font-size: 1.5em;
            }
            h2 {
                font-size: 1.5em;
            }
            .quote-details-card h3 {
                font-size: 1.2em;
            }
            .dashboard-widget p {
                font-size: 1.1em;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1><?php echo ($lang === 'en') ? 'Admin Dashboard' : 'لوحة تحكم الإدارة'; ?></h1>
    </header>

    <nav>
        <div>
            <a href="dashboard.php?lang=<?php echo $lang; ?>"><?php echo ($lang === 'en') ? 'Dashboard' : 'لوحة التحكم'; ?></a>
            <a href="quote_requests.php?lang=<?php echo $lang; ?>"><?php echo ($lang === 'en') ? 'Quote Requests' : 'طلبات عروض الأسعار'; ?></a>
            <a href="vendors.php?lang=<?php echo $lang; ?>"><?php echo ($lang === 'en') ? 'Vendors' : 'الموردون'; ?></a>
            <a href="customers.php?lang=<?php echo $lang; ?>"><?php echo ($lang === 'en') ? 'Customers' : 'العملاء'; ?></a>
        </div>
        <div>
            <a href="?lang=en">EN</a> | <a href="?lang=ar">AR</a>
            <a href="logout.php?lang=<?php echo $lang; ?>"><?php echo ($lang === 'en') ? 'Logout' : 'تسجيل الخروج'; ?></a>
        </div>
    </nav>

    <div class="container">
        <h2><?php echo ($lang === 'en') ? 'Quote Request Details' : 'تفاصيل طلب عرض الأسعار'; ?> #<?php // echo htmlspecialchars($quote_details['id'] ?? 'N/A'); ?></h2>

        <div class="quote-details-card">
            <h3><?php echo ($lang === 'en') ? 'Request Information' : 'معلومات الطلب'; ?></h3>
            <p><strong><?php echo ($lang === 'en') ? 'Customer Name:' : 'اسم العميل:'; ?></strong> <?php // echo htmlspecialchars($quote_details['customer_name'] ?? 'N/A'); ?></p>
            <p><strong><?php echo ($lang === 'en') ? 'Email:' : 'البريد الإلكتروني:'; ?></strong> <?php // echo htmlspecialchars($quote_details['customer_email'] ?? 'N/A'); ?></p>
            <p><strong><?php echo ($lang === 'en') ? 'Phone:' : 'الهاتف:'; ?></strong> <?php // echo htmlspecialchars($quote_details['customer_phone'] ?? 'N/A'); ?></p>
            <p><strong><?php echo ($lang === 'en') ? 'Service Type:' : 'نوع الخدمة:'; ?></strong> <?php // echo htmlspecialchars($quote_details['service_type'] ?? 'N/A'); ?></p>
            <p><strong><?php echo ($lang === 'en') ? 'Quantity:' : 'الكمية:'; ?></strong> <?php // echo htmlspecialchars($quote_details['quantity'] ?? 'N/A'); ?></p>
            <p><strong><?php echo ($lang === 'en') ? 'Details:' : 'التفاصيل:'; ?></strong> <?php // echo nl2br(htmlspecialchars($quote_details['details'] ?? 'N/A')); ?></p>
            <p><strong><?php echo ($lang === 'en') ? 'Status:' : 'الحالة:'; ?></strong> <?php // echo htmlspecialchars($quote_details['status'] ?? 'N/A'); ?></p>
            <p><strong><?php echo ($lang === 'en') ? 'Requested On:' : 'تاريخ الطلب:'; ?></strong> <?php // echo htmlspecialchars($quote_details['requested_on'] ?? 'N/A'); ?></p>
            <!-- Placeholder for uploaded files. In a real implementation, these would be dynamic links -->
            <p><strong><?php echo ($lang === 'en') ? 'Attachments:' : 'المرفقات:'; ?></strong>
                <?php
                // if (!empty($quote_details['attachments'])) {
                //     $attachments = json_decode($quote_details['attachments'], true);
                //     foreach ($attachments as $file) {
                //         // Ensure file paths are secure and accessible only to authorized users
                //         echo '<a href="' . htmlspecialchars($file['path']) . '" target="_blank">' . htmlspecialchars($file['name']) . '</a> ';
                //     }
                // } else {
                //     echo ($lang === 'en') ? 'No attachments' : 'لا توجد مرفقات';
                // }
                ?>
            </p>
        </div>

        <div class="quote-details-card">
            <h3><?php echo ($lang === 'en') ? 'Quote Management' : 'إدارة عرض الأسعار'; ?></h3>
            <form action="" method="POST">
                <!-- CSRF token for security -->
                <!-- <input type="hidden" name="csrf_token" value="<?php // echo $_SESSION['csrf_token'] ?? ''; ?>"> -->
                <input type="hidden" name="quote_id" value="<?php // echo htmlspecialchars($quote_details['id'] ?? ''); ?>">
                <div class="form-group">
                    <label for="status"><?php echo ($lang === 'en') ? 'Update Status:' : 'تحديث الحالة:'; ?></label>
                    <select name="status" id="status">
                        <option value="pending" <?php // echo (isset($quote_details['status']) && $quote_details['status'] === 'pending') ? 'selected' : ''; ?>><?php echo ($lang === 'en') ? 'Pending' : 'معلق'; ?></option>
                        <option value="approved" <?php // echo (isset($quote_details['status']) && $quote_details['status'] === 'approved') ? 'selected' : ''; ?>><?php echo ($lang === 'en') ? 'Approved' : 'تمت الموافقة'; ?></option>
                        <option value="rejected" <?php // echo (isset($quote_details['status']) && $quote_details['status'] === 'rejected') ? 'selected' : ''; ?>><?php echo ($lang === 'en') ? 'Rejected' : 'مرفوض'; ?></option>
                        <option value="assigned" <?php // echo (isset($quote_details['status']) && $quote_details['status'] === 'assigned') ? 'selected' : ''; ?>><?php echo ($lang === 'en') ? 'Assigned to Vendor' : 'تم التعيين لمورد'; ?></option>
                        <option value="completed" <?php // echo (isset($quote_details['status']) && $quote_details['status'] === 'completed') ? 'selected' : ''; ?>><?php echo ($lang === 'en') ? 'Completed' : 'مكتمل'; ?></option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="assigned_vendor"><?php echo ($lang === 'en') ? 'Assign Vendor:' : 'تعيين مورد:'; ?></label>
                    <select name="assigned_vendor" id="assigned_vendor">
                        <option value=""><?php echo ($lang === 'en') ? 'Select Vendor' : 'اختر مورد'; ?></option>
                        <?php
                        // Placeholder for fetching active vendors from database.
                        // This data should be fetched securely and dynamically.
                        // $vendors = $pdo->query("SELECT id, name FROM vendors WHERE status = 'active'")->fetchAll(PDO::FETCH_ASSOC);
                        // foreach ($vendors as $vendor) {
                        //     $selected = (isset($quote_details['assigned_vendor_id']) && $quote_details['assigned_vendor_id'] == $vendor['id']) ? 'selected' : '';
                        //     echo '<option value="' . htmlspecialchars($vendor['id']) . '" ' . $selected . '>' . htmlspecialchars($vendor['name']) . '</option>';
                        // }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="admin_notes"><?php echo ($lang === 'en') ? 'Admin Notes:' : 'ملاحظات الإدارة:'; ?></label>
                    <textarea name="admin_notes" id="admin_notes"><?php // echo htmlspecialchars($quote_details['admin_notes'] ?? ''); ?></textarea>
                </div>
                <div class="quote-actions">
                    <button type="submit" name="action" value="update_status"><?php echo ($lang === 'en') ? 'Update Quote' : 'تحديث عرض الأسعار'; ?></button>
                    <button type="submit" name="action" value="send_message" class="btn-secondary"><?php echo ($lang === 'en') ? 'Send Message to Customer' : 'إرسال رسالة للعميل'; ?></button>
                </div>
            </form>
        </div>

        <!-- Dashboard Widgets/Statistics Placeholder -->
        <div class="dashboard-widget">
            <h4><?php echo ($lang === 'en') ? 'Related Quotes Statistics' : 'إحصائيات عروض الأسعار ذات الصلة'; ?></h4>
            <p><?php echo ($lang === 'en') ? 'Total Quotes: 150' : 'إجمالي عروض الأسعار: 150'; ?></p>
            <p><?php echo ($lang === 'en') ? 'Pending: 25' : 'معلق: 25'; ?></p>
            <p><?php echo ($lang === 'en') ? 'Approved: 100' : 'تمت الموافقة: 100'; ?></p>
            <!-- More dynamic statistics can be added here, fetched from the database -->
        </div>

        <!-- File Upload Capabilities Placeholder (if admin needs to upload files related to the quote) -->
        <div class="file-upload-area">
            <p><?php echo ($lang === 'en') ? 'Drag & Drop files here or' : 'اسحب وأفلت الملفات هنا أو'; ?></p>
            <input type="file" id="adminFileUpload" multiple>
            <label for="adminFileUpload"><?php echo ($lang === 'en') ? 'Browse Files' : 'تصفح الملفات'; ?></label>
            <!-- Display uploaded files here dynamically using AJAX or after page reload -->
            <div id="uploadedFilesList"></div>
        </div>

    </div>

    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> PrintHub Egypt. <?php echo ($lang === 'en') ? 'All rights reserved.' : 'جميع الحقوق محفوظة.'; ?></p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // --- AJAX Functionality for Dynamic Updates ---
        // This script handles dynamic updates without full page reloads, improving user experience.
        $(document).ready(function() {
            // Handle changes to status and assigned vendor dropdowns
            $('#status, #assigned_vendor').change(function() {
                // Example AJAX call to update quote details in the database.
                // This would send the current quote ID, new status, and assigned vendor ID to a backend API endpoint.
                // $.ajax({
                //     url: 'api/update_quote.php', // API endpoint for updating quote
                //     method: 'POST',
                //     data: {
                //         quote_id: $('input[name="quote_id"]').val(),
                //         status: $('#status').val(),
                //         assigned_vendor: $('#assigned_vendor').val(),
                //         // csrf_token: $('input[name="csrf_token"]').val() // Include CSRF token
                //     },
                //     success: function(response) {
                //         console.log('Update successful', response);
                //         // Optionally update UI elements based on the response (e.g., show a success message)
                //     },
                //     error: function(xhr, status, error) {
                //         console.error('Error updating quote', error);
                //         // Display an error message to the user
                //     }
                // });
            });

            // Handle file uploads via AJAX
            $('#adminFileUpload').change(function() {
                var formData = new FormData();
                var files = $(this)[0].files;
                for (var i = 0; i < files.length; i++) {
                    formData.append('files[]', files[i]); // Append each selected file
                }
                formData.append('quote_id', $('input[name="quote_id"]').val());
                // formData.append('csrf_token', $('input[name="csrf_token"]').val()); // Include CSRF token

                // Example AJAX call for file upload.
                // The backend script (e.g., api/upload_quote_attachments.php) would handle saving the files
                // to a secure location and updating the database with file metadata.
                // $.ajax({
                //     url: 'api/upload_quote_attachments.php',
                //     method: 'POST',
                //     data: formData,
                //     processData: false, // Important: tell jQuery not to process the data
                //     contentType: false, // Important: tell jQuery not to set contentType
                //     success: function(response) {
                //         console.log('Files uploaded successfully', response);
                //         // Update UI to show uploaded files (e.g., add them to #uploadedFilesList)
                //         // Example: $('#uploadedFilesList').append('<p>' + response.filename + ' uploaded.</p>');
                //     },
                //     error: function(xhr, status, error) {
                //         console.error('Error uploading files', error);
                //         // Display an error message to the user
                //     }
                // });
            });

            // --- Dynamic Content Loading (Example) ---
            // You might want to load parts of the page dynamically, e.g., a list of vendors
            // or more detailed statistics, using AJAX on page load or specific interactions.
            // function loadVendors() {
            //     $.ajax({
            //         url: 'api/get_vendors.php',
            //         method: 'GET',
            //         success: function(response) {
            //             // Populate the #assigned_vendor select box
            //         }
            //     });
            // }
            // loadVendors(); // Call on page load

            // --- Form Validation (Client-side) ---
            // Implement client-side validation for forms before submission to improve user experience.
            // Example: Prevent submission if required fields are empty.
            // $('form').submit(function(event) {
            //     var isValid = true;
            //     if ($('#status').val() === '') {
            //         alert('Please select a status.');
            //         isValid = false;
            //     }
            //     // Add more validation rules as needed
            //     if (!isValid) {
            //         event.preventDefault(); // Stop form submission
            //     }
            // });
        });
    </script>
</body>
</html>