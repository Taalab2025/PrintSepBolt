<?php
// Start session (if needed for user authentication or other session-based data)
session_start();

// Include necessary configuration and database connection files
require_once '../config/config.php';
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Initialize variables for dynamic content
$service_id = null;
$service_data = null;
$error_message = '';

// Check if a service ID is provided in the URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $service_id = $_GET['id'];

    // Fetch service details from the database
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = :service_id AND status = 'active'");
    $stmt->execute(['service_id' => $service_id]);
    $service_data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$service_data) {
        $error_message = 'Service not found or is inactive.';
    }
} else {
    $error_message = 'Invalid service ID provided.';
}

// Set page title based on service data or default
$page_title = $service_data ? htmlspecialchars($service_data['name_en']) . ' - Service Details' : 'Service Details';

// Determine language direction (RTL for Arabic, LTR for English)
$lang = isset($_GET['lang']) && $_GET['lang'] === 'ar' ? 'ar' : 'en';
$dir = ($lang === 'ar') ? 'rtl' : 'ltr';

// Include header file
include_once '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <!-- Main CSS file (relative path as confirmed by user) -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <!-- Additional CSS for this page if needed -->
    <link rel="stylesheet" href="../assets/css/service_detail.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include_once '../includes/navbar.php'; // Professional navigation ?>

    <main class="container">
        <?php if ($error_message): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $error_message; ?>
            </div>
        <?php else: ?>
            <section class="service-details-section">
                <h1 class="service-title"><?php echo htmlspecialchars($service_data['name_' . $lang]); ?></h1>
                <div class="service-image">
                    <img src="<?php echo htmlspecialchars($service_data['image_url']); ?>" alt="<?php echo htmlspecialchars($service_data['name_en']); ?>">
                </div>
                <div class="service-description">
                    <p><?php echo nl2br(htmlspecialchars($service_data['description_' . $lang])); ?></p>
                </div>
                <div class="service-price">
                    <span>Price:</span> <?php echo htmlspecialchars($service_data['price']); ?> EGP
                </div>
                
                <!-- Example of a modern form for inquiry/order -->
                <div class="service-inquiry-form">
                    <h2>Inquire about this service</h2>
                    <form action="process_inquiry.php" method="POST" id="inquiryForm">
                        <input type="hidden" name="service_id" value="<?php echo $service_id; ?>">
                        <?php // CSRF protection token ?>
                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                        
                        <div class="form-group">
                            <label for="name">Your Name:</label>
                            <input type="text" id="name" name="name" required>
                            <div class="error-message" id="nameError"></div>
                        </div>
                        <div class="form-group">
                            <label for="email">Your Email:</label>
                            <input type="email" id="email" name="email" required>
                            <div class="error-message" id="emailError"></div>
                        </div>
                        <div class="form-group">
                            <label for="message">Your Message:</label>
                            <textarea id="message" name="message" rows="5" required></textarea>
                            <div class="error-message" id="messageError"></div>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Inquiry</button>
                    </form>
                </div>

                <!-- Placeholder for dynamic content like related services or reviews -->
                <div class="related-content">
                    <h3>Related Services</h3>
                    <ul>
                        <li><a href="#">Related Service 1</a></li>
                        <li><a href="#">Related Service 2</a></li>
                    </ul>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <?php include_once '../includes/footer.php'; // Professional footer ?>

    <!-- jQuery and custom JS for form validation and AJAX -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/service_detail.js"></script>
</body>
</html>
