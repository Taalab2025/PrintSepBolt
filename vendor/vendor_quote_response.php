<?php
require_once 'config.php';
require_once 'functions.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Generate CSRF token for the form
$csrf_token = generate_csrf_token();

// Get quote ID from URL parameter, sanitize it
$quote_id = filter_input(INPUT_GET, 'quote_id', FILTER_SANITIZE_NUMBER_INT);

$quote_details = null;
if ($quote_id) {
    $quote_details = get_quote_details($pdo, $quote_id); // Fetch quote details using PDO (mocked for now)
}

// If quote details not found, handle error or redirect
if (!$quote_details) {
    // For now, we'll use mock data if not found for demonstration purposes
    // In a real application, you might redirect to an error page or dashboard
    $quote_details = [
        "id" => $quote_id ?? 'N/A',
        "request_date" => "2025-09-14",
        "customer_name" => "Customer Name (Mock)",
        "product_name" => "Business Cards (Mock)",
        "quantity" => 1000,
        "specifications" => "Standard size, matte finish, double-sided",
        "attachments" => "#", // Placeholder for attachment link
        "delivery_address" => "123 Main St, Cairo, Egypt",
        "due_date" => "2025-09-21"
    ];
}

// Handle form submission messages (e.g., from process_quote_response.php redirection)
$status_message = '';
$status_type = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'success') {
        $status_message = 'Quote response submitted successfully!';
        $status_type = 'success';
    } elseif ($_GET['status'] === 'error') {
        $status_message = $_GET['message'] ?? 'An error occurred during submission.';
        $status_type = 'error';
    }
}

