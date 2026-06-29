    </main><!-- /.content-area -->
</div><!-- /.main-wrapper -->

<!-- Footer -->
<footer class="main-footer">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <span>&copy; <?= date('Y') ?> <?= APP_NAME ?></span>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Custom JS -->
<script src="<?= BASE_URL ?>assets/js/script.js"></script>

<?php
// Tampilkan flash message jika ada
$flash = getFlash();
if ($flash): ?>
<script>
    Swal.fire({
        icon: '<?= $flash['type'] ?>',
        title: '<?= $flash['type'] === 'success' ? 'Berhasil!' : ($flash['type'] === 'error' ? 'Gagal!' : 'Info') ?>',
        text: '<?= addslashes($flash['message']) ?>',
        showConfirmButton: true,
        timer: 3000,
        timerProgressBar: true
    });
</script>
<?php endif; ?>

</body>
</html>
