<?php
// Start session and include necessary files
session_start();
require_once __DIR__ . "/../db_connection.php";
require_once __DIR__ . "/../functions.php"; // Assuming a functions.php for common functions like authentication, language switching

// Check if user is logged in and is a customer
if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "customer") {
    header("Location: ../login.php"); // Redirect to login page if not authenticated or not a customer
    exit();
}

$current_lang = $_SESSION["lang"] ?? "en"; // Get current language from session, default to English
$is_rtl = ($current_lang === "ar");

// Placeholder for dynamic content based on language
$page_title = $is_rtl ? "رسائل العملاء" : "Customer Messages";
$welcome_message = $is_rtl ? "مرحباً، " . htmlspecialchars($_SESSION["username"]) : "Welcome, " . htmlspecialchars($_SESSION["username"]);
$inbox_title = $is_rtl ? "صندوق الوارد" : "Inbox";
$new_message_btn = $is_rtl ? "رسالة جديدة" : "New Message";
$search_placeholder = $is_rtl ? "البحث عن رسائل..." : "Search messages...";
$chat_placeholder = $is_rtl ? "اكتب رسالتك هنا..." : "Type your message here...";
$send_btn = $is_rtl ? "إرسال" : "Send";
$attach_file = $is_rtl ? "إرفاق ملف" : "Attach File";

$pdo = getDbConnection();
$user_id = $_SESSION["user_id"];

// Handle AJAX requests
if (isset($_SERVER["HTTP_X_REQUESTED_WITH"]) && strtolower($_SERVER["HTTP_X_REQUESTED_WITH"]) === "xmlhttprequest") {
    header("Content-Type: application/json");

    if (isset($_POST["action"]) && $_POST["action"] === "sendMessage") {
        // CSRF protection
        if (!isset($_POST["csrf_token"]) || !validateCsrfToken($_POST["csrf_token"])) {
            echo json_encode(["success" => false, "message" => "CSRF token validation failed."]);
            exit();
        }

        $receiver_id = filter_var($_POST["receiver_id"], FILTER_VALIDATE_INT);
        $subject = sanitizeInput($_POST["subject"]);
        $message_body = sanitizeInput($_POST["message_body"]);

        if (!$receiver_id || empty($subject) || empty($message_body)) {
            echo json_encode(["success" => false, "message" => "Invalid input."]);
            exit();
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, subject, message_body) VALUES (:sender_id, :receiver_id, :subject, :message_body)");
            $stmt->execute([
                ":sender_id" => $user_id,
                ":receiver_id" => $receiver_id,
                ":subject" => $subject,
                ":message_body" => $message_body
            ]);
            echo json_encode(["success" => true, "message" => "Message sent successfully."]);
        } catch (PDOException $e) {
            error_log("Error sending message: " . $e->getMessage());
            echo json_encode(["success" => false, "message" => "Error sending message."]);
        }
        exit();
    }

    if (isset($_GET["action"]) && $_GET["action"] === "getMessages") {
        $search_query = isset($_GET["search"]) ? "%" . sanitizeInput($_GET["search"]) . "%" : "%";
        $offset = isset($_GET["offset"]) ? filter_var($_GET["offset"], FILTER_VALIDATE_INT) : 0;
        $limit = 10; // Pagination limit

        try {
            $stmt = $pdo->prepare("SELECT m.*, u.username as sender_username, r.username as receiver_username FROM messages m JOIN users u ON m.sender_id = u.id JOIN users r ON m.receiver_id = r.id WHERE (m.sender_id = :user_id OR m.receiver_id = :user_id) AND (m.subject LIKE :search_query OR m.message_body LIKE :search_query OR u.username LIKE :search_query) ORDER BY m.created_at DESC LIMIT :limit OFFSET :offset");
            $stmt->bindValue(":user_id", $user_id, PDO::PARAM_INT);
            $stmt->bindValue(":search_query", $search_query, PDO::PARAM_STR);
            $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
            $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
            $stmt->execute();
            $messages = $stmt->fetchAll();

            // Get total count for pagination
            $count_stmt = $pdo->prepare("SELECT COUNT(*) FROM messages m JOIN users u ON m.sender_id = u.id JOIN users r ON m.receiver_id = r.id WHERE (m.sender_id = :user_id OR m.receiver_id = :user_id) AND (m.subject LIKE :search_query OR m.message_body LIKE :search_query OR u.username LIKE :search_query)");
            $count_stmt->bindValue(":user_id", $user_id, PDO::PARAM_INT);
            $count_stmt->bindValue(":search_query", $search_query, PDO::PARAM_STR);
            $count_stmt->execute();
            $total_messages = $count_stmt->fetchColumn();

            echo json_encode(["success" => true, "messages" => $messages, "total" => $total_messages, "limit" => $limit, "offset" => $offset]);
        } catch (PDOException $e) {
            error_log("Error fetching messages: " . $e->getMessage());
            echo json_encode(["success" => false, "message" => "Error fetching messages."]);
        }
        exit();
    }

    if (isset($_GET["action"]) && $_GET["action"] === "getMessageDetails") {
        $message_id = filter_var($_GET["message_id"], FILTER_VALIDATE_INT);

        if (!$message_id) {
            echo json_encode(["success" => false, "message" => "Invalid message ID."]);
            exit();
        }

        try {
            $stmt = $pdo->prepare("SELECT m.*, u.username as sender_username, r.username as receiver_username FROM messages m JOIN users u ON m.sender_id = u.id JOIN users r ON m.receiver_id = r.id WHERE m.id = :message_id AND (m.sender_id = :user_id OR m.receiver_id = :user_id)");
            $stmt->execute([":message_id" => $message_id, ":user_id" => $user_id]);
            $message_details = $stmt->fetch();

            if ($message_details) {
                // Mark message as read if the current user is the receiver
                if ($message_details["receiver_id"] == $user_id && !$message_details["is_read"]) {
                    $update_stmt = $pdo->prepare("UPDATE messages SET is_read = TRUE WHERE id = :message_id");
                    $update_stmt->execute([":message_id" => $message_id]);
                    $message_details["is_read"] = true; // Update in current data
                }
                echo json_encode(["success" => true, "message" => $message_details]);
            } else {
                echo json_encode(["success" => false, "message" => "Message not found or unauthorized."]);
            }
        } catch (PDOException $e) {
            error_log("Error fetching message details: " . $e->getMessage());
            echo json_encode(["success" => false, "message" => "Error fetching message details."]);
        }
        exit();
    }
}

