<?php
// Start session for user authentication and session management
session_start();

// Placeholder for database connection (replace with actual connection details)
// include_once '../config/database.php';
// $database = new Database();
// $db = $database->getConnection();

// Placeholder for CSRF token generation and validation
// if (empty($_SESSION['csrf_token'])) {
//     $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
// }

// Placeholder for language handling
include_once '../config/lang.php'; // Assuming lang.php exists and defines get_language() and load_translations()
$lang = get_language(); // Function to determine language based on session/cookie/browser
$translations = load_translations($lang); // Function to load translations

// Function to get language (placeholder - replace with actual logic)
function get_language() {
    if (isset($_GET['lang'])) {
        $_SESSION['lang'] = $_GET['lang'];
    } elseif (!isset($_SESSION['lang'])) {
        $_SESSION['lang'] = 'en'; // Default language
    }
    return $_SESSION['lang'];
}

// Function to load translations (placeholder - replace with actual logic)
function load_translations($lang) {
    // In a real application, this would load from a file or database
    $messages = [
        'en' => [
            'page_title' => 'Customer Reviews',
            'home' => 'Home',
            'my_orders' => 'My Orders',
            'profile' => 'Profile',
            'logout' => 'Logout',
            'overall_review_summary' => 'Overall Review Summary',
            'overall_rating' => 'Overall Rating',
            'total_reviews' => 'Total Reviews',
            'your_review_history' => 'Your Review History',
            'order_id' => 'Order ID',
            'product_name' => 'Product Name',
            'rating' => 'Rating',
            'review_text' => 'Review Text',
            'review_date' => 'Review Date',
            'actions' => 'Actions',
            'edit' => 'Edit',
            'delete' => 'Delete',
            'no_reviews_yet' => 'You have not submitted any reviews yet.',
            'submit_new_review' => 'Submit a New Review',
            'select_order_product' => 'Select an order/product',
            'your_review' => 'Your Review:',
            'write_review_placeholder' => 'Write your review here...', 
            'submit_review_button' => 'Submit Review',
            'copyright' => 'PrintHub Egypt. All rights reserved.',
            'about_us' => 'About Us',
            'contact' => 'Contact',
            'terms_of_service' => 'Terms of Service',
            'confirm_delete' => 'Are you sure you want to delete this review?',
            'review_submitted_success' => 'Review submitted successfully!',
            'error_prefix' => 'Error: ',
            'submission_error' => 'An error occurred during submission.',
            'deletion_error' => 'An error occurred during deletion.'
        ],
        'ar' => [
            'page_title' => 'مراجعات العملاء',
            'home' => 'الرئيسية',
            'my_orders' => 'طلباتي',
            'profile' => 'الملف الشخصي',
            'logout' => 'تسجيل الخروج',
            'overall_review_summary' => 'ملخص المراجعات العام',
            'overall_rating' => 'التقييم العام',
            'total_reviews' => 'إجمالي المراجعات',
            'your_review_history' => 'سجل مراجعاتك',
            'order_id' => 'رقم الطلب',
            'product_name' => 'اسم المنتج',
            'rating' => 'التقييم',
            'review_text' => 'نص المراجعة',
            'review_date' => 'تاريخ المراجعة',
            'actions' => 'الإجراءات',
            'edit' => 'تعديل',
            'delete' => 'حذف',
            'no_reviews_yet' => 'لم تقم بتقديم أي مراجعات بعد.',
            'submit_new_review' => 'إرسال مراجعة جديدة',
            'select_order_product' => 'اختر طلب/منتج',
            'your_review' => 'مراجعتك:',
            'write_review_placeholder' => 'اكتب مراجعتك هنا...', 
            'submit_review_button' => 'إرسال المراجعة',
            'copyright' => 'برنت هب مصر. جميع الحقوق محفوظة.',
            'about_us' => 'عنا',
            'contact' => 'اتصل بنا',
            'terms_of_service' => 'شروط الخدمة',
            'confirm_delete' => 'هل أنت متأكد أنك تريد حذف هذه المراجعة؟',
            'review_submitted_success' => 'تم إرسال المراجعة بنجاح!',
            'error_prefix' => 'خطأ: ',
            'submission_error' => 'حدث خطأ أثناء الإرسال.',
            'deletion_error' => 'حدث خطأ أثناء الحذف.'
        ]
    ];
    return $messages[$lang] ?? $messages['en'];
}

