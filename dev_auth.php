<?php
// dev_auth.php
session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    // Hardcoded credentials for Developer Access as requested
    // In a real production environment, these should be in a secure config or env file
    if ($user === 'dev' && $pass === '1234') {
        $_SESSION['dev_access'] = true;
        header('Location: history.php');
        exit;
    } else {
        $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง (Invalid credentials)';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Developer Authentication</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/glass.css">
    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #050510;
            background-image:
                linear-gradient(rgba(0, 255, 255, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 255, 0.05) 1px, transparent 1px);
            background-size: 30px 30px;
            font-family: 'Inter', sans-serif;
            overflow: hidden;
            position: relative;
        }

        /* Sci-fi Overlay Effect */
        body::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 50% 50%, transparent 20%, #050510 90%);
            z-index: 1;
            pointer-events: none;
        }

        .glass-card {
            position: relative;
            z-index: 2;
            background: rgba(10, 10, 25, 0.85); /* Darker background for contrast */
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0, 240, 255, 0.5); /* Brighter border */
            box-shadow: 0 0 40px rgba(0, 240, 255, 0.15);
        }

        .text-primary {
            color: #00ffff !important; /* Brighter Cyan */
            text-shadow: 0 0 15px rgba(0, 240, 255, 0.8);
        }

        h3 {
            color: #ffffff;
            text-shadow: 0 0 5px rgba(255, 255, 255, 0.5);
        }

        .text-muted {
            color: #b0e0e6 !important; /* Powder blue, readable on dark */
            text-shadow: none;
        }

        .form-label {
            color: #00ffff; /* Neon labels */
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary {
            background: linear-gradient(45deg, #00ffff, #0088ff);
            border: none;
            color: #000;
            font-weight: 800;
             text-transform: uppercase;
            letter-spacing: 1.5px;
            box-shadow: 0 0 20px rgba(0, 240, 255, 0.5);
        }

           .btn-primary:hover {
            box-shadow: 0 0 30px rgba(0, 240, 255, 0.8);
            transform: scale(1.02);
            color: #000;
            background: linear-gradient(45deg, #40ffff, #40a0ff);
        }

        .btn-outline-secondary {
            color: #a0c0ff;
            border-color: rgba(160, 192, 255, 0.3);
        }
        
        .btn-outline-secondary:hover {
            color: #fff;
            border-color: #fff;
            background: rgba(255,255,255,0.1);
        }

        .form-control {
            background: rgba(0, 20, 40, 0.6);
            border: 1px solid rgba(0, 240, 255, 0.2);
            color: #00f0ff;
        }

        .form-control:focus {
            background: rgba(0, 30, 60, 0.8);
            border-color: #00f0ff;
            box-shadow: 0 0 15px rgba(0, 240, 255, 0.2);
            color: #fff;
        }

        /* Floating particles animation */
        @keyframes scan {
            0% {
                transform: translateY(-100vh);
                opacity: 0;
            }

            50% {
                opacity: 0.5;
            }

            100% {
                transform: translateY(100vh);
                opacity: 0;
            }
        }

        .scan-line {
            position: absolute;
            width: 100%;
            height: 2px;
            background: rgba(0, 240, 255, 0.5);
            animation: scan 3s linear infinite;
            z-index: 0;
            opacity: 0.3;
        }
    </style>
</head>

<body>
    <div class="glass-card p-5" style="max-width: 400px; width: 100%;">
        <div class="text-center mb-4">
            <i class="bi bi-shield-lock-fill text-primary" style="font-size: 3rem;"></i>
            <h3 class="fw-bold mt-3">Developer Access</h3>
            <p class="text-muted small">กรุณายืนยันตัวตนเพื่อเข้าถึงข้อมูล (Verify identity)</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger text-center py-2 mb-3 small">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">Username</label>
                <input type="text" name="username" class="form-control" required autofocus placeholder="dev">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="1234">
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>
            <a href="index.php" class="btn btn-outline-secondary w-100">Back to Home</a>
        </form>
    </div>

    <!-- Theme Script (Minimal) -->
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.body.setAttribute('data-theme', 'dark');
        }
    </script>
</body>

</html>