<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include necessary configuration and database connection files
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../includes/database.php";
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/auth.php";

// Check if user is logged in and is a customer
if (!isLoggedIn() || getUserRole() !== 'customer') {
    redirect('/public/login.php'); // Redirect to login page if not authenticated or not a customer
}

$user_id = getUserId();
$quote_id = isset($_GET['quote_id']) ? (int)$_GET['quote_id'] : 0;

$quote_details = [];
$quote_responses = [];
$error_message = '';

if ($quote_id > 0) {
    // Fetch quote details
    $stmt = $pdo->prepare("SELECT q.*, p.name as product_name, p.description as product_description, p.image as product_image FROM quotes q JOIN products p ON q.product_id = p.id WHERE q.id = ? AND q.user_id = ?");
    $stmt->execute([$quote_id, $user_id]);
    $quote_details = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$quote_details) {
        $error_message = 'Quote not found or you do not have permission to view it.';
    } else {
        // Fetch responses for the quote
        $stmt = $pdo->prepare("SELECT qr.*, v.company_name as vendor_name FROM quote_responses qr JOIN vendors v ON qr.vendor_id = v.id WHERE qr.quote_id = ? ORDER BY qr.created_at DESC");
        $stmt->execute([$quote_id]);
        $quote_responses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} else {
    $error_message = 'Invalid quote ID.';
}

// Handle new response submission (if any)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_response'])) {
    // CSRF protection
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('CSRF token validation failed.');
    }

    $response_text = sanitizeInput($_POST['response_text']);
    $vendor_id = (int)$_POST['vendor_id']; // Assuming vendor_id is passed for customer to respond to a specific vendor

    if (!empty($response_text) && $vendor_id > 0) {
        try {
            $stmt = $pdo->prepare("INSERT INTO customer_responses (quote_response_id, customer_id, response_text) VALUES (?, ?, ?)");
            $stmt->execute([$vendor_id, $user_id, $response_text]); // vendor_id here is actually quote_response_id
            $_SESSION['success_message'] = 'Your response has been submitted.';
            redirect('/public/customer_quote_details.php?quote_id=' . $quote_id); // Redirect to prevent form resubmission
        } catch (PDOException $e) {
            $error_message = 'Error submitting response: ' . $e->getMessage();
        }
    }
} else {
    $error_message = 'Response text and vendor ID are required.';
}

// Generate a new CSRF token for the form
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// Determine language and direction
$lang = isset($_GET['lang']) && $_GET['lang'] === 'ar' ? 'ar' : 'en';
$direction = ($lang === 'ar') ? 'rtl' : 'ltr';

// Load translations
$translations = loadTranslations($lang);

function t($key) {
    global $translations;
    return isset($translations[$key]) ? $translations[$key] : $key;
}

