<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    http_response_code(401);
    include($_SERVER['DOCUMENT_ROOT'] . '/SolusiTemu/pages/error/401.html');
    exit;
}

$allServices = db_getAllServices($pdo, 'a');
$hardwareList = $allServices['hardware'] ?? [];
$softwareList = $allServices['software'] ?? [];

$availableTechnicians = db_getAvailableTechnicians($pdo, '1970-09-20 15:30:00');
if (!$availableTechnicians || !is_array($availableTechnicians)) {
    $availableTechnicians = [];
}

?>
<link rel="stylesheet" href="../public/css/appointment.css">
<link rel="stylesheet" href="../public/css/service_lists.css">

<div class="appointment-container">
    <div class="banner-container">
        <h1 class="font-barlowcondensed" style="margin: 0px;">Borang Tambah JanjiTemu Baharu</h1>
        <svg class="icons">
            <use href="../public/icons.svg#appointment-icon"></use>
        </svg>
    </div>

    <form action="api/make_appointment.php" method="POST" class="new-form" id="appointment-container">
        <input type="hidden" name="status" value="making-appointment">
        <input type="hidden" name="idService" value="" required>
        <input type="hidden" name="date" value="" required>
        <input type="hidden" name="time" value="" required>
        <input type="hidden" name="idJuruteknik" value="" required>

        <label class="label" style="text-decoration: none;">Buatkan JanjiTemu untuk pelanggan dengan cepat</label>
        <label class="label" style="text-decoration: none;">Perkhidmatan</label>

        <div class="form-body">
            <div class="software-services">
                <label class="label">Software</label>
                <?php foreach ($softwareList as $subCat => $servicesList): ?>
                    <div class="subService-container">
                        <div class="subCat">
                            <label class="label">
                                <span><?= htmlspecialchars($subCat) ?></span>
                            </label>
                        </div>
                        <div class="activities-container">
                            <?php foreach ($servicesList as $item): ?>
                                <button type="button" class="activities-btn font-barlowcondensed"
                                    data-id="<?= htmlspecialchars($item['idService']) ?>" onclick="selectService(this)">
                                    <?= strtolower(htmlspecialchars($item['serviceActivity'])) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="hardware-services">
                <label class="label">Hardware</label>
                <?php foreach ($hardwareList as $subCat => $servicesList): ?>
                    <div class="subService-container">
                        <div class="subCat">
                            <label class="label">
                                <span><?= htmlspecialchars($subCat) ?></span>
                            </label>
                        </div>
                        <div class="activities-container">
                            <?php foreach ($servicesList as $item): ?>
                                <button type="button" class="activities-btn font-barlowcondensed"
                                    data-id="<?= htmlspecialchars($item['idService']) ?>" onclick="selectService(this)">
                                    <?= strtolower(htmlspecialchars($item['serviceActivity'])) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="device-card">
                <div class="form-row">
                    <label class="label" for="brandName">Jenama</label>
                    <input list="brand-list" id="brandName" name="brandName" class="field-input"
                        placeholder="Pilih atau taip jenama..." autocomplete="off" required>
                    <datalist id="brand-list"></datalist>
                </div>

                <div class="form-row">
                    <label class="label" for="modalName">Model</label>
                    <input list="model-list" id="modalName" name="modalName" class="field-input"
                        placeholder="Pilih jenama dahulu..." autocomplete="off" disabled required>
                    <datalist id="model-list"></datalist>
                </div>
            </div>

            <div class="form-row" style="grid-column: span 2;">
                <label class="label">Tarikh dan Masa</label>
                <div class="datetime-wrapper">
                    <div class="time-container"></div>

                    <div class="calendar">
                        <div class="year-month">
                            <svg class="icons chevron" id="prev-btn">
                                <use href="../public/icons.svg#chevron-left-icon"></use>
                            </svg>
                            <div id="year-month-label" class="label"></div>
                            <svg class="icons chevron" id="next-btn">
                                <use href="../public/icons.svg#chevron-right-icon"></use>
                            </svg>
                        </div>
                        <div class="days-label">
                            <div class="label">Ahad</div>
                            <div class="label">Isnin</div>
                            <div class="label">Selasa</div>
                            <div class="label">Rabu</div>
                            <div class="label">Khamis</div>
                            <div class="label">Jumaat</div>
                            <div class="label">Sabtu</div>
                        </div>
                        <div class="date-container"></div>
                    </div>
                </div>
            </div>

            <div class="form-row" style="grid-column: span 2;">
                <label class="label">Juruteknik</label>
                <div class="technicans-container">
                    <?php if (!empty($availableTechnicians)): ?>
                        <?php foreach ($availableTechnicians as $technician): ?>
                            <?php
                            $phone = $technician['No_Tel_S'] ?? '';
                            if (trim($phone) !== '') {
                                if (substr($phone, 0, 3) === '011' || substr($phone, 0, 3) === '015') {
                                    $displayUsePhoneNum = substr($phone, 0, 3) . '-' . substr($phone, 3, 4) . ' ' . substr($phone, 7);
                                } else {
                                    $displayUsePhoneNum = substr($phone, 0, 3) . '-' . substr($phone, 3, 3) . ' ' . substr($phone, 6);
                                }
                            } else {
                                $displayUsePhoneNum = '-';
                            }
                            ?>
                            <div class="technican" data-id-technican="<?= htmlspecialchars($technician['ID_S'] ?? '') ?>"
                                onclick="selectTechnican(this)">
                                <div class="info-container">
                                    <div class="info label">Nama juruteknik:</div>
                                    <div class="data label"><?= htmlspecialchars($technician['Nama_S'] ?? '') ?></div>
                                    <div class="info label">Nombor Telefon juruteknik:</div>
                                    <div class="data label"><?= htmlspecialchars($displayUsePhoneNum) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="notice">
                            <h2>Maaf, Tiada Juruteknik Tersedia</h2>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="device-card">
                    <div class="form-row">
                        <label class="label">ID Pelanggan</label>
                        <div class="id-input-row">
                            <span class="id-prefix-badge">P</span>
                            <input type="hidden" name="id_prefix" value="P">
                            <div class="digit-container">
                                <input type="text" name="userid_1" class="digit-input field-input" maxlength="1"
                                    placeholder="0" pattern="[0-9]" inputmode="numeric" autocomplete="off" required>
                                <input type="text" name="userid_2" class="digit-input field-input" maxlength="1"
                                    placeholder="0" pattern="[0-9]" inputmode="numeric" autocomplete="off" required>
                                <input type="text" name="userid_3" class="digit-input field-input" maxlength="1"
                                    placeholder="1" pattern="[0-9]" inputmode="numeric" autocomplete="off" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <label class="label" for="username_input">Nama Pelanggan</label>
                        <input type="text" id="username_input" name="username" class="field-input"
                            placeholder="Masukkan Nama Pelanggan" autocomplete="off" required>
                    </div>
                </div>
            </div>
        </div>

        <button type="reset" class="btn-reset">Set Semula</button>
        <button type="submit" class="submit-btn" id="submitBtn" disabled>Tambah</button>
    </form>
