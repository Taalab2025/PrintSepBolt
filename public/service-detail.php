<?php
// Start session, include config, and authentication checks
session_start();
require_once 'config.php'; // Assuming config.php contains DB connection details and other configurations
require_once 'functions.php'; // Assuming functions.php contains helper functions like language switching, authentication, etc.

// Database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Log error and display a user-friendly message
    error_log("Database connection failed: " . $e->getMessage());
    die("<h1>Service Unavailable</h1><p>Please try again later.</p>");
}

// Determine current language (English/Arabic) and set direction (LTR/RTL)
$lang = getCurrentLanguage(); // Placeholder function from functions.php
$dir = ($lang === 'ar') ? 'rtl' : 'ltr';

// Get service ID from URL, validate it
$service_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
if (!$service_id) {
    // Redirect to a 404 page or services listing
    header('Location: services.php'); // Assuming a services listing page exists
    exit();
}

// Fetch service details from the database
$service = null;
try {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE service_id = :service_id");
    $stmt->bindParam(':service_id', $service_id, PDO::PARAM_INT);
    $stmt->execute();
    $service = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$service) {
        // Service not found, redirect to 404 or services listing
        header('Location: services.php');
        exit();
    }
} catch (PDOException $e) {
    error_log("Error fetching service details: " . $e->getMessage());
    die("<h1>Error</h1><p>Could not retrieve service details.</p>");
}

// Fetch service specifications
$specifications = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM service_specifications WHERE service_id = :service_id");
    $stmt->bindParam(':service_id', $service_id, PDO::PARAM_INT);
    $stmt->execute();
    $specifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching service specifications: " . $e->getMessage());
    // Continue without specifications if there's an error
}

// Handle quote request form submission
$quote_message = '';
$quote_success = false;
$quote_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'request_quote') {
    // CSRF protection (assuming a CSRF token is generated and validated)
    if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) { // Placeholder function
        $quote_error = ($lang === 'ar') ? 'خطأ في التحقق من النموذج.' : 'Form validation error.';
    } else {
        $quantity = filter_input(INPUT_POST, 'quantity', FILTER_SANITIZE_NUMBER_INT);
        $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

        // Basic validation
        if (empty($quantity) || $quantity <= 0) {
            $quote_error = ($lang === 'ar') ? 'الكمية مطلوبة ويجب أن تكون رقمًا موجبًا.' : 'Quantity is required and must be a positive number.';
        } else if (empty($message)) {
            $quote_error = ($lang === 'ar') ? 'الرسالة مطلوبة.' : 'Message is required.';
        } else {
            // Insert quote request into database
            try {
                $user_id = getLoggedInUserId(); // Placeholder function from functions.php
                $stmt = $pdo->prepare("INSERT INTO quotes (service_id, user_id, quantity, message, status, created_at) VALUES (:service_id, :user_id, :quantity, :message, 'pending', NOW())");
                $stmt->bindParam(':service_id', $service_id, PDO::PARAM_INT);
                $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT); // Assuming user_id can be null if not logged in
                $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
                $stmt->bindParam(':message', $message, PDO::PARAM_STR);
                $stmt->execute();
                $quote_success = true;
                $quote_message = ($lang === 'ar') ? 'تم إرسال طلب عرض الأسعار بنجاح!' : 'Quote request submitted successfully!';
            } catch (PDOException $e) {
                error_log("Error submitting quote: " . $e->getMessage());
                $quote_error = ($lang === 'ar') ? 'حدث خطأ أثناء إرسال طلبك. الرجاء المحاولة مرة أخرى.' : 'An error occurred while submitting your request. Please try again.';
            }
        }
    }
}

// Generate CSRF token for the form
$csrf_token = generateCsrfToken(); // Placeholder function

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($lang === 'ar') ? $service['service_name_ar'] : $service['service_name_en']; ?> - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css"> <!-- Consistent CSS path -->
    <link rel="stylesheet" href="../assets/css/service-detail.css"> <!-- Specific CSS for this page -->
    <!-- Add other necessary CSS files (e.g., for icons, responsive design) -->
