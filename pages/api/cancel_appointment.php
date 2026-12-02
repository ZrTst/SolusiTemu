<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_SESSION['role']) ||
    !isset($_POST['status']) ||
    ($_POST['status'] !== 'cancelling')
) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once __DIR__ . '/../../private_core/config.php';
require_once __DIR__ . '/../../private_core/functions.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $apId = isset($_POST['apId']) ? trim($_POST['apId']) : false;

    if (!preg_match('/^JT\d{3}$/i', $apId)) {
        echo json_encode(['ok' => false, 'message' => $apId]);
        exit;
    }

    $response = db_cancelAp($pdo, $apId);

    if ($response) {
        echo json_encode(['ok' => true]);
    } else {
        echo json_encode(['ok' => false, 'message' => $apId]);
    }
}
?>