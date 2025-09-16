<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - Vendor Service Form</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/vendor.css"> <!-- Specific vendor styles -->
    <link rel="stylesheet" href="../assets/css/rtl.css" disabled> <!-- RTL styles, enabled via JS for Arabic -->
</head>
<body>
    <header>
        <!-- Professional Navigation Placeholder -->
        <nav>
            <!-- Navigation links will go here -->
        </nav>
    </header>

    <?php
    // PHP Backend Integration Placeholder
    // This section would handle form submission, database interaction, and validation.

    // Include necessary configuration and database connection files
    // require_once("../config/database.php");
    // require_once("../includes/functions.php");
    // require_once("../classes/Service.php");

    $service = null; // Initialize service data for editing
    $errors = []; // Array to store validation errors
    $success_message = "";

    // Check if an existing service ID is provided for editing
    if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
        $service_id = (int)$_GET["id"];
        // Fetch service data from database
        // $service = Service::getById($service_id);
        // if (!$service) {
        //     // Handle service not found error
        //     header("Location: vendor_services.php?error=servicenotfound");
        //     exit();
        // }
        // Placeholder for fetching service data
        $service = [
            "id" => $service_id,
            "name_en" => "Existing Service (EN)",
            "name_ar" => "خدمة موجودة (AR)",
            "description_en" => "Description of existing service in English.",
            "description_ar" => "وصف الخدمة الموجودة باللغة العربية.",
            "category" => "printing",
            "price" => 250.00,
            "image" => "existing_image.jpg"
        ];
    }

    // Form Submission Handling
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // 1. CSRF Protection (Security Feature)
        // if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] !== $_SESSION["csrf_token"]) {
        //     die("CSRF token validation failed.");
        // }

        // 2. Input Sanitization
        $serviceName = htmlspecialchars(trim($_POST["serviceName"] ?? ""));
        $serviceNameAr = htmlspecialchars(trim($_POST["serviceNameAr"] ?? ""));
        $serviceDescription = htmlspecialchars(trim($_POST["serviceDescription"] ?? ""));
        $serviceDescriptionAr = htmlspecialchars(trim($_POST["serviceDescriptionAr"] ?? ""));
        $serviceCategory = htmlspecialchars(trim($_POST["serviceCategory"] ?? ""));
        $servicePrice = filter_var($_POST["servicePrice"] ?? 0, FILTER_VALIDATE_FLOAT);

        // 3. Form Validation
        if (empty($serviceName)) {
            $errors[] = "Service Name (English) is required.";
        }
        if (empty($serviceNameAr)) {
            $errors[] = "Service Name (Arabic) is required.";
        }
        if (empty($serviceDescription)) {
            $errors[] = "Description (English) is required.";
        }
        if (empty($serviceDescriptionAr)) {
            $errors[] = "Description (Arabic) is required.";
        }
        if (empty($serviceCategory)) {
            $errors[] = "Category is required.";
        }
        if ($servicePrice === false || $servicePrice < 0) {
            $errors[] = "Valid Price is required.";
        }

        // Handle file upload (if any)
        $target_file = $service["image"] ?? null; // Keep existing image if no new one uploaded
        if (isset($_FILES["serviceImage"]) && $_FILES["serviceImage"]["error"] === UPLOAD_ERR_OK) {
            $upload_dir = "../uploads/services/"; // Define your upload directory
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $file_extension = strtolower(pathinfo($_FILES["serviceImage"]["name"], PATHINFO_EXTENSION));
            $new_file_name = uniqid("service_") . "." . $file_extension;
            $target_file = $upload_dir . $new_file_name;
            $allowed_types = ["jpg", "jpeg", "png", "gif"];

            if (!in_array($file_extension, $allowed_types)) {
                $errors[] = "Only JPG, JPEG, PNG, GIF files are allowed.";
            } elseif ($_FILES["serviceImage"]["size"] > 5 * 1024 * 1024) { // 5MB limit
                $errors[] = "File size must be less than 5MB.";
            } elseif (!move_uploaded_file($_FILES["serviceImage"]["tmp_name"], $target_file)) {
                $errors[] = "Error uploading file.";
            }
        }

        // If no validation errors, proceed with database operation
        if (empty($errors)) {
            // Dynamic Content from Database (Insert/Update)
            if ($service) {
                // Update existing service
                // $result = Service::update($service["id"], $serviceName, $serviceNameAr, ..., $target_file);
                $success_message = "Service updated successfully!";
            } else {
                // Insert new service
                // $result = Service::create($serviceName, $serviceNameAr, ..., $target_file);
                $success_message = "Service added successfully!";
            }

            // if (!$result) {
            //     $errors[] = "Database operation failed. Please try again.";
            // }

            // Redirect or clear form on success
            // header("Location: vendor_services.php?success=" . urlencode($success_message));
            // exit();
        } else {
            // Professional Error Handling (display errors)
            // Errors are already collected in $errors array
        }
    }

    // Generate a CSRF token for the form
    // if (empty($_SESSION["csrf_token"])) {
    //     $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    // }
    // $csrf_token = $_SESSION["csrf_token"];
    ?>
    <main>
        <section class="vendor-service-form-section">
            <div class="container">
                <h1>Add/Edit Service</h1>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success">
                        <?= htmlspecialchars($success_message) ?>
                    </div>
                <?php endif; ?>


                <form id="vendorServiceForm" action="vendor_service_form.php<?= $service ? "?id=" . $service["id"] : "" ?>" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="serviceName">Service Name (English)</label>
                        <input type="text" class="form-control" id="serviceName" name="serviceName" placeholder="e.g., Business Card Printing" required value="<?= htmlspecialchars($service['name_en'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="serviceNameAr">Service Name (Arabic)</label>
                        <input type="text" class="form-control" id="serviceNameAr" name="serviceNameAr" placeholder="مثال: طباعة كروت شخصية" required value="<?= htmlspecialchars($service['name_ar'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="serviceDescription">Description (English)</label>
                        <textarea class="form-control" id="serviceDescription" name="serviceDescription" rows="4" placeholder="Provide a detailed description of the service." required><?= htmlspecialchars($service['description_en'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="serviceDescriptionAr">Description (Arabic)</label>
                        <textarea class="form-control" id="serviceDescriptionAr" name="serviceDescriptionAr" rows="4" placeholder="قدم وصفًا تفصيليًا للخدمة." required><?= htmlspecialchars($service['description_ar'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="serviceCategory">Category</label>
                        <select class="form-control" id="serviceCategory" name="serviceCategory" required>
                            <option value="">Select a category</option>
                            <option value="printing" <?= (isset($service['category']) && $service['category'] == 'printing') ? 'selected' : '' ?>>Printing</option>
                            <option value="design" <?= (isset($service['category']) && $service['category'] == 'design') ? 'selected' : '' ?>>Design</option>
                            <option value="marketing" <?= (isset($service['category']) && $service['category'] == 'marketing') ? 'selected' : '' ?>>Marketing Materials</option>
                            <!-- Dynamic categories from DB would be loaded here -->
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="servicePrice">Price (EGP)</label>
                        <input type="number" class="form-control" id="servicePrice" name="servicePrice" step="0.01" min="0" placeholder="e.g., 150.00" required value="<?= htmlspecialchars($service['price'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="serviceImage">Service Image</label>
                        <input type="file" class="form-control-file" id="serviceImage" name="serviceImage" accept="image/*">
                        <small class="form-text text-muted">Upload an image for your service (optional).</small>
                        <?php if (isset($service['image']) && $service['image']): ?>
                            <div class="mt-2">
                                <img src="../uploads/services/<?= htmlspecialchars($service['image']) ?>" alt="Service Image" style="max-width: 150px; height: auto;">
                                <small class="form-text text-muted">Current Image</small>
                            </div>
                        <?php endif; ?>
                    </div>
                    <!-- Placeholder for Data Tables (e.g., for pricing tiers or options) -->
                    <div class="form-group">
                        <label>Service Options/Pricing Tiers (Placeholder)</label>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Option Name</th>
                                        <th>Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="serviceOptionsTableBody">
                                    <!-- Dynamic rows for options will be added here via JS -->
                                    <tr>
                                        <td>Standard</td>
                                        <td>100.00</td>
                                        <td><button type="button" class="btn btn-sm btn-danger">Remove</button></td>
                                    </tr>
                                </tbody>
                            </table>
                            <button type="button" class="btn btn-secondary btn-sm" id="addOptionBtn">Add Option</button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Service</button>
                </form>
            </div>
        </section>
    </main>

    <footer>
        <!-- Professional Footer Placeholder -->
        <p>&copy; 2025 PrintHub Egypt. All rights reserved.</p>
    </footer>

    <script src="../assets/js/jquery.min.js"></script> <!-- Example: jQuery for AJAX -->
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/vendor.js"></script> <!-- Specific vendor scripts -->
    <script src="../assets/js/bilingual.js"></script> <!-- Script for language switching and RTL -->
</body>
</html>