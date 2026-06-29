<?php
// ============================================================
// SCRIPT SETUP — Jalankan sekali untuk setup password admin
// File: sql/setup_admin.php
// 
// Cara pakai: Buka di browser → localhost/bila cantik/sql/setup_admin.php
// Setelah berhasil, HAPUS file ini demi keamanan.
// ============================================================

require_once __DIR__ . '/../config/database.php';

$password = 'admin123';
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Update password admin
$stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE username = 'admin'");
mysqli_stmt_bind_param($stmt, "s", $hashed);

if (mysqli_stmt_execute($stmt)) {
    echo "<h2>✅ Setup Berhasil!</h2>";
    echo "<p>Password admin berhasil di-hash.</p>";
    echo "<ul>";
    echo "<li><strong>Username:</strong> admin</li>";
    echo "<li><strong>Password:</strong> admin123</li>";
    echo "</ul>";
    echo "<p>Hash: <code>$hashed</code></p>";
    echo "<hr>";
    echo "<p style='color:red;'><strong>⚠️ PENTING:</strong> Hapus file ini setelah setup selesai!</p>";
    echo "<p><a href='../pages/login.php'>→ Ke Halaman Login</a></p>";
} else {
    echo "<h2>❌ Setup Gagal</h2>";
    echo "<p>" . mysqli_error($conn) . "</p>";
}
