<?php
// ============================================================
// HEADER — Bagian atas setiap halaman
// File: includes/header.php
// ============================================================
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= APP_FULL_NAME ?> - Solusi digital untuk mengelola inventaris dan penjualan UMKM">
    <title><?= isset($page_title) ? $page_title . ' — ' . APP_NAME : APP_NAME ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-main fixed-top">
    <div class="container-fluid">
        <!-- Toggle Sidebar Button -->
        <button class="btn btn-link sidebar-toggle me-2" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>

        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center" href="<?= BASE_URL ?>pages/dashboard.php">
            <div class="brand-icon me-2">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <span class="brand-text"><?= APP_NAME ?></span>
        </a>

        <!-- Right side -->
        <div class="ms-auto d-flex align-items-center">
            <!-- Date/Time -->
            <div class="navbar-datetime d-none d-md-flex align-items-center me-3">
                <i class="bi bi-calendar3 me-1"></i>
                <span><?= formatTanggal(date('Y-m-d')) ?></span>
            </div>

            <!-- User dropdown -->
            <div class="dropdown">
                <button class="btn user-dropdown dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <div class="user-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <span class="d-none d-md-inline"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <span class="dropdown-item-text">
                            <small class="text-muted">Login sebagai</small><br>
                            <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></strong>
                        </span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="#" onclick="confirmLogout()">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Main wrapper -->
<div class="main-wrapper">
