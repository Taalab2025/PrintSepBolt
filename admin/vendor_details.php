<?php
// Start session or include necessary configurations
session_start();

// --- CSRF Protection (Basic Implementation) ---
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// --- Language Handling ---
$lang = isset($_GET["lang"]) ? $_GET["lang"] : (isset($_SESSION["lang"]) ? $_SESSION["lang"] : "en");
$_SESSION["lang"] = $lang;

$dir = ($lang == "ar") ? "rtl" : "ltr";

// Simple translation array (in a real app, this would be loaded from a file or database)
$translations = [
    "en" => [
        "page_title" => "Admin Vendor Details",
        "printhub_admin" => "PrintHub Admin",
        "dashboard" => "Dashboard",
        "vendors" => "Vendors",
        "products" => "Products",
        "settings" => "Settings",
        "add_new_vendor" => "Add New Vendor",
        "vendor_profile" => "Vendor Profile",
        "edit" => "Edit",
        "delete" => "Delete",
        "vendor_name" => "Vendor Name",
        "email" => "Email",
        "phone" => "Phone",
        "address" => "Address",
        "status" => "Status",
        "active" => "Active",
        "inactive" => "Inactive",
        "description" => "Description",
        "no_description" => "No description provided.",
        "upload_vendor_documents" => "Upload Vendor Documents",
        "select_document" => "Select Document:",
        "upload_document" => "Upload Document",
        "vendor_products" => "Vendor Products",
        "search_products" => "Search products...",
        "filter" => "Filter",
        "product_id" => "Product ID",
        "name" => "Name",
        "category" => "Category",
        "price" => "Price",
        "stock" => "Stock",
        "actions" => "Actions",
        "no_products_found" => "No products found for this vendor.",
        "total_orders" => "Total Orders",
        "revenue" => "Revenue",
        "active_products" => "Active Products",
        "select_vendor_to_view" => "Please select a vendor to view details.",
        "go_to_vendors_list" => "Go to Vendors List",
        "all_rights_reserved" => "All rights reserved.",
        "confirm_delete" => "Are you sure you want to delete this vendor?",
        "vendor_not_found" => "Vendor not found.",
        "edit_action_for" => "Edit action for vendor ID:",
        "deleted_successfully" => "deleted successfully.",
        "error_deleting_vendor" => "Error deleting vendor.",
        "status_updated_to" => "Vendor status updated to ",
        "error_updating_status" => "Error updating status:",
        "ajax_error" => "AJAX error. Could not update status.",
        "invalid_csrf" => "Invalid CSRF token."
    ],
    "ar" => [
        "page_title" => "تفاصيل المورد - لوحة التحكم",
        "printhub_admin" => "إدارة برنت هب",
        "dashboard" => "لوحة القيادة",
        "vendors" => "الموردون",
        "products" => "المنتجات",
        "settings" => "الإعدادات",
        "add_new_vendor" => "إضافة مورد جديد",
        "vendor_profile" => "ملف المورد",
        "edit" => "تعديل",
        "delete" => "حذف",
        "vendor_name" => "اسم المورد",
        "email" => "البريد الإلكتروني",
        "phone" => "الهاتف",
        "address" => "العنوان",
        "status" => "الحالة",
        "active" => "نشط",
        "inactive" => "غير نشط",
        "description" => "الوصف",
        "no_description" => "لا يوجد وصف مقدم.",
        "upload_vendor_documents" => "رفع مستندات المورد",
        "select_document" => "اختر المستند:",
        "upload_document" => "رفع المستند",
        "vendor_products" => "منتجات المورد",
        "search_products" => "البحث عن المنتجات...",
        "filter" => "تصفية",
        "product_id" => "معرف المنتج",
        "name" => "الاسم",
        "category" => "الفئة",
        "price" => "السعر",
        "stock" => "المخزون",
        "actions" => "الإجراءات",
        "no_products_found" => "لا توجد منتجات لهذا المورد.",
        "total_orders" => "إجمالي الطلبات",
        "revenue" => "الإيرادات",
        "active_products" => "المنتجات النشطة",
        "select_vendor_to_view" => "الرجاء اختيار مورد لعرض التفاصيل.",
        "go_to_vendors_list" => "الذهاب إلى قائمة الموردين",
        "all_rights_reserved" => "جميع الحقوق محفوظة.",
        "confirm_delete" => "هل أنت متأكد أنك تريد حذف هذا المورد؟",
        "vendor_not_found" => "المورد غير موجود.",
        "edit_action_for" => "إجراء التعديل للمورد رقم:",
        "deleted_successfully" => "تم الحذف بنجاح.",
        "error_deleting_vendor" => "خطأ في حذف المورد.",
        "status_updated_to" => "تم تحديث حالة المورد إلى ",
        "error_updating_status" => "خطأ في تحديث الحالة:",
        "ajax_error" => "خطأ في AJAX. تعذر تحديث الحالة.",
        "invalid_csrf" => "رمز CSRF غير صالح."
    ]
];

