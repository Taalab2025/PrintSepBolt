<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Settings - PrintHub Egypt</title>
    <link rel="stylesheet" href="../../assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php
    // Placeholder for session and authentication checks
    // include_once __DIR__ . '/../includes/session.php';
    // include_once __DIR__ . '/../includes/auth.php';

    // Placeholder for database connection
    // try {
    //     $pdo = new PDO('mysql:host=localhost;dbname=printhub_db', 'user', 'password');
    //     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // } catch (PDOException $e) {
    //     die('Database connection failed: ' . $e->getMessage());
    // }

    // Placeholder for language switching logic
    $lang = isset($_GET['lang']) && $_GET['lang'] == 'ar' ? 'ar' : 'en';
    $direction = ($lang == 'ar') ? 'rtl' : 'ltr';

    // Placeholder for fetching user data
    $user_name = 'User Name';
    $user_email = 'user@example.com';
    $email_notifications = true;
    $sms_notifications = false;

    // Placeholder for form submission handling
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Handle profile update
        if (isset($_POST['name']) && isset($_POST['email'])) {
            // Validate and sanitize input
            // Update database
            // Display success/error message
        }
        // Handle password change
        if (isset($_POST['current_password']) && isset($_POST['new_password'])) {
            // Validate current password
            // Update password in database
            // Display success/error message
        }
        // Handle notification preferences
        if (isset($_POST['email_notifications']) || isset($_POST['sms_notifications'])) {
            // Update preferences in database
            // Display success/error message
        }
    }
    ?>

    <div class="wrapper" dir="<?php echo $direction; ?>">
        <!-- Header Placeholder -->
        <header class="main-header">
            <div class="container">
                <div class="logo">
                    <a href="/">PrintHub Egypt</a>
                </div>
                <nav class="main-nav">
                    <ul>
                        <li><a href="/" class="<?php echo ($lang == 'en' ? 'active' : ''); ?>">Home</a></li>
                        <li><a href="/products" class="<?php echo ($lang == 'en' ? 'active' : ''); ?>">Products</a></li>
                        <li><a href="/orders" class="<?php echo ($lang == 'en' ? 'active' : ''); ?>">Orders</a></li>
                        <li><a href="/customer/settings.php" class="<?php echo ($lang == 'en' ? 'active' : ''); ?>">Settings</a></li>
                        <li><a href="/logout" class="<?php echo ($lang == 'en' ? 'active' : ''); ?>">Logout</a></li>
                        <li><a href="?lang=en" class="lang-switch">English</a></li>
                        <li><a href="?lang=ar" class="lang-switch">العربية</a></li>
                    </ul>
                </nav>
                <div class="mobile-menu-toggle">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content container">
            <section class="settings-section">
                <h1><?php echo ($lang == 'ar' ? 'إعدادات الحساب' : 'Account Settings'); ?></h1>
                <p><?php echo ($lang == 'ar' ? 'إدارة تفضيلات حسابك.' : 'Manage your account preferences.'); ?></p>

                <div class="settings-tabs">
                    <button class="tab-link active" onclick="openTab(event, 'profile')"><?php echo ($lang == 'ar' ? 'الملف الشخصي' : 'Profile'); ?></button>
                    <button class="tab-link" onclick="openTab(event, 'security')"><?php echo ($lang == 'ar' ? 'الأمان' : 'Security'); ?></button>
                    <button class="tab-link" onclick="openTab(event, 'notifications')"><?php echo ($lang == 'ar' ? 'الإشعارات' : 'Notifications'); ?></button>
                </div>

                <div id="profile" class="tab-content active">
                    <h2><?php echo ($lang == 'ar' ? 'معلومات الملف الشخصي' : 'Profile Information'); ?></h2>
                    <form action="#" method="POST">
                        <div class="form-group">
                            <label for="name"><?php echo ($lang == 'ar' ? 'الاسم الكامل' : 'Full Name'); ?>:</label>
                            <input type="text" id="name" name="name" value="<?php echo $user_name; ?>">
                        </div>
                        <div class="form-group">
                            <label for="email"><?php echo ($lang == 'ar' ? 'البريد الإلكتروني' : 'Email'); ?>:</label>
                            <input type="email" id="email" name="email" value="<?php echo $user_email; ?>">
                        </div>
                        <button type="submit" class="btn-primary"><?php echo ($lang == 'ar' ? 'حفظ التغييرات' : 'Save Changes'); ?></button>
                    </form>
                </div>

                <div id="security" class="tab-content">
                    <h2><?php echo ($lang == 'ar' ? 'تغيير كلمة المرور' : 'Change Password'); ?></h2>
                    <form action="#" method="POST">
                        <div class="form-group">
                            <label for="current_password"><?php echo ($lang == 'ar' ? 'كلمة المرور الحالية' : 'Current Password'); ?>:</label>
                            <input type="password" id="current_password" name="current_password">
                        </div>
                        <div class="form-group">
                            <label for="new_password"><?php echo ($lang == 'ar' ? 'كلمة المرور الجديدة' : 'New Password'); ?>:</label>
                            <input type="password" id="new_password" name="new_password">
                        </div>
                        <div class="form-group">
                            <label for="confirm_password"><?php echo ($lang == 'ar' ? 'تأكيد كلمة المرور الجديدة' : 'Confirm New Password'); ?>:</label>
                            <input type="password" id="confirm_password" name="confirm_password">
                        </div>
                        <button type="submit" class="btn-primary"><?php echo ($lang == 'ar' ? 'تغيير كلمة المرور' : 'Change Password'); ?></button>
                    </form>
                </div>

                <div id="notifications" class="tab-content">
                    <h2><?php echo ($lang == 'ar' ? 'تفضيلات الإشعارات' : 'Notification Preferences'); ?></h2>
                    <form action="#" method="POST">
                        <div class="form-group checkbox-group">
                            <input type="checkbox" id="email_notifications" name="email_notifications" <?php echo $email_notifications ? 'checked' : ''; ?> >
                            <label for="email_notifications"><?php echo ($lang == 'ar' ? 'تلقي إشعارات البريد الإلكتروني' : 'Receive Email Notifications'); ?></label>
                        </div>
                        <div class="form-group checkbox-group">
                            <input type="checkbox" id="sms_notifications" name="sms_notifications" <?php echo $sms_notifications ? 'checked' : ''; ?> >
                            <label for="sms_notifications"><?php echo ($lang == 'ar' ? 'تلقي إشعارات الرسائل القصيرة' : 'Receive SMS Notifications'); ?></label>
                        </div>
                        <button type="submit" class="btn-primary"><?php echo ($lang == 'ar' ? 'حفظ التفضيلات' : 'Save Preferences'); ?></button>
                    </form>
                </div>

            </section>
        </main>

        <!-- Footer Placeholder -->
        <footer class="main-footer">
            <div class="container">
                <p>&copy; <?php echo date('Y'); ?> PrintHub Egypt. <?php echo ($lang == 'ar' ? 'جميع الحقوق محفوظة.' : 'All rights reserved.'); ?></p>
            </div>
        </footer>
    </div>

    <script src="../../assets/js/main.js"></script>
    <script>
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tab-link");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(tabName).style.display = "block";
            evt.currentTarget.className += " active";
        }

        // Open the default tab on page load
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.tab-link').click();
        });

        // Mobile menu toggle
        document.querySelector('.mobile-menu-toggle').addEventListener('click', function() {
            document.querySelector('.main-nav ul').classList.toggle('active');
        });
    </script>
</body>
</html>