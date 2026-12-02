<?php
// api/delete_service.php
// Delete service list 

header('Content-Type: application/json; charset=utf-8');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (
    !isset($_POST['status']) ||
    ($_POST['status'] !== "deleting-service" &&
        $_POST['status'] !== "restoring-service") ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    http_response_code(401);
    echo json_encode(['status' => 'invalid', 'message' => 'Unauthorized']);
    exit();
}
require_once __DIR__ . '/../../private_core/config.php';
require_once __DIR__ . '/../../private_core/functions.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $serviceId = trim($_POST['service-id'] ?? '');
    $action = trim($_POST['status']);
    if ($action === 'deleting-service') {
        $action = 'delete';
    } elseif ($action === 'restoring-service') {
        $action = 'restore';
    }

    $response = db_manageService($pdo, $serviceId, $action);
    if ($response === true) {
        echo json_encode(['status' => 'success']);
    } else
        echo json_encode(['status' => 'failed']);
}
?>