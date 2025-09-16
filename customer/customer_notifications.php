<?php
session_start();
require_once 'db_connection.php';

// Placeholder for user authentication
// In a real application, this would check if a user is logged in
$loggedInUser = ['id' => 1, 'name' => 'John Doe']; // Simulate a logged-in user

if (!$loggedInUser) {
    // Redirect to login page or show an error
    header('Location: login.php');
    exit();
}

$conn = getDbConnection();

// Generate CSRF token for forms
$csrfToken = generateCsrfToken();

// Placeholder for fetching notifications from the database
// In a real application, this would query the database based on user ID and filters
$notifications = [
    [
        'id' => 1,
        'type' => 'Order Update',
        'subject' => 'Your order #12345 has been shipped!',
        'date' => '2025-09-14 10:30:00',
        'status' => 'Unread',
        'message' => 'Your recent order of custom business cards has been dispatched and is on its way. You can track its progress using the tracking number provided in your order details page.',
    ],
    [
        'id' => 2,
        'type' => 'Promotion',
        'subject' => 'Exclusive discount for loyal customers!',
        'date' => '2025-09-13 15:00:00',
        'status' => 'Read',
        'message' => 'As a valued customer, enjoy 15% off your next order of any printing service. Use code LOYAL15 at checkout. This offer is valid for one week.',
    ],
    [
        'id' => 3,
        'type' => 'System Alert',
        'subject' => 'Scheduled Maintenance Tonight',
        'date' => '2025-09-12 09:00:00',
        'status' => 'Read',
        'message' => 'PrintHub Egypt will undergo scheduled maintenance tonight from 11 PM to 1 AM (EET). Services may be temporarily unavailable during this period. We apologize for any inconvenience.',
    ],
    [
        'id' => 4,
        'type' => 'Order Update',
        'subject' => 'Your order #12346 is ready for pickup!',
        'date' => '2025-09-11 14:00:00',
        'status' => 'Unread',
        'message' => 'Great news! Your order of custom flyers is now ready for pickup at our main branch. Please bring your order confirmation email for verification.',
    ],
];

// Placeholder for handling actions (e.g., mark as read)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    validateCsrfToken($_POST['csrf_token']);
    $action = sanitizeInput($_POST['action']);
    $notificationId = isset($_POST['notification_id']) ? (int)$_POST['notification_id'] : 0;

    if ($action === 'mark_as_read' && $notificationId > 0) {
        // In a real application, update the database
        foreach ($notifications as &$notification) {
            if ($notification['id'] === $notificationId) {
                $notification['status'] = 'Read';
                break;
            }
        }
        // For AJAX requests, you might return a JSON response
        // echo json_encode(['success' => true, 'message' => 'Notification marked as read.']);
        // exit();
    }
    // After processing, redirect to prevent form resubmission
    header('Location: customer_notifications.php');
    exit();
}

$unreadCount = count(array_filter($notifications, fn($n) => $n['status'] === 'Unread'));
$totalCount = count($notifications);

// Determine language and direction
$lang = isset($_GET['lang']) && $_GET['lang'] === 'ar' ? 'ar' : 'en';
$dir = ($lang === 'ar') ? 'rtl' : 'ltr';

