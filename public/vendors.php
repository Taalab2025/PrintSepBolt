<?php
require_once __DIR__ . 
'/../config/database.php'; // Assuming a config folder outside public
require_once __DIR__ . 
'/../includes/header.php'; // Assuming an includes folder outside public

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

// Language switching logic (placeholder)
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en';

// Placeholder for database connection (replace with actual connection)
$pdo = connectToDatabase(); 

// Fetch categories for the filter dropdown
$categories = [];
try {
    $stmt = $pdo->query("SELECT id, name FROM categories"); // Assuming a 'categories' table
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching categories: " . $e->getMessage());
    // Display a user-friendly error message or redirect
}

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo ($lang == 'ar') ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendors Directory - PrintHub Egypt</title>
    <!-- Consistent CSS files -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/vendors.css"> <!-- Specific CSS for vendors page -->
    <!-- Add other necessary CSS files -->
</head>
<body>
    <header>
        <!-- Header content (consistent with other pages) -->
        <?php include __DIR__ . 
'/../includes/navigation.php'; ?>
    </header>

    <main class="container">
        <h1>Vendors Directory</h1>

        <section class="search-filter-section">
            <!-- Search and Filter Form -->
            <form id="vendor-search-form">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="text" name="search" placeholder="Search vendors...">
                <select name="category">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category['id']); ?>">
                            <?php echo htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Search</button>
            </form>
        </section>

        <section class="vendors-list-section">
            <!-- Vendors will be loaded here via AJAX -->
            <div id="vendors-container">
                <p>Loading vendors...</p>
            </div>
            <div id="pagination-container">
                <!-- Pagination links -->
            </div>
        </section>
    </main>

    <footer>
        <!-- Footer content (consistent with other pages) -->
        <?php include __DIR__ . 
'/../includes/footer.php'; ?>
    </footer>

    <!-- Consistent JavaScript files -->
    <script src="../assets/js/jquery.min.js"></script> <!-- Assuming jQuery is used -->
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/vendors.js"></script> <!-- Specific JS for vendors page -->
    <!-- Add other necessary JS files -->
</body>
</html>
