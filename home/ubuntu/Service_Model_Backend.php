<?php

// config/Database.php
class Database {
    private $host = 'localhost';
    private $db_name = 'printhub_egypt';
    private $username = 'root';
    private $password = '';
    private $conn;

    public function connect() {
        $this->conn = null;
        try {
            $this->conn = new PDO('mysql:host=' . $this->host . ';dbname=' . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            error_log('Connection Error: ' . $e->getMessage());
            // In a production environment, you might want to throw a more generic error or redirect
            http_response_code(500);
            die('Database connection failed. Please try again later.');
        }
        return $this->conn;
    }

    public function __destruct() {
        $this->conn = null;
    }
}

// Start session management if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// includes/Validator.php
class Validator {

    public static function sanitizeString($input) {
        return htmlspecialchars(strip_tags(trim($input)));
    }

    public static function sanitizeEmail($input) {
        return filter_var(trim($input), FILTER_SANITIZE_EMAIL);
    }

    public static function sanitizeInt($input) {
        return filter_var(trim($input), FILTER_SANITIZE_NUMBER_INT);
    }

    public static function sanitizeFloat($input) {
        return filter_var(trim($input), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }

    public static function validateString($input, $minLength = 1, $maxLength = 255) {
        $length = strlen($input);
        return ($length >= $minLength && $length <= $maxLength);
    }

    public static function validateEmail($input) {
        return filter_var($input, FILTER_VALIDATE_EMAIL);
    }

    public static function validateInt($input, $min = null, $max = null) {
        if (!filter_var($input, FILTER_VALIDATE_INT)) {
            return false;
        }
        if ($min !== null && $input < $min) {
            return false;
        }
        if ($max !== null && $input > $max) {
            return false;
        }
        return true;
    }

    public static function validateFloat($input, $min = null, $max = null) {
        if (!filter_var($input, FILTER_VALIDATE_FLOAT)) {
            return false;
        }
        if ($min !== null && $input < $min) {
            return false;
        }
        if ($max !== null && $input > $max) {
            return false;
        }
        return true;
    }

    public static function validateCSRFToken($token) {
        if (empty($_SESSION["csrf_token"]) || empty($token) || $_SESSION["csrf_token"] !== $token) {
            return false;
        }
        return true;
    }

    public static function generateCSRFToken() {
        if (empty($_SESSION["csrf_token"])) {
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
        }
        return $_SESSION["csrf_token"];
    }
}

// models/Service.php
class Service {
    private $conn;
    private $table = 'services';

    // Service Properties
    public $id;
    public $name;
    public $description;
    public $price;
    public $category_id;
    public $created_at;

    // Constructor with DB
    public function __construct($db) {
        $this->conn = $db;
    }

    // Get Services
    public function read() {
        $query = 'SELECT
                    s.id,
                    s.name,
                    s.description,
                    s.price,
                    s.category_id,
                    s.created_at
                  FROM
                    ' . $this->table . ' s
                  ORDER BY
                    s.created_at DESC';

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Get Single Service
    public function read_single() {
        $query = 'SELECT
                    s.id,
                    s.name,
                    s.description,
                    s.price,
                    s.category_id,
                    s.created_at
                  FROM
                    ' . $this->table . ' s
                  WHERE
                    s.id = ?
                  LIMIT 0,1';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->price = $row['price'];
            $this->category_id = $row['category_id'];
            $this->created_at = $row['created_at'];
            return true;
        }
        return false;
    }

    // Create Service
    public function create() {
        $query = 'INSERT INTO ' . $this->table . ' SET name = :name, description = :description, price = :price, category_id = :category_id';

        $stmt = $this->conn->prepare($query);

        // Clean data
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));

        // Bind data
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':category_id', $this->category_id);

        if($stmt->execute()) {
            return true;
        }

        error_log("Service Create Error: " . $stmt->errorInfo()[2]);
        return false;
    }

    // Update Service
    public function update() {
        $query = 'UPDATE ' . $this->table . ' SET name = :name, description = :description, price = :price, category_id = :category_id WHERE id = :id';

        $stmt = $this->conn->prepare($query);

        // Clean data
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind data
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':category_id', $this->category_id);
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
            return true;
        }

        error_log("Service Update Error: " . $stmt->errorInfo()[2]);
        return false;
    }

    // Delete Service
    public function delete() {
        $query = 'DELETE FROM ' . $this->table . ' WHERE id = :id';

        $stmt = $this->conn->prepare($query);

        // Clean data
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
            return true;
        }

        error_log("Service Delete Error: " . $stmt->errorInfo()[2]);
        return false;
    }
}

// api/service/create.php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With");

include_once __DIR__ . "/../../config/Database.php";
include_once __DIR__ . "/../../models/Service.php";
include_once __DIR__ . "/../../includes/Validator.php";

// Instantiate DB & connect
$database = new Database();
$db = $database->connect();

// Instantiate service object
$service = new Service($db);

// Get raw posted data
$data = json_decode(file_get_contents("php://input"));

// Validate and Sanitize input
$errors = [];

if (!isset($data->name) || !Validator::validateString($data->name, 2, 100)) {
    $errors[] = "Name is required and must be between 2 and 100 characters.";
}
if (!isset($data->description) || !Validator::validateString($data->description, 10, 500)) {
    $errors[] = "Description is required and must be between 10 and 500 characters.";
}
if (!isset($data->price) || !Validator::validateFloat($data->price, 0)) {
    $errors[] = "Price is required and must be a valid positive number.";
}
if (!isset($data->category_id) || !Validator::validateInt($data->category_id, 1)) {
    $errors[] = "Category ID is required and must be a positive integer.";
}

