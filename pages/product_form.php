<?php
// ============================================================
// FORM TAMBAH / EDIT PRODUK
// File: pages/product_form.php
// ============================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';

$is_edit = false;
$product = [
    'id' => '',
    'name' => '',
    'category' => '',
    'buy_price' => '',
    'sell_price' => '',
    'stock' => 0,
    'unit' => 'pcs',
    'description' => ''
];

// Jika mode edit, ambil data produk
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
    if (mysqli_num_rows($result) === 1) {
        $product = mysqli_fetch_assoc($result);
        $is_edit = true;
    } else {
        setFlash('error', 'Produk tidak ditemukan.');
        header('Location: products.php');
        exit();
    }
}

$page_title = $is_edit ? 'Edit Produk' : 'Tambah Produk';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <nav class="breadcrumb-custom" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="products.php">Data Produk</a></li>
            <li class="breadcrumb-item active"><?= $is_edit ? 'Edit' : 'Tambah' ?> Produk</li>
        </ol>
    </nav>
    <h1 class="page-title">
        <i class="bi bi-<?= $is_edit ? 'pencil-square' : 'plus-circle' ?> me-2" style="color:var(--primary)"></i>
        <?= $is_edit ? 'Edit Produk' : 'Tambah Produk Baru' ?>
    </h1>
    <p class="page-subtitle"><?= $is_edit ? 'Ubah informasi produk yang sudah ada' : 'Masukkan data produk baru ke dalam sistem' ?></p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="<?= BASE_URL ?>modules/products/<?= $is_edit ? 'update' : 'create' ?>.php" method="POST" id="productForm">
                    <?php if ($is_edit): ?>
                    <input type="hidden" name="id" value="<?= $product['id'] ?>">
                    <?php endif; ?>

                    <div class="row g-3">
                        <!-- Nama Produk -->
                        <div class="col-md-8">
                            <label for="name" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?= htmlspecialchars($product['name']) ?>" 
                                   placeholder="Masukkan nama produk" required maxlength="150">
                        </div>

                        <!-- Kategori -->
                        <div class="col-md-4">
                            <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="category" name="category" 
                                   value="<?= htmlspecialchars($product['category']) ?>" 
                                   placeholder="Misal: Makanan" required maxlength="100"
                                   list="categoryList">
                            <datalist id="categoryList">
                                <?php
                                $q_cat = mysqli_query($conn, "SELECT DISTINCT category FROM products ORDER BY category");
                                while ($c = mysqli_fetch_assoc($q_cat)):
                                ?>
                                <option value="<?= htmlspecialchars($c['category']) ?>">
                                <?php endwhile; ?>
                            </datalist>
                        </div>

                        <!-- Harga Beli -->
                        <div class="col-md-4">
                            <label for="buy_price" class="form-label">Harga Beli <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="buy_price" name="buy_price" 
                                       value="<?= $product['buy_price'] ?>" 
                                       placeholder="0" required min="0" step="100">
                            </div>
                        </div>

                        <!-- Harga Jual -->
                        <div class="col-md-4">
                            <label for="sell_price" class="form-label">Harga Jual <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="sell_price" name="sell_price" 
                                       value="<?= $product['sell_price'] ?>" 
                                       placeholder="0" required min="0" step="100">
                            </div>
                        </div>

                        <!-- Stok -->
                        <div class="col-md-2">
                            <label for="stock" class="form-label">Stok Awal</label>
                            <input type="number" class="form-control" id="stock" name="stock" 
                                   value="<?= $product['stock'] ?>" 
                                   min="0" <?= $is_edit ? 'readonly' : '' ?>>
                            <?php if ($is_edit): ?>
                            <div class="form-text">Edit stok via menu Stok Masuk/Keluar</div>
                            <?php endif; ?>
                        </div>

                        <!-- Satuan -->
                        <div class="col-md-2">
                            <label for="unit" class="form-label">Satuan</label>
                            <select class="form-select" id="unit" name="unit">
                                <option value="pcs" <?= $product['unit'] == 'pcs' ? 'selected' : '' ?>>pcs</option>
                                <option value="kg" <?= $product['unit'] == 'kg' ? 'selected' : '' ?>>kg</option>
                                <option value="liter" <?= $product['unit'] == 'liter' ? 'selected' : '' ?>>liter</option>
                                <option value="botol" <?= $product['unit'] == 'botol' ? 'selected' : '' ?>>botol</option>
                                <option value="pack" <?= $product['unit'] == 'pack' ? 'selected' : '' ?>>pack</option>
                                <option value="box" <?= $product['unit'] == 'box' ? 'selected' : '' ?>>box</option>
                                <option value="lusin" <?= $product['unit'] == 'lusin' ? 'selected' : '' ?>>lusin</option>
                            </select>
                        </div>

                        <!-- Deskripsi -->
                        <div class="col-12">
                            <label for="description" class="form-label">Deskripsi <span class="text-muted">(opsional)</span></label>
                            <textarea class="form-control" id="description" name="description" rows="3" 
                                      placeholder="Deskripsi singkat produk..."><?= htmlspecialchars($product['description']) ?></textarea>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-check-lg me-1"></i>
                            <?= $is_edit ? 'Simpan Perubahan' : 'Simpan Produk' ?>
                        </button>
                        <a href="products.php" class="btn btn-outline-custom">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Info Panel -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Panduan
            </div>
            <div class="card-body" style="font-size:0.85rem;">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-success me-1"></i>
                        <strong>Nama Produk:</strong> Harus unik dan jelas
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-success me-1"></i>
                        <strong>Kategori:</strong> Gunakan kategori yang konsisten
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-success me-1"></i>
                        <strong>Harga Jual:</strong> Sebaiknya lebih besar dari harga beli
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-success me-1"></i>
                        <strong>Stok:</strong> <?= $is_edit ? 'Gunakan menu Stok Masuk/Keluar untuk mengubah stok' : 'Masukkan stok awal produk' ?>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
