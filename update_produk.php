<?php
/**
 * update_produk.php
 * Halaman formulir ubah data Produk (Update - FR-P.3).
 * Menangani validasi harga/stok tidak negatif dan error ID tidak ditemukan.
 */

require_once __DIR__ . '/koneksi.php';

// Validasi parameter ID dari URL
$idRaw = $_GET['id'] ?? '';
if (!preg_match('/^[1-9]\d*$/', (string) $idRaw)) {
    setFlash('error', 'Parameter Tidak Valid!', 'ID produk tidak valid.');
    redirect('index.php');
}

$id     = (int) $idRaw;
$produk = $produkModel->getById($id);

// Tangani kasus ID tidak ditemukan di database
if ($produk === null) {
    setFlash('error', 'Data Tidak Ditemukan!', 'Data produk dengan ID ' . $id . ' tidak ditemukan.');
    redirect('index.php');
}

$errors     = [];
$namaProduk = (string) $produk['nama_produk'];
$harga      = (string) $produk['harga'];
$stock      = (string) $produk['stock'];

// Proses pembaruan data (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaProduk = $_POST['nama_produk'] ?? '';
    $harga      = $_POST['harga']       ?? '';
    $stock      = $_POST['stock']       ?? '';

    // Validasi input produk melalui model Produk
    $errors = $produkModel->validate($namaProduk, $harga, $stock);

    if (empty($errors)) {
        if ($produkModel->update($id, $namaProduk, (int) trim($harga), (int) trim($stock))) {
            setFlash('success', 'Berhasil!', 'Data produk berhasil diperbarui.');
            redirect('index.php');
        }

        $errors['general'] = 'Gagal memperbarui data produk di database.';
    }
}

$pageTitle = 'Edit Produk - SIMASET';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-warning-emphasis">
                    <i class="bi bi-pencil-square me-2"></i>Edit Data Produk (#<?= e($id) ?>)
                </h5>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($error s)): ?>
                    <div class="alert alert-danger" role="alert">
                        <strong>Validasi gagal:</strong> Periksa kembali input yang bertanda merah.
                    </div>
                <?php endif; ?>

                <form method="POST" action="update_produk.php?id=<?= e($id) ?>" novalidate>
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control <?= isset($errors['nama_produk']) ? 'is-invalid' : '' ?>"
                            id="nama_produk"
                            name="nama_produk"
                            maxlength="100"
                            value="<?= e($namaProduk) ?>">
                        <?php if (isset($errors['nama_produk'])): ?>
                            <div class="invalid-feedback"><?= e($errors['nama_produk']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            inputmode="numeric"
                            class="form-control <?= isset($errors['harga']) ? 'is-invalid' : '' ?>"
                            id="harga"
                            name="harga"
                            value="<?= e($harga) ?>">
                        <?php if (isset($errors['harga'])): ?>
                            <div class="invalid-feedback"><?= e($errors['harga']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label for="stock" class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            inputmode="numeric"
                            class="form-control <?= isset($errors['stock']) ? 'is-invalid' : '' ?>"
                            id="stock"
                            name="stock"
                            value="<?= e($stock) ?>">
                        <?php if (isset($errors['stock'])): ?>
                            <div class="invalid-feedback"><?= e($errors['stock']) ?></div>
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
