<?php
// Include database connection
require_once 'db_connect.php';

// Placeholder for language and session management (will be integrated later)
$lang = isset($_COOKIE['language']) ? $_COOKIE['language'] : 'en';
$direction = ($lang == 'ar') ? 'rtl' : 'ltr';

// Fetch pricing data from the database
$pricing_data = [];
try {
    $stmt = $pdo->query("SELECT * FROM pricing_plans ORDER BY price ASC"); // Assuming a 'pricing_plans' table
    $pricing_data = $stmt->fetchAll();
} catch (PDOException $e) {
    // Log error or display a user-friendly message
    error_log("Database error: " . $e->getMessage());
    $pricing_data = []; // Ensure $pricing_data is an empty array on error
}

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pricing - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
    <link rel="icon" href="../assets/images/favicon.png" type="image/png">
    <style>
        /* Custom styles for pricing page */
        .pricing-section {
            padding: 80px 0;
            background-color: #f8f9fa;
        }
        .pricing-section .section-header {
            text-align: center;
            margin-bottom: 60px;
        }
        .pricing-section .section-title {
            font-size: 3em;
            color: #0056b3;
            margin-bottom: 15px;
        }
        .pricing-section .section-subtitle {
            font-size: 1.2em;
            color: #6c757d;
        }
        .pricing-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        .pricing-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 40px;
            text-align: center;
            transition: transform 0.3s ease-in-out;
        }
        .pricing-card:hover {
            transform: translateY(-10px);
        }
        .pricing-card .plan-name {
            font-size: 2em;
            color: #343a40;
            margin-bottom: 20px;
        }
        .pricing-card .plan-price {
            font-size: 3.5em;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 20px;
        }
        .pricing-card .plan-price span {
            font-size: 0.5em;
            font-weight: normal;
            color: #6c757d;
        }
        .pricing-card .plan-features {
            list-style: none;
            padding: 0;
            margin-bottom: 30px;
        }
        .pricing-card .plan-features li {
            margin-bottom: 15px;
            color: #495057;
            font-size: 1.1em;
        }
        .pricing-card .plan-features li i {
            color: #28a745;
            margin-right: 10px;
        }
        .pricing-card.featured {
            border: 3px solid #007bff;
            transform: scale(1.05);
        }
        .pricing-card.featured .plan-name,
        .pricing-card.featured .plan-price {
            color: #007bff;
        }

        /* RTL adjustments */
        html[dir="rtl"] .pricing-card .plan-features li i {
            margin-left: 10px;
            margin-right: 0;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <a href="index.php">PrintHub Egypt</a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="vendors.php">Vendors</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="pricing.php">Pricing</a></li> <!-- Added Pricing link -->
                </ul>
            </nav>
            <div class="header-actions">
                <div class="language-switcher">
                    <span onclick="switchLanguage('en')">EN</span>
                    <span onclick="switchLanguage('ar')">عربي</span>
                </div>
                <a href="login.php" class="btn btn-secondary">Login</a>
                <a href="register.php" class="btn btn-primary">Register</a>
            </div>
        </div>
    </header>

    <!-- Pricing Section -->
    <section class="pricing-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Flexible Pricing Plans</h2>
                <p class="section-subtitle">Choose the perfect plan that fits your printing needs</p>
            </div>
            <div class="pricing-cards-grid">
                <?php if (!empty($pricing_data)): ?>
                    <?php foreach ($pricing_data as $plan): ?>
                        <div class="pricing-card <?php echo (isset($plan['featured']) && $plan['featured']) ? 'featured' : ''; ?>">
                            <h3 class="plan-name"><?php echo htmlspecialchars($plan['name']); ?></h3>
                            <div class="plan-price">
                                EGP <?php echo htmlspecialchars($plan['price']); ?><span>/month</span>
                            </div>
                            <ul class="plan-features">
                                <?php
                                // Assuming features are stored as a comma-separated string or JSON in the database
                                $features = isset($plan['features']) ? explode(',', $plan['features']) : [];
                                foreach ($features as $feature) {
                                    echo '<li><i class="fas fa-check-circle"></i> ' . htmlspecialchars(trim($feature)) . '</li>';
                                }
                                ?>
                            </ul>
                            <a href="request_quote.php?plan=<?php echo htmlspecialchars($plan['id']); ?>" class="btn btn-primary">Choose Plan</a>
                        </div>
                    <?php endphp ?>
                <?php else: ?>
                    <p>No pricing plans available at the moment. Please check back later.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>PrintHub Egypt</h3>
                    <p>Egypt's Leading Printing Marketplace</p>
                    <p>Connecting customers with quality printing vendors across Egypt.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <a href="index.php">Home</a>
                    <a href="services.php">Services</a>
                    <a href="vendors.php">Vendors</a>
                    <a href="about.php">About Us</a>
                    <a href="contact.php">Contact</a>
                    <a href="pricing.php">Pricing</a> <!-- Added Pricing link -->
                </div>
                <div class="footer-section">
                    <h3>For Vendors</h3>
                    <a href="register.php">Join as Vendor</a>
                    <a href="../vendor/dashboard.php">Vendor Dashboard</a>
                    <a href="help.php">Help Center</a>
                </div>
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <p><i class="fas fa-envelope"></i> info@printhub-egypt.com</p>
                    <p><i class="fas fa-phone"></i> +20 123 456 7890</p>
                    <p><i class="fas fa-map-marker-alt"></i> Cairo, Egypt</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2024 PrintHub Egypt. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        function switchLanguage(lang) {
            document.cookie = `language=${lang}; path=/; max-age=31536000`;
            location.reload();
        }

        function performSearch() {
            const query = document.getElementById('searchInput').value;
            if (query.trim()) {
                window.location.href = `services.php?search=${encodeURIComponent(query)}`;
            }
        }

        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });
    </script>
</body>
</html>