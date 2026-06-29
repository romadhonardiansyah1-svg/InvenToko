<?php
// ============================================================
// HALAMAN STOK MASUK
// File: pages/stock_in.php
// ============================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';

$page_title = 'Stok Masuk';

// Ambil daftar produk untuk dropdown
$q_products = mysqli_query($conn, "SELECT id, name, stock, unit FROM products ORDER BY name ASC");

// Ambil riwayat stok masuk
$q_stock_in = mysqli_query($conn, "
    SELECT si.*, p.name as product_name, p.unit as product_unit 
    FROM stock_in si 
    JOIN products p ON si.product_id = p.id 
    ORDER BY si.date DESC, si.created_at DESC 
    LIMIT 50
");

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1 class="page-title"><i class="bi bi-arrow-down-circle-fill me-2" style="color:var(--success)"></i>Stok Masuk</h1>
    <p class="page-subtitle">Catat barang masuk untuk menambah stok produk</p>
</div>

<div class="row g-3">
    <!-- Form Stok Masuk -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-plus-circle me-2"></i>Catat Stok Masuk
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>modules/stock/stock_in_process.php" method="POST" id="stockInForm">
                    <div class="mb-3">
                        <label for="product_id" class="form-label">Produk <span class="text-danger">*</span></label>
                        <select class="form-select" id="product_id" name="product_id" required>
                            <option value="">-- Pilih Produk --</option>
                            <?php while ($p = mysqli_fetch_assoc($q_products)): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> (Stok: <?= $p['stock'] ?> <?= $p['unit'] ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Jumlah Masuk <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="quantity" name="quantity" 
                               min="1" placeholder="Masukkan jumlah" required>
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="date" name="date" 
                               value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="note" class="form-label">Keterangan <span class="text-muted">(opsional)</span></label>
                        <textarea class="form-control" id="note" name="note" rows="2" 
                                  placeholder="Misal: Restok dari supplier..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-success-custom w-100">
                        <i class="bi bi-check-lg me-1"></i> Simpan Stok Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Riwayat Stok Masuk -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2"></i>Riwayat Stok Masuk</span>
                <span class="badge-custom badge-success"><?= mysqli_num_rows($q_stock_in) ?> data</span>
            </div>
            <div class="card-body p-0">
                <?php if (mysqli_num_rows($q_stock_in) > 0): ?>
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Produk</th>
                                <th class="text-center">Jumlah</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($q_stock_in)): ?>
                            <tr>
                                <td>
                                    <div class="fw-600"><?= formatTanggal($row['date']) ?></div>
                                </td>
                                <td class="fw-600"><?= htmlspecialchars($row['product_name']) ?></td>
                                <td class="text-center">
                                    <span class="badge-custom badge-success">
                                        +<?= $row['quantity'] ?> <?= $row['product_unit'] ?>
                                    </span>
                                </td>
                                <td class="text-muted"><?= htmlspecialchars($row['note'] ?? '-') ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h6>Belum Ada Data</h6>
                    <p>Riwayat stok masuk akan muncul di sini.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