// Function to load translations (example, actual implementation might be more complex)
function loadTranslations($lang) {
    $file = __DIR__ . '/../lang/' . $lang . '.json';
    if (file_exists($file)) {
        return json_decode(file_get_contents($file), true);
    } else {
        return [];
    }
}

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('Quote Details'); ?> - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/customer.css"> <!-- Specific CSS for customer pages -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Basic Reset & Body */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f7f6; /* Light grey background */
            color: #333;
        }

        /* Header */
        .header {
            background-color: #0056b3; /* Darker blue */
            color: #fff;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .header .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: #fff;
            text-decoration: none;
        }

        .header .nav-links a {
            color: #fff;
            text-decoration: none;
            margin-left: 1.5rem;
            font-size: 1rem;
            transition: color 0.3s ease;
        }

        .header .nav-links a:hover {
            color: #a0d9b4; /* Light green on hover */
        }

        /* Main Content Area */
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 1.5rem;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        h1, h2, h3 {
            color: #0056b3; /* Darker blue for headings */
            margin-bottom: 1rem;
        }

        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 5px;
            font-weight: bold;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        /* Quote Details Section */
        .quote-details-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #eee;
        }

        .quote-details-section .detail-item {
            margin-bottom: 1rem;
        }

        .quote-details-section .detail-item strong {
            color: #007bff; /* Blue for labels */
            display: block;
            margin-bottom: 0.3rem;
        }

        .quote-details-section .product-image {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* Quote Responses Section */
        .quote-responses-section .response-card {
            background-color: #f9f9f9;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .quote-responses-section .response-card h3 {
            color: #28a745; /* Green for vendor name */
            margin-top: 0;
            margin-bottom: 0.8rem;
        }

        .quote-responses-section .response-card .response-meta {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 1rem;
        }

        .quote-responses-section .response-card .response-content {
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .quote-responses-section .response-card .response-price {
            font-size: 1.2rem;
            font-weight: bold;
            color: #dc3545; /* Red for price */
        }

        .quote-responses-section .response-card .response-files a {
            color: #007bff;
            text-decoration: none;
            margin-right: 1rem;
        }

        .quote-responses-section .response-card .response-actions button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
        }

        .quote-responses-section .response-card .response-actions button:hover {
            background-color: #0056b3;
        }

        /* Customer Response Form */
        .customer-response-form {
            background-color: #f0f8ff;
            border: 1px solid #cce5ff;
            border-radius: 8px;
            padding: 2rem;
            margin-top: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .customer-response-form label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #0056b3;
        }

        .customer-response-form textarea {
            width: 100%;
            padding: 1rem;
            border: 1px solid #ced4da;
            border-radius: 5px;
            margin-bottom: 1rem;
            box-sizing: border-box;
            font-size: 1rem;
        }

        .customer-response-form button {
            background-color: #28a745; /* Green submit button */
            color: #fff;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .customer-response-form button:hover {
            background-color: #218838;
        }

        /* Footer */
        .footer {
            background-color: #343a40; /* Dark grey */
            color: #fff;
            text-align: center;
            padding: 1.5rem 0;
            margin-top: 3rem;
            font-size: 0.9rem;
        }

        /* RTL adjustments */
        html[dir="rtl"] body {
            direction: rtl;
            text-align: right;
        }

        html[dir="rtl"] .header .nav-links a {
            margin-left: 0;
            margin-right: 1.5rem;
        }

        html[dir="rtl"] .quote-details-section {
            grid-template-columns: 1fr 1fr; /* Keep grid columns for RTL */
        }

        html[dir="rtl"] .quote-details-section .detail-item strong {
            text-align: right;
        }

        html[dir="rtl"] .quote-responses-section .response-card .response-files a {
            margin-right: 0;
            margin-left: 1rem;
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                padding: 1rem;
            }

            .header .nav-links {
                margin-top: 1rem;
            }

            .header .nav-links a {
                margin: 0 0.5rem;
            }

            .container {
                margin: 1rem;
                padding: 1rem;
            }

            .quote-details-section {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="/public/customer_dashboard.php" class="logo">PrintHub Egypt</a>
        <nav class="nav-links">
            <a href="/public/customer_dashboard.php"><?php echo t('Dashboard'); ?></a>
            <a href="/public/customer_quotes.php"><?php echo t('My Quotes'); ?></a>
            <a href="/public/logout.php"><?php echo t('Logout'); ?></a>
            <a href="?lang=en">English</a>
            <a href="?lang=ar">العربية</a>
        </nav>
    </header>

    <div class="container">
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
        <?php endif; ?>

        <?php if ($quote_details): ?>
            <h1><?php echo t('Quote Details'); ?> #<?php echo htmlspecialchars($quote_details['id']); ?></h1>
            <p class="lead"><?php echo t('View the details of your quote request and vendor responses.'); ?></p>

            <div class="quote-details-section">
                <div>
                    <div class="detail-item">
                        <strong><?php echo t('Product Name'); ?>:</strong>
                        <span><?php echo htmlspecialchars($quote_details['product_name']); ?></span>
                    </div>
                    <div class="detail-item">
                        <strong><?php echo t('Product Description'); ?>:</strong>
                        <span><?php echo htmlspecialchars($quote_details['product_description']); ?></span>
                    </div>
                    <div class="detail-item">
                        <strong><?php echo t('Quantity'); ?>:</strong>
                        <span><?php echo htmlspecialchars($quote_details['quantity']); ?></span>
                    </div>
                    <div class="detail-item">
                        <strong><?php echo t('Material'); ?>:</strong>
                        <span><?php echo htmlspecialchars($quote_details['material']); ?></span>
                    </div>
                    <div class="detail-item">
                        <strong><?php echo t('Dimensions'); ?>:</strong>
                        <span><?php echo htmlspecialchars($quote_details['dimensions']); ?></span>
                    </div>
                    <div class="detail-item">
                        <strong><?php echo t('Status'); ?>:</strong>
                        <span><?php echo htmlspecialchars($quote_details['status']); ?></span>
                    </div>
                    <div class="detail-item">
                        <strong><?php echo t('Requested On'); ?>:</strong>
                        <span><?php echo date('Y-m-d H:i', strtotime($quote_details['created_at'])); ?></span>
                    </div>
                    <?php if (!empty($quote_details['attachment'])): ?>
                        <div class="detail-item">
                            <strong><?php echo t('Attachment'); ?>:</strong>
                            <a href="/uploads/<?php echo htmlspecialchars($quote_details['attachment']); ?>" target="_blank"><i class="fas fa-file-alt"></i> <?php echo t('View Attachment'); ?></a>
                        </div>
                    <?php endif; ?>
                </div>
                <div>
                    <?php if (!empty($quote_details['product_image'])): ?>
                        <img src="/uploads/<?php echo htmlspecialchars($quote_details['product_image']); ?>" alt="<?php echo htmlspecialchars($quote_details['product_name']); ?>" class="product-image">
                    <?php else: ?>
                        <img src="/assets/images/placeholder.png" alt="<?php echo t('No Product Image'); ?>" class="product-image">
                    <?php endif; ?>
                </div>
            </div>

            <h2><?php echo t('Vendor Responses'); ?></h2>
            <div class="quote-responses-section">
                <?php if (!empty($quote_responses)): ?>
                    <?php foreach ($quote_responses as $response): ?>
                        <div class="response-card">
                            <h3><?php echo htmlspecialchars($response['vendor_name']); ?></h3>
                            <div class="response-meta">
                                <?php echo t('Responded On'); ?>: <?php echo date('Y-m-d H:i', strtotime($response['created_at'])); ?>
                            </div>
                            <div class="response-content">
                                <?php echo nl2br(htmlspecialchars($response['response_text'])); ?>
                            </div>
                            <?php if (!empty($response['price'])): ?>
                                <div class="response-price">
                                    <?php echo t('Price'); ?>: EGP <?php echo number_format($response['price'], 2); ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($response['delivery_time'])): ?>
                                <div class="detail-item">
                                    <strong><?php echo t('Delivery Time'); ?>:</strong>
                                    <span><?php echo htmlspecialchars($response['delivery_time']); ?> <?php echo t('days'); ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($response['attachment'])): ?>
                                <div class="response-files">
                                    <a href="/uploads/<?php echo htmlspecialchars($response['attachment']); ?>" target="_blank"><i class="fas fa-file-alt"></i> <?php echo t('View Vendor Attachment'); ?></a>
                                </div>
                            <?php endif; ?>
                            <div class="response-actions">
                                <!-- Form to accept/reject or respond to vendor -->
                                <form action="" method="POST" style="display: inline-block;">
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                    <input type="hidden" name="vendor_id" value="<?php echo htmlspecialchars($response['id']); ?>"> <!-- This is actually quote_response_id -->
                                    <button type="submit" name="accept_quote" class="btn btn-success"><i class="fas fa-check-circle"></i> <?php echo t('Accept Quote'); ?></button>
                                </form>
                                <button class="btn btn-info" onclick="showCustomerResponseForm(<?php echo htmlspecialchars($response['id']); ?>)"><i class="fas fa-reply"></i> <?php echo t('Respond to Vendor'); ?></button>
                            </div>
                            <div id="customer-response-form-<?php echo htmlspecialchars($response['id']); ?>" class="customer-response-form" style="display: none;">
                                <h3><?php echo t('Your Response to'); ?> <?php echo htmlspecialchars($response['vendor_name']); ?></h3>
                                <form action="" method="POST">
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                    <input type="hidden" name="vendor_id" value="<?php echo htmlspecialchars($response['id']); ?>"> <!-- This is actually quote_response_id -->
                                    <label for="response_text_<?php echo htmlspecialchars($response['id']); ?>"><?php echo t('Your Message'); ?>:</label>
                                    <textarea id="response_text_<?php echo htmlspecialchars($response['id']); ?>" name="response_text" rows="4" required></textarea>
                                    <button type="submit" name="submit_response"><?php echo t('Send Response'); ?></button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p><?php echo t('No vendor responses yet for this quote.'); ?></p>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <p><?php echo t('Please provide a valid quote ID to view details.'); ?></p>
        <?php endif; ?>
    </div>

    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> PrintHub Egypt. <?php echo t('All rights reserved.'); ?></p>
    </footer>

    <script>
        function showCustomerResponseForm(responseId) {
            const form = document.getElementById('customer-response-form-' + responseId);
            if (form.style.display === 'none') {
                form.style.display = 'block';
            } else {
                form.style.display = 'none';
            }
        }

        // AJAX functionality for accepting a quote (example)
        document.querySelectorAll('button[name="accept_quote"]').forEach(button => {
            button.addEventListener('click', function(event) {
                event.preventDefault();
                const form = this.closest('form');
                const quoteResponseId = form.querySelector('input[name="vendor_id"]').value; // This is quote_response_id
                const csrfToken = form.querySelector('input[name="csrf_token"]').value;

                if (confirm('<?php echo t('Are you sure you want to accept this quote?'); ?>')) {
                    fetch('/api/accept_quote.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-Token': csrfToken
                        },
                        body: JSON.stringify({
                            quote_id: <?php echo $quote_id; ?>,
                            quote_response_id: quoteResponseId
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('<?php echo t('Quote accepted successfully!'); ?>');
                            window.location.reload();
                        } else {
                            alert('<?php echo t('Error accepting quote:'); ?> ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('<?php echo t('An error occurred while accepting the quote.'); ?>');
                    });
                }
            });
        });
    </script>
</body>
</html>
