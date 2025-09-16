<?php
// Start session for CSRF protection and user data
session_start();

// Database connection (placeholder - replace with actual credentials and connection)
function db_connect() {
    $servername = "localhost";
    $username = "db_user";
    $password = "db_password";
    $dbname = "printhub_db";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch(PDOException $e) {
        error_log("Database connection failed: " . $e->getMessage());
        // In a production environment, you might redirect to an error page or show a generic message
        die("Connection failed: Please try again later.");
    }
}

// CSRF Protection
function generate_csrf_token() {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function validate_csrf_token($token) {
    if (empty($token) || $token !== $_SESSION["csrf_token"]) {
        // Log CSRF attempt
        error_log("CSRF token validation failed.");
        return false;
    }
    return true;
}

// Input Sanitization (basic example)
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Form Handling for New Quote Request
$form_errors = [];
$form_success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["action"]) && $_POST["action"] == "new_quote") {
    if (!validate_csrf_token($_POST["csrf_token"])) {
        $form_errors[] = "Invalid request. Please try again.";
    } else {
        // Sanitize and validate inputs
        $serviceType = isset($_POST["serviceType"]) ? sanitize_input($_POST["serviceType"]) : "";
        $description = isset($_POST["description"]) ? sanitize_input($_POST["description"]) : "";

        if (empty($serviceType)) {
            $form_errors[] = "Service type is required.";
        }
        if (empty($description)) {
            $form_errors[] = "Description is required.";
        }

        // File Upload Handling
        $upload_dir = "uploads/quotes/"; // Ensure this directory exists and is writable
        $uploaded_file_path = "";
        if (isset($_FILES["designFile"]) && $_FILES["designFile"]["error"] == UPLOAD_ERR_OK) {
            $file_tmp_name = $_FILES["designFile"]["tmp_name"];
            $file_name = basename($_FILES["designFile"]["name"]);
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];

            if (!in_array($file_ext, $allowed_ext)) {
                $form_errors[] = "Invalid file type. Allowed types: JPG, PNG, PDF, DOC.";
            } else if ($_FILES["designFile"]["size"] > 5 * 1024 * 1024) { // 5MB limit
                $form_errors[] = "File size exceeds 5MB limit.";
            } else {
                $new_file_name = uniqid('quote_') . '.' . $file_ext;
                $uploaded_file_path = $upload_dir . $new_file_name;
                if (!move_uploaded_file($file_tmp_name, $uploaded_file_path)) {
                    $form_errors[] = "Failed to upload file.";
                }
            }
        } else if (isset($_FILES["designFile"]) && $_FILES["designFile"]["error"] != UPLOAD_ERR_NO_FILE) {
            $form_errors[] = "File upload error: " . $_FILES["designFile"]["error"];
        }

        if (empty($form_errors)) {
            // Simulate saving to database
            // $conn = db_connect();
            // $stmt = $conn->prepare("INSERT INTO quotes (user_id, service_type, description, file_path, status, created_at) VALUES (?, ?, ?, ?, 'Pending', NOW())");
            // $stmt->execute([$_SESSION['user_id'], $serviceType, $description, $uploaded_file_path]);
            $form_success = "Your quote request has been submitted successfully!";
            // Clear form fields or redirect
        } else {
            // Display errors
        }
    }
}

// Fetch user quotes (placeholder)
function get_user_quotes($user_id) {
    // In a real application, fetch from database
    // $conn = db_connect();
    // $stmt = $conn->prepare("SELECT * FROM quotes WHERE user_id = ? ORDER BY created_at DESC");
    // $stmt->execute([$user_id]);
    // return $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Mock data for demonstration
    return [
        ['quote_id' => '#001', 'date' => '2025-09-01', 'service' => 'Business Cards', 'status' => 'Pending', 'total' => '150.00'],
        ['quote_id' => '#002', 'date' => '2025-08-25', 'service' => 'Flyers (A5)', 'status' => 'Approved', 'total' => '300.00'],
        ['quote_id' => '#003', 'date' => '2025-08-20', 'service' => 'Brochures', 'status' => 'Rejected', 'total' => '250.00'],
    ];
}

