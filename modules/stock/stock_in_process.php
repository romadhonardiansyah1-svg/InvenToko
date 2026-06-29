<?php
// ============================================================
// PROSES STOK MASUK
// File: modules/stock/stock_in_process.php
// ============================================================

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'pages/stock_in.php');
    exit();
}

// Ambil dan validasi input
$product_id = intval($_POST['product_id'] ?? 0);
$quantity = intval($_POST['quantity'] ?? 0);
$date = $_POST['date'] ?? date('Y-m-d');
$note = trim(htmlspecialchars($_POST['note'] ?? ''));

// Validasi
if ($product_id <= 0) {
    setFlash('error', 'Pilih produk terlebih dahulu.');
    header('Location: ' . BASE_URL . 'pages/stock_in.php');
    exit();
}

if ($quantity <= 0) {
    setFlash('error', 'Jumlah harus lebih dari 0.');
    header('Location: ' . BASE_URL . 'pages/stock_in.php');
    exit();
}

// Cek produk ada
$check = mysqli_query($conn, "SELECT name FROM products WHERE id = $product_id");
if (mysqli_num_rows($check) === 0) {
    setFlash('error', 'Produk tidak ditemukan.');
    header('Location: ' . BASE_URL . 'pages/stock_in.php');
    exit();
}
$product = mysqli_fetch_assoc($check);

// Mulai transaksi database
mysqli_begin_transaction($conn);

try {
    // 1. Insert ke tabel stock_in
    $stmt = mysqli_prepare($conn, "INSERT INTO stock_in (product_id, quantity, date, note) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiss", $product_id, $quantity, $date, $note);
    mysqli_stmt_execute($stmt);

    // 2. Update stok di tabel products (tambah)
    mysqli_query($conn, "UPDATE products SET stock = stock + $quantity WHERE id = $product_id");

    // Commit transaksi
    mysqli_commit($conn);

    setFlash('success', "Stok masuk berhasil: +$quantity untuk \"{$product['name']}\".");
} catch (Exception $e) {
    // Rollback jika gagal
    mysqli_rollback($conn);
    setFlash('error', 'Gagal menyimpan stok masuk: ' . $e->getMessage());
}

header('Location: ' . BASE_URL . 'pages/stock_in.php');
exit();
