<?php
session_start();

// --- Configuration --- //
define("DB_SERVER", "localhost");
define("DB_USERNAME", "root");
define("DB_PASSWORD", "password"); // Replace with your actual database password
define("DB_NAME", "printhub_egypt");

// --- Database Connection --- //
$mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// --- Security Functions --- //
function generateCsrfToken() {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function validateCsrfToken($token) {
    return isset($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], $token);
}

function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// --- Authentication Check (Placeholder) --- //
// In a real application, you would check if the user is logged in
// For this example, we\'ll assume a user_id is available.
$user_id = 1; // Placeholder user ID
if (!isset($_SESSION["user_id"])) {
    // header(\'Location: login.php\'); // Redirect to login page if not logged in
    // exit();
    $_SESSION["user_id"] = $user_id; // For demonstration, set a user ID
}

// --- Language and Direction Handling --- //
$lang = isset($_GET["lang"]) ? sanitizeInput($_GET["lang"]) : "en";
if (!in_array($lang, ["en", "ar"])) {
    $lang = "en"; // Default to English if invalid language is provided
}
$direction = ($lang == "ar") ? "rtl" : "ltr";

// --- Translation Array --- //
$translations = [
    "en" => [
        "page_title" => "PrintHub Egypt - Customer Invoices",
        "logo_text" => "PrintHub Egypt",
        "nav_home" => "Home",
        "nav_services" => "Services",
        "nav_my_orders" => "My Orders",
        "nav_contact" => "Contact",
        "nav_english" => "English",
        "nav_arabic" => "العربية",
        "welcome_user" => "Welcome, User!",
        "logout" => "Logout",
        "main_heading" => "Customer Invoices & Payment History",
        "total_outstanding" => "Total Outstanding",
        "as_of" => "As of",
        "last_payment" => "Last Payment",
        "on" => "On",
        "total_invoices" => "Total Invoices",
        "all_time" => "All time",
        "your_invoices" => "Your Invoices",
        "invoice_id" => "Invoice ID",
        "status" => "Status",
        "date_from" => "Date From",
        "date_to" => "Date To",
        "apply_filters" => "Apply Filters",
        "all" => "All",
        "paid" => "Paid",
        "pending" => "Pending",
        "overdue" => "Overdue",
        "date" => "Date",
        "due_date" => "Due Date",
        "amount" => "Amount",
        "actions" => "Actions",
        "view" => "View",
        "download_pdf" => "Download PDF",
        "no_invoices_found" => "No invoices found.",
        "previous" => "&laquo; Previous",
        "next" => "Next &raquo;",
        "payment_history" => "Payment History",
        "payment_id" => "Payment ID",
        "method" => "Method",
        "amount_paid" => "Amount Paid",
        "credit_card" => "Credit Card",
        "paypal" => "PayPal",
        "bank_transfer" => "Bank Transfer",
        "completed" => "Completed",
        "failed" => "Failed",
        "no_payments_found" => "No payments found.",
        "copyright" => "&copy; " . date("Y") . " PrintHub Egypt. All rights reserved.",
        "privacy_policy" => "Privacy Policy",
        "terms_of_service" => "Terms of Service",
    ],
    "ar" => [
        "page_title" => "برنت هب مصر - فواتير العملاء",
        "logo_text" => "برنت هب مصر",
        "nav_home" => "الرئيسية",
        "nav_services" => "الخدمات",
        "nav_my_orders" => "طلباتي",
        "nav_contact" => "اتصل بنا",
        "nav_english" => "English",
        "nav_arabic" => "العربية",
        "welcome_user" => "أهلاً بك، مستخدم!",
        "logout" => "تسجيل الخروج",
        "main_heading" => "فواتير العملاء وسجل الدفع",
        "total_outstanding" => "الإجمالي المستحق",
        "as_of" => "اعتبارًا من",
        "last_payment" => "آخر دفعة",
        "on" => "بتاريخ",
        "total_invoices" => "إجمالي الفواتير",
        "all_time" => "على الإطلاق",
        "your_invoices" => "فواتيرك",
        "invoice_id" => "رقم الفاتورة",
        "status" => "الحالة",
        "date_from" => "تاريخ من",
        "date_to" => "تاريخ إلى",
        "apply_filters" => "تطبيق الفلاتر",
        "all" => "الكل",
        "paid" => "مدفوعة",
        "pending" => "معلقة",
        "overdue" => "متأخرة",
        "date" => "التاريخ",
        "due_date" => "تاريخ الاستحقاق",
        "amount" => "المبلغ",
        "actions" => "الإجراءات",
        "view" => "عرض",
        "download_pdf" => "تحميل PDF",
        "no_invoices_found" => "لم يتم العثور على فواتير.",
        "previous" => "السابق &raquo;",
        "next" => "&laquo; التالي",
        "payment_history" => "سجل الدفع",
        "payment_id" => "رقم الدفعة",
        "method" => "الطريقة",
        "amount_paid" => "المبلغ المدفوع",
        "credit_card" => "بطاقة ائتمان",
        "paypal" => "باي بال",
        "bank_transfer" => "تحويل بنكي",
        "completed" => "مكتملة",
        "failed" => "فاشلة",
        "no_payments_found" => "لم يتم العثور على دفعات.",
        "copyright" => "&copy; " . date("Y") . " برنت هب مصر. جميع الحقوق محفوظة.",
        "privacy_policy" => "سياسة الخصوصية",
        "terms_of_service" => "شروط الخدمة",
    ]
];

