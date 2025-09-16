<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include configuration file for database credentials and other global settings.
// This file is assumed to exist in the parent directory or a globally accessible path.
// The path might need adjustment based on the actual server file structure.
// Example: require_once __DIR__ . "/../config.php";
// For now, we'll assume 'config.php' is in the same directory or accessible via include path.
require_once 'config.php';

// --- Language Management --- //
// Handle language switching via a GET parameter. If 'lang' is set and valid ('en' or 'ar'),
// it updates the session variable. This ensures consistent language across pages.
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

// Determine the current language from the session, defaulting to English if not set.
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en';

// Placeholder for authentication check
// In a real system, this would check if a user is logged in and their role/permissions
$is_logged_in = false; // Example: check_user_login_status();

// Function to retrieve translated text based on a key.
// In a production environment, this would load translations from a database, JSON files,
// or a dedicated language management system for scalability and maintainability.
function __($text_key, $lang = 'en') {
    // This array serves as a placeholder for actual translations.
    // It should be expanded with all necessary strings for the page.
    $translations = [
        'en' => [
            'page_title' => 'Privacy Policy - PrintHub Egypt',
            'home' => 'Home',
            'about' => 'About Us',
            'services' => 'Services',
            'contact' => 'Contact',
            'privacy_policy_heading' => 'Privacy Policy',
            'privacy_policy_content_p1' => 'This Privacy Policy describes how your personal information is collected, used, and shared when you visit or make a purchase from PrintHub Egypt (the “Site”). It also outlines your rights regarding your data.',
            'privacy_policy_content_p2' => 'We automatically collect certain information about your device, including information about your web browser, IP address, time zone, and some of the cookies that are installed on your device. Additionally, as you browse the Site, we collect information about the individual web pages or products that you view, what websites or search terms referred you to the Site, and information about how you interact with the Site. We refer to this automatically-collected information as “Device Information.”',
            'privacy_policy_content_p3' => 'We collect Device Information using the following technologies: Cookies (data files placed on your device or computer), Log files (track actions occurring on the Site, and collect data including your IP address, browser type, Internet service provider, referring/exit pages, and date/time stamps), Web beacons, tags, and pixels (electronic files used to record information about how you browse the Site).',
            'privacy_policy_content_p4' => 'Your rights: If you are a European resident, you have the right to access personal information we hold about you and to ask that your personal information be corrected, updated, or deleted. If you would like to exercise this right, please contact us through the contact information provided below. Please note that we process your information in order to fulfill contracts we might have with you (for example if you make an order through the Site), or otherwise to pursue our legitimate business interests listed above. Additionally, please note that your information will be transferred outside of Europe, including to Canada and the United States.',
            'db_data_heading' => 'Example Data from Database (Placeholder)',
            'db_data_item' => 'Item',
            'db_data_description' => 'Description',
            'form_heading' => 'Contact Us (Placeholder Form)',
            'form_name_label' => 'Name',
            'form_email_label' => 'Email',
            'form_message_label' => 'Message',
            'form_submit_button' => 'Send Message',
            'search_heading' => 'Search Privacy Policy (Placeholder)',
            'search_placeholder' => 'Enter keywords...', 
            'search_button' => 'Search',
            'pagination_previous' => 'Previous',
            'pagination_next' => 'Next',
            'file_upload_heading' => 'Upload Document (Placeholder)',
            'file_upload_label' => 'Choose File',
            'file_upload_button' => 'Upload',
            'error_message_heading' => 'Error Information (Placeholder)',
            'footer_text' => '&copy; ' . date('Y') . ' PrintHub Egypt. All rights reserved.',
            'switch_to_arabic' => 'العربية',
            'switch_to_english' => 'English',
            'login_status' => 'Not Logged In',
            'login_link' => 'Login',
            'logout_link' => 'Logout',
            'welcome_user' => 'Welcome, User!'
        ],
        'ar' => [
            'page_title' => 'سياسة الخصوصية - PrintHub Egypt',
            'home' => 'الرئيسية',
            'about' => 'من نحن',
            'services' => 'خدماتنا',
            'contact' => 'اتصل بنا',
            'privacy_policy_heading' => 'سياسة الخصوصية',
            'privacy_policy_content_p1' => 'تصف سياسة الخصوصية هذه كيفية جمع معلوماتك الشخصية واستخدامها ومشاركتها عند زيارتك أو قيامك بعملية شراء من PrintHub Egypt (الموقع). كما توضح حقوقك المتعلقة ببياناتك.',
            'privacy_policy_content_p2' => 'نقوم تلقائيًا بجمع معلومات معينة حول جهازك، بما في ذلك معلومات حول متصفح الويب الخاص بك، وعنوان IP، والمنطقة الزمنية، وبعض ملفات تعريف الارتباط المثبتة على جهازك. بالإضافة إلى ذلك، أثناء تصفحك للموقع، نجمع معلومات حول صفحات الويب أو المنتجات الفردية التي تشاهدها، ومواقع الويب أو مصطلحات البحث التي أحالتك إلى الموقع، ومعلومات حول كيفية تفاعلك مع الموقع. نشير إلى هذه المعلومات التي يتم جمعها تلقائيًا باسم "معلومات الجهاز".',
            'privacy_policy_content_p3' => 'نقوم بجمع معلومات الجهاز باستخدام التقنيات التالية: ملفات تعريف الارتباط (ملفات البيانات الموضوعة على جهازك أو جهاز الكمبيوتر الخاص بك)، وملفات السجل (تتبع الإجراءات التي تحدث على الموقع، وجمع البيانات بما في ذلك عنوان IP الخاص بك، ونوع المتصفح، ومزود خدمة الإنترنت، وصفحات الإحالة/الخروج، والطوابع الزمنية)، وإشارات الويب، والعلامات، والبكسل (ملفات إلكترونية تستخدم لتسجيل معلومات حول كيفية تصفحك للموقع).',
            'privacy_policy_content_p4' => 'حقوقك: إذا كنت مقيمًا في أوروبا، فيحق لك الوصول إلى المعلومات الشخصية التي نحتفظ بها عنك والمطالبة بتصحيح معلوماتك الشخصية أو تحديثها أو حذفها. إذا كنت ترغب في ممارسة هذا الحق، فيرجى الاتصال بنا من خلال معلومات الاتصال الموضحة أدناه. يرجى ملاحظة أننا نقوم بمعالجة معلوماتك من أجل الوفاء بالعقود التي قد تكون لدينا معك (على سبيل المثال إذا قمت بتقديم طلب عبر الموقع)، أو لمتابعة مصالحنا التجارية المشروعة المذكورة أعلاه. بالإضافة إلى ذلك، يرجى ملاحظة أنه سيتم نقل معلوماتك خارج أوروبا، بما في ذلك إلى كندا والولايات المتحدة.',
            'db_data_heading' => 'بيانات مثال من قاعدة البيانات (عنصر نائب)',
            'db_data_item' => 'العنصر',
            'db_data_description' => 'الوصف',
            'form_heading' => 'اتصل بنا (نموذج عنصري نائب)',
            'form_name_label' => 'الاسم',
            'form_email_label' => 'البريد الإلكتروني',
            'form_message_label' => 'الرسالة',
            'form_submit_button' => 'إرسال الرسالة',
            'search_heading' => 'البحث في سياسة الخصوصية (عنصر نائب)',
            'search_placeholder' => 'أدخل الكلمات المفتاحية...', 
            'search_button' => 'بحث',
            'pagination_previous' => 'السابق',
            'pagination_next' => 'التالي',
            'file_upload_heading' => 'تحميل مستند (عنصر نائب)',
            'file_upload_label' => 'اختر ملف',
            'file_upload_button' => 'تحميل',
            'error_message_heading' => 'معلومات الخطأ (عنصر نائب)',
            'footer_text' => '&copy; ' . date('Y') . ' PrintHub Egypt. جميع الحقوق محفوظة.',
            'switch_to_arabic' => 'العربية',
            'switch_to_english' => 'English',
            'login_status' => 'غير مسجل الدخول',
            'login_link' => 'تسجيل الدخول',
            'logout_link' => 'تسجيل الخروج',
            'welcome_user' => 'أهلاً بك، مستخدم!'
        ]
    ];
    return isset($translations[$lang][$text_key]) ? $translations[$lang][$text_key] : $text_key;
}

