<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - Vendor Services</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <!-- Additional CSS for vendor services page can be linked here -->
    <style>
    /* General Body and Container Styles */
    body {
        font-family: 'Arial', sans-serif; /* Placeholder for specific typography */
        margin: 0;
        padding: 0;
        background-color: #f4f7f6; /* Light background for modern feel */
        color: #333;
    }

    .container {
        width: 90%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px 0;
    }

    /* Hero Section */
    .hero-section {
        background-color: #2c3e50; /* Dark blue, matching homepage theme */
        color: #ffffff;
        padding: 60px 0;
        text-align: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .hero-section h1 {
        font-size: 2.8em;
        margin-bottom: 10px;
    }

    .hero-section p {
        font-size: 1.2em;
        opacity: 0.9;
    }

    /* Section Styling */
    section {
        padding: 40px 0;
        background-color: #ffffff;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        border-radius: 8px;
    }

    section h2 {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 30px;
        font-size: 2em;
    }

    /* Dashboard Widgets */
    .dashboard-widgets {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .widget {
        background-color: #ecf0f1; /* Light grey */
        padding: 25px;
        border-radius: 8px;
        text-align: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .widget:hover {
        transform: translateY(-5px);
    }

    .widget h3 {
        color: #3498db; /* Blue accent */
        margin-bottom: 10px;
        font-size: 1.5em;
    }

    .widget p {
        font-size: 2em;
        font-weight: bold;
        color: #2c3e50;
    }

    /* Service Listing Table */
    .add-service-btn {
        display: block;
        width: fit-content;
        margin: 0 auto 30px auto;
        padding: 12px 25px;
        background-color: #27ae60; /* Green accent */
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1em;
        transition: background-color 0.3s ease;
    }

    .add-service-btn:hover {
        background-color: #229a54;
    }

    .data-table-container {
        overflow-x: auto;
    }

    .service-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .service-table th,
    .service-table td {
        padding: 12px 15px;
        border: 1px solid #ddd;
        text-align: left;
    }

    .service-table th {
        background-color: #34495e; /* Darker blue */
        color: white;
        font-weight: bold;
    }

    .service-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .service-table tr:hover {
        background-color: #f1f1f1;
    }

    .edit-btn,
    .delete-btn {
        padding: 8px 12px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        margin-right: 5px;
        transition: background-color 0.3s ease;
    }

    .edit-btn {
        background-color: #3498db; /* Blue */
        color: white;
    }

    .edit-btn:hover {
        background-color: #2186c4;
    }

    .delete-btn {
        background-color: #e74c3c; /* Red */
        color: white;
    }

    .delete-btn:hover {
        background-color: #d62c1a;
    }

    /* Form Styling */
    .service-management-form form {
        background-color: #fcfcfc;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        max-width: 600px;
        margin: 30px auto;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #555;
    }

    .form-group input[type="text"],
    .form-group input[type="number"],
    .form-group input[type="file"],
    .form-group textarea {
        width: calc(100% - 22px); /* Account for padding and border */
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 1em;
        box-sizing: border-box;
    }

    .form-group textarea {
        resize: vertical;
    }

    .submit-btn {
        display: block;
        width: 100%;
        padding: 12px 20px;
        background-color: #3498db; /* Blue */
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1.1em;
        transition: background-color 0.3s ease;
    }

    .submit-btn:hover {
        background-color: #2186c4;
    }

    /* AJAX Example Section */
    .ajax-example {
        text-align: center;
    }

    #load-more-services {
        padding: 10px 20px;
        background-color: #f39c12; /* Orange accent */
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1em;
        transition: background-color 0.3s ease;
    }

    #load-more-services:hover {
        background-color: #e08e0b;
    }

    #dynamic-content {
        margin-top: 20px;
        padding: 15px;
        border: 1px dashed #ccc;
        border-radius: 5px;
        min-height: 50px;
        background-color: #fcfcfc;
    }

    /* RTL Support */
    [dir="rtl"] body {
        direction: rtl;
        text-align: right;
    }

    [dir="rtl"] .service-table th,
    [dir="rtl"] .service-table td {
        text-align: right;
    }

    [dir="rtl"] .edit-btn,
    [dir="rtl"] .delete-btn {
        margin-right: 0;
        margin-left: 5px;
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .hero-section h1 {
            font-size: 2em;
        }

        .hero-section p {
            font-size: 1em;
        }

        .dashboard-widgets {
            grid-template-columns: 1fr;
        }

        .service-table th,
        .service-table td {
            padding: 8px 10px;
            font-size: 0.9em;
        }

        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group input[type="file"],
        .form-group textarea {
            width: calc(100% - 20px);
        }
    }

    @media (max-width: 480px) {
        .container {
            width: 95%;
        }

        .hero-section {
            padding: 40px 0;
        }

        section {
            padding: 20px 0;
        }

        .widget h3 {
            font-size: 1.2em;
        }

        .widget p {
            font-size: 1.5em;
        }

        .add-service-btn {
            font-size: 0.9em;
            padding: 10px 20px;
        }

        .edit-btn,
        .delete-btn {
            padding: 6px 10px;
            font-size: 0.8em;
        }

        .service-management-form form {
            padding: 20px;
        }

        .submit-btn {
            font-size: 1em;
            padding: 10px 15px;
        }
    }
