<?php

require_once __DIR__ . "/../init.php";

use PrintHub\Notifications\Includes\Services\NotificationService;
use PrintHub\Notifications\Includes\Repositories\EmailTemplateRepository;
use PrintHub\Notifications\Includes\Utilities\Security;

header("Content-Type: application/json");

// Basic authentication check (replace with actual authentication mechanism)
function authenticate() {
    // For demonstration purposes, a simple token check. 
    // In a real application, this would involve JWT, session, or API key validation.
    $headers = getallheaders();
    if (!isset($headers["Authorization"]) || $headers["Authorization"] !== "Bearer YOUR_API_SECRET_KEY") {
        http_response_code(401);
        echo json_encode(["status" => "error", "message" => "Unauthorized"]);
        exit();
    }
}

// Uncomment and implement proper authentication for production
// authenticate();

$method = $_SERVER["REQUEST_METHOD"];
$requestUri = explode("/", trim($_SERVER["REQUEST_URI"], "/"));

// Assuming API base path is /api
$apiPathIndex = array_search("api", $requestUri);
$endpoint = isset($requestUri[$apiPathIndex + 1]) ? $requestUri[$apiPathIndex + 1] : null;
$id = isset($requestUri[$apiPathIndex + 2]) ? (int)$requestUri[$apiPathIndex + 2] : null;

$notificationService = new NotificationService();
$emailTemplateRepository = new EmailTemplateRepository();

