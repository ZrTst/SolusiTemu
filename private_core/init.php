<?php
// private_core/init.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/classes/AuthService.php';
require_once __DIR__ . '/classes/UserModel.php';
require_once __DIR__ . '/classes/ServiceModel.php';
require_once __DIR__ . '/classes/AppointmentModel.php';

$authService = new AuthService($pdo);
$appointmentModel = new AppointmentModel($pdo);
$userModel = new UserModel($pdo);
$serviceModel = new ServiceModel($pdo);