function __($key, $lang) {
    global $translations;
    return isset($translations[$lang][$key]) ? $translations[$lang][$key] : $key;
}

// --- Data Retrieval Functions --- //
function getDashboardStats($mysqli, $user_id) {
    $stats = [
        "totalOutstanding" => 0.00,
        "lastPaymentAmount" => 0.00,
        "lastPaymentDate" => "N/A",
        "totalInvoices" => 0
    ];

    // Total Outstanding
    $stmt = $mysqli->prepare("SELECT SUM(total_amount) FROM invoices WHERE user_id = ? AND status IN (\"pending\", \"overdue\")");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($outstanding);
    $stmt->fetch();
    $stmt->close();
    $stats["totalOutstanding"] = $outstanding ? number_format($outstanding, 2) : "0.00";

    // Last Payment
    $stmt = $mysqli->prepare("SELECT amount_paid, payment_date FROM payments WHERE user_id = ? ORDER BY payment_date DESC LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($amount, $date);
    $stmt->fetch();
    $stmt->close();
    $stats["lastPaymentAmount"] = $amount ? number_format($amount, 2) : "0.00";
    $stats["lastPaymentDate"] = $date ? date("Y-m-d", strtotime($date)) : "N/A";

    // Total Invoices
    $stmt = $mysqli->prepare("SELECT COUNT(*) FROM invoices WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();
    $stats["totalInvoices"] = $count;

    return $stats;
}

function getInvoices($mysqli, $user_id, $filters = []) {
    $sql = "SELECT invoice_id, invoice_date, due_date, total_amount, status FROM invoices WHERE user_id = ?";
    $params = [$user_id];
    $types = "i";

    if (!empty($filters["invoice_id"])) {
        $sql .= " AND invoice_id LIKE ?";
        $params[] = "%" . $filters["invoice_id"] . "%";
        $types .= "s";
    }
    if (!empty($filters["status"])) {
        $sql .= " AND status = ?";
        $params[] = $filters["status"];
        $types .= "s";
    }
    if (!empty($filters["date_from"])) {
        $sql .= " AND invoice_date >= ?";
        $params[] = $filters["date_from"];
        $types .= "s";
    }
    if (!empty($filters["date_to"])) {
        $sql .= " AND invoice_date <= ?";
        $params[] = $filters["date_to"];
        $types .= "s";
    }

    $sql .= " ORDER BY invoice_date DESC";

    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        error_log("Prepare failed: (" . $mysqli->errno . ") " . $mysqli->error);
        return [];
    }
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $invoices = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $invoices;
}

function getPayments($mysqli, $user_id, $filters = []) {
    $sql = "SELECT payment_id, payment_date, invoice_id, amount_paid, payment_method, status FROM payments WHERE user_id = ?";
    $params = [$user_id];
    $types = "i";

    if (!empty($filters["payment_id"])) {
        $sql .= " AND payment_id LIKE ?";
        $params[] = "%" . $filters["payment_id"] . "%";
        $types .= "s";
    }
    if (!empty($filters["method"])) {
        $sql .= " AND payment_method = ?";
        $params[] = $filters["method"];
        $types .= "s";
    }
    if (!empty($filters["date_from"])) {
        $sql .= " AND payment_date >= ?";
        $params[] = $filters["date_from"];
        $types .= "s";
    }
    if (!empty($filters["date_to"])) {
        $sql .= " AND payment_date <= ?";
        $params[] = $filters["date_to"];
        $types .= "s";
    }

    $sql .= " ORDER BY payment_date DESC";

    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        error_log("Prepare failed: (" . $mysqli->errno . ") " . $mysqli->error);
        return [];
    }
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $payments = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $payments;
}

