<?php

namespace PrintHubEgypt\Config;

class AppConfig
{
    public static function get(string $key, $default = null)
    {
        // Placeholder for configuration retrieval (e.g., from .env or config files)
        $config = [
            'upload_dir' => __DIR__ . '/../../uploads',
            'allowed_mimes' => [
                'image/jpeg', 'image/png', 'image/gif', 'application/pdf',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/msword', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'application/vnd.ms-powerpoint'
            ],
            'max_file_size' => 5 * 1024 * 1024, // 5 MB
            'db_host' => 'localhost',
            'db_name' => 'printhub_db',
            'db_user' => 'root',
            'db_pass' => '',
            'csrf_token_name' => 'csrf_token'
        ];
        return $config[$key] ?? $default;
    }
}

<?php

namespace PrintHubEgypt\Database;

use PDO;
use PDOException;
use PrintHubEgypt\Config\AppConfig;

class Database
{
    private static ?PDO $instance = null;

    private function __construct() {}

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $host = AppConfig::get("db_host");
            $db   = AppConfig::get("db_name");
            $user = AppConfig::get("db_user");
            $pass = AppConfig::get("db_pass");
            $charset = "utf8mb4";

            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                // Log error and throw custom exception or re-throw
                error_log("Database connection failed: " . $e->getMessage());
                throw new \RuntimeException("Database connection failed.", 0, $e);
            }
        }
        return self::$instance;
    }
}

<?php

namespace PrintHubEgypt\Exceptions;

class FileUploadException extends \Exception {}
class InvalidFileTypeException extends FileUploadException {}
class FileTooLargeException extends FileUploadException {}
class UploadFailedException extends FileUploadException {}
class InvalidCsrfTokenException extends FileUploadException {}

<?php

namespace PrintHubEgypt\Models;

use PrintHubEgypt\Database\Database;

class UploadedFile
{
    private ?int $id;
    private string $originalName;
    private string $storedName;
    private string $path;
    private string $mimeType;
    private int $size;
    private int $userId;
    private string $uploadedAt;

    public function __construct(
        ?int $id,
        string $originalName,
        string $storedName,
        string $path,
        string $mimeType,
        int $size,
        int $userId,
        string $uploadedAt = ''
    ) {
        $this->id = $id;
        $this->originalName = $originalName;
        $this->storedName = $storedName;
        $this->path = $path;
        $this->mimeType = $mimeType;
        $this->size = $size;
        $this->userId = $userId;
        $this->uploadedAt = $uploadedAt ?: date('Y-m-d H:i:s');
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getOriginalName(): string { return $this->originalName; }
    public function getStoredName(): string { return $this->storedName; }
    public function getPath(): string { return $this->path; }
    public function getMimeType(): string { return $this->mimeType; }
    public function getSize(): int { return $this->size; }
    public function getUserId(): int { return $this->userId; }
    public function getUploadedAt(): string { return $this->uploadedAt; }

    // Setters (if needed, for update operations)
    public function setOriginalName(string $originalName): void { $this->originalName = $originalName; }
    // ... other setters

    public function save(): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "INSERT INTO uploaded_files (original_name, stored_name, path, mime_type, size, user_id, uploaded_at) VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $this->originalName,
            $this->storedName,
            $this->path,
            $this->mimeType,
            $this->size,
            $this->userId,
            $this->uploadedAt
        ]);
    }

    public static function findById(int $id): ?self
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM uploaded_files WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if (!$data) {
            return null;
        }

        return new self(
            $data['id'],
            $data['original_name'],
            $data['stored_name'],
            $data['path'],
            $data['mime_type'],
            $data['size'],
            $data['user_id'],
            $data['uploaded_at']
        );
    }

    public function delete(): bool
    {
        // This method would also need to delete the physical file
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("DELETE FROM uploaded_files WHERE id = ?");
        return $stmt->execute([$this->id]);
    }
}

<?php

namespace PrintHubEgypt\Security;

use PrintHubEgypt\Config\AppConfig;

class Csrf
{
    public static function generateToken(): string
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION[AppConfig::get("csrf_token_name")])) {
            $_SESSION[AppConfig::get("csrf_token_name")] = bin2hex(random_bytes(32));
        }
        return $_SESSION[AppConfig::get("csrf_token_name")];
    }

    public static function validateToken(string $token): bool
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION[AppConfig::get("csrf_token_name")]) || !hash_equals($_SESSION[AppConfig::get("csrf_token_name")], $token)) {
            return false;
        }
        return true;
    }

    public static function getHiddenField(): string
    {
        return '<input type="hidden" name="' . AppConfig::get("csrf_token_name") . '" value="' . self::generateToken() . '">';
    }
}

<?php

namespace PrintHubEgypt\Services;

use PrintHubEgypt\Config\AppConfig;
use PrintHubEgypt\Exceptions\FileUploadException;
use PrintHubEgypt\Exceptions\InvalidFileTypeException;
use PrintHubEgypt\Exceptions\FileTooLargeException;
use PrintHubEgypt\Exceptions\UploadFailedException;
use PrintHubEgypt\Models\UploadedFile;

