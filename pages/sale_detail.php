<?php
// ============================================================
// HALAMAN DETAIL TRANSAKSI
// File: pages/sale_detail.php
// ============================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    setFlash('error', 'ID transaksi tidak valid.');
    header('Location: sales.php');
    exit();
}

// Ambil data transaksi
$q_sale = mysqli_query($conn, "SELECT * FROM sales WHERE id = $id");
if (mysqli_num_rows($q_sale) === 0) {
    setFlash('error', 'Transaksi tidak ditemukan.');
    header('Location: sales.php');
    exit();
}
$sale = mysqli_fetch_assoc($q_sale);

// Ambil detail item
$q_details = mysqli_query($conn, "
    SELECT sd.*, p.name as product_name, p.unit as product_unit 
    FROM sale_details sd 
    JOIN products p ON sd.product_id = p.id 
    WHERE sd.sale_id = $id 
    ORDER BY sd.id ASC
");

$page_title = 'Detail Transaksi';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <nav class="breadcrumb-custom" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="sales.php">Penjualan</a></li>
            <li class="breadcrumb-item active">Detail Transaksi</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-receipt me-2" style="color:var(--primary)"></i>Detail Transaksi</h1>
            <p class="page-subtitle">Invoice: <strong><?= htmlspecialchars($sale['invoice_number']) ?></strong></p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-outline-custom no-print">
                <i class="bi bi-printer me-1"></i> Cetak
            </button>
            <a href="sales.php" class="btn btn-outline-custom no-print">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <!-- Invoice Card -->
        <div class="card">
            <div class="card-body">
                <!-- Invoice Header -->
                <div class="invoice-header">
                    <div class="row">
                        <div class="col-md-6">
                            <h4 class="fw-800" style="color:var(--primary);"><?= APP_NAME ?></h4>
                            <p class="text-muted mb-0" style="font-size:0.85rem;"><?= APP_FULL_NAME ?></p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <h5 class="fw-700"><?= htmlspecialchars($sale['invoice_number']) ?></h5>
                            <p class="text-muted mb-0" style="font-size:0.85rem;"><?= formatTanggalWaktu($sale['date']) ?></p>
                        </div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <small class="text-muted d-block">Pelanggan</small>
                        <span class="fw-600"><?= htmlspecialchars($sale['customer_name']) ?></span>
                    </div>
                    <?php if ($sale['note']): ?>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Catatan</small>
                        <span><?= htmlspecialchars($sale['note']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Items Table -->
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($detail = mysqli_fetch_assoc($q_details)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="fw-600"><?= htmlspecialchars($detail['product_name']) ?></td>
                                <td class="text-center"><?= $detail['quantity'] ?> <?= $detail['product_unit'] ?></td>
                                <td class="text-end"><?= formatRupiah($detail['price']) ?></td>
                                <td class="text-end fw-700"><?= formatRupiah($detail['subtotal']) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Invoice Footer -->
                <div class="invoice-footer">
                    <div class="d-flex justify-content-end">
                        <div class="text-end">
                            <div class="d-flex justify-content-between gap-4 mb-2">
                                <span class="text-muted">Total Item:</span>
                                <span class="fw-600"><?= $no - 1 ?> produk</span>
                            </div>
                            <div class="d-flex justify-content-between gap-4">
                                <span class="fw-600" style="font-size:1.1rem;">Total Bayar:</span>
                                <span class="fw-800" style="font-size:1.3rem;color:var(--primary);">
                                    <?= formatRupiah($sale['total_amount']) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Sidebar -->
    <div class="col-lg-4 no-print">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Informasi Transaksi
            </div>
            <div class="card-body" style="font-size:0.875rem;">
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Invoice Number</small>
                    <span class="fw-700" style="color:var(--primary);font-size:1rem;"><?= htmlspecialchars($sale['invoice_number']) ?></span>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Tanggal & Waktu</small>
                    <span><?= formatTanggalWaktu($sale['date']) ?></span>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Pelanggan</small>
                    <span><?= htmlspecialchars($sale['customer_name']) ?></span>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Total Transaksi</small>
                    <span class="fw-800" style="color:var(--success);font-size:1.2rem;"><?= formatRupiah($sale['total_amount']) ?></span>
                </div>
                <div>
                    <small class="text-muted d-block mb-1">Dicatat Pada</small>
                    <span><?= formatTanggalWaktu($sale['created_at']) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
