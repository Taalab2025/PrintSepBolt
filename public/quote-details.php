<?php
include_once __DIR__ . "/../includes/config.php";
include_once __DIR__ . "/../includes/functions.php";

// Get quote ID from URL
$quoteId = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

// Generate CSRF token
$csrfToken = generateCSRFToken();

// Handle form submission for update (placeholder for now)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "update_quote") {
    if (!validateCSRFToken($_POST["csrf_token"])) {
        $message = $lang_data["csrf_token_mismatch"];
        $message_type = "danger";
    } else {
        // Placeholder for update logic
        // In a real application, you would validate and sanitize inputs, then update the database
        $message = $lang_data["quote_updated_successfully"];
        $message_type = "success";
    }
}

// Fetch quote details
$quote = getQuoteDetails($pdo, $quoteId);

// Fetch quote items
$quoteItems = getQuoteItems($pdo, $quoteId);

// Include header
include_once __DIR__ . "/../includes/header.php";

// Determine text direction based on language
$direction = ($_SESSION["lang"] ?? "en") == "ar" ? "rtl" : "ltr";
?>

<div class="container">
    <?php if (isset($message)): ?>
        <div class="alert alert-<?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <?php if ($quote): ?>
        <div class="card">
            <h2><?php echo $lang_data["quote_details"]; ?> #<?php echo htmlspecialchars($quote["id"]); ?></h2>
            <p><strong><?php echo $lang_data["customer_name"]; ?>:</strong> <?php echo htmlspecialchars($quote["customer_name"]); ?></p>
            <p><strong><?php echo $lang_data["customer_email"]; ?>:</strong> <?php echo htmlspecialchars($quote["customer_email"]); ?></p>
            <p><strong><?php echo $lang_data["status"]; ?>:</strong> <?php echo htmlspecialchars($quote["status"]); ?></p>
            <p><strong><?php echo $lang_data["total_amount"]; ?>:</strong> $<?php echo htmlspecialchars(number_format($quote["total_amount"], 2)); ?></p>
            <p><strong><?php echo $lang_data["created_at"]; ?>:</strong> <?php echo htmlspecialchars($quote["created_at"]); ?></p>

            <h3><?php echo $lang_data["items"]; ?></h3>
            <?php if ($quoteItems): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th><?php echo $lang_data["item_name"]; ?></th>
                                <th><?php echo $lang_data["description"]; ?></th>
                                <th><?php echo $lang_data["quantity"]; ?></th>
                                <th><?php echo $lang_data["unit_price"]; ?></th>
                                <th><?php echo $lang_data["subtotal"]; ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($quoteItems as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item["item_name"]); ?></td>
                                    <td><?php echo htmlspecialchars($item["description"]); ?></td>
                                    <td><?php echo htmlspecialchars($item["quantity"]); ?></td>
                                    <td>$<?php echo htmlspecialchars(number_format($item["unit_price"], 2)); ?></td>
                                    <td>$<?php echo htmlspecialchars(number_format($item["quantity"] * $item["unit_price"], 2)); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No items found for this quote.</p>
            <?php endif; ?>

            <div class="actions" style="margin-top: 20px;">
                <a href="#" class="btn btn-primary" id="editQuoteBtn"><?php echo $lang_data["edit_quote"]; ?></a>
                <a href="#" class="btn btn-danger" id="deleteQuoteBtn" data-confirm-message="<?php echo $lang_data["confirm_delete"]; ?>" data-quote-id="<?php echo $quoteId; ?>" data-csrf-token="<?php echo $csrfToken; ?>"><?php echo $lang_data["delete_quote"]; ?></a>
            </div>
        </div>

        <div id="editQuoteFormContainer" class="card" style="display:none;">
            <h2><?php echo $lang_data["update_quote"]; ?> #<?php echo htmlspecialchars($quote["id"]); ?></h2>
            <form id="updateQuoteForm" action="quote-details.php?id=<?php echo $quoteId; ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                <input type="hidden" name="action" value="update_quote">
                <div class="form-group">
                    <label for="customer_name"><?php echo $lang_data["customer_name"]; ?>:</label>
                    <input type="text" id="customer_name" name="customer_name" class="form-control" value="<?php echo htmlspecialchars($quote["customer_name"]); ?>" required>
                </div>
                <div class="form-group">
                    <label for="customer_email"><?php echo $lang_data["customer_email"]; ?>:</label>
                    <input type="email" id="customer_email" name="customer_email" class="form-control" value="<?php echo htmlspecialchars($quote["customer_email"]); ?>" required>
                </div>
                <div class="form-group">
                    <label for="status"><?php echo $lang_data["status"]; ?>:</label>
                    <select id="status" name="status" class="form-control">
                        <option value="Pending" <?php echo ($quote["status"] == "Pending") ? "selected" : ""; ?>>Pending</option>
                        <option value="Approved" <?php echo ($quote["status"] == "Approved") ? "selected" : ""; ?>>Approved</option>
                        <option value="Completed" <?php echo ($quote["status"] == "Completed") ? "selected" : ""; ?>>Completed</option>
                        <option value="Cancelled" <?php echo ($quote["status"] == "Cancelled") ? "selected" : ""; ?>>Cancelled</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><?php echo $lang_data["save_changes"]; ?></button>
            </form>
        </div>

    <?php else: ?>
        <div class="alert alert-danger">
            <p><?php echo $lang_data["quote_not_found"]; ?></p>
        </div>
    <?php endif; ?>
    <p><a href="index.php" class="btn"><?php echo $lang_data["back_to_home"]; ?></a></p>
</div>

<?php
include_once __DIR__ . "/../includes/footer.php";
?>
