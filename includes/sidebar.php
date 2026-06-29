<?php
// ============================================================
// SIDEBAR — Navigasi samping
// File: includes/sidebar.php
// ============================================================

// Tentukan halaman aktif dari nama file
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>

<!-- Sidebar Overlay (untuk mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-content">
        <!-- Sidebar Header -->
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <div class="brand-icon-lg">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                <div>
                    <h6 class="mb-0"><?= APP_NAME ?></h6>
                    <small class="text-muted">v<?= APP_VERSION ?></small>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="sidebar-nav">
            <div class="nav-section">
                <span class="nav-section-title">MENU UTAMA</span>
            </div>

            <a href="<?= BASE_URL ?>pages/dashboard.php" 
               class="nav-link-item <?= $current_page == 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>

            <a href="<?= BASE_URL ?>pages/products.php" 
               class="nav-link-item <?= $current_page == 'products' || $current_page == 'product_form' ? 'active' : '' ?>">
                <i class="bi bi-box-fill"></i>
                <span>Data Produk</span>
            </a>

            <div class="nav-section">
                <span class="nav-section-title">MANAJEMEN STOK</span>
            </div>

            <a href="<?= BASE_URL ?>pages/stock_in.php" 
               class="nav-link-item <?= $current_page == 'stock_in' ? 'active' : '' ?>">
                <i class="bi bi-arrow-down-circle-fill"></i>
                <span>Stok Masuk</span>
            </a>

            <a href="<?= BASE_URL ?>pages/stock_out.php" 
               class="nav-link-item <?= $current_page == 'stock_out' ? 'active' : '' ?>">
                <i class="bi bi-arrow-up-circle-fill"></i>
                <span>Stok Keluar</span>
            </a>

            <div class="nav-section">
                <span class="nav-section-title">TRANSAKSI</span>
            </div>

            <a href="<?= BASE_URL ?>pages/sales.php" 
               class="nav-link-item <?= $current_page == 'sales' || $current_page == 'sale_detail' ? 'active' : '' ?>">
                <i class="bi bi-cart-check-fill"></i>
                <span>Penjualan</span>
            </a>

            <a href="<?= BASE_URL ?>pages/reports.php" 
               class="nav-link-item <?= $current_page == 'reports' ? 'active' : '' ?>">
                <i class="bi bi-file-earmark-bar-graph-fill"></i>
                <span>Laporan</span>
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="sidebar-footer">
            <a href="#" onclick="confirmLogout()" class="nav-link-item logout-link">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>
</aside>

<!-- Content Area -->
<main class="content-area">