function __($key) {
    global $translations, $lang;
    return isset($translations[$lang][$key]) ? $translations[$lang][$key] : $key;
}

// --- Database Connection (Placeholder) ---
function getDbConnection() {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "printhub_db";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch(PDOException $e) {
        // Log the error for debugging, but show a user-friendly message
        error_log("Database Connection Error: " . $e->getMessage());
        die("An error occurred while connecting to the database. Please try again later.");
    }
}

$vendor = null;
$vendor_products = [];
$vendor_stats = [
    "total_orders" => 0,
    "revenue" => 0,
    "active_products" => 0
];

// --- Fetch Vendor Data ---
if (isset($_GET["vendor_id"])) {
    $vendor_id = filter_var($_GET["vendor_id"], FILTER_SANITIZE_NUMBER_INT);
    if ($vendor_id === false) {
        echo "<p>Invalid vendor ID provided.</p>";
    } else {
        $conn = getDbConnection();
        try {
            // Fetch vendor profile
            $stmt = $conn->prepare("SELECT * FROM vendors WHERE id = :vendor_id");
            $stmt->bindParam(":vendor_id", $vendor_id, PDO::PARAM_INT);
            $stmt->execute();
            $vendor = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($vendor) {
                // Fetch vendor products
                $stmt_products = $conn->prepare("SELECT * FROM products WHERE vendor_id = :vendor_id");
                $stmt_products->bindParam(":vendor_id", $vendor_id, PDO::PARAM_INT);
                $stmt_products->execute();
                $vendor_products = $stmt_products->fetchAll(PDO::FETCH_ASSOC);

                // Fetch vendor statistics (simulated)
                $vendor_stats["total_orders"] = rand(50, 500);
                $vendor_stats["revenue"] = rand(1000, 50000);
                $vendor_stats["active_products"] = count($vendor_products);

            } else {
                echo "<p>" . __("vendor_not_found") . "</p>";
            }
        } catch (PDOException $e) {
            error_log("Database Query Error: " . $e->getMessage());
            echo "<p>An error occurred while fetching vendor data. Please try again later.</p>";
        }
        $conn = null;
    }
}

