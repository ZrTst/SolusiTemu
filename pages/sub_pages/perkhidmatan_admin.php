<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_SESSION['role']) ||
    ($_SESSION['role'] !== 'admin')
) {
    http_response_code(401);
    include($_SERVER['DOCUMENT_ROOT'] . '/SolusiTemu/pages/error/401.html');
    exit;
}

$allServices = db_getAllServices($pdo, 'a');
// Sub-category status e.g. HW.XXX.BROKEN
$hardwareList = $allServices['hardware'] ?? [];
$softwareList = $allServices['software'] ?? [];

?>
<link rel="stylesheet" href="../public/css/service_lists.css">
<div class="services-container">
    <!-- Header area -->
    <div class="banner-container">
        <h1 class="font-barlowcondensed" style="margin: 0px;">Skop Perkhidmatan </h1>
        <svg class="icons">
            <use href="../public/icons.svg#setting-icon"></use>
        </svg>
    </div>
    <div class="search-container">
        <input class="search-bar" type="search" placeholder="Sedang mencari sesuatu perkhidmatan...?">
        <svg class="icons">
            <use href="../public/icons.svg#search-icon"></use>
        </svg>
    </div>
    <input type="hidden" name="service-id" value="">
    <!-- Hardware Services -->
    <div class="hardware-services">
        <label class="label">Hardware</label>
        <?php foreach ($hardwareList as $subCat => $servicesList): ?>
            <div class="subService-container">
                <!-- Label of Sub-Categories -->
                <div class="subCat">
                    <label class="label">
                        <span>
                            <?= htmlspecialchars($subCat) ?>
                        </span>
                    </label>
                </div>
                <!-- Choices -->
                <div class="activities-container">
                    <?php foreach ($servicesList as $item):
                        $isDeleted = false;
                        if (substr($item['serviceActivity'], 0, 3) === '[X]') {
                            $item['serviceActivity'] = substr($item['serviceActivity'], 3);
                            $isDeleted = true;
                        } ?>
                        <button type="button" class="activities-btn font-barlowcondensed <?= $isDeleted ? 'deleted' : '' ?>"
                            data-id="<?= htmlspecialchars($item['idService']) ?>"
                            onclick="<?= $isDeleted ? 'selectDeletedService(this)' : 'selectService(this)' ?>"
                            title="<?= strtolower(htmlspecialchars($item['serviceActivity'])) ?>">
                            <span class="btn-text"><?= strtolower(htmlspecialchars($item['serviceActivity'])) ?></span>
                            <svg class="icons delete-icon" style="display: none;">
                                <use href="../public/icons.svg#trash-icon"></use>
                            </svg>
                            <svg class="icons delete-icon restore-icon" style="display: none;">
                                <use href="../public/icons.svg#restore-icon"></use>
                            </svg>
                        </button>
                    <?php endforeach; ?>
                    <!-- Inline input box container -->
                    <div class="inline-add-wrapper" data-main-cat="Hardware" data-sub-cat="
                        <?= htmlspecialchars($subCat) ?>">

                        <button type="button" class="activities-btn font-barlowcondensed add-trigger-btn"
                            onclick="openInlineAdd(this)">
                            <svg class="icons" style="width: 16px; height: 16px;">
                                <use href="../public/icons.svg#plus-icon"></use>
                            </svg>
                        </button>
                        <!-- Input box and form -->
                        <form class="inline-add-form" method="POST" action="api/update_service.php" style="display: none;">
                            <input type="hidden" name="type" value="add">
                            <input type="hidden" name="status" value="updating-service">
                            <input type="hidden" name="main-cat" value="Hardware">
                            <input type="hidden" name="sub-cat" value="<?= htmlspecialchars($subCat) ?>">
                            <input type="text" name="data-change" class="inline-input font-barlowcondensed"
                                placeholder="Nama aktiviti..." autocomplete="off" required>
                            <!-- Save button -->
                            <button type="submit" class="inline-action-btn confirm" title="Simpan">✓</button>
                            <!-- Cancel button -->
                            <button type="button" class="inline-action-btn cancel" onclick="closeInlineAdd(this)"
                                title="Batal">✕</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <!-- Software Services -->
    <div class="software-services">
        <label class="label">Software</label>
        <?php foreach ($softwareList as $subCat => $servicesList): ?>
            <div class="subService-container">
                <!-- Label of Sub-Categories -->
                <div class="subCat">
                    <label class="label">
                        <span>
                            <?= htmlspecialchars($subCat) ?>
                        </span>
                    </label>
                </div>
                <!-- Choices -->
                <div class="activities-container">
                    <?php foreach ($servicesList as $item):
                        $isDeleted = false;
                        if (substr($item['serviceActivity'], 0, 3) === '[X]') {
                            $item['serviceActivity'] = substr($item['serviceActivity'], 3);
                            $isDeleted = true;
                        } ?>
                        <button type="button" class="activities-btn font-barlowcondensed <?= $isDeleted ? 'deleted' : '' ?>"
                            data-id="<?= htmlspecialchars($item['idService']) ?>"
                            onclick="<?= $isDeleted ? 'selectDeletedService(this)' : 'selectService(this)' ?>"
                            title=" <?= strtolower(htmlspecialchars($item['serviceActivity'])) ?>">
                            <span class="btn-text"><?= strtolower(htmlspecialchars($item['serviceActivity'])) ?></span>
                            <svg class="icons delete-icon" style="display: none;">
                                <use href="../public/icons.svg#trash-icon"></use>
                            </svg>
                            <svg class="icons delete-icon restore-icon" style="display: none;">
                                <use href="../public/icons.svg#restore-icon"></use>
                            </svg>
                        </button>
                    <?php endforeach; ?>
                    <!-- Inline input box container -->
                    <div class="inline-add-wrapper" data-main-cat="Software" data-sub-cat="
                        <?= htmlspecialchars($subCat) ?>">
                        <button type="button" class="activities-btn font-barlowcondensed add-trigger-btn"
                            onclick="openInlineAdd(this)">
                            <svg class="icons" style="width: 16px; height: 16px;">
                                <use href="../public/icons.svg#plus-icon"></use>
                            </svg>
                        </button>
                        <!-- Input box and form -->
                        <form class="inline-add-form" method="POST" action="api/update_service.php" style="display: none;">
                            <input type="hidden" name="type" value="add">
                            <input type="hidden" name="status" value="updating-service">
                            <input type="hidden" name="main-cat" value="Software">
                            <input type="hidden" name="sub-cat" value="<?= htmlspecialchars($subCat) ?>">
                            <input type="text" name="data-change" class="inline-input font-barlowcondensed"
                                placeholder="Nama aktiviti..." autocomplete="off" required>
                            <!-- Save button -->
                            <button type="submit" class="inline-action-btn confirm" title="Simpan">✓</button>
                            <!-- Cancel button -->
                            <button type="button" class="inline-action-btn cancel" onclick="closeInlineAdd(this)"
                                title="Batal">✕</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <!-- No matched result container -->
    <div class="notice" style="display: none;">
        <svg class="icons-notice" style="width: 64px; height: 64px; fill: var(--text);">
            <use href="../public/icons.svg#alert-icon"></use>
        </svg>
        <h2>Tiada perkhidmatan yang dicari</h2>
        <p>Sila cuba kata kunci lain :)</p>
    </div>
    <!-- New service fill form -->
    <div class="new-subCat-service-container">
        <label class="label font-barlowcondensed" style="font-size: 30px;">Tambah perkhidmatan Baharu</label>
        <form class="subService-container" method="POST" action="api/update_service.php">
            <input type="hidden" name="status" value="updating-service">
            <div class="radio-group font-barlowcondensed">
                <label class="radio-pill">
                    <input type="radio" name="main-cat" value="Hardware" checked>
                    <span>Hardware</span>
                </label>
                <label class="radio-pill">
                    <input type="radio" name="main-cat" value="Software">
                    <span>Software</span>
                </label>
            </div>
            <div class="subCat" style="justify-content: space-between; width: 80%; gap: 10px;">
                <input type="text" name="sub-cat" class="inline-input font-barlowcondensed"
                    placeholder="Nama Sub-Kategori (cth: GPU)..." autocomplete="off" required
                    style="font-size: 22px; border-bottom: 1px solid var(--gold-bright); flex: 1;">
            </div>
            <div class="activities-container">
                <input type="text" name="data-change" class="inline-input font-barlowcondensed"
                    placeholder="Aktiviti pertama..." autocomplete="off"
                    style="border-bottom: 1px solid var(--gold-bright);" required>
            </div>
            <button class="submit-btn" style="margin: 0px;">Tambah</button>
        </form>
    </div>
