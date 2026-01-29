<?php
// settings.php
require 'includes/auth_check.php';
require 'includes/db.php';

checkRole(['admin']);

$pageTitle = "System Settings";
include 'includes/header.php';
?>

<div class="row g-4">
    <!-- Settings Column -->
    <div class="col-lg-5 animate__animated animate__fadeInLeft">
        <div class="glass-panel p-4 mb-4">
            <h4 class="fw-bold mb-4"><i class="bi bi-sliders me-2"></i>ตั้งค่าทั่วไป</h4>

            <form id="settings-form">
                <div class="mb-3">
                    <label class="form-label small text-uppercase">ชื่อคลินิก</label>
                    <input type="text" class="form-control" name="clinic_name" id="clinic_name">
                </div>
                <div class="mb-3">
                    <label class="form-label small text-uppercase">เวลาทำการ</label>
                    <input type="text" class="form-control" name="operating_hours" id="operating_hours"
                        placeholder="09:00 - 17:00">
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" role="switch" id="dnd_mode" name="dnd_mode">
                    <label class="form-check-label" for="dnd_mode">โหมดห้ามรบกวน (ปิดรับคิว)</label>
                </div>

                <button type="submit" class="btn btn-primary w-100">บันทึกการตั้งค่า</button>
            </form>
        </div>

        <div class="glass-panel p-4 border-danger border-opacity-25 bg-danger bg-opacity-10">
            <h4 class="fw-bold text-danger mb-3"><i class="bi bi-exclamation-triangle me-2"></i>Danger Zone</h4>
            <p class="text-secondary small mb-3">การรีเซ็ตคิวจะลบข้อมูลคิวทั้งหมดของวันนี้ ไม่สามารถกู้คืนได้</p>
            <button class="btn btn-outline-danger w-100" onclick="resetQueue()">
                <i class="bi bi-trash me-2"></i> ล้างคิววันนี้
            </button>
        </div>
    </div>

    <!-- Staff Management Column -->
    <div class="col-lg-7 animate__animated animate__fadeInRight">
        <div class="glass-panel p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold m-0"><i class="bi bi-people me-2"></i>จัดการเจ้าหน้าที่</h4>
                <button class="btn btn-sm btn-primary rounded-pill px-3" data-bs-toggle="modal"
                    data-bs-target="#addStaffModal">
                    <i class="bi bi-plus-lg me-1"></i> เพิ่มใหม่
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="bg-transparent border-0 text-secondary small text-uppercase">ชื่อ-นามสกุล</th>
                            <th class="bg-transparent border-0 text-secondary small text-uppercase">ชื่อผู้ใช้</th>
                            <th class="bg-transparent border-0 text-secondary small text-uppercase">ระดับสิทธิ์</th>
                            <th class="bg-transparent border-0 text-secondary small text-uppercase">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody id="users-table-body">
                        <!-- Loaded via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add Staff -->
