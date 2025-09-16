<?php
require_once 'config.php';

$lang = $current_lang;
$page_title = __("quote_comparison_title");
$dir = ($lang == 'ar') ? 'rtl' : 'ltr';

// Initialize variables for filtering and pagination
$search_query = isset($_GET['search']) ? validate_input($_GET['search']) : '';
$filter_vendor = isset($_GET['vendor']) ? validate_input($_GET['vendor']) : '';
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$quotes_per_page = 3; // Number of quotes to display per page

// Fetch quotes from database (placeholder for now)
function fetch_quotes_from_db($search_query, $filter_vendor, $offset, $limit) {
    // In a real application, this would query the database
    // using PDO and prepared statements, applying search, filter, and pagination.
    // For now, we'll use dummy data and simulate filtering/pagination.
    global $lang;

    $all_quotes = [
        [
            'id' => 1,
            'vendor_name' => ($lang == 'ar') ? 'البائع أ' : 'Vendor A',
            'price' => '150.00',
            'description' => ($lang == 'ar') ? 'تفاصيل العرض من البائع أ.' : 'Details of the quote from Vendor A.',
            'features' => [
                __('high_print_quality'),
                __('fast_delivery'),
                __('excellent_customer_support'),
            ],
        ],
        [
            'id' => 2,
            'vendor_name' => ($lang == 'ar') ? 'البائع ب' : 'Vendor B',
            'price' => '130.00',
            'description' => ($lang == 'ar') ? 'تفاصيل العرض من البائع ب.' : 'Details of the quote from Vendor B.',
            'features' => [
                __('good_print_quality'),
                __('standard_delivery'),
                __('technical_support'),
            ],
        ],
        [
            'id' => 3,
            'vendor_name' => ($lang == 'ar') ? 'البائع ج' : 'Vendor C',
            'price' => '160.00',
            'description' => ($lang == 'ar') ? 'تفاصيل العرض من البائع ج.' : 'Details of the quote from Vendor C.',
            'features' => [
                __('excellent_print_quality'),
                __('very_fast_delivery'),
                __('satisfaction_guarantee'),
            ],
        ],
        [
            'id' => 4,
            'vendor_name' => ($lang == 'ar') ? 'البائع د' : 'Vendor D',
            'price' => '145.00',
            'description' => ($lang == 'ar') ? 'تفاصيل العرض من البائع د.' : 'Details of the quote from Vendor D.',
            'features' => [
                __('high_print_quality'),
                __('standard_delivery'),
                __('satisfaction_guarantee'),
            ],
        ],
        [
            'id' => 5,
            'vendor_name' => ($lang == 'ar') ? 'البائع هـ' : 'Vendor E',
            'price' => '120.00',
            'description' => ($lang == 'ar') ? 'تفاصيل العرض من البائع هـ.' : 'Details of the quote from Vendor E.',
            'features' => [
                __('good_print_quality'),
                __('fast_delivery'),
                __('technical_support'),
            ],
        ],
    ];

    $filtered_quotes = array_filter($all_quotes, function($quote) use ($search_query, $filter_vendor) {
        $match_search = empty($search_query) ||
                        stripos($quote['vendor_name'], $search_query) !== false ||
                        stripos($quote['description'], $search_query) !== false;

        $match_vendor = empty($filter_vendor) || $quote['vendor_name'] == $filter_vendor;

        return $match_search && $match_vendor;
    });

    // Simulate pagination
    $total_quotes = count($filtered_quotes);
    $paginated_quotes = array_slice($filtered_quotes, $offset, $limit);

    return ['quotes' => $paginated_quotes, 'total' => $total_quotes];
}

$offset = ($current_page - 1) * $quotes_per_page;
$result = fetch_quotes_from_db($search_query, $filter_vendor, $offset, $quotes_per_page);
$quotes = $result['quotes'];
$total_quotes = $result['total'];
$total_pages = ceil($total_quotes / $quotes_per_page);

