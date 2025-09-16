<?php
// Start session for CSRF protection
session_start();

// Database connection (replace with your actual database credentials)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "printhub_egypt";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION["csrf_token"];

// Handle form submission
$form_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // CSRF protection check
    if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] !== $_SESSION["csrf_token"]) {
        die("CSRF token validation failed.");
    }

    $name = sanitize_input($_POST["name"]);
    $email = sanitize_input($_POST["email"]);
    $message = sanitize_input($_POST["message"]);

    // Basic server-side validation
    if (empty($name) || empty($email) || empty($message)) {
        $form_message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_message = "Invalid email format.";
    } else {
        // In a real application, you would save this to a database or send an email
        // For now, just simulate success
        $form_message = "Thank you for your message, {$name}! We will get back to you soon.";
        // Clear form fields after successful submission
        $_POST = array(); 
    }
}

// Fetch vendor data from database (example query)
$vendor_id = 1; // This would typically come from the URL or session
$sql = "SELECT * FROM vendors WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$result = $stmt->get_result();

$vendor_data = [
    "name" => "Default Vendor Name",
    "description" => "Default vendor description. Lorem ipsum dolor sit amet, consectetur adipiscing elit.",
    "services" => "Offset Printing,Digital Printing,Large Format Printing,Binding & Finishing",
    "products" => [
        ["name" => "Business Cards", "price" => "$25", "description" => "Standard business cards, 300gsm."],
        ["name" => "Flyers A5", "price" => "$50", "description" => "A5 flyers, glossy finish."],
        ["name" => "Brochures Tri-fold", "price" => "$100", "description" => "Tri-fold brochures, matte finish."]
    ],
    "projects_completed" => 1200,
    "happy_customers" => 850,
    "years_in_business" => 10
];

if ($result->num_rows > 0) {
    $vendor_data = $result->fetch_assoc();
    // Assuming services and products are stored as JSON or comma-separated strings
    $vendor_data["services"] = explode(",", $vendor_data["services"]);
    // If products are stored as JSON, decode them here
    // $vendor_data["products"] = json_decode($vendor_data["products"], true);
} else {
    // Handle case where vendor is not found
    // For this example, we\'ll use default data
}

$vendor_name = $vendor_data["name"];
$vendor_description = $vendor_data["description"];
$vendor_services = $vendor_data["services"];
$vendor_products = $vendor_data["products"];
$vendor_stats = [
    "Projects Completed" => $vendor_data["projects_completed"],
    "Happy Customers" => $vendor_data["happy_customers"],
    "Years in Business" => $vendor_data["years_in_business"]
];

// Bilingual support
$lang = isset($_GET["lang"]) && $_GET["lang"] == "ar" ? "ar" : "en";
$dir = ($lang == "ar") ? "rtl" : "ltr";

$translations = [
    "en" => [
        "page_title" => "Vendor Profile",
        "vendor_name_label" => "Vendor Name",
        "vendor_description_label" => "Description",
        "services_label" => "Services Offered",
        "products_label" => "Products & Pricing",
        "stats_label" => "Statistics",
        "contact_label" => "Contact Vendor",
        "name_field" => "Name",
        "email_field" => "Email",
        "message_field" => "Message",
        "home" => "Home",
        "services_nav" => "Services",
        "vendors_nav" => "Vendors",
        "contact_nav" => "Contact",
        "all_rights_reserved" => "All rights reserved.",
        "product_name" => "Product Name",
        "product_price" => "Price",
        "product_description" => "Description",
        "dashboard_title" => "Vendor Dashboard Overview",
        "total_orders" => "Total Orders",
        "revenue" => "Revenue",
        "pending_orders" => "Pending Orders"
    ],
    "ar" => [
        "page_title" => "ملف تعريف البائع",
        "vendor_name_label" => "اسم البائع",
        "vendor_description_label" => "الوصف",
        "services_label" => "الخدمات المقدمة",
        "products_label" => "المنتجات والأسعار",
        "stats_label" => "الإحصائيات",
        "contact_label" => "اتصل بالبائع",
        "name_field" => "الاسم",
        "email_field" => "البريد الإلكتروني",
        "message_field" => "الرسالة",
        "home" => "الرئيسية",
        "services_nav" => "الخدمات",
        "vendors_nav" => "البائعون",
        "contact_nav" => "اتصل بنا",
        "all_rights_reserved" => "جميع الحقوق محفوظة.",
        "product_name" => "اسم المنتج",
        "product_price" => "السعر",
        "product_description" => "الوصف",
        "dashboard_title" => "نظرة عامة على لوحة تحكم البائع",
        "total_orders" => "إجمالي الطلبات",
        "revenue" => "الإيرادات",
        "pending_orders" => "الطلبات المعلقة"
    ]
];

