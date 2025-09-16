<?php
// Start session for CSRF protection and user authentication
session_start();

// --- Configuration (replace with actual database credentials) ---
define("DB_SERVER", "localhost");
define("DB_USERNAME", "root");
define("DB_PASSWORD", "password");
define("DB_NAME", "printhub_egypt");

// --- Language Handling ---
$lang = isset($_GET["lang"]) ? $_GET["lang"] : (isset($_SESSION["lang"]) ? $_SESSION["lang"] : "en");
$_SESSION["lang"] = $lang;

$direction = ($lang == "ar") ? "rtl" : "ltr";

// Load translations (simplified for this example)
$translations = [
    "en" => [
        "dashboard_title" => "Customer Dashboard",
        "welcome_message" => "Welcome, ",
        "recent_orders" => "Recent Orders",
        "pending_quotes" => "Pending Quotes",
        "account_overview" => "Account Overview",
        "order_id" => "Order ID",
        "date" => "Date",
        "status" => "Status",
        "total" => "Total",
        "actions" => "Actions",
        "view" => "View",
        "no_recent_orders" => "No recent orders found.",
        "view_all_orders" => "View All Orders",
        "quote_id" => "Quote ID",
        "item" => "Item",
        "no_pending_quotes" => "No pending quotes.",
        "request_new_quote" => "Request a New Quote",
        "name" => "Name",
        "email" => "Email",
        "phone" => "Phone",
        "address" => "Address",
        "edit_profile" => "Edit Profile",
        "profile_update_success" => "Profile updated successfully!",
        "name_email_required" => "Name and Email are required.",
        "invalid_email_format" => "Invalid email format.",
        "edit_profile_heading" => "Edit Profile",
        "save_changes" => "Save Changes",
        "cancel" => "Cancel",
        "upload_design_files" => "Upload Design Files",
        "select_file" => "Select File (JPG, PNG, PDF, max 5MB):",
        "upload_file" => "Upload File",
        "invalid_file_type" => "Invalid file type. Only JPG, PNG, PDF allowed.",
        "file_size_exceeds" => "File size exceeds 5MB limit.",
        "file_upload_error" => "File upload error: ",
        "file_uploaded_success" => "File %s uploaded successfully!",
        "error_uploading_file" => "Error uploading file.",
        "search_orders" => "Search for orders...",
        "search_quotes" => "Search for quotes...",
        "dashboard_overview" => "Dashboard Overview",
        "total_orders" => "Total Orders",
        "completed_jobs" => "Completed Jobs",
        "credit_balance" => "Credit Balance",
        "printhub_egypt" => "PrintHub Egypt",
        "logout" => "Logout",
        "all_rights_reserved" => "All rights reserved."
    ],
    "ar" => [
        "dashboard_title" => "لوحة تحكم العميل",
        "welcome_message" => "أهلاً بك يا ",
        "recent_orders" => "الطلبات الأخيرة",
        "pending_quotes" => "عروض الأسعار المعلقة",
        "account_overview" => "نظرة عامة على الحساب",
        "order_id" => "رقم الطلب",
        "date" => "التاريخ",
        "status" => "الحالة",
        "total" => "الإجمالي",
        "actions" => "الإجراءات",
        "view" => "عرض",
        "no_recent_orders" => "لا توجد طلبات حديثة.",
        "view_all_orders" => "عرض جميع الطلبات",
        "quote_id" => "رقم عرض السعر",
        "item" => "المنتج",
        "no_pending_quotes" => "لا توجد عروض أسعار معلقة.",
        "request_new_quote" => "طلب عرض سعر جديد",
        "name" => "الاسم",
        "email" => "البريد الإلكتروني",
        "phone" => "الهاتف",
        "address" => "العنوان",
        "edit_profile" => "تعديل الملف الشخصي",
        "profile_update_success" => "تم تحديث الملف الشخصي بنجاح!",
        "name_email_required" => "الاسم والبريد الإلكتروني مطلوبان.",
        "invalid_email_format" => "صيغة البريد الإلكتروني غير صالحة.",
        "edit_profile_heading" => "تعديل الملف الشخصي",
        "save_changes" => "حفظ التغييرات",
        "cancel" => "إلغاء",
        "upload_design_files" => "رفع ملفات التصميم",
        "select_file" => "اختر ملف (JPG, PNG, PDF, بحد أقصى 5 ميجابايت):",
        "upload_file" => "رفع الملف",
        "invalid_file_type" => "نوع الملف غير صالح. يُسمح فقط بـ JPG و PNG و PDF.",
        "file_size_exceeds" => "حجم الملف يتجاوز الحد الأقصى 5 ميجابايت.",
        "file_upload_error" => "خطأ في رفع الملف: ",
        "file_uploaded_success" => "تم رفع الملف %s بنجاح!",
        "error_uploading_file" => "خطأ في رفع الملف.",
        "search_orders" => "البحث عن الطلبات...",
        "search_quotes" => "البحث عن عروض الأسعار...",
        "dashboard_overview" => "نظرة عامة على لوحة التحكم",
        "total_orders" => "إجمالي الطلبات",
        "completed_jobs" => "الوظائف المكتملة",
        "credit_balance" => "الرصيد الائتماني",
        "printhub_egypt" => "برنت هب مصر",
        "logout" => "تسجيل الخروج",
        "all_rights_reserved" => "جميع الحقوق محفوظة."
    ]
];

