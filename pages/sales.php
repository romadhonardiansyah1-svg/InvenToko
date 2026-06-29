<?php
// ============================================================
// HALAMAN TRANSAKSI PENJUALAN
// File: pages/sales.php
// ============================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';

$page_title = 'Penjualan';

// Ambil daftar produk (hanya yang stoknya > 0)
$q_products = mysqli_query($conn, "SELECT id, name, sell_price, stock, unit FROM products WHERE stock > 0 ORDER BY name ASC");
$products_data = [];
while ($p = mysqli_fetch_assoc($q_products)) {
    $products_data[] = $p;
}

// Ambil riwayat penjualan
$q_sales = mysqli_query($conn, "SELECT * FROM sales ORDER BY date DESC LIMIT 50");

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-cart-check-fill me-2" style="color:var(--primary)"></i>Penjualan</h1>
            <p class="page-subtitle">Buat transaksi penjualan baru dan lihat riwayat</p>
        </div>
        <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#newSaleModal">
            <i class="bi bi-plus-lg me-1"></i> Transaksi Baru
        </button>
    </div>
</div>

<!-- Riwayat Transaksi -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2"></i>Riwayat Transaksi Penjualan</span>
        <span class="badge-custom badge-info"><?= mysqli_num_rows($q_sales) ?> transaksi</span>
    </div>
    <div class="card-body p-0">
        <?php if (mysqli_num_rows($q_sales) > 0): ?>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th class="text-end">Total</th>
                        <th>Catatan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($q_sales)): ?>
                    <tr>
                        <td>
                            <span class="fw-700" style="color:var(--primary)"><?= htmlspecialchars($row['invoice_number']) ?></span>
                        </td>
                        <td><?= formatTanggalWaktu($row['date']) ?></td>
                        <td><?= htmlspecialchars($row['customer_name']) ?></td>
                        <td class="text-end fw-700"><?= formatRupiah($row['total_amount']) ?></td>
                        <td class="text-muted"><?= htmlspecialchars($row['note'] ?? '-') ?></td>
                        <td class="text-center">
                            <a href="sale_detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary-custom btn-icon" title="Lihat Detail">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-cart-x"></i>
            <h6>Belum Ada Transaksi</h6>
            <p>Klik "Transaksi Baru" untuk membuat transaksi penjualan pertama.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Transaksi Baru -->
<div class="modal fade" id="newSaleModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background:var(--primary-subtle);">
                <h5 class="modal-title fw-700">
                    <i class="bi bi-cart-plus me-2" style="color:var(--primary)"></i>Transaksi Penjualan Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= BASE_URL ?>modules/sales/create_sale.php" method="POST" id="saleForm">
                <div class="modal-body">
                    <!-- Info Pelanggan -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="customer_name" class="form-label">Nama Pelanggan</label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name" 
                                   value="Umum" placeholder="Nama pelanggan">
                        </div>
                        <div class="col-md-6">
                            <label for="sale_note" class="form-label">Catatan</label>
                            <input type="text" class="form-control" id="sale_note" name="note" 
                                   placeholder="Catatan transaksi (opsional)">
                        </div>
                    </div>

                    <!-- Tambah Item -->
                    <div class="card mb-3" style="border-color:var(--primary-subtle);">
                        <div class="card-body py-3">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-5">
                                    <label for="addProduct" class="form-label">Pilih Produk</label>
                                    <select class="form-select" id="addProduct">
                                        <option value="">-- Pilih Produk --</option>
                                        <?php foreach ($products_data as $p): ?>
                                        <option value="<?= $p['id'] ?>" 
                                                data-name="<?= htmlspecialchars($p['name']) ?>"
                                                data-price="<?= $p['sell_price'] ?>"
                                                data-stock="<?= $p['stock'] ?>"
                                                data-unit="<?= $p['unit'] ?>">
                                            <?= htmlspecialchars($p['name']) ?> — <?= formatRupiah($p['sell_price']) ?> (Stok: <?= $p['stock'] ?>)
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="addQty" class="form-label">Jumlah</label>
                                    <input type="number" class="form-control" id="addQty" min="1" value="1">
                                </div>
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-success-custom w-100" onclick="addItem()">
                                        <i class="bi bi-plus-lg me-1"></i> Tambahkan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Item -->
                    <div class="table-responsive">
                        <table class="table-custom" id="itemsTable">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-center" style="width:100px;">Jumlah</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-center" style="width:50px;"></th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody">
                                <tr id="emptyRow">
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bi bi-cart3 d-block" style="font-size:1.5rem;opacity:0.3;"></i>
                                        Belum ada item. Pilih produk dan klik "Tambahkan".
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Total -->
                    <div class="d-flex justify-content-end align-items-center mt-3 p-3" style="background:var(--gray-50);border-radius:var(--border-radius-sm);">
                        <span class="me-3 fw-600">Total Transaksi:</span>
                        <span class="total-display" id="totalDisplay">Rp 0</span>
                        <input type="hidden" name="total_amount" id="totalAmount" value="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom" id="submitSale" disabled>
                        <i class="bi bi-check-lg me-1"></i> Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Data items transaksi
