<?php
/**
 * update_pengguna.php
 * Halaman formulir ubah data Pengguna (Update - FR-U.3).
 * Menangani error ID tidak valid/tidak ditemukan dengan redirect ke index.php + SweetAlert Error.
 */

require_once __DIR__ . '/koneksi.php';

// Validasi parameter ID dari URL
$idRaw = $_GET['id'] ?? '';
if (!preg_match('/^[1-9]\d*$/', (string) $idRaw)) {
    setFlash('error', 'Parameter Tidak Valid!', 'ID pengguna tidak valid.');
    redirect('index.php');
}

$id       = (int) $idRaw;
$pengguna = $penggunaModel->getById($id);

// Tangani kasus ID tidak ditemukan di database (mis. update_pengguna.php?id=99999)
if ($pengguna === null) {
    setFlash('error', 'Data Tidak Ditemukan!', 'Data pengguna dengan ID ' . $id . ' tidak ditemukan.');
    redirect('index.php');
}

$errors = [];
$nama   = (string) $pengguna['nama'];
$email  = (string) $pengguna['email'];

// Proses pembaruan data (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = $_POST['nama']  ?? '';
    $email = $_POST['email'] ?? '';

    // Validasi input pengguna dengan mengecualikan ID milik sendiri
    $errors = $penggunaModel->validate($nama, $email, $id);

    if (empty($errors)) {
        if ($penggunaModel->update($id, $nama, $email)) {
            setFlash('success', 'Berhasil!', 'Data pengguna berhasil diperbarui.');
            redirect('index.php');
        }

        $errors['general'] = 'Gagal memperbarui data pengguna di database.';
    }
}

$pageTitle = 'Edit Pengguna - SIMASET';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-warning-emphasis">
                    <i class="bi bi-pencil-square me-2"></i>Edit Data Pengguna (#<?= e($id) ?>)
                </h5>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <strong>Validasi gagal:</strong> Periksa kembali input yang bertanda merah.
                    </div>
                <?php endif; ?>

                <form method="POST" action="update_pengguna.php?id=<?= e($id) ?>" novalidate>
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                            id="nama"
                            name="nama"
                            maxlength="100"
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
                            value="<?= e($email) ?>">
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-warning text-dark fw-semibold">
                            <i class="bi bi-save me-1"></i>Simpan Perubahan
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
