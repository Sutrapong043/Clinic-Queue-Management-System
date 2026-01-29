<?php
// login.php
require 'includes/db.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];

        // Redirect based on role
        if ($user['role'] === 'admin' || $user['role'] === 'staff') {
            // Both roles land on the Queue Dashboard
            header("Location: dashboard_staff.php");
        } else {
            // Fallback
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
include 'includes/header.php';
?>

<div class="row min-vh-75 align-items-center justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="glass-panel p-4 p-md-5 animate__animated animate__fadeInUp">
            <div class="text-center mb-5">
                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                    style="width: 80px; height: 80px;">
                    <i class="bi bi-person-lock fs-1 text-primary"></i>
                </div>
                <h3 class="fw-bold">Clinic Queue System</h3>
                <p class="text-muted small">เข้าสู่ระบบสำหรับเจ้าหน้าที่และผู้ดูแลระบบ</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger text-center mb-4">
                    <i class="bi bi-exclamation-circle me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-4">
                    <label class="form-label small text-uppercase text-secondary">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control bg-light border-0 py-2" required>
                    </div>
                </div>

                <div class="mb-5">
                    <label class="form-label small text-uppercase text-secondary">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-key"></i></span>
                        <input type="password" name="password" class="form-control bg-light border-0 py-2" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill shadow-sm hover-scale">
                    Sign In <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="index.php" class="small text-muted text-decoration-none">Back to Home</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>