// Initial load of messages for the customer
$initial_messages = [];
$total_messages_count = 0;
$messages_per_page = 10;
$current_page = isset($_GET["page"]) ? filter_var($_GET["page"], FILTER_VALIDATE_INT) : 1;
$offset = ($current_page - 1) * $messages_per_page;
$search_query_param = isset($_GET["search"]) ? sanitizeInput($_GET["search"]) : "";
$search_query_like = "%" . $search_query_param . "%";

try {
    $stmt = $pdo->prepare("SELECT m.*, u.username as sender_username, r.username as receiver_username FROM messages m JOIN users u ON m.sender_id = u.id JOIN users r ON m.receiver_id = r.id WHERE (m.sender_id = :user_id OR m.receiver_id = :user_id) AND (m.subject LIKE :search_query OR m.message_body LIKE :search_query OR u.username LIKE :search_query) ORDER BY m.created_at DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(":user_id", $user_id, PDO::PARAM_INT);
    $stmt->bindValue(":search_query", $search_query_like, PDO::PARAM_STR);
    $stmt->bindValue(":limit", $messages_per_page, PDO::PARAM_INT);
    $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
    $stmt->execute();
    $initial_messages = $stmt->fetchAll();

    $count_stmt = $pdo->prepare("SELECT COUNT(*) FROM messages m JOIN users u ON m.sender_id = u.id JOIN users r ON m.receiver_id = r.id WHERE (m.sender_id = :user_id OR m.receiver_id = :user_id) AND (m.subject LIKE :search_query OR m.message_body LIKE :search_query OR u.username LIKE :search_query)");
    $count_stmt->bindValue(":user_id", $user_id, PDO::PARAM_INT);
    $count_stmt->bindValue(":search_query", $search_query_like, PDO::PARAM_STR);
    $count_stmt->execute();
    $total_messages_count = $count_stmt->fetchColumn();

} catch (PDOException $e) {
    error_log("Error fetching initial messages: " . $e->getMessage());
    // Handle error gracefully
}

$total_pages = ceil($total_messages_count / $messages_per_page);

// For demonstration, let\'s assume the first message is selected by default if any exist
$selected_message_id = null;
if (!empty($initial_messages)) {
    $selected_message_id = $initial_messages[0]["id"];
}

$csrf_token = generateCsrfToken();

?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $is_rtl ? "rtl" : "ltr"; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="<?php echo $is_rtl ? "ar" : ""; ?>">
    <!-- Header -->
    <header class="header">
        <div class="container">
            <a href="../public/index.php" class="logo">
                <img src="../assets/images/logo.png" alt="PrintHub Egypt Logo">
                PrintHub Egypt
            </a>
            <nav class="nav-menu">
                <a href="../public/index.php"><?php echo $is_rtl ? "الرئيسية" : "Home"; ?></a>
                <a href="../public/services.php"><?php echo $is_rtl ? "الخدمات" : "Services"; ?></a>
                <a href="../public/vendors.php"><?php echo $is_rtl ? "البائعون" : "Vendors"; ?></a>
                <a href="../public/about.php"><?php echo $is_rtl ? "عنا" : "About"; ?></a>
                <a href="../public/contact.php"><?php echo $is_rtl ? "اتصل بنا" : "Contact"; ?></a>
            </nav>
            <div class="header-actions">
                <div class="lang-switcher">
                    <span class="<?php echo ($current_lang === "en") ? "active" : ""; ?>" onclick="switchLanguage("en")">EN</span>
                    <span class="<?php echo ($current_lang === "ar") ? "active" : ""; ?>" onclick="switchLanguage("ar")">عربي</span>
                </div>
                <?php if (isset($_SESSION["user_id"])): ?>
                    <a href="../customer/dashboard.php" class="btn btn-primary btn-sm"><i class="fas fa-user"></i> <?php echo $welcome_message; ?></a>
                    <a href="../logout.php" class="btn btn-outline btn-sm"><i class="fas fa-sign-out-alt"></i> <?php echo $is_rtl ? "تسجيل الخروج" : "Logout"; ?></a>
                <?php else: ?>
                    <a href="../login.php" class="btn btn-primary btn-sm"><?php echo $is_rtl ? "تسجيل الدخول" : "Login"; ?></a>
                    <a href="../register.php" class="btn btn-secondary btn-sm"><?php echo $is_rtl ? "التسجيل" : "Register"; ?></a>
                <?php endif; ?>
                <button class="mobile-menu-toggle"><i class="fas fa-bars"></i></button>
            </div>
        </div>
    </header>

    <main class="dashboard-layout container mt-xl">
        <!-- Sidebar (similar to dashboard.php) -->
        <aside class="dashboard-sidebar">
            <div class="user-info">
                <img src="https://via.placeholder.com/50" alt="User Avatar" class="user-avatar">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION["username"]); ?></span>
            </div>
            <nav class="dashboard-nav">
                <ul>
                    <li><a href="dashboard.php"><i class="fas fa-tachometer-alt icon"></i> <?php echo $is_rtl ? "لوحة التحكم" : "Dashboard"; ?></a></li>
                    <li><a href="orders.php"><i class="fas fa-shopping-cart icon"></i> <?php echo $is_rtl ? "طلباتي" : "My Orders"; ?></a></li>
                    <li><a href="messages.php" class="active"><i class="fas fa-envelope icon"></i> <?php echo $is_rtl ? "الرسائل" : "Messages"; ?></a></li>
                    <li><a href="settings.php"><i class="fas fa-cog icon"></i> <?php echo $is_rtl ? "الإعدادات" : "Settings"; ?></a></li>
                    <li><a href="../logout.php"><i class="fas fa-sign-out-alt icon"></i> <?php echo $is_rtl ? "تسجيل الخروج" : "Logout"; ?></a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <section class="dashboard-main-content">
            <div class="dashboard-header">
                <h1 class="dashboard-title"><?php echo $page_title; ?></h1>
                <div class="dashboard-actions">
                    <button class="btn btn-primary btn-sm" id="new-message-btn"><i class="fas fa-plus"></i> <?php echo $new_message_btn; ?></button>
                </div>
            </div>

            <div class="messages-container">
                <!-- Message Sidebar -->
                <div class="message-sidebar">
                    <div class="message-sidebar-header">
                        <h3><?php echo $inbox_title; ?></h3>
                        <button class="btn btn-sm btn-outline" id="refresh-messages-btn"><i class="fas fa-sync-alt"></i></button>
                    </div>
                    <div class="message-search">
                        <input type="text" class="form-control" placeholder="<?php echo $search_placeholder; ?>" id="message-search-input" value="<?php echo htmlspecialchars($search_query_param); ?>">
                    </div>
                    <div class="message-list" id="message-list">
                        <?php if (!empty($initial_messages)): ?>
                            <?php foreach ($initial_messages as $msg): ?>
                                <div class="message-item <?php echo ($selected_message_id === $msg["id"]) ? "active" : ""; ?> <?php echo ($msg["receiver_id"] == $user_id && !$msg["is_read"]) ? "unread" : ""; ?>" data-message-id="<?php echo $msg["id"]; ?>">
                                    <img src="https://via.placeholder.com/40" alt="Avatar" class="avatar">
                                    <div class="message-item-content">
                                        <div class="message-item-header">
                                            <span class="message-item-sender"><?php echo htmlspecialchars($msg["sender_username"]); ?></span>
                                            <span class="message-item-time"><?php echo date("M d, H:i", strtotime($msg["created_at"])); ?></span>
                                        </div>
                                        <div class="message-item-subject"><?php echo htmlspecialchars($msg["subject"]); ?></div>
                                        <div class="message-item-preview"><?php echo htmlspecialchars(substr($msg["message_body"], 0, 50)); ?>...</div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="message-empty-state">
                                <i class="fas fa-inbox icon"></i>
                                <h4><?php echo $is_rtl ? "لا توجد رسائل" : "No Messages Yet"; ?></h4>
                                <p><?php echo $is_rtl ? "صندوق الوارد الخاص بك فارغ." : "Your inbox is empty."; ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <!-- Pagination for message list -->
                    <div class="pagination">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($search_query_param); ?>" class="pagination-item <?php echo ($i == $current_page) ? "active" : ""; ?>"><?php echo $i; ?></a>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Main Chat Area -->
                <div class="message-main-chat <?php echo ($selected_message_id) ? "active" : ""; ?>" id="main-chat-area">
                    <?php if ($selected_message_id): ?>
                        <div class="chat-header" id="chat-header">
                            <!-- Content will be loaded via AJAX -->
                        </div>
                        <div class="chat-body" id="chat-body">
                            <!-- Messages will be loaded via AJAX -->
                        </div>
                        <div class="chat-footer">
                            <div class="form-group w-full relative">
                                <input type="text" class="form-control" placeholder="<?php echo $chat_placeholder; ?>" id="chat-message-input">
                                <button class="chat-attachment-btn" id="attach-file-btn"><i class="fas fa-paperclip"></i></button>
                                <input type="file" id="attachment-input" style="display: none;">
                            </div>
                            <button class="btn btn-primary" id="send-message-btn"><i class="fas fa-paper-plane"></i> <?php echo $send_btn; ?></button>
                        </div>
                    <?php else: ?>
                        <div class="message-empty-state">
                            <i class="fas fa-comments icon"></i>
                            <h4><?php echo $is_rtl ? "حدد محادثة" : "Select a Conversation"; ?></h4>
                            <p><?php echo $is_rtl ? "حدد محادثة من الشريط الجانبي لعرض الرسائل." : "Select a conversation from the sidebar to view messages."; ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-section">
                <h4><?php echo $is_rtl ? "روابط سريعة" : "Quick Links"; ?></h4>
                <ul>
                    <li><a href="../public/index.php"><?php echo $is_rtl ? "الرئيسية" : "Home"; ?></a></li>
                    <li><a href="../public/services.php"><?php echo $is_rtl ? "الخدمات" : "Services"; ?></a></li>
                    <li><a href="../public/about.php"><?php echo $is_rtl ? "عنا" : "About"; ?></a></li>
                    <li><a href="../public/contact.php"><?php echo $is_rtl ? "اتصل بنا" : "Contact"; ?></a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4><?php echo $is_rtl ? "خدماتنا" : "Our Services"; ?></h4>
                <ul>
                    <li><a href="#"><?php echo $is_rtl ? "بطاقات العمل" : "Business Cards"; ?></a></li>
                    <li><a href="#"><?php echo $is_rtl ? "الكتيبات والنشرات" : "Brochures & Flyers"; ?></a></li>
                    <li><a href="#"><?php echo $is_rtl ? "اللافتات واللوحات" : "Banners & Signs"; ?></a></li>
                    <li><a href="#"><?php echo $is_rtl ? "التعبئة والتغليف" : "Packaging & Boxes"; ?></a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4><?php echo $is_rtl ? "تواصل معنا" : "Contact Us"; ?></h4>
                <p><?php echo $is_rtl ? "123 شارع النيل، القاهرة، مصر" : "123 Nile Street, Cairo, Egypt"; ?></p>
                <p><?php echo $is_rtl ? "البريد الإلكتروني: info@printhub.com" : "Email: info@printhub.com"; ?></p>
                <p><?php echo $is_rtl ? "الهاتف: +20 123 456 7890" : "Phone: +20 123 456 7890"; ?></p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h4><?php echo $is_rtl ? "عن PrintHub" : "About PrintHub"; ?></h4>
                <p><?php echo $is_rtl ? "PrintHub مصر هي بوابتك لخدمات الطباعة عالية الجودة. نحن نربطك بأفضل البائعين لجميع احتياجات الطباعة الخاصة بك." : "PrintHub Egypt is your gateway to quality printing services. We connect you with the best vendors for all your printing needs."; ?></p>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?php echo date("Y"); ?> PrintHub Egypt. <?php echo $is_rtl ? "جميع الحقوق محفوظة." : "All rights reserved."; ?>
        </div>
    </footer>

    <script>
        const currentUserId = <?php echo json_encode($user_id); ?>;
        const csrfToken = <?php echo json_encode($csrf_token); ?>;
        const isRtl = <?php echo json_encode($is_rtl); ?>;

        function switchLanguage(lang) {
            window.location.href = `?lang=${lang}`;
        }

        document.addEventListener("DOMContentLoaded", function() {
            const messageListContainer = document.getElementById("message-list");
            const mainChatArea = document.getElementById("main-chat-area");
            const chatHeader = document.getElementById("chat-header");
            const chatBody = document.getElementById("chat-body");
            const chatMessageInput = document.getElementById("chat-message-input");
            const sendMessageBtn = document.getElementById("send-message-btn");
            const messageSearchInput = document.getElementById("message-search-input");
            const refreshMessagesBtn = document.getElementById("refresh-messages-btn");
            const attachFileBtn = document.getElementById("attach-file-btn");
            const attachmentInput = document.getElementById("attachment-input");

            let selectedMessageId = <?php echo json_encode($selected_message_id); ?>;

            // Function to fetch and display messages
            async function fetchMessages(search = "", page = 1) {
                const response = await fetch(`messages.php?action=getMessages&search=${search}&page=${page}`);
                const data = await response.json();

                if (data.success) {
                    messageListContainer.innerHTML = ""; // Clear current list
                    if (data.messages.length > 0) {
                        data.messages.forEach(msg => {
                            const messageItem = document.createElement("div");
                            messageItem.classList.add("message-item");
                            if (msg.id == selectedMessageId) {
                                messageItem.classList.add("active");
                            }
                            if (msg.receiver_id == currentUserId && !msg.is_read) {
                                messageItem.classList.add("unread");
                            }
                            messageItem.dataset.messageId = msg.id;
                            messageItem.innerHTML = `
                                <img src="https://via.placeholder.com/40" alt="Avatar" class="avatar">
                                <div class="message-item-content">
                                    <div class="message-item-header">
                                        <span class="message-item-sender">${msg.sender_username}</span>
                                        <span class="message-item-time">${new Date(msg.created_at).toLocaleString("en-US", { month: "short", day: "numeric", hour: "2-digit", minute: "2-digit" })}</span>
                                    </div>
                                    <div class="message-item-subject">${msg.subject}</div>
                                    <div class="message-item-preview">${msg.message_body.substring(0, 50)}...</div>
                                </div>
                            `;
                            messageListContainer.appendChild(messageItem);
                        });
                        attachMessageItemListeners();
                    } else {
                        messageListContainer.innerHTML = `
                            <div class="message-empty-state">
                                <i class="fas fa-inbox icon"></i>
                                <h4>${isRtl ? "لا توجد رسائل" : "No Messages Yet"}</h4>
                                <p>${isRtl ? "صندوق الوارد الخاص بك فارغ." : "Your inbox is empty."}</p>
                            </div>
                        `;
                    }
                    updatePagination(data.total, data.limit, page, search);
                } else {
                    console.error("Error fetching messages:", data.message);
                }
            }

            // Function to update pagination links
            function updatePagination(total, limit, currentPage, search) {
                const totalPages = Math.ceil(total / limit);
                const paginationDiv = document.querySelector(".pagination");
                paginationDiv.innerHTML = "";

                for (let i = 1; i <= totalPages; i++) {
                    const pageLink = document.createElement("a");
                    pageLink.href = `?page=${i}&search=${encodeURIComponent(search)}`;
                    pageLink.classList.add("pagination-item");
                    if (i === currentPage) {
                        pageLink.classList.add("active");
                    }
                    pageLink.textContent = i;
                    paginationDiv.appendChild(pageLink);
                }
            }

            // Function to fetch and display message details
            async function fetchMessageDetails(messageId) {
                const response = await fetch(`messages.php?action=getMessageDetails&message_id=${messageId}`);
                const data = await response.json();

                if (data.success) {
                    const msg = data.message;
                    chatHeader.innerHTML = `
                        <img src="https://via.placeholder.com/45" alt="Avatar" class="avatar">
                        <span class="chat-title">${msg.sender_username}</span>
                    `;
                    chatBody.innerHTML = `
                        <div class="chat-message ${msg.sender_id == currentUserId ? "sent" : "received"}">
                            <div class="chat-message-bubble">
                                ${msg.message_body}
                                <div class="chat-message-time">${new Date(msg.created_at).toLocaleString("en-US", { hour: "2-digit", minute: "2-digit" })}</div>
                            </div>
                        </div>
                    `;
                    chatBody.scrollTop = chatBody.scrollHeight; // Scroll to bottom
                    mainChatArea.classList.add("active"); // Show chat area on mobile

                    // Remove unread class if it was an unread message for the current user
                    const messageItem = document.querySelector(`.message-item[data-message-id="${messageId}"]`);
                    if (messageItem) {
                        messageItem.classList.remove("unread");
                    }

                } else {
                    console.error("Error fetching message details:", data.message);
                    chatHeader.innerHTML = "";
                    chatBody.innerHTML = `
                        <div class="message-empty-state">
                            <i class="fas fa-comments icon"></i>
                            <h4>${isRtl ? "خطأ" : "Error"}</h4>
                            <p>${isRtl ? "تعذر تحميل الرسالة." : "Could not load message."}</p>
                        </div>
                    `;
                }
            }

            // Attach event listeners to message items
            function attachMessageItemListeners() {
                document.querySelectorAll(".message-item").forEach(item => {
                    item.addEventListener("click", function() {
                        document.querySelectorAll(".message-item").forEach(i => i.classList.remove("active"));
                        this.classList.add("active");
                        selectedMessageId = this.dataset.messageId;
                        fetchMessageDetails(selectedMessageId);
                    });
                });
            }

            // Initial load
            attachMessageItemListeners();
            if (selectedMessageId) {
                fetchMessageDetails(selectedMessageId);
            }

            // Send message functionality
            sendMessageBtn.addEventListener("click", async function() {
                const messageBody = chatMessageInput.value.trim();
                if (!messageBody || !selectedMessageId) return;

                // In a real scenario, you would get the receiver_id from the selected conversation
                // For this example, we\'ll assume the receiver is the sender of the selected message
                // This needs to be improved to handle new conversations or replies correctly
                const currentSelectedMessage = <?php echo json_encode($initial_messages[0] ?? null); ?>; // This is a hack, needs proper dynamic selection
                let receiverId = null;
                if (currentSelectedMessage) {
                    receiverId = (currentSelectedMessage.sender_id == currentUserId) ? currentSelectedMessage.receiver_id : currentSelectedMessage.sender_id;
                }

                if (!receiverId) {
                    alert("Please select a conversation to send a message.");
                    return;
                }

                const formData = new FormData();
                formData.append("action", "sendMessage");
                formData.append("receiver_id", receiverId);
                formData.append("subject", "Re: " + chatHeader.querySelector(".chat-title").textContent); // Simplified subject
                formData.append("message_body", messageBody);
                formData.append("csrf_token", csrfToken);

                // Handle file attachment if any
                if (attachmentInput.files.length > 0) {
                    formData.append("attachment", attachmentInput.files[0]);
                }

                const response = await fetch("messages.php", {
                    method: "POST",
                    body: formData
                });
                const data = await response.json();

                if (data.success) {
                    chatMessageInput.value = "";
                    attachmentInput.value = ""; // Clear file input
                    fetchMessages(messageSearchInput.value, <?php echo $current_page; ?>); // Refresh message list
                    fetchMessageDetails(selectedMessageId); // Refresh chat area
                } else {
                    alert(data.message);
                }
            });

            // Search functionality
            messageSearchInput.addEventListener("keyup", function(event) {
                if (event.key === "Enter") {
                    fetchMessages(this.value, 1);
                }
            });

            refreshMessagesBtn.addEventListener("click", function() {
                fetchMessages(messageSearchInput.value, <?php echo $current_page; ?>);
            });

            // Attach file functionality
            attachFileBtn.addEventListener("click", function() {
                attachmentInput.click();
            });

            attachmentInput.addEventListener("change", function() {
                if (this.files.length > 0) {
                    alert(`${isRtl ? "تم تحديد الملف:" : "File selected:"} ${this.files[0].name}`);
                    // You might want to display the file name next to the button
                }
            });

            // Mobile menu toggle
            const mobileMenuToggle = document.querySelector(".mobile-menu-toggle");
            const navMenu = document.querySelector(".nav-menu");
            const dashboardSidebar = document.querySelector(".dashboard-sidebar");

            if (mobileMenuToggle) {
                mobileMenuToggle.addEventListener("click", function() {
                    navMenu.classList.toggle("active");
                    dashboardSidebar.classList.toggle("open");
                });
            }

            // Close mobile menu/sidebar when clicking outside
            document.addEventListener("click", function(event) {
                if (!navMenu.contains(event.target) && !mobileMenuToggle.contains(event.target) && navMenu.classList.contains("active")) {
                    navMenu.classList.remove("active");
                }
                if (!dashboardSidebar.contains(event.target) && !mobileMenuToggle.contains(event.target) && dashboardSidebar.classList.contains("open")) {
                    dashboardSidebar.classList.remove("open");
                }
            });

            // Initial scroll to bottom of chat if a message is selected
            if (chatBody) {
                chatBody.scrollTop = chatBody.scrollHeight;
            }
        });
    </script>
</body>
</html>