$t = $translations[$lang];

$conn->close();
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t["page_title"]; ?> - PrintHub Egypt</title>
    <link rel="stylesheet" href="../../assets/css/main.css">
    <link rel="stylesheet" href="../../assets/css/vendor.css">
    <?php if ($lang == "ar"): ?>
        <link rel="stylesheet" href="../../assets/css/rtl.css">
    <?php endif; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <nav>
            <div class="container">
                <a href="#" class="logo">PrintHub Egypt</a>
                <ul>
                    <li><a href="#"><?php echo $t["home"]; ?></a></li>
                    <li><a href="#"><?php echo $t["services_nav"]; ?></a></li>
                    <li><a href="#"><?php echo $t["vendors_nav"]; ?></a></li>
                    <li><a href="#"><?php echo $t["contact_nav"]; ?></a></li>
                    <li><a href="?lang=en">EN</a> | <a href="?lang=ar">AR</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container vendor-profile-page">
        <section class="vendor-header">
            <h1><?php echo $t["page_title"]; ?></h1>
            <div class="vendor-info">
                <h2><?php echo $vendor_name; ?></h2>
                <p><?php echo $vendor_description; ?></p>
            </div>
        </section>

        <section class="vendor-details">
            <div class="services-offered">
                <h3><?php echo $t["services_label"]; ?></h3>
                <ul>
                    <?php foreach ($vendor_services as $service): ?>
                        <li><?php echo $service; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="products-pricing">
                <h3><?php echo $t["products_label"]; ?></h3>
                <div class="data-table">
                    <table>
                        <thead>
                            <tr>
                                <th><?php echo $t["product_name"]; ?></th>
                                <th><?php echo $t["product_price"]; ?></th>
                                <th><?php echo $t["product_description"]; ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($vendor_products as $product): ?>
                                <tr>
                                    <td><?php echo $product["name"]; ?></td>
                                    <td><?php echo $product["price"]; ?></td>
                                    <td><?php echo $product["description"]; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="vendor-statistics">
                <h3><?php echo $t["stats_label"]; ?></h3>
                <div class="stats-grid">
                    <?php foreach ($vendor_stats as $stat_name => $stat_value): ?>
                        <div class="stat-item">
                            <h4><?php echo $stat_value; ?></h4>
                            <p><?php echo $stat_name; ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="vendor-dashboard-overview">
                <h3><?php echo $t["dashboard_title"]; ?></h3>
                <div class="dashboard-widgets">
                    <div class="widget">
                        <h4><?php echo $t["total_orders"]; ?></h4>
                        <p>500</p>
                    </div>
                    <div class="widget">
                        <h4><?php echo $t["revenue"]; ?></h4>
                        <p>$15,000</p>
                    </div>
                    <div class="widget">
                        <h4><?php echo $t["pending_orders"]; ?></h4>
                        <p>25</p>
                    </div>
                </div>
            </div>

            <div class="contact-form">
                <h3><?php echo $t["contact_label"]; ?></h3>
                <?php if (!empty($form_message)): ?>
                    <p class="form-message"><?php echo $form_message; ?></p>
                <?php endif; ?>
                <form action="" method="POST" id="contactVendorForm">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="form-group">
                        <label for="name"><?php echo $t["name_field"]; ?>:</label>
                        <input type="text" id="name" name="name" value="<?php echo isset($_POST["name"]) ? htmlspecialchars($_POST["name"]) : ""; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email"><?php echo $t["email_field"]; ?>:</label>
                        <input type="email" id="email" name="email" value="<?php echo isset($_POST["email"]) ? htmlspecialchars($_POST["email"]) : ""; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="message"><?php echo $t["message_field"]; ?>:</label>
                        <textarea id="message" name="message" rows="5" required><?php echo isset($_POST["message"]) ? htmlspecialchars($_POST["message"]) : ""; ?></textarea>
                    </div>
                    <button type="submit" class="btn-primary"><?php echo $t["contact_label"]; ?></button>
                </form>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> PrintHub Egypt. <?php echo $t["all_rights_reserved"]; ?></p>
        </div>
    </footer>

    <script src="../../assets/js/main.js"></script>
    <script src="../../assets/js/vendor.js"></script>
</body>
</html>