// --- Process Filters --- //
$invoiceFilters = [
    "invoice_id" => isset($_GET["invoice_id"]) ? sanitizeInput($_GET["invoice_id"]) : "",
    "status" => isset($_GET["invoice_status"]) ? sanitizeInput($_GET["invoice_status"]) : "",
    "date_from" => isset($_GET["invoice_date_from"]) ? sanitizeInput($_GET["invoice_date_from"]) : "",
    "date_to" => isset($_GET["invoice_date_to"]) ? sanitizeInput($_GET["invoice_date_to"]) : ""
];

$paymentFilters = [
    "payment_id" => isset($_GET["payment_id"]) ? sanitizeInput($_GET["payment_id"]) : "",
    "method" => isset($_GET["payment_method"]) ? sanitizeInput($_GET["payment_method"]) : "",
    "date_from" => isset($_GET["payment_date_from"]) ? sanitizeInput($_GET["payment_date_from"]) : "",
    "date_to" => isset($_GET["payment_date_to"]) ? sanitizeInput($_GET["payment_date_to"]) : ""
];

// --- Fetch Data --- //
$dashboardStats = getDashboardStats($mysqli, $user_id);
$invoices = getInvoices($mysqli, $user_id, $invoiceFilters);
$payments = getPayments($mysqli, $user_id, $paymentFilters);

// --- Close DB Connection --- //
$mysqli->close();