switch ($endpoint) {
    case "templates":
        switch ($method) {
            case "GET":
                if ($id) {
                    $template = $emailTemplateRepository->findById($id);
                    if ($template) {
                        echo json_encode(["status" => "success", "data" => $template]);
                    } else {
                        http_response_code(404);
                        echo json_encode(["status" => "error", "message" => "Template not found"]);
                    }
                } else {
                    $filters = Security::sanitizeInputs($_GET);
                    $page = isset($filters["page"]) ? (int)$filters["page"] : 1;
                    $limit = isset($filters["limit"]) ? (int)$filters["limit"] : 10;
                    $offset = ($page - 1) * $limit;
                    $orderBy = $filters["orderBy"] ?? "created_at";
                    $orderDir = $filters["orderDir"] ?? "DESC";

                    unset($filters["page"], $filters["limit"], $filters["orderBy"], $filters["orderDir"]);

                    $templates = $emailTemplateRepository->getAll($filters, $limit, $offset, $orderBy, $orderDir);
                    $total = $emailTemplateRepository->countAll($filters);

                    echo json_encode([
                        "status" => "success",
                        "data" => $templates,
                        "meta" => [
                            "total" => $total,
                            "page" => $page,
                            "limit" => $limit,
                            "totalPages" => ceil($total / $limit)
                        ]
                    ]);
                }
                break;
            case "POST":
                if (!isset($_SERVER["HTTP_X_CSRF_TOKEN"]) || !Security::validateCsrfToken($_SERVER["HTTP_X_CSRF_TOKEN"])) {
                    http_response_code(403);
                    echo json_encode(["status" => "error", "message" => "CSRF token mismatch."]);
                    exit();
                }
                $data = json_decode(file_get_contents("php://input"), true);
                $data = Security::sanitizeInputs($data);
                try {
                    $newId = $emailTemplateRepository->create($data);
                    http_response_code(201);
                    echo json_encode(["status" => "success", "message" => "Template created", "id" => $newId]);
                } catch (\InvalidArgumentException $e) {
                    http_response_code(400);
                    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
                } catch (\Exception $e) {
                    http_response_code(500);
                    echo json_encode(["status" => "error", "message" => "Failed to create template: " . $e->getMessage()]);
                }
                break;
            case "PUT":
                if (!isset($_SERVER["HTTP_X_CSRF_TOKEN"]) || !Security::validateCsrfToken($_SERVER["HTTP_X_CSRF_TOKEN"])) {
                    http_response_code(403);
                    echo json_encode(["status" => "error", "message" => "CSRF token mismatch."]);
                    exit();
                }
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(["status" => "error", "message" => "Template ID is required"]);
                    break;
                }
                $data = json_decode(file_get_contents("php://input"), true);
                $data = Security::sanitizeInputs($data);
                try {
                    $updated = $emailTemplateRepository->update($id, $data);
                    if ($updated) {
                        echo json_encode(["status" => "success", "message" => "Template updated"]);
                    } else {
                        http_response_code(404);
                        echo json_encode(["status" => "error", "message" => "Template not found or no changes made"]);
                    }
                } catch (\InvalidArgumentException $e) {
                    http_response_code(400);
                    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
                } catch (\Exception $e) {
                    http_response_code(500);
                    echo json_encode(["status" => "error", "message" => "Failed to update template: " . $e->getMessage()]);
                }
                break;
            case "DELETE":
                if (!isset($_SERVER["HTTP_X_CSRF_TOKEN"]) || !Security::validateCsrfToken($_SERVER["HTTP_X_CSRF_TOKEN"])) {
                    http_response_code(403);
                    echo json_encode(["status" => "error", "message" => "CSRF token mismatch."]);
                    exit();
                }
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(["status" => "error", "message" => "Template ID is required"]);
                    break;
                }
                try {
                    $deleted = $emailTemplateRepository->delete($id);
                    if ($deleted) {
                        echo json_encode(["status" => "success", "message" => "Template deleted"]);
                    } else {
                        http_response_code(404);
                        echo json_encode(["status" => "error", "message" => "Template not found"]);
                    }
                } catch (\Exception $e) {
                    http_response_code(500);
                    echo json_encode(["status" => "error", "message" => "Failed to delete template: " . $e->getMessage()]);
                }
                break;
            default:
                http_response_code(405);
                echo json_encode(["status" => "error", "message" => "Method Not Allowed"]);
                break;
        }
        break;

    case "notifications":
        switch ($method) {
            case "POST": // Trigger a new notification
                $data = json_decode(file_get_contents("php://input"), true);
                $data = Security::sanitizeInputs($data);
                $templateName = $data["template_name"] ?? null;
                $recipientEmail = $data["recipient_email"] ?? null;
                $recipientName = $data["recipient_name"] ?? null;
                $placeholders = $data["placeholders"] ?? [];

                if (!$templateName || !$recipientEmail) {
                    http_response_code(400);
                    echo json_encode(["status" => "error", "message" => "Template name and recipient email are required."]);
                    break;
                }

                try {
                    $success = $notificationService->sendNotification($templateName, $recipientEmail, $placeholders, $recipientName);
                    if ($success) {
                        http_response_code(202); // Accepted for processing
                        echo json_encode(["status" => "success", "message" => "Notification request accepted."]);
                    } else {
                        http_response_code(500);
                        echo json_encode(["status" => "error", "message" => "Failed to process notification."]);
                    }
                } catch (\Exception $e) {
                    http_response_code(500);
                    echo json_encode(["status" => "error", "message" => "Error triggering notification: " . $e->getMessage()]);
                }
                break;

            case "GET": // Get notification history
                if ($id) {
                    $notification = $notificationService->notificationRepository->findById($id);
                    if ($notification) {
                        echo json_encode(["status" => "success", "data" => $notification]);
                    } else {
                        http_response_code(404);
                        echo json_encode(["status" => "error", "message" => "Notification not found"]);
                    }
                } else {
                    $filters = Security::sanitizeInputs($_GET);
                    $page = isset($filters["page"]) ? (int)$filters["page"] : 1;
                    $limit = isset($filters["limit"]) ? (int)$filters["limit"] : 10;
                    $orderBy = $filters["orderBy"] ?? "created_at";
                    $orderDir = $filters["orderDir"] ?? "DESC";

                    unset($filters["page"], $filters["limit"], $filters["orderBy"], $filters["orderDir"]);

                    $history = $notificationService->getNotificationHistory($filters, $page, $limit, $orderBy, $orderDir);
                    echo json_encode(["status" => "success", "data" => $history["notifications"], "meta" => [
                        "total" => $history["total"],
                        "page" => $history["page"],
                        "limit" => $history["limit"],
                        "totalPages" => $history["totalPages"]
                    ]]);
                }
                break;

            default:
                http_response_code(405);
                echo json_encode(["status" => "error", "message" => "Method Not Allowed"]);
                break;
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Endpoint not found"]);
        break;
}
