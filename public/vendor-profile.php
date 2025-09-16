<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include necessary configuration and functions
// In a real application, these would be actual files with database credentials and utility functions.
// For this task, we\'ll simulate their presence.

// --- Database Configuration Placeholder ---
// This would typically be in a file like config/database.php
class Database {
    private $host = "localhost";
    private $db_name = "printhub_db";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection(){
        $this->conn = null;
        try{
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        }catch(PDOException $exception){
            // In a production environment, log this error securely and display a generic message.
            error_log("Connection error: " . $exception->getMessage());
            die("Database connection failed. Please try again later.");
        }
        return $this->conn;
    }
}

// --- Functions Placeholder ---
// This would typically be in a file like includes/functions.php
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function generate_csrf_token() {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function validate_csrf_token($token) {
    if (isset($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], $token)) {
        return true;
    }
    return false;
}

// --- Language Switching Placeholder ---
// This would typically load an array of translations based on the selected language.
// For demonstration, we\'ll define a simple one.
$lang = isset($_SESSION["lang"]) ? $_SESSION["lang"] : "en";
$lang_array = [];
if ($lang === "ar") {
    $lang_array = [
        "vendor_profile" => "ملف البائع",
        "vendor_not_found" => "لم يتم العثور على البائع",
        "location" => "الموقع",
        "rating" => "التقييم",
        "reviews" => "المراجعات",
        "services_offered" => "الخدمات المقدمة",
        "no_services_listed" => "لا توجد خدمات مدرجة بعد",
        "customer_reviews" => "مراجعات العملاء",
        "no_reviews_yet" => "لا توجد مراجعات بعد",
        "additional_functionality" => "وظائف إضافية",
        "contact_vendor_form" => "نموذج الاتصال بالبائع",
        "review_submission_form" => "نموذج تقديم المراجعة",
        "service_inquiry_form" => "نموذج الاستفسار عن الخدمة",
        "ajax_dynamic_content" => "AJAX للمحتوى الديناميكي",
        "search_filter_services" => "البحث/تصفية الخدمات",
        "pagination_reviews_services" => "ترقيم الصفحات للمراجعات/الخدمات",
        "file_upload" => "تحميل الملفات",
        "your_name" => "اسمك",
        "your_email" => "بريدك الإلكتروني",
        "message" => "الرسالة",
        "send_message" => "إرسال الرسالة",
        "submit_review" => "إرسال المراجعة",
        "your_rating" => "تقييمك",
        "your_comment" => "تعليقك",
        "inquire_about_service" => "الاستفسار عن الخدمة",
        "select_service" => "اختر خدمة",
        "upload_files" => "تحميل الملفات",
        "choose_file" => "اختر ملف"
    ];
} else {
    $lang_array = [
        "vendor_profile" => "Vendor Profile",
        "vendor_not_found" => "Vendor Not Found",
        "location" => "Location",
        "rating" => "Rating",
        "reviews" => "Reviews",
        "services_offered" => "Services Offered",
        "no_services_listed" => "No services listed yet.",
        "customer_reviews" => "Customer Reviews",
        "no_reviews_yet" => "No reviews yet.",
        "additional_functionality" => "Additional Functionality Placeholders",
        "contact_vendor_form" => "Contact Vendor Form",
        "review_submission_form" => "Review Submission Form",
        "service_inquiry_form" => "Service Inquiry Form",
        "ajax_dynamic_content" => "AJAX for dynamic content",
        "search_filter_services" => "Search/Filter Services",
        "pagination_reviews_services" => "Pagination for Reviews/Services",
        "file_upload" => "File Upload",
        "your_name" => "Your Name",
        "your_email" => "Your Email",
        "message" => "Message",
        "send_message" => "Send Message",
        "submit_review" => "Submit Review",
        "your_rating" => "Your Rating",
        "your_comment" => "Your Comment",
        "inquire_about_service" => "Inquire About Service",
        "select_service" => "Select a Service",
        "upload_files" => "Upload Files",
        "choose_file" => "Choose File"
    ];
}

// --- Authentication Check Placeholder ---
// This would typically check if a user is logged in.
// For this example, we\'ll assume a user might be logged in but it\'s not required to view a public profile.
// if (!isset($_SESSION["user_id"])) {
//     // Optionally redirect or show a login prompt if certain actions require authentication
// }

// --- Fetching Vendor Data (Simulated with PDO) ---
$vendor_id = isset($_GET["id"]) ? (int)sanitize_input($_GET["id"]) : 0;
$vendor_data = [];
$services = [];
$reviews = [];

