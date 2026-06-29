<?php
// ============================================================
// HALAMAN STOK KELUAR
// File: pages/stock_out.php
// ============================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';

$page_title = 'Stok Keluar';

// Ambil daftar produk untuk dropdown
$q_products = mysqli_query($conn, "SELECT id, name, stock, unit FROM products ORDER BY name ASC");

// Ambil riwayat stok keluar
$q_stock_out = mysqli_query($conn, "
    SELECT so.*, p.name as product_name, p.unit as product_unit 
    FROM stock_out so 
    JOIN products p ON so.product_id = p.id 
    ORDER BY so.date DESC, so.created_at DESC 
    LIMIT 50
");

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1 class="page-title"><i class="bi bi-arrow-up-circle-fill me-2" style="color:var(--danger)"></i>Stok Keluar</h1>
    <p class="page-subtitle">Catat barang keluar (rusak, kadaluarsa, retur, dll.)</p>
</div>

<div class="row g-3">
    <!-- Form Stok Keluar -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-dash-circle me-2"></i>Catat Stok Keluar
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>modules/stock/stock_out_process.php" method="POST" id="stockOutForm">
                    <div class="mb-3">
                        <label for="product_id" class="form-label">Produk <span class="text-danger">*</span></label>
                        <select class="form-select" id="product_id" name="product_id" required>
                            <option value="">-- Pilih Produk --</option>
                            <?php while ($p = mysqli_fetch_assoc($q_products)): ?>
                            <option value="<?= $p['id'] ?>" data-stock="<?= $p['stock'] ?>">
                                <?= htmlspecialchars($p['name']) ?> (Stok: <?= $p['stock'] ?> <?= $p['unit'] ?>)
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Jumlah Keluar <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="quantity" name="quantity" 
                               min="1" placeholder="Masukkan jumlah" required>
                        <div class="form-text" id="stockInfo"></div>
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="date" name="date" 
                               value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="note" class="form-label">Keterangan <span class="text-muted">(opsional)</span></label>
                        <textarea class="form-control" id="note" name="note" rows="2" 
                                  placeholder="Misal: Barang rusak, kadaluarsa..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-danger-custom w-100">
                        <i class="bi bi-check-lg me-1"></i> Simpan Stok Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Riwayat Stok Keluar -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2"></i>Riwayat Stok Keluar</span>
                <span class="badge-custom badge-danger"><?= mysqli_num_rows($q_stock_out) ?> data</span>
            </div>
            <div class="card-body p-0">
                <?php if (mysqli_num_rows($q_stock_out) > 0): ?>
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
                            <?php while ($row = mysqli_fetch_assoc($q_stock_out)): ?>
                            <tr>
                                <td>
                                    <div class="fw-600"><?= formatTanggal($row['date']) ?></div>
                                </td>
                                <td class="fw-600"><?= htmlspecialchars($row['product_name']) ?></td>
                                <td class="text-center">
                                    <span class="badge-custom badge-danger">
                                        -<?= $row['quantity'] ?> <?= $row['product_unit'] ?>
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
                    <p>Riwayat stok keluar akan muncul di sini.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Script untuk menampilkan info stok saat produk dipilih -->
<script>
document.getElementById('product_id').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const stockInfo = document.getElementById('stockInfo');
    const quantityInput = document.getElementById('quantity');
    
    if (selected.value) {
        const stock = selected.getAttribute('data-stock');
        stockInfo.innerHTML = `<span class="text-warning"><i class="bi bi-info-circle me-1"></i>Stok tersedia: ${stock}</span>`;
        quantityInput.max = stock;
    } else {
        stockInfo.innerHTML = '';
        quantityInput.removeAttribute('max');
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
