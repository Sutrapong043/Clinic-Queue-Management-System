<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<div class="container py-4 py-lg-5">
    <div class="row min-vh-75 align-items-center justify-content-center">

        <!-- Left: Intro & Action -->
        <div class="col-lg-6 text-center text-lg-start mb-5 mb-lg-0 animate__animated animate__fadeInLeft">
            <span
                class="badge bg-white bg-opacity-25 border border-white text-white mb-3 px-3 py-2 rounded-pill shadow-sm backdrop-blur">
                <i class="bi bi-stars me-2 text-warning"></i> ระบบจัดการคิวออนไลน์สำหรับคลินิก
            </span>
            <h1 class="display-4 display-lg-3 fw-bold text-gradient mb-4" style="line-height: 1.2;">
                Clinic Queue <br> Management System
            </h1>
            <p class="lead text-secondary mb-4 mb-lg-5" style="max-width: 500px; margin: 0 auto 0 0;">
                ลดความแออัด เพิ่มความสะดวกสบาย จองคิวออนไลน์และดูสถานะได้แบบเรียลไทม์
            </p>

            <div class="d-grid gap-3 d-sm-flex justify-content-sm-center justify-content-lg-start">
                <button class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow-lg hover-scale"
                    data-bs-toggle="modal" data-bs-target="#joinQueueModal">
                    <i class="bi bi-ticket-perforated-fill me-2"></i> กดรับคิวที่นี่
                </button>
                <button class="btn btn-outline-dark btn-lg px-4 py-3 rounded-pill backdrop-blur" data-bs-toggle="modal"
                    data-bs-target="#bookTomorrowModal">
                    <i class="bi bi-calendar-plus me-2"></i> จองล่วงหน้าสำหรับพรุ่งนี้
                </button>
                <div id="my-queue-status-btn-container" class="d-none">
                    <button class="btn btn-outline-dark btn-lg px-4 py-3 rounded-pill backdrop-blur"
                        onclick="location.href='my_queue.php'">
                        <i class="bi bi-person-badge me-2"></i> ดูคิวของฉัน
                    </button>
                </div>
            </div>
        </div>

        <!-- Right: Live Status Board -->
        <div class="col-lg-5 offset-lg-1">
            <div class="glass-panel p-4 p-md-5 text-center floating position-relative overflow-hidden">
                <!-- Decorative Circle -->
                <div class="position-absolute top-0 start-50 translate-middle bg-primary opacity-25 rounded-circle"
                    style="width: 300px; height: 300px; filter: blur(60px); z-index: -1;"></div>

                <h6 class="text-uppercase letter-spacing-2 text-secondary mb-4 opacity-75">กำลังให้บริการ</h6>

                <div class="mb-4 mb-md-5">
                    <div class="display-1 fw-bold text-primary mb-0" id="display-now-serving">---</div>
                    <small class="text-muted" id="display-counter">กรุณารอสักครู่...</small>
                </div>

                <div class="row g-3">
                    <div class="col-6 border-end border-secondary border-opacity-25">
                        <div class="d-flex flex-column">
                            <span class="text-muted small text-uppercase">คิวรอ</span>
                            <span class="fs-3 fw-bold" id="display-waiting-count">--</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex flex-column">
                            <span class="text-muted small text-uppercase">รอประมาณ</span>
                            <span class="fs-3 fw-bold" id="display-est-wait">-- นาที</span>
                        </div>
                    </div>
                </div>

                <!-- Next Up List (Mini) -->
                <div class="mt-4 pt-4 border-top border-secondary border-opacity-10">
                    <small class="text-muted d-block mb-3">คิวถัดไป</small>
                    <div id="next-up-list" class="d-flex justify-content-center gap-2">
                        <!-- Badges injected by JS -->
                        <span class="badge bg-secondary bg-opacity-10 text-secondary">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Join Queue -->
<div class="modal fade" id="joinQueueModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel border-0">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">เลือกประเภทบริการ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-grid gap-3">
                    <button class="btn btn-glass py-4 text-start d-flex align-items-center"
                        onclick="joinQueue('patient')">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3 text-primary">
                            <i class="bi bi-person-vcard fs-4"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5 text-dark">ผู้ป่วยเก่า (มีประวัติ)</div>
                            <small class="text-muted">สำหรับผู้ที่มีใบนัดหรือเคยมาแล้ว</small>
                        </div>
                    </button>

                    <button class="btn btn-glass py-4 text-start d-flex align-items-center"
                        onclick="joinQueue('visitor')">
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3 text-success">
                            <i class="bi bi-person-plus fs-4"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5 text-dark">ผู้มาติดต่อใหม่</div>
                            <small class="text-muted">สำหรับผู้มาครั้งแรกหรือติดต่อทั่วไป</small>
                        </div>
                    </button>
                </div>

                <div id="join-loading" class="text-center mt-3 d-none">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="small text-muted mt-2">กำลังออกบัตรคิว...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: My Queue Details -->
