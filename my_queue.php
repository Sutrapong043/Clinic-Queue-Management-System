<?php
// my_queue.php
require 'includes/auth_check.php';
$pageTitle = "My Queue";
include 'includes/header.php';
?>

<div class="container py-4 py-lg-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="glass-panel p-4 p-md-5 text-center animate__animated animate__fadeInUp">
                <!-- No Queue State -->
                <div id="no-queue-state" class="d-none">
                    <div class="mb-4">
                        <div class="bg-secondary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center"
                            style="width: 100px; height: 100px;">
                            <i class="bi bi-ticket-perforated text-secondary opacity-50" style="font-size: 3rem;"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-3">คุณยังไม่มีคิว</h3>
                    <p class="text-muted mb-4">จองคิวออนไลน์เพื่อเข้ารับการรักษาได้ทันที</p>
                    <a href="index.php" class="btn btn-primary px-5 py-3 rounded-pill shadow-sm hover-scale">
                        <i class="bi bi-plus-lg me-2"></i> จองคิวใหม่
                    </a>
                </div>

                <!-- Active Queue State -->
                <div id="active-queue-state" class="d-none">
                    <div class="mb-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center"
                            style="width: 120px; height: 120px;">
                            <i class="bi bi-ticket-detailed-fill text-success" style="font-size: 3.5rem;"></i>
                        </div>
                    </div>
                    <h5 class="text-muted text-uppercase letter-spacing-2 mb-2">หมายเลขคิวของคุณ</h5>
                    <h1 class="display-3 display-lg-1 fw-bold text-gradient mb-0" id="my-q-number">---</h1>

                    <div class="my-4 p-4 rounded-4 bg-light bg-opacity-50 border border-secondary border-opacity-10">
                        <div class="row g-3">
                            <div class="col-6 border-end border-secondary border-opacity-10">
                                <small class="text-muted d-block mb-1">สถานะ</small>
                                <strong class="text-primary fs-5" id="my-q-status">Checking...</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block mb-1">รออีกประมาณ</small>
                                <strong class="text-dark fs-5" id="my-q-wait">-- นาที</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Connection Status Indicator -->
                    <div id="connection-status" class="alert alert-warning border-0 py-2 mb-3 d-none">
                        <small><i class="bi bi-wifi-off me-2"></i> ขาดการเชื่อมต่อ
                            กำลังพยายามเชื่อมต่อใหม่...</small>
                    </div>

                    <!-- Dynamic Instruction -->
                    <div id="q-instruction" class="alert border-0 mb-4 fade show" role="alert">
                        <i class="bi bi-geo-alt-fill me-2"></i> <span id="q-instruction-text">Retrieving
                            instructions...</span>
                    </div>


                    <div class="alert alert-info border-0 bg-info bg-opacity-10 text-info mb-4">
                        <i class="bi bi-info-circle me-2"></i> กรุณาเฝ้าดูสถานะและรอเรียก
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-12">
                            <button class="btn btn-warning w-100 py-3 rounded-pill shadow-sm mb-2"
                                onclick="requestWebNotification()" id="btn-web-notify">
                                <i class="bi bi-bell-fill me-2"></i> เปิดแจ้งเตือนผ่านเบราว์เซอร์
                            </button>
                            <button class="btn btn-outline-info w-100 py-3 rounded-pill shadow-sm"
                                onclick="toggleSound()" id="btn-sound-notify">
                                <i class="bi bi-volume-mute-fill me-2"></i> เปิดเสียงเรียกคิว
                            </button>
                        </div>
                    </div>

                    <button class="btn btn-outline-danger w-100 py-3 rounded-pill" onclick="cancelMyQueue()">
                        <i class="bi bi-x-circle me-2"></i> ยกเลิกคิว
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const myQueueKey = 'clinic_my_queue';
    let lastStatus = '';

    document.addEventListener('DOMContentLoaded', () => {
        checkStatus();
        setInterval(checkStatus, 5000);

        // Check if permission is already granted
        if (Notification.permission === "granted") {
            document.getElementById('btn-web-notify').innerHTML = '<i class="bi bi-check-circle-fill me-2"></i> เปิดแจ้งเตือนแล้ว';
            document.getElementById('btn-web-notify').classList.replace('btn-warning', 'btn-success');
            document.getElementById('btn-web-notify').disabled = true;
        }
    });

    function requestWebNotification() {
        if (!("Notification" in window)) {
            alert("This browser does not support desktop notification");
        } else if (Notification.permission === "granted") {
            // Already granted - Test it
            new Notification("ทดสอบการแจ้งเตือน", {
                body: "ระบบแจ้งเตือนของคุณพร้อมใช้งานแล้ว ✅",
                icon: "assets/img/icon_queue.png"
            });
        } else if (Notification.permission !== "denied") {
            Notification.requestPermission().then(function (permission) {
                if (permission === "granted") {
                    new Notification("ระบบคิวคลินิก", {
                        body: "เปิดการแจ้งเตือนเรียบร้อยแล้วค่ะ!",
                        icon: "assets/img/icon_queue.png"
                    });
                    location.reload();
                }
            });
        }
    }

    // TTS & Audio Logic
    let soundEnabled = false;
    let audioCtx;

    function initAudio() {
        if (!audioCtx) {
            audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        }
        if (audioCtx.state === 'suspended') {
            audioCtx.resume();
        }
    }

    function playTone() {
        if (!soundEnabled || !audioCtx) return;

        // Simple "Ding-Dong" sound using oscillators
        const now = audioCtx.currentTime;

        // Oscillator 1 (Ding)
        const osc1 = audioCtx.createOscillator();
        const gain1 = audioCtx.createGain();
        osc1.type = 'sine';
        osc1.frequency.setValueAtTime(660, now);
        osc1.frequency.exponentialRampToValueAtTime(1, now + 0.5);
        gain1.gain.setValueAtTime(0.3, now);
        gain1.gain.exponentialRampToValueAtTime(0.01, now + 0.5);
        osc1.connect(gain1);
        gain1.connect(audioCtx.destination);
        osc1.start(now);
        osc1.stop(now + 0.5);

        // Oscillator 2 (Dong)
        const osc2 = audioCtx.createOscillator();
        const gain2 = audioCtx.createGain();
        osc2.type = 'sine';
        osc2.frequency.setValueAtTime(550, now + 0.4);
        osc2.frequency.exponentialRampToValueAtTime(1, now + 1.2);
        gain2.gain.setValueAtTime(0.3, now + 0.4);
        gain2.gain.exponentialRampToValueAtTime(0.01, now + 1.2);
        osc2.connect(gain2);
        gain2.connect(audioCtx.destination);
        osc2.start(now + 0.4);
        osc2.stop(now + 1.2);
    }

    function toggleSound() {
        soundEnabled = !soundEnabled;
        const btn = document.getElementById('btn-sound-notify');

        if (soundEnabled) {
            initAudio(); // Unlock AudioContext on user gesture

            btn.innerHTML = '<i class="bi bi-volume-up-fill me-2"></i> เปิดเสียงแล้ว';
            btn.classList.replace('btn-outline-info', 'btn-info');
            btn.classList.add('text-white');

            // Play test sound
            playTone();
            setTimeout(() => speakText('เปิดเสียงเรียกคิวแล้วครับ'), 1000);
        } else {
            btn.innerHTML = '<i class="bi bi-volume-mute-fill me-2"></i> เปิดเสียงเรียกคิว';
            btn.classList.replace('btn-info', 'btn-outline-info');
            btn.classList.remove('text-white');
            window.speechSynthesis.cancel();
        }
    }

    function speakText(text) {
        if (!soundEnabled || !text) return;

        // Ensure AudioContext is active (helpful for some browsers)
        if (audioCtx && audioCtx.state === 'suspended') audioCtx.resume();

        // Reset speech
        window.speechSynthesis.cancel();
        window.speechSynthesis.resume();

        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = 'th-TH';
        utterance.rate = 1.0;

        const voices = window.speechSynthesis.getVoices();
        // Priority list for female voices
        const preferredVoices = ['Google th-TH', 'Premwadee', 'Kanya', 'Narisa'];

        let thaiVoice = voices.find(v => preferredVoices.some(name => v.name.includes(name)) && v.lang.includes('th'));

        if (!thaiVoice) {
            // Try to find any voice with 'Female' in the name
            thaiVoice = voices.find(v => v.lang.includes('th') && v.name.includes('Female'));
        }

        if (!thaiVoice) {
            // Fallback to any Thai voice
            thaiVoice = voices.find(v => v.lang.includes('th'));
        }

        if (thaiVoice) utterance.voice = thaiVoice;

        window.speechSynthesis.speak(utterance);
    }

    async function checkStatus() {
        // Read from LocalStorage First
        const savedData = JSON.parse(localStorage.getItem(myQueueKey));

        if (!savedData || !savedData.queue_number) {
            showState('no-queue');
            return;
        }

        // Determine Instruction based on Prefix
        const qNum = savedData.queue_number;
        const prefix = qNum.charAt(0).toUpperCase();
        const instructionEl = document.getElementById('q-instruction');
        const textEl = document.getElementById('q-instruction-text');

        if (prefix === 'P') {
            instructionEl.className = 'alert border-0 mb-4 bg-primary bg-opacity-10 text-primary';
            textEl.innerText = "เชิญรอที่เค้าเตอร์ผู้ป่วยในค่ะ/ครับ";
        } else if (prefix === 'V') {
            instructionEl.className = 'alert border-0 mb-4 bg-success bg-opacity-10 text-success';
            textEl.innerText = "เชิญที่เค้าเตอร์ผู้ป่วยนอกค่ะ/ครับ";
        } else {
            instructionEl.className = 'alert border-0 mb-4 bg-secondary bg-opacity-10 text-secondary';
            textEl.innerText = "กรุณาติดต่อเจ้าหน้าที่";
        }

        // Fetch Update from Server
        try {
            const res = await fetch('api/queue.php?action=status&q=' + savedData.queue_number);
            const data = await res.json();

            if (data.status === 'success') {
                // Fix: Check if my_info is actually present. 
                // If status is success but my_info is null, it means the queue was deleted/reset.
                if (!data.my_info) {
                    console.warn("Queue not found on server. Clearing local state.");
                    localStorage.removeItem(myQueueKey);
                    showState('no-queue');
                    alert("คิวของคุณถูกยกเลิกหรือสิ้นสุดวันแล้ว");
                    return;
                }

                showState('active-queue');
                document.getElementById('my-q-number').innerText = savedData.queue_number;

                if (data.my_info) {
                    const info = data.my_info;
                    const statusMap = {
                        'waiting': 'รอเรียก',
                        'serving': 'กำลังรักษา',
                        'completed': 'เสร็จสิ้น',
                        'skipped': 'ถูกข้าม',
                        'cancelled': 'ยกเลิก'
                    };
                    document.getElementById('my-q-status').innerText = statusMap[info.status] || info.status;

                    // NOTIFICATION LOGIC
                    if (info.status === 'serving' && lastStatus !== 'serving') {
                        // Trigger Notification
                        sendBrowserNotify("ถึงคิวของคุณแล้ว!", `หมายเลข ${savedData.queue_number} กรุณามาที่ช่องบริการค่ะ`);

                        // Trigger TTS
                        if (soundEnabled) {
                            playTone(); // Play Ding-Dong
                            
                            const prefix = (savedData.queue_number || '').charAt(0).toUpperCase();
                            let serviceText = "ที่ช่องบริการค่ะ";
                            if (prefix === 'P') serviceText = "ที่ช่องบริการผู้ป่วยเก่าค่ะ";
                            else if (prefix === 'V') serviceText = "ที่ช่องบริการผู้ป่วยใหม่ค่ะ";

                            // Delay speech slightly to let Ding-Dong finish
                            setTimeout(() => {
                                speakText(`ถึงคิวของท่านแล้วค่ะ ขอเชิญหมายเลข ${savedData.queue_number} ${serviceText}`);
                            }, 1500);
                        }

                        document.getElementById('my-q-status').className = 'text-success fs-5 animate__animated animate__flash infinite';
                        document.getElementById('my-q-wait').innerText = 'ถึงคิวคุณแล้ว!';
                    } else if (info.status === 'waiting') {
                        document.getElementById('my-q-wait').innerText = data.avg_wait + ' นาที';

                        // Optional: Notify if waiting count is low (e.g. 1 left)
                        // Would need queue position data from API to be precise
                    }

                    lastStatus = info.status; // Update state tracking
                }

                // Hide warning if success
                document.getElementById('connection-status').classList.add('d-none');
            }
        } catch (e) {
            console.error('Connection Error');
            // Show warning
            document.getElementById('connection-status').classList.remove('d-none');
        }
    }

    function sendBrowserNotify(title, body) {
        if (Notification.permission === "granted") {
            new Notification(title, {
                body: body,
                vibrate: [200, 100, 200]
                // icon removed to avoid 404
            });
        }
    }

    function showState(state) {
        if (state === 'no-queue') {
            document.getElementById('no-queue-state').classList.remove('d-none');
            document.getElementById('active-queue-state').classList.add('d-none');
        } else {
            document.getElementById('no-queue-state').classList.add('d-none');
            document.getElementById('active-queue-state').classList.remove('d-none');
        }
    }

    async function cancelMyQueue() {
        if (!confirm('ยืนยันยกเลิกคิวของคุณ?')) return;

        const savedData = JSON.parse(localStorage.getItem(myQueueKey));
        if (savedData && savedData.queue_number) {
            try {
                // Call API to cancel in DB
                await fetch('api/queue.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'cancel',
                        queue_number: savedData.queue_number
                    })
                });
            } catch (e) {
                console.error("Cancel API Error", e);
            }
        }

        // Clear local storage regardless of API result
        localStorage.removeItem(myQueueKey);
        window.location.reload();
    }
</script>

<?php include 'includes/footer.php'; ?>