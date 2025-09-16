<?php

// config/config.php
// Database configuration
define("DB_HOST", "localhost");
define("DB_NAME", "printhub_egypt");
define("DB_USER", "root");
define("DB_PASS", "");

// Error logging
define("LOG_FILE", __DIR__ . "/logs/app.log");

// Security
define("CSRF_TOKEN_SECRET", "YOUR_VERY_STRONG_CSRF_SECRET_KEY_HERE"); // Change this in production

// Other configurations
define("BASE_URL", "http://localhost/printhub_egypt");


// includes/Database.php
class Database
{
    private static ?self $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        $dsn = "";
        $user = null;
        $pass = null;

        if (defined("TEST_ENVIRONMENT") && TEST_ENVIRONMENT === true) {
            // Use SQLite in-memory for testing
            $dsn = "sqlite::memory:";
            error_log("Attempting SQLite in-memory connection for testing.", 3, LOG_FILE);
        } else {
            // Use MySQL for production/development
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $user = DB_USER;
            $pass = DB_PASS;
            error_log("Attempting MySQL connection for production/development.", 3, LOG_FILE);
        }

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $this->pdo = new PDO($dsn, $user, $pass, $options);
            error_log("Database connection successful.", 3, LOG_FILE);
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage(), 3, LOG_FILE);
            throw new Exception("Database connection failed.");
        }
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }
}