$page_title = $translations['page_title'];

// Placeholder for user authentication check
// if (!isset($_SESSION['user_id'])) {
//     header('Location: /login.php'); // Redirect to login page if not authenticated
//     exit();
// }

// Initialize variables for dynamic content
$page_title = 'Customer Reviews';
$reviews = []; // Placeholder for reviews data from database
$overall_rating = 'N/A';
$total_reviews = 0;

// --- Placeholder for Backend Logic ---
// This section will contain the actual PHP logic for:
// 1. Fetching customer reviews from the database.
// 2. Handling form submissions for new reviews (add, edit, delete).
// 3. Input sanitization and validation.
// 4. CSRF token validation for POST requests.
// 5. Pagination, sorting, and filtering logic for reviews.
// 6. Calculating overall ratings and statistics.

// Example: Fetching reviews (dummy data for now)
$reviews = [
    ["id" => 1, "order_id" => "ORD001", "product_name" => "Business Cards", "rating" => 5, "review_text" => "Excellent quality and fast delivery!", "review_date" => "2025-09-01"],
    ["id" => 2, "order_id" => "ORD002", "product_name" => "Flyers", "rating" => 4, "review_text" => "Good service, but delivery was a bit slow.", "review_date" => "2025-08-25"],
    ["id" => 3, "order_id" => "ORD003", "product_name" => "Brochures", "rating" => 5, "review_text" => "Very happy with the print quality.", "review_date" => "2025-08-20"],
    ["id" => 4, "order_id" => "ORD004", "product_name" => "Posters", "rating" => 3, "review_text" => "Average quality, took longer than expected.", "review_date" => "2025-08-15"],
    ["id" => 5, "order_id" => "ORD005", "product_name" => "Stickers", "rating" => 5, "review_text" => "Fantastic stickers, vibrant colors!", "review_date" => "2025-09-05"],
];

// Placeholder for sorting and filtering logic
$sort_by = $_GET["sort_by"] ?? "review_date";
$sort_order = $_GET["sort_order"] ?? "desc";
$filter_product = $_GET["filter_product"] ?? "";

// Apply filtering
if (!empty($filter_product)) {
    $reviews = array_filter($reviews, function($review) use ($filter_product) {
        return stripos($review["product_name"], $filter_product) !== false;
    });
}

// Apply sorting
usort($reviews, function($a, $b) use ($sort_by, $sort_order) {
    if ($sort_by === "rating") {
        return ($sort_order === "asc") ? ($a["rating"] <=> $b["rating"]) : ($b["rating"] <=> $a["rating"]);
    } else {
        return ($sort_order === "asc") ? ($a[$sort_by] <=> $b[$sort_by]) : ($b[$sort_by] <=> $a[$sort_by]);
    }
});

$total_reviews = count($reviews);
if ($total_reviews > 0) {
    $sum_ratings = array_sum(array_column($reviews, 'rating'));
    $overall_rating = round($sum_ratings / $total_reviews, 1);
}

// Handle AJAX requests (e.g., for submitting new reviews)
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    // This is an AJAX request
    header('Content-Type: application/json');
    $response = ['success' => false, 'message' => 'Invalid request'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
        // Validate CSRF token here
        // if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        //     $response = ['success' => false, 'message' => 'CSRF token mismatch'];
        // } else {
            switch ($_POST['action']) {
                case 'submit_review':
                    // Placeholder for review submission logic
                    // $product_id = sanitize_input($_POST['product_id']);
                    // $rating = sanitize_input($_POST['rating']);
                    // $review_text = sanitize_input($_POST['review_text']);
                    // ... save to database ...
                    $response = ['success' => true, 'message' => 'Review submitted successfully!'];
                    break;
                case 'delete_review':
                    // Placeholder for review deletion logic
                    // $review_id = sanitize_input($_POST['review_id']);
                    // ... delete from database ...
                    $response = ['success' => true, 'message' => 'Review deleted successfully!'];
                    break;
                // Add other AJAX actions like edit_review, fetch_reviews_filtered, etc.
                default:
                    $response = ['success' => false, 'message' => 'Unknown AJAX action'];
                    break;
            }
        // }
    }
    echo json_encode($response);
    exit();
}

