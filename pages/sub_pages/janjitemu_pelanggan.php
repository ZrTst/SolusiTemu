<?php
if (session_status() === PHP_SESSION_NONE) {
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

$allServices = db_getAllServices($pdo, 'u');
// Sub-category status e.g. HW.XXX.BROKEN
$hardwareList = $allServices['hardware'] ?? [];
$softwareList = $allServices['software'] ?? [];

?>

<link rel="stylesheet" href="../public/css/appointment.css">
<div class="appointment-container">
    <!-- Header area -->
    <div class="banner-container">
        <h1 class="font-barlowcondensed" style="margin: 0px;">Borang Tambah JanjiTemu</h1>
        <svg class="icons">
            <use href="../public/icons.svg#tool-icon"></use>
        </svg>
    </div>
    <!-- Switch page icon -->
    <div class="switch-page">
        <svg class="icons">
            <use href="../public/icons.svg#arrow-exchange-right-icon"></use>
        </svg>
        <a href="dashboard.php?page=sejarah_janjitemu" class="font-barlowcondensed" style="margin: 0px;">Sejarah
            JanjiTemu</a>
    </div>
    <form class="appointment-form" id="appointment-container" method="POST" action="api/temp_save_appointment.php">
        <input type="hidden" name="status" value="making-appointment">
        <input type="hidden" name="idService" value="">
        <input type="hidden" name="brandName" value="">
        <input type="hidden" name="modalName" value="">
        <input type="hidden" name="date" value="">
        <input type="hidden" name="time" value="">
        <!-- Choices area -->
        <label class="label" style="color: #8a92a6; ">Masalah</label>
        <!-- Search problem area -->
        <div class="search-container">
            <input class="search-bar" id="service-search" type="search"
                placeholder="cth: Komputer saya sering crash...">
            <svg class="icons">
                <use href="../public/icons.svg#search-icon"></use>
            </svg>
        </div>
        <div class="services-container">
            <!-- Hardware Services -->
            <div class="hardware-services">
                <label class="label">Hardware</label>
                <?php foreach ($hardwareList as $subCat => $servicesList): ?>
                    <!-- Label of Sub-Categories -->
                    <div class="subCat">
                        <label class="label" onclick="expandServices(this)">
                            <svg class="icons chevron">
                                <use href="../public/icons.svg#chevron-right-icon"></use>
                            </svg>
                            <span>
                                <?= htmlspecialchars($subCat) ?>
                            </span>
                        </label>
                    </div>
                    <!-- Choices -->
                    <div class="activities-container">
                        <?php foreach ($servicesList as $item): ?>
                            <button type="button" class="activities-btn font-barlowcondensed"
                                data-id="<?= htmlspecialchars($item['idService']) ?>" onclick="selectService(this)">
                                • <?= strtolower(htmlspecialchars($item['serviceActivity'])) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <!-- Software Services -->
            <div class="software-services">
                <label class="label">Software</label>
                <?php foreach ($softwareList as $subCat => $servicesList): ?>
                    <!-- Label of Sub-Categories -->
                    <div class="subCat">
                        <label class="label" onclick="expandServices(this)">
                            <svg class="icons chevron">
                                <use href="../public/icons.svg#chevron-right-icon"></use>
                            </svg>
                            <span>
                                <?= htmlspecialchars($subCat) ?>
                            </span>
                        </label>
                    </div>
                    <!-- Choices -->
                    <div class="activities-container">
                        <?php foreach ($servicesList as $item): ?>
                            <button type="button" class="activities-btn font-barlowcondensed"
                                data-id="<?= htmlspecialchars($item['idService']) ?>" onclick="selectService(this)">
                                • <?= strtolower(htmlspecialchars($item['serviceActivity'])) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <!-- No matched result container -->
            <div class="notice" id="service-notice" style="display: none;">
                <svg class="icons-notice" style="width: 64px; height: 64px; fill: var(--text);">
                    <use href="../public/icons.svg#alert-icon"></use>
                </svg>
                <h2>Tiada perkhidmatan yang dicari</h2>
                <p>Sila cuba kata kunci lain :)</p>
            </div>
        </div>
        <!-- Divice brand -->
        <label class="label" style="color: #8a92a6; ">Jenama</label>
        <!-- Search brand & model area -->
        <div class="search-container">
            <input class="search-bar" id="device-search" type="search" placeholder="cth: HP OMEN 16 Gaming">
            <svg class="icons">
                <use href="../public/icons.svg#search-icon"></use>
            </svg>
        </div>
        <!-- Brands container -->
        <div class="brands-container">

        </div>
        <!-- Divice modals -->
        <label class="label" style="color: #8a92a6; ">Modal</label>
        <div class="modals-container">
            <span class="label">----- Tiada jenama yang terpilih -----</span>
        </div>
        <!-- No matched result container -->
        <div class="notice" id="device-notice" style="display: none;">
            <svg class="icons-notice" style="width: 64px; height: 64px; fill: var(--text);">
                <use href="../public/icons.svg#alert-icon"></use>
            </svg>
            <h2>Tiada jenama dan modal yang dicari</h2>
            <p>Sila cuba kata kunci lain :)</p>
        </div>
        <!-- Date and time -->
        <label class="label" style="color: #8a92a6; ">Tarikh dan Masa</label>
        <!-- Calendar -->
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
        <button type="button" class="reset-btn label">Reset</button>
        <button class="submit-btn" id="submitBtn" disabled>Selesai</button>
    </form>
