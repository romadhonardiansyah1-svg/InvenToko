<?php
// ============================================================
// PROSES HAPUS PRODUK
// File: modules/products/delete.php
// ============================================================

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth_check.php';

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    setFlash('error', 'ID produk tidak valid.');
    header('Location: ' . BASE_URL . 'pages/products.php');
    exit();
}

// Ambil nama produk untuk flash message
$result = mysqli_query($conn, "SELECT name FROM products WHERE id = $id");
if (mysqli_num_rows($result) === 0) {
    setFlash('error', 'Produk tidak ditemukan.');
    header('Location: ' . BASE_URL . 'pages/products.php');
    exit();
}
$product = mysqli_fetch_assoc($result);

// Hapus produk (cascade akan menghapus data terkait di stock_in, stock_out, sale_details)
if (mysqli_query($conn, "DELETE FROM products WHERE id = $id")) {
    setFlash('success', "Produk \"{$product['name']}\" berhasil dihapus.");
} else {
    setFlash('error', 'Gagal menghapus produk: ' . mysqli_error($conn));
}

header('Location: ' . BASE_URL . 'pages/products.php');
exit();
