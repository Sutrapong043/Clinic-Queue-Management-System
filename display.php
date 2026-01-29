<?php
// display.php
include 'includes/db.php';
// No auth check needed for display usually, or maybe basic verify? 
// Ideally public or restricted by IP. For now public.
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queue Display</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/glass.css">
    <style>
        body {
            overflow: hidden;
            font-family: 'Inter', sans-serif;
            cursor: none;
            /* Light, very subtle background to avoid strong gradients behind header */
            background: linear-gradient(180deg, #fbfdff 0%, #ffffff 100%);
        }

        .queue-big {
            font-weight: 900;
            line-height: 1;
            /* Responsive large number for display screens */
            font-size: clamp(6rem, 12vw, 14rem);
        }

        .queue-label {
            font-size: 1.6rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            opacity: 0.9;
        }

        .side-queue-item {
            font-weight: 700;
            font-size: clamp(2rem, 4vw, 4rem);
        }

        .blink {
            animation: blinker 1s linear infinite;
        }

        @keyframes blinker {
            50% {
                opacity: 0;
            }
        }

        /* High-contrast & depth overrides for display screen */
        .queue-big {
            /* Fallback color for environments without gradient support */
            color: #ffffff;
            text-shadow: 0 10px 30px rgba(0, 0, 0, 0.7);
        }

        /* Keep gradient when available but ensure visibility */
        .queue-big.text-gradient {
            background: linear-gradient(45deg, #ffffff 0%, #a0b1ff 60%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Main counter legibility */
        #main-counter {
            color: rgba(255, 255, 255, 0.95) !important;
            text-shadow: 0 3px 10px rgba(0, 0, 0, 0.6);
        }

        /* Sidebar items: stronger white + subtle shadow for separation */
        .side-queue-item {
            color: rgba(255, 255, 255, 0.95) !important;
            text-shadow: 0 3px 10px rgba(0, 0, 0, 0.6);
        }

        /* Make dim fallback text still readable */
        #next-list .text-white-50,
        .text-white-50 {
            color: rgba(255, 255, 255, 0.7) !important;
        }

        /* Heading / labels contrast */
        .queue-label,
        header h1,
        h3.fw-bold.mb-4 {
            color: rgba(255, 255, 255, 0.95) !important;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.5);
        }

        /* Ensure glass panel background on display remains darker for readability */
        .glass-panel {
            background: rgba(0, 0, 0, 0.45) !important;
            border: 1px solid rgba(255, 255, 255, 0.06) !important;
        }

        /* Light-tone overrides for elderly-friendly display */
        .queue-big {
            color: #0b1220;
            /* very dark for readability */
            text-shadow: 0 6px 18px rgba(0, 0, 0, 0.04);
        }

        /* Use solid dark text for main number to maximize legibility */
        .queue-big.text-gradient {
            background: none;
            -webkit-background-clip: unset;
            -webkit-text-fill-color: unset;
            color: #0b1220;
        }

        /* Main counter legibility */
        #main-counter {
            color: rgba(11, 18, 32, 0.95) !important;
            text-shadow: none;
            font-size: 2.25rem;
        }

        /* Sidebar items: dark text with soft shadow for separation */
        .side-queue-item {
            color: rgba(11, 18, 32, 0.95) !important;
            text-shadow: 0 2px 6px rgba(255, 255, 255, 0.6);
        }

        /* Make previously dim fallback text visible in light mode */
        #next-list .text-white-50,
        .text-white-50 {
            color: rgba(11, 18, 32, 0.6) !important;
        }

        /* Heading / labels contrast for light background */
        .queue-label,
        header h1,
        h3.fw-bold.mb-4 {
            color: rgba(11, 18, 32, 0.95) !important;
        }

        /* Glass panel lighter for visibility on white background */
        .glass-panel {
            background: rgba(255, 255, 255, 0.94) !important;
            border: 1px solid rgba(11, 18, 32, 0.06) !important;
            box-shadow: 0 8px 30px rgba(16, 24, 40, 0.04);
        }
    </style>
    <style>
        /* Theme wrappers to switch display styles cleanly */
        /* Dark theme overrides */
        .theme-dark .container-fluid {
            background: linear-gradient(180deg, #0b0f14 0%, #0a0b0f 100%);
            color: #ffffff;
        }

        .theme-dark .glass-panel {
            background: rgba(0, 0, 0, 0.65) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: none;
        }

        /* Make the panel header (Next queue) clearly readable */
        .theme-dark .glass-panel h3.fw-bold {
            color: rgba(255, 255, 255, 0.95) !important;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.6);
        }

        /* Ensure the dividing border under the header is visible */
        .theme-dark .glass-panel h3.fw-bold+* {
            border-color: rgba(255, 255, 255, 0.06) !important;
        }

        /* Next-list items: bright and bold */
        .theme-dark #next-list .side-queue-item,
        .theme-dark .side-queue-item.text-dark {
            color: #ffffff !important;
            text-shadow: 0 6px 20px rgba(0, 0, 0, 0.7);
            font-weight: 800;
        }

        /* If there's a placeholder 'No patients waiting' make it readable */
        .theme-dark #next-list .text-secondary {
            color: rgba(255, 255, 255, 0.6) !important;
        }

        /* Ensure primary large queue number is very visible */
        .theme-dark .queue-big {
            color: #ffffff;
            text-shadow: 0 8px 30px rgba(0, 0, 0, 0.7);
        }

        /* Explicitly override utility classes that may contain dark text */
        .theme-dark .text-dark,
        .theme-dark .text-muted,
        .theme-dark .text-body {
            color: rgba(255, 255, 255, 0.95) !important;
        }

        .theme-dark #main-counter,
        .theme-dark .queue-label,
        .theme-dark .side-queue-item,
        .theme-dark header h1,
        .theme-dark #clock {
            color: rgba(255, 255, 255, 0.97) !important;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.6);
            opacity: 1 !important;
            font-weight: 700 !important;
        }

        .theme-dark .side-queue-item {
            font-weight: 700;
        }

        .theme-dark #next-list .text-secondary,
        .theme-dark .text-secondary {
            color: rgba(255, 255, 255, 0.7) !important;
        }

        .theme-dark #display-instruction {
            color: rgba(255, 255, 255, 0.98) !important;
            font-weight: 600 !important;
            opacity: 1 !important;
        }

        /* Strong override for any inline color rules that may still exist on elements */
        .theme-dark [style]#display-instruction {
            color: rgba(255, 255, 255, 0.98) !important;
        }

        /* Ensure main counter text doesn't inherit a muted color from utility classes */
        .theme-dark #main-queue,
        .theme-dark #main-counter {
            color: rgba(255, 255, 255, 0.98) !important;
            text-shadow: 0 6px 20px rgba(0, 0, 0, 0.7) !important;
        }

        /* Make small labels and badges readable */
        .theme-dark .badge,
        .theme-dark .small,
        .theme-dark .h4,
        .theme-dark .h3 {
            color: rgba(255, 255, 255, 0.9) !important;
        }

        /* Make toggle button visible */
        .theme-dark #theme-toggle {
            color: #0b0f14;
            background: #f8f9fa60;
            border-color: rgba(255, 255, 255, 0.08);
        }

        /* Light theme overrides */
        .theme-light .container-fluid {
            background: linear-gradient(180deg, #fbfdff 0%, #ffffff 100%);
            color: #0b1220;
        }

        .theme-light .glass-panel {
            background: rgba(255, 255, 255, 0.94) !important;
            border: 1px solid rgba(11, 18, 32, 0.06) !important;
            box-shadow: 0 8px 30px rgba(16, 24, 40, 0.04);
        }

        .theme-light .queue-big {
            color: #0b1220;
            text-shadow: 0 6px 18px rgba(0, 0, 0, 0.04);
        }

        .theme-light #main-counter,
        .theme-light .queue-label,
        .theme-light .side-queue-item {
            color: rgba(11, 18, 32, 0.95) !important;
        }

        .theme-light #next-list .text-secondary,
        .theme-light .text-secondary {
            color: rgba(11, 18, 32, 0.6) !important;
        }

        .theme-light #display-instruction {
            color: rgba(11, 18, 32, 0.9);
        }
    </style>
