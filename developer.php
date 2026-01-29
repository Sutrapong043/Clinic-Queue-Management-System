<?php
// developer.php
require 'includes/db.php'; // Required for $pdo
require 'includes/auth_check.php';
include 'includes/header.php';

// System Status Checks
$dbStatus = 'Online';
$dbColor = 'success';
try {
    $pdo->query("SELECT 1");
} catch (Exception $e) {
    $dbStatus = 'Offline: ' . $e->getMessage();
    $dbColor = 'danger';
}

$serverTime = date('Y-m-d H:i:s');
$phpVersion = phpversion();
$serverSoftware = $_SERVER['SERVER_SOFTWARE'];
?>

<div class="container py-5">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4 animate__animated animate__fadeInDown">
        <div>
            <h1 class="fw-bold gradient-text mb-0">ผู้จัดทำ (Developer)</h1>
            <p class="text-contrast opacity-75">คณะผู้จัดทำโครงงานและสถานะระบบ</p>
        </div>
        <div class="badge bg-primary fs-6 rounded-pill px-3 py-2 shadow-sm">
            <i class="bi bi-code-slash me-2"></i> Version 1.0.0
        </div>
    </div>

    <div class="row g-4">
        <!-- Project Team Card -->
        <div class="col-lg-8">
            <div class="glass-card h-100 p-4 animate__animated animate__fadeInLeft">
                <h3 class="fw-bold mb-4 border-bottom border-secondary border-opacity-25 pb-3">
                    <i class="bi bi-people-fill text-primary me-2"></i> คณะผู้จัดทำ
                </h3>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div
                            class="p-3 rounded-3 bg-primary bg-opacity-10 border border-primary border-opacity-25 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 50px; height: 50px;">
                                    <span class="fs-4 fw-bold">ส</span>
                                </div>
                                <div class="ms-3">
                                    <h5 class="fw-bold mb-0">นายสุทราพงศ์ เศษรักษา</h5>
                                    <small class="text-muted">66309010034</small>
                                </div>
                            </div>
                            <p class="small text-contrast opacity-75 mb-0">
                                <span class="badge bg-primary">Full Stack Developer</span><br>
                                ออกแบบระบบฐานข้อมูล, พัฒนา API, และเชื่อมต่อระบบ Backend-Frontend
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div
                            class="p-3 rounded-3 bg-success bg-opacity-10 border border-success border-opacity-25 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 50px; height: 50px;">
                                    <span class="fs-4 fw-bold">บ</span>
                                </div>
                                <div class="ms-3">
                                    <h5 class="fw-bold mb-0">นายบัณทัต ประสพสุข</h5>
                                    <small class="text-muted">66309010015</small>
                                </div>
                            </div>
                            <p class="small text-contrast opacity-75 mb-0">
                                <span class="badge bg-success">Frontend & UX/UI</span><br>
                                ออกแบบหน้าจอการใช้งาน, ทดสอบระบบ, และจัดทำคู่มือการใช้งาน
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5 class="fw-bold mb-3">Project Proposal</h5>
                    <div class="bg-light rounded-3 p-3 border border-secondary border-opacity-10">
                        <p class="mb-2"><strong>ชื่อโครงการ:</strong> ระบบจัดการคิวออนไลน์สำหรับคลินิก (Clinic Queue
                            Management System)</p>
                        <p class="mb-0 text-muted small">
                            พัฒนาระบบนี้ขึ้นเพื่อแก้ไขปัญหาความแออัดในพื้นที่รอรับบริการ
                            และอำนวยความสะดวกให้ผู้ป่วยสามารถจองคิวและติดตามสถานะผ่านมือถือได้แบบ Real-time
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Status Card -->
        <div class="col-lg-4">
            <div class="glass-card h-100 p-4 animate__animated animate__fadeInRight">
                <h3 class="fw-bold mb-4 border-bottom border-secondary border-opacity-25 pb-3">
                    <i class="bi bi-cpu-fill text-warning me-2"></i> System Status
                </h3>

                <ul class="list-group list-group-flush bg-transparent">
                    <li
                        class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0 py-3 border-secondary border-opacity-10">
                        <span><i class="bi bi-database me-2"></i> Database</span>
                        <span class="badge bg-<?php echo $dbColor; ?> rounded-pill">
                            <?php echo $dbStatus; ?>
                        </span>
                    </li>
                    <li
                        class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0 py-3 border-secondary border-opacity-10">
                        <span><i class="bi bi-hdd-network me-2"></i> Server Host</span>
                        <span class="text-end font-monospace small">
                            <?php echo $_SERVER['SERVER_NAME']; ?>
                        </span>
                    </li>
                    <li
                        class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0 py-3 border-secondary border-opacity-10">
                        <span><i class="bi bi-code-square me-2"></i> PHP Version</span>
                        <span class="badge bg-info text-dark rounded-pill">
                            <?php echo $phpVersion; ?>
                        </span>
                    </li>
                    <li
                        class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0 py-3 border-secondary border-opacity-10">
                        <span><i class="bi bi-clock me-2"></i> Server Time</span>
                        <span class="text-end font-monospace small">
                            <?php echo $serverTime; ?>
                        </span>
                    </li>
                </ul>

                <div class="mt-4 pt-3 border-top border-secondary border-opacity-25 text-center">
                    <small class="text-muted d-block mb-2">Technical Support</small>
                    <button class="btn btn-outline-secondary w-100 btn-sm mb-2"
                        onclick="copyToClipboard('68319080024@tatc.ac.th', this)">
                        <i class="bi bi-envelope me-2"></i> 68319080024@tatc.ac.th (บัณฑัต)
                    </button>
                    <button class="btn btn-outline-secondary w-100 btn-sm"
                        onclick="copyToClipboard('68319080043@tatc.ac.th', this)">
                        <i class="bi bi-envelope me-2"></i> 68319080043@tatc.ac.th (สุทราพงศ์)
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function copyToClipboard(text, btn) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(() => {
                showCopiedFeedback(btn);
            }).catch(err => {
                console.error('Failed to copy: ', err);
                fallbackCopy(text, btn);
            });
        } else {
            fallbackCopy(text, btn);
        }
    }

    function fallbackCopy(text, btn) {
        let textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.position = "fixed";
        textArea.style.left = "-9999px";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        try {
            document.execCommand('copy');
            showCopiedFeedback(btn);
        } catch (err) {
            console.error('Fallback copy failed', err);
            alert('ไม่สามารถคัดลอกได้ กรุณาคัดลอกด้วยตนเอง');
        }
        document.body.removeChild(textArea);
    }

    function showCopiedFeedback(btn) {
        const originalContent = btn.innerHTML;
        btn.classList.replace('btn-outline-secondary', 'btn-success');
        btn.innerHTML = '<i class="bi bi-check-lg me-2"></i> คัดลอกแล้ว!';

        setTimeout(() => {
            btn.innerHTML = originalContent;
            btn.classList.replace('btn-success', 'btn-outline-secondary');
        }, 2000);
    }
</script>

<?php include 'includes/footer.php'; ?>