// Fetch quote details for comparison (placeholder)
function get_quote_details($quote_id) {
    // In a real application, fetch from database
    // $conn = db_connect();
    // $stmt = $conn->prepare("SELECT * FROM quotes WHERE quote_id = ?");
    // $stmt->execute([$quote_id]);
    // return $stmt->fetch(PDO::FETCH_ASSOC);

    // Mock data for demonstration
    $quotes = [
        '#001' => ['service' => 'Business Cards', 'quantity' => '500', 'price' => '150.00', 'details' => 'Standard size, matte finish'],
        '#002' => ['service' => 'Flyers (A5)', 'quantity' => '1000', 'price' => '300.00', 'details' => 'Double-sided, glossy paper'],
        '#003' => ['service' => 'Brochures', 'quantity' => '200', 'price' => '250.00', 'details' => 'Tri-fold, A4 size'],
    ];
    return $quotes[$quote_id] ?? null;
}

// Assume user is logged in for demonstration purposes
$_SESSION['user_id'] = 1; // Placeholder user ID
$user_quotes = get_user_quotes($_SESSION['user_id']);
$csrf_token = generate_csrf_token();

?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - Customer Quotes</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Basic RTL support for testing, will be refined in main.css */
        [dir="rtl"] body { text-align: right; }
        [dir="rtl"] .container { direction: rtl; }
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="#" class="logo">PrintHub Egypt</a>
                <ul class="nav-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">My Quotes</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#" class="lang-toggle">AR</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container">
        <h1>Customer Quotes History & Comparison</h1>
        <p>This section will display the customer's quote history and allow for comparison.</p>

        <?php if (!empty($form_errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($form_errors as $error): ?>
                    <p><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($form_success)): ?>
            <div class="alert alert-success">
                <p><?php echo $form_success; ?></p>
            </div>
        <?php endif; ?>

        <!-- Placeholder for Quote History Table -->
        <section class="quote-history-section">
            <h2>Your Quote History</h2>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Quote ID</th>
                            <th>Date</th>
                            <th>Service</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($user_quotes)): ?>
                            <?php foreach ($user_quotes as $quote): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($quote['quote_id']); ?></td>
                                    <td><?php echo htmlspecialchars($quote['date']); ?></td>
                                    <td><?php echo htmlspecialchars($quote['service']); ?></td>
                                    <td><?php echo htmlspecialchars($quote['status']); ?></td>
                                    <td>EGP <?php echo htmlspecialchars(number_format($quote['total'], 2)); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary view-quote-btn" data-quote-id="<?php echo htmlspecialchars($quote['quote_id']); ?>">View</button>
                                        <input type="checkbox" class="compare-checkbox" value="<?php echo htmlspecialchars($quote['quote_id']); ?>">
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">No quotes found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <button class="btn btn-primary" id="compareSelectedQuotes">Compare Selected</button>
        </section>

        <!-- Placeholder for Quote Comparison -->
        <section class="quote-comparison-section" style="display: none;">
            <h2>Compare Quotes</h2>
            <div class="comparison-area" id="comparisonArea">
                <!-- Comparison UI will go here dynamically -->
            </div>
        </section>

        <!-- Placeholder for Dashboard Widgets/Statistics -->
        <section class="dashboard-widgets">
            <h2>Quote Statistics</h2>
            <div class="widget-grid">
                <div class="widget">
                    <h3>Total Quotes</h3>
                    <p><?php echo count($user_quotes); ?></p>
                </div>
                <div class="widget">
                    <h3>Approved Quotes</h3>
                    <p><?php echo count(array_filter($user_quotes, function($q){ return $q['status'] == 'Approved'; })); ?></p>
                </div>
                <div class="widget">
                    <h3>Pending Quotes</h3>
                    <p><?php echo count(array_filter($user_quotes, function($q){ return $q['status'] == 'Pending'; })); ?></p>
                </div>
            </div>
        </section>

        <!-- Placeholder for File Upload (if applicable for new quote requests) -->
        <section class="file-upload-section">
            <h2>Request New Quote</h2>
            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="hidden" name="action" value="new_quote">
                <div class="form-group">
                    <label for="serviceType">Service Type:</label>
                    <select id="serviceType" name="serviceType">
                        <option value="">Select a service</option>
                        <option value="business_cards">Business Cards</option>
                        <option value="flyers">Flyers</option>
                        <option value="brochures">Brochures</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea id="description" name="description" rows="5"></textarea>
                </div>
                <div class="form-group">
                    <label for="fileUpload">Upload Design File:</label>
                    <input type="file" id="fileUpload" name="designFile">
                </div>
                <button type="submit" class="btn btn-primary">Submit Quote Request</button>
            </form>
        </section>

    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 PrintHub Egypt. All rights reserved.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
    <script>
        // Language toggle functionality
        document.querySelector(".lang-toggle").addEventListener("click", function(e) {
            e.preventDefault();
            const html = document.documentElement;
            if (html.getAttribute("lang") === "en") {
                html.setAttribute("lang", "ar");
                html.setAttribute("dir", "rtl");
                this.textContent = "EN";
            } else {
                html.setAttribute("lang", "en");
                html.setAttribute("dir", "ltr");
                this.textContent = "AR";
            }
        });

        // Basic AJAX placeholder for dynamic updates (e.g., filtering quotes)
        function loadQuotes(filter = "") {
            console.log("Loading quotes with filter:", filter);
            // In a real application, this would be an AJAX call to a PHP endpoint
            // Example: fetch("/api/quotes?filter=" + filter).then(response => response.json()).then(data => { /* update table */ });
        }

        // Initial load
        loadQuotes();

        // Quote Comparison Logic
        document.getElementById("compareSelectedQuotes").addEventListener("click", function() {
            const selectedQuotes = Array.from(document.querySelectorAll(".compare-checkbox:checked")).map(cb => cb.value);
            const comparisonArea = document.getElementById("comparisonArea");
            comparisonArea.innerHTML = ""; // Clear previous comparison

            if (selectedQuotes.length < 2) {
                alert("Please select at least two quotes to compare.");
                document.querySelector(".quote-comparison-section").style.display = "none";
                return;
            }

            document.querySelector(".quote-comparison-section").style.display = "block";

            // Simulate fetching details for comparison
            selectedQuotes.forEach(quoteId => {
                // In a real app, this would be an AJAX call to fetch quote details
                // For now, using mock data from PHP (which is embedded in the page for this demo)
                const quoteDetails = <?php echo json_encode($user_quotes); ?>.find(q => q.quote_id === quoteId);
                if (quoteDetails) {
                    const detail = <?php echo json_encode([
                        '#001' => ['service' => 'Business Cards', 'quantity' => '500', 'price' => '150.00', 'details' => 'Standard size, matte finish'],
                        '#002' => ['service' => 'Flyers (A5)', 'quantity' => '1000', 'price' => '300.00', 'details' => 'Double-sided, glossy paper'],
                        '#003' => ['service' => 'Brochures', 'quantity' => '200', 'price' => '250.00', 'details' => 'Tri-fold, A4 size'],
                    ]); ?>[quoteId];

                    const quoteCard = `
                        <div class="quote-card">
                            <h3>Quote ${quoteId}</h3>
                            <ul>
                                <li>Service: ${detail.service}</li>
                                <li>Quantity: ${detail.quantity}</li>
                                <li>Price: EGP ${parseFloat(detail.price).toFixed(2)}</li>
                                <li>Details: ${detail.details}</li>
                            </ul>
                        </div>
                    `;
                    comparisonArea.innerHTML += quoteCard;
                }
            });
        });

        // View Quote Button (AJAX placeholder)
        document.querySelectorAll(".view-quote-btn").forEach(button => {
            button.addEventListener("click", function() {
                const quoteId = this.dataset.quoteId;
                alert("Viewing details for Quote ID: " + quoteId + " (AJAX call would fetch full details)");
                // In a real application, an AJAX call would fetch full details and display them in a modal or new section.
            });
        });

    </script>
</body>
</html>