// includes/BaseModel.php
abstract class BaseModel
{
    protected PDO $db;
    protected string $table;
    protected array $fillable = [];

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Hydrates the model with data from an array.
     * @param array $data
     * @return void
     */
    public function hydrate(array $data): void
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    /**
     * Finds a record by its ID.
     * @param int $id
     * @return static|null
     * @throws Exception
     */
    public static function find(int $id): ?static
    {
        $instance = new static();
        $stmt = $instance->db->prepare("SELECT * FROM {$instance->table} WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetch();

        if (!$data) {
            return null;
        }

        $instance->hydrate($data);
        return $instance;
    }

    /**
     * Retrieves all records, with optional filters, pagination, and sorting.
     * @param array $filters
     * @param array $options [limit, offset, orderBy, orderDirection]
     * @return array
     * @throws Exception
     */
    public static function all(array $filters = [], array $options = []): array
    {
        $instance = new static();
        $query = "SELECT * FROM {$instance->table}";
        $params = [];

        if (!empty($filters)) {
            $conditions = [];
            foreach ($filters as $key => $value) {
                $conditions[] = "{$key} = :{$key}";
                $params[":{$key}"] = $value;
            }
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        if (isset($options["orderBy"])) {
            $direction = strtoupper($options["orderDirection"] ?? "ASC");
            if (!in_array($direction, ["ASC", "DESC"])) {
                $direction = "ASC";
            }
            $query .= " ORDER BY {$options["orderBy"]} {$direction}";
        }

        if (isset($options["limit"])) {
            $query .= " LIMIT :limit";
            $params[":limit"] = (int)$options["limit"];
        }
        if (isset($options["offset"])) {
            $query .= " OFFSET :offset";
            $params[":offset"] = (int)$options["offset"];
        }

        $stmt = $instance->db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();

        $results = [];
        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $model = new static();
            $model->hydrate($data);
            $results[] = $model;
        }
        return $results;
    }

    /**
     * Saves the current model instance to the database.
     * @return bool
     * @throws Exception
     */
    public function save(): bool
    {
        if (isset($this->id) && $this->id > 0) {
            return $this->update();
        } else {
            return $this->create();
        }
    }

    /**
     * Creates a new record in the database.
     * @return bool
     * @throws Exception
     */
    protected function create(): bool
    {
        $fields = [];
        $placeholders = [];
        $values = [];

        foreach ($this->fillable as $field) {
            if (property_exists($this, $field) && $this->$field !== null) {
                $fields[] = $field;
                $placeholders[] = ":{$field}";
                $values[":{$field}"] = $this->$field;
            }
        }

        if (empty($fields)) {
            throw new Exception("No data to insert.");
        }

        $query = "INSERT INTO {$this->table} (" . implode(", ", $fields) . ") VALUES (" . implode(", ", $placeholders) . ")";
        $stmt = $this->db->prepare($query);

        foreach ($values as $placeholder => $value) {
            $stmt->bindValue($placeholder, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }

        if ($stmt->execute()) {
            $this->id = (int)$this->db->lastInsertId();
            return true;
        }
        return false;
    }

    /**
     * Updates an existing record in the database.
     * @return bool
     * @throws Exception
     */
    protected function update(): bool
    {
        if (!isset($this->id) || $this->id <= 0) {
            throw new Exception("Cannot update a record without an ID.");
        }

        $setClauses = [];
        $values = [":id" => $this->id];

        foreach ($this->fillable as $field) {
            if (property_exists($this, $field) && $this->$field !== null) {
                $setClauses[] = "{$field} = :{$field}";
                $values[":{$field}"] = $this->$field;
            }
        }

        if (empty($setClauses)) {
            return true; // Nothing to update
        }

        $query = "UPDATE {$this->table} SET " . implode(", ", $setClauses) . " WHERE id = :id";
        $stmt = $this->db->prepare($query);

        foreach ($values as $placeholder => $value) {
            $stmt->bindValue($placeholder, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }

        return $stmt->execute();
    }

    /**
     * Deletes a record from the database.
     * @return bool
     * @throws Exception
     */
    public function delete(): bool
    {
        if (!isset($this->id) || $this->id <= 0) {
            throw new Exception("Cannot delete a record without an ID.");
        }

        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Counts total records based on filters.
     * @param array $filters
     * @return int
     * @throws Exception
     */
    public static function count(array $filters = []): int
    {
        $instance = new static();
        $query = "SELECT COUNT(*) FROM {$instance->table}";
        $params = [];

        if (!empty($filters)) {
            $conditions = [];
            foreach ($filters as $key => $value) {
                $conditions[] = "{$key} = :{$key}";
                $params[":{$key}"] = $value;
            }
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        $stmt = $instance->db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}


// includes/Validation.php
class Validation
{
    private array $errors = [];

    public function validate(array $data, array $rules): bool
    {
        foreach ($rules as $field => $fieldRules) {
            foreach ($fieldRules as $rule => $options) {
                $value = $data[$field] ?? null;

                switch ($rule) {
                    case 'required':
                        if (empty($value) && $value !== 0 && $value !== '0') {
                            $this->addError($field, "{$field} is required.");
                        }
                        break;
                    case 'email':
                        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $this->addError($field, "{$field} must be a valid email address.");
                        }
                        break;
                    case 'unique':
                        // This rule requires database interaction, which will be handled in the model.
                        // For now, we'll assume it's checked elsewhere or add a placeholder.
                        break;
                    case 'min_length':
                        if (!empty($value) && strlen($value) < $options) {
                            $this->addError($field, "{$field} must be at least {$options} characters long.");
                        }
                        break;
                    case 'max_length':
                        if (!empty($value) && strlen($value) > $options) {
                            $this->addError($field, "{$field} must not exceed {$options} characters.");
                        }
                        break;
                    case 'numeric':
                        if (!empty($value) && !is_numeric($value)) {
                            $this->addError($field, "{$field} must be a numeric value.");
                        }
                        break;
                    case 'float':
                        if (!empty($value) && !is_numeric($value) && !is_float($value)) {
                            $this->addError($field, "{$field} must be a floating point number.");
                        }
                        break;
                    case 'enum':
                        if (!empty($value) && !in_array($value, $options)) {
                            $this->addError($field, "{$field} must be one of: " . implode(', ', $options) . ".");
                        }
                        break;
                    case 'url':
                        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_URL)) {
                            $this->addError($field, "{$field} must be a valid URL.");
                        }
                        break;
                    // Add more validation rules as needed
                }
            }
        }
        return empty($this->errors);
    }

    private function addError(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = [];
        }
        $this->errors[$field][] = $message;
    }

    public function errors(): array
    {
        return $this->errors;
    }
}


// models/Vendor.php
class Vendor extends BaseModel
{
    protected string $table = 'vendors';

    public ?int $id = null;
    public ?int $user_id = null;
    public string $name;
    public string $email;
    public string $phone;
    public string $address;
    public string $city;
    public string $country;
    public ?string $zip_code = null;
    public ?string $description = null;
    public ?string $logo_url = null;
    public string $status = 'pending';
    public float $commission_rate = 0.0;
    public ?string $bank_name = null;
    public ?string $bank_account_no = null;
    public ?string $bank_swift_code = null;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    protected array $fillable = [
        'user_id', 'name', 'email', 'phone', 'address', 'city', 'country',
        'zip_code', 'description', 'logo_url', 'status', 'commission_rate',
        'bank_name', 'bank_account_no', 'bank_swift_code'
    ];

    public function __construct(array $data = [])
    {
        parent::__construct();
        if (!empty($data)) {
            $this->hydrate($data);
        }
    }

    /**
     * Hydrates the model with data from an array.
     * Overrides BaseModel hydrate to handle specific types like float.
     * @param array $data
     * @return void
     */
    public function hydrate(array $data): void
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                if ($key === 'commission_rate') {
                    $this->$key = (float)$value;
                } else {
                    $this->$key = $value;
                }
            }
        }
    }

    /**
     * Validates the vendor data.
     * @return array An array of errors, or empty if valid.
     * @throws Exception
     */
    public function validate(): array
    {
        $validator = new Validation();
        $rules = [
            'name' => ['required' => true, 'max_length' => 255],
            'email' => ['required' => true, 'email' => true, 'max_length' => 255],
            'phone' => ['required' => true, 'max_length' => 20],
            'address' => ['required' => true, 'max_length' => 255],
            'city' => ['required' => true, 'max_length' => 100],
            'country' => ['required' => true, 'max_length' => 100],
            'zip_code' => ['max_length' => 20],
            'logo_url' => ['url' => true, 'max_length' => 255],
            'status' => ['required' => true, 'enum' => ['active', 'pending', 'suspended']],
            'commission_rate' => ['required' => true, 'float' => true],
            'bank_name' => ['max_length' => 255],
            'bank_account_no' => ['max_length' => 255],
            'bank_swift_code' => ['max_length' => 20],
        ];

        $data = $this->toArray();

        if (!$validator->validate($data, $rules)) {
            return $validator->errors();
        }

        // Custom unique email validation (since Validation class is generic)
        if ($this->isEmailUnique($this->email, $this->id)) {
            return ['email' => ['Email already exists.']];
        }

        return [];
    }

    /**
     * Converts the model properties to an array.
     * @return array
     */
    public function toArray(): array
    {
        $data = [];
        foreach ($this->fillable as $field) {
            $data[$field] = $this->$field;
        }
        if ($this->id !== null) {
            $data['id'] = $this->id;
        }
        if ($this->created_at !== null) {
            $data['created_at'] = $this->created_at;
        }
        if ($this->updated_at !== null) {
            $data['updated_at'] = $this->updated_at;
        }
        return $data;
    }

    /**
     * Checks if the email is unique (for validation).
     * @param string $email
     * @param int|null $ignoreId
     * @return bool True if email is NOT unique (i.e., already exists), false otherwise.
     * @throws Exception
     */
    private function isEmailUnique(string $email, ?int $ignoreId = null): bool
    {
        $query = "SELECT COUNT(*) FROM {$this->table} WHERE email = :email";
        $params = [':email' => $email];

        if ($ignoreId !== null) {
            $query .= " AND id != :id";
            $params[':id'] = $ignoreId;
        }

        $stmt = $this->db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();
        return (bool)$stmt->fetchColumn();
    }

    /**
     * Overrides save to include validation.
     * @return bool
     * @throws Exception
     */
    public function save(): bool
    {
        $errors = $this->validate();
        if (!empty($errors)) {
            // Log errors or handle them as needed
            error_log('Vendor validation failed: ' . json_encode($errors), 3, LOG_FILE);
            throw new Exception('Validation failed: ' . json_encode($errors));
        }
        return parent::save();
    }

    // Getters for properties (example for 'name', others can be added as needed)
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
    public function getPhone(): string { return $this->phone; }
    public function getAddress(): string { return $this->address; }
    public function getCity(): string { return $this->city; }
    public function getCountry(): string { return $this->country; }
    public function getZipCode(): ?string { return $this->zip_code; }
    public function getDescription(): ?string { return $this->description; }
    public function getLogoUrl(): ?string { return $this->logo_url; }
    public function getStatus(): string { return $this->status; }
    public function getCommissionRate(): float { return $this->commission_rate; }
    public function getBankName(): ?string { return $this->bank_name; }
    public function getBankAccountNo(): ?string { return $this->bank_account_no; }
    public function getBankSwiftCode(): ?string { return $this->bank_swift_code; }
    public function getCreatedAt(): ?string { return $this->created_at; }
    public function getUpdatedAt(): ?string { return $this->updated_at; }

    // Setters for properties (example for 'name', others can be added as needed)
    public function setName(string $name): void { $this->name = $name; }
    public function setEmail(string $email): void { $this->email = $email; }
    public function setPhone(string $phone): void { $this->phone = $phone; }
    public function setAddress(string $address): void { $this->address = $address; }
    public function setCity(string $city): void { $this->city = $city; }
    public function setCountry(string $country): void { $this->country = $country; }
    public function setZipCode(?string $zip_code): void { $this->zip_code = $zip_code; }
    public function setDescription(?string $description): void { $this->description = $description; }
    public function setLogoUrl(?string $logo_url): void { $this->logo_url = $logo_url; }
    public function setStatus(string $status): void { $this->status = $status; }
    public function setCommissionRate(float $commission_rate): void { $this->commission_rate = $commission_rate; }
    public function setBankName(?string $bank_name): void { $this->bank_name = $bank_name; }
    public function setBankAccountNo(?string $bank_account_no): void { $this->bank_account_no = $bank_account_no; }
    public function setBankSwiftCode(?string $bank_swift_code): void { $this->bank_swift_code = $bank_swift_code; }
}