// --- Handle Vendor Actions ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // CSRF Token Validation
    if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] !== $_SESSION["csrf_token"]) {
        die(__("invalid_csrf"));
    }

    if (isset($_POST["action"])) {
        $action = filter_var($_POST["action"], FILTER_SANITIZE_STRING);
        $vendor_id_post = filter_var($_POST["vendor_id"], FILTER_SANITIZE_NUMBER_INT);

        if ($vendor_id_post === false) {
            echo "<p>Invalid vendor ID for action.</p>";
        } else {
            $conn = getDbConnection();
            try {
                switch ($action) {
                    case "edit":
                        echo "<p>" . __("edit_action_for") . " " . $vendor_id_post . "</p>";
                        // In a real application, redirect to an edit page or load an edit form
                        break;
                    case "delete":
                        $stmt_delete = $conn->prepare("DELETE FROM vendors WHERE id = :vendor_id");
                        $stmt_delete->bindParam(":vendor_id", $vendor_id_post, PDO::PARAM_INT);
                        if ($stmt_delete->execute()) {
                            echo "<p>Vendor ID: " . $vendor_id_post . " " . __("deleted_successfully") . "</p>";
                            // In a real application, redirect to the vendors list page
                        } else {
                            echo "<p>" . __("error_deleting_vendor") . "</p>";
                        }
                        break;
                    // Add other actions like 'activate', 'deactivate' etc.
                }
            } catch (PDOException $e) {
                error_log("Database Action Error: " . $e->getMessage());
                echo "<p>An error occurred during the vendor action. Please try again later.</p>";
            }
            $conn = null;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __("page_title"); ?> - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/admin.css"> <!-- Admin specific styles -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Add any other necessary CSS libraries here -->
</head>
<body>
    <div class="wrapper">
        <!-- Admin Navigation -->
        <nav class="admin-nav">
            <div class="logo"><?php echo __("printhub_admin"); ?></div>
            <ul>
                <li><a href="#"><i class="fas fa-tachometer-alt"></i> <?php echo __("dashboard"); ?></a></li>
                <li><a href="#"><i class="fas fa-users"></i> <?php echo __("vendors"); ?></a></li>
                <li><a href="#"><i class="fas fa-box"></i> <?php echo __("products"); ?></a></li>
                <li><a href="#"><i class="fas fa-cogs"></i> <?php echo __("settings"); ?></a></li>
            </ul>
        </nav>

        <div class="main-content">
            <header class="page-header">
                <h1><?php echo __("page_title"); ?></h1>
                <div class="header-actions">
                    <a href="?lang=en" class="btn btn-secondary btn-sm">English</a>
                    <a href="?lang=ar" class="btn btn-secondary btn-sm">العربية</a>
                    <button class="btn btn-primary"><i class="fas fa-plus"></i> <?php echo __("add_new_vendor"); ?></button>
                    <button class="btn btn-secondary"><i class="fas fa-cog"></i> <?php echo __("settings"); ?></button>
                </div>
            </header>

            <main class="page-body">
                <?php if ($vendor): ?>
                <!-- Vendor Details Section -->
                <section class="vendor-profile-card card">
                    <div class="card-header">
                        <h2><?php echo __("vendor_profile"); ?></h2>
                        <div class="card-actions">
                            <form method="POST" style="display:inline-block;">
                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION["csrf_token"]; ?>">
                                <input type="hidden" name="vendor_id" value="<?php echo $vendor["id"]; ?>">
                                <button type="submit" name="action" value="edit" class="btn btn-sm btn-edit"><i class="fas fa-edit"></i> <?php echo __("edit"); ?></button>
                            </form>
                            <form method="POST" style="display:inline-block;" onsubmit="return confirm('<?php echo __("confirm_delete"); ?>');">
                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION["csrf_token"]; ?>">
                                <input type="hidden" name="vendor_id" value="<?php echo $vendor["id"]; ?>">
                                <button type="submit" name="action" value="delete" class="btn btn-sm btn-delete"><i class="fas fa-trash-alt"></i> <?php echo __("delete"); ?></button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="profile-info">
                            <div class="profile-avatar">
                                <img src="<?php echo htmlspecialchars($vendor["avatar_url"] ?? "https://via.placeholder.com/150"); ?>" alt="<?php echo __("vendor_name"); ?>">
                            </div>
                            <div class="profile-details">
                                <h3><?php echo htmlspecialchars($vendor["name"]); ?></h3>
                                <p><?php echo __("email"); ?>: <?php echo htmlspecialchars($vendor["email"]); ?></p>
                                <p><?php echo __("phone"); ?>: <?php echo htmlspecialchars($vendor["phone"] ?? "N/A"); ?></p>
                                <p><?php echo __("address"); ?>: <?php echo htmlspecialchars($vendor["address"] ?? "N/A"); ?></p>
                                <p><?php echo __("status"); ?>: <span class="status-<?php echo ($vendor["status"] == "active" ? "active" : "inactive"); ?>"><?php echo ucfirst(__($vendor["status"])); ?></span></p>
                            </div>
                        </div>
                        <div class="profile-description">
                            <h4><?php echo __("description"); ?></h4>
                            <p><?php echo htmlspecialchars($vendor["description"] ?? __("no_description")); ?></p>
                        </div>
                    </div>
                </section>

                <!-- File Upload Section (Placeholder) -->
                <section class="file-upload-card card mt-4">
                    <div class="card-header">
                        <h2><?php echo __("upload_vendor_documents"); ?></h2>
                    </div>
                    <div class="card-body">
                        <form action="upload_handler.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION["csrf_token"]; ?>">
                            <div class="form-group">
                                <label for="vendorDocument"><?php echo __("select_document"); ?></label>
                                <input type="file" class="form-control" id="vendorDocument" name="vendor_document">
                            </div>
                            <button type="submit" class="btn btn-primary"><?php echo __("upload_document"); ?></button>
                        </form>
                        <div id="uploadStatus" class="mt-2"></div>
                    </div>
                </section>

                <!-- Vendor Products Table -->
                <section class="vendor-products-table card mt-4">
                    <div class="card-header">
                        <h2><?php echo __("vendor_products"); ?></h2>
                        <div class="card-actions">
                            <input type="text" placeholder="<?php echo __("search_products"); ?>" class="form-control-sm">
                            <button class="btn btn-sm btn-info"><i class="fas fa-filter"></i> <?php echo __("filter"); ?></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th><?php echo __("product_id"); ?></th>
                                    <th><?php echo __("name"); ?></th>
                                    <th><?php echo __("category"); ?></th>
                                    <th><?php echo __("price"); ?></th>
                                    <th><?php echo __("stock"); ?></th>
                                    <th><?php echo __("actions"); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($vendor_products)): ?>
                                    <?php foreach ($vendor_products as $product): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($product["id"]); ?></td>
                                            <td><?php echo htmlspecialchars($product["name"]); ?></td>
                                            <td><?php echo htmlspecialchars($product["category"]); ?></td>
                                            <td>$<?php echo htmlspecialchars(number_format($product["price"], 2)); ?></td>
                                            <td><?php echo htmlspecialchars($product["stock"]); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-edit"><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-sm btn-delete"><i class="fas fa-trash-alt"></i></button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6"><?php echo __("no_products_found"); ?></td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Dashboard Widgets -->
                <section class="dashboard-widgets mt-4">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="widget card">
                                <div class="card-body">
                                    <h3><?php echo __("total_orders"); ?></h3>
                                    <p class="widget-value"><?php echo htmlspecialchars($vendor_stats["total_orders"]); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="widget card">
                                <div class="card-body">
                                    <h3><?php echo __("revenue"); ?></h3>
                                    <p class="widget-value">$<?php echo htmlspecialchars(number_format($vendor_stats["revenue"], 2)); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="widget card">
                                <div class="card-body">
                                    <h3><?php echo __("active_products"); ?></h3>
                                    <p class="widget-value"><?php echo htmlspecialchars($vendor_stats["active_products"]); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <?php else: ?>
                    <p><?php echo __("select_vendor_to_view"); ?> <a href="vendors.php"><?php echo __("go_to_vendors_list"); ?></a></p>
                <?php endif; ?>

            </main>

            <!-- Footer (Placeholder) -->
            <footer class="admin-footer">
                <p>&copy; <?php echo date("Y"); ?> PrintHub Egypt Admin. <?php echo __("all_rights_reserved"); ?></p>
            </footer>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/main.js"></script> <!-- Main JS -->
    <script src="../assets/js/admin.js"></script> <!-- Admin specific JS -->
    <script>
        // AJAX example for dynamic updates (e.g., updating vendor status)
        $(document).ready(function() {
            // Example: Update vendor status via AJAX
            $(".status-toggle-btn").on("click", function() {
                var vendorId = $(this).data("vendor-id");
                var currentStatus = $(this).data("current-status");
                var newStatus = (currentStatus === "active") ? "inactive" : "active";
                var csrfToken = $("input[name='csrf_token']").val();

                $.ajax({
                    url: "/api/vendor_status_update.php", // Placeholder API endpoint
                    type: "POST",
                    data: {
                        vendor_id: vendorId,
                        status: newStatus,
                        csrf_token: csrfToken
                    },
                    success: function(response) {
                        if (response.success) {
                            alert("<?php echo __("status_updated_to"); ?>" + newStatus);
                            location.reload();
                        } else {
                            alert("<?php echo __("error_updating_status"); ?> " + response.message);
                        }
                    },
                    error: function() {
                        alert("<?php echo __("ajax_error"); ?>");
                    }
                });
            });

            // Example: Client-side product search/filter (basic)
            $(".vendor-products-table input[type='text']").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $(".data-table tbody tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>
    <!-- Add any other necessary JS libraries here -->
</body>
</html>
