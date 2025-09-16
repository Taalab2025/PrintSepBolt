<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - Saved Designs</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/customer_designs.css"> <!-- Specific styles for this page -->
</head>
<body>
    <?php
    // Include database connection and security functions
    include 'config/db.php'; // Assuming a db.php file for database connection
    include 'includes/functions.php'; // Assuming a functions.php for security and utility functions

    // Start session for CSRF protection
    session_start();

    // Language selection (placeholder - in a real app, this would come from user preferences or URL)
    $lang = $_GET['lang'] ?? 'en'; // Default to English
    $direction = ($lang === 'ar') ? 'rtl' : 'ltr';

    // Basic translation array (placeholder)
    $translations = [
        'en' => [
            'my_saved_designs' => 'My Saved Designs',
            'total_designs' => 'Total Designs',
            'last_modified' => 'Last Modified',
            'your_designs' => 'Your Designs',
            'design_name' => 'Design Name',
            'date_created' => 'Date Created',
            'status' => 'Status',
            'actions' => 'Actions',
            'edit' => 'Edit',
            'delete' => 'Delete',
            'no_designs_found' => 'No designs found. Start by creating a new one!',
            'create_new_design' => 'Create New Design',
            'design_name_label' => 'Design Name:',
            'design_type_label' => 'Design Type:',
            'upload_design_file' => 'Upload Design File:',
            'save_design' => 'Save Design',
            'business_card' => 'Business Card',
            'flyer' => 'Flyer',
            'brochure' => 'Brochure',
            'error_fetching_designs' => 'An error occurred while fetching your designs. Please try again later.',
            'failed_to_upload_file' => 'Failed to upload file.',
            'design_saved_successfully' => 'Design saved successfully!',
            'error_saving_design' => 'An error occurred while saving your design. Please try again later.',
            'csrf_failed' => 'CSRF token validation failed',
            'invalid_design_id' => 'Invalid design ID.',
            'design_deleted_successfully' => 'Design deleted successfully!',
            'design_not_found' => 'Design not found or you do not have permission to delete it.',
            'database_error_deletion' => 'Database error during deletion.',
            'invalid_action' => 'Invalid action.',
            'invalid_request_method' => 'Invalid request method.',
        ],
        'ar' => [
            'my_saved_designs' => 'تصميماتي المحفوظة',
            'total_designs' => 'إجمالي التصميمات',
            'last_modified' => 'آخر تعديل',
            'your_designs' => 'تصميماتك',
            'design_name' => 'اسم التصميم',
            'date_created' => 'تاريخ الإنشاء',
            'status' => 'الحالة',
            'actions' => 'الإجراءات',
            'edit' => 'تعديل',
            'delete' => 'حذف',
            'no_designs_found' => 'لم يتم العثور على تصميمات. ابدأ بإنشاء تصميم جديد!',
            'create_new_design' => 'إنشاء تصميم جديد',
            'design_name_label' => 'اسم التصميم:',
            'design_type_label' => 'نوع التصميم:',
            'upload_design_file' => 'تحميل ملف التصميم:',
            'save_design' => 'حفظ التصميم',
            'business_card' => 'بطاقة عمل',
            'flyer' => 'نشرة إعلانية',
            'brochure' => 'كتيب',
            'error_fetching_designs' => 'حدث خطأ أثناء جلب تصميماتك. الرجاء المحاولة مرة أخرى لاحقًا.',
            'failed_to_upload_file' => 'فشل تحميل الملف.',
            'design_saved_successfully' => 'تم حفظ التصميم بنجاح!',
            'error_saving_design' => 'حدث خطأ أثناء حفظ تصميمك. الرجاء المحاولة مرة أخرى لاحقًا.',
            'csrf_failed' => 'فشل التحقق من رمز CSRF',
            'invalid_design_id' => 'معرف تصميم غير صالح.',
            'design_deleted_successfully' => 'تم حذف التصميم بنجاح!',
            'design_not_found' => 'لم يتم العثور على التصميم أو ليس لديك إذن لحذفه.',
            'database_error_deletion' => 'خطأ في قاعدة البيانات أثناء الحذف.',
            'invalid_action' => 'إجراء غير صالح.',
            'invalid_request_method' => 'طريقة طلب غير صالحة.',
        ]
    ];

    $t = $translations[$lang] ?? $translations['en']; // Use selected language or default to English

    // Generate CSRF token if not already set
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    $customer_id = 1; // Placeholder for logged-in customer ID
    $designs = [];
    $total_designs = 0;
    $last_modified = 'N/A';

    try {
        $pdo = connectDB(); // Function to connect to the database
        $stmt = $pdo->prepare("SELECT * FROM designs WHERE customer_id = :customer_id ORDER BY last_modified DESC");
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();
        $designs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $total_designs = count($designs);

        if ($total_designs > 0) {
            $last_modified = $designs[0]['last_modified'];
        }

    } catch (PDOException $e) {
        // Professional error handling
        error_log("Database error: " . $e->getMessage());
        // Display a user-friendly error message
        echo "<div class='error-message'>" . $t['error_fetching_designs'] . "</div>";
    }

    // Handle form submission for new design
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_design') {
        // CSRF protection
        if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
            die($t['csrf_failed']);
        }

        $designName = sanitizeInput($_POST['designName']);
        $designType = sanitizeInput($_POST['designType']);
        // File upload handling (simplified for now)
        $designFile = '';
        if (isset($_FILES['designFile']) && $_FILES['designFile']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'uploads/designs/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $fileName = basename($_FILES['designFile']['name']);
            $filePath = $uploadDir . uniqid() . '_' . $fileName;
            if (move_uploaded_file($_FILES['designFile']['tmp_name'], $filePath)) {
                $designFile = $filePath;
            } else {
                echo "<div class='error-message'>" . $t['failed_to_upload_file'] . "</div>";
            }
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO designs (customer_id, design_name, design_type, file_path, date_created, last_modified, status) VALUES (:customer_id, :design_name, :design_type, :file_path, NOW(), NOW(), 'Draft')");
            $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
            $stmt->bindParam(':design_name', $designName, PDO::PARAM_STR);
            $stmt->bindParam(':design_type', $designType, PDO::PARAM_STR);
            $stmt->bindParam(':file_path', $designFile, PDO::PARAM_STR);
            $stmt->execute();
            echo "<div class='success-message'>" . $t['design_saved_successfully'] . "</div>";
            // Redirect to prevent form resubmission
            header("Location: customer_designs.php?lang=" . $lang);
            exit();
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            echo "<div class='error-message'>" . $t['error_saving_design'] . "</div>";
        }
    }

    include 'header.php'; // Placeholder for header
    ?>

    <main class="container <?php echo $direction; ?>">
        <h1><?php echo $t['my_saved_designs']; ?></h1>
        <div class="design-management-dashboard">
            <div class="dashboard-widget">
                <h2><?php echo $t['total_designs']; ?></h2>
                <p><?php echo $total_designs; ?></p>
            </div>
            <div class="dashboard-widget">
                <h2><?php echo $t['last_modified']; ?></h2>
                <p><?php echo $last_modified; ?></p>
            </div>
        </div>

        <div class="design-list">
            <h2><?php echo $t['your_designs']; ?></h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th><?php echo $t['design_name']; ?></th>
                        <th><?php echo $t['date_created']; ?></th>
                        <th><?php echo $t['last_modified']; ?></th>
                        <th><?php echo $t['status']; ?></th>
                        <th><?php echo $t['actions']; ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($designs) > 0): ?>
                        <?php foreach ($designs as $design): ?>
                            <tr>
                                <td data-label="<?php echo $t['design_name']; ?>"><?php echo htmlspecialchars($design['design_name']); ?></td>
                                <td data-label="<?php echo $t['date_created']; ?>"><?php echo htmlspecialchars($design['date_created']); ?></td>
                                <td data-label="<?php echo $t['last_modified']; ?>"><?php echo htmlspecialchars($design['last_modified']); ?></td>
                                <td data-label="<?php echo $t['status']; ?>"><?php echo htmlspecialchars($design['status']); ?></td>
                                <td data-label="<?php echo $t['actions']; ?>">
                                    <button class="btn-edit" data-id="<?php echo $design['id']; ?>"><?php echo $t['edit']; ?></button>
                                    <button class="btn-delete" data-id="<?php echo $design['id']; ?>"><?php echo $t['delete']; ?></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5"><?php echo $t['no_designs_found']; ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="new-design-section">
            <h2><?php echo $t['create_new_design']; ?></h2>
            <form class="modern-form" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="action" value="add_design">
                <div class="form-group">
                    <label for="designName"><?php echo $t['design_name_label']; ?></label>
                    <input type="text" id="designName" name="designName" required>
                </div>
                <div class="form-group">
                    <label for="designType"><?php echo $t['design_type_label']; ?></label>
                    <select id="designType" name="designType">
                        <option value="business_card"><?php echo $t['business_card']; ?></option>
                        <option value="flyer"><?php echo $t['flyer']; ?></option>
                        <option value="brochure"><?php echo $t['brochure']; ?></option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="designFile"><?php echo $t['upload_design_file']; ?></label>
                    <input type="file" id="designFile" name="designFile">
                </div>
                <button type="submit" class="btn-primary"><?php echo $t['save_design']; ?></button>
            </form>
        </div>
    </main>

    <?php include 'footer.php'; ?> <!-- Placeholder for footer -->

    <script src="../assets/js/jquery.min.js"></script> <!-- Assuming jQuery for AJAX -->
    <script src="../assets/js/customer_designs.js"></script> <!-- Specific scripts for this page -->
</body>
</html>
