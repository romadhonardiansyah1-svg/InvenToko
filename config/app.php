<?php
// ============================================================
// KONFIGURASI APLIKASI
// File: config/app.php
// ============================================================

// Nama Aplikasi
define('APP_NAME', 'InvenToko');
define('APP_FULL_NAME', 'Sistem Manajemen Inventaris dan Penjualan UMKM');
define('APP_VERSION', '1.0.0');

// Base URL (sesuaikan dengan folder proyek di Laragon)
define('BASE_URL', '/bila cantik/');

// Zona Waktu
date_default_timezone_set('Asia/Jakarta');

// Mulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi helper untuk format rupiah
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Fungsi helper untuk format tanggal Indonesia
function formatTanggal($tanggal) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $tgl = date('j', strtotime($tanggal));
    $bln = $bulan[(int)date('n', strtotime($tanggal))];
    $thn = date('Y', strtotime($tanggal));
    return "$tgl $bln $thn";
}

// Fungsi helper untuk format tanggal dan waktu Indonesia
function formatTanggalWaktu($tanggal) {
    return formatTanggal($tanggal) . ' ' . date('H:i', strtotime($tanggal));
}

// Fungsi helper untuk generate nomor invoice
function generateInvoice($conn) {
    $tanggal = date('Ymd');
    $prefix = "INV-$tanggal-";
    
    // Cari nomor terakhir hari ini
    $query = "SELECT invoice_number FROM sales WHERE invoice_number LIKE '$prefix%' ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $last_number = (int) substr($row['invoice_number'], -3);
        $new_number = $last_number + 1;
    } else {
        $new_number = 1;
    }
    
    return $prefix . str_pad($new_number, 3, '0', STR_PAD_LEFT);
}

// Fungsi helper untuk set flash message
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

// Fungsi helper untuk get dan hapus flash message
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