// api/VendorService.php
class VendorService
{
    private Vendor $vendorModel;
    private Validation $validator;

    public function __construct()
    {
        $this->vendorModel = new Vendor();
        $this->validator = new Validation();
    }

    /**
     * Creates a new vendor.
     * @param array $data
     * @return Vendor
     * @throws Exception
     */
    public function createVendor(array $data): Vendor
    {
        $vendor = new Vendor($data);
        $errors = $vendor->validate();
        if (!empty($errors)) {
            throw new Exception("Validation failed: " . json_encode($errors));
        }

        if (!$vendor->save()) {
            throw new Exception("Failed to create vendor.");
        }
        return $vendor;
    }

    /**
     * Retrieves a vendor by ID.
     * @param int $id
     * @return Vendor
     * @throws Exception
     */
    public function getVendorById(int $id): Vendor
    {
        $vendor = Vendor::find($id);
        if (!$vendor) {
            throw new Exception("Vendor not found.");
        }
        return $vendor;
    }

    /**
     * Updates an existing vendor.
     * @param int $id
     * @param array $data
     * @return Vendor
     * @throws Exception
     */
    public function updateVendor(int $id, array $data): Vendor
    {
        $vendor = $this->getVendorById($id);
        $vendor->hydrate($data);

        $errors = $vendor->validate();
        if (!empty($errors)) {
            throw new Exception("Validation failed: " . json_encode($errors));
        }

        if (!$vendor->save()) {
            throw new Exception("Failed to update vendor.");
        }
        return $vendor;
    }