</style>
</head>
<body>
    <?php
    // PHP for language selection and session management
    $lang = isset($_GET["lang"]) ? $_GET["lang"] : "en"; // Default to English
    if ($lang == "ar") {
        echo "<script>document.documentElement.setAttribute('dir', 'rtl');</script>";
    } else {
        echo "<script>document.documentElement.setAttribute('dir', 'ltr');</script>";
    }
    
    // Include header (placeholder)
    include "../includes/header.php";
    ?>

    <main class="vendor-services-page">
        <section class="hero-section">
            <div class="container">
                <h1><?php echo ($lang == "ar") ? "خدمات البائعين" : "Vendor Services"; ?></h1>
                <p><?php echo ($lang == "ar") ? "إدارة خدماتك ومنتجاتك بسهولة وفعالية." : "Manage your services and products with ease and efficiency."; ?></p>
            </div>
        </section>

        <section class="dashboard-overview">
            <div class="container">
                <h2><?php echo ($lang == "ar") ? "نظرة عامة على لوحة التحكم" : "Dashboard Overview"; ?></h2>
                <!-- Dashboard widgets and statistics will go here -->
                <div class="dashboard-widgets">
                    <!-- Placeholder for widgets -->
                    <div class="widget">
                        <h3><?php echo ($lang == "ar") ? "الطلبات الجديدة" : "New Orders"; ?></h3>
                        <p>5</p>
                    </div>
                    <div class="widget">
                        <h3><?php echo ($lang == "ar") ? "الخدمات النشطة" : "Active Services"; ?></h3>
                        <p>12</p>
                    </div>
                    <div class="widget">
                        <h3><?php echo ($lang == "ar") ? "المبيعات الشهرية" : "Monthly Sales"; ?></h3>
                        <p>$1,250</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="service-listing">
            <div class="container">
                <h2><?php echo ($lang == "ar") ? "قائمة الخدمات" : "Service Listing"; ?></h2>
                <button class="add-service-btn"><?php echo ($lang == "ar") ? "إضافة خدمة جديدة" : "Add New Service"; ?></button>
                <!-- Data table for service listing will go here -->
                <div class="data-table-container">
                    <table class="service-table" id="serviceTable">
                        <thead>
                            <tr>
                                <th><?php echo ($lang == "ar") ? "اسم الخدمة" : "Service Name"; ?></th>
                                <th><?php echo ($lang == "ar") ? "الحالة" : "Status"; ?></th>
                                <th><?php echo ($lang == "ar") ? "الإجراءات" : "Actions"; ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Dynamic content from database will populate this -->
                            <tr>
                                <td><?php echo ($lang == "ar") ? "طباعة الكروت الشخصية" : "Business Card Printing"; ?></td>
                                <td><?php echo ($lang == "ar") ? "نشط" : "Active"; ?></td>
                                <td>
                                    <button class="edit-btn"><?php echo ($lang == "ar") ? "تعديل" : "Edit"; ?></button>
                                    <button class="delete-btn"><?php echo ($lang == "ar") ? "حذف" : "Delete"; ?></button>
                                </td>
                            </tr>
                            <tr>
                                <td><?php echo ($lang == "ar") ? "تصميم الشعارات" : "Logo Design"; ?></td>
                                <td><?php echo ($lang == "ar") ? "معلق" : "Pending"; ?></td>
                                <td>
                                    <button class="edit-btn"><?php echo ($lang == "ar") ? "تعديل" : "Edit"; ?></button>
                                    <button class="delete-btn"><?php echo ($lang == "ar") ? "حذف" : "Delete"; ?></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="service-management-form">
            <div class="container">
                <h2><?php echo ($lang == "ar") ? "إدارة الخدمات" : "Service Management"; ?></h2>
                <form action="process_service.php" method="POST" enctype="multipart/form-data">
                    <!-- CSRF Protection -->
                    <input type="hidden" name="csrf_token" value="<?php // echo generate_csrf_token(); ?>">

                    <div class="form-group">
                        <label for="service_name"><?php echo ($lang == "ar") ? "اسم الخدمة:" : "Service Name:"; ?></label>
                        <input type="text" id="service_name" name="service_name" required>
                    </div>

                    <div class="form-group">
                        <label for="service_description"><?php echo ($lang == "ar") ? "وصف الخدمة:" : "Service Description:"; ?></label>
                        <textarea id="service_description" name="service_description" rows="5"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="service_price"><?php echo ($lang == "ar") ? "السعر:" : "Price:"; ?></label>
                        <input type="number" id="service_price" name="service_price" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label for="service_image"><?php echo ($lang == "ar") ? "صورة الخدمة:" : "Service Image:"; ?></label>
                        <input type="file" id="service_image" name="service_image">
                    </div>

                    <button type="submit" class="submit-btn"><?php echo ($lang == "ar") ? "حفظ الخدمة" : "Save Service"; ?></button>
                </form>
            </div>
        </section>

        <section class="ajax-example">
            <div class="container">
                <h2><?php echo ($lang == "ar") ? "تحديثات ديناميكية (AJAX)" : "Dynamic Updates (AJAX)"; ?></h2>
                <p><?php echo ($lang == "ar") ? "هذا القسم يوضح تحديثات المحتوى بدون إعادة تحميل الصفحة." : "This section demonstrates content updates without page reload."; ?></p>
                <button id="load-more-services"><?php echo ($lang == "ar") ? "تحميل المزيد من الخدمات" : "Load More Services"; ?></button>
                <div id="dynamic-content"></div>
            </div>
        </section>

    </main>

    <?php
    // Include footer (placeholder)
    include "../includes/footer.php";
    ?>

    <script src="../assets/js/main.js"></script>
    <!-- Additional JS for vendor services page can be linked here -->
    <script>
        // Placeholder for AJAX functionality
        document.getElementById("load-more-services").addEventListener("click", function() {
            // Simulate AJAX call
            setTimeout(() => {
                document.getElementById("dynamic-content").innerHTML += "<p><?php echo ($lang == 'ar') ? 'خدمة إضافية تم تحميلها ديناميكيًا.' : 'Additional service loaded dynamically.'; ?></p>";
            }, 1000);
        });

        // Placeholder for form validation
        document.querySelector(".service-management-form form").addEventListener("submit", function(event) {
            const serviceName = document.getElementById("service_name").value;
            const servicePrice = document.getElementById("service_price").value;

            if (!serviceName || serviceName.trim() === "") {
                alert("<?php echo ($lang == 'ar') ? 'يرجى إدخال اسم الخدمة.' : 'Please enter a service name.'; ?>");
                event.preventDefault();
                return;
            }
            if (isNaN(servicePrice) || parseFloat(servicePrice) <= 0) {
                alert("<?php echo ($lang == 'ar') ? 'يرجى إدخال سعر صالح للخدمة.' : 'Please enter a valid service price.'; ?>");
                event.preventDefault();
                return;
            }
            // More complex validation would go here
        });

        // Enhanced JavaScript for dynamic features

    // Function to simulate dynamic data loading for dashboard widgets
    function loadDashboardData() {
        console.log("Loading dynamic dashboard data...");
        // In a real application, this would be an AJAX call to a PHP endpoint
        // Example: fetch("/api/dashboard-stats").then(response => response.json()).then(data => {
        //     document.querySelector(".widget:nth-child(1) p").textContent = data.newOrders;
        //     document.querySelector(".widget:nth-child(2) p").textContent = data.activeServices;
        //     document.querySelector(".widget:nth-child(3) p").textContent = data.monthlySales;
        // });
    }

    // Function to handle table sorting (conceptual implementation)
    function sortTable(tableId, column, type) {
        const table = document.getElementById(tableId);
        let rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
        switching = true;
        dir = "asc"; // Set the direction to ascending:
        while (switching) {
            switching = false;
            rows = table.rows;
            for (i = 1; i < (rows.length - 1); i++) {
                shouldSwitch = false;
                x = rows[i].getElementsByTagName("TD")[column];
                y = rows[i + 1].getElementsByTagName("TD")[column];

                let xContent = x.innerHTML.toLowerCase();
                let yContent = y.innerHTML.toLowerCase();

                if (type === "number") {
                    xContent = parseFloat(xContent.replace(/[^0-9.-]+/g, ""));
                    yContent = parseFloat(yContent.replace(/[^0-9.-]+/g, ""));
                }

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
        console.log(`Table ${tableId} sorted by column ${column} in ${dir}ending order.`);
    }

    // Function to handle table filtering (conceptual implementation)
    function filterTable(tableId, column, filterValue) {
        const table = document.getElementById(tableId);
        const rows = table.rows;
        for (let i = 1; i < rows.length; i++) {
            const cell = rows[i].getElementsByTagName("TD")[column];
            if (cell) {
                const textValue = cell.textContent || cell.innerText;
                if (textValue.toUpperCase().indexOf(filterValue.toUpperCase()) > -1) {
                    rows[i].style.display = "";
                } else {
                    rows[i].style.display = "none";
                }
            }
        }
        console.log(`Table ${tableId} filtered by column ${column} with value ${filterValue}.`);
    }

    // Attach sorting/filtering to table headers (conceptual)
    document.addEventListener("DOMContentLoaded", function() {
        const serviceTable = document.querySelector(".service-table");
        if (serviceTable) {
            const headers = serviceTable.querySelectorAll("th");
            headers.forEach((header, index) => {
                header.style.cursor = "pointer";
                header.addEventListener("click", function() {
                    // Determine column type (e.g., text, number) for sorting
                    const columnType = (index === 2) ? "number" : "text"; // Assuming price is column 2
                    sortTable("serviceTable", index, columnType);
                });
            });

            // Add a search input for filtering (conceptual)
            const filterInput = document.createElement("input");
            filterInput.setAttribute("type", "text");
            filterInput.setAttribute("placeholder", "Filter services...");
            filterInput.style.marginBottom = "10px";
            filterInput.style.padding = "8px";
            filterInput.style.width = "100%";
            filterInput.style.boxSizing = "border-box";
            filterInput.addEventListener("keyup", function() {
                filterTable("serviceTable", 0, this.value); // Filter by service name (column 0)
            });
            serviceTable.parentNode.insertBefore(filterInput, serviceTable);
        }

        // Load dashboard data on page load
        loadDashboardData();
    });

    // Placeholder for professional error handling (client-side)
    window.onerror = function(message, source, lineno, colno, error) {
        console.error("Client-side error caught:", { message, source, lineno, colno, error });
        // In a production environment, you might send this error to a logging service
        // alert("An unexpected error occurred. Please try again later.");
        return true; // Prevent default error handling
    };

    // Example: AJAX for service management (conceptual)
    function addServiceViaAjax(serviceData) {
        console.log("Adding service via AJAX:", serviceData);
        // fetch('/api/add-service', {
        //     method: 'POST',
        //     headers: {
        //         'Content-Type': 'application/json',
        //         'X-CSRF-TOKEN': document.querySelector('input[name="csrf_token"]').value
        //     },
        //     body: JSON.stringify(serviceData)
        // })
        // .then(response => response.json())
        // .then(data => {
        //     console.log('Success:', data);
        //     // Update UI with new service
        // })
        // .catch((error) => {
        //     console.error('Error:', error);
        // });
    }

    // Event listener for add new service button (conceptual, would open a modal or redirect)
    document.querySelector('.add-service-btn').addEventListener('click', function() {
        console.log('Add New Service button clicked. This would typically open a form modal or navigate to a creation page.');
        // Example: open a modal for adding a new service
        // showAddServiceModal();
    });
    </script>
</body>
</html>
<?php
// PHP Backend Integration Placeholders and Security Notes

// Function to generate CSRF token (conceptual)
function generate_csrf_token() {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

// Function to validate CSRF token (conceptual)
function validate_csrf_token($token) {
    return isset($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], $token);
}

// Placeholder for database connection (e.g., using PDO)
/*
function getDbConnection() {
    $host = "localhost";
    $db = "printhub_db";
    $user = "db_user";
    $pass = "db_password";
    $charset = "utf8mb4";

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    try {
        return new PDO($dsn, $user, $pass, $options);
    } catch (PDOException $e) {
        // Log error and display a user-friendly message
        error_log("Database connection failed: " . $e->getMessage());
        die("Database connection failed. Please try again later.");
    }
}
*/

// Placeholder for input sanitization function
function sanitize_input($data) {
    // Remove whitespace from the beginning and end of string
    $data = trim($data);
    // Remove backslashes
    $data = stripslashes($data);
    // Convert special characters to HTML entities to prevent XSS
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Placeholder for form handling and validation on the server-side
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["service_name"])) {
    // Start session if not already started (needed for CSRF)
    // session_start();

    // CSRF Protection Check
    /*
    if (!isset($_POST["csrf_token"]) || !validate_csrf_token($_POST["csrf_token"])) {
        // Log CSRF attempt and redirect or show error
        error_log("CSRF token validation failed.");
        die("Invalid request.");
    }
    */

    // Input Sanitization
    $serviceName = sanitize_input($_POST["service_name"]);
    $serviceDescription = sanitize_input($_POST["service_description"]);
    $servicePrice = filter_var($_POST["service_price"], FILTER_VALIDATE_FLOAT);

    // Server-side Validation
    $errors = [];
    if (empty($serviceName)) {
        $errors[] = "Service name is required.";
    }
    if ($servicePrice === false || $servicePrice <= 0) {
        $errors[] = "Valid service price is required.";
    }
    // More validation rules (e.g., description length, image type/size)

    if (empty($errors)) {
        // Handle file upload
        if (isset($_FILES["service_image"]) && $_FILES["service_image"]["error"] == UPLOAD_ERR_OK) {
            $target_dir = "../uploads/services/"; // Define your upload directory
            $imageFileType = strtolower(pathinfo($_FILES["service_image"]["name"], PATHINFO_EXTENSION));
            $target_file = $target_dir . uniqid() . "." . $imageFileType;

            // Validate file type and size
            $check = getimagesize($_FILES["service_image"]["tmp_name"]);
            if ($check === false) {
                $errors[] = "File is not an image.";
            } elseif ($_FILES["service_image"]["size"] > 500000) { // 500KB limit
                $errors[] = "Sorry, your file is too large.";
            } elseif (!in_array($imageFileType, ["jpg", "png", "jpeg", "gif"])) {
                $errors[] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            } else {
                if (!move_uploaded_file($_FILES["service_image"]["tmp_name"], $target_file)) {
                    $errors[] = "Sorry, there was an error uploading your file.";
                }
            }
        }

        if (empty($errors)) {
            // If no errors, proceed to database insertion
            // $pdo = getDbConnection();
            // $stmt = $pdo->prepare("INSERT INTO services (name, description, price, image_path) VALUES (?, ?, ?, ?)");
            // $stmt->execute([$serviceName, $serviceDescription, $servicePrice, $target_file ?? null]);

            // Redirect or show success message
            // header("Location: vendor_services.php?status=success");
            // exit();
            echo "<p style=\"color: green; text-align: center;\">Service added successfully (placeholder)!</p>";
        } else {
            // Display server-side validation errors
            echo "<div style=\"color: red; text-align: center;\">";
            foreach ($errors as $error) {
                echo "<p>$error</p>";
            }
            echo "</div>";
        }
    } else {
        // Display server-side validation errors
        echo "<div style=\"color: red; text-align: center;\">";
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
        echo "</div>";
    }
}

// Placeholder for dynamic content loading from database
/*
function getVendorServices($vendorId) {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("SELECT * FROM services WHERE vendor_id = ? ORDER BY created_at DESC");
    $stmt->execute([$vendorId]);
    return $stmt->fetchAll();
}

// Example usage in the service listing section:
// $vendorId = $_SESSION["user_id"]; // Assuming vendor ID is in session
// $services = getVendorServices($vendorId);
// foreach ($services as $service) {
//     echo "<tr>";
//     echo "<td>" . htmlspecialchars($service["name"]) . "</td>";
//     echo "<td>" . htmlspecialchars($service["status"]) . "</td>";
//     echo "<td>";
//     echo "<button class=\"edit-btn\">Edit</button>";
//     echo "<button class=\"delete-btn\">Delete</button>";
//     echo "</td>";
//     echo "</tr>";
// }
*/

// Placeholder for professional error handling (server-side)
set_exception_handler(function ($exception) {
    error_log("Uncaught exception: " . $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine());
    // In a production environment, you might redirect to a generic error page
    // header("Location: /error.php");
    // exit();
    echo "<p style=\"color: red; text-align: center;\">A server error occurred. Please try again later.</p>";
});

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    error_log("PHP error: [$errno] $errstr in $errfile on line $errline");
    // Only display errors if not in production
    // if (ini_get('display_errors') == 'Off') {
    //     echo "<p style=\"color: red; text-align: center;\">A server error occurred. Please try again later.</p>";
    // }
    return true; // Don't execute PHP internal error handler
});

// Ensure session is started for CSRF token management
// if (session_status() == PHP_SESSION_NONE) {
//     session_start();
// }

?>