<div class="modal fade" id="addStaffModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel border-0">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">เพิ่มเจ้าหน้าที่ใหม่</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="add-staff-form" onsubmit="createUser(event)">
                    <div class="mb-3">
                        <label class="form-label">ชื่อ-นามสกุล</label>
                        <input type="text" class="form-control" name="full_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ชื่อผู้ใช้</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">รหัสผ่าน</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ระดับสิทธิ์</label>
                        <select class="form-select" name="role">
                            <option value="staff">Staff</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">สร้างบัญชี</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        loadSettings();
        loadUsers();

        document.getElementById('settings-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const fd = new FormData(e.target);
            const data = {};
            fd.forEach((value, key) => data[key] = value);
            // Special handle for checkbox
            data.dnd_mode = document.getElementById('dnd_mode').checked ? '1' : '0';

            try {
                const res = await fetch('api/settings.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const json = await res.json();
                if (json.status === 'success') alert('Settings saved!');
            } catch (e) { alert('Error saving settings'); }
        });
    });

    async function loadSettings() {
        const res = await fetch('api/settings.php');
        const json = await res.json();
        if (json.status === 'success') {
            const s = json.settings;
            if (s.clinic_name) document.getElementById('clinic_name').value = s.clinic_name;
            if (s.operating_hours) document.getElementById('operating_hours').value = s.operating_hours;
            if (s.dnd_mode == '1') document.getElementById('dnd_mode').checked = true;
        }
    }

    async function loadUsers() {
        const res = await fetch('api/users.php');
        const json = await res.json();
        const tbody = document.getElementById('users-table-body');
        tbody.innerHTML = '';

        if (json.status === 'success') {
            json.users.forEach(u => {
                const tr = document.createElement('tr');

                // Check if current user is 'dev' to show password change input
                const isDev = '<?php echo $_SESSION['username']; ?>' === 'dev';

                let passwordField = '';
                if (isDev) {
                    passwordField = `
                        <div class="input-group input-group-sm mt-1" style="max-width: 200px;">
                            <input type="password" class="form-control" placeholder="New Password" id="pass-${u.id}">
                            <button class="btn btn-outline-primary" onclick="updateUserPass(${u.id})"><i class="bi bi-save"></i></button>
                        </div>
                    `;
                }

                tr.innerHTML = `
                <td class="bg-transparent">
                    <div class="fw-bold text-contrast">${u.full_name}</div>
                    ${passwordField}
                </td>
                <td class="bg-transparent text-muted">${u.username}</td>
                <td class="bg-transparent"><span class="badge bg-secondary bg-opacity-10 text-secondary text-uppercase">${u.role}</span></td>
                <td class="bg-transparent">
                    ${u.username !== 'admin' && u.id != <?php echo $_SESSION['user_id']; ?> ?
                        `<button class="btn btn-sm btn-link text-danger p-0" onclick="deleteUser(${u.id})"><i class="bi bi-trash"></i></button>` : ''}
                </td>
            `;
                tbody.appendChild(tr);
            });
        }
    }

    async function createUser(e) {
        e.preventDefault();
        const fd = new FormData(e.target);
        const data = { action: 'create' };
        fd.forEach((value, key) => data[key] = value);

        try {
            const res = await fetch('api/users.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const json = await res.json();

            if (json.status === 'success') {
                loadUsers();
                // Safe way to get modal instance
                const modalEl = document.getElementById('addStaffModal');
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.hide();

                e.target.reset();
                alert('Staff added successfully!');
            } else {
                alert(json.error || 'Failed to add user. (Check if username exists)');
            }
        } catch (err) {
            console.error(err);
            alert('Connection or System connection error');
        }
    }

    async function deleteUser(id) {
        if (!confirm('Delete this user?')) return;
        try {
            const res = await fetch('api/users.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'delete', id: id })
            });
            const json = await res.json();
            if (json.status === 'success') loadUsers();
            else alert(json.error);
            if (json.status === 'success') loadUsers();
            else alert(json.error);
        } catch (err) { alert('Error'); }
    }

    async function updateUserPass(id) {
        const input = document.getElementById(`pass-${id}`);
        const newPass = input.value;
        if (!newPass) return alert('กรุณากรอกรหัสผ่านใหม่ที่ต้องการตั้ง (Please enter new password)');

        // Confirm with Dev Password
        const devPass = prompt("กรุณายืนยันรหัสผ่านของคุณ (Confirm your Developer Password):");
        if (devPass === null) return; // Cancelled
        if (!devPass) return alert('จำเป็นต้องยืนยันรหัสผ่าน (Password required)');

        try {
            const res = await fetch('api/users.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'update_password',
                    id: id,
                    new_password: newPass,
                    dev_confirm_password: devPass
                })
            });
            const json = await res.json();
            if (json.status === 'success') {
                alert('เปลี่ยนรหัสผ่านเรียบร้อยแล้ว (Password updated successfully!)');
                input.value = ''; // Clear input
            } else {
                alert(json.error || 'Failed to update password');
            }
        } catch (err) {
            alert('System Error');
        }
    }

    async function resetQueue() {
        if (!confirm('CRITICAL: Are you sure you want to clear ALL queue data for today?')) return;
        try {
            const res = await fetch('api/reset_queue.php', { method: 'POST' });
            const json = await res.json();
            if (json.success) alert('Queue Reset Successful');
            else alert(json.message);
        } catch (e) { alert('Error'); }
    }
</script>

<?php include 'includes/footer.php'; ?>