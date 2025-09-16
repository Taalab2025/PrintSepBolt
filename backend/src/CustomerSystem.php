<?php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;
    private string $host = 'localhost';
    private string $db_name = 'printhub_egypt';
    private string $username = 'root';
    private string $password = '';
    private string $charset = 'utf8mb4';

    private function __construct()
    {
        $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            self::$instance = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            // Log the error for debugging purposes
            error_log("Database connection error: " . $e->getMessage());
            // In a production environment, you might want to throw a more generic exception
            // or display a user-friendly error message without revealing sensitive details.
            throw new \RuntimeException("Database connection failed.");
        }
    }

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            new Database(); // This will initialize self::$instance
        }
        return self::$instance;
    }

    /**
     * Prevents cloning of the instance.
     */
    private function __clone() {}

    /**
     * Prevents unserialization of the instance.
     */
    public function __wakeup()
    {
        throw new \RuntimeException("Cannot unserialize a singleton.");
    }
}


<?php

namespace App\Models;

use App\Core\Database;
use PDO;
use PDOException;

abstract class BaseModel
{
    protected PDO $db;
    protected string $table;
    protected string $primaryKey = 'id';
    protected array $fillable = []; // Columns that can be mass-assigned

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Get all records from the table.
     * @param array $columns Columns to select
     * @return array
     */
    public function all(array $columns = ['*']): array
    {
        $cols = implode(', ', $columns);
        $stmt = $this->db->prepare("SELECT {$cols} FROM {$this->table}");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Find a record by its primary key.
     * @param int $id
     * @param array $columns Columns to select
     * @return array|false
     */
    public function find(int $id, array $columns = ['*'])
    {
        $cols = implode(', ', $columns);
        $stmt = $this->db->prepare("SELECT {$cols} FROM {$this->table} WHERE {$this->primaryKey} = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Find records by a specific column and value.
     * @param string $column
     * @param mixed $value
     * @param array $columns Columns to select
     * @return array
     */
    public function where(string $column, $value, array $columns = ['*']): array
    {
        $cols = implode(', ', $columns);
        $stmt = $this->db->prepare("SELECT {$cols} FROM {$this->table} WHERE {$column} = :value");
        $stmt->bindParam(':value', $value);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Create a new record.
     * @param array $data
     * @return int|false Inserted ID or false on failure
     */
    public function create(array $data)
    {
        $filteredData = $this->filterFillable($data);
        if (empty($filteredData)) {
            return false; // No fillable data provided
        }

        $columns = implode(', ', array_keys($filteredData));
        $placeholders = ':' . implode(', :', array_keys($filteredData));

        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);

        foreach ($filteredData as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }

        try {
            $stmt->execute();
            return (int)$this->db->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error creating record in {$this->table}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update an existing record.
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $filteredData = $this->filterFillable($data);
        if (empty($filteredData)) {
            return false; // No fillable data provided
        }

        $setClauses = [];
        foreach ($filteredData as $key => $value) {
            $setClauses[] = "{$key} = :{$key}";
        }
        $setClause = implode(', ', $setClauses);

        $sql = "UPDATE {$this->table} SET {$setClause} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($sql);

        foreach ($filteredData as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error updating record in {$this->table}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete a record by its primary key.
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error deleting record from {$this->table}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Filter data to only include fillable columns.
     * @param array $data
     * @return array
     */
    protected function filterFillable(array $data): array
    {
        return array_filter($data, fn($key) => in_array($key, $this->fillable), ARRAY_FILTER_USE_KEY);
    }

    /**
     * Get records with pagination, sorting, and filtering.
     * @param array $filters Associative array of column => value for filtering
     * @param string $orderBy Column to order by
     * @param string $orderDirection 'ASC' or 'DESC'
     * @param int $limit Number of records per page
     * @param int $offset Offset for pagination
     * @param array $columns Columns to select
     * @return array
     */
    public function getPaginated(
        array $filters = [],
        string $orderBy = 'id',
        string $orderDirection = 'ASC',
        int $limit = 10,
        int $offset = 0,
        array $columns = ['*']
    ): array
    {
        $cols = implode(', ', $columns);
        $sql = "SELECT {$cols} FROM {$this->table}";
        $params = [];

        if (!empty($filters)) {
            $whereClauses = [];
            foreach ($filters as $column => $value) {
                $whereClauses[] = "{$column} = :filter_{$column}";
                $params[":filter_{$column}"] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        $sql .= " ORDER BY {$orderBy} {$orderDirection} LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Count total records with optional filters.
     * @param array $filters Associative array of column => value for filtering
     * @return int
     */
    public function count(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        $params = [];

        if (!empty($filters)) {
            $whereClauses = [];
            foreach ($filters as $column => $value) {
                $whereClauses[] = "{$column} = :filter_{$column}";
                $params[":filter_{$column}"] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}


<?php

namespace App\Models;

use App\Core\Database;
use App\Models\BaseModel;
use App\Models\CustomerProfile;
use App\Models\CustomerPreference;
use App\Utils\InputValidator;
use PDOException;

class Customer extends BaseModel
{
    protected string $table = 'customers';
    protected array $fillable = ['email', 'password_hash', 'status'];

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Register a new customer.
     * @param string $email
     * @param string $password
     * @return int|false Inserted customer ID or false on failure
     */
    public function register(string $email, string $password)
    {
        // Input validation and sanitization
        $sanitizedEmail = InputValidator::sanitizeEmail($email);
        if (!InputValidator::validateEmail($sanitizedEmail)) {
            error_log("Validation Error: Invalid email format for '{$email}'.");
            return false;
        }
        if (!InputValidator::validatePassword($password)) {
            error_log("Validation Error: Password does not meet complexity requirements.");
            return false;
        }

        try {
            // Check if email already exists
            $existingCustomer = $this->where('email', $sanitizedEmail);
            if (!empty($existingCustomer)) {
                error_log("Registration Error: Email '{$sanitizedEmail}' already registered.");
                return false;
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $data = [
                'email' => $sanitizedEmail,
                'password_hash' => $passwordHash,
                'status' => 'inactive' // Account might need activation
            ];

            return $this->create($data);
        } catch (PDOException $e) {
            error_log("Database Error during customer registration: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Authenticate a customer.
     * @param string $email
     * @param string $password
     * @return array|false Customer data if authenticated, false otherwise
     */
    public function authenticate(string $email, string $password)
    {
        $sanitizedEmail = InputValidator::sanitizeEmail($email);
        if (!InputValidator::validateEmail($sanitizedEmail)) {
            error_log("Authentication Error: Invalid email format for '{$email}'.");
            return false;
        }

        try {
            $customer = $this->where('email', $sanitizedEmail);

            if (empty($customer)) {
                error_log("Authentication Error: Customer with email '{$sanitizedEmail}' not found.");
                return false; // Customer not found
            }

            $customer = $customer[0]; // Get the first result

            if (password_verify($password, $customer['password_hash'])) {
                unset($customer['password_hash']); // Remove password hash before returning
                return $customer;
            }

            error_log("Authentication Error: Incorrect password for email '{$sanitizedEmail}'.");
            return false; // Incorrect password
        } catch (PDOException $e) {
            error_log("Database Error during customer authentication: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get customer profile.
     * @param int $customerId
     * @return array|false
     */
    public function getProfile(int $customerId)
    {
        if (!is_numeric($customerId) || $customerId <= 0) {
            error_log("Validation Error: Invalid customer ID '{$customerId}'.");
            return false;
        }
        try {
            $profileModel = new CustomerProfile();
            return $profileModel->getProfileByCustomerId($customerId);
        } catch (PDOException $e) {
            error_log("Database Error fetching customer profile for ID '{$customerId}': " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get customer preferences.
     * @param int $customerId
     * @return array|false
     */
    public function getPreferences(int $customerId)
    {
        if (!is_numeric($customerId) || $customerId <= 0) {
            error_log("Validation Error: Invalid customer ID '{$customerId}'.");
            return false;
        }
        try {
            $preferenceModel = new CustomerPreference();
            return $preferenceModel->getPreferencesByCustomerId($customerId);
        } catch (PDOException $e) {
            error_log("Database Error fetching customer preferences for ID '{$customerId}': " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update customer status.
     * @param int $customerId
     * @param string $status
     * @return bool
     */
    public function updateStatus(int $customerId, string $status): bool
    {
        if (!is_numeric($customerId) || $customerId <= 0) {
            error_log("Validation Error: Invalid customer ID '{$customerId}'.");
            return false;
        }
        $validStatuses = ['active', 'inactive', 'suspended'];
        if (!in_array($status, $validStatuses)) {
            error_log("Validation Error: Invalid customer status '{$status}'. Must be one of: " . implode(', ', $validStatuses));
            return false;
        }
        try {
            return $this->update($customerId, ['status' => $status]);
        } catch (PDOException $e) {
            error_log("Database Error updating customer status for ID '{$customerId}': " . $e->getMessage());
            return false;
        }
    }

    /**
     * Search and filter customers with pagination and sorting.
     * @param array $filters Associative array of column => value for filtering
     * @param string $orderBy Column to order by
     * @param string $orderDirection 'ASC' or 'DESC'
     * @param int $limit Number of records per page
     * @param int $offset Offset for pagination
     * @param array $columns Columns to select
     * @return array
     */
    public function searchCustomers(
        array $filters = [],
        string $orderBy = 'id',
        string $orderDirection = 'ASC',
        int $limit = 10,
        int $offset = 0,
        array $columns = ['*']
    ): array
    {
        try {
            return $this->getPaginated($filters, $orderBy, $orderDirection, $limit, $offset, $columns);
        } catch (PDOException $e) {
            error_log("Database Error searching customers: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get total count of customers with optional filters.
     * @param array $filters Associative array of column => value for filtering
     * @return int
     */
    public function countCustomers(array $filters = []): int
    {
        try {
            return $this->count($filters);
        } catch (PDOException $e) {
            error_log("Database Error counting customers: " . $e->getMessage());
            return 0;
        }
    }
}


<?php

namespace App\Models;

use App\Models\BaseModel;
use App\Utils\InputValidator;
use PDOException;

class CustomerProfile extends BaseModel
{
    protected string $table = 'customer_profiles';
    protected array $fillable = [
        'customer_id', 'first_name', 'last_name', 'phone_number',
        'address_line1', 'address_line2', 'city', 'state', 'postal_code',
        'country', 'date_of_birth', 'profile_picture_url'
    ];

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Create or update a customer profile.
     * @param int $customerId
     * @param array $data
     * @return int|false Inserted/updated profile ID or false on failure
     */
    public function createOrUpdateProfile(int $customerId, array $data)
    {
        if (!is_numeric($customerId) || $customerId <= 0) {
            error_log("Validation Error: Invalid customer ID '{$customerId}'.");
            return false;
        }

        // Sanitize and validate input data
        $sanitizedData = [];
        $sanitizedData['customer_id'] = $customerId;
        $sanitizedData['first_name'] = InputValidator::sanitizeString($data['first_name'] ?? '');
        $sanitizedData['last_name'] = InputValidator::sanitizeString($data['last_name'] ?? '');
        $sanitizedData['phone_number'] = InputValidator::sanitizeString($data['phone_number'] ?? '');
        $sanitizedData['address_line1'] = InputValidator::sanitizeString($data['address_line1'] ?? '');
        $sanitizedData['address_line2'] = InputValidator::sanitizeString($data['address_line2'] ?? '');
        $sanitizedData['city'] = InputValidator::sanitizeString($data['city'] ?? '');
        $sanitizedData['state'] = InputValidator::sanitizeString($data['state'] ?? '');
        $sanitizedData['postal_code'] = InputValidator::sanitizeString($data['postal_code'] ?? '');
        $sanitizedData['country'] = InputValidator::sanitizeString($data['country'] ?? 'Egypt');
        $sanitizedData['date_of_birth'] = InputValidator::sanitizeString($data['date_of_birth'] ?? '');
        $sanitizedData['profile_picture_url'] = InputValidator::sanitizeString($data['profile_picture_url'] ?? '');

        // Basic validation for required fields
        if (!InputValidator::validateNotEmpty($sanitizedData['first_name'])) {
            error_log("Validation Error: First name cannot be empty.");
            return false;
        }
        if (!InputValidator::validateNotEmpty($sanitizedData['last_name'])) {
            error_log("Validation Error: Last name cannot be empty.");
            return false;
        }
        if (!empty($sanitizedData['date_of_birth']) && !InputValidator::validateDate($sanitizedData['date_of_birth'])) {
            error_log("Validation Error: Invalid date of birth format.");
            return false;
        }
        if (!empty($sanitizedData['profile_picture_url']) && !InputValidator::validateUrl($sanitizedData['profile_picture_url'])) {
            error_log("Validation Error: Invalid profile picture URL format.");
            return false;
        }

        try {
            // Check if a profile already exists for this customer
            $existingProfile = $this->where('customer_id', $customerId);

            if (!empty($existingProfile)) {
                // Update existing profile
                return $this->update($existingProfile[0]['id'], $sanitizedData);
            } else {
                // Create new profile
                return $this->create($sanitizedData);
            }
        } catch (PDOException $e) {
            error_log("Database Error during customer profile create/update for ID '{$customerId}': " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get a customer profile by customer ID.
     * @param int $customerId
     * @return array|false
     */
    public function getProfileByCustomerId(int $customerId)
    {
        if (!is_numeric($customerId) || $customerId <= 0) {
            error_log("Validation Error: Invalid customer ID '{$customerId}'.");
            return false;
        }
        try {
            $profile = $this->where('customer_id', $customerId);
            return !empty($profile) ? $profile[0] : false;
        } catch (PDOException $e) {
            error_log("Database Error fetching customer profile for ID '{$customerId}': " . $e->getMessage());
            return false;
        }
    }
}


<?php

namespace App\Models;

use App\Models\BaseModel;
use App\Utils\InputValidator;
use PDOException;

class CustomerPreference extends BaseModel
{
    protected string $table = 'customer_preferences';
    protected array $fillable = [
        'customer_id', 'language', 'currency', 'notification_email',
        'notification_sms', 'marketing_opt_in', 'theme'
    ];

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Create or update customer preferences.
     * @param int $customerId
     * @param array $data
     * @return int|false Inserted/updated preference ID or false on failure
     */
    public function createOrUpdatePreferences(int $customerId, array $data)
    {
        if (!is_numeric($customerId) || $customerId <= 0) {
            error_log("Validation Error: Invalid customer ID '{$customerId}'.");
            return false;
        }

        // Sanitize and validate input data
        $sanitizedData = [];
        $sanitizedData['customer_id'] = $customerId;
        $sanitizedData['language'] = InputValidator::sanitizeString($data['language'] ?? 'en');
        $sanitizedData['currency'] = InputValidator::sanitizeString($data['currency'] ?? 'EGP');
        $sanitizedData['notification_email'] = filter_var($data['notification_email'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $sanitizedData['notification_sms'] = filter_var($data['notification_sms'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $sanitizedData['marketing_opt_in'] = filter_var($data['marketing_opt_in'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $sanitizedData['theme'] = InputValidator::sanitizeString($data['theme'] ?? 'light');

        // Basic validation for language and currency (can be expanded with a list of allowed values)
        $allowedLanguages = ['en', 'ar']; // Example allowed languages
        if (!in_array($sanitizedData['language'], $allowedLanguages)) {
            error_log("Validation Error: Invalid language '{$sanitizedData['language']}'.");
            return false;
        }

        $allowedCurrencies = ['EGP', 'USD', 'EUR']; // Example allowed currencies
        if (!in_array($sanitizedData['currency'], $allowedCurrencies)) {
            error_log("Validation Error: Invalid currency '{$sanitizedData['currency']}'.");
            return false;
        }

        try {
            // Check if preferences already exist for this customer
            $existingPreferences = $this->where('customer_id', $customerId);

            if (!empty($existingPreferences)) {
                // Update existing preferences
                return $this->update($existingPreferences[0]['id'], $sanitizedData);
            } else {
                // Create new preferences
                return $this->create($sanitizedData);
            }
        } catch (PDOException $e) {
            error_log("Database Error during customer preferences create/update for ID '{$customerId}': " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get customer preferences by customer ID.
     * @param int $customerId
     * @return array|false
     */
    public function getPreferencesByCustomerId(int $customerId)
    {
        if (!is_numeric($customerId) || $customerId <= 0) {
            error_log("Validation Error: Invalid customer ID '{$customerId}'.");
            return false;
        }
        try {
            $preferences = $this->where('customer_id', $customerId);
            return !empty($preferences) ? $preferences[0] : false;
        } catch (PDOException $e) {
            error_log("Database Error fetching customer preferences for ID '{$customerId}': " . $e->getMessage());
            return false;
        }
    }
}


<?php

namespace App\Utils;

class InputValidator
{
    /**
     * Sanitize a string input.
     * Removes HTML tags and encodes special characters.
     * @param string $input
     * @return string
     */
    public static function sanitizeString(string $input): string
    {
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sanitize an email input.
     * @param string $input
     * @return string
     */
    public static function sanitizeEmail(string $input): string
    {
        return filter_var(trim($input), FILTER_SANITIZE_EMAIL);
    }

    /**
     * Sanitize an integer input.
     * @param mixed $input
     * @return int|false
     */
    public static function sanitizeInt($input)
    {
        return filter_var($input, FILTER_SANITIZE_NUMBER_INT);
    }

    /**
     * Validate an email address.
     * @param string $email
     * @return bool
     */
    public static function validateEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validate a password strength.
     * Requires at least 8 characters, one uppercase, one lowercase, one number, one special character.
     * @param string $password
     * @return bool
     */
    public static function validatePassword(string $password): bool
    {
        // Minimum 8 characters, at least one uppercase letter, one lowercase letter, one number and one special character
        return preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\da-zA-Z]).{8,}$/", $password);
    }

    /**
     * Validate if a string is not empty.
     * @param string $input
     * @return bool
     */
    public static function validateNotEmpty(string $input): bool
    {
        return !empty(trim($input));
    }

    /**
     * Validate if a date string is in a valid format (YYYY-MM-DD).
     * @param string $date
     * @return bool
     */
    public static function validateDate(string $date): bool
    {
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }

    /**
     * Validate if a URL is valid.
     * @param string $url
     * @return bool
     */
    public static function validateUrl(string $url): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
}


<?php

namespace App\Core;

class SessionManager
{
    /**
     * Start the session securely.
     */
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            // Set session cookie parameters
            session_set_cookie_params([
                'lifetime' => 3600, // 1 hour
                'path' => '/',
                'domain' => $_SERVER['HTTP_HOST'],
                'secure' => true, // Only send cookie over HTTPS
                'httponly' => true, // Prevent JavaScript access to cookie
                'samesite' => 'Lax' // CSRF protection
            ]);
            session_start();
            self::regenerateId();
        }
    }

    /**
     * Regenerate session ID to prevent session fixation attacks.
     */
    public static function regenerateId(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    /**
     * Set a session variable.
     * @param string $key
     * @param mixed $value
     */
    public static function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Get a session variable.
     * @param string $key
     * @param mixed $default Default value if key not found
     * @return mixed
     */
    public static function get(string $key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Check if a session variable exists.
     * @param string $key
     * @return bool
     */
    public static function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    /**
     * Remove a session variable.
     * @param string $key
     */
    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Destroy the session.
     */
    public static function destroy(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            $params = session_get_cookie_params();
            setcookie(session_name(), 
                      '', 
                      time() - 42000, 
                      $params["path"],
                      $params["domain"],
                      $params["secure"],
                      $params["httponly"]);
            session_destroy();
        }
    }
}


<?php

namespace App\Core;

use App\Core\SessionManager;

class CsrfTokenManager
{
    private const CSRF_TOKEN_KEY = 'csrf_token';

    /**
     * Generate a new CSRF token and store it in the session.
     * @return string The generated CSRF token.
     */
    public static function generateToken(): string
    {
        if (SessionManager::get(self::CSRF_TOKEN_KEY) === null) {
            $token = bin2hex(random_bytes(32));
            SessionManager::set(self::CSRF_TOKEN_KEY, $token);
        } else {
            $token = SessionManager::get(self::CSRF_TOKEN_KEY);
        }
        return $token;
    }

    /**
     * Validate a CSRF token against the one stored in the session.
     * @param string $token The token to validate.
     * @return bool True if the token is valid, false otherwise.
     */
    public static function validateToken(string $token): bool
    {
        $sessionToken = SessionManager::get(self::CSRF_TOKEN_KEY);
        return $sessionToken !== null && hash_equals($sessionToken, $token);
    }

    /**
     * Remove the CSRF token from the session.
     */
    public static function removeToken(): void
    {
        SessionManager::remove(self::CSRF_TOKEN_KEY);
    }
}


<?php

namespace App\Core;

class ErrorLogger
{
    private static string $logFile = __DIR__ . '/../../logs/application.log';

    /**
     * Initialize error logging.
     */
    public static function init(): void
    {
        ini_set('display_errors', 'Off');
        ini_set('log_errors', 'On');
        ini_set('error_log', self::$logFile);

        set_exception_handler([self::class, 'handleException']);
        set_error_handler([self::class, 'handleError']);
        register_shutdown_function([self::class, 'handleShutdown']);
    }

    /**
     * Log an error message.
     * @param string $message
     * @param array $context Additional context for the log
     */
    public static function logError(string $message, array $context = []): void
    {
        $logEntry = '[' . date('Y-m-d H:i:s') . '] ERROR: ' . $message;
        if (!empty($context)) {
            $logEntry .= ' Context: ' . json_encode($context);
        }
        error_log($logEntry);
    }

    /**
     * Custom exception handler.
     * @param \Throwable $exception
     */
    public static function handleException(\Throwable $exception): void
    {
        self::logError(
            'Uncaught exception: ' . $exception->getMessage(),
            [
                'code' => $exception->getCode(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString()
            ]
        );
        // In a production environment, you might want to display a generic error page
        http_response_code(500);
        echo 'An unexpected error occurred.';
        exit();
    }

    /**
     * Custom error handler.
     * @param int $errno
     * @param string $errstr
     * @param string $errfile
     * @param int $errline
     */
    public static function handleError(int $errno, string $errstr, string $errfile, int $errline): bool
    {
        // Ignore errors suppressed with the @ operator
        if (!(error_reporting() & $errno)) {
            return false;
        }

        // Log only critical errors, warnings, and notices
        if ($errno === E_USER_ERROR || $errno === E_RECOVERABLE_ERROR || $errno === E_WARNING || $errno === E_NOTICE) {
            self::logError(
                'PHP Error: ' . $errstr,
                [
                    'type' => self::getErrorMessageType($errno),
                    'file' => $errfile,
                    'line' => $errline
                ]
            );
        }

        // Don't execute PHP's internal error handler
        return true;
    }

    /**
     * Handle fatal errors that occur during shutdown.
     */
    public static function handleShutdown(): void
    {
        $error = error_get_last();
        if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
            self::logError(
                'Fatal Error: ' . $error['message'],
                [
                    'file' => $error['file'],
                    'line' => $error['line']
                ]
            );
            http_response_code(500);
            echo 'A critical error occurred.';
        }
    }

    /**
     * Get error message type string from error number.
     * @param int $errno
     * @return string
     */
    private static function getErrorMessageType(int $errno): string
    {
        return match ($errno) {
            E_ERROR => 'E_ERROR',
            E_WARNING => 'E_WARNING',
            E_PARSE => 'E_PARSE',
            E_NOTICE => 'E_NOTICE',
            E_CORE_ERROR => 'E_CORE_ERROR',
            E_CORE_WARNING => 'E_CORE_WARNING',
            E_COMPILE_ERROR => 'E_COMPILE_ERROR',
            E_COMPILE_WARNING => 'E_COMPILE_WARNING',
            E_USER_ERROR => 'E_USER_ERROR',
            E_USER_WARNING => 'E_USER_WARNING',
            E_USER_NOTICE => 'E_USER_NOTICE',
            E_STRICT => 'E_STRICT',
            E_RECOVERABLE_ERROR => 'E_RECOVERABLE_ERROR',
            E_DEPRECATED => 'E_DEPRECATED',
            E_USER_DEPRECATED => 'E_USER_DEPRECATED',
            default => 'UNKNOWN_ERROR',
        };
    }
}
