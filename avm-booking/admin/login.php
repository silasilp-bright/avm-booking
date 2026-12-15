<?php
require_once __DIR__ . '/../config/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // บัญชีตัวอย่างสำหรับเข้าสู่ระบบหลังบ้านแอดมิน
    if ($username === 'admin_arit' && $password === '1234') {
        $_SESSION['role']      = 'admin';
        $_SESSION['username']  = 'admin_arit';
        $_SESSION['user_name'] = 'ผู้ดูแลระบบ (Admin)';
        header('Location: dashboard.php');
        exit;
    }

    $error = 'ชื่อผู้ใช้หรือรหัสผ่านสำหรับผู้ดูแลระบบไม่ถูกต้อง (ทดสอบใช้ admin_arit / 1234)';
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบผู้ดูแลระบบ (Admin Login) | AVM Service NPRU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .admin-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.28);
        }
    </style>
</head>
<body>
    <div class="container" style="max-width: 440px;">
        <div class="card admin-card bg-white p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="badge bg-dark text-white px-3 py-2 rounded-pill mb-2">
                    <i class="bi bi-shield-lock-fill me-1"></i> ส่วนผู้ดูแลระบบ (Admin Panel)
                </span>
                <h4 class="fw-bold mb-1">เข้าสู่ระบบหลังบ้าน AVM</h4>
                <small class="text-muted">แยกส่วนออกจากหน้าใช้งานของนักศึกษา</small>
            </div>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger py-2 small rounded-3">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">ชื่อผู้ดูแลระบบ (Username)</label>
                    <input type="text" name="username" class="form-control" value="admin_arit" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">รหัสผ่าน (Password)</label>
                    <input type="password" name="password" class="form-control" value="1234" required>
                </div>
                <button type="submit" class="btn btn-dark w-100 rounded-pill py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> เข้าสู่ระบบแอดมิน
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="../index.php" class="text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left me-1"></i> กลับไปหน้าสำหรับนักศึกษา
                </a>
            </div>
        </div>
    </div>
</body>
</html>