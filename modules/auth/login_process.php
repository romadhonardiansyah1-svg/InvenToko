<?php
// ============================================================
// PROSES LOGIN
// File: modules/auth/login_process.php
// ============================================================

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

// Hanya terima POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'pages/login.php');
    exit();
}

// Ambil dan sanitasi input
$username = trim(htmlspecialchars($_POST['username'] ?? ''));
$password = $_POST['password'] ?? '';

// Validasi input kosong
if (empty($username) || empty($password)) {
    $_SESSION['login_error'] = 'Username dan password tidak boleh kosong.';
    header('Location: ' . BASE_URL . 'pages/login.php');
    exit();
}

// Cari user di database menggunakan prepared statement
$stmt = mysqli_prepare($conn, "SELECT id, name, username, password FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);
    
    // Verifikasi password
    if (password_verify($password, $user['password'])) {
        // Login berhasil — buat session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_username'] = $user['username'];
        
        // Redirect ke dashboard
        header('Location: ' . BASE_URL . 'pages/dashboard.php');
        exit();
    }
}

// Login gagal
$_SESSION['login_error'] = 'Username atau password salah.';
header('Location: ' . BASE_URL . 'pages/login.php');
exit();
