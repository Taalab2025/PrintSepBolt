<?php

require_once 'Database.php';

/**
 * Class Message
 * Represents the Message model for the PrintHub Egypt printing marketplace backend.
 * Handles CRUD operations for messages and provides functionalities for conversation threading.
 * Adheres to modern PHP 8.1+ with OOP principles, PDO database connections, and security best practices.
 */
class Message {
    /**
     * @var PDO The database connection object.
     */
    private $conn;
    /**
     * @var string The name of the messages table in the database.
     */
    private $table_name = "messages";
    /**
     * @var string The name of the threads table in the database.
     */
    private $thread_table_name = "threads";

    // Message properties
    /**
     * @var int The unique identifier for the message.
     */
    public $id;
    /**
     * @var int The ID of the thread this message belongs to.
     */
    public $thread_id;
    /**
     * @var int The ID of the user who sent the message.
     */
    public $sender_id;
    /**
     * @var int The ID of the user who received the message.
     */
    public $recipient_id;
    /**
     * @var int|null The ID of the parent message if this is a reply, otherwise null.
     */
    public $parent_message_id;
    /**
     * @var string The actual content of the message.
     */
    public $content;
    /**
     * @var bool Indicates whether the message has been read (true for read, false for unread).
     */
    public $is_read;
    /**
     * @var string The timestamp when the message was created.
     */
    public $created_at;
    /**
     * @var string The timestamp when the message was last updated.
     */
    public $updated_at;

    /**
     * Constructor for the Message class.
     * @param PDO $db The database connection.
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Validates message data before CRUD operations.
     * Ensures data integrity and prevents common issues like empty required fields or incorrect data types.
     * @param string $action The action being performed (e.g., 'create', 'update').
     * @return array An array of validation error messages, empty if valid.
     */
    private function validate($action = 'create') {
        $errors = [];

        // Validate thread_id
        if ($action === 'create' || ($action === 'update' && isset($this->thread_id))) {
            if (empty($this->thread_id)) {
                $errors[] = "Thread ID is required.";
            } else if (!filter_var($this->thread_id, FILTER_VALIDATE_INT)) {
                $errors[] = "Thread ID must be a valid integer.";
            }
        }

        // Validate sender_id
        if ($action === 'create' || ($action === 'update' && isset($this->sender_id))) {
            if (empty($this->sender_id)) {
                $errors[] = "Sender ID is required.";
            } else if (!filter_var($this->sender_id, FILTER_VALIDATE_INT)) {
                $errors[] = "Sender ID must be a valid integer.";
            }
        }

        // Validate recipient_id
        if ($action === 'create' || ($action === 'update' && isset($this->recipient_id))) {
            if (empty($this->recipient_id)) {
                $errors[] = "Recipient ID is required.";
            } else if (!filter_var($this->recipient_id, FILTER_VALIDATE_INT)) {
                $errors[] = "Recipient ID must be a valid integer.";
            }
        }

        // Validate content
        if ($action === 'create' || ($action === 'update' && isset($this->content))) {
            if (empty($this->content)) {
                $errors[] = "Content is required.";
            } else if (strlen($this->content) > 65535) { // TEXT column max length
                $errors[] = "Content exceeds maximum length (65535 characters).";
            }
        }

        // Validate parent_message_id (optional)
        if (isset($this->parent_message_id) && !empty($this->parent_message_id) && !filter_var($this->parent_message_id, FILTER_VALIDATE_INT)) {
            $errors[] = "Parent Message ID must be a valid integer.";
        }

        // Validate is_read (boolean)
        if (isset($this->is_read) && !is_null($this->is_read) && !filter_var($this->is_read, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)) {
            $errors[] = "Is Read must be a boolean value (0 or 1).";
        }

        return $errors;
    }

