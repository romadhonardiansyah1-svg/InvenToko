<?php
// ============================================================
// HALAMAN LAPORAN PENJUALAN
// File: pages/reports.php
// ============================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';

$page_title = 'Laporan';

// Default: bulan ini
$date_start = $_GET['date_start'] ?? date('Y-m-01');
$date_end = $_GET['date_end'] ?? date('Y-m-d');

$date_start_safe = mysqli_real_escape_string($conn, $date_start);
$date_end_safe = mysqli_real_escape_string($conn, $date_end);

// Query laporan
$q_report = mysqli_query($conn, "
    SELECT s.*, 
           (SELECT COUNT(*) FROM sale_details sd WHERE sd.sale_id = s.id) as total_items
    FROM sales s 
    WHERE DATE(s.date) BETWEEN '$date_start_safe' AND '$date_end_safe'
    ORDER BY s.date DESC
");

// Statistik ringkasan
$q_summary = mysqli_query($conn, "
    SELECT 
        COUNT(*) as total_transactions,
        COALESCE(SUM(total_amount), 0) as total_revenue,
        COALESCE(AVG(total_amount), 0) as avg_transaction,
        COALESCE(MAX(total_amount), 0) as max_transaction
    FROM sales 
    WHERE DATE(date) BETWEEN '$date_start_safe' AND '$date_end_safe'
");
$summary = mysqli_fetch_assoc($q_summary);

// Top produk terlaris
$q_top_products = mysqli_query($conn, "
    SELECT p.name, SUM(sd.quantity) as total_sold, SUM(sd.subtotal) as total_revenue
    FROM sale_details sd
    JOIN products p ON sd.product_id = p.id
    JOIN sales s ON sd.sale_id = s.id
    WHERE DATE(s.date) BETWEEN '$date_start_safe' AND '$date_end_safe'
    GROUP BY sd.product_id
    ORDER BY total_sold DESC
    LIMIT 5
");

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-file-earmark-bar-graph-fill me-2" style="color:var(--primary)"></i>Laporan Penjualan</h1>
            <p class="page-subtitle">Periode: <strong><?= formatTanggal($date_start) ?></strong> — <strong><?= formatTanggal($date_end) ?></strong></p>
        </div>
        <button onclick="window.print()" class="btn btn-outline-custom no-print">
            <i class="bi bi-printer me-1"></i> Cetak Laporan
        </button>
    </div>
</div>

<!-- Filter Tanggal -->
<div class="card mb-3 no-print">
    <div class="card-body py-3">
        <form method="GET" class="filter-bar">
            <div>
                <label class="form-label mb-1" style="font-size:0.8rem;">Tanggal Mulai</label>
                <input type="date" name="date_start" class="form-control" value="<?= htmlspecialchars($date_start) ?>">
            </div>
            <div>
                <label class="form-label mb-1" style="font-size:0.8rem;">Tanggal Akhir</label>
                <input type="date" name="date_end" class="form-control" value="<?= htmlspecialchars($date_end) ?>">
            </div>
            <div class="d-flex align-items-end">
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-funnel me-1"></i> Tampilkan
                </button>
            </div>
            <div class="d-flex align-items-end gap-1">
                <a href="reports.php?date_start=<?= date('Y-m-d') ?>&date_end=<?= date('Y-m-d') ?>" class="btn btn-outline-custom btn-sm">Hari Ini</a>
                <a href="reports.php?date_start=<?= date('Y-m-d', strtotime('-7 days')) ?>&date_end=<?= date('Y-m-d') ?>" class="btn btn-outline-custom btn-sm">7 Hari</a>
                <a href="reports.php?date_start=<?= date('Y-m-01') ?>&date_end=<?= date('Y-m-d') ?>" class="btn btn-outline-custom btn-sm">Bulan Ini</a>
            </div>
        </form>
    </div>
</div>

<!-- Ringkasan Statistik -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card stat-card-primary">
            <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            <div class="stat-value"><?= number_format($summary['total_transactions']) ?></div>
            <div class="stat-label">Total Transaksi</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-card-success">
            <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
            <div class="stat-value" style="font-size:1.2rem;"><?= formatRupiah($summary['total_revenue']) ?></div>
            <div class="stat-label">Total Pendapatan</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-card-info">
            <div class="stat-icon"><i class="bi bi-calculator"></i></div>
            <div class="stat-value" style="font-size:1.2rem;"><?= formatRupiah($summary['avg_transaction']) ?></div>
            <div class="stat-label">Rata-rata Transaksi</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-card-warning">
            <div class="stat-icon"><i class="bi bi-trophy"></i></div>
            <div class="stat-value" style="font-size:1.2rem;"><?= formatRupiah($summary['max_transaction']) ?></div>
            <div class="stat-label">Transaksi Terbesar</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Tabel Laporan Penjualan -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-table me-2"></i>Daftar Transaksi</span>
                <span class="badge-custom badge-info"><?= mysqli_num_rows($q_report) ?> transaksi</span>
            </div>
            <div class="card-body p-0">
                <?php if (mysqli_num_rows($q_report) > 0): ?>
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Invoice</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th class="text-center">Item</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; $grand_total = 0; while ($row = mysqli_fetch_assoc($q_report)): $grand_total += $row['total_amount']; ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <a href="sale_detail.php?id=<?= $row['id'] ?>" class="text-decoration-none fw-600 no-print-link" style="color:var(--primary);">
                                        <?= htmlspecialchars($row['invoice_number']) ?>
                                    </a>
                                </td>
                                <td><?= formatTanggalWaktu($row['date']) ?></td>
                                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                                <td class="text-center"><?= $row['total_items'] ?></td>
                                <td class="text-end fw-600"><?= formatRupiah($row['total_amount']) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot>
                            <tr style="background:var(--primary-subtle);">
                                <td colspan="5" class="text-end fw-700" style="font-size:1rem;">TOTAL PENDAPATAN</td>
                                <td class="text-end fw-800" style="font-size:1.1rem;color:var(--primary);">
                                    <?= formatRupiah($grand_total) ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-file-earmark-x"></i>
                    <h6>Tidak Ada Data</h6>
                    <p>Tidak ada transaksi pada periode yang dipilih.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Top Produk Terlaris -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-star-fill text-warning me-2"></i>Produk Terlaris
            </div>
            <div class="card-body p-0">
                <?php if (mysqli_num_rows($q_top_products) > 0): ?>
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Terjual</th>
                            <th class="text-end">Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $rank = 1; while ($top = mysqli_fetch_assoc($q_top_products)): ?>
                        <tr>
                            <td>
                                <span class="badge-custom <?= $rank == 1 ? 'badge-warning' : 'badge-info' ?> me-1">#<?= $rank ?></span>
                                <?= htmlspecialchars($top['name']) ?>
                            </td>
                            <td class="text-center fw-600"><?= $top['total_sold'] ?></td>
                            <td class="text-end" style="font-size:0.8rem;"><?= formatRupiah($top['total_revenue']) ?></td>
                        </tr>
                        <?php $rank++; endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-bar-chart"></i>
                    <h6>Belum Ada Data</h6>
                    <p>Produk terlaris muncul di sini.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