<div class="modal fade" id="myQueueModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel border-0 text-center">
            <div class="modal-body p-5">
                <div class="mb-4">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                </div>
                <h4 class="fw-bold mb-2">จองคิวสำเร็จ!</h4>
                <p class="text-muted mb-4">กรุณาบันทึกเลขคิวนี้ไว้ หรือเปิดหน้านี้ค้างไว้</p>

                <div class="bg-light bg-opacity-50 p-4 rounded-4 mb-4 border border-secondary border-opacity-10">
                    <small class="text-uppercase text-muted letter-spacing-2">หมายเลขคิวของคุณ</small>
                    <div class="display-2 fw-bold text-primary mt-2" id="my-queue-number">---</div>
                </div>

                <p class="small text-muted mb-4" id="my-queue-est">รอประมาณ: -- นาที</p>

                <button class="btn btn-primary w-100 py-3 rounded-pill" data-bs-dismiss="modal">ตกลง</button>
                <button class="btn btn-link text-muted btn-sm mt-3" onclick="cancelMyQueue()">ยกเลิกคิว</button>
            </div>
        </div>
    </div>
</div>

<!-- JS Logic -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
<script>
    const myQueueKey = 'clinic_my_queue';
    let myQueueData = JSON.parse(localStorage.getItem(myQueueKey));

    document.addEventListener('DOMContentLoaded', () => {
        checkMyQueue();
        fetchStatus();
        setInterval(fetchStatus, 5000); // Poll every 5s
    });

    function checkMyQueue() {
        if (myQueueData && myQueueData.queue_number) {
            document.getElementById('my-queue-status-btn-container').classList.remove('d-none');
        } else {
            document.getElementById('my-queue-status-btn-container').classList.add('d-none');
        }
    }

    async function joinQueue(type) {
        // Show loading
        const btns = document.querySelectorAll('#joinQueueModal button');
        btns.forEach(b => b.classList.add('disabled'));
        document.getElementById('join-loading').classList.remove('d-none');

        try {
            const res = await fetch('api/queue.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'join', type: type, name: 'Guest User' }) // Name could be input
            });

            const text = await res.text();
            let data;
            try {
                data = JSON.parse(text);
            } catch (err) {
                console.error("Invalid JSON:", text);
                throw new Error("Server Error: " + text.substring(0, 200));
            }

            if (data.status === 'success') {
                // Save to local storage
                myQueueData = data;
                localStorage.setItem(myQueueKey, JSON.stringify(data));

                // Hide Join Modal
                const joinModalEl = document.getElementById('joinQueueModal');
                const joinModal = bootstrap.Modal.getInstance(joinModalEl);
                joinModal.hide();

                // Redirect to My Queue Page
                window.location.href = 'my_queue.php';
            } else {
                alert(data.error || 'Failed to join queue');
            }
        } catch (e) {
            console.error(e);
            alert(e.message || 'Connection error');
        } finally {
            // Reset UI
            btns.forEach(b => b.classList.remove('disabled'));
            document.getElementById('join-loading').classList.add('d-none');
        }
    }

    async function fetchStatus() {
        try {
            // If user has a queue, we can check its specific status too?
            // For now just public dashboard
            const res = await fetch('api/queue.php?action=status' + (myQueueData ? '&q=' + myQueueData.queue_number : '') + '&_=' + Date.now(), { cache: 'no-store' });
            const data = await res.json();

            if (data.status === 'success') {
                // Update Main Board
                document.getElementById('display-now-serving').innerText = data.now_serving;
                document.getElementById('display-waiting-count').innerText = data.waiting_count;
                document.getElementById('display-est-wait').innerText = data.avg_wait + ' m';

                // Update specific status if user has one
                if (data.my_info) {
                    const myQ = data.my_info;
                    // If my status is serving, trigger alert?
                    if (myQ.status === 'serving') {
                        // Ideally show a toast or notification
                        // alert("It's your turn!");
                    }
                }

                // Update Next Up list?
                if (data.next_queue && data.next_queue !== '---') {
                    document.getElementById('next-up-list').innerHTML = `<span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill border border-primary border-opacity-25">${data.next_queue}</span>`;
                } else {
                    document.getElementById('next-up-list').innerHTML = '<span class="small text-muted">None</span>';
                }
            }
        } catch (e) {
            console.log("Polling error", e);
        }
    }


</script>

<?php include 'includes/footer.php'; ?>

