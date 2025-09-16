<?php
require_once __DIR__ . 
'/db_connect.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Generate CSRF token for the form
$csrf_token = generate_csrf_token();

// Placeholder for fetching dashboard statistics
function getDashboardStats($pdo) {
    // In a real application, these queries would be optimized and filtered by vendor_id
    $totalRequests = $pdo->query("SELECT COUNT(*) FROM quote_requests")->fetchColumn();
    $pendingQuotes = $pdo->query("SELECT COUNT(*) FROM quote_requests WHERE status = 'new' OR status = 'pending'")->fetchColumn();
    $respondedQuotes = $pdo->query("SELECT COUNT(*) FROM quote_requests WHERE status = 'responded'")->fetchColumn();
    
    // Example for average response time - would require more complex logic and data
    $avgResponseTime = "N/A"; // Placeholder

    return [
        'totalRequests' => $totalRequests,
        'pendingQuotes' => $pendingQuotes,
        'respondedQuotes' => $respondedQuotes,
        'avgResponseTime' => $avgResponseTime
    ];
}

// Function to fetch all quote requests for the vendor
function getQuoteRequests($pdo) {
    try {
        // In a real application, this would be filtered by vendor_id
        $stmt = $pdo->query("SELECT * FROM quote_requests ORDER BY created_at DESC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching quote requests: " . $e->getMessage());
        return [];
    }
}

// Function to fetch a single quote request detail
function getQuoteRequestDetails($pdo, $requestId) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM quote_requests WHERE id = ?");
        $stmt->execute([$requestId]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching quote request details: " . $e->getMessage());
        return null;
    }
}