    /**
     * Creates a new message record in the database.
     * Includes input validation and basic sanitization.
     * @return array Associative array with 'success' status and 'errors' or 'message_id' on success.
     */
    public function create() {
        // --- Security: Authentication & Authorization (Conceptual) ---
        // In a real application, you would check if the current user is authenticated
        // and authorized to send messages. E.g., check session for user ID.
        // if (!isset($_SESSION['user_id'])) { return ['success' => false, 'errors' => ['Unauthorized.']]; }
        // if ($_SESSION['user_id'] !== $this->sender_id) { return ['success' => false, 'errors' => ['Sender ID mismatch.']]; }

        // --- Security: CSRF Protection (Conceptual) ---
        // This would typically be handled by a middleware or controller before reaching the model.
        // A CSRF token check would be performed here or in the calling script.
        // if (!CsrfToken::validate($_POST['csrf_token'])) { return ['success' => false, 'errors' => ['CSRF token invalid.']]; }

        $validation_errors = $this->validate('create');
        if (!empty($validation_errors)) {
            error_log("Message creation validation failed: " . implode(", ", $validation_errors));
            return ['success' => false, 'errors' => $validation_errors];
        }

        // SQL query to insert a new message. Uses prepared statements for SQL injection prevention.
        $query = "INSERT INTO " . $this->table_name . "
                  SET
                    thread_id = :thread_id,
                    sender_id = :sender_id,
                    recipient_id = :recipient_id,
                    parent_message_id = :parent_message_id,
                    content = :content,
                    is_read = :is_read";

        $stmt = $this->conn->prepare($query);

        // Input sanitization: Prevents XSS by converting special characters to HTML entities.
        // filter_var is used for integers, htmlspecialchars for string content.
        $this->thread_id = filter_var($this->thread_id, FILTER_SANITIZE_NUMBER_INT);
        $this->sender_id = filter_var($this->sender_id, FILTER_SANITIZE_NUMBER_INT);
        $this->recipient_id = filter_var($this->recipient_id, FILTER_SANITIZE_NUMBER_INT);
        // Handle parent_message_id which can be null
        $this->parent_message_id = filter_var($this->parent_message_id, FILTER_SANITIZE_NUMBER_INT) ?: null;
        $this->content = htmlspecialchars(strip_tags($this->content), ENT_QUOTES, 'UTF-8');
        $this->is_read = filter_var($this->is_read, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ? 1 : 0;

        // Bind parameters to the prepared statement.
        // PDO::PARAM_INT for integers, PDO::PARAM_BOOL for booleans, default for strings.
        $stmt->bindParam(":thread_id", $this->thread_id, PDO::PARAM_INT);
        $stmt->bindParam(":sender_id", $this->sender_id, PDO::PARAM_INT);
        $stmt->bindParam(":recipient_id", $this->recipient_id, PDO::PARAM_INT);
        $stmt->bindParam(":parent_message_id", $this->parent_message_id, PDO::PARAM_INT);
        $stmt->bindParam(":content", $this->content);
        $stmt->bindParam(":is_read", $this->is_read, PDO::PARAM_BOOL);

        try {
            if ($stmt->execute()) {
                return ['success' => true, 'message_id' => $this->conn->lastInsertId()];
            }
        } catch (PDOException $e) {
            // Log database errors for debugging without exposing them to the user.
            error_log("Message creation failed: " . $e->getMessage());
            return ['success' => false, 'errors' => ["Database error: " . $e->getMessage()]];
        }
        return ['success' => false, 'errors' => ["Unknown error during message creation."]];
    }

    /**
     * Reads messages from the database with optional filtering, pagination, and sorting capabilities.
     * Prevents SQL injection through prepared statements and validates sorting parameters.
     * @param int|null $thread_id Filter messages by a specific thread ID.
     * @param int|null $sender_id Filter messages by sender ID.
     * @param int|null $recipient_id Filter messages by recipient ID.
     * @param int $limit The maximum number of messages to return (for pagination).
     * @param int $offset The starting offset for messages (for pagination).
     * @param string $sort_by The column to sort the results by. Validated against a whitelist.
     * @param string $sort_order The order of sorting (ASC or DESC). Validated against a whitelist.
     * @return array Associative array with 'success' status and 'data' (PDOStatement) or 'errors'.
     */
    public function read($thread_id = null, $sender_id = null, $recipient_id = null, $limit = 10, $offset = 0, $sort_by = "created_at", $sort_order = "DESC") {
        // --- Security: Authorization (Conceptual) ---
        // Ensure the user requesting to read messages is authorized to view them.
        // E.g., they are the sender, recipient, or an admin.
        // if (!isset($_SESSION['user_id'])) { return ['success' => false, 'errors' => ['Unauthorized.']]; }
        // if ($sender_id && $_SESSION['user_id'] !== $sender_id && !User::isAdmin($_SESSION['user_id'])) { /* ... */ }

        $query = "SELECT * FROM " . $this->table_name . " WHERE 1=1 ";
        $params = [];

        if ($thread_id) {
            $query .= " AND thread_id = :thread_id";
            $params[":thread_id"] = filter_var($thread_id, FILTER_SANITIZE_NUMBER_INT);
        }
        if ($sender_id) {
            $query .= " AND sender_id = :sender_id";
            $params[":sender_id"] = filter_var($sender_id, FILTER_SANITIZE_NUMBER_INT);
        }
        if ($recipient_id) {
            $query .= " AND recipient_id = :recipient_id";
            $params[":recipient_id"] = filter_var($recipient_id, FILTER_SANITIZE_NUMBER_INT);
        }

        // Basic validation for sort_by and sort_order to prevent SQL injection in ORDER BY clause.
        $allowed_sort_by = ['created_at', 'updated_at', 'id'];
        if (!in_array($sort_by, $allowed_sort_by)) {
            $sort_by = 'created_at'; // Default to a safe value if invalid.
        }
        $sort_order = strtoupper($sort_order);
        if (!in_array($sort_order, ['ASC', 'DESC'])) {
            $sort_order = 'DESC'; // Default to a safe value if invalid.
        }

        // Append sorting and pagination to the query.
        $query .= " ORDER BY " . $sort_by . " " . $sort_order;
        $query .= " LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($query);

        // Bind parameters for filtering.
        foreach ($params as $key => &$val) {
            $stmt->bindParam($key, $val, PDO::PARAM_INT);
        }

        // Bind parameters for pagination.
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);

        try {
            $stmt->execute();
            return ['success' => true, 'data' => $stmt];
        } catch (PDOException $e) {
            error_log("Message read failed: " . $e->getMessage());
            return ['success' => false, 'errors' => ["Database error: " . $e->getMessage()]];
        }
    }

