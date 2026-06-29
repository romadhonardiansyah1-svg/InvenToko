<?php
// ============================================================
// PROSES SIMPAN TRANSAKSI PENJUALAN
// File: modules/sales/create_sale.php
// ============================================================

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'pages/sales.php');
    exit();
}

// Ambil input
$customer_name = trim(htmlspecialchars($_POST['customer_name'] ?? 'Umum'));
$note = trim(htmlspecialchars($_POST['note'] ?? ''));
$total_amount = floatval($_POST['total_amount'] ?? 0);
$items = $_POST['items'] ?? [];

if (empty($customer_name)) $customer_name = 'Umum';

// Validasi minimal 1 item
if (empty($items)) {
    setFlash('error', 'Transaksi harus memiliki minimal 1 item produk.');
    header('Location: ' . BASE_URL . 'pages/sales.php');
    exit();
}

// Generate invoice number
$invoice_number = generateInvoice($conn);
$date = date('Y-m-d H:i:s');

// Mulai transaksi database
mysqli_begin_transaction($conn);

try {
    // 1. Insert ke tabel sales (header)
    $stmt = mysqli_prepare($conn, "INSERT INTO sales (invoice_number, date, total_amount, customer_name, note) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssdss", $invoice_number, $date, $total_amount, $customer_name, $note);
    mysqli_stmt_execute($stmt);
    $sale_id = mysqli_insert_id($conn);

    // 2. Insert setiap item ke tabel sale_details + update stok
    $calculated_total = 0;

    foreach ($items as $item) {
        $product_id = intval($item['product_id'] ?? 0);
        $quantity = intval($item['quantity'] ?? 0);
        $price = floatval($item['price'] ?? 0);

        // Validasi item
        if ($product_id <= 0 || $quantity <= 0 || $price <= 0) continue;

        // Cek stok tersedia
        $check = mysqli_query($conn, "SELECT name, stock FROM products WHERE id = $product_id");
        if (mysqli_num_rows($check) === 0) continue;
        $product = mysqli_fetch_assoc($check);

        if ($quantity > $product['stock']) {
            throw new Exception("Stok tidak cukup untuk \"{$product['name']}\". Tersedia: {$product['stock']}");
        }

        $subtotal = $quantity * $price;
        $calculated_total += $subtotal;

        // Insert detail
        $stmt2 = mysqli_prepare($conn, "INSERT INTO sale_details (sale_id, product_id, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt2, "iiidd", $sale_id, $product_id, $quantity, $price, $subtotal);
        mysqli_stmt_execute($stmt2);

        // Update stok produk (kurangi)
        mysqli_query($conn, "UPDATE products SET stock = stock - $quantity WHERE id = $product_id");
    }

    // Update total amount yang akurat (dihitung dari detail)
    mysqli_query($conn, "UPDATE sales SET total_amount = $calculated_total WHERE id = $sale_id");

    // Commit transaksi
    mysqli_commit($conn);

    setFlash('success', "Transaksi $invoice_number berhasil disimpan! Total: " . formatRupiah($calculated_total));
} catch (Exception $e) {
    // Rollback jika gagal
    mysqli_rollback($conn);
    setFlash('error', 'Gagal menyimpan transaksi: ' . $e->getMessage());
}

header('Location: ' . BASE_URL . 'pages/sales.php');
exit();
