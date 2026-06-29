<?php
// ============================================================
// HALAMAN LOGIN
// File: pages/login.php
// ============================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

// Ambil pesan error jika ada
$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login - <?= APP_FULL_NAME ?>">
    <title>Login — <?= APP_NAME ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
    
<div class="login-page">
    <!-- Decorative elements -->
    <div style="position:absolute;top:10%;left:5%;width:3px;height:3px;background:rgba(255,255,255,0.2);border-radius:50%;box-shadow:0 0 20px 5px rgba(99,102,241,0.15);"></div>
    <div style="position:absolute;bottom:20%;right:10%;width:4px;height:4px;background:rgba(255,255,255,0.15);border-radius:50%;box-shadow:0 0 30px 10px rgba(14,165,233,0.1);"></div>

    <div class="login-card">
        <!-- Logo -->
        <div class="login-logo">
            <i class="bi bi-box-seam-fill"></i>
        </div>
        
        <!-- Title -->
        <h1 class="login-title"><?= APP_NAME ?></h1>
        <p class="login-subtitle"><?= APP_FULL_NAME ?></p>

        <!-- Error Message -->
        <?php if ($error): ?>
        <div class="login-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form action="<?= BASE_URL ?>modules/auth/login_process.php" method="POST" id="loginForm">
            <div class="login-input-group">
                <i class="bi bi-person-fill login-input-icon"></i>
                <input type="text" name="username" class="form-control" placeholder="Username" 
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
            </div>

            <div class="login-input-group">
                <i class="bi bi-lock-fill login-input-icon"></i>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <button type="submit" class="btn login-btn">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Sistem
            </button>
        </form>

        <!-- Footer Info -->
        <div class="text-center mt-4">
            <small class="text-muted">
                <i class="bi bi-shield-lock me-1"></i>
                Akses terbatas hanya untuk admin
            </small>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