// Include header (placeholder)
// include_once '../includes/header.php';

// The HTML content will go here, dynamically generated using the data above
?>

<!-- HTML structure will be added in the next phase -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <?php if (isset($lang) && $lang === 'ar'): ?>
    <link rel="stylesheet" href="../assets/css/rtl.css">
    <?php endif; ?>
</head>
<body>
    <div class="wrapper">
        <!-- Placeholder for Navigation -->
        <nav class="main-nav">
            <!-- Content from header.php or similar -->
            <a href="../public/index.php"><?php echo $translations["home"]; ?></a>
            <a href="#"><?php echo $translations["my_orders"]; ?></a>
            <a href="#"><?php echo $translations["profile"]; ?></a>
            <a href="#"><?php echo $translations["logout"]; ?></a>
            <div class="lang-switcher">
                <a href="?lang=en">EN</a> | <a href="?lang=ar">AR</a>
            </div>
        </nav>

        <main class="container">
            <h1><?php echo $page_title; ?></h1>

            <section class="dashboard-widgets">
                <h2><?php echo $translations["overall_review_summary"]; ?></h2>
                <div class="widget">
                    <h3><?php echo $translations["overall_rating"]; ?></h3>
                    <p><?php echo $overall_rating; ?> / 5</p>
                </div>
                <div class="widget">
                    <h3><?php echo $translations["total_reviews"]; ?></h3>
                    <p><?php echo $total_reviews; ?></p>
                </div>
                <!-- More widgets can be added here -->
            </section>

            <section class="review-history">
                <h2><?php echo $translations["your_review_history"]; ?></h2>
                <div class="review-controls">
                    <div class="filter-sort-group">
                        <label for="filterProduct"><?php echo $translations["product_name"]; ?>:</label>
                        <input type="text" id="filterProduct" placeholder="Filter by product name" value="<?php echo htmlspecialchars($filter_product); ?>">
                    </div>
                    <div class="filter-sort-group">
                        <label for="sortBy">Sort By:</label>
                        <select id="sortBy">
                            <option value="review_date" <?php echo ($sort_by === 'review_date') ? 'selected' : ''; ?>>Review Date</option>
                            <option value="rating" <?php echo ($sort_by === 'rating') ? 'selected' : ''; ?>>Rating</option>
                        </select>
                    </div>
                    <div class="filter-sort-group">
                        <label for="sortOrder">Order:</label>
                        <select id="sortOrder">
                            <option value="desc" <?php echo ($sort_order === 'desc') ? 'selected' : ''; ?>>Descending</option>
                            <option value="asc" <?php echo ($sort_order === 'asc') ? 'selected' : ''; ?>>Ascending</option>
                        </select>
                    </div>
                    <button id="applyFilters" class="btn btn-primary">Apply</button>
                </div>
                <?php if (!empty($reviews)): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th><?php echo $translations["order_id"]; ?></th>
                                <th><?php echo $translations["product_name"]; ?></th>
                                <th><?php echo $translations["rating"]; ?></th>
                                <th><?php echo $translations["review_text"]; ?></th>
                                <th><?php echo $translations["review_date"]; ?></th>
                                <th><?php echo $translations["actions"]; ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reviews as $review): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($review['order_id']); ?></td>
                                    <td><?php echo htmlspecialchars($review['product_name']); ?></td>
                                    <td><?php echo str_repeat('⭐', $review['rating']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($review['review_text'], 0, 100)); ?>...</td>
                                    <td><?php echo htmlspecialchars($review['review_date']); ?></td>
                                    <td>
                                        <button class="edit-review" data-id="<?php echo $review["id"]; ?>"><?php echo $translations["edit"]; ?></button>
                                        <button class="delete-review" data-id="<?php echo $review["id"]; ?>"><?php echo $translations["delete"]; ?></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <!-- Placeholder for pagination -->
                    <div class="pagination">
                        <!-- Pagination links -->
                    </div>
                <?php else: ?>
                    <p><?php echo $translations["no_reviews_yet"]; ?></p>
                <?php endif; ?>
            </section>

            <section class="submit-review-form">
                <h2><?php echo $translations["submit_new_review"]; ?></h2>
                <form id="reviewForm" method="POST" action="#">
                    <!-- <input type="hidden" name="csrf_token" value="<?php echo $_SESSION["csrf_token"]; ?>"> -->
                    <div class="form-group">
                        <label for="orderProduct"><?php echo $translations["select_order_product"]; ?>:</label>
                        <select id="orderProduct" name="order_product_id" required>
                            <option value=""><?php echo $translations["select_order_product"]; ?></option>
                            <!-- Options will be dynamically loaded from user's past orders -->
                            <option value="1">ORD001 - Business Cards</option>
                            <option value="2">ORD002 - Flyers</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="rating">Rating:</label>
                        <div class="star-rating">
                            <input type="radio" id="star5" name="rating" value="5" /><label for="star5" title="5 stars"></label>
                            <input type="radio" id="star4" name="rating" value="4" /><label for="star4" title="4 stars"></label>
                            <input type="radio" id="star3" name="rating" value="3" /><label for="star3" title="3 stars"></label>
                            <input type="radio" id="star2" name="rating" value="2" /><label for="star2" title="2 stars"></label>
                            <input type="radio" id="star1" name="rating" value="1" /><label for="star1" title="1 star"></label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="reviewText"><?php echo $translations["your_review"]; ?></label>
                        <textarea id="reviewText" name="review_text" rows="5" placeholder="<?php echo $translations["write_review_placeholder"]; ?>" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><?php echo $translations["submit_review_button"]; ?></button>
                </form>
            </section>
        </main>

        <!-- Placeholder for Footer -->
        <footer class="main-footer">
            <!-- Content from footer.php or similar -->
            <p>&copy; <?php echo date("Y"); ?> <?php echo $translations["copyright"]; ?></p>
            <div class="footer-links">
                <a href="#"><?php echo $translations["about_us"]; ?></a>
                <a href="#"><?php echo $translations["contact"]; ?></a>
                <a href="#"><?php echo $translations["terms_of_service"]; ?></a>
            </div>
        </footer>
    </div>

    <script src="../assets/js/jquery.min.js"></script> <!-- Assuming jQuery is available -->
    <script>
        $(document).ready(function() {
            // Placeholder for AJAX form submission
            $('#reviewForm').on('submit', function(e) {
                e.preventDefault();
                var formData = $(this).serialize() + '&action=submit_review';
                $.ajax({
                    url: 'customer_reviews.php', // Same page for AJAX handling
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            // Optionally, refresh reviews or add new review to table dynamically
                            location.reload(); // For simplicity, reload page
                        } else {
                            alert("<?php echo $translations["error_prefix"]; ?>" + response.message);
                        }
                    },
                    error: function() {
                        alert("<?php echo $translations["submission_error"]; ?>");
                    }
                });
            });

            // Placeholder for Edit/Delete actions
            $(".data-table").on("click", ".delete-review", function() {
                if (confirm("<?php echo $translations["confirm_delete"]; ?>")) {
                    var reviewId = $(this).data('id');
                    $.ajax({
                        url: 'customer_reviews.php',
                        type: 'POST',
                        data: { action: 'delete_review', review_id: reviewId /*, csrf_token: '<?php echo $_SESSION['csrf_token']; ?>' */ },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                alert(response.message);
                                location.reload();
                            } else {
                                alert("<?php echo $translations["error_prefix"]; ?>" + response.message);
                            }
                        },
                        error: function() {
                            alert("<?php echo $translations["deletion_error"]; ?>");
                        }
                    });
                }
            });

            // Sorting and Filtering functionality
            $("#applyFilters").on("click", function() {
                var sortBy = $("#sortBy").val();
                var sortOrder = $("#sortOrder").val();
                var filterProduct = $("#filterProduct").val();
                window.location.href = `customer_reviews.php?sort_by=${sortBy}&sort_order=${sortOrder}&filter_product=${filterProduct}`;
            });
        });
    </script>
</body>
</html>
