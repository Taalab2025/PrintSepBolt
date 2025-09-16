<?php
require_once 'db_config.php';

// Start session and check authentication
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Redirect to login page if not authenticated
    exit();
}

// CSRF Protection (Basic Placeholder)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Language handling
$lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en');
$_SESSION['lang'] = $lang;
$direction = ($lang == 'ar') ? 'rtl' : 'ltr';

// Placeholder for translation function
function __($text) {
    global $lang;
    // In a real system, this would fetch translations from a language file or database
    $translations = [
        'en' => [
            'Invoice Details' => 'Invoice Details',
            'Invoice ID:' => 'Invoice ID:',
            'Order ID:' => 'Order ID:',
            'Date:' => 'Date:',
            'Customer Information' => 'Customer Information',
            'Name:' => 'Name:',
            'Email:' => 'Email:',
            'Address:' => 'Address:',
            'Order Details' => 'Order Details',
            'Item' => 'Item',
            'Description' => 'Description',
            'Quantity' => 'Quantity',
            'Unit Price' => 'Unit Price',
            'Total' => 'Total',
            'Subtotal:' => 'Subtotal:',
            'Tax (10%):' => 'Tax (10%):',
            'Shipping:' => 'Shipping:',
            'Grand Total:' => 'Grand Total:',
            'Payment Information' => 'Payment Information',
            'Status:' => 'Status:',
            'Method:' => 'Method:',
            'Transaction ID:' => 'Transaction ID:',
            'Thank you for your business!' => 'Thank you for your business!',
            'Please contact us for any inquiries regarding this invoice.' => 'Please contact us for any inquiries regarding this invoice.',
            'Invoice not found or an error occurred.' => 'Invoice not found or an error occurred.',
            'Home' => 'Home',
            'Services' => 'Services',
            'Vendors' => 'Vendors',
            'About' => 'About',
            'Contact' => 'Contact',
            'Login' => 'Login',
            'Register' => 'Register',
            'Privacy Policy' => 'Privacy Policy',
            'Terms of Service' => 'Terms of Service',
            'PrintHub Egypt' => 'PrintHub Egypt',
            'N/A' => 'N/A',
            'Pending' => 'Pending',
            'Credit Card' => 'Credit Card',
        ],
        'ar' => [
            'Invoice Details' => 'تفاصيل الفاتورة',
            'Invoice ID:' => 'رقم الفاتورة:',
            'Order ID:' => 'رقم الطلب:',
            'Date:' => 'التاريخ:',
            'Customer Information' => 'معلومات العميل',
            'Name:' => 'الاسم:',
            'Email:' => 'البريد الإلكتروني:',
            'Address:' => 'العنوان:',
            'Order Details' => 'تفاصيل الطلب',
            'Item' => 'المنتج',
            'Description' => 'الوصف',
            'Quantity' => 'الكمية',
            'Unit Price' => 'سعر الوحدة',
            'Total' => 'الإجمالي',
            'Subtotal:' => 'المجموع الفرعي:',
            'Tax (10%):' => 'الضريبة (10%):',
            'Shipping:' => 'الشحن:',
            'Grand Total:' => 'المجموع الكلي:',
            'Payment Information' => 'معلومات الدفع',
            'Status:' => 'الحالة:',
            'Method:' => 'طريقة الدفع:',
            'Transaction ID:' => 'رقم المعاملة:',
            'Thank you for your business!' => 'شكرا لتعاملكم!',
            'Please contact us for any inquiries regarding this invoice.' => 'يرجى الاتصال بنا لأي استفسارات بخصوص هذه الفاتورة.',
            'Invoice not found or an error occurred.' => 'الفاتورة غير موجودة أو حدث خطأ.',
            'Home' => 'الرئيسية',
            'Services' => 'الخدمات',
            'Vendors' => 'البائعون',
            'About' => 'عنا',
            'Contact' => 'اتصل بنا',
            'Login' => 'تسجيل الدخول',
            'Register' => 'تسجيل',
            'Privacy Policy' => 'سياسة الخصوصية',
            'Terms of Service' => 'شروط الخدمة',
            'PrintHub Egypt' => 'برنت هب مصر',
            'N/A' => 'غير متوفر',
            'Pending' => 'معلق',
            'Credit Card' => 'بطاقة ائتمان',
        ]
    ];
    return $translations[$lang][$text] ?? $text;
}

// Fetch order details with input validation
$order_id = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);
$invoice_data = [];
$error_message = '';

if ($order_id === false || $order_id <= 0) {
    $error_message = __("Invalid Order ID provided.");
} else {
    try {
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_id = :order_id AND user_id = :user_id");
        $stmt->execute(['order_id' => $order_id, 'user_id' => $_SESSION['user_id']]);
        $invoice_data = $stmt->fetch();

        if (!$invoice_data) {
            $error_message = __("Invoice not found or you do not have permission to view it.");
        }
    } catch (PDOException $e) {
        error_log("Error fetching invoice data: " . $e->getMessage());
        $error_message = __("An error occurred while retrieving invoice details. Please try again later.");
        $invoice_data = null;
    }
}

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('Invoice Details'); ?> - <?php echo __('PrintHub Egypt'); ?></title>
    <link rel="stylesheet" href="../assets/css/main.css"> <!-- Consistent CSS path -->
    <link rel="stylesheet" href="../assets/css/invoice.css"> <!-- Specific invoice CSS -->
    <!-- Add other necessary CSS files here -->