</div>
<!-- JavaScripts -->
<script>
    // Expand services panel
    function expandServices(element) {
        // Self 
        const mainCat = element.closest('.label');
        if (!mainCat) {
            return;
        }
        // Element's parent container(.subCat)
        const services = mainCat.closest('.subCat');
        if (!services) {
            return;
        }
        // Next container of subCat (.activitie-container) 
        const serviceActivities = services.nextElementSibling;
        if (!serviceActivities || !serviceActivities.classList.contains('activities-container')) {
            return;
        }

        // Business logic
        if (serviceActivities.style.display === 'flex') {
            serviceActivities.style.display = 'none';
            mainCat.querySelector('.chevron').style.transform = 'rotate(0deg)';
            mainCat.style.color = '';
        } else {
            document.querySelectorAll('.activities-container').forEach(container => {
                container.style.display = 'none';
            });

            document.querySelectorAll('.subCat .label').forEach(label => {
                const chevron = label.querySelector('.chevron');
                if (chevron) chevron.style.transform = 'rotate(0deg)';
                label.style.color = '';
            });

            serviceActivities.style.display = 'flex'
            mainCat.querySelector('.chevron').style.transform = 'rotate(90deg)';
            mainCat.style.color = '#f0c369';

        }
    }

    // Service's activities/status
    function selectService(element) {
        const serviceId = element.dataset.id;
        const currentForm = element.form;
        if (!currentForm) return;
        const selectedServiceId = currentForm.querySelector('input[name="idService"]');

        if (serviceId && selectedServiceId && selectedServiceId.value === serviceId) {
            selectedServiceId.value = '';
            element.style.color = '';
            element.style.transform = "scale(1)";
            element.style.boxShadow = "none";
            sessionStorage.removeItem('savedIdService');
        } else {
            if (selectedServiceId) {
                selectedServiceId.value = serviceId;
            }
            document.querySelectorAll('.activities-btn').forEach(btn => {
                if (btn !== element) {
                    btn.style.color = '';
                    btn.style.transform = "scale(1)";
                    btn.style.boxShadow = "none";
                }
            });
            element.style.color = '#f0c369';
            element.style.transform = "scale(0.95)";
            element.style.boxShadow = "inset 4px 4px 10px rgba(0,0,0,0.3)";
            sessionStorage.setItem('savedIdService', serviceId);
        }
        checkFormValidity();
    }

    // Function get all brands and modals from JSON file
    // Initial variable 
    let allBrandsModalsData = null;
    // Asynchronous function
    async function getData() {
        try {
            // Data in JSON form
            const response = await fetch('../public/data/brands_models.json');
            // Data in readable state for JavaScripts
            const data = await response.json();
            allBrandsModalsData = data;
            displayBrands();
            restoreData();
        } catch (error) {
            console.log('Error! Please wait a while.', error);
        }
    }

    // Function to display all brands at the front-end
    function displayBrands() {
        // Get keys of array (e.g. ASUS, DELL)
        brands = Object.keys(allBrandsModalsData);
        const brandsContainer = document.querySelector('.brands-container');
        let htmlBrandContainer = '';

        brands.forEach(function (brandName) {
            htmlBrandContainer += `
                <button type="button" class="brand" data-brand="${brandName}" onclick="selectBrand(this)">
                    <span class="label">${brandName}</span>
                </button>
            `;
        });
        brandsContainer.innerHTML = htmlBrandContainer;
    }

    // Selected brand display and value
    function selectBrand(element) {
        const brandName = element.dataset.brand;
        const currentForm = element.form;
        if (!currentForm) return;
        const selectedBrandName = currentForm.querySelector('input[name="brandName"]');
        const selectedModalName = currentForm.querySelector('input[name="modalName"]');
        const modalsContainer = document.querySelector('.modals-container');
        const brandText = document.querySelectorAll('.brand .label');
        let htmlModalsContainer = '<span class="label">----- Tiada jenama yang terpilih -----</span>';

        if (brandName && selectedBrandName && selectedBrandName.value === brandName) {
            selectedBrandName.value = '';
            selectedModalName.value = '';
            element.style.color = '';
            element.style.transform = "scale(1)";
            element.style.border = '2px solid #474747';
            element.style.boxShadow = "";
            modalsContainer.innerHTML = htmlModalsContainer;
            sessionStorage.removeItem('savedBrandName');
            sessionStorage.removeItem('savedModalName');
        } else {
            if (selectedBrandName) {
                selectedBrandName.value = brandName;
            }
            if (selectedModalName) {
                selectedModalName.value = '';
            }
            document.querySelectorAll('.brands-container .brand').forEach(btn => {
                if (btn !== element) {
                    btn.style.color = '';
                    btn.style.transform = "scale(1)";
                    btn.style.border = '2px solid #474747';
                    btn.style.boxShadow = "";
                }
            });
            element.style.border = '3px solid #f0c369';
            element.style.transform = "scale(0.95)";
            element.style.boxShadow = "0 0 15px 1px rgba(240, 195, 105, 0.3)";
            sessionStorage.setItem('savedBrandName', brandName);
            sessionStorage.removeItem('savedModalName');
            displayModals(brandName, currentForm);
        }
        checkFormValidity();
    }

    // Display modals with selected brand
    function displayModals(brand, currentForm) {
        const modals = allBrandsModalsData[brand];
        const modalsContainer = document.querySelector('.modals-container');
        let htmlModalsContainer = '';

        modals.forEach(function (modalName) {
            htmlModalsContainer += `
                <button type="button" class="modal label" onclick="selectModal(this)" data-modal="${modalName}">• ${modalName}</button>
            `;
        });
        modalsContainer.innerHTML = htmlModalsContainer;
    }

    // Selected modal display and value
    function selectModal(element) {
        const modalName = element.dataset.modal;
        const currentForm = element.form;
        if (!currentForm) return;
        const selectedModalName = currentForm.querySelector('input[name="modalName"]');

        if (modalName && selectedModalName && selectedModalName.value === modalName) {
            selectedModalName.value = '';
            element.style.color = '';
            element.style.transform = "scale(1)";
            element.style.boxShadow = "none";
            sessionStorage.removeItem('savedModalName');
        } else {
            if (selectedModalName) {
                selectedModalName.value = modalName;
            }
            document.querySelectorAll('.modal').forEach(btn => {
                if (btn !== element) {
                    btn.style.color = '';
                    btn.style.transform = "scale(1)";
                    btn.style.boxShadow = "none";
                }
            });
            element.style.color = '#f0c369';
            element.style.transform = "scale(0.95)";
            element.style.boxShadow = "inset 4px 4px 10px rgba(0,0,0,0.3)";
            sessionStorage.setItem('savedModalName', modalName);
        }
        checkFormValidity();
    }

    // Calendar rendering
    const yearMonthLabel = document.getElementById('year-month-label');
    const dateContainer = document.querySelector('.date-container');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const resetBtn = document.querySelector('.reset-btn');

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
                dateBtn.style.opacity = "0.3";
                dateBtn.style.cursor = "not-allowed";
            }

            if (
                day === today.getDate() &&
                month === today.getMonth() &&
                year === today.getFullYear()
            ) {
                dateBtn.classList.add('today');
            }

            if (selectedDate && selectedDate.value === dateBtn.dataset.date) {
                dateBtn.style.border = "2px solid #d9a441";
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

    // Selected Date value
    const selectedDate = document.querySelector('input[name="date"]');

    function selectDate(element) {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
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

    // Display available time
    const selectedTime = document.querySelector('input[name="time"]');
    const timeContainer = document.querySelector('.time-container');
    const availableSlots = ['09:00', '10:30', '12:00', '14:00', '15:30', '17:00'];

    function renderTime() {
        let htmlTimesContainer = '<label class="label" style="width: 100%;margin:10px 10px;">Pilih Masa</label>';
        const now = new Date();
        const currentHour = now.getHours();
        const currentMinute = now.getMinutes();
        const todayString = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;

        availableSlots.forEach(time => {
            const [slotHour, slotMinute] = time.split(':').map(Number);

            let disabledAttr = '';
            let activeStyle = '';

            if (!selectedDate.value || (selectedDate.value === todayString && (slotHour < currentHour || (slotHour === currentHour && slotMinute <= currentMinute)))) {
                disabledAttr = 'disabled style="opacity: 0.3; cursor: not-allowed;"';
            }

            if (selectedTime && selectedTime.value === time && !disabledAttr) {
                activeStyle = 'style="color: #f0c369; transform: scale(0.95); box-shadow: inset 4px 4px 10px rgba(0,0,0,0.3);"';
            }
            htmlTimesContainer += `<button type="button" class="time label" onclick="selectTime(this)" data-time="${time}" ${disabledAttr} ${activeStyle}>${time}</button>`;
        });

        timeContainer.innerHTML = htmlTimesContainer;
    }

    // Select time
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
        checkFormValidity();
    }

    resetBtn.addEventListener('click', () => {
        currentDate = new Date();
        if (selectedDate) {
            selectedDate.value = '';
        }
        if (selectedTime) {
            selectedTime.value = '';
        }
        renderTime();
        renderCalendar();
        setTimeout(checkFormValidity, 50);
    });

    // Check validation and integrity of input
    function checkFormValidity() {
        const currentForm = document.getElementById('appointment-container');
        const submitBtn = document.getElementById('submitBtn');

        // Total input required
        const idService = currentForm.querySelector('input[name="idService"]').value;
        const brandName = currentForm.querySelector('input[name="brandName"]').value;
        const modalName = currentForm.querySelector('input[name="modalName"]').value;
        const date = currentForm.querySelector('input[name="date"]').value;
        const time = currentForm.querySelector('input[name="time"]').value;

        if (idService !== '' && brandName !== '' && modalName !== '' && date !== '' && time !== '') {
            submitBtn.disabled = false;
        } else {
            submitBtn.disabled = true;
        }
    }

    // Restore saved data when back from pilih_juruteknik.php
    function restoreData() {
        const savedServiceId = sessionStorage.getItem('savedIdService');
        const savedBrandName = sessionStorage.getItem('savedBrandName');
        const savedModalName = sessionStorage.getItem('savedModalName');
        const currentForm = document.getElementById('appointment-container');
        if (savedServiceId) {
            const serviceBtn = document.querySelector(`.activities-btn[data-id="${savedServiceId}"]`);
            if (serviceBtn) {
                selectService(serviceBtn);
                const container = serviceBtn.closest('.activities-container');
                if (container) {
                    const subCatLabel = container.previousElementSibling.querySelector('.label');
                    if (subCatLabel) {
                        expandServices(subCatLabel);
                    }
                }
            }
        }
        if (savedBrandName) {
            const brandBtn = document.querySelector(`.brand[data-brand= "${savedBrandName}"]`);
            if (brandBtn) {
                selectBrand(brandBtn);
                if (savedModalName) {
                    setTimeout(() => {
                        const modalBtn = document.querySelector(`.modal[data-modal= "${savedModalName}"]`);
                        if (modalBtn) {
                            selectModal(modalBtn);
                        }
                    }, 50);
                }
            }
        }
    }

    const serviceSearchBar = document.getElementById('service-search');
    const serviceNotice = document.getElementById('service-notice');
    if (serviceSearchBar) {
        serviceSearchBar.addEventListener('input', function () {
            const keyword = this.value.trim().toLowerCase();
            let hasAnyMatch = false;

            document.querySelectorAll('.hardware-services, .software-services').forEach(section => {
                const mainCatName = section.querySelector(':scope > .label').textContent.trim().toLowerCase();
                const isMainMatch = keyword !== '' && mainCatName.includes(keyword);
                let hasVisibleSubCat = false;

                section.querySelectorAll('.subCat').forEach(subCatDiv => {
                    const labelEl = subCatDiv.querySelector('.label');
                    const chevronEl = labelEl ? labelEl.querySelector('.chevron') : null;
                    const subCatName = labelEl ? labelEl.textContent.trim().toLowerCase() : '';
                    const isSubCatMatch = keyword !== '' && subCatName.includes(keyword);
                    const activitiesDiv = subCatDiv.nextElementSibling;
                    let hasVisibleBtn = false;

                    if (activitiesDiv && activitiesDiv.classList.contains('activities-container')) {
                        activitiesDiv.querySelectorAll('.activities-btn').forEach(btn => {
                            const btnText = btn.textContent.trim().toLowerCase();
                            if (keyword === '' || isMainMatch || isSubCatMatch || btnText.includes(keyword)) {
                                btn.style.display = '';
                                hasVisibleBtn = true;
                            } else {
                                btn.style.display = 'none';
                            }
                        });

                        if (keyword === '') {
                            subCatDiv.style.display = '';
                            activitiesDiv.style.display = 'none';
                            if (chevronEl) chevronEl.style.transform = 'rotate(0deg)';
                            if (labelEl) labelEl.style.color = '';
                        } else if (hasVisibleBtn) {
                            subCatDiv.style.display = '';
                            activitiesDiv.style.display = 'flex';
                            if (chevronEl) chevronEl.style.transform = 'rotate(90deg)';
                            if (labelEl) labelEl.style.color = '#f0c369';
                            hasVisibleSubCat = true;
                        } else {
                            subCatDiv.style.display = 'none';
                            activitiesDiv.style.display = 'none';
                        }
                    }
                });

                section.style.display = (keyword === '' || hasVisibleSubCat) ? '' : 'none';
                if (keyword === '' || hasVisibleSubCat) {
                    hasAnyMatch = true;
                }
            });
            if (serviceNotice) {
                serviceNotice.style.display = (keyword !== '' && !hasAnyMatch) ? 'flex' : 'none';
            }
        });
    }

    const deviceSearchBar = document.getElementById('device-search');
    const deviceNotice = document.getElementById('device-notice');
    const modalsContainer = document.querySelector('.modals-container');
    if (deviceSearchBar) {
        deviceSearchBar.addEventListener('input', function () {
            const keyword = this.value.trim().toLowerCase();
            let match = false;
            if (!allBrandsModalsData) return;

            document.querySelectorAll('.brands-container .brand').forEach(brandBtn => {
                const brandName = brandBtn.dataset.brand;
                const modals = allBrandsModalsData[brandName] || [];
                const isBrandMatch = brandName.toLowerCase().includes(keyword);
                const isModalMatch = modals.some(modal => modal.toLowerCase().includes(keyword));

                if (keyword === '' || isBrandMatch || isModalMatch) {
                    brandBtn.style.display = '';
                    match = true;
                } else {
                    brandBtn.style.display = 'none';
                }
            });

            document.querySelectorAll('.modals-container .modal').forEach(modalBtn => {
                const modalName = modalBtn.dataset.modal.toLowerCase();
                if (keyword === '' || modalName.includes(keyword)) {
                    modalBtn.style.display = 'flex';
                } else {
                    modalBtn.style.display = 'none';
                }
            });

            if (deviceNotice) {
                modalsContainer.style.display = (keyword !== '' && !match) ? 'none' : '';
                deviceNotice.style.display = (keyword !== '' && !match) ? 'flex' : 'none';
            }
        });
    }


    // Call the getData() function after all html rendering successful
    document.addEventListener("DOMContentLoaded", getData, { once: true });
    renderCalendar();
    renderTime();
</script>