let saleItems = [];
let itemIndex = 0;

function addItem() {
    const select = document.getElementById('addProduct');
    const qtyInput = document.getElementById('addQty');
    
    if (!select.value) {
        Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih produk terlebih dahulu!', confirmButtonColor: '#4f46e5' });
        return;
    }

    const option = select.options[select.selectedIndex];
    const productId = select.value;
    const productName = option.getAttribute('data-name');
    const price = parseFloat(option.getAttribute('data-price'));
    const stock = parseInt(option.getAttribute('data-stock'));
    const unit = option.getAttribute('data-unit');
    const qty = parseInt(qtyInput.value) || 1;

    // Cek apakah produk sudah ada di list
    const existing = saleItems.find(item => item.productId === productId);
    if (existing) {
        const newQty = existing.qty + qty;
        if (newQty > stock) {
            Swal.fire({ icon: 'error', title: 'Stok Tidak Cukup', text: `Stok tersedia: ${stock} ${unit}`, confirmButtonColor: '#4f46e5' });
            return;
        }
        existing.qty = newQty;
        existing.subtotal = newQty * price;
    } else {
        if (qty > stock) {
            Swal.fire({ icon: 'error', title: 'Stok Tidak Cukup', text: `Stok tersedia: ${stock} ${unit}`, confirmButtonColor: '#4f46e5' });
            return;
        }
        saleItems.push({
            index: itemIndex++,
            productId: productId,
            productName: productName,
            price: price,
            qty: qty,
            stock: stock,
            unit: unit,
            subtotal: qty * price
        });
    }

    // Reset input
    select.value = '';
    qtyInput.value = 1;

    renderItems();
}

function removeItem(index) {
    saleItems = saleItems.filter(item => item.index !== index);
    renderItems();
}

function updateQty(index, newQty) {
    const item = saleItems.find(i => i.index === index);
    if (!item) return;
    
    newQty = parseInt(newQty) || 1;
    if (newQty < 1) newQty = 1;
    if (newQty > item.stock) {
        Swal.fire({ icon: 'error', title: 'Stok Tidak Cukup', text: `Maksimal: ${item.stock} ${item.unit}`, confirmButtonColor: '#4f46e5' });
        newQty = item.stock;
    }
    
    item.qty = newQty;
    item.subtotal = newQty * item.price;
    renderItems();
}

function renderItems() {
    const tbody = document.getElementById('itemsBody');
    const totalDisplay = document.getElementById('totalDisplay');
    const totalInput = document.getElementById('totalAmount');
    const submitBtn = document.getElementById('submitSale');

    if (saleItems.length === 0) {
        tbody.innerHTML = `<tr id="emptyRow">
            <td colspan="5" class="text-center text-muted py-4">
                <i class="bi bi-cart3 d-block" style="font-size:1.5rem;opacity:0.3;"></i>
                Belum ada item. Pilih produk dan klik "Tambahkan".
            </td>
        </tr>`;
        totalDisplay.textContent = 'Rp 0';
        totalInput.value = 0;
        submitBtn.disabled = true;
        return;
    }

    let html = '';
    let total = 0;

    saleItems.forEach(item => {
        total += item.subtotal;
        html += `<tr class="sale-item-row">
            <td>
                <div class="fw-600">${item.productName}</div>
                <small class="text-muted">${formatRupiah(item.price)}/${item.unit}</small>
                <input type="hidden" name="items[${item.index}][product_id]" value="${item.productId}">
                <input type="hidden" name="items[${item.index}][price]" value="${item.price}">
            </td>
            <td class="text-center">
                <input type="number" class="form-control form-control-sm text-center" 
                       name="items[${item.index}][quantity]"
                       value="${item.qty}" min="1" max="${item.stock}" 
                       onchange="updateQty(${item.index}, this.value)" style="width:80px;margin:0 auto;">
            </td>
            <td class="text-end">${formatRupiah(item.price)}</td>
            <td class="text-end fw-700">${formatRupiah(item.subtotal)}</td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger-custom btn-icon" onclick="removeItem(${item.index})">
                    <i class="bi bi-x-lg"></i>
                </button>
            </td>
        </tr>`;
    });

    tbody.innerHTML = html;
    totalDisplay.textContent = formatRupiah(total);
    totalInput.value = total;
    submitBtn.disabled = false;
}

function formatRupiah(angka) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
