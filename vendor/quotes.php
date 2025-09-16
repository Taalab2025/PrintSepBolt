<?php
session_start();

// Include necessary configuration and database connection files
require_once __DIR__ . '/../config/config.php'; // Adjust path as needed
require_once __DIR__ . '/../includes/db_connect.php'; // Adjust path as needed
require_once __DIR__ . '/../includes/functions.php'; // Adjust path as needed for common functions

// Check if user is logged in and is a vendor
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'vendor') {
    header('Location: ../public/login.php'); // Redirect to login page if not authenticated or not a vendor
    exit();
}

$vendor_id = $_SESSION['user_id'];
$current_lang = $_SESSION['lang'] ?? 'en'; // Get current language from session, default to 'en'

// Load language specific texts
$lang_file = __DIR__ . '/../lang/' . $current_lang . '.php'; // Adjust path as needed
if (file_exists($lang_file)) {
    require_once $lang_file;
} else {
    require_once __DIR__ . '/../lang/en.php'; // Fallback to English
}

// --- Handle Quote Request/Response Logic ---

// Placeholder for handling form submissions (e.g., submitting a quote response)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Implement CSRF protection
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        // CSRF token mismatch, handle error
        die('CSRF token validation failed.');
    }

    // Process form data, validate input, and interact with database
    // Example: Submitting a quote response
    if (isset($_POST['submit_quote_response'])) {
        $request_id = filter_input(INPUT_POST, 'request_id', FILTER_SANITIZE_NUMBER_INT);
        $price = filter_input(INPUT_POST, 'price', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $delivery_time = filter_input(INPUT_POST, 'delivery_time', FILTER_SANITIZE_STRING);
        $notes = filter_input(INPUT_POST, 'notes', FILTER_SANITIZE_STRING);

        // Basic validation
        if (empty($request_id) || empty($price) || empty($delivery_time)) {
            $error_message = $lang['error_fill_all_fields'];
        } else {
            try {
                $pdo = get_db_connection(); // Function to get PDO connection
                $stmt = $pdo->prepare("INSERT INTO quote_responses (request_id, vendor_id, price, delivery_time, notes) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$request_id, $vendor_id, $price, $delivery_time, $notes]);
                $success_message = $lang['success_quote_submitted'];
            } catch (PDOException $e) {
                $error_message = $lang['error_db_insert'] . $e->getMessage();
            }
        }
    }
}

// Generate a new CSRF token for forms
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// --- Fetch Data for Display ---

$quote_requests = [];
$search_query = filter_input(INPUT_GET, 'search', FILTER_SANITIZE_STRING);
$filter_status = filter_input(INPUT_GET, 'status', FILTER_SANITIZE_STRING);
$page = filter_input(INPUT_GET, 'page', FILTER_SANITIZE_NUMBER_INT) ?: 1;
$limit = 10; // Items per page
$offset = ($page - 1) * $limit;

try {
    $pdo = get_db_connection();

    $sql = "SELECT qr.*, u.username as customer_name, u.email as customer_email
            FROM quote_requests qr
            JOIN users u ON qr.customer_id = u.user_id
            WHERE qr.vendor_id = :vendor_id"; // Assuming quote_requests has a vendor_id for assignment

    $params = [':vendor_id' => $vendor_id];

    if (!empty($search_query)) {
        $sql .= " AND (qr.project_title LIKE :search_query OR qr.description LIKE :search_query OR u.username LIKE :search_query)";
        $params[':search_query'] = '%' . $search_query . '%';
    }

    if (!empty($filter_status)) {
        $sql .= " AND qr.status = :status";
        $params[':status'] = $filter_status;
    }

    $sql_count = "SELECT COUNT(*) FROM (" . $sql . ") as count_table";
    $stmt_count = $pdo->prepare($sql_count);
    $stmt_count->execute($params);
    $total_items = $stmt_count->fetchColumn();
    $total_pages = ceil($total_items / $limit);

    $sql .= " ORDER BY qr.created_at DESC LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    foreach ($params as $key => &$val) {
        $stmt->bindParam($key, $val);
    }
    $stmt->execute();
    $quote_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error_message = $lang['error_db_fetch'] . $e->getMessage();
    // Log error for debugging
}

