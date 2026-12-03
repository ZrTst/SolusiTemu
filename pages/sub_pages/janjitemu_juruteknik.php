<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_SESSION['role']) ||
    ($_SESSION['role'] !== 'juruteknik')
) {
    http_response_code(401);
    include($_SERVER['DOCUMENT_ROOT'] . '/SolusiTemu/pages/error/401.html');
    exit;
}

$userId = isset($_SESSION['user_id']) ? trim($_SESSION['user_id']) : '';
$SelfAppointment = $appointmentModel->getByTechnician($userId);
?>
<link rel="stylesheet" href="../public/css/appointment.css">
<link rel="stylesheet" href="../public/css/button_style.css">
<form class="appointment-container" method="POST" action="api/update_status.php">
    <input type="hidden" name="status" value="updating-status">
    <input type="hidden" name="table-row" value="">
    <input type="hidden" name="app-status" value="">
    <!-- Header area -->
    <div class="banner-container">
        <h1 class="font-barlowcondensed" style="margin: 0px;">Temu Janji yang ditetapkan</h1>
        <svg class="icons">
            <use href="../public/icons.svg#history-icon"></use>
        </svg>
    </div>
    <div class="appointment-list-container tech">
        <div class="label">
            <span>No.</span>
            <span>Pelanggan</span>
            <span>Perkhidmatan</span>
            <span>Model</span>
            <span>Tarikh & Masa</span>
            <span>Status</span>
            <span>Tindakan</span>
        </div>
        <?php foreach ($SelfAppointment as $appointment):
            $status = $appointment['Status'] ?? '';
            ?>
            <div class="data-label">
                <span data-aid="<?= htmlspecialchars($appointment['ID_JT']); ?>">
                    <?php echo htmlspecialchars($appointment['ID_JT']); ?>
                </span>
                <span>
                    <?php echo htmlspecialchars($appointment['Nama_P']); ?>
                </span>
                <span>
                    <?php echo htmlspecialchars($appointment['Nama_PK']); ?>
                </span>
                <span>
                    <strong
                        style="color: #D4AF37;"><?php echo htmlspecialchars($appointment['Jenama']); ?></strong><br><small><?php echo htmlspecialchars($appointment['Model']); ?></small>
                </span>
                <span>
                    <?php echo htmlspecialchars($appointment['Tarikh_Masa']); ?>
                </span>
                <span data-status="<?= htmlspecialchars($appointment['Status']); ?>">
                    <?php echo htmlspecialchars($appointment['Status']); ?>
                </span>
                <span>
                    <?php $isWaiting = ($status === 'SCHEDULED.WAITING'); ?>
                    <button type="button" onclick="changeStatus(this)" <?= !$isWaiting ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : '' ?>     <?= $status === 'CANCELLED' ? 'class="changed"' : '' ?>>
                        <?php if ($status === 'CANCELLED') {
                            echo 'Dibatalkan';
                        } elseif (!$isWaiting) {
                            echo 'Diterima';
                        } else {
                            echo 'Terima';
                        } ?>
                    </button>
                </span>
            </div>
        <?php endforeach; ?>
    </div>
</form>
<script>
    // Try to use json
    const form = document.querySelector('form.appointment-container');
    const rowId = document.querySelector('input[name=table-row]');
    const appointmentStatus = document.querySelector('input[name=app-status]');

    // Accept appointment and change status
    async function changeStatus(btn) {
        btn.disabled = false;
        const row = btn.closest('.data-label');
        const tableRowId = row.querySelector('[data-aid]').dataset.aid;
        const rowText = row.querySelector('[data-status]');
        const rowStatus = rowText.dataset.status;
        const nextBtn = btn.closest('span').querySelector('button:not(btn)');
        appointmentStatus.value = rowStatus;
        rowId.value = tableRowId;
        btn.textContent = 'Kejap...';

        btn.disabled = true;
        btn.style.cursor = 'not-allowed';
        try {
            const formData = new FormData(form);
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result['status'] === 'success') {
                btn.style.cursor = 'not-allowed';
                btn.style.opacity = '0.6';
                rowText.textContent = result['newStatus'];
                rowText.dataset.status = result['newStatus'];
                btn.disabled = true;
                btn.textContent = 'Diterima';
            } else {
                alert('failed');
                btn.textContent = 'Terima';
            }
        } catch (e) {
            btn.style.opacity = '0.5';
            btn.style.cursor = 'pointer';
            btn.textContent = 'Terima';
        }
    }
</script>