<?php
// dashboard_staff.php
require 'includes/auth_check.php';
require 'includes/db.php';

checkRole(['staff', 'admin']);

$pageTitle = "Clinic Dashboard";
include 'includes/header.php';
?>

<div class="row g-4">
    <!-- Left: Controls -->
    <div class="col-lg-8 animate__animated animate__fadeInUp">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold m-0 text-gradient">ควบคุมการเรียกคิว</h2>
                <p class="text-muted m-0">จัดการคิวผู้ป่วยอย่างมีประสิทธิภาพ</p>
            </div>
            <div
                class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill border border-success border-opacity-25 shadow-sm">
                <i class="bi bi-wifi me-2"></i> System Online
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label small text-muted">เลือกวันเรียกคิว</label>
            <select id="select-queue-date" class="form-select form-select-sm" style="max-width:220px;">
                <option value="<?php echo date('Y-m-d'); ?>">วันนี้ (<?php echo date('d/m/Y'); ?>)</option>
                <option value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">พรุ่งนี้
                    (<?php echo date('d/m/Y', strtotime('+1 day')); ?>)</option>
            </select>
        </div>

        <!-- Main Action Card -->
        <div class="glass-panel text-center p-5 mb-4 position-relative overflow-hidden">
            <!-- Background decoration -->
            <div class="position-absolute top-0 end-0 bg-primary opacity-10 rounded-circle"
                style="width: 200px; height: 200px; transform: translate(30%, -30%); filter: blur(40px);"></div>

            <!-- IDLE STATE -->
            <div id="state-idle" class="py-4">
                <div class="mb-4">
                    <div class="bg-light bg-opacity-50 rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width: 120px; height: 120px;">
                        <i class="bi bi-megaphone text-secondary opacity-50" style="font-size: 3rem;"></i>
                    </div>
                </div>
                <h3 class="fw-bold">พร้อมให้บริการ</h3>
                <p class="text-muted mb-5">คลิกด้านล่างเพื่อเรียกคิวถัดไป</p>
                <button class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow-lg hover-scale"
                    onclick="callNext()">
                    <i class="bi bi-play-fill me-2"></i> เรียกคิวถัดไป
                </button>
            </div>

            <!-- SERVING STATE (Hidden by default) -->
            <div id="state-serving" class="d-none py-2">
                <span
                    class="badge bg-primary bg-opacity-10 text-primary mb-3 px-3 py-2 rounded-pill">กำลังให้บริการ</span>

                <h1 class="display-1 fw-bold text-primary mb-2" id="current-queue-number">---</h1>
                <h4 class="text-muted mb-5" id="current-visitor-name">---</h4>

                <div class="row g-3 justify-content-center" style="max-width: 600px; margin: 0 auto;">
                    <div class="col-md-5">
                        <button
                            class="btn btn-success w-100 py-3 rounded-xl shadow-sm d-flex align-items-center justify-content-center"
                            onclick="updateStatus('completed')">
                            <i class="bi bi-check-circle-fill me-2"></i> เสร็จสิ้น
                        </button>
                    </div>
                    <div class="col-md-5">
                        <button
                            class="btn btn-outline-danger w-100 py-3 rounded-xl shadow-sm d-flex align-items-center justify-content-center"
                            onclick="updateStatus('skipped')">
                            <i class="bi bi-skip-forward-fill me-2"></i> ข้ามคิว
                        </button>
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-link text-muted btn-sm" onclick="recall()">
                        <i class="bi bi-bell me-1"></i> เรียกซ้ำ
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Queue List -->
    <div class="col-lg-4 animate__animated animate__fadeInRight">
        <div class="glass-panel h-100 d-flex flex-column">
            <div class="p-3 border-bottom border-light">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold m-0"><i class="bi bi-list-ol me-2"></i>รายการคิวรอ</h6>
                    <span class="badge bg-primary rounded-pill" id="waiting-count-badge">0</span>
                </div>
            </div>

            <div class="flex-grow-1 overflow-auto p-2" id="waiting-list-container" style="max-height: 500px;">
                <!-- List Items -->
                <div class="text-center text-muted py-5">
                    <div class="spinner-border spinner-border-sm text-secondary mb-2" role="status"></div>
                    <div>Loading...</div>
                </div>
            </div>

            <div class="p-3 border-top border-light bg-light bg-opacity-25">
                <small class="text-muted d-block text-center">Auto-refreshing every 5s</small>
            </div>
        </div>
    </div>
</div>