</div>
<script>
    function selectService(element) {
        const serviceId = element.dataset.id;
        const currentForm = element.form;
        if (!currentForm) return;
        const selectedServiceId = currentForm.querySelector('input[name="idService"]');

        if (serviceId && selectedServiceId && selectedServiceId.value === serviceId) {
            selectedServiceId.value = '';
            element.classList.remove('active');
        } else {
            if (selectedServiceId) {
                selectedServiceId.value = serviceId;
            }
            document.querySelectorAll('.activities-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            element.classList.add('active');
        }
        checkFormValidity();
    }

    function selectTechnican(element) {
        const technicanId = element.dataset.idTechnican;
        const currentForm = document.getElementById('appointment-container');
        const selectedTechnican = currentForm.querySelector('input[name="idJuruteknik"]');

        if (selectedTechnican.value === technicanId) {
            selectedTechnican.value = '';
            element.classList.remove('active');
        } else {
            document.querySelectorAll('.technican').forEach(card => {
                card.classList.remove('active');
            });
            selectedTechnican.value = technicanId;
            element.classList.add('active');
        }
        checkFormValidity();
    }

    let allBrandsModalsData = null;

    async function getData() {
        try {
            const response = await fetch('../public/data/brands_models.json');
            const data = await response.json();
            allBrandsModalsData = data;
            displayBrands();
        } catch (error) {
            console.log('Error! Please wait a while.', error);
        }
    }

    function displayBrands() {
        const brands = Object.keys(allBrandsModalsData);
        const brandsContainer = document.getElementById('brand-list');
        let htmlBrandContainer = '';

        brands.forEach(function (brandName) {
            htmlBrandContainer += `<option value="${brandName}">`;
        });
        brandsContainer.innerHTML = htmlBrandContainer;
    }

    function displayModals(brand) {
        const modals = allBrandsModalsData[brand] || [];
        const modalsContainer = document.getElementById('model-list');
        const modalInput = document.getElementById('modalName');

        if (brand.trim() !== '') {
            let htmlModalsContainer = '';
            modals.forEach(function (modalName) {
                htmlModalsContainer += `<option value="${modalName}">`;
            });
            modalsContainer.innerHTML = htmlModalsContainer;
            modalInput.disabled = false;
            modalInput.placeholder = modals.length > 0 ? 'Pilih atau taip model...' : 'Taip nama model...';
        } else {
            modalsContainer.innerHTML = '';
            modalInput.value = '';
            modalInput.disabled = true;
            modalInput.placeholder = 'Pilih jenama dahulu...';
        }
    }

    const brandSelect = document.getElementById('brandName');
    const modalSelect = document.getElementById('modalName');

    brandSelect.addEventListener('input', function () {
        modalSelect.value = '';
        displayModals(this.value);
        checkFormValidity();
    });

    modalSelect.addEventListener('input', checkFormValidity);

    const yearMonthLabel = document.getElementById('year-month-label');
    const dateContainer = document.querySelector('.date-container');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const selectedDate = document.querySelector('input[name="date"]');

    let currentDate = new Date();

    function renderCalendar() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();

        const months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
        const monthName = months[month];
        yearMonthLabel.innerHTML = `${year} ${monthName}`;

        const firstDayIndex = new Date(year, month, 1).getDay();
        const totalDays = new Date(year, month + 1, 0).getDate();

        dateContainer.innerHTML = '';

        for (let i = 0; i < firstDayIndex; i++) {
            const emptyDiv = document.createElement('div');
            emptyDiv.classList.add('empty');
            dateContainer.appendChild(emptyDiv);
        }
        const today = new Date();
        for (let day = 1; day <= totalDays; day++) {
            const dateBtn = document.createElement('button');
            dateBtn.type = 'button';
            dateBtn.classList.add('days', 'label');
            dateBtn.innerText = day;
            dateBtn.dataset.date = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

            const compareDate = new Date(year, month, day, 23, 59, 59);
            if (compareDate < today) {
                dateBtn.disabled = true;
            }

            if (
                day === today.getDate() &&
                month === today.getMonth() &&
                year === today.getFullYear()
            ) {
                dateBtn.classList.add('today');
            }

            if (selectedDate && selectedDate.value === dateBtn.dataset.date) {
                dateBtn.classList.add('active');
            }

            dateBtn.onclick = function () {
                selectDate(this);
            };

            dateContainer.appendChild(dateBtn);
        }
    }

    prevBtn.addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar();
    });

    nextBtn.addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar();
    });

    function selectDate(element) {
        const targetDate = element.dataset.date;
        if (selectedDate.value === targetDate) {
            selectedDate.value = '';
            element.classList.remove('active');
        } else {
            document.querySelectorAll('.date-container .days').forEach(btn => {
                btn.classList.remove('active');
            });
            selectedDate.value = targetDate;
            element.classList.add('active');
        }
        if (selectedTime) selectedTime.value = '';
        renderTime();
        checkFormValidity();
    }

    const selectedTime = document.querySelector('input[name="time"]');
    const timeContainer = document.querySelector('.time-container');
    const availableSlots = ['09:00', '10:30', '12:00', '14:00', '15:30', '17:00'];

    function renderTime() {
        let htmlTimesContainer = '<label class="label">Pilih Masa</label>';
        const now = new Date();
        const currentHour = now.getHours();
        const currentMinute = now.getMinutes();
        const todayString = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;

        availableSlots.forEach(time => {
            const [slotHour, slotMinute] = time.split(':').map(Number);

            let disabledAttr = '';
            let activeClass = '';

            if (!selectedDate.value || (selectedDate.value === todayString && (slotHour < currentHour || (slotHour === currentHour && slotMinute <= currentMinute)))) {
                disabledAttr = 'disabled style="opacity: 0.3; cursor: not-allowed;"';
            }

            if (selectedTime && selectedTime.value === time && !disabledAttr) {
                activeClass = 'active';
            }
            htmlTimesContainer += `<button type="button" class="time label ${activeClass}" onclick="selectTime(this)" data-time="${time}" ${disabledAttr}>${time}</button>`;
        });

        timeContainer.innerHTML = htmlTimesContainer;
    }

    function selectTime(element) {
        const targetTime = element.dataset.time;
        if (selectedTime.value === targetTime) {
            selectedTime.value = '';
            element.classList.remove('active');
        } else {
            timeContainer.querySelectorAll('button').forEach(btn => {
                btn.classList.remove('active');
            });
            selectedTime.value = targetTime;
            element.classList.add('active');
        }
        renderTime();
        checkFormValidity();
    }

    function checkFormValidity() {
        const currentForm = document.getElementById('appointment-container');
        const submitBtn = document.getElementById('submitBtn');

        const idService = currentForm.querySelector('input[name="idService"]').value;
        const brandName = brandSelect.value;
        const modalName = modalSelect.value;
        const date = selectedDate.value;
        const time = selectedTime.value;
        const idJuruteknik = currentForm.querySelector('input[name="idJuruteknik"]').value;

        if (idService !== '' && brandName !== '' && modalName !== '' && date !== '' && time !== '' && idJuruteknik !== '') {
            submitBtn.disabled = false;
        } else {
            submitBtn.disabled = true;
        }
    }

    const resetBtn = document.querySelector('.btn-reset');

    resetBtn.addEventListener('click', () => {
        const currentForm = document.getElementById('appointment-container');
        currentForm.querySelector('input[name="idService"]').value = '';
        currentForm.querySelector('input[name="idJuruteknik"]').value = '';
        if (selectedDate) selectedDate.value = '';
        if (selectedTime) selectedTime.value = '';
        currentDate = new Date();

        document.querySelectorAll('.activities-btn, .technican').forEach(el => {
            el.classList.remove('active');
        });
        document.getElementById('model-list').innerHTML = '';
        modalSelect.value = '';
        modalSelect.placeholder = 'Pilih jenama dahulu...';
        modalSelect.disabled = true;
        renderCalendar();
        renderTime();
        setTimeout(checkFormValidity, 50);
    });

    document.querySelectorAll('.digit-input').forEach((input, index, inputs) => {
        input.addEventListener('input', (e) => {
            if (input.value.length === 1 && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && input.value.length === 0 && index > 0) {
                inputs[index - 1].focus();
            }
        });
    });

    document.addEventListener("DOMContentLoaded", getData, { once: true });
    renderCalendar();
    renderTime();
</script>