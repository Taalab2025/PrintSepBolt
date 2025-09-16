<?php
session_start();

// Include database connection and security functions
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Assume user is logged in as a customer with ID 1 for demonstration
// In a real application, this would come from session data
$current_user_id = 1;
$current_user_role = 'customer';

// Handle sending new message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send_message') {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die('CSRF token validation failed.');
    }

    $receiver_id = sanitize_input($_POST['receiver_id']); // Assuming receiver ID is passed
    $subject = sanitize_input($_POST['subject']);
    $message_content = sanitize_input($_POST['message_content']);

    if (empty($receiver_id) || empty($subject) || empty($message_content)) {
        $_SESSION['error_message'] = 'All fields are required.';
    } else {
        // Insert message into database
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, subject, message_content, timestamp) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("iiss", $current_user_id, $receiver_id, $subject, $message_content);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Message sent successfully!';
        } else {
            $_SESSION['error_message'] = 'Failed to send message: ' . $stmt->error;
        }
        $stmt->close();
    }
    header('Location: customer_messages.php');
    exit();
}

// Fetch messages for the current user
$messages = [];
$stmt = $conn->prepare("SELECT m.id, m.sender_id, m.receiver_id, m.subject, m.message_content, m.timestamp, u.username as sender_name
                        FROM messages m
                        JOIN users u ON m.sender_id = u.id
                        WHERE m.receiver_id = ? OR m.sender_id = ?
                        ORDER BY m.timestamp DESC");
$stmt->bind_param("ii", $current_user_id, $current_user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}
$stmt->close();

// Generate a new CSRF token for the form
$csrf_token = generate_csrf_token();

?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Messages - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/customer_messages.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <!-- Navigation will go here -->
        <nav class="navbar">
            <div class="container">
                <a href="#" class="logo">PrintHub</a>
                <ul class="nav-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Products</a></li>
                    <li><a href="#">Orders</a></li>
                    <li><a href="#">Messages</a></li>
                    <li><a href="#">Profile</a></li>
                </ul>
                <div class="lang-switcher">
                    <button id="lang-toggle">العربية</button>
                </div>
            </div>
        </nav>
    </header>

    <main class="container messages-page">
        <h1>Customer Messages</h1>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
        <?php endif; ?>

        <div class="message-center">
            <div class="message-list">
                <?php if (!empty($messages)): ?>
                    <?php foreach ($messages as $msg): ?>
                        <div class="message-item" data-message-id="<?= $msg['id']; ?>">
                            <div class="sender-info">
                                <span class="sender-name"><?= htmlspecialchars($msg['sender_name']); ?></span>
                                <span class="message-date"><?= date('Y-m-d', strtotime($msg['timestamp'])); ?></span>
                            </div>
                            <p class="message-subject"><?= htmlspecialchars($msg['subject']); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No messages found.</p>
                <?php endif; ?>
            </div>
            <div class="message-view">
                <!-- Selected message content will be displayed here dynamically via AJAX -->
                <div class="message-header">
                    <h2 id="message-view-subject">Select a message to view</h2>
                    <p>From: <span id="message-view-sender"></span> <span id="message-view-date"></span></p>
                </div>
                <div class="message-body" id="message-view-content">
                    <p>No message selected.</p>
                </div>
                <div class="message-reply-form">
                    <h3>Reply</h3>
                    <form id="reply-form" method="POST" action="customer_messages.php">
                        <input type="hidden" name="action" value="send_message">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                        <input type="hidden" name="receiver_id" id="reply-receiver-id" value="">
                        <input type="hidden" name="subject" id="reply-subject" value="">
                        <textarea name="message_content" placeholder="Type your message here..." required></textarea>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <!-- Footer will go here -->
        <div class="container">
            <p>&copy; 2025 PrintHub Egypt. All rights reserved.</p>
        </div>
    </footer>

    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/customer_messages.js"></script>
</body>
</html>