if ($vendor_id > 0) {
    // Simulate database connection
    $database = new Database();
    $db = $database->getConnection();

    // Fetch vendor data
    try {
        $query = "SELECT name, description, location, rating, total_reviews FROM vendors WHERE id = :vendor_id LIMIT 0,1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":vendor_id", $vendor_id, PDO::PARAM_INT);
        $stmt->execute();
        $vendor_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($vendor_data) {
            // Fetch services for the vendor
            $query_services = "SELECT id, name, description FROM services WHERE vendor_id = :vendor_id";
            $stmt_services = $db->prepare($query_services);
            $stmt_services->bindParam(":vendor_id", $vendor_id, PDO::PARAM_INT);
            $stmt_services->execute();
            $services = $stmt_services->fetchAll(PDO::FETCH_ASSOC);

            // Fetch reviews for the vendor
            $query_reviews = "SELECT user_name as user, rating, comment FROM reviews WHERE vendor_id = :vendor_id ORDER BY created_at DESC";
            $stmt_reviews = $db->prepare($query_reviews);
            $stmt_reviews->bindParam(":vendor_id", $vendor_id, PDO::PARAM_INT);
            $stmt_reviews->execute();
            $reviews = $stmt_reviews->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $vendor_data = [
                "name" => $lang_array["vendor_not_found"],
                "description" => "",
                "location" => "",
                "rating" => 0,
                "total_reviews" => 0
            ];
        }
    } catch (PDOException $e) {
        error_log("Database query error: " . $e->getMessage());
        // Display a user-friendly error message
        $vendor_data = [
            "name" => "Error Loading Vendor Data",
            "description" => "There was an issue retrieving vendor information. Please try again later.",
            "location" => "",
            "rating" => 0,
            "total_reviews" => 0
        ];
    }
} else {
    $vendor_data = [
        "name" => $lang_array["vendor_not_found"],
        "description" => "",
        "location" => "",
        "rating" => 0,
        "total_reviews" => 0
    ];
}

// Generate CSRF token for forms on this page
$csrf_token = generate_csrf_token();

// Set page title
$page_title = htmlspecialchars($vendor_data["name"]) . " - " . $lang_array["vendor_profile"];

// Include header (assuming header.php handles HTML doctype, head, and opening body tags)
// It should also include common CSS and JS files.
include_once "../includes/header.php";
?>

<main class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h1 class="mb-4"><?php echo htmlspecialchars($vendor_data["name"]); ?></h1>
            <p class="lead"><?php echo htmlspecialchars($vendor_data["description"]); ?></p>
            <p><strong><?php echo $lang_array["location"]; ?>:</strong> <?php echo htmlspecialchars($vendor_data["location"]); ?></p>
            <p><strong><?php echo $lang_array["rating"]; ?>:</strong> <?php echo htmlspecialchars($vendor_data["rating"]); ?> (<?php echo htmlspecialchars($vendor_data["total_reviews"]); ?> <?php echo $lang_array["reviews"]; ?>)</p>

            <hr>

            <h2><?php echo $lang_array["services_offered"]; ?></h2>
            <div id="services-list">
                <?php if (!empty($services)): ?>
                    <ul class="list-group mb-4">
                        <?php foreach ($services as $service): ?>
                            <li class="list-group-item">
                                <h5><?php echo htmlspecialchars($service["name"]); ?></h5>
                                <p><?php echo htmlspecialchars($service["description"]); ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p><?php echo $lang_array["no_services_listed"]; ?></p>
                <?php endif; ?>
            </div>
            <!-- Search and Filter for Services -->
            <div class="mb-4">
                <input type="text" id="service-search" class="form-control" placeholder="Search services...">
                <button class="btn btn-primary mt-2" id="filter-services">Filter</button>
            </div>

            <hr>

            <h2><?php echo $lang_array["customer_reviews"]; ?></h2>
            <div id="reviews-list">
                <?php if (!empty($reviews)): ?>
                    <div class="list-group mb-4">
                        <?php foreach ($reviews as $review): ?>
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h5 class="mb-1"><?php echo htmlspecialchars($review["user"]); ?></h5>
                                    <small><?php echo $lang_array["rating"]; ?>: <?php echo htmlspecialchars($review["rating"]); ?>/5</small>
                                </div>
                                <p class="mb-1"><?php echo htmlspecialchars($review["comment"]); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p><?php echo $lang_array["no_reviews_yet"]; ?></p>
                <?php endif; ?>
            </div>
            <!-- Pagination for Reviews -->
            <nav aria-label="Page navigation example">
                <ul class="pagination justify-content-center" id="reviews-pagination">
                    <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                </ul>
            </nav>

            <hr>

            <!-- Contact Vendor Form -->
            <div class="mt-5 p-3 border rounded bg-light">
                <h3><?php echo $lang_array["contact_vendor_form"]; ?></h3>
                <form id="contact-vendor-form" action="#" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="mb-3">
                        <label for="contactName" class="form-label"><?php echo $lang_array["your_name"]; ?></label>
                        <input type="text" class="form-control" id="contactName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="contactEmail" class="form-label"><?php echo $lang_array["your_email"]; ?></label>
                        <input type="email" class="form-control" id="contactEmail" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="contactMessage" class="form-label"><?php echo $lang_array["message"]; ?></label>
                        <textarea class="form-control" id="contactMessage" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><?php echo $lang_array["send_message"]; ?></button>
                </form>
            </div>

            <!-- Review Submission Form -->
            <div class="mt-5 p-3 border rounded bg-light">
                <h3><?php echo $lang_array["review_submission_form"]; ?></h3>
                <form id="review-submission-form" action="#" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="mb-3">
                        <label for="reviewRating" class="form-label"><?php echo $lang_array["your_rating"]; ?></label>
                        <select class="form-select" id="reviewRating" name="rating" required>
                            <option value="">Select rating</option>
                            <option value="5">5 Stars</option>
                            <option value="4">4 Stars</option>
                            <option value="3">3 Stars</option>
                            <option value="2">2 Stars</option>
                            <option value="1">1 Star</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="reviewComment" class="form-label"><?php echo $lang_array["your_comment"]; ?></label>
                        <textarea class="form-control" id="reviewComment" name="comment" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><?php echo $lang_array["submit_review"]; ?></button>
                </form>
            </div>

            <!-- Service Inquiry Form -->
            <div class="mt-5 p-3 border rounded bg-light">
                <h3><?php echo $lang_array["inquire_about_service"]; ?></h3>
                <form id="service-inquiry-form" action="#" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="mb-3">
                        <label for="inquiryService" class="form-label"><?php echo $lang_array["select_service"]; ?></label>
                        <select class="form-select" id="inquiryService" name="service_id" required>
                            <option value="">Select a service</option>
                            <?php foreach ($services as $service): ?>
                                <option value="<?php echo htmlspecialchars($service["id"]); ?>"><?php echo htmlspecialchars($service["name"]); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="inquiryName" class="form-label"><?php echo $lang_array["your_name"]; ?></label>
                        <input type="text" class="form-control" id="inquiryName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="inquiryEmail" class="form-label"><?php echo $lang_array["your_email"]; ?></label>
                        <input type="email" class="form-control" id="inquiryEmail" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="inquiryMessage" class="form-label"><?php echo $lang_array["message"]; ?></label>
                        <textarea class="form-control" id="inquiryMessage" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Inquiry</button>
                </form>
            </div>

            <!-- File Upload Handling -->
            <div class="mt-5 p-3 border rounded bg-light">
                <h3><?php echo $lang_array["file_upload"]; ?></h3>
                <form id="file-upload-form" action="#" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="mb-3">
                        <label for="formFile" class="form-label"><?php echo $lang_array["choose_file"]; ?></label>
                        <input class="form-control" type="file" id="formFile" name="upload_file">
                    </div>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </form>
            </div>

        </div>
    </div>