// Handle AJAX requests
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    header('Content-Type: application/json');
    ob_start(); // Start output buffering
    foreach ($quotes as $quote) {
        include 'quote_card_template.php'; // Include a template for a single quote card
    }
    $html = ob_get_clean(); // Get buffered output and clean buffer
    echo json_encode(['html' => $html, 'total_pages' => $total_pages, 'current_page' => $current_page]);
    exit;
}

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - <?php echo $page_title; ?></title>
    <link rel="icon" type="image/x-icon" href="../assets/images/favicon.ico">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <!-- Additional CSS for Quote Comparison Page -->
    <style>
        .quote-comparison-section {
            padding: var(--spacing-2xl) 0;
            background: var(--light);
        }
        .quote-comparison-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: var(--spacing-xl);
        }
        .quote-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            padding: var(--spacing-xl);
            transition: all var(--transition-base);
        }
        .quote-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }
        .quote-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-lg);
            padding-bottom: var(--spacing-md);
            border-bottom: 1px solid var(--light);
        }
        .quote-card-header h3 {
            margin: 0;
            color: var(--primary);
        }
        .quote-card-price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--secondary);
        }
        .quote-card-features ul {
            list-style: none;
            padding: 0;
            margin-bottom: var(--spacing-lg);
        }
        .quote-card-features li {
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
            margin-bottom: var(--spacing-sm);
            color: var(--dark);
        }
        .quote-card-features li i {
            color: var(--secondary);
        }
        .quote-card-actions {
            text-align: center;
            margin-top: var(--spacing-xl);
        }
        .filter-section {
            background: var(--white);
            padding: var(--spacing-xl);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            margin-bottom: var(--spacing-2xl);
        }
        .filter-section .form-group {
            margin-bottom: var(--spacing-md);
        }
        .filter-section .btn {
            width: 100%;
        }
        .pagination-container {
            display: flex;
            justify-content: center;
            margin-top: var(--spacing-2xl);
        }
        /* RTL adjustments for quote comparison */
        body.ar .quote-card-header {
            flex-direction: row-reverse;
        }
        body.ar .quote-card-features li {
            flex-direction: row-reverse;
            text-align: right;
        }
        body.ar .quote-card-features li i {
            margin-left: var(--spacing-sm);
            margin-right: 0;
        }
        body.ar .filter-section .form-label {
            text-align: right;
        }
    </style>
