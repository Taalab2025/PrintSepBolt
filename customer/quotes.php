<?php
// Start session and include necessary files
session_start();
// Assuming a config.php exists in ../includes/ for database and other configurations
require_once __DIR__ . "/../includes/config.php";
// Assuming a functions.php exists for common functions like language switching, authentication checks
require_once __DIR__ . "/../includes/functions.php";

// Basic authentication check (example - adapt to actual system)
if (!is_logged_in()) {
    header("Location: " . BASE_URL . "login.php"); // Redirect to login page if not authenticated
    exit();
}

// Determine current language and set direction
$lang = get_current_language(); // Function to get current language (e.g., 'en' or 'ar')
$direction = ($lang === 'ar') ? 'rtl' : 'ltr';
$lang_class = ($lang === 'ar') ? 'ar' : 'en';

// Page title and metadata
$page_title = ($lang === 'ar') ? 'عروض الأسعار الخاصة بي' : 'My Quotes';

// --- Database Connection ---
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    error_log("Database connection error: " . $e->getMessage());
    die("Connection failed: Please try again later.");
}

// --- Handle AJAX requests for quote details or comparison ---
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    header('Content-Type: application/json');
    $response = ['success' => false, 'message' => 'Invalid request.'];

    if (isset($_GET['action'])) {
        switch ($_GET['action']) {
            case 'get_quote_details':
                if (isset($_GET['quote_id'])) {
                    $quote_id = (int)$_GET['quote_id'];
                    $customer_id = get_current_user_id();
                    try {
                        $stmt = $pdo->prepare("SELECT * FROM quotes WHERE quote_id = :quote_id AND customer_id = :customer_id");
                        $stmt->execute(['quote_id' => $quote_id, 'customer_id' => $customer_id]);
                        $quote_details = $stmt->fetch();

                        if ($quote_details) {
                            $stmt_items = $pdo->prepare("SELECT qi.*, p.product_name FROM quote_items qi JOIN products p ON qi.product_id = p.product_id WHERE qi.quote_id = :quote_id");
                            $stmt_items->execute(['quote_id' => $quote_id]);
                            $quote_details['items'] = $stmt_items->fetchAll();
                            $response = ['success' => true, 'quote' => $quote_details];
                        } else {
                            $response = ['success' => false, 'message' => 'Quote not found or unauthorized.'];
                        }
                    } catch (PDOException $e) {
                        error_log("AJAX Error fetching quote details: " . $e->getMessage());
                        $response = ['success' => false, 'message' => 'Error fetching quote details.'];
                    }
                }
                break;

            case 'compare_quotes':
                if (isset($_GET['quote_ids']) && is_array($_GET['quote_ids']) && count($_GET['quote_ids']) === 2) {
                    $quote_ids = array_map('intval', $_GET['quote_ids']);
                    $customer_id = get_current_user_id();
                    $comparison_quotes = [];

                    try {
                        foreach ($quote_ids as $q_id) {
                            $stmt = $pdo->prepare("SELECT * FROM quotes WHERE quote_id = :quote_id AND customer_id = :customer_id");
                            $stmt->execute(['quote_id' => $q_id, 'customer_id' => $customer_id]);
                            $quote = $stmt->fetch();
                            if ($quote) {
                                $comparison_quotes[] = $quote;
                            } else {
                                $response = ['success' => false, 'message' => 'One or more quotes not found or unauthorized.'];
                                echo json_encode($response);
                                exit();
                            }
                        }
                        $response = ['success' => true, 'quotes' => $comparison_quotes];
                    } catch (PDOException $e) {
                        error_log("AJAX Error comparing quotes: " . $e->getMessage());
                        $response = ['success' => false, 'message' => 'Error comparing quotes.'];
                    }
                }
                break;
        }
    }
    echo json_encode($response);
    exit();
}

// --- Fetch Quotes Data (with search and filter) ---
$customer_id = get_current_user_id();
$quotes = [];
$quotes_per_page = 10;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $quotes_per_page;