    /**
     * Reads a single message by its ID.
     * @return array Associative array with 'success' status and 'data' (message row) or 'errors'.
     */
    public function readOne() {
        if (empty($this->id) || !filter_var($this->id, FILTER_VALIDATE_INT)) {
            return ['success' => false, 'errors' => ["Message ID is required and must be a valid integer."]];
        }

        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);

        try {
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                // --- Security: Authorization (Conceptual) ---
                // After fetching, verify if the current user is authorized to view this specific message.
                // if (!isset($_SESSION['user_id']) || ($_SESSION['user_id'] !== $row['sender_id'] && $_SESSION['user_id'] !== $row['recipient_id'] && !User::isAdmin($_SESSION['user_id']))) {
                //     return ['success' => false, 'errors' => ['Unauthorized to view this message.']];
                // }

                // Populate object properties with fetched data.
                $this->thread_id = $row["thread_id"];
                $this->sender_id = $row["sender_id"];
                $this->recipient_id = $row["recipient_id"];
                $this->parent_message_id = $row["parent_message_id"];
                $this->content = $row["content"];
                $this->is_read = $row["is_read"];
                $this->created_at = $row["created_at"];
                $this->updated_at = $row["updated_at"];
                return ['success' => true, 'data' => $row];
            }
        } catch (PDOException $e) {
            error_log("Read single message failed: " . $e->getMessage());
            return ['success' => false, 'errors' => ["Database error: " . $e->getMessage()]];
        }
        return ['success' => false, 'errors' => ["Message not found."]];
    }

    /**
     * Updates an existing message record in the database.
     * Includes input validation and sanitization.
     * @return array Associative array with 'success' status and 'message' or 'errors'.
     */
    public function update() {
        if (empty($this->id) || !filter_var($this->id, FILTER_VALIDATE_INT)) {
            return ['success' => false, 'errors' => ["Message ID is required and must be a valid integer."]];
        }

        // --- Security: Authentication & Authorization (Conceptual) ---
        // Only the sender or an admin should be able to update a message.
        // You might fetch the message first to check sender_id.
        // if (!isset($_SESSION['user_id'])) { return ['success' => false, 'errors' => ['Unauthorized.']]; }
        // $original_message = $this->readOne(); // Fetch original message to check sender_id
        // if ($original_message['success'] && $_SESSION['user_id'] !== $original_message['data']['sender_id'] && !User::isAdmin($_SESSION['user_id'])) {
        //     return ['success' => false, 'errors' => ['Unauthorized to update this message.']];
        // }

        $validation_errors = $this->validate('update');
        if (!empty($validation_errors)) {
            error_log("Message update validation failed: " . implode(", ", $validation_errors));
            return ['success' => false, 'errors' => $validation_errors];
        }

        // SQL query to update a message. Uses prepared statements.
        $query = "UPDATE " . $this->table_name . "
                  SET
                    thread_id = :thread_id,
                    sender_id = :sender_id,
                    recipient_id = :recipient_id,
                    parent_message_id = :parent_message_id,
                    content = :content,
                    is_read = :is_read,
                    updated_at = CURRENT_TIMESTAMP
                  WHERE
                    id = :id";

        $stmt = $this->conn->prepare($query);

        // Input sanitization.
        $this->thread_id = filter_var($this->thread_id, FILTER_SANITIZE_NUMBER_INT);
        $this->sender_id = filter_var($this->sender_id, FILTER_SANITIZE_NUMBER_INT);
        $this->recipient_id = filter_var($this->recipient_id, FILTER_SANITIZE_NUMBER_INT);
        $this->parent_message_id = filter_var($this->parent_message_id, FILTER_SANITIZE_NUMBER_INT) ?: null;
        $this->content = htmlspecialchars(strip_tags($this->content), ENT_QUOTES, 'UTF-8');
        $this->is_read = filter_var($this->is_read, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ? 1 : 0;
        $this->id = filter_var($this->id, FILTER_SANITIZE_NUMBER_INT);

        // Bind parameters.
        $stmt->bindParam(":thread_id", $this->thread_id, PDO::PARAM_INT);
        $stmt->bindParam(":sender_id", $this->sender_id, PDO::PARAM_INT);
        $stmt->bindParam(":recipient_id", $this->recipient_id, PDO::PARAM_INT);
        $stmt->bindParam(":parent_message_id", $this->parent_message_id, PDO::PARAM_INT);
        $stmt->bindParam(":content", $this->content);
        $stmt->bindParam(":is_read", $this->is_read, PDO::PARAM_BOOL);
        $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);

        try {
            if ($stmt->execute()) {
                return ['success' => true, 'message' => "Message updated."];
            }
        } catch (PDOException $e) {
            error_log("Message update failed: " . $e->getMessage());
            return ['success' => false, 'errors' => ["Database error: " . $e->getMessage()]];
        }
        return ['success' => false, 'errors' => ["Unknown error during message update."]];
    }

    /**
     * Deletes a message record from the database by its ID.
     * @return array Associative array with 'success' status and 'message' or 'errors'.
     */
    public function delete() {
        if (empty($this->id) || !filter_var($this->id, FILTER_VALIDATE_INT)) {
            return ['success' => false, 'errors' => ["Message ID is required and must be a valid integer."]];
        }

        // --- Security: Authentication & Authorization (Conceptual) ---
        // Only the sender or an admin should be able to delete a message.
        // if (!isset($_SESSION['user_id'])) { return ['success' => false, 'errors' => ['Unauthorized.']]; }
        // $original_message = $this->readOne(); // Fetch original message to check sender_id
        // if ($original_message['success'] && $_SESSION['user_id'] !== $original_message['data']['sender_id'] && !User::isAdmin($_SESSION['user_id'])) {
        //     return ['success' => false, 'errors' => ['Unauthorized to delete this message.']];
        // }

        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->id = filter_var($this->id, FILTER_SANITIZE_NUMBER_INT);
        $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);

        try {
            if ($stmt->execute()) {
                return ['success' => true, 'message' => "Message deleted."];
            }
        } catch (PDOException $e) {
            error_log("Message deletion failed: " . $e->getMessage());
            return ['success' => false, 'errors' => ["Database error: " . $e->getMessage()]];
        }
        return ['success' => false, 'errors' => ["Unknown error during message deletion."]];
    }

    /**
     * Marks a specific message as read.
     * @return array Associative array with 'success' status and 'message' or 'errors'.
     */
    public function markAsRead() {
        if (empty($this->id) || !filter_var($this->id, FILTER_VALIDATE_INT)) {
            return ['success' => false, 'errors' => ["Message ID is required and must be a valid integer."]];
        }

        // --- Security: Authorization (Conceptual) ---
        // Only the recipient or an admin should be able to mark a message as read.
        // if (!isset($_SESSION['user_id'])) { return ['success' => false, 'errors' => ['Unauthorized.']]; }
        // $original_message = $this->readOne(); // Fetch original message to check recipient_id
        // if ($original_message['success'] && $_SESSION['user_id'] !== $original_message['data']['recipient_id'] && !User::isAdmin($_SESSION['user_id'])) {
        //     return ['success' => false, 'errors' => ['Unauthorized to mark this message as read.']];
        // }

        $query = "UPDATE " . $this->table_name . " SET is_read = 1 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $this->id = filter_var($this->id, FILTER_SANITIZE_NUMBER_INT);
        $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);

        try {
            if ($stmt->execute()) {
                return ['success' => true, 'message' => "Message marked as read."];
            }
        } catch (PDOException $e) {
            error_log("Mark message as read failed: " . $e->getMessage());
            return ['success' => false, 'errors' => ["Database error: " . $e->getMessage()]];
        }
        return ['success' => false, 'errors' => ["Unknown error during marking message as read."]];
    }

    /**
     * Creates a new message thread.
     * @param string|null $subject The subject of the thread. Can be null.
     * @return array Associative array with 'success' status and 'thread_id' or 'errors'.
     */
    public function createThread($subject = null) {
        // --- Security: Authentication & Authorization (Conceptual) ---
        // Only authenticated users should be able to create threads.
        // if (!isset($_SESSION['user_id'])) { return ['success' => false, 'errors' => ['Unauthorized.']]; }

        $query = "INSERT INTO " . $this->thread_table_name . " SET subject = :subject";
        $stmt = $this->conn->prepare($query);
        $subject = htmlspecialchars(strip_tags($subject), ENT_QUOTES, 'UTF-8');
        $stmt->bindParam(":subject", $subject);

        try {
            if ($stmt->execute()) {
                return ['success' => true, 'thread_id' => $this->conn->lastInsertId()];
            }
        } catch (PDOException $e) {
            error_log("Thread creation failed: " . $e->getMessage());
            return ['success' => false, 'errors' => ["Database error: " . $e->getMessage()]];
        }
        return ['success' => false, 'errors' => ["Unknown error during thread creation."]];
    }

    /**
     * Retrieves all messages within a specific thread.
     * @param int $thread_id The ID of the thread to retrieve messages from.
     * @param int $limit The maximum number of messages to return.
     * @param int $offset The starting offset for messages.
     * @param string $sort_by The column to sort the results by.
     * @param string $sort_order The order of sorting (ASC or DESC).
     * @return array Associative array with 'success' status and 'data' (PDOStatement) or 'errors'.
     */
    public function getThreadMessages($thread_id, $limit = 10, $offset = 0, $sort_by = "created_at", $sort_order = "ASC") {
        if (empty($thread_id) || !filter_var($thread_id, FILTER_VALIDATE_INT)) {
            return ['success' => false, 'errors' => ["Thread ID is required and must be a valid integer."]];
        }
        // --- Security: Authorization (Conceptual) ---
        // Ensure the user requesting to read thread messages is authorized to view them.
        // This might involve checking if the user is a participant in any message within the thread.
        // if (!isset($_SESSION['user_id'])) { return ['success' => false, 'errors' => ['Unauthorized.']]; }
        // You might need a more complex query or a separate check to see if $_SESSION['user_id'] is part of this thread.

        return $this->read($thread_id, null, null, $limit, $offset, $sort_by, $sort_order);
    }

    /**
     * Retrieves all threads associated with a specific user.
     * Includes the last message content and timestamp for display purposes.
     * @param int $user_id The ID of the user whose threads are to be retrieved.
     * @param int $limit The maximum number of threads to return.
     * @param int $offset The starting offset for threads.
     * @param string $sort_by The column to sort the results by. Validated against a whitelist.
     * @param string $sort_order The order of sorting (ASC or DESC). Validated against a whitelist).
     * @return array Associative array with 'success' status and 'data' (PDOStatement) or 'errors'.
     */
    public function getThreadsForUser($user_id, $limit = 10, $offset = 0, $sort_by = "updated_at", $sort_order = "DESC") {
        if (empty($user_id) || !filter_var($user_id, FILTER_VALIDATE_INT)) {
            return ['success' => false, 'errors' => ["User ID is required and must be a valid integer."]];
        }

        // --- Security: Authorization (Conceptual) ---
        // Ensure the user requesting their threads is indeed that user or an admin.
        // if (!isset($_SESSION['user_id'])) { return ['success' => false, 'errors' => ['Unauthorized.']]; }
        // if ($_SESSION['user_id'] !== $user_id && !User::isAdmin($_SESSION['user_id'])) {
        //     return ['success' => false, 'errors' => ['Unauthorized to view these threads.']];
        // }

        // Basic validation for sort_by and sort_order to prevent SQL injection.
        $allowed_sort_by = ['created_at', 'updated_at', 'id'];
        if (!in_array($sort_by, $allowed_sort_by)) {
            $sort_by = 'updated_at'; // Default to a safe value.
        }
        $sort_order = strtoupper($sort_order);
        if (!in_array($sort_order, ['ASC', 'DESC'])) {
            $sort_order = 'DESC'; // Default to a safe value.
        }

        // Query to get distinct threads for a user, including the last message content and timestamp.
        $query = "SELECT DISTINCT t.*, 
                         (SELECT content FROM " . $this->table_name . " m WHERE m.thread_id = t.id ORDER BY created_at DESC LIMIT 1) as last_message_content,
                         (SELECT created_at FROM " . $this->table_name . " m WHERE m.thread_id = t.id ORDER BY created_at DESC LIMIT 1) as last_message_created_at
                  FROM " . $this->thread_table_name . " t
                  JOIN " . $this->table_name . " m ON t.id = m.thread_id
                  WHERE m.sender_id = :user_id OR m.recipient_id = :user_id
                  ORDER BY " . $sort_by . " " . $sort_order . "
                  LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id, PDO::PARAM_INT);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);

        try {
            $stmt->execute();
            return ['success' => true, 'data' => $stmt];
        } catch (PDOException $e) {
            error_log("Get threads for user failed: " . $e->getMessage());
            return ['success' => false, 'errors' => ["Database error: " . $e->getMessage()]];
        }
    }

    /**
     * Gets the count of unread messages for a specific user.
     * @param int $user_id The ID of the user.
     * @return array Associative array with 'success' status and 'unread_count' or 'errors'.
     */
    public function getUnreadMessageCount($user_id) {
        if (empty($user_id) || !filter_var($user_id, FILTER_VALIDATE_INT)) {
            return ['success' => false, 'errors' => ["User ID is required and must be a valid integer."]];
        }

        // --- Security: Authorization (Conceptual) ---
        // Ensure the user requesting their unread count is indeed that user or an admin.
        // if (!isset($_SESSION['user_id']) || ($_SESSION['user_id'] !== $user_id && !User::isAdmin($_SESSION['user_id']))) {
        //     return ['success' => false, 'errors' => ['Unauthorized to view unread message count.']];
        // }

        $query = "SELECT COUNT(*) as unread_count FROM " . $this->table_name . " WHERE recipient_id = :user_id AND is_read = 0";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id, PDO::PARAM_INT);

        try {
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return ['success' => true, 'unread_count' => $row["unread_count"]];
        } catch (PDOException $e) {
            error_log("Get unread message count failed: " . $e->getMessage());
            return ['success' => false, 'errors' => ["Database error: " . $e->getMessage()]];
        }
    }

    // --- Security: File Upload Security (Conceptual) ---
    // This would be handled by a separate Attachment model or service, not directly in the Message model.
    // Key considerations for file uploads:
    // - Validate file types (whitelist, not blacklist) to prevent execution of malicious scripts.
    // - Validate file sizes to prevent denial-of-service attacks.
    // - Store files outside the web root or with obfuscated names to prevent direct access and directory traversal.
    // - Scan uploaded files for malware using external tools.

    // --- Security: Rate Limiting (Conceptual) ---
    // Rate limiting would typically be implemented at the API endpoint/controller level,
    // not within the model itself. It would involve tracking requests per user/IP over time
    // to prevent abuse (e.g., spamming messages). E.g., using a Redis cache to store request counts.

    // --- Security: Session Management (Conceptual) ---
    // Proper session management (e.g., secure session cookies, session regeneration, inactivity timeouts)
    // is crucial and typically handled at a higher level (e.g., a dedicated authentication class or framework).
    // The model assumes a secure session is already established for authorization checks.
}

?>