// CSRF Protection (example - needs proper implementation with session/token management)
if (!isset($data->csrf_token) || !Validator::validateCSRFToken($data->csrf_token)) {
    $errors[] = "Invalid CSRF token.";
    http_response_code(403); // Forbidden
    echo json_encode(["message" => "CSRF token validation failed."]);
    exit();
}

if (!empty($errors)) {
    echo json_encode([
        "message" => "Validation Errors",
        "errors" => $errors
    ]);
    http_response_code(400);
    exit();
}

$service->name = Validator::sanitizeString($data->name);
$service->description = Validator::sanitizeString($data->description);
$service->price = Validator::sanitizeFloat($data->price);
$service->category_id = Validator::sanitizeInt($data->category_id);

// Create service
if($service->create()) {
    echo json_encode(
        array("message" => "Service Created")
    );
} else {
    echo json_encode(
        array("message" => "Service Not Created")
    );
}

// api/service/read.php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include_once __DIR__ . "/../../config/Database.php";
include_once __DIR__ . "/../../models/Service.php";

// Instantiate DB & connect
$database = new Database();
$db = $database->connect();

// Instantiate service object
$service = new Service($db);

// Service query
$result = $service->read();
// Get row count
$num = $result->rowCount();

// Check if any services
if($num > 0) {
    // Service array
    $services_arr = array();
    $services_arr["data"] = array();

    while($row = $result->fetch(PDO::FETCH_ASSOC)) {
        extract($row);

        $service_item = array(
            "id" => $id,
            "name" => $name,
            "description" => html_entity_decode($description),
            "price" => $price,
            "category_id" => $category_id,
            "created_at" => $created_at
        );

        // Push to "data"
        array_push($services_arr["data"], $service_item);
    }

    // Turn to JSON & output
    echo json_encode($services_arr);

} else {
    // No Services
    echo json_encode(
        array("message" => "No Services Found")
    );
}

// api/service/read_single.php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include_once __DIR__ . "/../../config/Database.php";
include_once __DIR__ . "/../../models/Service.php";

// Instantiate DB & connect
$database = new Database();
$db = $database->connect();

// Instantiate service object
$service = new Service($db);

// Get ID
$service->id = isset($_GET["id"]) ? $_GET["id"] : die();

// Get service
if($service->read_single()) {
    $service_arr = array(
        "id" => $service->id,
        "name" => $service->name,
        "description" => html_entity_decode($service->description),
        "price" => $service->price,
        "category_id" => $service->category_id,
        "created_at" => $service->created_at
    );

    // Make JSON
    print_r(json_encode($service_arr));
} else {
    echo json_encode(array("message" => "Service Not Found"));
}

// api/service/update.php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With");

include_once __DIR__ . "/../../config/Database.php";
include_once __DIR__ . "/../../models/Service.php";
include_once __DIR__ . "/../../includes/Validator.php";

// Instantiate DB & connect
$database = new Database();
$db = $database->connect();

// Instantiate service object
$service = new Service($db);

// Get raw posted data
$data = json_decode(file_get_contents("php://input"));

// Validate and Sanitize input
$errors = [];

if (!isset($data->id) || !Validator::validateInt($data->id, 1)) {
    $errors[] = "ID is required and must be a positive integer.";
}
if (!isset($data->name) || !Validator::validateString($data->name, 2, 100)) {
    $errors[] = "Name is required and must be between 2 and 100 characters.";
}
if (!isset($data->description) || !Validator::validateString($data->description, 10, 500)) {
    $errors[] = "Description is required and must be between 10 and 500 characters.";
}
if (!isset($data->price) || !Validator::validateFloat($data->price, 0)) {
    $errors[] = "Price is required and must be a valid positive number.";
}
if (!isset($data->category_id) || !Validator::validateInt($data->category_id, 1)) {
    $errors[] = "Category ID is required and must be a positive integer.";
}

if (!empty($errors)) {
    echo json_encode([
        "message" => "Validation Errors",
        "errors" => $errors
    ]);
    http_response_code(400);
    exit();
}

// Set ID to update
$service->id = Validator::sanitizeInt($data->id);
$service->name = Validator::sanitizeString($data->name);
$service->description = Validator::sanitizeString($data->description);
$service->price = Validator::sanitizeFloat($data->price);
$service->category_id = Validator::sanitizeInt($data->category_id);

// Update service
if($service->update()) {
    echo json_encode(
        array("message" => "Service Updated")
    );
} else {
    echo json_encode(
        array("message" => "Service Not Updated")
    );
}

// api/service/delete.php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With");

include_once __DIR__ . "/../../config/Database.php";
include_once __DIR__ . "/../../models/Service.php";
include_once __DIR__ . "/../../includes/Validator.php";

// Instantiate DB & connect
$database = new Database();
$db = $database->connect();

// Instantiate service object
$service = new Service($db);

// Get raw posted data
$data = json_decode(file_get_contents("php://input"));

// Validate input
$errors = [];
if (!isset($data->id) || !Validator::validateInt($data->id, 1)) {
    $errors[] = "ID is required and must be a positive integer.";
}

if (!empty($errors)) {
    echo json_encode([
        "message" => "Validation Errors",
        "errors" => $errors
    ]);
    http_response_code(400);
    exit();
}

// Set ID to delete
$service->id = Validator::sanitizeInt($data->id);

// Delete service
if($service->delete()) {
    echo json_encode(
        array("message" => "Service Deleted")
    );
} else {
    echo json_encode(
        array("message" => "Service Not Deleted")
    );
}
?>