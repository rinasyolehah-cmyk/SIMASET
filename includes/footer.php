    </main>

    <!-- Footer Aplikasi -->
    <footer class="bg-white border-top py-3 mt-auto">
        <div class="container text-center text-muted small">
            SIMASET &mdash; Sistem Manajemen Multi-Tabel Sederhana &bull; Skema Pemrogram Muda LSP Universitas IPWIJA
        </div>
    </footer>

    <!-- Bootstrap 5.3.2 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 11 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        /**
         * Handler konfirmasi hapus interaktif menggunakan SweetAlert2.
         * Dipicu oleh setiap tombol dengan class `.btn-hapus`.
         */
        document.querySelectorAll('.btn-hapus').forEach(function (button) {
            button.addEventListener('click', function () {
                const deleteUrl = this.getAttribute('data-url');
                const itemLabel = this.getAttribute('data-label') || 'data ini';

                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: 'Apakah Anda yakin ingin menghapus ' + itemLabel + '?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then(function (result) {
                    if (result.isConfirmed && deleteUrl) {
                        window.location.href = deleteUrl;
                    }
                });
            });
        });
    </script>

    <?php
    // Tampilkan notifikasi SweetAlert2 jika ada flash message di session
    $flashMessage = getFlash();
    if ($flashMessage !== null):
    ?>
    <script>
        Swal.fire({
            icon: <?= json_encode($flashMessage['icon']) ?>,
            title: <?= json_encode($flashMessage['title']) ?>,
            text: <?= json_encode($flashMessage['text']) ?>,
            confirmButtonColor: '#0d6efd'
        });
    </script>
    <?php endif; ?>
</body>
</html>