</div>
<script>
    const serviceIdInput = document.querySelector('input[name="service-id"]');
    // Reset button
    function resetAllServiceButtons() {
        document.querySelectorAll('.activities-btn:not(.add-trigger-btn)').forEach(btn => {
            btn.classList.remove('active', 'delete');
            const deleteIcon = btn.querySelectorAll('.delete-icon').forEach(icon => {
                icon.style.display = 'none';
            });;
            if (btn.classList.contains('deleted')) {
                btn.onclick = () => selectDeletedService(btn);
            } else {
                btn.onclick = () => selectService(btn);
            }
        });
    }

    // Select Service
    function selectService(element) {
        resetAllServiceButtons();
        serviceIdInput.value = element.dataset.id;
        element.classList.add('active');
        element.onclick = () => serviceAction(element);
    }

    // Restore Service
    function selectDeletedService(element) {
        resetAllServiceButtons();
        serviceIdInput.value = element.dataset.id;
        element.classList.add('active');
        element.onclick = () => serviceAction(element);
    }

    // Delete Service
    function serviceAction(element) {
        element.classList.add('delete');
        const deleteIcon = element.querySelector('.delete-icon');
        const restoreIcon = element.querySelector('.restore-icon');
        if (element.classList.contains('deleted')) {
            const restoreIcon = element.querySelector('.restore-icon');
            if (restoreIcon) restoreIcon.style.display = 'block';
        } else {
            const deleteIcon = element.querySelector('.delete-icon');
            if (deleteIcon) deleteIcon.style.display = 'block';
        }
        element.onclick = () => confirmAction(element);
    }
    // Confirm delete
    async function confirmAction(element) {
        const serviceId = element.dataset.id;
        const isDeleted = element.classList.contains('deleted');
        element.disabled = true;
        element.style.cursor = 'not-allowed';
        const action = isDeleted ? 'memulih' : 'memadam';
        const res = isDeleted ? 'akan dipaparkan semula kepada pelanggan dan juruteknik.' : 'akan disembunyikan daripada pelanggan dan juruteknik (boleh dipulihkan semula).';
        const isAuthenticated = await window.authentication(`Adakah anda ingin ${action} perkhidmatan ini? Perkhidmatan ini ${res}`);

        if (!isAuthenticated) {
            element.disabled = false;
            element.style.cursor = '';
            return;
        }
        try {
            const formData = new FormData();
            formData.append('status', isDeleted ? 'restoring-service' : 'deleting-service');
            formData.append('service-id', serviceId);

            const response = await fetch('api/manage_service.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.status === 'success') {
                element.disabled = false;
                element.classList.remove('active', 'delete');
                const icon = element.querySelector('.delete-icon');
                if (isDeleted) {
                    element.classList.remove('deleted');
                    element.onclick = () => selectService(element);
                    element.style.cursor = 'pointer';
                    alert('Berjaya memulih perkhidmatan');
                } else {
                    element.classList.add('deleted');
                    element.onclick = () => selectDeletedService(element);
                    element.style.cursor = '';
                    alert('Berjaya memadam perkhidmatan');
                }
            } else {
                element.disabled = false;
                element.style.cursor = 'pointer';
            }
            resetAllServiceButtons();
        } catch (e) {
            element.disabled = false;
            element.style.cursor = 'pointer';
            resetAllServiceButtons();
        }
    }

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.activities-btn')) {
            resetAllServiceButtons();
            serviceIdInput.value = '';
        }
    });

    // Open input box
    function openInlineAdd(btn) {
        document.querySelectorAll('.inline-add-form').forEach(form => {
            form.style.display = 'none';
            form.previousElementSibling.style.display = 'inline-flex';
        });
        const wrapper = btn.closest('.inline-add-wrapper');
        const form = wrapper.querySelector('.inline-add-form');
        const input = form.querySelector('.inline-input');

        btn.style.display = 'none';
        form.style.display = 'inline-flex';
        input.value = '';
        input.focus();
    }

    // Close input box 
    function closeInlineAdd(btn) {
        const wrapper = btn.closest('.inline-add-wrapper');
        const form = wrapper.querySelector('.inline-add-form');
        const triggerBtn = wrapper.querySelector('.add-trigger-btn');

        form.style.display = 'none';
        triggerBtn.style.display = 'inline-flex';
    }

    // Search function
    const searchBar = document.querySelector('.search-bar');
    const noticeContainer = document.querySelector('.notice');

    if (searchBar) {
        searchBar.addEventListener('input', function () {
            const keyword = this.value.trim().toLowerCase();
            let hasAnyMatch = false;

            // Hardware and Software 
            document.querySelectorAll('.hardware-services, .software-services').forEach(section => {
                const mainCatName = section.querySelector(':scope > .label').textContent.trim().toLowerCase();
                const isMainMatch = keyword !== '' && mainCatName.includes(keyword);
                let hasVisibleCard = false;

                // Sub-services
                section.querySelectorAll('.subService-container').forEach(card => {
                    const subCatName = card.querySelector('.subCat .label').textContent.trim().toLowerCase();
                    const isSubCatMatch = keyword !== '' && subCatName.includes(keyword);
                    let hasVisibleBtn = false;

                    // Activities
                    card.querySelectorAll('.activities-btn:not(.add-trigger-btn)').forEach(btn => {
                        const btnText = btn.textContent.trim().toLowerCase();

                        if (keyword === '' || isMainMatch || isSubCatMatch || btnText.includes(keyword)) {
                            btn.style.display = '';
                            hasVisibleBtn = true;
                        } else {
                            btn.style.display = 'none';
                        }
                    });

                    if (keyword === '' || hasVisibleBtn) {
                        card.style.display = '';
                        hasVisibleCard = true;
                    } else {
                        card.style.display = 'none';
                    }
                });

                section.style.display = (keyword === '' || hasVisibleCard) ? '' : 'none';
                if (keyword === '' || hasVisibleCard) {
                    hasAnyMatch = true;
                }
            });
            if (noticeContainer) {
                noticeContainer.style.display = (keyword !== '' && !hasAnyMatch) ? 'flex' : 'none';
            }
        });
    }
</script>