</head>
<body>
    <header>
        <!-- Header content similar to homepage -->
        <nav class="navbar">
            <div class="container">
                <a href="#" class="navbar-brand"><?php echo __('PrintHub Egypt'); ?></a>
                <ul class="navbar-nav">
                    <li><a href="#"><?php echo __('Home'); ?></a></li>
                    <li><a href="#"><?php echo __('Services'); ?></a></li>
                    <li><a href="#"><?php echo __('Vendors'); ?></a></li>
                    <li><a href="#"><?php echo __('About'); ?></a></li>
                    <li><a href="#"><?php echo __('Contact'); ?></a></li>
                    <li class="lang-switch">
                        <a href="?lang=en">EN</a> | <a href="?lang=ar">عربي</a>
                    </li>
                    <li><a href="#"><?php echo __('Login'); ?></a></li>
                    <li><a href="#"><?php echo __('Register'); ?></a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container invoice-page">
        <h1><?php echo __('Invoice Details'); ?></h1>

        <?php if ($invoice_data): ?>
            <div class="invoice-header">
                <p><strong><?php echo __('Invoice ID:'); ?></strong> <?php echo htmlspecialchars($invoice_data['invoice_id'] ?? __('N/A')); ?></p>
                <p><strong><?php echo __('Order ID:'); ?></strong> <?php echo htmlspecialchars($invoice_data['order_id'] ?? __('N/A')); ?></p>
                <p><strong><?php echo __('Date:'); ?></strong> <?php echo htmlspecialchars($invoice_data['invoice_date'] ?? __('N/A')); ?></p>
            </div>

            <div class="invoice-customer-info">
                <h2><?php echo __('Customer Information'); ?></h2>
                <p><strong><?php echo __('Name:'); ?></strong> <?php echo htmlspecialchars($invoice_data['customer_name'] ?? __('N/A')); ?></p>
                <p><strong><?php echo __('Email:'); ?></strong> <?php echo htmlspecialchars($invoice_data['customer_email'] ?? __('N/A')); ?></p>
                <p><strong><?php echo __('Address:'); ?></strong> <?php echo htmlspecialchars($invoice_data['customer_address'] ?? __('N/A')); ?></p>
            </div>

            <div class="invoice-items">
                <h2><?php echo __('Order Details'); ?></h2>
                <table>
                    <thead>
                        <tr>
                            <th><?php echo __('Item'); ?></th>
                            <th><?php echo __('Description'); ?></th>
                            <th><?php echo __('Quantity'); ?></th>
                            <th><?php echo __('Unit Price'); ?></th>
                            <th><?php echo __('Total'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Example static item for now -->
                        <tr>
                            <td>Business Cards</td>
                            <td>Premium Matte, Double Sided</td>
                            <td>500</td>
                            <td>$0.10</td>
                            <td>$50.00</td>
                        </tr>
                        <!-- Dynamically load items from database here -->
                    </tbody>
                </table>
            </div>

            <div class="invoice-summary">
                <p><strong><?php echo __('Subtotal:'); ?></strong> $50.00</p>
                <p><strong><?php echo __('Tax (10%):'); ?></strong> $5.00</p>
                <p><strong><?php echo __('Shipping:'); ?></strong> $10.00</p>
                <h3><strong><?php echo __('Grand Total:'); ?></strong> $65.00</h3>
            </div>

            <div class="invoice-payment-info">
                <h2><?php echo __('Payment Information'); ?></h2>
                <p><strong><?php echo __('Status:'); ?></strong> <?php echo htmlspecialchars($invoice_data['payment_status'] ?? __('Pending')); ?></p>
                <p><strong><?php echo __('Method:'); ?></strong> <?php echo htmlspecialchars($invoice_data['payment_method'] ?? __('Credit Card')); ?></p>
                <p><strong><?php echo __('Transaction ID:'); ?></strong> <?php echo htmlspecialchars($invoice_data['transaction_id'] ?? __('N/A')); ?></p>
            </div>

            <div class="invoice-footer-notes">
                <p><?php echo __('Thank you for your business!'); ?></p>
                <p><?php echo __('Please contact us for any inquiries regarding this invoice.'); ?></p>
            </div>

        <?php else: ?>
            <p><?php echo $error_message; ?></p>
        <?php endif; ?>

    </main>

    <footer>
        <!-- Footer content similar to homepage -->
        <div class="container">
            <p>&copy; 2024 <?php echo __('PrintHub Egypt'); ?>. All rights reserved.</p>
            <div class="footer-links">
                <a href="#"><?php echo __('Privacy Policy'); ?></a>
                <a href="#"><?php echo __('Terms of Service'); ?></a>
            </div>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script> <!-- Consistent JS path -->
    <script src="../assets/js/invoice.js"></script> <!-- Specific invoice JS -->
    <!-- Add other necessary JS files here -->
</body>
</html>
