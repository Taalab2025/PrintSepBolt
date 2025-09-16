<?php

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/CSRFToken.php";
require_once __DIR__ . "/Auth.php";

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class Review {
    private $conn;
    private $table = 'reviews';

    // Review Properties
    public $review_id;
    public $user_id;
    public $product_id;
    public $rating;
    public $comment;
    public $created_at;
    public $updated_at;
    public $status;
    public $moderated_by;
    public $moderated_at;
    public $is_deleted;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Input validation and sanitization helper
    private function validateAndSanitize($data) {
        $errors = [];

        // User ID
        if (empty($data->user_id) || !filter_var($data->user_id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            $errors[] = 'User ID is required and must be a positive integer.';
        }

        // Product ID
        if (empty($data->product_id) || !filter_var($data->product_id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            $errors[] = 'Product ID is required and must be a positive integer.';
        }

        // Rating
        if (empty($data->rating) || !filter_var($data->rating, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]])) {
            $errors[] = 'Rating is required and must be an integer between 1 and 5.';
        }

        // Comment (optional, sanitize if present)
        if (isset($data->comment)) {
            $data->comment = htmlspecialchars(strip_tags($data->comment));
            if (strlen($data->comment) > 5000) {
                $errors[] = 'Comment cannot exceed 5000 characters.';
            }
        } else {
            $data->comment = null; // Ensure it's null if not provided
        }

        // Status (for moderation, usually set internally or by admin)
        if (isset($data->status) && !in_array($data->status, ['pending', 'approved', 'rejected'])) {
            $errors[] = 'Invalid status value. Must be pending, approved, or rejected.';
        } else if (!isset($data->status)) {
            $data->status = 'pending'; // Default status
        }

        // Moderated By (optional, sanitize if present)
        if (isset($data->moderated_by) && !filter_var($data->moderated_by, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            $errors[] = 'Moderated By ID must be a positive integer if provided.';
        } else if (!isset($data->moderated_by)) {
            $data->moderated_by = null;
        }

        // is_deleted (optional, sanitize if present)
        if (isset($data->is_deleted)) {
            if (!filter_var($data->is_deleted, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1]])) {
                $errors[] = 'is_deleted must be 0 or 1.';
            }
        } else {
            $data->is_deleted = 0; // Default to not deleted
        }

        return ['errors' => $errors, 'sanitized_data' => $data];
    }

    // Create Review
    public function create($data, $csrf_token = null) {
        if (!Auth::isLoggedIn()) {
            return ['success' => false, 'message' => 'Authentication required to create a review.'];
        }
        if (!CSRFToken::validate($csrf_token)) {
            return ['success' => false, 'message' => 'CSRF token validation failed.'];
        }

        // Ensure the user_id in data matches the logged-in user's ID
        if (Auth::getUserId() !== (int)$data->user_id) {
            return ['success' => false, 'message' => 'Unauthorized: User ID mismatch.'];
        }

        $validation = $this->validateAndSanitize($data);
        if (!empty($validation['errors'])) {
            return ['success' => false, 'message' => implode(', ', $validation['errors'])];
        }
        $sanitized_data = $validation['sanitized_data'];

        $query = 'INSERT INTO ' . $this->table . ' (
                    user_id, 
                    product_id, 
                    rating, 
                    comment,
                    status
                ) VALUES (
                    :user_id, 
                    :product_id, 
                    :rating, 
                    :comment,
                    :status
                )';

        try {
            $stmt = $this->conn->prepare($query);

            // Bind data
            $stmt->bindParam(':user_id', $sanitized_data->user_id);
            $stmt->bindParam(':product_id', $sanitized_data->product_id);
            $stmt->bindParam(':rating', $sanitized_data->rating);
            $stmt->bindParam(':comment', $sanitized_data->comment);
            $stmt->bindParam(':status', $sanitized_data->status);

            if ($stmt->execute()) {
                $this->review_id = $this->conn->lastInsertId();
                return ['success' => true, 'message' => 'Review created successfully.', 'review_id' => $this->review_id];
            }
        } catch (PDOException $e) {
            error_log("Review Create Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to create review.'];
        }
        return ['success' => false, 'message' => 'Unknown error occurred during review creation.'];
    }

    // Read Single Review
    public function read_single($review_id) {
        if (!filter_var($review_id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            return ['success' => false, 'message' => 'Invalid review ID.'];
        }

        $query = 'SELECT
                    r.review_id,
                    r.user_id,
                    u.username as user_name,
                    r.product_id,
                    p.name as product_name,
                    r.rating,
                    r.comment,
                    r.created_at,
                    r.updated_at,
                    r.status,
                    r.moderated_by,
                    m.username as moderator_name,
                    r.moderated_at,
                    r.is_deleted
                FROM
                    ' . $this->table . ' r
                LEFT JOIN
                    users u ON r.user_id = u.user_id
                LEFT JOIN
                    products p ON r.product_id = p.product_id
                LEFT JOIN
                    users m ON r.moderated_by = m.user_id
                WHERE
                    r.review_id = :review_id
                LIMIT 0,1';

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':review_id', $review_id);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                // Set properties
                $this->review_id = $row['review_id'];
                $this->user_id = $row['user_id'];
                $this->product_id = $row['product_id'];
                $this->rating = $row['rating'];
                $this->comment = $row['comment'];
                $this->created_at = $row['created_at'];
                $this->updated_at = $row['updated_at'];
                $this->status = $row['status'];
                $this->moderated_by = $row['moderated_by'];
                $this->moderated_at = $row['moderated_at'];
                $this->is_deleted = $row['is_deleted'];

                return ['success' => true, 'data' => $row];
            } else {
                return ['success' => false, 'message' => 'Review not found.'];
            }
        } catch (PDOException $e) {
            error_log("Review Read Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to read review.'];
        }
    }

    // Read All Reviews (with basic filtering and pagination)
    public function read($filters = [], $page = 1, $pageSize = DEFAULT_PAGE_SIZE, $sort_by = 'created_at', $sort_order = 'DESC') {
        $query = 'SELECT
                    r.review_id,
                    r.user_id,
                    u.username as user_name,
                    r.product_id,
                    p.name as product_name,
                    r.rating,
                    r.comment,
                    r.created_at,
                    r.updated_at,
                    r.status,
                    r.moderated_by,
                    m.username as moderator_name,
                    r.moderated_at,
                    r.is_deleted
                FROM
                    ' . $this->table . ' r
                LEFT JOIN
                    users u ON r.user_id = u.user_id
                LEFT JOIN
                    products p ON r.product_id = p.product_id
                LEFT JOIN
                    users m ON r.moderated_by = m.user_id
                WHERE
                    r.is_deleted = 0'; // Only show non-deleted reviews by default

        $params = [];

        // Apply filters
        if (isset($filters['user_id']) && filter_var($filters['user_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            $query .= ' AND r.user_id = :user_id';
            $params[':user_id'] = $filters['user_id'];
        }
        if (isset($filters['product_id']) && filter_var($filters['product_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            $query .= ' AND r.product_id = :product_id';
            $params[':product_id'] = $filters['product_id'];
        }
        if (isset($filters['rating']) && filter_var($filters['rating'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]])) {
            $query .= ' AND r.rating = :rating';
            $params[':rating'] = $filters['rating'];
        }
        if (isset($filters['status']) && in_array($filters['status'], ['pending', 'approved', 'rejected'])) {
            $query .= ' AND r.status = :status';
            $params[':status'] = $filters['status'];
        }
        if (isset($filters['search']) && !empty($filters['search'])) {
            $search_term = '%' . htmlspecialchars(strip_tags($filters['search'])) . '%';
            $query .= ' AND (r.comment LIKE :search_term OR u.username LIKE :search_term OR p.name LIKE :search_term)';
            $params[':search_term'] = $search_term;
        }

        // Sorting
        $allowed_sort_columns = ['created_at', 'rating', 'updated_at'];
        if (in_array($sort_by, $allowed_sort_columns)) {
            $query .= ' ORDER BY r.' . $sort_by . ' ' . (strtoupper($sort_order) === 'ASC' ? 'ASC' : 'DESC');
        } else {
            $query .= ' ORDER BY r.created_at DESC'; // Default sort
        }

        // Pagination
        $page = max(1, (int)$page);
        $pageSize = max(1, (int)$pageSize);
        $offset = ($page - 1) * $pageSize;
        $query .= ' LIMIT :offset, :pageSize';
        $params[':offset'] = $offset;
        $params[':pageSize'] = $pageSize;

        try {
            $stmt = $this->conn->prepare($query);
            foreach ($params as $key => &$val) {
                // PDO::PARAM_INT for integer types, PDO::PARAM_STR for strings
                if (is_int($val)) {
                    $stmt->bindParam($key, $val, PDO::PARAM_INT);
                } else {
                    $stmt->bindParam($key, $val, PDO::PARAM_STR);
                }
            }
            $stmt->execute();
            $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Get total count for pagination metadata
            $count_query = 'SELECT COUNT(*) FROM ' . $this->table . ' r WHERE r.is_deleted = 0';
            $count_params = [];
            // Re-apply filters for count query
            if (isset($filters['user_id']) && filter_var($filters['user_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
                $count_query .= ' AND r.user_id = :user_id';
                $count_params[':user_id'] = $filters['user_id'];
            }
            if (isset($filters['product_id']) && filter_var($filters['product_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
                $count_query .= ' AND r.product_id = :product_id';
                $count_params[':product_id'] = $filters['product_id'];
            }
            if (isset($filters['rating']) && filter_var($filters['rating'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]])) {
                $count_query .= ' AND r.rating = :rating';
                $count_params[':rating'] = $filters['rating'];
            }
            if (isset($filters['status']) && in_array($filters['status'], ['pending', 'approved', 'rejected'])) {
                $count_query .= ' AND r.status = :status';
                $count_params[':status'] = $filters['status'];
            }
            if (isset($filters['search']) && !empty($filters['search'])) {
                $search_term = '%' . htmlspecialchars(strip_tags($filters['search'])) . '%';
                $count_query .= ' AND (r.comment LIKE :search_term OR u.username LIKE :search_term OR p.name LIKE :search_term)';
                $count_params[':search_term'] = $search_term;
            }

            $count_stmt = $this->conn->prepare($count_query);
            foreach ($count_params as $key => &$val) {
                if (is_int($val)) {
                    $count_stmt->bindParam($key, $val, PDO::PARAM_INT);
                } else {
                    $count_stmt->bindParam($key, $val, PDO::PARAM_STR);
                }
            }
            $count_stmt->execute();
            $total_reviews = $count_stmt->fetchColumn();

            return [
                'success' => true,
                'data' => $reviews,
                'pagination' => [
                    'total_reviews' => $total_reviews,
                    'current_page' => $page,
                    'page_size' => $pageSize,
                    'total_pages' => ceil($total_reviews / $pageSize)
                ]
            ];
        } catch (PDOException $e) {
            error_log("Review Read All Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to retrieve reviews.'];
        }
    }

    // Update Review
    public function update($data, $csrf_token = null) {
        if (!Auth::isLoggedIn()) {
            return ['success' => false, 'message' => 'Authentication required to update a review.'];
        }
        if (!CSRFToken::validate($csrf_token)) {
            return ['success' => false, 'message' => 'CSRF token validation failed.'];
        }

        if (empty($data->review_id) || !filter_var($data->review_id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            return ['success' => false, 'message' => 'Review ID is required and must be a positive integer for update.'];
        }

        // Check if the logged-in user is the owner of the review or an admin
        $existing_review = $this->read_single($data->review_id);
        if (!$existing_review['success'] || (Auth::getUserId() !== (int)$existing_review['data']['user_id'] && !Auth::authorize(['admin']))) {
            return ['success' => false, 'message' => 'Unauthorized: You can only update your own reviews unless you are an admin.'];
        }

        $validation = $this->validateAndSanitize($data);
        if (!empty($validation['errors'])) {
            return ['success' => false, 'message' => implode(', ', $validation['errors'])];
        }
        $sanitized_data = $validation['sanitized_data'];

        $query = 'UPDATE ' . $this->table . ' SET
                    rating = :rating,
                    comment = :comment,
                    status = :status,
                    moderated_by = :moderated_by,
                    moderated_at = :moderated_at,
                    is_deleted = :is_deleted,
                    updated_at = CURRENT_TIMESTAMP
                WHERE
                    review_id = :review_id';

        try {
            $stmt = $this->conn->prepare($query);

            // Bind data
            $stmt->bindParam(':rating', $sanitized_data->rating);
            $stmt->bindParam(':comment', $sanitized_data->comment);
            $stmt->bindParam(':status', $sanitized_data->status);
            $stmt->bindParam(':moderated_by', $sanitized_data->moderated_by);
            $stmt->bindParam(':moderated_at', $sanitized_data->moderated_at);
            $stmt->bindParam(':is_deleted', $sanitized_data->is_deleted);
            $stmt->bindParam(':review_id', $data->review_id);

            if ($stmt->execute()) {
                if ($stmt->rowCount() > 0) {
                    return ['success' => true, 'message' => 'Review updated successfully.'];
                } else {
                    return ['success' => false, 'message' => 'No review found with the given ID or no changes made.'];
                }
            }
        } catch (PDOException $e) {
            error_log("Review Update Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to update review.'];
        }
        return ['success' => false, 'message' => 'Unknown error occurred during review update.'];
    }

    // Soft Delete Review
    public function soft_delete($review_id, $csrf_token = null) {
        if (!Auth::isLoggedIn()) {
            return ['success' => false, 'message' => 'Authentication required to soft delete a review.'];
        }
        if (!CSRFToken::validate($csrf_token)) {
            return ['success' => false, 'message' => 'CSRF token validation failed.'];
        }

        if (!filter_var($review_id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            return ['success' => false, 'message' => 'Invalid review ID.'];
        }

        // Check if the logged-in user is the owner of the review or an admin
        $existing_review = $this->read_single($review_id);
        if (!$existing_review['success'] || (Auth::getUserId() !== (int)$existing_review['data']['user_id'] && !Auth::authorize(['admin']))) {
            return ['success' => false, 'message' => 'Unauthorized: You can only soft delete your own reviews unless you are an admin.'];
        }

        $query = 'UPDATE ' . $this->table . ' SET is_deleted = 1, updated_at = CURRENT_TIMESTAMP WHERE review_id = :review_id';

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':review_id', $review_id);

            if ($stmt->execute()) {
                if ($stmt->rowCount() > 0) {
                    return ['success' => true, 'message' => 'Review soft-deleted successfully.'];
                } else {
                    return ['success' => false, 'message' => 'No review found with the given ID.'];
                }
            }
        } catch (PDOException $e) {
            error_log("Review Soft Delete Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to soft-delete review.'];
        }
        return ['success' => false, 'message' => 'Unknown error occurred during review soft-deletion.'];
    }

    // Restore Review (from soft delete)
    public function restore($review_id, $csrf_token = null) {
        if (!Auth::authorize(['admin'])) {
            return ['success' => false, 'message' => 'Unauthorized: Only administrators can restore reviews.'];
        }
        if (!CSRFToken::validate($csrf_token)) {
            return ['success' => false, 'message' => 'CSRF token validation failed.'];
        }

        if (!filter_var($review_id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            return ['success' => false, 'message' => 'Invalid review ID.'];
        }

        $query = 'UPDATE ' . $this->table . ' SET is_deleted = 0, updated_at = CURRENT_TIMESTAMP WHERE review_id = :review_id';

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':review_id', $review_id);

            if ($stmt->execute()) {
                if ($stmt->rowCount() > 0) {
                    return ['success' => true, 'message' => 'Review restored successfully.'];
                }
            } else {
                return ['success' => false, 'message' => 'No review found with the given ID.'];
            }
        } catch (PDOException $e) {
            error_log("Review Restore Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to restore review.'];
        }
        return ['success' => false, 'message' => 'Unknown error occurred during review restoration.'];
    }

    // Permanent Delete Review (Admin only, use with caution)
    public function delete_permanent($review_id, $csrf_token = null) {
        if (!Auth::authorize(['admin'])) {
            return ['success' => false, 'message' => 'Unauthorized: Only administrators can permanently delete reviews.'];
        }
        if (!CSRFToken::validate($csrf_token)) {
            return ['success' => false, 'message' => 'CSRF token validation failed.'];
        }

        if (!filter_var($review_id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            return ['success' => false, 'message' => 'Invalid review ID.'];
        }

        $query = 'DELETE FROM ' . $this->table . ' WHERE review_id = :review_id';

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':review_id', $review_id);

            if ($stmt->execute()) {
                if ($stmt->rowCount() > 0) {
                    return ['success' => true, 'message' => 'Review permanently deleted.'];
                } else {
                    return ['success' => false, 'message' => 'No review found with the given ID.'];
                }
            }
        } catch (PDOException $e) {
            error_log("Review Permanent Delete Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to permanently delete review.'];
        }
        return ['success' => false, 'message' => 'Unknown error occurred during permanent deletion.'];
    }

    // Moderation function to change status
    public function moderate($review_id, $status, $moderated_by, $csrf_token = null) {
        if (!Auth::authorize(['admin', 'moderator'])) { // Assuming a 'moderator' role might also exist
            return ['success' => false, 'message' => 'Unauthorized: Only administrators or moderators can moderate reviews.'];
        }
        if (!CSRFToken::validate($csrf_token)) {
            return ['success' => false, 'message' => 'CSRF token validation failed.'];
        }

        if (!filter_var($review_id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            return ['success' => false, 'message' => 'Invalid review ID.'];
        }
        if (!in_array($status, ['approved', 'rejected'])) {
            return ['success' => false, 'message' => 'Invalid status for moderation. Must be approved or rejected.'];
        }
        if (!filter_var($moderated_by, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            return ['success' => false, 'message' => 'Moderator ID is required and must be a positive integer.'];
        }

        $query = 'UPDATE ' . $this->table . ' SET
                    status = :status,
                    moderated_by = :moderated_by,
                    moderated_at = CURRENT_TIMESTAMP,
                    updated_at = CURRENT_TIMESTAMP
                WHERE
                    review_id = :review_id';

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':moderated_by', $moderated_by);
            $stmt->bindParam(':review_id', $review_id);

            if ($stmt->execute()) {
                if ($stmt->rowCount() > 0) {
                    return ['success' => true, 'message' => 'Review moderated successfully.'];
                } else {
                    return ['success' => false, 'message' => 'No review found with the given ID.'];
                }
            }
        } catch (PDOException $e) {
            error_log("Review Moderation Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to moderate review.'];
        }
        return ['success' => false, 'message' => 'Unknown error occurred during review moderation.'];
    }

    // Get average rating for a product
    public function getAverageRating($product_id) {
        if (!filter_var($product_id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            return ['success' => false, 'message' => 'Invalid product ID.'];
        }

        $query = 'SELECT AVG(rating) as average_rating, COUNT(review_id) as total_reviews
                  FROM ' . $this->table . '
                  WHERE product_id = :product_id AND status = \'approved\' AND is_deleted = 0';

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':product_id', $product_id);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return ['success' => true, 'data' => $result];
        } catch (PDOException $e) {
            error_log("Get Average Rating Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to get average rating.'];
        }
    }
}

?>