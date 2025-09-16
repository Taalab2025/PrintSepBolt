<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Services Management - PrintHub Egypt</title>
    <!-- Consistent CSS from existing system -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/custom.css"> <!-- For page-specific styles -->
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php
    // Start session if not already started
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // Include database configuration (assuming it's in a common location)
    require_once '../config/database.php';
    require_once '../includes/functions.php'; // Common functions like language switching

    // --- Authentication and Authorization Check ---
    // Assuming a function `isLoggedIn()` and `isVendor()` exists in functions.php
    // and $_SESSION['user_id'] and $_SESSION['user_role'] are set upon login.
   // if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'vendor') {
        // Redirect to login page or show an access denied message
     //   header('Location: /login.php'); // Adjust path as per your system
       // exit();
    //}

    $vendor_id = $_SESSION['user_id']; // Get vendor ID from session

    // Language handling
    $lang = $_SESSION['lang'] ?? 'en';
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'])) {
        $lang = $_GET['lang'];
        $_SESSION['lang'] = $lang;
    }

    // Set page direction based on language
    $direction = ($lang == 'ar') ? 'rtl' : 'ltr';
    echo "<script>document.documentElement.setAttribute('dir', '{$direction}');</script>";
    echo "<script>document.documentElement.setAttribute('lang', '{$lang}');</script>";

    // Generate CSRF token
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    $csrf_token = $_SESSION['csrf_token'];

    // Placeholder for header (assuming a common header file)
    include '../includes/header.php';
    ?>

    <main class="container my-5">
        <h1 class="text-center mb-4"><?= ($lang == 'ar') ? 'إدارة خدمات الموردين' : 'Vendor Services Management' ?></h1>

        <!-- Add Service Button -->
        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addServiceModal">
                <i class="fas fa-plus"></i> <?= ($lang == 'ar') ? 'إضافة خدمة جديدة' : 'Add New Service' ?>
            </button>
        </div>

        <!-- Search and Filter (Placeholder) -->
        <div class="row mb-4">
            <div class="col-md-6">
                <input type="text" class="form-control" id="serviceSearch" placeholder="<?= ($lang == 'ar') ? 'البحث عن خدمة...' : 'Search for service...' ?>">
            </div>
            <div class="col-md-6">
                <select class="form-select" id="serviceFilter">
                    <option value=""><?= ($lang == 'ar') ? 'تصفية حسب...' : 'Filter by...' ?></option>
                    <!-- Options will be dynamically loaded or hardcoded -->
                </select>
            </div>
        </div>

        <!-- Services Table (Placeholder) -->
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th><?= ($lang == 'ar') ? 'الاسم (الإنجليزية)' : 'Name (English)' ?></th>
                        <th><?= ($lang == 'ar') ? 'الاسم (العربية)' : 'Name (Arabic)' ?></th>
                        <th><?= ($lang == 'ar') ? 'السعر' : 'Price' ?></th>
                        <th><?= ($lang == 'ar') ? 'الإجراءات' : 'Actions' ?></th>
                    </tr>
                </thead>
                <tbody id="servicesTableBody">
                    <!-- Services will be loaded here via AJAX -->
                    <tr>
                        <td colspan="4" class="text-center"><?= ($lang == 'ar') ? 'جارٍ تحميل الخدمات...' : 'Loading services...' ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination (Placeholder) -->
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center" id="servicePagination">
                <!-- Pagination links will be dynamically loaded -->
            </ul>
        </nav>
    </main>

    <!-- Add Service Modal (Placeholder) -->
    <div class="modal fade" id="addServiceModal" tabindex="-1" aria-labelledby="addServiceModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addServiceModalLabel"><?= ($lang == 'ar') ? 'إضافة خدمة جديدة' : 'Add New Service' ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addServiceForm">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <div class="mb-3">
                            <label for="serviceNameEn" class="form-label"><?= ($lang == 'ar') ? 'اسم الخدمة (الإنجليزية)' : 'Service Name (English)' ?></label>
                            <input type="text" class="form-control" id="serviceNameEn" name="service_name_en" required>
                        </div>
                        <div class="mb-3">
                            <label for="serviceNameAr" class="form-label"><?= ($lang == 'ar') ? 'اسم الخدمة (العربية)' : 'Service Name (Arabic)' ?></label>
                            <input type="text" class="form-control" id="serviceNameAr" name="service_name_ar" required>
                        </div>
                        <div class="mb-3">
                            <label for="serviceDescriptionEn" class="form-label"><?= ($lang == 'ar') ? 'وصف الخدمة (الإنجليزية)' : 'Service Description (English)' ?></label>
                            <textarea class="form-control" id="serviceDescriptionEn" name="service_description_en"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="serviceDescriptionAr" class="form-label"><?= ($lang == 'ar') ? 'وصف الخدمة (العربية)' : 'Service Description (Arabic)' ?></label>
                            <textarea class="form-control" id="serviceDescriptionAr" name="service_description_ar"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="servicePrice" class="form-label"><?= ($lang == 'ar') ? 'السعر' : 'Price' ?></label>
                            <input type="number" step="0.01" class="form-control" id="servicePrice" name="price" required>
                        </div>
                        <button type="submit" class="btn btn-primary"><?= ($lang == 'ar') ? 'إضافة خدمة' : 'Add Service' ?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Service Modal (Placeholder) -->
    <div class="modal fade" id="editServiceModal" tabindex="-1" aria-labelledby="editServiceModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editServiceModalLabel"><?= ($lang == 'ar') ? 'تعديل الخدمة' : 'Edit Service' ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editServiceForm">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <input type="hidden" id="editServiceId" name="service_id">
                        <div class="mb-3">
                            <label for="editServiceNameEn" class="form-label"><?= ($lang == 'ar') ? 'اسم الخدمة (الإنجليزية)' : 'Service Name (English)' ?></label>
                            <input type="text" class="form-control" id="editServiceNameEn" name="service_name_en" required>
                        </div>
                        <div class="mb-3">
                            <label for="editServiceNameAr" class="form-label"><?= ($lang == 'ar') ? 'اسم الخدمة (العربية)' : 'Service Name (Arabic)' ?></label>
                            <input type="text" class="form-control" id="editServiceNameAr" name="service_name_ar" required>
                        </div>
                        <div class="mb-3">
                            <label for="editServiceDescriptionEn" class="form-label"><?= ($lang == 'ar') ? 'وصف الخدمة (الإنجليزية)' : 'Service Description (English)' ?></label>
                            <textarea class="form-control" id="editServiceDescriptionEn" name="service_description_en"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="editServiceDescriptionAr" class="form-label"><?= ($lang == 'ar') ? 'وصف الخدمة (العربية)' : 'Service Description (Arabic)' ?></label>
                            <textarea class="form-control" id="editServiceDescriptionAr" name="service_description_ar"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="editServicePrice" class="form-label"><?= ($lang == 'ar') ? 'السعر' : 'Price' ?></label>
                            <input type="number" step="0.01" class="form-control" id="editServicePrice" name="price" required>
                        </div>
                        <button type="submit" class="btn btn-primary"><?= ($lang == 'ar') ? 'حفظ التغييرات' : 'Save Changes' ?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php
    // Placeholder for footer (assuming a common footer file)
    include '../includes/footer.php';
    ?>

    <!-- Consistent JavaScript from existing system -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/services.js"></script> <!-- For page-specific scripts -->
</body>
</html>