// Determine language and direction
$lang = isset($_GET['lang']) && $_GET['lang'] === 'ar' ? 'ar' : 'en';
$dir = ($lang === 'ar') ? 'rtl' : 'ltr';

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Quote Response - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/vendor_quote_response.css"> <!-- Custom CSS for this page -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <!-- Placeholder for Header/Navigation - Will be dynamically included or replicated -->
        <nav class="main-nav">
            <div class="container">
                <a href="#" class="logo">PrintHub</a>
                <ul class="nav-links">
                    <li><a href="#">Dashboard</a></li>
                    <li><a href="#">My Quotes</a></li>
                    <li><a href="#">Settings</a></li>
                    <li><a href="#">Logout</a></li>
                </ul>
                <div class="lang-switcher">
                    <a href="?lang=en" class="lang-btn <?php echo ($lang === 'en' ? 'active' : ''); ?>" data-lang="en">EN</a>
                    <a href="?lang=ar" class="lang-btn <?php echo ($lang === 'ar' ? 'active' : ''); ?>" data-lang="ar">AR</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container">
        <?php if ($status_message): ?>
            <div class="alert alert-<?php echo $status_type; ?>">
                <?php echo $status_message; ?>
            </div>
        <?php endif; ?>

        <section class="quote-response-section">
            <h1><?php echo ($lang === 'en' ? 'Respond to Quote Request #' : 'الرد على طلب عرض الأسعار رقم #'); ?><span id="quote-id"><?php echo htmlspecialchars($quote_details['id']); ?></span></h1>
            <p class="quote-details"><?php echo ($lang === 'en' ? 'Request Date:' : 'تاريخ الطلب:'); ?> <span id="request-date"><?php echo htmlspecialchars($quote_details['request_date']); ?></span> | <?php echo ($lang === 'en' ? 'Customer:' : 'العميل:'); ?> <span id="customer-name"><?php echo htmlspecialchars($quote_details['customer_name']); ?></span></p>

            <div class="card">
                <div class="card-header">
                    <h2><?php echo ($lang === 'en' ? 'Quote Request Details' : 'تفاصيل طلب عرض الأسعار'); ?></h2>
                </div>
                <div class="card-body">
                    <div class="detail-item">
                        <strong><?php echo ($lang === 'en' ? 'Product:' : 'المنتج:'); ?></strong> <span id="product-name"><?php echo htmlspecialchars($quote_details['product_name']); ?></span>
                    </div>
                    <div class="detail-item">
                        <strong><?php echo ($lang === 'en' ? 'Quantity:' : 'الكمية:'); ?></strong> <span id="quantity"><?php echo htmlspecialchars($quote_details['quantity']); ?></span>
                    </div>
                    <div class="detail-item">
                        <strong><?php echo ($lang === 'en' ? 'Specifications:' : 'المواصفات:'); ?></strong> <span id="specifications"><?php echo htmlspecialchars($quote_details['specifications']); ?></span>
                    </div>
                    <div class="detail-item">
                        <strong><?php echo ($lang === 'en' ? 'Attachments:' : 'المرفقات:'); ?></strong> <a href="<?php echo htmlspecialchars($quote_details['attachments']); ?>" id="attachments-link" target="_blank"><?php echo ($lang === 'en' ? 'View Files' : 'عرض الملفات'); ?></a>
                    </div>
                    <div class="detail-item">
                        <strong><?php echo ($lang === 'en' ? 'Delivery Address:' : 'عنوان التسليم:'); ?></strong> <span id="delivery-address"><?php echo htmlspecialchars($quote_details['delivery_address']); ?></span>
                    </div>
                    <div class="detail-item">
                        <strong><?php echo ($lang === 'en' ? 'Due Date:' : 'تاريخ الاستحقاق:'); ?></strong> <span id="due-date"><?php echo htmlspecialchars($quote_details['due_date']); ?></span>
                    </div>
                </div>
            </div>

            <form action="process_quote_response.php" method="POST" class="quote-response-form" enctype="multipart/form-data">
                <input type="hidden" name="quote_id" value="<?php echo htmlspecialchars($quote_details['id']); ?>">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

                <div class="form-group">
                    <label for="price"><?php echo ($lang === 'en' ? 'Your Price (EGP):' : 'سعرك (جنيه مصري):'); ?></label>
                    <input type="number" id="price" name="price" step="0.01" min="0" required>
                    <div class="error-message" id="price-error"></div>
                </div>

                <div class="form-group">
                    <label for="delivery-time"><?php echo ($lang === 'en' ? 'Estimated Delivery Time (Days):' : 'وقت التسليم المقدر (أيام):'); ?></label>
                    <input type="number" id="delivery-time" name="delivery_time" min="1" required>
                    <div class="error-message" id="delivery-time-error"></div>
                </div>

                <div class="form-group">
                    <label for="notes"><?php echo ($lang === 'en' ? 'Additional Notes (Optional):' : 'ملاحظات إضافية (اختياري):'); ?></label>
                    <textarea id="notes" name="notes" rows="5"></textarea>
                </div>

                <div class="form-group">
                    <label for="attachments"><?php echo ($lang === 'en' ? 'Upload Proposal/Files (Optional):' : 'تحميل عرض/ملفات (اختياري):'); ?></label>
                    <input type="file" id="attachments" name="attachments[]" multiple>
                    <div class="error-message" id="attachments-error"></div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><?php echo ($lang === 'en' ? 'Submit Quote' : 'إرسال عرض الأسعار'); ?></button>
                    <button type="button" class="btn btn-secondary"><?php echo ($lang === 'en' ? 'Cancel' : 'إلغاء'); ?></button>
                </div>
            </form>
        </section>

        <section class="dashboard-widgets">
            <div class="widget-card">
                <h3><?php echo ($lang === 'en' ? 'Total Quotes Responded' : 'إجمالي عروض الأسعار المستجابة'); ?></h3>
                <p class="value" id="total-quotes-value">0</p>
                <p class="description"><?php echo ($lang === 'en' ? 'All quotes you have responded to.' : 'جميع عروض الأسعار التي استجبت لها.'); ?></p>
            </div>
            <div class="widget-card">
                <h3><?php echo ($lang === 'en' ? 'Pending Quotes' : 'عروض الأسعار المعلقة'); ?></h3>
                <p class="value" id="pending-quotes-value">0</p>
                <p class="description"><?php echo ($lang === 'en' ? 'Quotes awaiting customer decision.' : 'عروض الأسعار التي تنتظر قرار العميل.'); ?></p>
            </div>
            <div class="widget-card">
                <h3><?php echo ($lang === 'en' ? 'Accepted Quotes' : 'عروض الأسعار المقبولة'); ?></h3>
                <p class="value" id="accepted-quotes-value">0</p>
                <p class="description"><?php echo ($lang === 'en' ? 'Quotes accepted by customers.' : 'عروض الأسعار المقبولة من العملاء.'); ?></p>
            </div>
        </section>

        <section class="previous-quotes-section">
            <h2><?php echo ($lang === 'en' ? 'Your Recent Quotes' : 'عروض أسعارك الأخيرة'); ?></h2>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="data-table" id="recent-quotes-table">
                            <thead>
                                <tr>
                                    <th><?php echo ($lang === 'en' ? 'Quote ID' : 'معرف عرض السعر'); ?></th>
                                    <th><?php echo ($lang === 'en' ? 'Product' : 'المنتج'); ?></th>
                                    <th><?php echo ($lang === 'en' ? 'Price' : 'السعر'); ?></th>
                                    <th><?php echo ($lang === 'en' ? 'Delivery Time' : 'وقت التسليم'); ?></th>
                                    <th><?php echo ($lang === 'en' ? 'Status' : 'الحالة'); ?></th>
                                    <th><?php echo ($lang === 'en' ? 'Actions' : 'الإجراءات'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be loaded here via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <footer>
        <!-- Placeholder for Footer - Will be dynamically included or replicated -->
        <div class="container">
            <p>&copy; 2025 PrintHub Egypt. <?php echo ($lang === 'en' ? 'All rights reserved.' : 'جميع الحقوق محفوظة.'); ?></p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/vendor_quote_response.js"></script> <!-- Custom JS for this page -->
</body>
</html>