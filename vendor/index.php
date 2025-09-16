<?php
require_once __DIR__ . "/../../app/Controllers/SubscriptionController.php";
require_once __DIR__ . "/../../app/Core/Session.php";

use App\Controllers\SubscriptionController;
use App\Core\Session;

Session::init();
$controller = new SubscriptionController();
$controller->index();

$csrf_token = Session::generateCsrfToken();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrintHub Egypt - Vendor Subscription</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/vendor-subscription.css">
    <link rel="stylesheet" href="../assets/css/rtl.css" disabled>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">PrintHub Egypt</div>
            <nav>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Login</a></li>
                    <li><a href="#" id="lang-switcher">العربية</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <section class="hero">
                <h1>Manage Your PrintHub Subscription</h1>
                <p>Choose the plan that best fits your business needs and elevate your printing business.</p>
            </section>

            <section class="subscription-plans">
                <h2>Our Flexible Subscription Plans</h2>
                <div class="plan-cards">
                    <!-- Plan cards will be dynamically loaded here by JavaScript -->
                </div>
            </section>

            <section class="current-subscription">
                <h2>Your Current Subscription Status</h2>
                <?php if ($current_subscription): ?>
                    <p>You are currently on the <strong><?php echo htmlspecialchars($current_subscription->plan_name); ?> Plan</strong>. Next billing date: <?php echo htmlspecialchars($current_subscription->next_billing_date); ?>.</p>
                    <button>Upgrade or Downgrade Your Plan</button>
                <?php else: ?>
                    <p>You do not have an active subscription. Choose a plan to get started!</p>
                    <button>View Plans</button>
                <?php endif; ?>
            </section>

            <section class="form-container">
                <h2>Update Your Subscription Details</h2>
                <form action="process_subscription.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="form-group">
                        <label for="plan_selection">Select New Plan:</label>
                        <select id="plan_selection" name="plan_selection">
                            <?php foreach ($subscription_plans as $plan): ?>
                                <option value="<?php echo htmlspecialchars($plan->id); ?>"
                                    <?php echo ($current_subscription && $current_subscription->plan_id == $plan->id) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($plan->name); ?> ($<?php echo htmlspecialchars($plan->price); ?>/month)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="billing_address">Billing Address:</label>
                        <textarea id="billing_address" name="billing_address" rows="3"><?php echo htmlspecialchars($current_subscription->billing_address ?? '123 Main St, Anytown, Egypt'); ?></textarea>
                    </div>
                    <div class="form-group">
                        <button type="submit">Save Changes</button>
                    </div>
                </form>
            </section>

            <section class="file-upload-section">
                <h2>Upload Supporting Documents</h2>
                <form id="fileUploadForm" action="api/upload.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="form-group">
                        <label for="document_upload">Choose File:</label>
                        <input type="file" id="document_upload" name="file">
                    </div>
                    <div class="form-group">
                        <button type="submit">Upload Document</button>
                    </div>
                    <div id="uploadStatus"></div>
                </form>
            </section>

            <section class="dashboard-overview">
                <h2>Subscription Dashboard & Statistics</h2>
                <div class="dashboard-widgets">
                    <div class="widget"><h3>Monthly Orders</h3><p><?php echo htmlspecialchars($dashboard_stats["monthly_orders"]); ?></p></div>
                    <div class="widget"><h3>Revenue Generated</h3><p><?php echo htmlspecialchars($dashboard_stats["revenue_generated"]); ?></p></div>
                    <div class="widget"><h3>Active Listings</h3><p><?php echo htmlspecialchars($dashboard_stats["active_listings"]); ?></p></div>
                    <div class="widget"><h3>Support Tickets</h3><p><?php echo htmlspecialchars($dashboard_stats["support_tickets"]); ?></p></div>
                </div>
            </section>

            <section>
                <h2>Transaction History</h2>
                <div class="data-table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($transaction_history)): ?>
                                <?php foreach ($transaction_history as $transaction): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($transaction->transaction_date); ?></td>
                                        <td><?php echo htmlspecialchars($transaction->description); ?></td>
                                        <td>$<?php echo htmlspecialchars($transaction->amount); ?></td>
                                        <td><?php echo htmlspecialchars($transaction->status); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4">No transaction history available.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 PrintHub Egypt. All rights reserved.</p>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/vendor-subscription.js"></script>
    <script>
        document.getElementById("lang-switcher").addEventListener("click", function(e) {
            e.preventDefault();
            const rtlLink = document.querySelector("link[href=\"../assets/css/rtl.css\"]");
            if (document.documentElement.lang === "en") {
                document.documentElement.lang = "ar";
                document.body.classList.add("rtl");
                rtlLink.disabled = false;
                this.textContent = "English";
            } else {
                document.documentElement.lang = "en";
                document.body.classList.remove("rtl");
                rtlLink.disabled = true;
                this.textContent = "العربية";
            }
        });

        // File upload AJAX
        document.getElementById("fileUploadForm").addEventListener("submit", function(e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            const uploadStatus = document.getElementById("uploadStatus");

            uploadStatus.innerHTML = "Uploading...";

            fetch(form.action, {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    uploadStatus.innerHTML = `<span style="color: green;">${data.message}</span>`;
                    form.reset();
                } else {
                    uploadStatus.innerHTML = `<span style="color: red;">${data.message}</span>`;
                }
            })
            .catch(error => {
                console.error("Error during file upload:", error);
                uploadStatus.innerHTML = `<span style="color: red;">An error occurred during upload.</span>`;
            });
        });
    </script>
</body>
</html>