    /**
     * Deletes a vendor by ID.
     * @param int $id
     * @return bool
     * @throws Exception
     */
    public function deleteVendor(int $id): bool
    {
        $vendor = $this->getVendorById($id);
        if (!$vendor->delete()) {
            throw new Exception("Failed to delete vendor.");
        }
        return true;
    }

    /**
     * Retrieves all vendors with optional filters, pagination, and sorting.
     * @param array $filters
     * @param array $options [limit, offset, orderBy, orderDirection]
     * @return array
     * @throws Exception
     */
    public function getAllVendors(array $filters = [], array $options = []): array
    {
        return Vendor::all($filters, $options);
    }

    /**
     * Counts total vendors based on filters.
     * @param array $filters
     * @return int
     * @throws Exception
     */
    public function countVendors(array $filters = []): int
    {
        return Vendor::count($filters);
    }

    /**
     * Updates the status of a vendor.
     * @param int $id
     * @param string $newStatus
     * @return Vendor
     * @throws Exception
     */
    public function updateVendorStatus(int $id, string $newStatus): Vendor
    {
        $vendor = $this->getVendorById($id);

        // Business logic: Validate new status
        $allowedStatuses = ["active", "pending", "suspended"];
        if (!in_array($newStatus, $allowedStatuses)) {
            throw new Exception("Invalid vendor status provided.");
        }

        $vendor->setStatus($newStatus);
        if (!$vendor->save()) {
            throw new Exception("Failed to update vendor status.");
        }
        // Potentially add logic for sending notifications based on status change
        return $vendor;
    }

