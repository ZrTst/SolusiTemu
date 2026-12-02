<?php
// api/update_status.php
// Update appointment status 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_SESSION['role']) ||
    ($_SESSION['role'] !== 'juruteknik' && $_SESSION['role'] !== 'admin') ||
    !isset($_POST['status']) ||
    $_POST['status'] !== 'updating-status'
) {
    http_response_code(401);
    echo json_encode(['status' => 'invalid', 'message' => 'Unauthorized']);
    exit();
}

require_once __DIR__ . '/../../private_core/config.php';
require_once __DIR__ . '/../../private_core/functions.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    $tableRowId = trim($_POST['table-row'] ?? '');
    $status = trim($_POST['app-status'] ?? '');

    if ($tableRowId !== '' && $status !== '') {
        $response = db_changeAppointmentStatus($pdo, $tableRowId, $status);

        if ($response === true) {
            echo json_encode(['status' => 'success', 'newStatus' => 'SCHEDULED.READY']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengemaskini pangkalan data']);
        }
    } else {
        echo json_encode(['status' => 'invalid', 'message' => 'Data tidak lengkap']);
    }
    exit();
}