</main>

<?php
// Include footer (assuming footer.php handles closing body and HTML tags)
include_once "../includes/footer.php";
?>

<script>
    // Placeholder for AJAX functionality
    $(document).ready(function() {
        // Example AJAX for contact form submission
        $("#contact-vendor-form").submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: "POST",
                url: "/api/contact_vendor.php", // Placeholder API endpoint
                data: formData,
                success: function(response) {
                    alert("Message sent successfully!");
                    // Handle success (e.g., clear form, show success message)
                },
                error: function(xhr, status, error) {
                    alert("Error sending message.");
                    // Handle error
                }
            });
        });

        // Example AJAX for review submission
        $("#review-submission-form").submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: "POST",
                url: "/api/submit_review.php", // Placeholder API endpoint
                data: formData,
                success: function(response) {
                    alert("Review submitted successfully!");
                    // Handle success
                },
                error: function(xhr, status, error) {
                    alert("Error submitting review.");
                    // Handle error
                }
            });
        });

        // Example AJAX for service inquiry
        $("#service-inquiry-form").submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: "POST",
                url: "/api/inquire_service.php", // Placeholder API endpoint
                data: formData,
                success: function(response) {
                    alert("Inquiry sent successfully!");
                    // Handle success
                },
                error: function(xhr, status, error) {
                    alert("Error sending inquiry.");
                    // Handle error
                }
            });
        });

        // Example AJAX for file upload
        $("#file-upload-form").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "/api/upload_file.php", // Placeholder API endpoint
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    alert("File uploaded successfully!");
                    // Handle success
                },
                error: function(xhr, status, error) {
                    alert("Error uploading file.");
                    // Handle error
                }
            });
        });

        // Placeholder for search and filter functionality
        $("#filter-services").click(function() {
            var searchTerm = $("#service-search").val().toLowerCase();
            $("#services-list .list-group-item").each(function() {
                var serviceName = $(this).find("h5").text().toLowerCase();
                if (serviceName.includes(searchTerm)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Placeholder for pagination (client-side example, server-side would involve AJAX calls)
        $("#reviews-pagination .page-link").click(function(e) {
            e.preventDefault();
            // Simulate loading reviews for a different page
            alert("Loading reviews for page " + $(this).text());
        });
    });
</script>