<script>
    let currentQueueId = null;

    document.addEventListener('DOMContentLoaded', () => {
        fetchStatus();
        setInterval(fetchStatus, 5000);
        // refresh when selecting date changes
        const sel = document.getElementById('select-queue-date');
        if (sel) sel.addEventListener('change', fetchStatus);
        // Check if we are already serving someone based on local state or API?
        // The API call_next checks DB. We should check if we have an active queue assigned to us.
        // For now, start in Idle, if user clicks Call Next and they are already serving, API errors.
        // Ideally we fetch "My Active Queue" on load.
    });

    async function fetchStatus() {
        try {
            const sel = document.getElementById('select-queue-date');
            const date = sel ? sel.value : null;
            const url = 'api/queue.php?action=status' + (date ? ('&date=' + encodeURIComponent(date)) : '');
            const res = await fetch(url + '&_=' + Date.now(), { cache: 'no-store' });
            const data = await res.json();

            if (data.status === 'success') {
                // Check for staff active queue (Sync with backend)
                if (data.staff_current_queue) {
                    const q = data.staff_current_queue;
                    if (currentQueueId !== q.id) {
                        currentQueueId = q.id;
                        document.getElementById('current-queue-number').innerText = q.queue_number;
                        document.getElementById('current-visitor-name').innerText = q.visitor_name;

                        document.getElementById('state-idle').classList.add('d-none');
                        document.getElementById('state-serving').classList.remove('d-none');
                    }
                } else {
                    // Only switch to idle if we were serving but now backend says null (freed elsewhere?)
                    // Or if we just loaded the page.
                    if (currentQueueId && !data.staff_current_queue) {
                        currentQueueId = null;
                        document.getElementById('state-serving').classList.add('d-none');
                        document.getElementById('state-idle').classList.remove('d-none');
                    }
                }

                document.getElementById('waiting-count-badge').innerText = data.waiting_count;
                const container = document.getElementById('waiting-list-container');
                if (data.waiting_count > 0) {
                    container.innerHTML = `
                    <div class="alert alert-light border-0 shadow-sm d-flex align-items-center">
                        <div class="badge bg-primary rounded-circle me-3 p-2"><i class="bi bi-person-fill"></i></div>
                        <div>
                            <strong>คิวถัดไป: ${data.next_queue}</strong>
                            <div class="small text-muted">เตรียมเรียกคิว</div>
                        </div>
                    </div>
                    <div class="text-center text-muted small mt-3">
                        และอีก ${Math.max(0, data.waiting_count - 1)} คิวที่กำลังรอ...
                    </div>
                 `;
                } else {
                    container.innerHTML = `<div class="text-center text-muted py-5"><i class="bi bi-cup-hot fs-1 mb-2 opacity-50"></i><p>ไม่มีคิวรอ</p></div>`;
                }
            }
        } catch (e) { console.error(e); }
    }

    async function callNext() {
        const btn = document.querySelector('button[onclick="callNext()"]');
        btn.classList.add('disabled');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Calling...';

        try {
            const sel = document.getElementById('select-queue-date');
            const date = sel ? sel.value : null;
            const payload = { action: 'call_next' };
            if (date && date !== '<?php echo date('Y-m-d'); ?>') payload.for_date = date;

            const res = await fetch('api/queue_action.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await res.json();

            if (data.status === 'success') {
                currentQueueId = data.queue.id;
                // Update UI
                document.getElementById('current-queue-number').innerText = data.queue.queue_number;
                document.getElementById('current-visitor-name').innerText = data.queue.visitor_name;

                // Switch View
                document.getElementById('state-idle').classList.add('d-none');
                document.getElementById('state-serving').classList.remove('d-none');
                fetchStatus();
            } else {
                alert(data.error || data.message || 'Failed to call next');
            }
        } catch (e) {
            alert('Connection Error');
        } finally {
            btn.classList.remove('disabled');
            btn.innerHTML = '<i class="bi bi-play-fill me-2"></i> เรียกคิวถัดไป';
        }
    }

    async function updateStatus(status) {
        if (!currentQueueId) return;
        if (!confirm(`Mark this patient as ${status}?`)) return;

        try {
            const res = await fetch('api/queue_action.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'update_status', queue_id: currentQueueId, status: status })
            });
            const data = await res.json();

            if (data.status === 'success') {
                // Reset UI
                currentQueueId = null;
                document.getElementById('state-serving').classList.add('d-none');
                document.getElementById('state-idle').classList.remove('d-none');
                fetchStatus(); // Update list immediately
            } else {
                alert(data.error || 'Action failed');
            }
        } catch (e) {
            alert('Connection Error');
        }
    }

    async function recall() {
        const btn = document.querySelector('button[onclick="recall()"]');
        btn.disabled = true;
        try {
            const res = await fetch('api/queue_action.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'recall' })
            });
            const data = await res.json();
            if (data.status === 'success') {
                // Success feedback
                const i = btn.querySelector('i');
                i.className = 'bi bi-volume-up-fill me-1';
                setTimeout(() => {
                    i.className = 'bi bi-bell me-1';
                    btn.disabled = false;
                }, 2000);
            } else {
                alert(data.error || 'Recall failed');
                btn.disabled = false;
            }
        } catch (e) {
            console.error(e);
            btn.disabled = false;
        }
    }
</script>

<?php include 'includes/footer.php'; ?>