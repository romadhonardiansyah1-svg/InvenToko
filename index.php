<?php
// ============================================================
// ENTRY POINT — Redirect ke login atau dashboard
// File: index.php
// ============================================================

require_once __DIR__ . '/config/app.php';

// Jika sudah login, ke dashboard. Jika belum, ke login.
if (isset($_SESSION['user_id'])) {
    header('Location: pages/dashboard.php');
} else {
    header('Location: pages/login.php');
}
exit();