$pageTitle = ($lang === 'ar') ? 'إشعارات العملاء - PrintHub Egypt' : 'Customer Notifications - PrintHub Egypt';
$homeText = ($lang === 'ar') ? 'الرئيسية' : 'Home';
$myAccountText = ($lang === 'ar') ? 'حسابي' : 'My Account';
$notificationsText = ($lang === 'ar') ? 'الإشعارات' : 'Notifications';
$unreadNotificationsText = ($lang === 'ar') ? 'الإشعارات غير المقروءة' : 'Unread Notifications';
$totalNotificationsText = ($lang === 'ar') ? 'إجمالي الإشعارات' : 'Total Notifications';
$allTypesText = ($lang === 'ar') ? 'جميع الأنواع' : 'All Types';
$orderUpdatesText = ($lang === 'ar') ? 'تحديثات الطلبات' : 'Order Updates';
$promotionsText = ($lang === 'ar') ? 'العروض الترويجية' : 'Promotions';
$systemAlertsText = ($lang === 'ar') ? 'تنبيهات النظام' : 'System Alerts';
$searchText = ($lang === 'ar') ? 'البحث عن الإشعارات...' : 'Search notifications...';
$markAllAsReadText = ($lang === 'ar') ? 'تحديد الكل كمقروء' : 'Mark All as Read';
$typeText = ($lang === 'ar') ? 'النوع' : 'Type';
$subjectText = ($lang === 'ar') ? 'الموضوع' : 'Subject';
$dateText = ($lang === 'ar') ? 'التاريخ' : 'Date';
$statusText = ($lang === 'ar') ? 'الحالة' : 'Status';
$actionsText = ($lang === 'ar') ? 'الإجراءات' : 'Actions';
$noNotificationsText = ($lang === 'ar') ? 'لا توجد إشعارات لعرضها.' : 'No notifications to display.';
$viewText = ($lang === 'ar') ? 'عرض' : 'View';
$markAsReadText = ($lang === 'ar') ? 'تحديد كمقروء' : 'Mark as Read';
$copyrightText = ($lang === 'ar') ? '&copy; 2025 PrintHub Egypt. جميع الحقوق محفوظة.' : '&copy; 2025 PrintHub Egypt. All rights reserved.';
$privacyPolicyText = ($lang === 'ar') ? 'سياسة الخصوصية' : 'Privacy Policy';
$termsOfServiceText = ($lang === 'ar') ? 'شروط الخدمة' : 'Terms of Service';
$contactUsText = ($lang === 'ar') ? 'اتصل بنا' : 'Contact Us';

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="./notifications.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="#" class="navbar-brand">PrintHub Egypt</a>
                <ul class="nav-links">
                    <li><a href="#"><?php echo $homeText; ?></a></li>
                    <li><a href="#"><?php echo $myAccountText; ?></a></li>
                    <li><a href="#">Orders</a></li>
                    <li><a href="#" class="active"><?php echo $notificationsText; ?></a></li>
                    <li><a href="#">Support</a></li>
                </ul>
                <div class="lang-switcher">
                    <a href="?lang=ar" data-lang="ar" class="<?php echo ($lang === 'ar') ? 'active' : ''; ?>">العربية</a>
                    <a href="?lang=en" data-lang="en" class="<?php echo ($lang === 'en') ? 'active' : ''; ?>">English</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container">
        <div class="breadcrumb">
            <a href="#"><?php echo $homeText; ?></a> &gt; <a href="#"><?php echo $myAccountText; ?></a> &gt; <?php echo $notificationsText; ?>
        </div>

        <h1 class="page-title"><?php echo $notificationsText; ?></h1>

        <div class="notification-dashboard">
            <div class="dashboard-widget">
                <h3><?php echo $unreadNotificationsText; ?></h3>
                <p class="count"><?php echo $unreadCount; ?></p>
            </div>
            <div class="dashboard-widget">
                <h3><?php echo $totalNotificationsText; ?></h3>
                <p class="count"><?php echo $totalCount; ?></p>
            </div>
        </div>

        <div class="notification-filters">
            <select id="notification-type-filter">
                <option value="all"><?php echo $allTypesText; ?></option>
                <option value="order"><?php echo $orderUpdatesText; ?></option>
                <option value="promo"><?php echo $promotionsText; ?></option>
                <option value="system"><?php echo $systemAlertsText; ?></option>
            </select>
            <input type="text" id="notification-search" placeholder="<?php echo $searchText; ?>">
            <button id="mark-all-read"><?php echo $markAllAsReadText; ?></button>
        </div>

        <div class="notification-table-container">
            <table class="notification-table">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="select-all-notifications"></th>
                        <th><?php echo $typeText; ?> <i class="fas fa-sort"></i></th>
                        <th><?php echo $subjectText; ?> <i class="fas fa-sort"></i></th>
                        <th><?php echo $dateText; ?> <i class="fas fa-sort"></i></th>
                        <th><?php echo $statusText; ?> <i class="fas fa-sort"></i></th>
                        <th><?php echo $actionsText; ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($notifications)): ?>
                        <tr>
                            <td colspan="6" class="no-notifications"><?php echo $noNotificationsText; ?></td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($notifications as $notification): ?>
                            <tr class="notification-item <?php echo strtolower($notification['status']); ?>">
                                <td><input type="checkbox" class="notification-select" value="<?php echo $notification['id']; ?>"></td>
                                <td data-label="<?php echo $typeText; ?>"><?php echo htmlspecialchars($notification['type']); ?></td>
                                <td data-label="<?php echo $subjectText; ?>"><?php echo htmlspecialchars($notification['subject']); ?></td>
                                <td data-label="<?php echo $dateText; ?>"><?php echo htmlspecialchars($notification['date']); ?></td>
                                <td data-label="<?php echo $statusText; ?>"><?php echo htmlspecialchars($notification['status']); ?></td>
                                <td data-label="<?php echo $actionsText; ?>">
                                    <button class="view" data-id="<?php echo $notification['id']; ?>"><?php echo $viewText; ?></button>
                                    <?php if ($notification['status'] === 'Unread'): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                            <input type="hidden" name="action" value="mark_as_read">
                                            <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                                            <button type="submit" class="mark-read"><?php echo $markAsReadText; ?></button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <a href="#" class="active">1</a>
            <a href="#">2</a>
            <a href="#">3</a>
        </div>
    </main>

    <footer>
        <div class="container">
            <p><?php echo $copyrightText; ?></p>
            <div class="footer-links">
                <a href="#"><?php echo $privacyPolicyText; ?></a>
                <a href="#"><?php echo $termsOfServiceText; ?></a>
                <a href="#"><?php echo $contactUsText; ?></a>
            </div>
        </div>
    </footer>

    <script src="./notifications.js"></script>
</body>
</html>