// Handle AJAX requests for quote details
if (isset($_GET["action"]) && $_GET["action"] == "get_quote_details") {
    header("Content-Type: application/json");
    $requestId = filter_var($_GET["request_id"], FILTER_VALIDATE_INT);

    if ($requestId) {
        $details = getQuoteRequestDetails($pdo, $requestId);
        if ($details) {
            echo json_encode(["success" => true, "data" => $details]);
        } else {
            echo json_encode(["success" => false, "message" => "Quote request not found."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Invalid request ID."]);
    }
    exit();
}

// Handle quote submission (this would typically be an AJAX endpoint)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["action"]) && $_POST["action"] == "submit_quote") {
    header("Content-Type: application/json");

    // Validate CSRF token
    if (!validate_csrf_token($_POST["csrf_token"])) {
        echo json_encode(["success" => false, "message" => "CSRF token validation failed."]);
        exit();
    }

    // Sanitize and validate input
    $requestId = sanitize_input($_POST["request_id"]);
    $pricePerUnit = filter_var($_POST["price_per_unit"], FILTER_VALIDATE_FLOAT);
    $totalPrice = filter_var($_POST["total_price"], FILTER_VALIDATE_FLOAT);
    $leadTime = filter_var($_POST["lead_time"], FILTER_VALIDATE_INT);
    $vendorNotes = sanitize_input($_POST["vendor_notes"]);
    
    // File upload handling
    $attachmentPath = null;
    if (isset($_FILES["quote_attachment"]) && $_FILES["quote_attachment"]["error"] == UPLOAD_ERR_OK) {
        $target_dir = "../uploads/quotes/"; // Ensure this directory exists and is writable
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_name = basename($_FILES["quote_attachment"]["name"]);
        $target_file = $target_dir . uniqid() . "_" . $file_name;
        if (move_uploaded_file($_FILES["quote_attachment"]["tmp_name"], $target_file)) {
            $attachmentPath = $target_file;
        } else {
            echo json_encode(["success" => false, "message" => "Failed to upload attachment."]);
            exit();
        }
    }

    if (!$pricePerUnit || !$totalPrice || !$leadTime) {
        echo json_encode(["success" => false, "message" => "Invalid input for price or lead time."]);
        exit();
    }

    try {
        // Insert into quote_responses table or update quote_requests status
        $stmt = $pdo->prepare("INSERT INTO quote_responses (request_id, vendor_id, price_per_unit, total_price, lead_time, vendor_notes, attachment_path, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        // Assuming vendor_id is available from session or authentication
        $vendor_id = 1; // Placeholder - replace with actual vendor ID from session
        $stmt->execute([$requestId, $vendor_id, $pricePerUnit, $totalPrice, $leadTime, $vendorNotes, $attachmentPath]);

        // Update quote request status to 'responded'
        $stmt = $pdo->prepare("UPDATE quote_requests SET status = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute(["responded", $requestId]);

        echo json_encode(["success" => true, "message" => "Quote submitted successfully!"]);
    } catch (PDOException $e) {
        error_log("Error submitting quote: " . $e->getMessage());
        echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
    }
    exit();
}

$quoteRequests = getQuoteRequests($pdo);
$dashboardStats = getDashboardStats($pdo);

?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Quotes - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/vendor_quotes.css"> <!-- Specific CSS for this page -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="wrapper">
        <?php include __DIR__ . '/../includes/header.php'; ?> <!-- Placeholder for header -->

        <main class="container">
            <section class="dashboard-summary">
                <h2>Vendor Dashboard</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Total Requests</h3>
                        <p><?php echo htmlspecialchars($dashboardStats['totalRequests']); ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Pending Quotes</h3>
                        <p><?php echo htmlspecialchars($dashboardStats['pendingQuotes']); ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Responded Quotes</h3>
                        <p><?php echo htmlspecialchars($dashboardStats['respondedQuotes']); ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Avg. Response Time</h3>
                        <p><?php echo htmlspecialchars($dashboardStats['avgResponseTime']); ?></p>
                    </div>
                </div>
            </section>

            <section class="quote-requests-section">
                <h2>Quote Requests</h2>
                <div class="filter-bar">
                    <input type="text" id="search-quotes" placeholder="Search requests...">
                    <select id="status-filter">
                        <option value="all">All Statuses</option>
                        <option value="new">New</option>
                        <option value="pending">Pending Response</option>
                        <option value="responded">Responded</option>
                    </select>
                </div>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Request ID</th>
                                <th>Customer</th>
                                <th>Product/Service</th>
                                <th>Quantity</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($quoteRequests)): ?>
                                <?php foreach ($quoteRequests as $request): ?>
                                    <tr>
                                        <td>#<?php echo htmlspecialchars($request["id"]); ?></td>
                                        <td><?php echo htmlspecialchars($request["customer_name"]); ?></td>
                                        <td><?php echo htmlspecialchars($request["product_service"]); ?></td>
                                        <td><?php echo htmlspecialchars($request["quantity"]); ?></td>
                                        <td><?php echo htmlspecialchars($request["due_date"]); ?></td>
                                        <td><span class="status <?php echo htmlspecialchars(strtolower($request["status"])); ?>"><?php echo htmlspecialchars($request["status"]); ?></span></td>
                                        <td><button class="btn btn-view" data-id="<?php echo htmlspecialchars($request["id"]); ?>">View</button></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7">No quote requests found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Quote Detail Modal/Section -->
            <div id="quote-detail-modal" class="modal">
                <div class="modal-content">
                    <span class="close-button">&times;</span>
                    <h3>Quote Request Details <span id="modal-request-id"></span></h3>
                    <div class="request-details-view">
                        <p><strong>Customer:</strong> <span id="detail-customer"></span></p>
                        <p><strong>Product:</strong> <span id="detail-product"></span></p>
                        <p><strong>Quantity:</strong> <span id="detail-quantity"></span></p>
                        <p><strong>Due Date:</strong> <span id="detail-due-date"></span></p>
                        <p><strong>Description:</strong> <span id="detail-description"></span></p>
                        <p><strong>Attachments:</strong> <a href="#" id="detail-attachments" target="_blank">View Files</a></p>
                    </div>
                    
                    <h4>Submit Your Quote</h4>
                    <form id="quote-submission-form" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <input type="hidden" name="request_id" id="form-request-id">
                        <input type="hidden" name="action" value="submit_quote">
                        <div class="form-group">
                            <label for="price-per-unit">Price Per Unit (EGP)</label>
                            <input type="number" id="price-per-unit" name="price_per_unit" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label for="total-price">Total Price (EGP)</label>
                            <input type="number" id="total-price" name="total_price" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label for="lead-time">Lead Time (Days)</label>
                            <input type="number" id="lead-time" name="lead_time" required>
                        </div>
                        <div class="form-group">
                            <label for="vendor-notes">Vendor Notes</label>
                            <textarea id="vendor-notes" name="vendor_notes" rows="4"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="quote-attachment">Upload Attachment (Optional)</label>
                            <input type="file" id="quote-attachment" name="quote_attachment">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Quote</button>
                    </form>
                </div>
            </div>
        </main>

        <?php include __DIR__ . '/../includes/footer.php'; ?> <!-- Placeholder for footer -->
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/vendor_quotes.js"></script> <!-- Specific JS for this page -->
</body>
</html>