$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_status = isset($_GET['status']) ? trim($_GET['status']) : '';

$sql_where = "WHERE customer_id = :customer_id";
$params = [':customer_id' => $customer_id];

if (!empty($search_query)) {
    $sql_where .= " AND (quote_id LIKE :search_query OR status LIKE :search_query)"; // Example search fields
    $params[':search_query'] = '%' . $search_query . '%';
}

if (!empty($filter_status) && $filter_status !== 'all') {
    $sql_where .= " AND status = :filter_status";
    $params[':filter_status'] = $filter_status;
}

if ($customer_id) {
    try {
        // Get total number of quotes for pagination
        $stmt_count = $pdo->prepare("SELECT COUNT(*) FROM quotes " . $sql_where);
        $stmt_count->execute($params);
        $total_quotes = $stmt_count->fetchColumn();
        $total_pages = ceil($total_quotes / $quotes_per_page);

        // Fetch quotes for the current page
        $sql = "SELECT * FROM quotes " . $sql_where . " ORDER BY quote_date DESC LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':customer_id', $customer_id, PDO::PARAM_INT);
        if (!empty($search_query)) {
            $stmt->bindValue(':search_query', '%' . $search_query . '%', PDO::PARAM_STR);
        }
        if (!empty($filter_status) && $filter_status !== 'all') {
            $stmt->bindValue(':filter_status', $filter_status, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $quotes_per_page, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $quotes = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching quotes: " . $e->getMessage());
        $quotes = [];
        $total_pages = 1;
    }
}

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css"> <!-- Consistent CSS path -->
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Additional styles for quotes page */
        .quote-detail-modal .modal-content {
            max-width: 800px;
        }
        .quote-detail-modal table {
            width: 100%;
            margin-top: var(--spacing-md);
        }
        .quote-detail-modal table th, .quote-detail-modal table td {
            padding: var(--spacing-sm);
            border: 1px solid var(--light);
            text-align: left;
        }
        .comparison-table {
            width: 100%;
            border-collapse: collapse;
        }
        .comparison-table th, .comparison-table td {
            padding: var(--spacing-md);
            border: 1px solid var(--light);
            text-align: left;
        }
        .comparison-table th {
            background: var(--primary);
            color: var(--white);
        }
        .comparison-table tbody tr:nth-of-type(odd) {
            background-color: rgba(0,0,0,0.03);
        }
        .comparison-table .highlight-best {
            background-color: var(--secondary);
            color: var(--white);
            font-weight: bold;
        }
        .filter-bar {
            display: flex;
            gap: var(--spacing-md);
            margin-bottom: var(--spacing-lg);
            flex-wrap: wrap;
            align-items: center;
        }
        .filter-bar .form-control {
            flex-grow: 1;
            min-width: 150px;
        }
        .filter-bar button {
            flex-shrink: 0;
        }
    </style>
</head>
<body class="<?php echo $lang_class; ?>">

    <!-- Header Section -->
    <header class="header">
        <div class="container">
            <a href="<?php echo BASE_URL; ?>index.php" class="logo">PrintHub Egypt</a>
            <nav class="main-nav">
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>index.php" class="<?php echo (basename($_SERVER['PHP_SELF']) === 'index.php') ? 'active' : ''; ?>"><?php echo ($lang === 'ar') ? 'الرئيسية' : 'Home'; ?></a></li>
                    <li><a href="<?php echo BASE_URL; ?>services.php"><?php echo ($lang === 'ar') ? 'الخدمات' : 'Services'; ?></a></li>
                    <li><a href="<?php echo BASE_URL; ?>vendors.php"><?php echo ($lang === 'ar') ? 'الموردين' : 'Vendors'; ?></a></li>
                    <li><a href="<?php echo BASE_URL; ?>about.php"><?php echo ($lang === 'ar') ? 'عنا' : 'About'; ?></a></li>
                    <li><a href="<?php echo BASE_URL; ?>contact.php"><?php echo ($lang === 'ar') ? 'اتصل بنا' : 'Contact'; ?></a></li>
                    <li><a href="<?php echo BASE_URL; ?>customer/quotes.php" class="active"><?php echo ($lang === 'ar') ? 'عروض الأسعار' : 'Quotes'; ?></a></li>
                </ul>
            </nav>
            <div class="nav-actions">
                <div class="lang-switcher">
                    <button class="lang-switcher-toggle"><?php echo strtoupper($lang); ?></button>
                    <div class="lang-switcher-menu">
                        <span class="lang-switcher-item" data-lang="en">EN</span>
                        <span class="lang-switcher-item" data-lang="ar">عربي</span>
                    </div>
                </div>
                <?php if (!is_logged_in()): ?>
                    <a href="<?php echo BASE_URL; ?>login.php" class="btn btn-primary"><?php echo ($lang === 'ar') ? 'تسجيل الدخول' : 'Login'; ?></a>
                    <a href="<?php echo BASE_URL; ?>register.php" class="btn btn-secondary"><?php echo ($lang === 'ar') ? 'التسجيل' : 'Register'; ?></a>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>customer/dashboard.php" class="btn btn-primary"><?php echo ($lang === 'ar') ? 'لوحة التحكم' : 'Dashboard'; ?></a>
                    <a href="<?php echo BASE_URL; ?>logout.php" class="btn btn-outline"><?php echo ($lang === 'ar') ? 'تسجيل الخروج' : 'Logout'; ?></a>
                <?php endif; ?>
                <button class="mobile-nav-toggle"><i class="fas fa-bars"></i></button>
            </div>
        </div>
        <div class="mobile-nav-menu">
            <ul>
                <li><a href="<?php echo BASE_URL; ?>index.php"><?php echo ($lang === 'ar') ? 'الرئيسية' : 'Home'; ?></a></li>
                <li><a href="<?php echo BASE_URL; ?>services.php"><?php echo ($lang === 'ar') ? 'الخدمات' : 'Services'; ?></a></li>
                <li><a href="<?php echo BASE_URL; ?>vendors.php"><?php echo ($lang === 'ar') ? 'الموردين' : 'Vendors'; ?></a></li>
                <li><a href="<?php echo BASE_URL; ?>about.php"><?php echo ($lang === 'ar') ? 'عنا' : 'About'; ?></a></li>
                <li><a href="<?php echo BASE_URL; ?>contact.php"><?php echo ($lang === 'ar') ? 'اتصل بنا' : 'Contact'; ?></a></li>
                <li><a href="<?php echo BASE_URL; ?>customer/quotes.php" class="active"><?php echo ($lang === 'ar') ? 'عروض الأسعار' : 'Quotes'; ?></a></li>
            </ul>
        </div>
    </header>

    <!-- Main Content Section -->
    <main class="main-content py-xl">
        <div class="container">
            <h1 class="text-center mb-lg"><?php echo ($lang === 'ar') ? 'عروض الأسعار الخاصة بك' : 'Your Quotes'; ?></h1>

            <div class="tabs">
                <div class="tab-item active" data-tab="quote-history"><?php echo ($lang === 'ar') ? 'سجل عروض الأسعار' : 'Quote History'; ?></div>
                <div class="tab-item" data-tab="quote-comparison"><?php echo ($lang === 'ar') ? 'مقارنة عروض الأسعار' : 'Quote Comparison'; ?></div>
            </div>

            <div id="quote-history" class="tab-content">
                <div class="filter-bar">
                    <input type="text" id="search-input" class="form-control" placeholder="<?php echo ($lang === 'ar') ? 'البحث برقم العرض أو الحالة...' : 'Search by Quote ID or Status...'; ?>" value="<?php echo htmlspecialchars($search_query); ?>">
                    <select id="status-filter" class="form-control">
                        <option value="all" <?php echo ($filter_status === 'all') ? 'selected' : ''; ?>><?php echo ($lang === 'ar') ? 'جميع الحالات' : 'All Statuses'; ?></option>
                        <option value="pending" <?php echo ($filter_status === 'pending') ? 'selected' : ''; ?>><?php echo ($lang === 'ar') ? 'قيد الانتظار' : 'Pending'; ?></option>
                        <option value="approved" <?php echo ($filter_status === 'approved') ? 'selected' : ''; ?>><?php echo ($lang === 'ar') ? 'تمت الموافقة' : 'Approved'; ?></option>
                        <option value="rejected" <?php echo ($filter_status === 'rejected') ? 'selected' : ''; ?>><?php echo ($lang === 'ar') ? 'مرفوض' : 'Rejected'; ?></option>
                        <option value="completed" <?php echo ($filter_status === 'completed') ? 'selected' : ''; ?>><?php echo ($lang === 'ar') ? 'مكتمل' : 'Completed'; ?></option>
                    </select>
                    <button id="apply-filters" class="btn btn-primary"><?php echo ($lang === 'ar') ? 'تطبيق الفلاتر' : 'Apply Filters'; ?></button>
                </div>

                <?php if (empty($quotes)): ?>
                    <div class="alert alert-info text-center">
                        <?php echo ($lang === 'ar') ? 'لا توجد عروض أسعار متاحة حاليًا.' : 'No quotes available yet.'; ?>
                        <a href="<?php echo BASE_URL; ?>request_quote.php" class="btn btn-primary btn-sm ml-md"><?php echo ($lang === 'ar') ? 'طلب عرض سعر جديد' : 'Request New Quote'; ?></a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th><?php echo ($lang === 'ar') ? 'رقم العرض' : 'Quote ID'; ?></th>
                                    <th><?php echo ($lang === 'ar') ? 'التاريخ' : 'Date'; ?></th>
                                    <th><?php echo ($lang === 'ar') ? 'الحالة' : 'Status'; ?></th>
                                    <th><?php echo ($lang === 'ar') ? 'المبلغ الإجمالي' : 'Total Amount'; ?></th>
                                    <th><?php echo ($lang === 'ar') ? 'الإجراءات' : 'Actions'; ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($quotes as $quote): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($quote['quote_id']); ?></td>
                                        <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($quote['quote_date']))); ?></td>
                                        <td><span class="badge badge-<?php echo get_status_badge_class($quote['status']); ?>"><?php echo htmlspecialchars(get_localized_status($quote['status'], $lang)); ?></span></td>
                                        <td><?php echo htmlspecialchars(number_format($quote['total_amount'], 2)); ?> EGP</td>
                                        <td>
                                            <button class="btn btn-sm btn-info view-quote" data-id="<?php echo $quote['quote_id']; ?>"><?php echo ($lang === 'ar') ? 'عرض' : 'View'; ?></button>
                                            <button class="btn btn-sm btn-secondary compare-quote" data-id="<?php echo $quote['quote_id']; ?>"><?php echo ($lang === 'ar') ? 'مقارنة' : 'Compare'; ?></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination -->
                    <div class="pagination">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search_query); ?>&status=<?php echo urlencode($filter_status); ?>" class="pagination-item <?php echo ($i === $current_page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div id="quote-comparison" class="tab-content hidden">
                <h2 class="mb-md"><?php echo ($lang === 'ar') ? 'مقارنة عروض الأسعار' : 'Compare Quotes'; ?></h2>
                <p><?php echo ($lang === 'ar') ? 'حدد عرضين أسعار من السجل أعلاه للمقارنة بينهما.' : 'Select two quotes from the history above to compare them.'; ?></p>
                <div id="comparison-results" class="grid grid-cols-2 md:grid-cols-1 gap-lg">
                    <!-- Comparison results will be loaded here via AJAX -->
                </div>
            </div>

        </div>
    </main>

    <!-- Quote Detail Modal -->
    <div id="quoteDetailModal" class="modal">
        <div class="modal-content quote-detail-modal">
            <button class="modal-close"><i class="fas fa-times"></i></button>
            <h3 class="mb-md"><?php echo ($lang === 'ar') ? 'تفاصيل عرض السعر' : 'Quote Details'; ?></h3>
            <div id="modal-quote-details-content">
                <!-- Details will be loaded here via AJAX -->
            </div>
        </div>
    </div>

    <!-- Footer Section -->
    <footer class="footer">
        <div class="container">
            <div class="footer-col">
                <h4><?php echo ($lang === 'ar') ? 'عن PrintHub' : 'About PrintHub'; ?></h4>
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>about.php"><?php echo ($lang === 'ar') ? 'عنا' : 'About Us'; ?></a></li>
                    <li><a href="<?php echo BASE_URL; ?>contact.php"><?php echo ($lang === 'ar') ? 'اتصل بنا' : 'Contact Us'; ?></a></li>
                    <li><a href="#"><?php echo ($lang === 'ar') ? 'سياسة الخصوصية' : 'Privacy Policy'; ?></a></li>
                    <li><a href="#"><?php echo ($lang === 'ar') ? 'الشروط والأحكام' : 'Terms & Conditions'; ?></a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4><?php echo ($lang === 'ar') ? 'خدماتنا' : 'Our Services'; ?></h4>
                <ul>
                    <li><a href="#"><?php echo ($lang === 'ar') ? 'طباعة الكروت الشخصية' : 'Business Cards'; ?></a></li>
                    <li><a href="#"><?php echo ($lang === 'ar') ? 'طباعة البروشورات' : 'Brochures'; ?></a></li>
                    <li><a href="#"><?php echo ($lang === 'ar') ? 'طباعة اللافتات' : 'Banners'; ?></a></li>
                    <li><a href="#"><?php echo ($lang === 'ar') ? 'طباعة التعبئة والتغليف' : 'Packaging'; ?></a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4><?php echo ($lang === 'ar') ? 'للموردين' : 'For Vendors'; ?></h4>
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>vendor_register.php"><?php echo ($lang === 'ar') ? 'التسجيل كمورد' : 'Register as Vendor'; ?></a></li>
                    <li><a href="<?php echo BASE_URL; ?>vendor_login.php"><?php echo ($lang === 'ar') ? 'لوحة تحكم الموردين' : 'Vendor Dashboard'; ?></a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4><?php echo ($lang === 'ar') ? 'تابعنا' : 'Follow Us'; ?></h4>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?php echo date('Y'); ?> PrintHub Egypt. <?php echo ($lang === 'ar') ? 'جميع الحقوق محفوظة.' : 'All rights reserved.'; ?>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab switching logic
            const tabs = document.querySelectorAll('.tab-item');
            const tabContents = document.querySelectorAll('.tab-content');

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    tabs.forEach(item => item.classList.remove('active'));
                    tabContents.forEach(content => content.classList.add('hidden'));

                    this.classList.add('active');
                    document.getElementById(this.dataset.tab).classList.remove('hidden');
                });
            });

            // Language switcher logic
            const langSwitcherToggle = document.querySelector('.lang-switcher-toggle');
            const langSwitcherMenu = document.querySelector('.lang-switcher-menu');
            const langSwitcherItems = document.querySelectorAll('.lang-switcher-item');

            langSwitcherToggle.addEventListener('click', function() {
                langSwitcherMenu.classList.toggle('open');
            });

            langSwitcherItems.forEach(item => {
                item.addEventListener('click', function() {
                    const newLang = this.dataset.lang;
                    window.location.href = window.location.pathname + '?lang=' + newLang;
                });
            });

            // Mobile navigation toggle
            const mobileNavToggle = document.querySelector('.mobile-nav-toggle');
            const mobileNavMenu = document.querySelector('.mobile-nav-menu');

            mobileNavToggle.addEventListener('click', function() {
                mobileNavMenu.classList.toggle('open');
            });

            // Quote Detail Modal Logic
            const quoteDetailModal = document.getElementById('quoteDetailModal');
            const modalCloseButton = quoteDetailModal.querySelector('.modal-close');
            const modalQuoteDetailsContent = document.getElementById('modal-quote-details-content');

            document.querySelectorAll('.view-quote').forEach(button => {
                button.addEventListener('click', function() {
                    const quoteId = this.dataset.id;
                    fetch(`?action=get_quote_details&quote_id=${quoteId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                let detailsHtml = `
                                    <p><strong><?php echo ($lang === 'ar') ? 'رقم العرض:' : 'Quote ID:'; ?></strong> ${data.quote.quote_id}</p>
                                    <p><strong><?php echo ($lang === 'ar') ? 'التاريخ:' : 'Date:'; ?></strong> ${new Date(data.quote.quote_date).toLocaleDateString()}</p>
                                    <p><strong><?php echo ($lang === 'ar') ? 'الحالة:' : 'Status:'; ?></strong> <span class="badge badge-${get_status_badge_class(data.quote.status)}">${get_localized_status(data.quote.status, '<?php echo $lang; ?>')}</span></p>
                                    <p><strong><?php echo ($lang === 'ar') ? 'المبلغ الإجمالي:' : 'Total Amount:'; ?></strong> ${parseFloat(data.quote.total_amount).toFixed(2)} EGP</p>
                                `;
                                if (data.quote.items && data.quote.items.length > 0) {
                                    detailsHtml += `
                                        <h4><?php echo ($lang === 'ar') ? 'العناصر المطلوبة:' : 'Quoted Items:'; ?></h4>
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th><?php echo ($lang === 'ar') ? 'المنتج' : 'Product'; ?></th>
                                                    <th><?php echo ($lang === 'ar') ? 'الكمية' : 'Quantity'; ?></th>
                                                    <th><?php echo ($lang === 'ar') ? 'السعر' : 'Price'; ?></th>
                                                    <th><?php echo ($lang === 'ar') ? 'المواصفات' : 'Specifications'; ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                    `;
                                    data.quote.items.forEach(item => {
                                        detailsHtml += `
                                            <tr>
                                                <td>${item.product_name}</td>
                                                <td>${item.quantity}</td>
                                                <td>${parseFloat(item.price).toFixed(2)} EGP</td>
                                                <td>${item.specifications || '-'}</td>
                                            </tr>
                                        `;
                                    });
                                    detailsHtml += `
                                            </tbody>
                                        </table>
                                    `;
                                }
                                modalQuoteDetailsContent.innerHTML = detailsHtml;
                                quoteDetailModal.classList.add('open');
                            } else {
                                alert(data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('<?php echo ($lang === 'ar') ? 'حدث خطأ أثناء جلب التفاصيل.' : 'An error occurred while fetching details.'; ?>');
                        });
                });
            });

            modalCloseButton.addEventListener('click', function() {
                quoteDetailModal.classList.remove('open');
            });

            window.addEventListener('click', function(event) {
                if (event.target === quoteDetailModal) {
                    quoteDetailModal.classList.remove('open');
                }
            });

            // Quote Comparison Logic
            let selectedQuotesForComparison = [];
            document.querySelectorAll('.compare-quote').forEach(button => {
                button.addEventListener('click', function() {
                    const quoteId = this.dataset.id;
                    const index = selectedQuotesForComparison.indexOf(quoteId);

                    if (index > -1) {
                        selectedQuotesForComparison.splice(index, 1); // Remove if already selected
                        this.classList.remove('btn-success');
                        this.classList.add('btn-secondary');
                    } else {
                        if (selectedQuotesForComparison.length < 2) {
                            selectedQuotesForComparison.push(quoteId); // Add if less than 2 selected
                            this.classList.remove('btn-secondary');
                            this.classList.add('btn-success');
                        } else {
                            alert('<?php echo ($lang === 'ar') ? 'يمكنك مقارنة عرضين أسعار فقط في كل مرة.' : 'You can only compare two quotes at a time.'; ?>');
                        }
                    }

                    if (selectedQuotesForComparison.length === 2) {
                        // Automatically switch to comparison tab and load data
                        document.querySelector('.tab-item[data-tab="quote-comparison"]').click();
                        loadQuoteComparison(selectedQuotesForComparison);
                    } else if (selectedQuotesForComparison.length < 2) {
                        document.getElementById('comparison-results').innerHTML = ''; // Clear comparison if less than 2
                    }
                });
            });

            function loadQuoteComparison(quoteIds) {
                fetch(`?action=compare_quotes&quote_ids[]=${quoteIds[0]}&quote_ids[]=${quoteIds[1]}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.quotes.length === 2) {
                        const quote1 = data.quotes[0];
                        const quote2 = data.quotes[1];

                        let comparisonHtml = `
                            <table class="comparison-table">
                                <thead>
                                    <tr>
                                        <th><?php echo ($lang === 'ar') ? 'الميزة' : 'Feature'; ?></th>
                                        <th><?php echo ($lang === 'ar') ? 'عرض سعر #' : 'Quote #'; ?>${quote1.quote_id}</th>
                                        <th><?php echo ($lang === 'ar') ? 'عرض سعر #' : 'Quote #'; ?>${quote2.quote_id}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><?php echo ($lang === 'ar') ? 'المبلغ الإجمالي' : 'Total Amount'; ?></td>
                                        <td class="${parseFloat(quote1.total_amount) < parseFloat(quote2.total_amount) ? 'highlight-best' : ''}">${parseFloat(quote1.total_amount).toFixed(2)} EGP</td>
                                        <td class="${parseFloat(quote2.total_amount) < parseFloat(quote1.total_amount) ? 'highlight-best' : ''}">${parseFloat(quote2.total_amount).toFixed(2)} EGP</td>
                                    </tr>
                                    <tr>
                                        <td><?php echo ($lang === 'ar') ? 'الحالة' : 'Status'; ?></td>
                                        <td><span class="badge badge-${get_status_badge_class(quote1.status)}">${get_localized_status(quote1.status, '<?php echo $lang; ?>')}</span></td>
                                        <td><span class="badge badge-${get_status_badge_class(quote2.status)}">${get_localized_status(quote2.status, '<?php echo $lang; ?>')}</span></td>
                                    </tr>
                                    <!-- Add more comparison points as needed -->
                                </tbody>
                            </table>
                        `;
                        document.getElementById('comparison-results').innerHTML = comparisonHtml;
                    } else {
                        alert(data.message || '<?php echo ($lang === 'ar') ? 'حدث خطأ أثناء جلب عروض الأسعار للمقارنة.' : 'Error fetching quotes for comparison.'; ?>');
                    }
                })
                .catch(error => {
                    console.error('Error during comparison:', error);
                    alert('<?php echo ($lang === 'ar') ? 'حدث خطأ أثناء المقارنة.' : 'An error occurred during comparison.'; ?>');
                });
            }

            // Apply Filters Logic
            document.getElementById('apply-filters').addEventListener('click', function() {
                const searchInput = document.getElementById('search-input').value;
                const statusFilter = document.getElementById('status-filter').value;
                window.location.href = `?search=${encodeURIComponent(searchInput)}&status=${encodeURIComponent(statusFilter)}`;
            });

            // Placeholder functions for client-side use (already defined in PHP, but needed for JS logic)
            function get_status_badge_class(status) {
                switch (status.toLowerCase()) {
                    case 'pending': return 'warning';
                    case 'approved': return 'success';
                    case 'rejected': return 'danger';
                    case 'completed': return 'primary';
                    default: return 'muted';
                }
            }
            function get_localized_status(status, lang) {
                const statuses = {
                    'pending': { 'en': 'Pending', 'ar': 'قيد الانتظار' },
                    'approved': { 'en': 'Approved', 'ar': 'تمت الموافقة' },
                    'rejected': { 'en': 'Rejected', 'ar': 'مرفوض' },
                    'completed': { 'en': 'Completed', 'ar': 'مكتمل' },
                    'new': { 'en': 'New', 'ar': 'جديد' }
                };
                return statuses[status.toLowerCase()] ? statuses[status.toLowerCase()][lang] : status;
            }
        });
    </script>
</body>
</html>
</html>