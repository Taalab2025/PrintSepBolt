<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-blue: #007bff;
            --secondary-green: #28a745;
            --light-gray: #f8f9fa;
            --dark-gray: #343a40;
            --text-color: #495057;
            --heading-color: #212529;
            --shadow-light: 0 .125rem .25rem rgba(0,0,0,.075);
            --shadow-medium: 0 .5rem 1rem rgba(0,0,0,.15);
        }

        body {
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: var(--text-color);
            background-color: var(--light-gray);
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header, .footer {
            background-color: #fff;
            box-shadow: var(--shadow-light);
            padding: 15px 0;
            text-align: center;
        }

        .header h1, .footer p {
            margin: 0;
            color: var(--heading-color);
        }

        .main-content {
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            text-align: center;
        }

        .error-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: var(--shadow-medium);
            padding: 40px;
            max-width: 600px;
            width: 100%;
            animation: fadeIn 0.8s ease-out;
        }

        .error-card h2 {
            font-size: 80px;
            color: var(--primary-blue);
            margin-bottom: 10px;
            font-weight: 700;
        }

        .error-card h3 {
            font-size: 32px;
            color: var(--heading-color);
            margin-bottom: 20px;
        }

        .error-card p {
            font-size: 18px;
            margin-bottom: 30px;
        }

        .btn-primary {
            background-color: var(--primary-blue);
            color: #fff;
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        /* RTL support */
        html[dir="rtl"] body {
            direction: rtl;
            text-align: right;
        }

        html[dir="rtl"] .error-card h2,
        html[dir="rtl"] .error-card h3,
        html[dir="rtl"] .error-card p {
            text-align: right;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .error-card {
                padding: 30px;
            }
            .error-card h2 {
                font-size: 60px;
            }
            .error-card h3 {
                font-size: 24px;
            }
            .error-card p {
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            .error-card {
                padding: 20px;
            }
            .error-card h2 {
                font-size: 50px;
            }
            .error-card h3 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <?php
        // PHP logic for bilingual support and dynamic content
        $lang = isset($_GET['lang']) && $_GET['lang'] == 'ar' ? 'ar' : 'en';
        $direction = ($lang == 'ar') ? 'rtl' : 'ltr';

        $messages = [
            'en' => [
                'title' => '404 - Page Not Found',
                'heading' => 'Oops! Page Not Found.',
                'message' => 'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.',
                'home_button' => 'Go to Homepage'
            ],
            'ar' => [
                'title' => '404 - الصفحة غير موجودة',
                'heading' => 'عذراً! الصفحة غير موجودة.',
                'message' => 'قد تكون الصفحة التي تبحث عنها قد تمت إزالتها، أو تم تغيير اسمها، أو أنها غير متاحة مؤقتًا.',
                'home_button' => 'الذهاب للصفحة الرئيسية'
            ]
        ];

        $current_messages = $messages[$lang];
    ?>

    <script>
        document.documentElement.setAttribute('dir', '<?php echo $direction; ?>');
        document.documentElement.setAttribute('lang', '<?php echo $lang; ?>');
    </script>

    <header class="header">
        <div class="container">
            <h1>PrintHub Egypt</h1>
            <!-- Placeholder for professional navigation -->
            <nav>
                <!-- Navigation links here -->
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="error-card">
            <h2>404</h2>
            <h3><?php echo $current_messages['heading']; ?></h3>
            <p><?php echo $current_messages['message']; ?></p>
            <a href="/<?php echo ($lang == 'ar' ? '?lang=ar' : ''); ?>" class="btn-primary">
                <?php echo $current_messages['home_button']; ?>
            </a>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> PrintHub Egypt. All rights reserved.</p>
            <!-- Placeholder for professional footer content -->
        </div>
    </footer>
</body>
</html>