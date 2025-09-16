<?php
// Include configuration and database connection
require_once 'config.php'; // Assuming a config file exists

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- Session Management and Authentication Integration ---
// This section assumes existing session and authentication mechanisms.
// In a real PrintHub Egypt system, these would likely be handled by a central 
// authentication module or included files (e.g., 'auth.php' or 'session_manager.php').
// Replace these comments with actual includes or function calls from your system.

// Example: Check if user is logged in (replace with actual authentication check)
// if (!isset($_SESSION['user_id'])) {
//     // Redirect to login page or handle unauthorized access
//     // header('Location: login.php');
//     // exit();
// }

// Example: Load user data if authenticated
// $currentUser = isset($_SESSION['user_data']) ? $_SESSION['user_data'] : null;

// --- Language Switching Functionality ---
// This logic should be consistent across all pages of the PrintHub Egypt system.
// It typically involves setting a session variable based on user selection or browser preference.
if (isset($_GET['lang'])) {
    $allowed_languages = ['en', 'ar']; // Define your supported languages
    if (in_array($_GET['lang'], $allowed_languages)) {
        $_SESSION['lang'] = $_GET['lang'];
    }
}
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en'; // Default to English if no language is set

// Database connection
// This connection uses PDO for secure and efficient database interaction, as required.
// Error handling is implemented to prevent sensitive database information from being exposed.
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    // In a production environment, a more generic error message would be displayed.
    die('<h1>Error: Could not connect to the database. Please try again later.</h1>');
}

// --- Security Measures (CSRF, Input Validation) ---
// CSRF (Cross-Site Request Forgery) protection is crucial for forms that modify data.
// A token should be generated and validated for each form submission.
// Example for CSRF token generation:
// if (!isset($_SESSION['csrf_token'])) {
//     $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
// }
// $csrf_token = $_SESSION['csrf_token'];

// Input validation is essential for all user-submitted data to prevent SQL injection, XSS, etc.
// A common approach is to use a helper function or a validation library.
// function validate_input($data) {
//     $data = trim($data);
//     $data = stripslashes($data);
//     $data = htmlspecialchars($data); // Converts special characters to HTML entities
//     return $data;
// }

// --- Search and Filtering Capabilities (Placeholder) ---
// This section outlines how search functionality would be integrated.
// The search query would be sanitized and used in the SQL query.
$search_query = '';
// if (isset($_GET['search']) && !empty($_GET['search'])) {
//     $search_query = validate_input($_GET['search']);
//     // Modify SQL query to include search filter. Example:
//     // $stmt = $pdo->prepare('SELECT ... WHERE question_en LIKE ? OR question_ar LIKE ? ...');
//     // $stmt->execute(['%' . $search_query . '%', '%' . $search_query . '%']);
// }

// --- Pagination for Large Datasets (Placeholder) ---
// Pagination is necessary for performance when dealing with many FAQ entries.
// It involves calculating offsets and limits for the SQL query.
$limit = 10; // Number of FAQs per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Get total number of FAQs for pagination (uncomment and implement for actual pagination)
// $total_faqs_stmt = $pdo->query('SELECT COUNT(*) FROM faqs');
// $total_faqs = $total_faqs_stmt->fetchColumn();
// $total_pages = ceil($total_faqs / $limit);

// Modify SQL query to include LIMIT and OFFSET (uncomment and implement for actual pagination)
// $stmt = $pdo->prepare('SELECT question_en, answer_en, question_ar, answer_ar FROM faqs ORDER BY id ASC LIMIT ? OFFSET ?');
// $stmt->bindParam(1, $limit, PDO::PARAM_INT);
// $stmt->bindParam(2, $offset, PDO::PARAM_INT);
// $stmt->execute();
// $faqs = $stmt->fetchAll();

// Fetch FAQs from the database (current implementation without search/pagination)
// This query retrieves all FAQs. For a large dataset, the commented-out pagination logic above would be used.
$faqs = [];
try {
    $stmt = $pdo->query('SELECT question_en, answer_en, question_ar, answer_ar FROM faqs ORDER BY id ASC');
    $faqs = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Failed to fetch FAQs: ' . $e->getMessage());
    // Display a user-friendly message if FAQs cannot be loaded.
}

// Include header (simulated) - In a real system, this would include your actual header file
// This ensures consistent navigation, branding, and overall layout.
// require_once 'header.php'; 
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo ($lang == 'ar') ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - PrintHub Egypt</title>
    <!-- Include existing CSS files for design consistency -->
    <!-- The main.css file is expected to contain the core styling, including the blue/green color scheme,
         typography, spacing, and responsive design rules that apply across the entire PrintHub Egypt system. -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <!-- faq.css provides specific styling for the FAQ section, overriding or extending main.css where necessary. -->
    <link rel="stylesheet" href="../assets/css/faq.css"> 
    <!-- Add any other common CSS or meta tags from existing pages for full consistency -->