class FileUploader
{
    private string $uploadDir;
    private array $allowedMimes;
    private int $maxFileSize;

    public function __construct()
    {
        $this->uploadDir = AppConfig::get("upload_dir");
        $this->allowedMimes = AppConfig::get("allowed_mimes");
        $this->maxFileSize = AppConfig::get("max_file_size");

        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    public function upload(array $file, int $userId): UploadedFile
    {
        // 1. Validate file existence and upload errors
        if (!isset($file["error"]) || is_array($file["error"])) {
            throw new UploadFailedException("Invalid upload parameters.");
        }

        switch ($file["error"]) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_NO_FILE:
                throw new UploadFailedException("No file sent.");
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                throw new FileTooLargeException("Exceeded filesize limit.");
            default:
                throw new UploadFailedException("Unknown upload error.");
        }

        // 2. Validate file size (against custom limit)
        if ($file["size"] > $this->maxFileSize) {
            throw new FileTooLargeException("File size exceeds the allowed limit.");
        }

        // 3. Validate MIME type
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file["tmp_name"]);

        if (!in_array($mimeType, $this->allowedMimes)) {
            throw new InvalidFileTypeException("Invalid file type: " . $mimeType);
        }

        // 4. Sanitize filename and generate unique name
        $originalName = basename($file["name"]);
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $storedName = uniqid("upload_", true) . "." . $extension;
        $destination = $this->uploadDir . "/" . $storedName;

        // 5. Move uploaded file
        if (!move_uploaded_file($file["tmp_name"], $destination)) {
            throw new UploadFailedException("Failed to move uploaded file.");
        }

        // 6. Set secure permissions (optional, depending on server config)
        chmod($destination, 0644);

        // 7. Save file metadata to database
        $uploadedFile = new UploadedFile(null, $originalName, $storedName, $destination, $mimeType, $file["size"], $userId);
        if (!$uploadedFile->save()) {
            // If metadata save fails, attempt to delete the physical file
            unlink($destination);
            throw new UploadFailedException("Failed to save file metadata.");
        }

        return $uploadedFile;
    }
}

<?php

require_once __DIR__ . '/../vendor/autoload.php'; // Assuming Composer autoload

use PrintHubEgypt\Config\AppConfig;
use PrintHubEgypt\Security\Csrf;
use PrintHubEgypt\Services\FileUploader;
use PrintHubEgypt\Exceptions\FileUploadException;

// Start session for CSRF protection
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$message = '';
$error = '';

// Simulate authenticated user ID
$currentUserId = 1; // In a real application, this would come from session/authentication

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validate CSRF token
        if (!isset($_POST[AppConfig::get('csrf_token_name')]) || !Csrf::validateToken($_POST[AppConfig::get('csrf_token_name')])) {
            throw new FileUploadException('Invalid CSRF token.');
        }

        $uploader = new FileUploader();
        $uploadedFile = $uploader->upload($_FILES['file_upload'], $currentUserId);
        $message = 'File uploaded successfully! Stored as: ' . $uploadedFile->getStoredName();
    } catch (FileUploadException $e) {
        $error = 'Upload Error: ' . $e->getMessage();
        error_log('File Upload Error: ' . $e->getMessage() . ' - User ID: ' . $currentUserId);
    } catch (Exception $e) {
        $error = 'An unexpected error occurred.';
        error_log('General Error during file upload: ' . $e->getMessage() . ' - User ID: ' . $currentUserId);
    }
}

// Generate a new CSRF token for the form
$csrfTokenField = Csrf::getHiddenField();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload</title>
    <link rel="stylesheet" href="../assets/css/main.css"> <!-- User-specified path -->
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; color: #333; }
        .container { max-width: 600px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #0056b3; text-align: center; margin-bottom: 30px; }
        form { display: flex; flex-direction: column; gap: 15px; }
        input[type="file"] { padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        input[type="submit"] { background-color: #007bff; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; transition: background-color 0.3s ease; }
        input[type="submit"]:hover { background-color: #0056b3; }
        .message { color: green; text-align: center; margin-top: 20px; font-weight: bold; }
        .error { color: red; text-align: center; margin-top: 20px; font-weight: bold; }
        .note { font-size: 0.9em; color: #666; margin-top: 20px; border-top: 1px solid #eee; padding-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Upload Your Print File</h1>

        <?php if ($message): ?>
            <p class="message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form action="upload.php" method="POST" enctype="multipart/form-data">
            <?= $csrfTokenField ?>
            <label for="file_upload">Select File:</label>
            <input type="file" name="file_upload" id="file_upload" required>
            <input type="submit" value="Upload File">
        </form>

        <div class="note">
            <p><strong>Allowed File Types:</strong> JPEG, PNG, GIF, PDF, DOCX, DOC, XLSX, XLS, PPTX, PPT</p>
            <p><strong>Maximum File Size:</strong> 5 MB</p>
            <p>Files will be stored securely outside the web root.</p>
        </div>
    </div>
</body>
</html>
