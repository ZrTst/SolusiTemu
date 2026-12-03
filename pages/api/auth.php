<?php
// api/auth.php
// User verify password

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_POST['status']) ||
    $_POST['status'] !== 'verifying'
) {
    http_response_code(401);
    echo json_encode(['status' => 'invalid', 'message' => 'Unauthorized']);
    exit();
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    require_once __DIR__ . '/../../private_core/init.php';

    header('Content-Type: application/json; charset=utf-8');

    $pswd = isset($_POST['pswd']) ? trim($_POST['pswd']) : '';
    $uid = isset($_SESSION['user_id']) ? trim($_SESSION['user_id']) : '';

    $user = $userModel->getById($uid);
    $result = $authService->verifyPassword($user, $pswd);

    sleep(1);
    echo json_encode(['ok' => $result]);
}
?>