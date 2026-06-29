<?php
// ============================================================
// HALAMAN DAFTAR PRODUK
// File: pages/products.php
// ============================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';

$page_title = 'Data Produk';

// Pencarian
$search = isset($_GET['search']) ? trim(htmlspecialchars($_GET['search'])) : '';
$category_filter = isset($_GET['category']) ? trim(htmlspecialchars($_GET['category'])) : '';

// Query produk
$where = "WHERE 1=1";
if (!empty($search)) {
    $search_safe = mysqli_real_escape_string($conn, $search);
    $where .= " AND (name LIKE '%$search_safe%' OR description LIKE '%$search_safe%')";
}
if (!empty($category_filter)) {
    $cat_safe = mysqli_real_escape_string($conn, $category_filter);
    $where .= " AND category = '$cat_safe'";
}

$q_products = mysqli_query($conn, "SELECT * FROM products $where ORDER BY name ASC");

// Ambil daftar kategori unik untuk filter
$q_categories = mysqli_query($conn, "SELECT DISTINCT category FROM products ORDER BY category ASC");

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <h1 class="page-title"><i class="bi bi-box-fill me-2" style="color:var(--primary)"></i>Data Produk</h1>
            <p class="page-subtitle">Kelola semua produk inventaris UMKM Anda</p>
        </div>
        <a href="product_form.php" class="btn btn-primary-custom">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
        </a>
    </div>
</div>

<!-- Filter & Search Bar -->
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="filter-bar">
            <div class="search-input flex-grow-1">
                <i class="bi bi-search search-icon"></i>
                <input type="text" name="search" class="form-control" placeholder="Cari produk..." 
                       value="<?= htmlspecialchars($search) ?>">
            </div>
            <select name="category" class="form-select" style="max-width:200px;">
                <option value="">Semua Kategori</option>
                <?php while ($cat = mysqli_fetch_assoc($q_categories)): ?>
                <option value="<?= htmlspecialchars($cat['category']) ?>" <?= $category_filter === $cat['category'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['category']) ?>
                </option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-outline-custom">
                <i class="bi bi-funnel me-1"></i> Filter
            </button>
            <?php if (!empty($search) || !empty($category_filter)): ?>
            <a href="products.php" class="btn btn-outline-custom">
                <i class="bi bi-x-lg me-1"></i> Reset
            </a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="card">
    <div class="card-body p-0">
        <?php if (mysqli_num_rows($q_products) > 0): ?>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Harga Jual</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($q_products)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <div class="fw-600"><?= htmlspecialchars($row['name']) ?></div>
                            <?php if ($row['description']): ?>
                            <small class="text-muted"><?= htmlspecialchars(substr($row['description'], 0, 50)) ?><?= strlen($row['description']) > 50 ? '...' : '' ?></small>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge-custom badge-info"><?= htmlspecialchars($row['category']) ?></span></td>
                        <td class="text-end"><?= formatRupiah($row['buy_price']) ?></td>
                        <td class="text-end fw-600"><?= formatRupiah($row['sell_price']) ?></td>
                        <td class="text-center">
                            <?php if ($row['stock'] == 0): ?>
                                <span class="badge-custom badge-danger">Habis</span>
                            <?php elseif ($row['stock'] < 10): ?>
                                <span class="badge-custom badge-warning"><?= $row['stock'] ?> <?= $row['unit'] ?></span>
                            <?php else: ?>
                                <span class="badge-custom badge-success"><?= $row['stock'] ?> <?= $row['unit'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="product_form.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning-custom btn-icon" title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <button onclick="confirmDelete('<?= BASE_URL ?>modules/products/delete.php?id=<?= $row['id'] ?>', '<?= addslashes(htmlspecialchars($row['name'])) ?>')" 
                                    class="btn btn-sm btn-danger-custom btn-icon" title="Hapus">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-box"></i>
            <h6>Belum Ada Produk</h6>
            <p>Klik tombol "Tambah Produk" untuk menambahkan produk pertama.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
