<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (($_SESSION['logged_in'] ?? false) === true) {
    header("Location: dashboard.php");
    exit;
}
require_once __DIR__ . '/../private_core/config.php';
require_once __DIR__ . '/../private_core/functions.php';

$admins = $userModel->getAdmin();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Menghubungi Admin</title>
    <link rel="stylesheet" href="../public/global.css">
    <link rel="stylesheet" href="../public/css/login.css">
    <style>
        :root {
            --bg: #0c0c0d;
            --panel: #141416;
            --panel-raised: #1b1b1e;
            --border: #474747;
            --border-soft: #252525;
            --text: #e7e9eb;
            --text-dim: #94908a;
            --text-faint: #5c5852;
            --gold: #d9a441;
            --gold-bright: #f0c369;
            --gold-dim: #5c4a24;
            --btn-hover: #fcd88a;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background-color: var(--bg);
            font-family: 'Barlow Condensed', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            box-sizing: border-box;
        }

        .error-container {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 24px;
            width: 100%;
            max-width: 850px;
            border-radius: 10px;
            background: var(--panel);
            border: 3px solid var(--gold);
            color: var(--text-dim);
            text-align: center;
            line-height: 1.6;
            padding: 36px;
            box-sizing: border-box;
        }

        .technicians-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            width: 100%;
            gap: 20px;
        }

        .info-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .photo-wrapper {
            width: 100%;
            height: 200px;
            border: 2px solid var(--gold);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 6px;
        }

        .photo-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .technican .info.label {
            font-size: 20px;
            color: var(--text-dim);
            margin: 0;
        }

        .technican .data.label {
            font-size: 25px;
            color: var(--text);
            font-weight: 600;
            margin: 0;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            min-width: 220px;
            padding: 10px 24px;
            background-color: var(--panel-raised);
            color: var(--text-dim);
            font-size: 14px;
            font-weight: 600;
            border-radius: 10px;
            border: 3px solid var(--gold-dim);
            cursor: pointer;
            box-shadow:
                0 0 10px rgba(217, 164, 65, 0.2),
                0 0 25px rgba(240, 195, 105, 0.1);
            transition: all 0.2s ease;
        }

        .btn:hover {
            border-color: var(--btn-hover);
            color: var(--text);
        }
    </style>
</head>

<body>
    <div class="error-container">
        <label class="info label" style="font-size: 30px;">Hubungi Admin Kami untuk set semula kata laluan</label>
        <div class="technicians-container">
            <?php foreach ($admins as $admin): ?>
                <?php
                $rawPhone = preg_replace('/\D/', '', $admin['No_Tel_S'] ?? '');
                if ($rawPhone !== '') {
                    if (substr($rawPhone, 0, 3) === '011' || substr($rawPhone, 0, 3) === '015') {
                        $displayUsePhoneNum = substr($rawPhone, 0, 3) . '-' . substr($rawPhone, 3, 4) . ' ' . substr($rawPhone, 7);
                    } else {
                        $displayUsePhoneNum = substr($rawPhone, 0, 3) . '-' . substr($rawPhone, 3, 3) . ' ' . substr($rawPhone, 6);
                    }
                } else {
                    $displayUsePhoneNum = '-';
                }

                $pfp_src = !empty($admin['Gbr_S'])
                    ? '../images/uploads/' . $admin['Gbr_S']
                    : '../images/user_pfp.jpeg';
                ?>
                <div class="technican">
                    <div class="info-container">
                        <div class="photo-wrapper">
                            <img src="<?= htmlspecialchars($pfp_src) ?>"
                                alt="<?= htmlspecialchars($admin['Nama_S'] ?? 'Juruteknik') ?>">
                        </div>
                        <?php if (!empty($admin['Nama_S'])): ?>
                            <div class="data label"><?= htmlspecialchars($admin['Nama_S']) ?></div>
                        <?php endif; ?>
                        <div class="info label">Nombor Telefon Admin:</div>
                        <div class="data label"><?= htmlspecialchars($displayUsePhoneNum) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <a href="../pages/login.php" class="btn">Kembali</a>
    </div>
</body>

</html>