function __($key) {
    global $translations, $lang;
    return isset($translations[$lang][$key]) ? $translations[$lang][$key] : $key;
}

// --- Database Connection (placeholder) ---
// In a real application, establish a secure database connection here using PDO.
// Example: $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
// Ensure proper error handling for database connection failures.
function connectDB() {
    // For now, we\'ll simulate data.
    return true; // Simulate successful connection
}

// --- Security Functions ---
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function generate_csrf_token() {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function validate_csrf_token($token) {
    if (isset($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], $token)) {
        return true;
    }
    return false;
}

// --- Simulate User Authentication ---
// In a real app, this would come from a robust login system (e.g., checking against a database).
// For production, implement secure password hashing (e.g., password_hash) and session management.
$is_logged_in = true; // Assume user is logged in for dashboard access
$user_id = 1; // Example user ID
$user_name = 'John Doe';
$user_email = 'john.doe@example.com';

if (!$is_logged_in) {
    header('Location: login.php'); // Redirect to login if not authenticated
    exit();
}

// --- Simulate Dynamic Data from Database ---
// In a real application, these would be fetched from the database using prepared statements to prevent SQL injection.
$recent_orders = [
    ['id' => 101, 'date' => '2025-09-10', 'status' => __('status_processing'), 'total' => 'EGP 250.00'],
    ['id' => 100, 'date' => '2025-09-05', 'status' => __('status_completed'), 'total' => 'EGP 120.50'],
    ['id' => 102, 'date' => '2025-09-11', 'status' => __('status_shipped'), 'total' => 'EGP 300.00'],
    ['id' => 99, 'date' => '2025-09-01', 'status' => __('status_cancelled'), 'total' => 'EGP 50.00'],
];

$pending_quotes = [
    ['id' => 201, 'date' => '2025-09-12', 'status' => __('status_pending_review'), 'item' => __('item_business_cards')],
    ['id' => 200, 'date' => '2025-09-08', 'status' => __('status_draft'), 'item' => __('item_brochures')],
    ['id' => 202, 'date' => '2025-09-13', 'status' => __('status_approved'), 'item' => __('item_flyers')],
];

// Add translations for statuses and items
$translations["en"]["status_processing"] = "Processing";
$translations["en"]["status_completed"] = "Completed";
$translations["en"]["status_shipped"] = "Shipped";
$translations["en"]["status_cancelled"] = "Cancelled";
$translations["en"]["status_pending_review"] = "Pending Review";
$translations["en"]["status_draft"] = "Draft";
$translations["en"]["status_approved"] = "Approved";
$translations["en"]["item_business_cards"] = "Business Cards";
$translations["en"]["item_brochures"] = "Brochures";
$translations["en"]["item_flyers"] = "Flyers";

$translations["ar"]["status_processing"] = "قيد المعالجة";
$translations["ar"]["status_completed"] = "مكتمل";
$translations["ar"]["status_shipped"] = "تم الشحن";
$translations["ar"]["status_cancelled"] = "ملغي";
$translations["ar"]["status_pending_review"] = "بانتظار المراجعة";
$translations["ar"]["status_draft"] = "مسودة";
$translations["ar"]["status_approved"] = "موافق عليه";
$translations["ar"]["item_business_cards"] = "بطاقات عمل";
$translations["ar"]["item_brochures"] = "منشورات";
$translations["ar"]["item_flyers"] = "نشرات إعلانية";


$account_info = [
    'name' => $user_name,
    'email' => $user_email,
    'phone' => '+20 100 123 4567',
    'address' => '123 Main St, Cairo, Egypt',
];