</head>
<body class="<?php echo $dir; ?>-layout">
    <?php include 'header.php'; ?> <!-- Consistent header structure -->

    <main class="container">
        <section class="service-details">
            <div class="service-image">
                <img src="<?php echo htmlspecialchars($service['image_url']); ?>" alt="<?php echo ($lang === 'ar') ? $service['service_name_ar'] : $service['service_name_en']; ?>">
            </div>
            <div class="service-info">
                <h1><?php echo ($lang === 'ar') ? htmlspecialchars($service['service_name_ar']) : htmlspecialchars($service['service_name_en']); ?></h1>
                <p class="service-description">
                    <?php echo ($lang === 'ar') ? nl2br(htmlspecialchars($service['description_ar'])) : nl2br(htmlspecialchars($service['description_en'])); ?>
                </p>

                <?php if (!empty($specifications)): ?>
                <div class="service-specifications">
                    <h2><?php echo ($lang === 'ar') ? 'المواصفات' : 'Specifications'; ?></h2>
                    <ul>
                        <?php foreach ($specifications as $spec): ?>
                            <li><strong><?php echo ($lang === 'ar') ? htmlspecialchars($spec['spec_name_ar']) : htmlspecialchars($spec['spec_name_en']); ?>:</strong> <?php echo ($lang === 'ar') ? htmlspecialchars($spec['spec_value_ar']) : htmlspecialchars($spec['spec_value_en']); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <div class="quote-request-section">
                    <h2><?php echo ($lang === 'ar') ? 'طلب عرض سعر' : 'Request a Quote'; ?></h2>

                    <?php if ($quote_success): ?>
                        <p class="success-message"><?php echo $quote_message; ?></p>
                    <?php elseif ($quote_error): ?>
                        <p class="error-message"><?php echo $quote_error; ?></p>
                    <?php endif; ?>

                    <form action="service-detail.php?id=<?php echo $service_id; ?>" method="POST" class="quote-form">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <input type="hidden" name="action" value="request_quote">
                        <div class="form-group">
                            <label for="quantity"><?php echo ($lang === 'ar') ? 'الكمية المطلوبة:' : 'Required Quantity:'; ?></label>
                            <input type="number" id="quantity" name="quantity" min="1" value="<?php echo htmlspecialchars($_POST['quantity'] ?? 1); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="message"><?php echo ($lang === 'ar') ? 'رسالتك:' : 'Your Message:'; ?></label>
                            <textarea id="message" name="message" rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary"><?php echo ($lang === 'ar') ? 'إرسال طلب' : 'Submit Request'; ?></button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <?php include 'footer.php'; ?> <!-- Consistent footer structure -->

    <script src="../assets/js/jquery.min.js"></script> <!-- Assuming jQuery for AJAX -->
    <script src="../assets/js/main.js"></script> <!-- Consistent JS path -->
    <script src="../assets/js/service-detail.js"></script> <!-- Specific JS for this page, e.g., AJAX for quote form -->
    <script>
        // Example AJAX for quote form (to be implemented in service-detail.js)
        // This is a placeholder for demonstration.
        // Actual implementation would involve proper AJAX calls, response handling, and UI updates.
        $(document).ready(function() {
            $('.quote-form').on('submit', function(e) {
                e.preventDefault();
                var form = $(this);
                var formData = form.serialize();

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: formData,
                    dataType: 'json', // Expect JSON response for AJAX
                    success: function(response) {
                        if (response.success) {
                            $('.success-message').text(response.message).show();
                            $('.error-message').hide();
                            form[0].reset();
                        } else {
                            $('.error-message').text(response.message).show();
                            $('.success-message').hide();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error: " + status + ", " + error);
                        $('.error-message').text('<?php echo ($lang === 'ar') ? 'حدث خطأ في الاتصال.' : 'Connection error occurred.'; ?>').show();
                        $('.success-message').hide();
                    }
                });
            });
        });
    </script>
</body>
</html>
