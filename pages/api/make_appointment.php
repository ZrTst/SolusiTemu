<?php
// api/make_appointment.php
// User do appointment

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (
    !isset($_POST['status']) ||
    $_POST['status'] !== "making-appointment" ||
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_SESSION['role']) ||
    ($_SESSION['role'] !== 'pelanggan' &&
        $_SESSION['role'] !== 'admin')
) {
    http_response_code(401);
    include($_SERVER['DOCUMENT_ROOT'] . '/SolusiTemu/pages/error/401.html');
    exit;
}
require_once __DIR__ . '/../../private_core/config.php';
require_once __DIR__ . '/../../private_core/functions.php';

$userId = isset($_SESSION['user_id']) ? trim($_SESSION['user_id']) : '';
$prefix = strtoupper(substr($userId, 0, 1));

$redirectWithStatus = function ($status) {
    header("Location: ../dashboard.php?page=janjitemu_pelanggan&status=" . urlencode($status));
    exit();
};

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $idService = isset($_POST['idService']) ? trim($_POST['idService']) : '';
    $brandName = isset($_POST['brandName']) ? trim($_POST['brandName']) : '';
    $modalName = isset($_POST['modalName']) ? trim($_POST['modalName']) : '';
    $staffId = isset($_POST['idJuruteknik']) ? trim($_POST['idJuruteknik']) : '';
    $date = isset($_POST['date']) ? trim($_POST['date']) : '';
    $time = isset($_POST['time']) ? trim($_POST['time']) : '';

    if ($prefix === 'A') {
        $id_prefix = isset($_POST['id_prefix']) ? trim($_POST['id_prefix']) : 'P';
        $userid_1 = isset($_POST['userid_1']) ? trim($_POST['userid_1']) : '';
        $userid_2 = isset($_POST['userid_2']) ? trim($_POST['userid_2']) : '';
        $userid_3 = isset($_POST['userid_3']) ? trim($_POST['userid_3']) : '';
        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        if ($userid_1 === '' || $userid_2 === '' || $userid_3 === '' || $id_prefix !== 'P') {
            header("Location: ../dashboard.php?page=buat_janjitemu&status=invalid");
            exit();
        }
        $uid = 'P' . $userid_1 . $userid_2 . $userid_3;
        $user = db_getUserById($pdo, $uid);
        if (!$user || ($user['Nama_P'] ?? '') !== $username) {
            header("Location: ../dashboard.php?page=buat_janjitemu&status=invalid");
            exit();
        }
    }

    // Define the regular expression for every input
    $idServicePattern = '/^PK\d{3}$/';
    $datePattern = '/^20\d{2}-\d{2}-\d{2}$/';
    $timePattern = '/^\d{2}:\d{2}$/';
    $availableTime = ['09:00', '10:30', '12:00', '14:00', '15:30', '17:00'];
    if (
        !preg_match($idServicePattern, $idService) ||
        !preg_match($datePattern, $date) ||
        !preg_match($timePattern, $time) ||
        !in_array($time, $availableTime)
    ) {
        if ($prefix === 'A') {
            header("Location: ../dashboard.php?page=buat_janjitemu&status=invalid");
            exit();
        } else {
            $redirectWithStatus('invalid');
        }
    }
    $timeDate = $date . ' ' . $time . ':00';

    if ($prefix === 'A') {
        $response = db_addAppointment($pdo, $uid, $staffId, $idService, $brandName, $modalName, $timeDate);
    } else {
        $response = db_addAppointment($pdo, $userId, $staffId, $idService, $brandName, $modalName, $timeDate);
    }

    if ($response === true) {
        if ($prefix === 'A') {
            header("Location: ../dashboard.php?page=janjitemu_admin&status=success");
            exit();
        } else {
            $redirectWithStatus('success');
        }
    }
    if ($prefix === 'A') {
        header("Location: ../dashboard.php?page=janjitemu_admin&status=" . $response);
        exit();
    } else {
        $redirectWithStatus($response);
    }
}
?>