// Placeholder for database connection
$pdo = null; // Initialize PDO as null
$db_connection_error = '';
try {
    // Assuming config.php defines DB_HOST, DB_NAME, DB_USER, DB_PASS
    // if (defined('DB_HOST') && defined('DB_NAME') && defined('DB_USER') && defined('DB_PASS')) {
    //     $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    //     $pdo = new PDO($dsn, DB_USER, DB_PASS);
    //     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //     $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // } else {
    //     $db_connection_error = 'Database configuration missing.';
    // }
    $db_connection_error = 'Database connection is currently a placeholder. No actual connection established.';
} catch (PDOException $e) {
    $db_connection_error = 'Database connection failed: ' . $e->getMessage();
    // Log the error for debugging, but don't expose sensitive info to the user
}

// Placeholder for fetching data from the database
$dummy_data = [
    ['id' => 1, 'item' => 'Data Point 1', 'description' => 'Description for data point 1'],
    ['id' => 2, 'item' => 'Data Point 2', 'description' => 'Description for data point 2'],
    ['id' => 3, 'item' => 'Data Point 3', 'description' => 'Description for data point 3'],
];

// Placeholder for form submission handling
$form_message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['contact_form'])) {
    // Basic validation (placeholder)
    if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['message'])) {
        $form_message = 'Please fill in all fields.';
    } else {
        // Process form data (e.g., save to DB, send email) - placeholder
        $form_message = 'Thank you for your message, ' . htmlspecialchars($_POST['name']) . '! We will get back to you soon.';
    }
}