    /**
     * Generates a CSRF token.
     * @return string
     */
    public function generateCsrfToken(): string
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION["csrf_token"])) {
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
        }
        return $_SESSION["csrf_token"];
    }

    /**
     * Validates a CSRF token.
     * @param string $token
     * @return bool
     */
    public function validateCsrfToken(string $token): bool
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        return !empty($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], $token);
    }
}


// utilities/helpers.php
// Ensure session is started for CSRF protection
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Sanitize input data.
 * @param string $data
 * @return string
 */
function sanitizeInput(string $data): string
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Redirects to a specified URL.
 * @param string $url
 * @return void
 */
function redirect(string $url): void
{
    header("Location: " . $url);
    exit();
}

/**
 * Handles exceptions and logs errors.
 * @param Throwable $exception
 * @return void
 */
function exceptionHandler(Throwable $exception): void
{
    $message = sprintf(
        "[%s] Uncaught exception: %s in %s on line %d\nStack trace:\n%s",
        date("Y-m-d H:i:s"),
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine(),
        $exception->getTraceAsString()
    );

    error_log($message, 3, LOG_FILE);

    // For production, show a generic error message
    if (defined('ENVIRONMENT') && ENVIRONMENT === 'production') {
        http_response_code(500);
        echo "An unexpected error occurred. Please try again later.";
    } else {
        // For development, show detailed error
        http_response_code(500);
        echo "<h1>Error:</h1><p>" . htmlspecialchars($exception->getMessage()) . "</p>";
        echo "<p>File: " . htmlspecialchars($exception->getFile()) . "</p>";
        echo "<p>Line: " . htmlspecialchars($exception->getLine()) . "</p>";
        echo "<h2>Stack Trace:</h2><pre>" . htmlspecialchars($exception->getTraceAsString()) . "</pre>";
    }
    exit();
}

set_exception_handler('exceptionHandler');

// Basic error logging setup
ini_set('log_errors', 'On');
ini_set('error_log', LOG_FILE);
ini_set('display_errors', 'Off'); // Never display errors in production
error_reporting(E_ALL);

// Define environment for error handling
define('ENVIRONMENT', 'development'); // Uncomment for development
// define('ENVIRONMENT', 'production'); // Uncomment for production