<!-- Modal: Book Tomorrow -->
<div class="modal fade" id="bookTomorrowModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel border-0">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">จองคิวสำหรับวันพรุ่งนี้</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="book-alert"></div>

                <div class="mb-3">
                    <label class="form-label">ชื่อ</label>
                    <input id="book-name" class="form-control" placeholder="ชื่อ-สกุล">
                </div>
                <div class="mb-3">
                    <label class="form-label">เบอร์โทรศัพท์</label>
                    <input id="book-phone" class="form-control" placeholder="08x-xxx-xxxx">
                </div>
                <div class="mb-3">
                    <label class="form-label">ประเภทผู้รับบริการ</label>
                    <select id="book-type" class="form-select">
                        <option value="patient">ผู้ป่วยเก่า (มีประวัติ)</option>
                        <option value="visitor">ผู้มาติดต่อใหม่</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">วันที่จอง</label>
                    <select id="book-date" class="form-select">
                        <option value="<?php echo date('Y-m-d'); ?>">วันนี้ (<?php echo date('d/m/Y'); ?>)</option>
                        <option value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">พรุ่งนี้
                            (<?php echo date('d/m/Y', strtotime('+1 day')); ?>)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">ช่วงเวลา</label>
                    <select id="book-timeslot" class="form-select">
                        <option value="">เลือกช่วงเวลา</option>
                        <option>09:00-09:30</option>
                        <option>09:30-10:00</option>
                        <option>10:00-10:30</option>
                        <option>10:30-11:00</option>
                        <option>11:00-11:30</option>
                        <option>13:00-13:30</option>
                        <option>13:30-14:00</option>
                        <option>14:00-14:30</option>
                        <option>14:30-15:00</option>
                        <option>15:00-15:30</option>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <button id="btn-book-tomorrow" class="btn btn-primary py-3">จองสำหรับพรุ่งนี้</button>
                </div>
                <div class="text-muted small mt-3">ระบบรับการจองสำหรับวันพรุ่งนี้เท่านั้น</div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('btn-book-tomorrow').addEventListener('click', async function () {
        const name = document.getElementById('book-name').value.trim();
        const phone = document.getElementById('book-phone').value.trim();
        const alertArea = document.getElementById('book-alert');
        alertArea.innerHTML = '';
        if (!name) return alert('โปรดกรอกชื่อ');

        const payload = { name: name, phone: phone, patient_type: document.getElementById('book-type').value, timeslot: document.getElementById('book-timeslot').value, booking_date: document.getElementById('book-date').value };
        try {
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> กำลังจอง...';

            const res = await fetch('api/bookings.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (data.status === 'success') {
                alertArea.innerHTML = `<div class="alert alert-success">จองสำเร็จ หมายเลขคิว: <strong>${data.queue_number}</strong></div>`;
                // Optionally save booking info to localStorage for user
                localStorage.setItem('clinic_my_booking', JSON.stringify(data));
                // Clear inputs
                document.getElementById('book-name').value = '';
                document.getElementById('book-phone').value = '';
            } else {
                alertArea.innerHTML = `<div class="alert alert-danger">${data.error || 'ไม่สามารถจองได้'}</div>`;
            }
        } catch (e) {
            alertArea.innerHTML = `<div class="alert alert-danger">Connection error</div>`;
        } finally {
            this.disabled = false;
            this.innerHTML = 'จองสำหรับพรุ่งนี้';
        }
    });
    // Update timeslot availability when date changes or modal opens
    async function updateTimeslotAvailability(selectIdDate, selectIdTimeslot) {
        const dateSel = document.getElementById(selectIdDate);
        const timesEl = document.getElementById(selectIdTimeslot);
        if (!dateSel || !timesEl) return;

        const selectedDate = dateSel.value;
        const today = new Date();
        const todayStr = new Date(today.getFullYear(), today.getMonth(), today.getDate()).toISOString().slice(0, 10);

        // Fetch availability counts from server
        let availability = {};
        try {
            const res = await fetch('api/bookings.php?action=availability&date=' + encodeURIComponent(selectedDate) + '&_=' + Date.now());
            const d = await res.json();
            if (d.status === 'success') availability = d.availability || {};
        } catch (e) {
            console.warn('Could not fetch availability', e);
        }

        // slot capacity (client-side assumption, server enforces too)
        const slotCapacity = 1;

        for (const opt of timesEl.options) {
            if (!opt.value) continue; // skip placeholder
            // disable if past (for today)
            if (selectedDate === todayStr) {
                const parts = opt.value.split('-');
                const start = parts[0];
                const dt = new Date(selectedDate + 'T' + start + ':00');
                opt.disabled = dt <= new Date();
            } else {
                opt.disabled = false;
            }

            // disable if availability shows full
            const cnt = availability[opt.value] || 0;
            if (cnt >= slotCapacity) opt.disabled = true;
        }
    }
    // Bind events
    document.getElementById('book-date').addEventListener('change', () => updateTimeslotAvailability('book-date', 'book-timeslot'));
    // When modal opens
    document.getElementById('bookTomorrowModal').addEventListener('shown.bs.modal', () => updateTimeslotAvailability('book-date', 'book-timeslot'));
</script>