// Placeholder for search functionality
$search_results = [];
$search_query = '';
if (isset($_GET['search_query'])) {
    $search_query = htmlspecialchars($_GET['search_query']);
    // In a real system, perform database search or text search on policy content
    if (strpos(strtolower(__("privacy_policy_content_p1", 'en')), strtolower($search_query)) !== false || strpos(strtolower(__("privacy_policy_content_p1", 'ar')), strtolower($search_query)) !== false) {
        $search_results[] = ['title' => 'Privacy Policy Introduction', 'snippet' => '... ' . __("privacy_policy_content_p1", $current_lang) . ' ...'];
    }
    // Add more sophisticated search logic here
}

// Placeholder for pagination
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$items_per_page = 2;
$total_items = count($dummy_data); // Or total search results
$total_pages = ceil($total_items / $items_per_page);
$paginated_data = array_slice($dummy_data, ($current_page - 1) * $items_per_page, $items_per_page);

// Placeholder for file upload
$upload_message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['document_upload'])) {
    $target_dir = "uploads/"; // Ensure this directory exists and is writable
    $target_file = $target_dir . basename($_FILES["document_upload"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

    // Check if file already exists
    if (file_exists($target_file)) {
        $upload_message = "Sorry, file already exists.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if($fileType != "pdf" && $fileType != "doc" && $fileType != "docx") {
        $upload_message = "Sorry, only PDF, DOC & DOCX files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $upload_message = "Sorry, your file was not uploaded.";
    } else {
        if (move_uploaded_file($_FILES["document_upload"]["tmp_name"], $target_file)) {
            $upload_message = "The file ". htmlspecialchars( basename( $_FILES["document_upload"]["name"])) . " has been uploaded.";
        } else {
            $upload_message = "Sorry, there was an error uploading your file.";
        }
    }
}

// Placeholder for error handling (example of a custom error)
$custom_error = '';
// if (isset($_GET['simulate_error'])) {
//     $custom_error = 'A simulated error occurred. Please try again later.';
// }

?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo ($current_lang == 'ar') ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __("page_title", $current_lang); ?></title>
    <!-- Link to existing CSS file - path might need adjustment -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <style>
        /* Add any page-specific styles here */
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
        }
        .header {
            background-color: #007bff; /* Example blue, adjust to actual theme */
            color: white;
            padding: 15px 0;
            text-align: center;
        }
        .header h1 {
            margin: 0;
        }
        .navigation ul {
            list-style: none;
            padding: 0;
            margin: 10px 0 0 0;
            display: flex;
            justify-content: center;
        }
        .navigation li {
            margin: 0 15px;
        }
        .navigation a {
            text-decoration: none;
            color: white;
            font-weight: bold;
        }
        .container {
            max-width: 960px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        .lang-switcher {
            text-align: right;
            margin-bottom: 20px;
        }
        .lang-switcher a {
            margin-left: 10px;
            text-decoration: none;
            color: #007bff;
        }
        html[dir="rtl"] .lang-switcher {
            text-align: left;
        }
        .main-content {
            padding: 20px 0;
        }
        .main-content h2, .main-content h3 {
            color: #007bff;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .main-content p {
            line-height: 1.6;
            margin-bottom: 15px;
        }
        .footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 15px 0;
            margin-top: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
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
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        .btn {
            background-color: #28a745; /* Example green */
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn:hover {
            background-color: #218838;
        }
        .search-form {
            display: flex;
            margin-bottom: 20px;
        }
        .search-form input[type="text"] {
            flex-grow: 1;
            margin-right: 10px;
        }
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        .pagination a {
            padding: 8px 12px;
            margin: 0 5px;
            border: 1px solid #007bff;
            color: #007bff;
            text-decoration: none;
            border-radius: 4px;
        }
        .pagination a.active, .pagination a:hover {
            background-color: #007bff;
            color: white;
        }
        .error-box {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <header class="header">
        <h1>PrintHub Egypt</h1>
        <nav class="navigation">
            <ul>
                <li><a href="index.php"><?php echo __("home", $current_lang); ?></a></li>
                <li><a href="about.php"><?php echo __("about", $current_lang); ?></a></li>
                <li><a href="services.php"><?php echo __("services", $current_lang); ?></a></li>
                <li><a href="contact.php"><?php echo __("contact", $current_lang); ?></a></li>
            </ul>
        </nav>
        <!-- Authentication Status Placeholder -->
        <div style="text-align: right; padding-right: 20px; color: white;">
            <?php if ($is_logged_in): ?>
                <span><?php echo __("welcome_user", $current_lang); ?></span> <a href="logout.php" style="color: white;"><?php echo __("logout_link", $current_lang); ?></a>
            <?php else: ?>
                <span><?php echo __("login_status", $current_lang); ?></span> <a href="login.php" style="color: white;"><?php echo __("login_link", $current_lang); ?></a>
            <?php endif; ?>
        </div>
    </header>

    <div class="container">
        <div class="lang-switcher">
            <a href="?lang=en"><?php echo __("switch_to_english", $current_lang); ?></a> |
            <a href="?lang=ar"><?php echo __("switch_to_arabic", $current_lang); ?></a>
        </div>

        <main class="main-content">
            <h2><?php echo __("privacy_policy_heading", $current_lang); ?></h2>
            <p><?php echo __("privacy_policy_content_p1", $current_lang); ?></p>
            <p><?php echo __("privacy_policy_content_p2", $current_lang); ?></p>
            <p><?php echo __("privacy_policy_content_p3", $current_lang); ?></p>
            <p><?php echo __("privacy_policy_content_p4", $current_lang); ?></p>
            
            <!-- Database Data Display Placeholder -->
            <h3><?php echo __("db_data_heading", $current_lang); ?></h3>
            <?php if ($db_connection_error): ?>
                <p class="error-box"><?php echo $db_connection_error; ?></p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th><?php echo __("db_data_item", $current_lang); ?></th>
                            <th><?php echo __("db_data_description", $current_lang); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($paginated_data as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <td><?php echo htmlspecialchars($row['item']); ?></td>
                                <td><?php echo htmlspecialchars($row['description']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Pagination Placeholder -->
                <div class="pagination">
                    <?php if ($current_page > 1): ?>
                        <a href="?page=<?php echo $current_page - 1; ?>&lang=<?php echo $current_lang; ?>"><?php echo __("pagination_previous", $current_lang); ?></a>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>&lang=<?php echo $current_lang; ?>" class="<?php echo ($i == $current_page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>
                    <?php if ($current_page < $total_pages): ?>
                        <a href="?page=<?php echo $current_page + 1; ?>&lang=<?php echo $current_lang; ?>"><?php echo __("pagination_next", $current_lang); ?></a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Search and Filtering Placeholder -->
            <h3><?php echo __("search_heading", $current_lang); ?></h3>
            <form action="" method="GET" class="search-form">
                <input type="text" name="search_query" placeholder="<?php echo __("search_placeholder", $current_lang); ?>" value="<?php echo $search_query; ?>">
                <button type="submit" class="btn"><?php echo __("search_button", $current_lang); ?></button>
            </form>
            <?php if (!empty($search_results)): ?>
                <h4>Search Results:</h4>
                <ul>
                    <?php foreach ($search_results as $result): ?>
                        <li><strong><?php echo htmlspecialchars($result['title']); ?>:</strong> <?php echo htmlspecialchars($result['snippet']); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php elseif (!empty($search_query)): ?>
                <p>No results found for "<?php echo htmlspecialchars($search_query); ?>".</p>
            <?php endif; ?>

            <!-- Working Forms with Validation Placeholder -->
            <h3><?php echo __("form_heading", $current_lang); ?></h3>
            <?php if (!empty($form_message)): ?>
                <p style="color: green;"><?php echo $form_message; ?></p>
            <?php endif; ?>
            <form action="" method="POST">
                <input type="hidden" name="contact_form" value="1">
                <div class="form-group">
                    <label for="name"><?php echo __("form_name_label", $current_lang); ?>:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email"><?php echo __("form_email_label", $current_lang); ?>:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="message"><?php echo __("form_message_label", $current_lang); ?>:</label>
                    <textarea id="message" name="message" required></textarea>
                </div>
                <button type="submit" class="btn"><?php echo __("form_submit_button", $current_lang); ?></button>
            </form>

            <!-- File Upload Handling Placeholder -->
            <h3><?php echo __("file_upload_heading", $current_lang); ?></h3>
            <?php if (!empty($upload_message)): ?>
                <p style="color: blue;"><?php echo $upload_message; ?></p>
            <?php endif; ?>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="document_upload"><?php echo __("file_upload_label", $current_lang); ?>:</label>
                    <input type="file" id="document_upload" name="document_upload">
                </div>
                <button type="submit" class="btn"><?php echo __("file_upload_button", $current_lang); ?></button>
            </form>

            <!-- Professional Error Handling Placeholder -->
            <?php if (!empty($custom_error)): ?>
                <h3><?php echo __("error_message_heading", $current_lang); ?></h3>
                <p class="error-box"><?php echo $custom_error; ?></p>
            <?php endif; ?>
            
        </main>
    </div>

    <footer class="footer">
        <p><?php echo __("footer_text", $current_lang); ?></p>
    </footer>

    <!-- Link to existing JS file - path might need adjustment -->
    <script src="../assets/js/main.js"></script>
    <!-- Placeholder for AJAX functionality -->
    <script>
        // Example of AJAX functionality (e.g., for dynamic content loading or form submission)
        // This would typically involve fetching data from a PHP endpoint without a full page reload.
        // function loadDynamicContent() {
        //     var xhr = new XMLHttpRequest();
        //     xhr.open('GET', 'api/dynamic_content.php', true);
        //     xhr.onload = function () {
        //         if (this.status == 200) {
        //             document.getElementById('dynamic-content-area').innerHTML = this.responseText;
        //         }
        //     };
        //     xhr.send();
        // }
        // document.addEventListener('DOMContentLoaded', function() {
        //     // loadDynamicContent(); // Call on page load if needed
        // });
    </script>
</body>
</html>
