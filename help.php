<?php
// help.php
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="fw-bold mb-4 gradient-text">ช่วยเหลือ / Help Center</h1>

            <div class="accordion mb-5" id="faqAccordion">
                <div class="accordion-item glass-card border-0 mb-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button bg-transparent fw-bold" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq1">
                            ฉันจะรับบัตรคิวออนไลน์ได้อย่างไร? (How do I get a queue number?)
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show">
                        <div class="accordion-body text-muted">
                            ไปที่หน้าแรกแล้วกดปุ่ม "รับบัตรคิว" เลือกสถานะของคุณ (ผู้มาใหม่/ผู้ป่วยเก่า)
                            ไม่จำเป็นต้องล็อกอินหากเป็นเพียงผู้มาเยี่ยมชม<br>
                            <small class="text-secondary">Simply go to the Home page and click "Get Queue Number".
                                Select whether you are a new visitor or a registered patient. No login required for
                                visitors.</small>
                        </div>
                    </div>
                </div>

                <div class="accordion-item glass-card border-0 mb-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button bg-transparent fw-bold collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faq2">
                            ฉันสามารถยกเลิกคิวได้ไหม? (Can I cancel my queue?)
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse">
                        <div class="accordion-body text-muted">
                            ปัจจุบันคิวจะถูกตัดอัตโนมัติหากเรียกแล้วไม่มาแสดงตัว
                            หากต้องการยกเลิกกรุณาแจ้งเจ้าหน้าที่<br>
                            <small class="text-secondary">Currently, queues expire automatically if skipped. To manually
                                cancel, please inform the front desk.</small>
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="fw-bold mb-3">แจ้งปัญหาและข้อเสนอแนะ / Report Issue & Feedback</h3>
            <p class="text-muted">หากพบปัญหาการใช้งานหรือมีข้อเสนอแนะ แจ้งได้ที่นี่ (If you encounter issues, report
                here)</p>

            <div class="glass-card p-4">
                <form id="report-form" onsubmit="submitReport(event)">
                    <div class="mb-3">
                        <label class="form-label">ชื่อผู้แจ้ง / Your Name</label>
                        <input type="text" class="form-control" name="reporter_name"
                            placeholder="ระบุชื่อของคุณ / John Doe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">หัวข้อปัญหา / Issue Topic</label>
                        <select class="form-select" name="issue_topic">
                            <option value="bug">แจ้งปัญหาการใช้งาน / Report a Bug</option>
                            <option value="queue">ปัญหาเรื่องคิว / Queue Issue</option>
                            <option value="suggestion">ข้อเสนอแนะ / Suggestion</option>
                            <option value="other">อื่นๆ / Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">รายละเอียด / Description</label>
                        <textarea class="form-control" name="issue_desc" rows="3" placeholder="อธิบายปัญหาที่พบ..."
                            required></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning w-100 text-dark"><i class="bi bi-send-fill me-2"></i>
                        ส่งข้อมูล / Submit Report</button>
                </form>
            </div>

            <script>
                async function submitReport(e) {
                    e.preventDefault();
                    const btn = e.target.querySelector('button[type="submit"]');
                    const originalText = btn.innerHTML;
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Sending...';

                    const formData = new FormData(e.target);
                    const data = {};
                    formData.forEach((value, key) => data[key] = value);

                    try {
                        const res = await fetch('api/report_issue.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(data)
                        });
                        const json = await res.json();

                        if (json.status === 'success') {
                            alert('ระบบได้รับข้อมูลของท่านแล้ว ขอบคุณครับ!\n(Thank you! Your feedback has been received.)');
                            e.target.reset();
                        } else {
                            alert('เกิดข้อผิดพลาด: ' + (json.message || 'Unknown error'));
                        }
                    } catch (err) {
                        console.error(err);
                        alert('ไม่สามารถเชื่อมต่อระบบได้ (Connection Error)');
                    } finally {
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    }
                }
            </script>
        </div>

            <div class="mt-5 text-center">
                <p class="text-muted mb-3">ต้องการความช่วยเหลือเร่งด่วน? / Need urgent help?</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="tel:0925595675" class="btn btn-outline-success rounded-pill px-4 hover-scale">
                        <i class="bi bi-telephone-fill me-2"></i> 092-559-5675
                    </a>
                    <a href="mailto:68319080043@tatc.ac.th" class="btn btn-outline-primary rounded-pill px-4 hover-scale">
                        <i class="bi bi-envelope-fill me-2"></i> 68319080043@tatc.ac.th
                    </a>
                </div>
            </div>
    </div>
</div>
</div>

<?php include 'includes/footer.php'; ?>