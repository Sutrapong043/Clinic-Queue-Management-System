<?php
// dashboard_patient.php
require 'includes/auth_check.php';
require 'includes/db.php';
checkRole(['patient']);

$username = $_SESSION['username'];
$full_name = $_SESSION['full_name'];

include 'includes/header.php';
?>

<div class="row">
    <!-- Profile Card -->
    <div class="col-md-4 mb-4">
        <div class="glass-card text-center">
            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center text-white mb-3 shadow" style="width: 80px; height: 80px; font-size: 2rem;">
                <?php echo strtoupper(substr($username, 0, 1)); ?>
            </div>
            <h4 class="fw-bold"><?php echo htmlspecialchars($full_name); ?></h4>
            <p class="text-muted">Registered Patient</p>
            <hr>
            <div class="text-start small text-muted">
                <p><i class="bi bi-envelope me-2"></i> patient@example.com</p>
                <p><i class="bi bi-telephone me-2"></i> +1 234 567 890</p>
                <p><i class="bi bi-geo-alt me-2"></i> New York, USA</p>
            </div>
            <button class="btn btn-sm btn-outline-primary w-100 mt-2">Edit Profile</button>
        </div>
        
        <div class="glass-card mt-3 bg-danger bg-opacity-10 border-danger border-opacity-25">
            <h6 class="fw-bold text-danger"><i class="bi bi-exclamation-circle me-2"></i> Allergies</h6>
            <span class="badge bg-danger">Penicillin</span>
            <span class="badge bg-danger">Peanuts</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-md-8">
        <!-- Active Queue Section -->
        <h4 class="fw-bold mb-3">My Status</h4>
        <div class="glass-card mb-4 bg-primary bg-opacity-10 border-primary border-opacity-25">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold text-primary m-0">P-012</h2>
                    <span class="badge bg-primary">Waiting</span>
                </div>
                <div class="text-end">
                    <small class="text-muted d-block">Estimated Wait</small>
                    <span class="fw-bold fs-5">~10 mins</span>
                </div>
            </div>
            <hr>
            <div class="d-flex gap-2">
                <button class="btn btn-danger btn-sm"><i class="bi bi-x-circle me-1"></i> Cancel Queue</button>
                <button class="btn btn-outline-primary btn-sm"><i class="bi bi-bell me-1"></i> Remind Me</button>
            </div>
        </div>

        <!-- History -->
        <h4 class="fw-bold mb-3">Visit History</h4>
        <div class="glass-card p-0 overflow-hidden">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="border-0">Date</th>
                        <th class="border-0">Doctor</th>
                        <th class="border-0">Purpose</th>
                        <th class="border-0">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Oct 20, 2025</td>
                        <td>Dr. Smith</td>
                        <td>General Checkup</td>
                        <td><span class="badge bg-success">Completed</span></td>
                    </tr>
                    <tr>
                        <td>Sep 15, 2025</td>
                        <td>Dr. Doe</td>
                        <td>Flu Shot</td>
                        <td><span class="badge bg-success">Completed</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