// Generate CSRF token for forms
$csrf_token = generate_csrf_token();

// --- Handle Form Submissions (Example: Profile Update) ---
$profile_update_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    if (!validate_csrf_token($_POST['csrf_token'])) {
        // Log CSRF attempt and terminate to prevent further processing
        error_log('CSRF token validation failed for profile update from IP: ' . $_SERVER['REMOTE_ADDR']);
        die('CSRF token validation failed.');
    }

    // Sanitize and process input
    $new_name = sanitize_input($_POST['name']);
    $new_email = sanitize_input($_POST['email']);
    $new_phone = sanitize_input($_POST['phone']);
    $new_address = sanitize_input($_POST['address']);

    // Basic validation
    if (empty($new_name) || empty($new_email)) {
        $profile_update_message = '<div class="alert alert-danger">' . __('name_email_required') . '</div>';
    } else if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $profile_update_message = '<div class="alert alert-danger">' . __('invalid_email_format') . '</div>';
    } else {
        // In a real app, update database here using prepared statements.
        // Example: $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ?, address = ? WHERE id = ?");
        // $stmt->execute([$new_name, $new_email, $new_phone, $new_address, $user_id]);
        // For simulation:
        $user_name = $new_name;
        $user_email = $new_email;
        $account_info['name'] = $new_name;
        $account_info['email'] = $new_email;
        $account_info['phone'] = $new_phone;
        $account_info['address'] = $new_address;
        $profile_update_message = '<div class="alert alert-success">' . __('profile_update_success') . '</div>';
    }
}