</head>
<body class="<?php echo $dir; ?>">
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <a href="index.php">
                    <img src="../assets/images/logo.png" alt="PrintHub Egypt Logo">
                    <?php echo __("printhub_egypt"); ?>
                </a>
            </div>
            <nav class="nav">
                <ul>
                    <li><a href="index.php"><?php echo __("home"); ?></a></li>
                    <li><a href="services.php"><?php echo __("services"); ?></a></li>
                    <li><a href="vendors.php"><?php echo __("vendors"); ?></a></li>
                    <li><a href="about.php"><?php echo __("about"); ?></a></li>
                    <li><a href="contact.php"><?php echo __("contact"); ?></a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <div class="language-switcher">
                    <span onclick="switchLanguage('en')" class="<?php echo ($lang == 'en') ? 'active' : ''; ?>">EN</span>
                    <span onclick="switchLanguage('ar')" class="<?php echo ($lang == 'ar') ? 'active' : ''; ?>">عربي</span>
                </div>
                <a href="login.php" class="btn btn-secondary"><?php echo __("login"); ?></a>
                <a href="register.php" class="btn btn-primary"><?php echo __("register"); ?></a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <section class="quote-comparison-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title"><?php echo __("quote_comparison_title"); ?></h2>
                    <p class="section-subtitle"><?php echo __("quote_comparison_subtitle"); ?></p>
                </div>

                <div class="filter-section">
                    <form id="filterForm" method="GET">
                        <div class="form-group">
                            <label for="search" class="form-label"><?php echo ($lang == 'ar') ? 'بحث' : 'Search'; ?>:</label>
                            <input type="text" id="search" name="search" class="form-control" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="<?php echo ($lang == 'ar') ? 'ابحث عن عروض الأسعار...' : 'Search quotes...'; ?>">
                        </div>
                        <div class="form-group">
                            <label for="vendor" class="form-label"><?php echo ($lang == 'ar') ? 'البائع' : 'Vendor'; ?>:</label>
                            <select id="vendor" name="vendor" class="form-control">
                                <option value=""><?php echo ($lang == 'ar') ? 'جميع البائعين' : 'All Vendors'; ?></option>
                                <option value="Vendor A" <?php echo ($filter_vendor == 'Vendor A') ? 'selected' : ''; ?>><?php echo ($lang == 'ar') ? 'البائع أ' : 'Vendor A'; ?></option>
                                <option value="Vendor B" <?php echo ($filter_vendor == 'Vendor B') ? 'selected' : ''; ?>><?php echo ($lang == 'ar') ? 'البائع ب' : 'Vendor B'; ?></option>
                                <option value="Vendor C" <?php echo ($filter_vendor == 'Vendor C') ? 'selected' : ''; ?>><?php echo ($lang == 'ar') ? 'البائع ج' : 'Vendor C'; ?></option>
                                <option value="Vendor D" <?php echo ($filter_vendor == 'Vendor D') ? 'selected' : ''; ?>><?php echo ($lang == 'ar') ? 'البائع د' : 'Vendor D'; ?></option>
                                <option value="Vendor E" <?php echo ($filter_vendor == 'Vendor E') ? 'selected' : ''; ?>><?php echo ($lang == 'ar') ? 'البائع هـ' : 'Vendor E'; ?></option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary"><?php echo ($lang == 'ar') ? 'تطبيق الفلاتر' : 'Apply Filters'; ?></button>
                    </form>
                </div>

                <div id="quotes-container" class="quote-comparison-grid">
                    <?php if (!empty($quotes)): ?>
                        <?php foreach ($quotes as $quote): ?>
                            <div class="quote-card">
                                <div class="quote-card-header">
                                    <h3><?php echo $quote['vendor_name']; ?></h3>
                                    <span class="quote-card-price">$<?php echo $quote['price']; ?></span>
                                </div>
                                <p><?php echo $quote['description']; ?></p>
                                <div class="quote-card-features">
                                    <ul>
                                        <?php foreach ($quote['features'] as $feature): ?>
                                            <li><i class="fas fa-check-circle"></i> <?php echo $feature; ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <div class="quote-card-actions">
                                    <a href="#" class="btn btn-primary"><?php echo __("choose_this_quote"); ?></a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p><?php echo ($lang == 'ar') ? 'لا توجد عروض أسعار مطابقة لمعايير البحث.' : 'No quotes matching your search criteria.'; ?></p>
                    <?php endif; ?>
                </div>

                <div id="pagination-container" class="pagination-container">
                    <div class="pagination">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="#" class="pagination-item <?php echo ($i == $current_page) ? 'active' : ''; ?>" data-page="<?php echo $i; ?>"><?php echo $i; ?></a>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><?php echo __("printhub_egypt"); ?></h3>
                    <p><?php echo __("egypts_leading_marketplace"); ?></p>
                    <p><?php echo __("connecting_customers"); ?></p>
                </div>
                <div class="footer-section">
                    <h3><?php echo __("quick_links"); ?></h3>
                    <a href="services.php"><?php echo __("services"); ?></a>
                    <a href="vendors.php"><?php echo __("vendors"); ?></a>
                    <a href="about.php"><?php echo __("about_us"); ?></a>
                    <a href="contact.php"><?php echo __("contact"); ?></a>
                </div>
                <div class="footer-section">
                    <h3><?php echo __("for_vendors"); ?></h3>
                    <a href="register.php"><?php echo __("join_as_vendor"); ?></a>
                    <a href="../vendor/dashboard.php"><?php echo __("vendor_dashboard"); ?></a>
                    <a href="help.php"><?php echo __("help_center"); ?></a>
                </div>
                <div class="footer-section">
                    <h3><?php echo __("contact_info"); ?></h3>
                    <p><i class="fas fa-envelope"></i> info@printhub-egypt.com</p>
                    <p><i class="fas fa-phone"></i> +20 123 456 7890</p>
                    <p><i class="fas fa-map-marker-alt"></i> Cairo, Egypt</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2024 <?php echo __("printhub_egypt"); ?>. <?php echo __("all_rights_reserved"); ?></p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        function switchLanguage(lang) {
            document.cookie = `language=${lang}; path=/; max-age=31536000`;
            location.reload();
        }

        document.getElementById('filterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            fetchQuotes(1); // Fetch quotes for the first page on filter/search submit
        });

        document.getElementById('pagination-container').addEventListener('click', function(e) {
            if (e.target.classList.contains('pagination-item')) {
                e.preventDefault();
                const page = e.target.dataset.page;
                fetchQuotes(page);
            }
        });

        function fetchQuotes(page) {
            const searchQuery = document.getElementById('search').value;
            const filterVendor = document.getElementById('vendor').value;
            const currentLang = document.documentElement.lang; // Get current language from html tag

            const params = new URLSearchParams({
                search: searchQuery,
                vendor: filterVendor,
                page: page,
                lang: currentLang // Pass current language to PHP for translations
            });

            fetch(`quote-comparison.php?${params.toString()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest' // Identify as AJAX request
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('quotes-container').innerHTML = data.html;
                updatePagination(data.total_pages, data.current_page);
            })
            .catch(error => console.error('Error fetching quotes:', error));
        }

        function updatePagination(totalPages, currentPage) {
            const paginationContainer = document.querySelector('#pagination-container .pagination');
            paginationContainer.innerHTML = ''; // Clear existing pagination

            for (let i = 1; i <= totalPages; i++) {
                const pageItem = document.createElement('a');
                pageItem.href = '#';
                pageItem.classList.add('pagination-item');
                if (i === currentPage) {
                    pageItem.classList.add('active');
                }
                pageItem.dataset.page = i;
                pageItem.textContent = i;
                paginationContainer.appendChild(pageItem);
            }
        }

        // Initial fetch on page load
        document.addEventListener('DOMContentLoaded', function() {
            // The initial quotes are already rendered by PHP, so no need to call fetchQuotes here
            // unless we want to ensure AJAX is working immediately.
            // For now, we'll rely on PHP for initial render.
        });
    </script>
</body>
</html>