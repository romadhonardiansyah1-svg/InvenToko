<?php
// ============================================================
// PROSES TAMBAH PRODUK
// File: modules/products/create.php
// ============================================================

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'pages/products.php');
    exit();
}

// Ambil dan sanitasi input
$name = trim(htmlspecialchars($_POST['name'] ?? ''));
$category = trim(htmlspecialchars($_POST['category'] ?? ''));
$buy_price = floatval($_POST['buy_price'] ?? 0);
$sell_price = floatval($_POST['sell_price'] ?? 0);
$stock = intval($_POST['stock'] ?? 0);
$unit = trim(htmlspecialchars($_POST['unit'] ?? 'pcs'));
$description = trim(htmlspecialchars($_POST['description'] ?? ''));

// Validasi
if (empty($name) || empty($category)) {
    setFlash('error', 'Nama produk dan kategori wajib diisi.');
    header('Location: ' . BASE_URL . 'pages/product_form.php');
    exit();
}

if ($buy_price < 0 || $sell_price < 0) {
    setFlash('error', 'Harga tidak boleh negatif.');
    header('Location: ' . BASE_URL . 'pages/product_form.php');
    exit();
}

if ($stock < 0) {
    setFlash('error', 'Stok tidak boleh negatif.');
    header('Location: ' . BASE_URL . 'pages/product_form.php');
    exit();
}

// Cek duplikasi nama produk
$name_safe = mysqli_real_escape_string($conn, $name);
$check = mysqli_query($conn, "SELECT id FROM products WHERE name = '$name_safe'");
if (mysqli_num_rows($check) > 0) {
    setFlash('error', 'Produk dengan nama tersebut sudah ada.');
    header('Location: ' . BASE_URL . 'pages/product_form.php');
    exit();
}

// Insert ke database menggunakan prepared statement
$stmt = mysqli_prepare($conn, "INSERT INTO products (name, category, buy_price, sell_price, stock, unit, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssddisd", $name, $category, $buy_price, $sell_price, $stock, $unit, $description);

if (mysqli_stmt_execute($stmt)) {
    setFlash('success', "Produk \"$name\" berhasil ditambahkan.");
} else {
    setFlash('error', 'Gagal menambahkan produk: ' . mysqli_error($conn));
}

header('Location: ' . BASE_URL . 'pages/products.php');
exit();