</head>

<body class="bg-light text-dark" id="display-body">

    <div class="container-fluid vh-100 d-flex flex-column p-4">
        <!-- Header -->
        <header class="d-flex justify-content-between align-items-center mb-4 px-4">
            <h1 class="m-0 fw-bold"><i class="bi bi-hospital me-3"></i>Clinic Queue System</h1>
            <div class="d-flex align-items-center">
                <button id="sound-toggle" class="btn btn-sm btn-outline-secondary me-2" aria-label="Toggle sound">
                    <i class="bi bi-volume-mute-fill"></i> เปิดเสียง
                </button>
                <button id="theme-toggle" class="btn btn-sm btn-outline-secondary me-3"
                    aria-label="Toggle theme">โหมดมืด</button>
                <h2 class="m-0" id="clock">00:00</h2>
            </div>
        </header>

        <div class="row flex-grow-1 g-4">
            <!-- Main: Now Serving -->
            <div class="col-8">
                <div
                    class="glass-panel h-100 d-flex flex-column align-items-center justify-content-center text-center bg-white bg-opacity-10">
                    <div class="queue-label mb-4 text-warning">กำลังให้บริการ</div>

                    <div id="main-display-container">
                        <div class="queue-big text-gradient" id="main-queue">---</div>
                        <div class="h2 mt-4 text-dark opacity-75" id="main-counter">กรุณารอสักครู่</div>
                        <div id="display-instruction" class="mt-3" style="font-size:1.6rem;color: rgba(11,18,32,0.9);">
                            &nbsp;</div>
                    </div>

                    <div class="mt-5 d-flex gap-4 d-none" id="serving-list">
                        <!-- If multiple, show here -->
                    </div>
                </div>
            </div>

            <!-- Sidebar: Next / Waiting -->
            <div class="col-4">
                <div class="glass-panel h-100 p-4 bg-secondary bg-opacity-25 d-flex flex-column">
                    <h3 class="fw-bold mb-4 border-bottom pb-3">คิวถัดไป</h3>

                    <div class="flex-grow-1" id="next-list">
                        <div class="side-queue-item mb-3 text-secondary">---</div>
                        <div class="side-queue-item mb-3 text-secondary">---</div>
                        <div class="side-queue-item mb-3 text-secondary">---</div>
                    </div>

                    <div class="mt-auto pt-4 border-top">
                        <div class="d-flex justify-content-between h4">
                            <span>คิวรอ:</span>
                            <span class="fw-bold" id="waiting-count">--</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Clock
        setInterval(() => {
            const now = new Date();
            document.getElementById('clock').innerText = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        }, 1000);

        // TTS Logic
        let soundEnabled = false;
        const soundToggle = document.getElementById('sound-toggle');

        if (soundToggle) {
            soundToggle.addEventListener('click', () => {
                soundEnabled = !soundEnabled;
                if (soundEnabled) {
                    soundToggle.innerHTML = '<i class="bi bi-volume-up-fill"></i> ปิดเสียง';
                    soundToggle.classList.remove('btn-outline-secondary');
                    soundToggle.classList.add('btn-success');
                    speakText('ทดสอบระบบเสียง');
                } else {
                    soundToggle.innerHTML = '<i class="bi bi-volume-mute-fill"></i> เปิดเสียง';
                    soundToggle.classList.remove('btn-success');
                    soundToggle.classList.add('btn-outline-secondary');
                    window.speechSynthesis.cancel();
                }
            });
        }

        function speakText(text) {
            if (!soundEnabled || !text) return;

            // Cancel previous speech to prevent overlap backlog
            window.speechSynthesis.cancel();

            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = 'th-TH'; // Force Thai
            utterance.rate = 1.0;     // Normal speed

            // Find Thai voice if available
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

        // Poll Data
        let lastQueueNumber = '';
        let lastUpdateStr = '';

        async function updateDisplay() {
            try {
                const res = await fetch('api/queue.php?action=status&_=' + Date.now(), { cache: 'no-store' });
                const data = await res.json();

                if (data.status === 'success') {
                    // Update Main
                    if (data.serving_list && data.serving_list.length > 0) {
                        const current = data.serving_list[0]; // Top one
                        const currentUpdateStr = current.updated_at || '';

                        // Check if changed OR timestamp updated (Recall)
                        // Note: api/queue.php needs to return 'updated_at' column for this to work perfectly.
                        // If not returned, we might rely on a 'recalled' flag if we added one, but updated_at is standard.
                        // Assumption: 'serving_list' item contains 'updated_at'.

                        const isNew = current.queue_number !== lastQueueNumber;
                        // Determine if it's a recall: same number but newer timestamp
                        const isRecall = !isNew && (currentUpdateStr !== lastUpdateStr);

                        if (isNew || isRecall) {
                            const mainEl = document.getElementById('main-queue');

                            // Visual Cue
                            mainEl.classList.remove('blink');
                            void mainEl.offsetWidth; // trigger reflow
                            mainEl.classList.add('blink');
                            setTimeout(() => mainEl.classList.remove('blink'), 5000);

                            // Construct Announcement Text
                            const qNum = current.queue_number;
                            const prefix = (qNum || '').charAt(0).toUpperCase();
                            let serviceText = "ที่ช่องบริการค่ะ";

                            if (prefix === 'P') {
                                serviceText = "ที่ช่องบริการผู้ป่วยเก่าค่ะ";
                            } else if (prefix === 'V') {
                                serviceText = "ที่ช่องบริการผู้ป่วยใหม่ค่ะ";
                            }

                            const speakPhrase = `ขอเชิญหมายเลข ${qNum} ${serviceText}`;
                            speakText(speakPhrase);
                        }

                        lastQueueNumber = current.queue_number;
                        lastUpdateStr = currentUpdateStr;

                        document.getElementById('main-queue').innerText = current.queue_number;
                        document.getElementById('main-counter').innerText = current.staff_name ? 'ช่องบริการ ' + current.staff_name : 'ช่องบริการ 1';

                        const instEl = document.getElementById('display-instruction');
                        const prefix = (current.queue_number || '').charAt(0).toUpperCase();
                        if (prefix === 'P') instEl.innerText = 'เชิญที่ช่องผู้ป่วยเก่าค่ะ/ครับ';
                        else if (prefix === 'V') instEl.innerText = 'เชิญที่ช่องผู้ป่วยใหม่ค่ะ/ครับ';
                        else instEl.innerText = '';

                    } else {
                        document.getElementById('main-queue').innerText = '---';
                        document.getElementById('main-counter').innerText = 'กรุณารอสักครู่';
                        document.getElementById('display-instruction').innerText = '';
                        lastQueueNumber = '';
                        lastUpdateStr = '';
                    }

                    // Update Next List
                    let nextHTML = '';
                    if (data.next_queue && data.next_queue !== '---') {
                        nextHTML += `<div class="side-queue-item text-dark">${data.next_queue}</div>`;
                    }
                    document.getElementById('next-list').innerHTML = nextHTML || '<div class="text-secondary">No patients waiting</div>';

                    document.getElementById('waiting-count').innerText = data.waiting_count;
                }
            } catch (e) { console.error(e); }
        }

        setInterval(updateDisplay, 3000); // Fast poll for display
        updateDisplay();

        // Theme toggle handling
        (function () {
            const toggle = document.getElementById('theme-toggle');
            const storageKey = 'display_theme';

            function applyTheme(theme) {
                document.documentElement.classList.remove('theme-dark', 'theme-light');
                document.documentElement.classList.add(theme === 'light' ? 'theme-light' : 'theme-dark');
                if (toggle) toggle.innerText = theme === 'light' ? 'โหมดสว่าง' : 'โหมดมืด';
            }

            // Load saved theme or default to dark
            const saved = localStorage.getItem(storageKey) || 'dark';
            applyTheme(saved);

            if (toggle) {
                toggle.addEventListener('click', () => {
                    const current = localStorage.getItem(storageKey) || 'dark';
                    const next = current === 'dark' ? 'light' : 'dark';
                    localStorage.setItem(storageKey, next);
                    applyTheme(next);
                });
            }
        })();
    </script>
</body>

</html>