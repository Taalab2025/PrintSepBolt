<?php
// Start session and include necessary files
session_start();
require_once '../config/database.php'; // Assuming database config is in ../config/database.php
require_once '../includes/functions.php'; // Assuming common functions are in ../includes/functions.php

// Check if user is logged in, redirect to login if not
if (!isLoggedIn()) {
    header('Location: ../public/login.php');
    exit();
}

// Get current user ID from session
$user_id = $_SESSION['user_id'];

// Fetch user data from database
$user = getUserById($user_id);

// Handle form submission for profile updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
        $_SESSION['error'] = 'Invalid CSRF token.';
        header('Location: profile.php');
        exit();
    }

    // Validate and sanitize input
    $name = validateInput($_POST['name']);
    $email = validateInput($_POST['email']);
    $phone = validateInput($_POST['phone']);
    $address = validateInput($_POST['address']);

    // Basic validation (more robust validation would be needed)
    if (empty($name) || empty($email)) {
        $_SESSION['error'] = 'Name and Email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Invalid email format.';
    } else {
        try {
            global $pdo;
            $stmt = $pdo->prepare("UPDATE users SET name = :name, email = :email, phone = :phone, address = :address WHERE id = :id");
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'id' => $user_id
            ]);
            $_SESSION['message'] = 'Profile updated successfully!';
        } catch (PDOException $e) {
            $_SESSION['error'] = 'Database error: ' . $e->getMessage();
        }
    }
    header('Location: profile.php');
    exit();
}

// Handle file upload for profile picture
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_picture'])) {
    // Validate CSRF token for file upload form
    if (!isset($_POST['csrf_token_upload']) || !validateCsrfToken($_POST['csrf_token_upload'])) {
        $_SESSION['error'] = 'Invalid CSRF token for file upload.';
        header('Location: profile.php');
        exit();
    }

    $upload_result = handleFileUpload($_FILES['profile_picture'], $user_id, 'profile_pictures');
    if ($upload_result['success']) {
        $_SESSION['message'] = 'Profile picture uploaded successfully!';
    } else {
        $_SESSION['error'] = $upload_result['message'];
    }
    header('Location: profile.php');
    exit();
}

// Generate CSRF token for forms
$csrf_token = generateCsrfToken();

// Set page title
$page_title = 'Customer Profile';

// Include header
include '../includes/header.php'; // Assuming header is in ../includes/header.php
?>

<main class="main-content">
    <div class="container">
        <h1 class="section-title">My Profile</h1>
        <p class="section-subtitle">Manage your personal information</p>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="profile-card card">
            <div class="card-body">
                <div class="profile-picture-section">
                    <h3>Profile Picture</h3>
                    <img src="<?php echo htmlspecialchars($user['profile_picture'] ?? '../assets/images/default_avatar.png'); ?>" alt="Profile Picture" class="profile-avatar">
                    <form action="profile.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token_upload" value="<?php echo $csrf_token; ?>">
                        <div class="form-group file-upload">
                            <input type="file" name="profile_picture" class="file-upload-input" accept="image/*">
                            <div class="file-upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                            <p class="file-upload-text">Drag & Drop or Click to Upload</p>
                            <p class="file-upload-hint">Max file size 2MB (JPG, PNG)</p>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Upload Picture</button>
                    </form>
                </div>

                <hr>

                <h3>Personal Information</h3>
                <form action="profile.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="text" id="phone" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="address" class="form-label">Address</label>
                        <textarea id="address" name="address" class="form-control"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
                </form>
            </div>
        </div>

        <hr>

        <h3>Order History (AJAX Example)</h3>
        <div id="order-history-container">
            <p>Loading order history...</p>
        </div>

    </div>
</main>

<script>
    // AJAX for loading order history dynamically
    document.addEventListener('DOMContentLoaded', function() {
        fetchOrderHistory();

        function fetchOrderHistory() {
            // In a real application, this would call a PHP endpoint (e.g., api/orders.php)
            // and display the data dynamically.
            // For now, it's a placeholder.
            setTimeout(function() {
                document.getElementById('order-history-container').innerHTML = `
                    <div class="card">
                        <div class="card-body">
                            <h4>Order #PH12345</h4>
                            <p>Date: 2025-09-01</p>
                            <p>Total: EGP 250.00</p>
                            <p>Status: Completed</p>
                            <a href="#" class="btn btn-sm btn-info">View Details</a>
                        </div>
                    </div>
                    <div class="card mt-3">
                        <div class="card-body">
                            <h4>Order #PH12346</h4>
                            <p>Date: 2025-08-15</p>
                            <p>Total: EGP 120.50</p>
                            <p>Status: Processing</p>
                            <a href="#" class="btn btn-sm btn-info">View Details</a>
                        </div>
                    </div>
                    <p class="mt-4">Pagination and filtering would go here for large datasets.</p>
                `;
            }, 1000);
        }

        // File upload drag and drop functionality (basic example)
        const fileUpload = document.querySelector('.file-upload');
        if (fileUpload) {
            fileUpload.addEventListener('dragover', (e) => {
                e.preventDefault();
                fileUpload.classList.add('dragging');
            });

            fileUpload.addEventListener('dragleave', () => {
                fileUpload.classList.remove('dragging');
            });

            fileUpload.addEventListener('drop', (e) => {
                e.preventDefault();
                fileUpload.classList.remove('dragging');
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(files[0]);
                    fileUpload.querySelector('.file-upload-input').files = dataTransfer.files;
                    // Automatically submit the form or show a preview
                    fileUpload.closest('form').submit();
                }
            });

            fileUpload.querySelector('.file-upload-input').addEventListener('change', function() {
                if (this.files.length > 0) {
                    this.closest('form').submit();
                }
            });
        }
    });
</script>

<?php
// Include footer
include '../includes/footer.php'; // Assuming footer is in ../includes/footer.php
?>
