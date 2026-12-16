<?php
/**
 * create_pengguna.php
 * Halaman formulir tambah data Pengguna (Create - FR-U.2).
 * Melakukan validasi sisi server dan menyimpan data via Prepared Statement.
 */

require_once __DIR__ . '/koneksi.php';

$errors = [];
$nama   = '';
$email  = '';

// Proses pengiriman formulir (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = $_POST['nama']  ?? '';
    $email = $_POST['email'] ?? '';

    // Validasi input pengguna melalui model Pengguna
    $errors = $penggunaModel->validate($nama, $email);

    if (empty($errors)) {
        if ($penggunaModel->create($nama, $email)) {
            setFlash('success', 'Berhasil!', 'Data pengguna berhasil ditambahkan.');
            redirect('index.php');
        }

        $errors['general'] = 'Gagal menyimpan data pengguna ke database.';
    }
}

$pageTitle = 'Tambah Pengguna - SIMASET';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-person-plus me-2"></i>Tambah Data Pengguna
                </h5>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <strong>Validasi gagal:</strong> Periksa kembali input yang bertanda merah.
                    </div>
                <?php endif; ?>

                <form method="POST" action="create_pengguna.php" novalidate>
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                            id="nama"
                            name="nama"
                            maxlength="100"
                            placeholder="Masukkan nama pengguna"
                            value="<?= e($nama) ?>">
                        <?php if (isset($errors['nama'])): ?>
                            <div class="invalid-feedback"><?= e($errors['nama']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input
                            type="email"
                            class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                            id="email"
                            name="email"
                            maxlength="100"
                            placeholder="contoh: nama@ipwija.ac.id"
                            value="<?= e($email) ?>">
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php if (!empty($errors)): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Validasi Gagal',
        text: <?= json_encode(implode(' ', array_values($errors))) ?>,
        confirmButtonColor: '#dc3545'
    });
</script>
<?php endif; ?>