?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo ($current_lang === 'ar') ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['vendor_quotes_title']; ?> | PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css"> <!-- Main CSS file -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Add any page-specific styles here, or override main.css */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .quote-card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            padding: 20px;
        }
        .quote-card h3 {
            color: #007bff; /* Blue from existing theme */
        }
        .quote-card .status {
            font-weight: bold;
            text-transform: capitalize;
        }
        .quote-card .status.pending { color: #ffc107; }
        .quote-card .status.responded { color: #28a745; }
        .quote-card .status.accepted { color: #17a2b8; }
        .quote-card .status.rejected { color: #dc3545; }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .form-group input[type="text"], .form-group input[type="number"], .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .pagination {
            display: flex;
            justify-content: center;
            padding: 20px 0;
        }
        .pagination a, .pagination span {
            margin: 0 5px;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: #007bff;
        }
        .pagination a:hover {
            background-color: #f8f9fa;
        }
        .pagination .current-page {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
        /* RTL adjustments */
        html[dir="rtl"] .header-nav ul {
            padding-right: 0;
            padding-left: initial;
        }
        html[dir="rtl"] .header-nav ul li {
            margin-right: 0;
            margin-left: 20px;
        }
        html[dir="rtl"] .search-bar input {
            padding-right: 15px;
            padding-left: 40px;
        }
        html[dir="rtl"] .search-bar button {
            left: 0;
            right: initial;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <a href="../public/index.php">PrintHub Egypt</a>
            </div>
            <nav class="header-nav">
                <ul>
                    <li><a href="../public/index.php"><?php echo $lang['home']; ?></a></li>
                    <li><a href="../public/services.php"><?php echo $lang['services']; ?></a></li>
                    <li><a href="#" class="active"><?php echo $lang['vendors']; ?></a></li>
                    <li><a href="../public/about.php"><?php echo $lang['about']; ?></a></li>
                    <li><a href="../public/contact.php"><?php echo $lang['contact']; ?></a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <div class="language-switcher">
                    <a href="?lang=en" class="<?php echo ($current_lang === 'en') ? 'active' : ''; ?>">EN</a>
                    <a href="?lang=ar" class="<?php echo ($current_lang === 'ar') ? 'active' : ''; ?>">عربي</a>
                </div>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="../public/dashboard.php"><?php echo $lang['dashboard']; ?></a>
                    <a href="../public/logout.php"><?php echo $lang['logout']; ?></a>
                <?php else: ?>
                    <a href="../public/login.php"><?php echo $lang['login']; ?></a>
                    <a href="../public/register.php"><?php echo $lang['register']; ?></a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main>
        <section class="hero-section-small">
            <div class="container">
                <h1><?php echo $lang['vendor_quotes_heading']; ?></h1>
                <p><?php echo $lang['vendor_quotes_subheading']; ?></p>
            </div>
        </section>

        <section class="container content-section">
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <div class="search-filter-bar">
                <form action="" method="GET" class="d-flex">
                    <input type="text" name="search" placeholder="<?php echo $lang['search_quotes_placeholder']; ?>" value="<?php echo htmlspecialchars($search_query); ?>">
                    <select name="status">
                        <option value=""><?php echo $lang['all_statuses']; ?></option>
                        <option value="pending" <?php echo ($filter_status === 'pending') ? 'selected' : ''; ?>><?php echo $lang['status_pending']; ?></option>
                        <option value="responded" <?php echo ($filter_status === 'responded') ? 'selected' : ''; ?>><?php echo $lang['status_responded']; ?></option>
                        <option value="accepted" <?php echo ($filter_status === 'accepted') ? 'selected' : ''; ?>><?php echo $lang['status_accepted']; ?></option>
                        <option value="rejected" <?php echo ($filter_status === 'rejected') ? 'selected' : ''; ?>><?php echo $lang['status_rejected']; ?></option>
                    </select>
                    <button type="submit" class="btn-primary"><?php echo $lang['search_button']; ?></button>
                </form>
            </div>

            <div class="quotes-list">
                <?php if (!empty($quote_requests)): ?>
                    <?php foreach ($quote_requests as $request): ?>
                        <div class="quote-card">
                            <h3><?php echo htmlspecialchars($request['project_title']); ?></h3>
                            <p><strong><?php echo $lang['customer']; ?>:</strong> <?php echo htmlspecialchars($request['customer_name']); ?> (<?php echo htmlspecialchars($request['customer_email']); ?>)</p>
                            <p><strong><?php echo $lang['description']; ?>:</strong> <?php echo nl2br(htmlspecialchars($request['description'])); ?></p>
                            <p><strong><?php echo $lang['status']; ?>:</strong> <span class="status <?php echo htmlspecialchars($request['status']); ?>"><?php echo $lang['status_' . $request['status']]; ?></span></p>
                            <p><strong><?php echo $lang['requested_on']; ?>:</strong> <?php echo date('Y-m-d H:i', strtotime($request['created_at'])); ?></p>

                            <?php
                                // Fetch vendor's response for this request, if any
                                $vendor_response = null;
                                try {
                                    $pdo = get_db_connection();
                                    $stmt = $pdo->prepare("SELECT * FROM quote_responses WHERE request_id = ? AND vendor_id = ?");
                                    $stmt->execute([$request['request_id'], $vendor_id]);
                                    $vendor_response = $stmt->fetch(PDO::FETCH_ASSOC);
                                } catch (PDOException $e) {
                                    // Handle error silently or log
                                }
                            ?>

                            <?php if ($vendor_response): ?>
                                <h4><?php echo $lang['your_response']; ?></h4>
                                <p><strong><?php echo $lang['price']; ?>:</strong> <?php echo htmlspecialchars($vendor_response['price']); ?></p>
                                <p><strong><?php echo $lang['delivery_time']; ?>:</strong> <?php echo htmlspecialchars($vendor_response['delivery_time']); ?></p>
                                <p><strong><?php echo $lang['notes']; ?>:</strong> <?php echo nl2br(htmlspecialchars($vendor_response['notes'])); ?></p>
                                <?php if (!empty($vendor_response['attachment_path'])): ?>
                                    <p><a href="<?php echo htmlspecialchars($vendor_response['attachment_path']); ?>" target="_blank"><i class="fas fa-paperclip"></i> <?php echo $lang['view_attachment']; ?></a></p>
                                <?php endif; ?>
                                <p><small><?php echo $lang['responded_on']; ?>: <?php echo date('Y-m-d H:i', strtotime($vendor_response['created_at'])); ?></small></p>
                                <!-- Option to edit response if status allows -->
                            <?php else: ?>
                                <h4><?php echo $lang['submit_your_quote']; ?></h4>
                                <form action="" method="POST" enctype="multipart/form-data" class="ajax-form">
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                    <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                                    <div class="form-group">
                                        <label for="price_<?php echo $request['request_id']; ?>"><?php echo $lang['price']; ?> (EGP)</label>
                                        <input type="number" step="0.01" id="price_<?php echo $request['request_id']; ?>" name="price" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="delivery_time_<?php echo $request['request_id']; ?>"><?php echo $lang['delivery_time']; ?></label>
                                        <input type="text" id="delivery_time_<?php echo $request['request_id']; ?>" name="delivery_time" placeholder="e.g., 3-5 business days" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="notes_<?php echo $request['request_id']; ?>"><?php echo $lang['notes']; ?></label>
                                        <textarea id="notes_<?php echo $request['request_id']; ?>" name="notes" rows="4"></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="attachment_<?php echo $request['request_id']; ?>"><?php echo $lang['attachment']; ?> (Optional)</label>
                                        <input type="file" id="attachment_<?php echo $request['request_id']; ?>" name="attachment">
                                    </div>
                                    <button type="submit" name="submit_quote_response" class="btn-primary"><?php echo $lang['submit_quote']; ?></button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p><?php echo $lang['no_quotes_found']; ?></p>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($search_query); ?>&status=<?php echo htmlspecialchars($filter_status); ?>" class="<?php echo ($i == $page) ? 'current-page' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-cols">
                <div class="footer-col">
                    <h3>PrintHub Egypt</h3>
                    <p>Egypt's Leading Printing Marketplace</p>
                    <p>Connecting customers with quality printing vendors across Egypt.</p>
                </div>
                <div class="footer-col">
                    <h3><?php echo $lang['quick_links']; ?></h3>
                    <ul>
                        <li><a href="../public/services.php"><?php echo $lang['services']; ?></a></li>
                        <li><a href="#"><?php echo $lang['vendors']; ?></a></li>
                        <li><a href="../public/about.php"><?php echo $lang['about_us']; ?></a></li>
                        <li><a href="../public/contact.php"><?php echo $lang['contact']; ?></a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3><?php echo $lang['for_vendors']; ?></h3>
                    <ul>
                        <li><a href="../public/join_vendor.php"><?php echo $lang['join_as_vendor']; ?></a></li>
                        <li><a href="../public/vendor_dashboard.php"><?php echo $lang['vendor_dashboard']; ?></a></li>
                        <li><a href="../public/help_center.php"><?php echo $lang['help_center']; ?></a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3><?php echo $lang['contact_info']; ?></h3>
                    <p><i class="fas fa-envelope"></i> info@printhub-egypt.com</p>
                    <p><i class="fas fa-phone"></i> +20 123 456 7890</p>
                    <p><i class="fas fa-map-marker-alt"></i> Cairo, Egypt</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> PrintHub Egypt. <?php echo $lang['all_rights_reserved']; ?>.</p>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Example for AJAX -->
    <script>
        // Language switching via GET parameter
        document.querySelectorAll('.language-switcher a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const lang = this.getAttribute('href').split('=')[1];
                const currentUrl = new URL(window.location.href);
                currentUrl.searchParams.set('lang', lang);
                window.location.href = currentUrl.toString();
            });
        });

        // Basic AJAX form submission example
        // This would need more robust error handling and UI updates
        document.querySelectorAll('.ajax-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                formData.append('submit_quote_response', '1'); // Indicate this is a submission

                fetch(this.action, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text()) // Or response.json() if your PHP returns JSON
                .then(data => {
                    // Handle success or error response
                    // For now, just reload the page to see changes
                    alert('Quote submitted! Page will reload.');
                    location.reload();
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred during submission.');
                });
            });
        });
    </script>
</body>
</html>