</head>
<body>
    <!-- Simulated Header Content - Replace with actual header include -->
    <!-- The header would typically be a separate PHP include (e.g., 'includes/header.php')
         to maintain consistency across all pages. It would contain the logo, main navigation,
         and the language switcher. -->
    <header>
        <nav>
            <!-- Navigation links, logo, language switcher -->
            <a href="index.php">Home</a>
            <a href="faq.php">FAQ</a>
            <div class="language-switcher">
                <a href="?lang=en">English</a> | <a href="?lang=ar">العربية</a>
            </div>
        </nav>
    </header>

    <main class="container">
        <h1><?php echo ($lang == 'ar') ? 'الأسئلة الشائعة' : 'Frequently Asked Questions'; ?></h1>

        <!-- Search and Filter Form (Placeholder) -->
        <!-- This form would allow users to search through FAQ questions and answers.
             The 'search_query' variable would be used to pre-fill the input field. -->
        <div class="faq-controls">
            <form action="faq.php" method="GET" class="search-form">
                <input type="text" name="search" placeholder="<?php echo ($lang == 'ar') ? 'ابحث عن سؤال...' : 'Search for a question...'; ?>" value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit"><?php echo ($lang == 'ar') ? 'بحث' : 'Search'; ?></button>
                <?php // CSRF token for form submission (uncomment and implement for security) ?>
                <?php // if (isset($csrf_token)): ?>
                    <?php // echo '<input type="hidden" name="csrf_token" value="' . $csrf_token . '">'; ?>
                <?php // endif; ?>
            </form>
        </div>

        <section class="faq-list">
            <?php if (!empty($faqs)): ?>
                <?php foreach ($faqs as $faq): ?>
                    <div class="faq-item">
                        <h2 class="faq-question"><?php echo ($lang == 'ar') ? htmlspecialchars($faq['question_ar']) : htmlspecialchars($faq['question_en']); ?></h2>
                        <p class="faq-answer"><?php echo ($lang == 'ar') ? htmlspecialchars($faq['answer_ar']) : htmlspecialchars($faq['answer_en']); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p><?php echo ($lang == 'ar') ? 'لا توجد أسئلة شائعة حاليًا.' : 'No FAQs available at the moment.'; ?></p>
            <?php endif; ?>
        </section>

        <!-- Pagination Controls (Placeholder) -->
        <!-- This section would display links to different pages of FAQs if pagination is enabled. -->
        <div class="pagination">
            <?php // for ($i = 1; $i <= $total_pages; $i++): ?>
                <?php // $active_class = ($i == $page) ? 'active' : ''; ?>
                <?php // echo '<a href="?page=' . $i . '&lang=' . $lang . '&search=' . urlencode($search_query) . '" class="' . $active_class . '">' . $i . '</a>'; ?>
            <?php // endfor; ?>
        </div>
    </main>

    <!-- Simulated Footer Content - Replace with actual footer include -->
    <!-- The footer would also be a separate PHP include (e.g., 'includes/footer.php')
         to ensure consistency in copyright information, links, and overall site structure. -->
    <footer>
        <p>&copy; <?php echo date('Y'); ?> PrintHub Egypt. All rights reserved.</p>
        <!-- Footer links, contact info -->
    </footer>

    <!-- Include existing JavaScript files -->
    <!-- main.js is expected to contain global JavaScript functionalities.
         faq.js (or inline script) handles the accordion functionality for FAQ items. -->
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/faq.js"></script> 
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const faqQuestions = document.querySelectorAll('.faq-question');

            faqQuestions.forEach(question => {
                question.addEventListener('click', () => {
                    const answer = question.nextElementSibling;
                    answer.classList.toggle('active');
                });
            });

            // --- AJAX Functionality (Placeholder) ---
            // This would be used for dynamic loading of FAQs without full page reloads,
            // especially useful for search, filtering, and pagination.
            // function loadFAQs(page, searchQuery, lang) {
            //     fetch(`api/faqs.php?page=${page}&search=${searchQuery}&lang=${lang}`)
            //         .then(response => response.json())
            //         .then(data => {
            //             // Update faq-list section with new data (e.g., clear existing FAQs and append new ones)
            //         })
            //         .catch(error => console.error('Error loading FAQs:', error));
            // }
            // Call loadFAQs on page load or search/pagination changes
        });
    </script>
    <!-- Add any other common JS from existing pages -->
</body>
</html>

<?php
// Include footer (simulated) - In a real system, this would include your actual footer file
// require_once 'footer.php';
?>
