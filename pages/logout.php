<?php
require_once __DIR__ . '/../private_core/config.php';
require_once __DIR__ . '/../private_core/functions.php';

$authService->logout() ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Logging out...</title>
</head>

<body>
    <script>
        sessionStorage.clear();
        window.location.replace('index.php');
    </script>
</body>

</html>