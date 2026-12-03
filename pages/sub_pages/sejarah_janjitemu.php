<?php if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_SESSION['role']) ||
    ($_SESSION['role'] !== 'pelanggan' && $_SESSION['role'] !== 'juruteknik')
) {
    http_response_code(401);
    include($_SERVER['DOCUMENT_ROOT'] . '/SolusiTemu/pages/error/401.html');
    exit;
}

$userId = isset($_SESSION['user_id']) ? trim($_SESSION['user_id']) : '';
$history_appointment = $appointmentModel->getByCustomer($userId);
?>
<link rel="stylesheet" href="../public/css/appointment.css">
<link rel="stylesheet" href="../public/css/button_style.css">
<div class="appointment-container">
    <!-- Header area -->
    <div class="banner-container">
        <h1 class="font-barlowcondensed" style="margin: 0px;">Sejarah JanjiTemu</h1>
        <svg class="icons">
            <use href="../public/icons.svg#history-icon"></use>
        </svg>
    </div>
    <!-- Switch page icon -->
    <div class="switch-page">
        <svg class="icons">
            <use href="../public/icons.svg#arrow-exchange-left-icon"></use>
        </svg>
        <a href="dashboard.php?page=janjitemu_pelanggan" class="font-barlowcondensed" style="margin: 0px;">Borang
            JanjiTemu</a>
    </div>
    <div class="history-container">
        <div class="label">
            <span>No.</span>
            <span>Perkhidmatan</span>
            <span>Juruteknik</span>
            <span>Model</span>
            <span>Tarikh & Masa</span>
            <span>Status</span>
            <span>Tindakan</span>
        </div>
        <?php foreach ($history_appointment as $appointment): ?>
            <div class="data-label">
                <span>
                    <?php echo htmlspecialChars($appointment['ID_JT']); ?>
                </span>
                <span>
                    <?php echo htmlspecialChars($appointment['Nama_PK']); ?>
                </span>
                <span>
                    <?php echo htmlspecialChars($appointment['Nama_S']); ?>
                </span>
                <span>
                    <strong
                        style="color: #D4AF37;"><?php echo htmlspecialChars($appointment['Jenama']); ?></strong><br><small><?php echo htmlspecialChars($appointment['Model']); ?></small>
                </span>
                <span>
                    <?php echo htmlspecialChars($appointment['Tarikh_Masa']); ?>
                </span>
                <span data-status="<?= htmlspecialchars($appointment['Status']) ?>">
                    <?php echo htmlspecialChars($appointment['Status']); ?>
                </span>
                <span>
                    <?php $isCancelled = $appointment['Status'] === 'CANCELLED'; ?>
                    <button class=<?= htmlspecialchars($isCancelled) ? "'changed' disabled" : "''" ?>
                        <?= htmlspecialchars($isCancelled) ? "style='cursor:not-allowed'" : "''" ?>
                        data-ap="<?= htmlspecialchars($appointment['ID_JT']) ?>" onclick="cancelAp(this)">
                        <?php
                        if ($isCancelled) {
                            echo 'Dibatalkan';
                        } else {
                            echo 'Batalkan';
                        }
                        ?>
                    </button>
                </span>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<!-- JavaScript -->
<script>
    // Change appointment status
    async function cancelAp(btn) {
        const apId = btn.dataset.ap;
        btn.disabled = true;
        const isAuthenticated = await window.authentication('Adakah anda ingin membatalkan janjitemu (ID: ' + apId + ') ini? Sila berfikir dengan teliti kerana tindakan ini tidak dapat dibuat asal.');

        if (!isAuthenticated) {
            btn.disabled = false;
            return;
        }
        btn.disabled = true;
        const row = btn.closest('.data-label');
        const status = row.querySelector('[data-status]');

        try {
            const data = new FormData();
            data.append('status', 'cancelling');
            data.append('apId', apId);
            const response = await fetch('api/cancel_appointment.php', {
                method: "POST",
                body: data
            });

            const result = await response.json();

            if (result['ok'] === true) {
                alert("Janjitemu telah dipadam");
                btn.textContent = 'Dipadam';
                btn.classList.add('changed');
                status.textContent = 'CANCELLED';
            } else {
                alert("Ralat, sila cuba lagi." + result['message']);
                btn.disabled = false;
                btn.style.cursor = 'pointer';
                btn.textContent = 'Batalkan';
                btn.style.opacity = '';
            }
        } catch (e) {
            alert("Ralat, sila cuba lagi.");
            btn.disabled = false;
        }
    }
</script>