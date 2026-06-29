<?php
// ============================================================
// PROSES EDIT PRODUK
// File: modules/products/update.php
// ============================================================

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'pages/products.php');
    exit();
}

// Ambil dan sanitasi input
$id = intval($_POST['id'] ?? 0);
$name = trim(htmlspecialchars($_POST['name'] ?? ''));
$category = trim(htmlspecialchars($_POST['category'] ?? ''));
$buy_price = floatval($_POST['buy_price'] ?? 0);
$sell_price = floatval($_POST['sell_price'] ?? 0);
$unit = trim(htmlspecialchars($_POST['unit'] ?? 'pcs'));
$description = trim(htmlspecialchars($_POST['description'] ?? ''));

// Validasi
if ($id <= 0) {
    setFlash('error', 'ID produk tidak valid.');
    header('Location: ' . BASE_URL . 'pages/products.php');
    exit();
}

if (empty($name) || empty($category)) {
    setFlash('error', 'Nama produk dan kategori wajib diisi.');
    header('Location: ' . BASE_URL . 'pages/product_form.php?id=' . $id);
    exit();
}

if ($buy_price < 0 || $sell_price < 0) {
    setFlash('error', 'Harga tidak boleh negatif.');
    header('Location: ' . BASE_URL . 'pages/product_form.php?id=' . $id);
    exit();
}

// Cek duplikasi nama (kecuali produk ini sendiri)
$name_safe = mysqli_real_escape_string($conn, $name);
$check = mysqli_query($conn, "SELECT id FROM products WHERE name = '$name_safe' AND id != $id");
if (mysqli_num_rows($check) > 0) {
    setFlash('error', 'Produk dengan nama tersebut sudah ada.');
    header('Location: ' . BASE_URL . 'pages/product_form.php?id=' . $id);
    exit();
}

// Update ke database
$stmt = mysqli_prepare($conn, "UPDATE products SET name = ?, category = ?, buy_price = ?, sell_price = ?, unit = ?, description = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "ssddssi", $name, $category, $buy_price, $sell_price, $unit, $description, $id);

if (mysqli_stmt_execute($stmt)) {
    setFlash('success', "Produk \"$name\" berhasil diperbarui.");
} else {
    setFlash('error', 'Gagal memperbarui produk: ' . mysqli_error($conn));
}

header('Location: ' . BASE_URL . 'pages/products.php');
exit();
