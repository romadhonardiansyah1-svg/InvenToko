<?php
// ============================================================
// KONFIGURASI KONEKSI DATABASE
// File: config/database.php
// ============================================================

$db_host = 'localhost';     // Host database (Laragon default)
$db_user = 'root';          // Username MySQL (Laragon default)
$db_pass = '';              // Password MySQL (Laragon default: kosong)
$db_name = 'db_inventaris_umkm'; // Nama database

// Buat koneksi
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset ke UTF-8
mysqli_set_charset($conn, "utf8mb4");
