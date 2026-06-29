<?php
// ============================================================
// HALAMAN DASHBOARD
// File: pages/dashboard.php
// ============================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';

$page_title = 'Dashboard';

// ---- Query Statistik ----

// Total Produk
$q_products = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
$total_products = mysqli_fetch_assoc($q_products)['total'];

// Penjualan Hari Ini
$today = date('Y-m-d');
$q_sales_today = mysqli_query($conn, "SELECT COUNT(*) as total, COALESCE(SUM(total_amount), 0) as revenue FROM sales WHERE DATE(date) = '$today'");
$sales_today = mysqli_fetch_assoc($q_sales_today);

// Penjualan Bulan Ini
$month_start = date('Y-m-01');
$q_sales_month = mysqli_query($conn, "SELECT COUNT(*) as total, COALESCE(SUM(total_amount), 0) as revenue FROM sales WHERE date >= '$month_start'");
$sales_month = mysqli_fetch_assoc($q_sales_month);

// Produk Stok Rendah (< 10)
$q_low_stock = mysqli_query($conn, "SELECT * FROM products WHERE stock < 10 ORDER BY stock ASC LIMIT 10");
$low_stock_count_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE stock < 10");
$low_stock_count = mysqli_fetch_assoc($low_stock_count_q)['total'];

// 5 Transaksi Terakhir
$q_recent_sales = mysqli_query($conn, "SELECT * FROM sales ORDER BY date DESC LIMIT 5");

// 5 Stok Masuk Terakhir
$q_recent_stock_in = mysqli_query($conn, "SELECT si.*, p.name as product_name FROM stock_in si JOIN products p ON si.product_id = p.id ORDER BY si.created_at DESC LIMIT 5");

// Include header & sidebar
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Selamat datang kembali, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong> 👋</p>
        </div>
        <div class="text-end">
            <span class="text-muted" style="font-size: 0.85rem;">
                <i class="bi bi-calendar3 me-1"></i><?= formatTanggal(date('Y-m-d')) ?>
            </span>
        </div>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <!-- Total Produk -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card stat-card-primary">
            <div class="stat-icon">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <div class="stat-value"><?= number_format($total_products) ?></div>
            <div class="stat-label">Total Produk</div>
        </div>
    </div>

    <!-- Penjualan Hari Ini -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card stat-card-success">
            <div class="stat-icon">
                <i class="bi bi-cart-check-fill"></i>
            </div>
            <div class="stat-value"><?= number_format($sales_today['total']) ?></div>
            <div class="stat-label">Penjualan Hari Ini</div>
        </div>
    </div>

    <!-- Pendapatan Hari Ini -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card stat-card-info">
            <div class="stat-icon">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div class="stat-value" style="font-size:1.3rem;"><?= formatRupiah($sales_today['revenue']) ?></div>
            <div class="stat-label">Pendapatan Hari Ini</div>
        </div>
    </div>

    <!-- Stok Rendah -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card stat-card-danger">
            <div class="stat-icon">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <div class="stat-value"><?= number_format($low_stock_count) ?></div>
            <div class="stat-label">Produk Stok Rendah</div>
        </div>
    </div>
</div>

<!-- Revenue Bulan Ini -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <p class="text-muted mb-1" style="font-size:0.85rem;">
                            <i class="bi bi-graph-up-arrow me-1"></i>Total Pendapatan Bulan Ini
                        </p>
                        <h2 class="fw-800 mb-0" style="color:var(--primary);letter-spacing:-0.03em;">
                            <?= formatRupiah($sales_month['revenue']) ?>
                        </h2>
                    </div>
                    <div class="text-end">
                        <span class="badge-custom badge-info">
                            <i class="bi bi-receipt me-1"></i><?= $sales_month['total'] ?> transaksi
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Produk Stok Rendah -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-triangle text-warning me-2"></i>Produk Stok Rendah</span>
                <a href="products.php" class="btn btn-sm btn-outline-custom">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php if (mysqli_num_rows($q_low_stock) > 0): ?>
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th class="text-center">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($q_low_stock)): ?>
                        <tr>
                            <td class="fw-600"><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['category']) ?></td>
                            <td class="text-center">
                                <?php if ($row['stock'] == 0): ?>
                                    <span class="badge-custom badge-danger">Habis</span>
                                <?php else: ?>
                                    <span class="badge-custom badge-warning"><?= $row['stock'] ?> <?= $row['unit'] ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-check-circle"></i>
                    <h6>Semua Stok Aman</h6>
                    <p>Tidak ada produk dengan stok rendah.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Transaksi Terakhir -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history text-primary me-2"></i>Transaksi Terakhir</span>
                <a href="sales.php" class="btn btn-sm btn-outline-custom">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php if (mysqli_num_rows($q_recent_sales) > 0): ?>
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Pelanggan</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($q_recent_sales)): ?>
                        <tr>
                            <td>
                                <a href="sale_detail.php?id=<?= $row['id'] ?>" class="text-decoration-none fw-600" style="color:var(--primary);">
                                    <?= htmlspecialchars($row['invoice_number']) ?>
                                </a>
                                <br>
                                <small class="text-muted"><?= formatTanggalWaktu($row['date']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($row['customer_name']) ?></td>
                            <td class="text-end fw-600"><?= formatRupiah($row['total_amount']) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-cart-x"></i>
                    <h6>Belum Ada Transaksi</h6>
                    <p>Transaksi penjualan akan muncul di sini.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