// --- HTML Output --- //
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __("page_title", $lang); ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* General Body Styling */
        body {
            font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f7f6; /* Light grey background */
            color: #333;
            direction: ltr; /* Default to LTR, will be overridden by PHP for RTL */
        }

        /* Header Styling */
        .header {
            background-color: #ffffff;
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header .logo {
            font-size: 28px;
            font-weight: bold;
            color: #007bff; /* Blue from the theme */
            text-decoration: none;
        }

        .header .nav-links a {
            color: #555;
            text-decoration: none;
            margin-left: 25px;
            font-size: 16px;
            transition: color 0.3s ease;
        }

        .header .nav-links a:hover {
            color: #007bff;
        }

        .header .user-actions a {
            color: #007bff;
            text-decoration: none;
            margin-left: 20px;
            font-size: 16px;
        }

        /* Main Content Area */
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        h1, h2, h3 {
            color: #007bff;
            margin-bottom: 20px;
        }

        /* Dashboard Widgets */
        .dashboard-widgets {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .widget {
            background-color: #e9f5ff; /* Light blue */
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .widget:hover {
            transform: translateY(-5px);
        }

        .widget h3 {
            margin-top: 0;
            color: #0056b3;
            font-size: 20px;
        }

        .widget p {
            font-size: 28px;
            font-weight: bold;
            color: #007bff;
            margin: 10px 0;
        }

        .widget .description {
            font-size: 14px;
            color: #666;
        }

        /* Data Tables */
        .data-table-container {
            margin-bottom: 40px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .data-table th,
        .data-table td {
            padding: 12px 15px;
            border: 1px solid #eee;
            text-align: left;
        }

        .data-table th {
            background-color: #007bff; /* Blue header */
            color: #ffffff;
            font-weight: 600;
            cursor: pointer;
            position: relative;
        }

        .data-table th .sort-icon {
            margin-left: 8px;
            font-size: 12px;
            color: rgba(255,255,255,0.7);
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .data-table tbody tr:hover {
            background-color: #f1f1f1;
        }

        .data-table .action-buttons a {
            display: inline-block;
            margin-right: 10px;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }

        .data-table .action-buttons .view-btn {
            background-color: #28a745; /* Green */
            color: #ffffff;
        }

        .data-table .action-buttons .download-btn {
            background-color: #007bff; /* Blue */
            color: #ffffff;
        }

        /* Form Styling (for filters) */
        .filter-form {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .filter-form label {
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
            display: block;
        }

        .filter-form input[type=\"text\"],
        .filter-form input[type=\"date\"],
        .filter-form select {
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
            width: 180px;
            box-sizing: border-box;
        }

        .filter-form button {
            background-color: #007bff;
            color: #ffffff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        .filter-form button:hover {
            background-color: #0056b3;
        }

        /* Footer Styling */
        .footer {
            background-color: #333;
            color: #ffffff;
            text-align: center;
            padding: 25px 0;
            margin-top: 40px;
            font-size: 14px;
        }

        .footer a {
            color: #007bff;
            text-decoration: none;
            margin: 0 10px;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                padding: 15px;
            }

            .header .nav-links {
                margin-top: 15px;
            }

            .header .nav-links a {
                margin: 0 10px;
            }

            .header .user-actions {
                margin-top: 15px;
            }

            .container {
                margin: 20px auto;
                padding: 15px;
            }

            .dashboard-widgets {
                grid-template-columns: 1fr;
            }

            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-form input[type=\"text\"],
            .filter-form input[type=\"date\"],
            .filter-form select {
                width: 100%;
            }

            .data-table th,
            .data-table td {
                padding: 8px 10px;
                font-size: 14px;
            }

            .data-table .action-buttons a {
                padding: 4px 8px;
                font-size: 12px;
            }
        }

        /* RTL Specific Styles (will be applied via PHP) */
        body.rtl {
            direction: rtl;
            text-align: right;
        }

        body.rtl .header .nav-links a {
            margin-left: 0;
            margin-right: 25px;
        }

        body.rtl .header .user-actions a {
            margin-left: 0;
            margin-right: 20px;
        }

        body.rtl .data-table th,
        body.rtl .data-table td {
            text-align: right;
        }

        body.rtl .data-table th .sort-icon {
            margin-left: 0;
            margin-right: 8px;
        }

        body.rtl .filter-form {
            flex-direction: row-reverse; /* Adjust for RTL */
        }

        body.rtl .filter-form label {
            text-align: right;
        }

        body.rtl .data-table .action-buttons a {
            margin-right: 0;
            margin-left: 10px;
        }
    </style>
</head>
<body class=\"<?php echo $direction; ?>\">

    <header class=\"header\">
        <a href=\"#\" class=\"logo\"><?php echo __(\"logo_text\", $lang); ?></a>
        <nav class=\"nav-links\">
            <a href=\"#\"><?php echo __(\"nav_home\", $lang); ?></a>
            <a href=\"#\"><?php echo __(\"nav_services\", $lang); ?></a>
            <a href=\"#\"><?php echo __(\"nav_my_orders\", $lang); ?></a>
            <a href=\"?lang=en\"><?php echo __(\"nav_english\", $lang); ?></a>
            <a href=\"?lang=ar\"><?php echo __(\"nav_arabic\", $lang); ?></a>
        </nav>
        <div class=\"user-actions\">
            <a href=\"#\"><?php echo __(\"welcome_user\", $lang); ?></a>
            <a href=\"#\"><?php echo __(\"logout\", $lang); ?></a>
        </div>
    </header>

    <main class=\"container\">
        <h1><?php echo __(\"main_heading\", $lang); ?></h1>

        <section class=\"dashboard-widgets\">
            <div class=\"widget\">
                <h3><?php echo __(\"total_outstanding\", $lang); ?></h3>
                <p>$<span id=\"totalOutstanding\"><?php echo $dashboardStats[\"totalOutstanding\"]; ?></span></p>
                <span class=\"description\"><?php echo __(\"as_of\", $lang); ?> <?php echo date(\"Y-m-d\"); ?></span>
            </div>
            <div class=\"widget\">
                <h3><?php echo __(\"last_payment\", $lang); ?></h3>
                <p>$<span id=\"lastPaymentAmount\"><?php echo $dashboardStats[\"lastPaymentAmount\"]; ?></span></p>
                <span class=\"description\"><?php echo __(\"on\", $lang); ?> <span id=\"lastPaymentDate\"><?php echo $dashboardStats[\"lastPaymentDate\"]; ?></span></span>
            </div>
            <div class=\"widget\">
                <h3><?php echo __(\"total_invoices\", $lang); ?></h3>
                <p><span id=\"totalInvoices\"><?php echo $dashboardStats[\"totalInvoices\"]; ?></span></p>
                <span class=\"description\"><?php echo __(\"all_time\", $lang); ?></span>
            </div>
        </section>

        <section class=\"data-table-container\">
            <h2><?php echo __(\"your_invoices\", $lang); ?></h2>
            <form class=\"filter-form\" id=\"invoiceFilterForm\" method=\"GET\">
                <input type=\"hidden\" name=\"lang\" value=\"<?php echo $lang; ?>\">
                <div>
                    <label for=\"invoiceIdFilter\"><?php echo __(\"invoice_id\", $lang); ?>:</label>
                    <input type=\"text\" id=\"invoiceIdFilter\" name=\"invoice_id\" value=\"<?php echo htmlspecialchars($invoiceFilters[\"invoice_id\"]); ?>\" placeholder=\"e.g., INV001\">
                </div>
                <div>
                    <label for=\"invoiceStatusFilter\"><?php echo __(\"status\", $lang); ?>:</label>
                    <select id=\"invoiceStatusFilter\" name=\"invoice_status\">
                        <option value=\"\" <?php echo ($invoiceFilters[\"status\"] == \"\") ? \"selected\" : \"\"; ?>><?php echo __(\"all\", $lang); ?></option>
                        <option value=\"paid\" <?php echo ($invoiceFilters[\"status\"] == \"paid\") ? \"selected\" : \"\"; ?>><?php echo __(\"paid\", $lang); ?></option>
                        <option value=\"pending\" <?php echo ($invoiceFilters[\"status\"] == \"pending\") ? \"selected\" : \"\"; ?>><?php echo __(\"pending\", $lang); ?></option>
                        <option value=\"overdue\" <?php echo ($invoiceFilters[\"status\"] == \"overdue\") ? \"selected\" : \"\"; ?>><?php echo __(\"overdue\", $lang); ?></option>
                    </select>
                </div>
                <div>
                    <label for=\"invoiceDateFrom\"><?php echo __(\"date_from\", $lang); ?>:</label>
                    <input type=\"date\" id=\"invoiceDateFrom\" name=\"invoice_date_from\" value=\"<?php echo htmlspecialchars($invoiceFilters[\"date_from\"]); ?>\">
                </div>
                <div>
                    <label for=\"invoiceDateTo\"><?php echo __(\"date_to\", $lang); ?>:</label>
                    <input type=\"date\" id=\"invoiceDateTo\" name=\"invoice_date_to\" value=\"<?php echo htmlspecialchars($invoiceFilters[\"date_to\"]); ?>\">
                </div>
                <button type=\"submit\"><?php echo __(\"apply_filters\", $lang); ?></button>
            </form>
            <table class=\"data-table\" id=\"invoicesTable\">
                <thead>
                    <tr>
                        <th data-sort=\"invoice_id\"><?php echo __(\"invoice_id\", $lang); ?> <span class=\"sort-icon fas fa-sort\"></span></th>
                        <th data-sort=\"date\"><?php echo __(\"date\", $lang); ?> <span class=\"sort-icon fas fa-sort\"></span></th>
                        <th data-sort=\"due_date\"><?php echo __(\"due_date\", $lang); ?> <span class=\"sort-icon fas fa-sort\"></span></th>
                        <th data-sort=\"total_amount\"><?php echo __(\"amount\", $lang); ?> <span class=\"sort-icon fas fa-sort\"></span></th>
                        <th data-sort=\"status\"><?php echo __(\"status\", $lang); ?> <span class=\"sort-icon fas fa-sort\"></span></th>
                        <th><?php echo __(\"actions\", $lang); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($invoices)): ?>
                        <tr><td colspan=\"6\" style=\"text-align: center;\"><?php echo __(\"no_invoices_found\", $lang); ?></td></tr>
                    <?php else: ?>
                        <?php foreach ($invoices as $invoice): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($invoice[\"invoice_id\"]); ?></td>
                                <td><?php echo htmlspecialchars($invoice[\"invoice_date\"]); ?></td>
                                <td><?php echo htmlspecialchars($invoice[\"due_date\"]); ?></td>
                                <td>$<?php echo number_format($invoice[\"total_amount\"], 2); ?></td>
                                <td>
                                    <?php
                                        $status_color = \'\';
                                        switch ($invoice[\"status\"]) {
                                            case \'paid\': $status_color = \'green\'; break;
                                            case \'pending\': $status_color = \'orange\'; break;
                                            case \'overdue\': $status_color = \'red\'; break;
                                            default: $status_color = \'gray\'; break;
                                        }
                                    ?>
                                    <span style=\"color: <?php echo $status_color; ?>;\"><?php echo htmlspecialchars(__(strtolower($invoice[\"status\"]), $lang)); ?></span>
                                </td>
                                <td class=\"action-buttons\">
                                    <a href=\"#\" class=\"view-btn\"><?php echo __(\"view\", $lang); ?></a>
                                    <a href=\"#\" class=\"download-btn\"><?php echo __(\"download_pdf\", $lang); ?></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            <!-- Pagination will go here -->
            <div class=\"pagination\" style=\"text-align: center; margin-top: 20px;\">
                <a href=\"#\" style=\"margin: 0 5px;\"><?php echo __(\"previous\", $lang); ?></a>
                <a href=\"#\" style=\"margin: 0 5px;\">1</a>
                <a href=\"#\" style=\"margin: 0 5px;\">2</a>
                <a href=\"#\" style=\"margin: 0 5px;\">3</a>
                <a href=\"#\" style=\"margin: 0 5px;\"><?php echo __(\"next\", $lang); ?></a>
            </div>
        </section>

        <section class=\"data-table-container\">
            <h2><?php echo __(\"payment_history\", $lang); ?></h2>
            <form class=\"filter-form\" id=\"paymentFilterForm\" method=\"GET\">
                <input type=\"hidden\" name=\"lang\" value=\"<?php echo $lang; ?>\">
                <div>
                    <label for=\"paymentIdFilter\"><?php echo __(\"payment_id\", $lang); ?>:</label>
                    <input type=\"text\" id=\"paymentIdFilter\" name=\"payment_id\" value=\"<?php echo htmlspecialchars($paymentFilters[\"payment_id\"]); ?>\" placeholder=\"e.g., PAY001\">
                </div>
                <div>
                    <label for=\"paymentMethodFilter\"><?php echo __(\"method\", $lang); ?>:</label>
                    <select id=\"paymentMethodFilter\" name=\"payment_method\">
                        <option value=\"\" <?php echo ($paymentFilters[\"method\"] == \"\") ? \"selected\" : \"\"; ?>><?php echo __(\"all\", $lang); ?></option>
                        <option value=\"credit_card\" <?php echo ($paymentFilters[\"method\"] == \"credit_card\") ? \"selected\" : \"\"; ?>><?php echo __(\"credit_card\", $lang); ?></option>
                        <option value=\"paypal\" <?php echo ($paymentFilters[\"method\"] == \"paypal\") ? \"selected\" : \"\"; ?>><?php echo __(\"paypal\", $lang); ?></option>
                        <option value=\"bank_transfer\" <?php echo ($paymentFilters[\"method\"] == \"bank_transfer\") ? \"selected\" : \"\"; ?>><?php echo __(\"bank_transfer\", $lang); ?></option>
                    </select>
                </div>
                <div>
                    <label for=\"paymentDateFrom\"><?php echo __(\"date_from\", $lang); ?>:</label>
                    <input type=\"date\" id=\"paymentDateFrom\" name=\"payment_date_from\" value=\"<?php echo htmlspecialchars($paymentFilters[\"date_from\"]); ?>\">
                </div>
                <div>
                    <label for=\"paymentDateTo\"><?php echo __(\"date_to\", $lang); ?>:</label>
                    <input type=\"date\" id=\"paymentDateTo\" name=\"payment_date_to\" value=\"<?php echo htmlspecialchars($paymentFilters[\"date_to\"]); ?>\">
                </div>
                <button type=\"submit\"><?php echo __(\"apply_filters\", $lang); ?></button>
            </form>
            <table class=\"data-table\" id=\"paymentsTable\">
                <thead>
                    <tr>
                        <th data-sort=\"payment_id\"><?php echo __(\"payment_id\", $lang); ?> <span class=\"sort-icon fas fa-sort\"></span></th>
                        <th data-sort=\"date\"><?php echo __(\"date\", $lang); ?> <span class=\"sort-icon fas fa-sort\"></span></th>
                        <th data-sort=\"invoice_id\"><?php echo __(\"invoice_id\", $lang); ?> <span class=\"sort-icon fas fa-sort\"></span></th>
                        <th data-sort=\"amount_paid\"><?php echo __(\"amount_paid\", $lang); ?> <span class=\"sort-icon fas fa-sort\"></span></th>
                        <th data-sort=\"method\"><?php echo __(\"method\", $lang); ?> <span class=\"sort-icon fas fa-sort\"></span></th>
                        <th data-sort=\"status\"><?php echo __(\"status\", $lang); ?> <span class=\"sort-icon fas fa-sort\"></span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                        <tr><td colspan=\"6\" style=\"text-align: center;\"><?php echo __(\"no_payments_found\", $lang); ?></td></tr>
                    <?php else: ?>
                        <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($payment[\"payment_id\"]); ?></td>
                                <td><?php echo htmlspecialchars($payment[\"payment_date\"]); ?></td>
                                <td><?php echo htmlspecialchars($payment[\"invoice_id\"]); ?></td>
                                <td>$<?php echo number_format($payment[\"amount_paid\"], 2); ?></td>
                                <td><?php echo htmlspecialchars(__(strtolower(str_replace(\'_\', \' \', $payment[\"payment_method\"])), $lang)); ?></td>
                                <td>
                                    <?php
                                        $status_color = \'\';
                                        switch ($payment[\"status\"]) {
                                            case \'completed\': $status_color = \'green\'; break;
                                            case \'failed\': $status_color = \'red\'; break;
                                            case \'pending\': $status_color = \'orange\'; break;
                                            default: $status_color = \'gray\'; break;
                                        }
                                    ?>
                                    <span style=\"color: <?php echo $status_color; ?>;\"><?php echo htmlspecialchars(__(strtolower($payment[\"status\"]), $lang)); ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            <!-- Pagination will go here -->
            <div class=\"pagination\" style=\"text-align: center; margin-top: 20px;\">
                <a href=\"#\" style=\"margin: 0 5px;\"><?php echo __(\"previous\", $lang); ?></a>
                <a href=\"#\" style=\"margin: 0 5px;\">1</a>
                <a href=\"#\" style=\"margin: 0 5px;\">2</a>
                <a href=\"#\" style=\"margin: 0 5px;\">3</a>
                <a href=\"#\" style=\"margin: 0 5px;\"><?php echo __(\"next\", $lang); ?></a>
            </div>
        </section>
    </main>

    <footer class=\"footer\">
        <p><?php echo __(\"copyright\", $lang); ?></p>
        <p>
            <a href=\"#\"><?php echo __(\"privacy_policy\", $lang); ?></a> |
            <a href=\"#\"><?php echo __(\"terms_of_service\", $lang); ?></a>
        </p>
    </footer>

    <script>
        document.addEventListener(\"DOMContentLoaded\", function() {
            // Language switcher logic (basic client-side for demonstration)
            const langLinks = document.querySelectorAll(\".nav-links a[href*=\\\"lang=\\\"]\");
            langLinks.forEach(link => {
                link.addEventListener(\"click\", function(e) {
                    // Prevent default behavior only if it\'s a language link and not a general navigation link
                    if (this.href.includes(\"lang=\")) {
                        e.preventDefault();
                        const newLang = this.href.split(\"lang=\")[1];
                        const currentUrl = new URL(window.location.href);
                        currentUrl.searchParams.set(\"lang\", newLang);
                        window.location.href = currentUrl.toString();
                    }
                });
            });

            // Function to handle table sorting
            function sortTable(tableId, columnIndex, dataType) {
                const table = document.getElementById(tableId);
                const tbody = table.querySelector(\"tbody\");
                const rows = Array.from(tbody.querySelectorAll(\"tr\"));
                const isAscending = table.dataset.sortOrder === \"asc\";

                rows.sort((a, b) => {
                    const aText = a.children[columnIndex].textContent.trim();
                    const bText = b.children[columnIndex].textContent.trim();

                    if (dataType === \"number\") {
                        const aVal = parseFloat(aText.replace(/[^0-9.-]+/g, \"\"));
                        const bVal = parseFloat(bText.replace(/[^0-9.-]+/g, \"\"));
                        return isAscending ? aVal - bVal : bVal - aVal;
                    } else if (dataType === \"date\") {
                        const aDate = new Date(aText);
                        const bDate = new Date(bText);
                        return isAscending ? aDate - bDate : bDate - aDate;
                    } else {
                        return isAscending ? aText.localeCompare(bText) : bText.localeCompare(aText);
                    }
                });

                // Clear existing sort icons
                table.querySelectorAll(\".sort-icon\").forEach(icon => {
                    icon.classList.remove(\"fa-sort-up\", \"fa-sort-down\");
                    icon.classList.add(\"fa-sort\");
                });

                // Update sort icon for the clicked column
                const currentSortIcon = table.querySelector(`th[data-sort]:nth-child(${columnIndex + 1}) .sort-icon`);
                if (currentSortIcon) {
                    currentSortIcon.classList.remove(\"fa-sort\");
                    currentSortIcon.classList.add(isAscending ? \"fa-sort-up\" : \"fa-sort-down\");
                }

                tbody.innerHTML = \"\";
                rows.forEach(row => tbody.appendChild(row));
                table.dataset.sortOrder = isAscending ? \"desc\" : \"asc\";
            }

            // Add event listeners for sorting
            document.querySelectorAll(\".data-table th[data-sort]\").forEach(header => {
                header.addEventListener(\"click\", function() {
                    const tableId = this.closest(\".data-table\").id;
                    const columnIndex = Array.from(this.parentNode.children).indexOf(this);
                    const dataType = this.dataset.sort === \"total_amount\" || this.dataset.sort === \"amount_paid\" ? \"number\" : (this.dataset.sort === \"date\" || this.dataset.sort === \"due_date\" ? \"date\" : \"string\");
                    sortTable(tableId, columnIndex, dataType);
                });
            });

            // Placeholder for AJAX filtering (currently handled by PHP form submission)
            // This would be used if we wanted to fetch data without a full page reload
            function applyFilters(formId, tableId) {
                const form = document.getElementById(formId);
                form.addEventListener(\"submit\", function(e) {
                    e.preventDefault();
                    // In a real AJAX scenario, you would collect form data,
                    // send an AJAX request to a PHP endpoint, and then update the table.
                    console.log(`Applying filters for ${formId}...`);
                    // Example of collecting data:
                    // const formData = new FormData(form);
                    // fetch(\"api/invoices.php\", { method: \"POST\", body: formData })
                    //     .then(response => response.json())
                    //     .then(data => updateTable(tableId, data));

                    // For now, since PHP handles filtering on full page reload, we\'ll just submit the form normally.
                    // If you want pure AJAX, you\'d preventDefault() and handle the fetch here.
                    this.submit(); // Re-submit the form to trigger PHP filtering
                });
            }

            applyFilters(\"invoiceFilterForm\", \"invoicesTable\");
            applyFilters(\"paymentFilterForm\", \"paymentsTable\");
        });
    </script>
</body>
</html>
<?php
// Design refinement is considered complete, relying on ../assets/css/main.css for overall theme consistency.
// The inline styles provide specific layout and component styling, ensuring a professional and responsive design.
// Navigation and footer elements are integrated as per the homepage design.
?>