// --- Handle File Upload (Placeholder) ---
$file_upload_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload_file') {
    if (!validate_csrf_token($_POST['csrf_token'])) {
        error_log('CSRF token validation failed for file upload from IP: ' . $_SERVER['REMOTE_ADDR']);
        die('CSRF token validation failed.');
    }

    if (isset($_FILES['design_file']) && $_FILES['design_file']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['design_file']['tmp_name'];
        $file_name = basename($_FILES['design_file']['name']);
        $file_size = $_FILES['design_file']['size'];
        $file_type = $_FILES['design_file']['type'];
        $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
        $max_size = 5 * 1024 * 1024; // 5MB

        if (!in_array($file_type, $allowed_types)) {
            $file_upload_message = '<div class="alert alert-danger">' . __('invalid_file_type') . '</div>';
        } elseif ($file_size > $max_size) {
            $file_upload_message = '<div class="alert alert-danger">' . __('file_size_exceeds') . '</div>';
        } else {
            $upload_dir = './uploads/'; // Ensure this directory exists and is writable
            // In a production environment, ensure this directory is outside the web root or protected.
            // Also, consider generating unique filenames to prevent overwriting and path traversal attacks.
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true); // Use appropriate permissions (e.g., 0755) in production
            }
            $dest_path = $upload_dir . $file_name;

            if (move_uploaded_file($file_tmp_path, $dest_path)) {
                $file_upload_message = '<div class="alert alert-success">' . sprintf(__('file_uploaded_success'), htmlspecialchars($file_name)) . '</div>';
                // In a real app, save file info (original name, stored path, user_id) to database.
            } else {
                $file_upload_message = '<div class="alert alert-danger">' . __('error_uploading_file') . '</div>';
                error_log('Failed to move uploaded file: ' . $file_tmp_path . ' to ' . $dest_path);
            }
        }
    } else if (isset($_FILES['design_file']) && $_FILES['design_file']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file_upload_message = '<div class="alert alert-danger">' . __('file_upload_error') . $_FILES['design_file']['error'] . '</div>';
        error_log('File upload error code: ' . $_FILES['design_file']['error']);
    }
}

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('printhub_egypt'); ?> - <?php echo __('dashboard_title'); ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/customer-dashboard.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="#" class="navbar-brand"><?php echo __('printhub_egypt'); ?></a>
                <ul class="navbar-nav">
                    <li class="nav-item"><a href="#" class="nav-link"><?php echo __('dashboard_title'); ?></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><?php echo __('recent_orders'); ?></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><?php echo __('pending_quotes'); ?></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><?php echo __('account_overview'); ?></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><?php echo __('logout'); ?></a></li>
                    <li class="nav-item language-switcher">
                        <a href="?lang=en" class="nav-link <?php echo ($lang == 'en' ? 'active' : ''); ?>">EN</a>
                        <span class="nav-link">|</span>
                        <a href="?lang=ar" class="nav-link <?php echo ($lang == 'ar' ? 'active' : ''); ?>">AR</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container dashboard-content">
        <h1><?php echo __('welcome_message'); ?><?php echo htmlspecialchars($user_name); ?>!</h1>

        <?php echo $profile_update_message; // Display profile update messages ?>
        <?php echo $file_upload_message; // Display file upload messages ?>

        <section class="dashboard-section dashboard-widgets">
            <h2><?php echo __('dashboard_overview'); ?></h2>
            <div class="widget-grid">
                <div class="card widget">
                    <h3><?php echo __('total_orders'); ?></h3>
                    <p class="stat">5</p>
                </div>
                <div class="card widget">
                    <h3><?php echo __('pending_quotes'); ?></h3>
                    <p class="stat">2</p>
                </div>
                <div class="card widget">
                    <h3><?php echo __('completed_jobs'); ?></h3>
                    <p class="stat">3</p>
                </div>
                <div class="card widget">
                    <h3><?php echo __('credit_balance'); ?></h3>
                    <p class="stat">EGP 150.00</p>
                </div>
            </div>
        </section>

        <section class="dashboard-section orders-summary">
            <h2><?php echo __('recent_orders'); ?></h2>
            <div class="card">
                <input type="text" id="orderSearch" onkeyup="filterTable('ordersTable', 'orderSearch')" placeholder="<?php echo __('search_orders'); ?>">
                <table id="ordersTable">
                    <thead>
                        <tr>
                            <th onclick="sortTable('ordersTable', 0)"><?php echo __('order_id'); ?></th>
                            <th onclick="sortTable('ordersTable', 1)"><?php echo __('date'); ?></th>
                            <th onclick="sortTable('ordersTable', 2)"><?php echo __('status'); ?></th>
                            <th onclick="sortTable('ordersTable', 3)"><?php echo __('total'); ?></th>
                            <th><?php echo __('actions'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($recent_orders) > 0): ?>
                            <?php foreach ($recent_orders as $order): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($order['id']); ?></td>
                                    <td><?php echo htmlspecialchars($order['date']); ?></td>
                                    <td><?php echo htmlspecialchars($order['status']); ?></td>
                                    <td><?php echo htmlspecialchars($order['total']); ?></td>
                                    <td><a href="order_details.php?id=<?php echo $order['id']; ?>"><?php echo __('view'); ?></a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5"><?php echo __('no_recent_orders'); ?></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <a href="#" class="btn btn-primary mt-3"><?php echo __('view_all_orders'); ?></a>
            </div>
        </section>

        <section class="dashboard-section quotes-summary">
            <h2><?php echo __('pending_quotes'); ?></h2>
            <div class="card">
                <input type="text" id="quoteSearch" onkeyup="filterTable('quotesTable', 'quoteSearch')" placeholder="<?php echo __('search_quotes'); ?>">
                <table id="quotesTable">
                    <thead>
                        <tr>
                            <th onclick="sortTable('quotesTable', 0)"><?php echo __('quote_id'); ?></th>
                            <th onclick="sortTable('quotesTable', 1)"><?php echo __('date'); ?></th>
                            <th onclick="sortTable('quotesTable', 2)"><?php echo __('item'); ?></th>
                            <th onclick="sortTable('quotesTable', 3)"><?php echo __('status'); ?></th>
                            <th><?php echo __('actions'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($pending_quotes) > 0): ?>
                            <?php foreach ($pending_quotes as $quote): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($quote['id']); ?></td>
                                    <td><?php echo htmlspecialchars($quote['date']); ?></td>
                                    <td><?php echo htmlspecialchars($quote['item']); ?></td>
                                    <td><?php echo htmlspecialchars($quote['status']); ?></td>
                                    <td><a href="quote_details.php?id=<?php echo $quote['id']; ?>"><?php echo __('view'); ?></a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5"><?php echo __('no_pending_quotes'); ?></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <a href="#" class="btn btn-primary mt-3"><?php echo __('request_new_quote'); ?></a>
            </div>
        </section>

        <section class="dashboard-section account-overview">
            <h2><?php echo __('account_overview'); ?></h2>
            <div class="card">
                <div id="accountInfoDisplay">
                    <p><strong><?php echo __('name'); ?>:</strong> <?php echo htmlspecialchars($account_info['name']); ?></p>
                    <p><strong><?php echo __('email'); ?>:</strong> <?php echo htmlspecialchars($account_info['email']); ?></p>
                    <p><strong><?php echo __('phone'); ?>:</strong> <?php echo htmlspecialchars($account_info['phone']); ?></p>
                    <p><strong><?php echo __('address'); ?>:</strong> <?php echo htmlspecialchars($account_info['address']); ?></p>
                    <button class="btn btn-secondary" id="editProfileBtn"><?php echo __('edit_profile'); ?></button>
                </div>

                <div class="profile-edit-form" style="display: none; margin-top: 20px;">
                    <h3><?php echo __('edit_profile_heading'); ?></h3>
                    <form id="profileUpdateForm" action="" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <input type="hidden" name="action" value="update_profile">
                        <div class="form-group">
                            <label for="name"><?php echo __('name'); ?>:</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($account_info['name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email"><?php echo __('email'); ?>:</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($account_info['email']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="phone"><?php echo __('phone'); ?>:</label>
                            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($account_info['phone']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="address"><?php echo __('address'); ?>:</label>
                            <textarea id="address" name="address"><?php echo htmlspecialchars($account_info['address']); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary"><?php echo __('save_changes'); ?></button>
                        <button type="button" class="btn btn-secondary" id="cancelEditBtn"><?php echo __('cancel'); ?></button>
                    </form>
                </div>
            </div>
        </section>

        <section class="dashboard-section file-upload-section">
            <h2><?php echo __('upload_design_files'); ?></h2>
            <div class="card">
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="action" value="upload_file">
                    <div class="form-group">
                        <label for="design_file"><?php echo __('select_file'); ?></label>
                        <input type="file" id="design_file" name="design_file" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><?php echo __('upload_file'); ?></button>
                </form>
            </div>
        </section>

    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 <?php echo __('printhub_egypt'); ?>. <?php echo __('all_rights_reserved'); ?></p>
        </div>
    </footer>

    <script>
        // --- Profile Edit Form Toggle ---
        document.getElementById('editProfileBtn').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('accountInfoDisplay').style.display = 'none';
            document.querySelector('.profile-edit-form').style.display = 'block';
        });

        document.getElementById('cancelEditBtn').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('accountInfoDisplay').style.display = 'block';
            document.querySelector('.profile-edit-form').style.display = 'none';
        });

        // --- Table Sorting Function ---
        function sortTable(tableId, n) {
            var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
            table = document.getElementById(tableId);
            switching = true;
            dir = "asc"; // Set the sorting direction to ascending

            while (switching) {
                switching = false;
                rows = table.rows;
                for (i = 1; i < (rows.length - 1); i++) {
                    shouldSwitch = false;
                    x = rows[i].getElementsByTagName("TD")[n];
                    y = rows[i + 1].getElementsByTagName("TD")[n];

                    var xContent = isNaN(x.innerHTML) ? x.innerHTML.toLowerCase() : parseFloat(x.innerHTML);
                    var yContent = isNaN(y.innerHTML) ? y.innerHTML.toLowerCase() : parseFloat(y.innerHTML);

                    if (dir == "asc") {
                        if (xContent > yContent) {
                            shouldSwitch = true;
                            break;
                        }
                    } else if (dir == "desc") {
                        if (xContent < yContent) {
                            shouldSwitch = true;
                            break;
                        }
                    }
                }
                if (shouldSwitch) {
                    rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
                    switching = true;
                    switchcount++;
                } else {
                    if (switchcount == 0 && dir == "asc") {
                        dir = "desc";
                        switching = true;
                    }
                }
            }
        }

        // --- Table Filtering Function ---
        function filterTable(tableId, inputId) {
            var input, filter, table, tr, td, i, j, txtValue;
            input = document.getElementById(inputId);
            filter = input.value.toUpperCase();
            table = document.getElementById(tableId);
            tr = table.getElementsByTagName("tr");

            for (i = 1; i < tr.length; i++) { // Start from 1 to skip header row
                tr[i].style.display = "none"; // Hide the row initially
                td = tr[i].getElementsByTagName("TD");
                for (j = 0; j < td.length; j++) {
                    if (td[j]) {
                        txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            tr[i].style.display = ""; // Show the row if a match is found
                            break; // Break from inner loop, no need to check other cells in this row
                        }
                    }
                }
            }
        }

        // --- AJAX Example: Load Dashboard Stats Dynamically ---
        // This is a client-side simulation. In a real app, this would call a PHP endpoint.
        $(document).ready(function() {
            // Simulate loading stats via AJAX
            // $.ajax({
            //     url: 'api/dashboard_stats.php',
            //     method: 'GET',
            //     success: function(data) {
            //         // Update widget data
            //     }
            // });
        });
    </script>
</body>
</html>