<?php
/**
 * create_produk.php
 * Halaman formulir tambah data Produk (Create - FR-P.2).
 * Memvalidasi nama produk, harga (numerik >= 0), dan stok (numerik >= 0) via Prepared Statement.
 */

require_once __DIR__ . '/koneksi.php';

$errors     = [];
$namaProduk = '';
$harga      = '';
$stock      = '';

// Proses pengiriman formulir (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaProduk = $_POST['nama_produk'] ?? '';
    $harga      = $_POST['harga']       ?? '';
    $stock      = $_POST['stock']       ?? '';

    // Validasi input produk melalui model Produk
    $errors = $produkModel->validate($namaProduk, $harga, $stock);

    if (empty($errors)) {
        if ($produkModel->create($namaProduk, (int) trim($harga), (int) trim($stock))) {
            setFlash('success', 'Berhasil!', 'Data produk berhasil ditambahkan.');
            redirect('index.php');
        }

        $errors['general'] = 'Gagal menyimpan data produk ke database.';
    }
}

$pageTitle = 'Tambah Produk - SIMASET';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-success">
                    <i class="bi bi-plus-square me-2"></i>Tambah Data Produk
                </h5>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <strong>Validasi gagal:</strong> Periksa kembali input yang bertanda merah.
                    </div>
                <?php endif; ?>

                <form method="POST" action="create_produk.php" novalidate>
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control <?= isset($errors['nama_produk']) ? 'is-invalid' : '' ?>"
                            id="nama_produk"
                            name="nama_produk"
                            maxlength="100"
                            placeholder="Contoh: Cushion Foundation"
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
                            placeholder="Contoh: 10000000"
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
                            placeholder="Contoh: 5"
                            value="<?= e($stock) ?>">
                        <?php if (isset($errors['stock'])): ?>
                            <div class="invalid-feedback"><?= e($errors['stock']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save me-1"></i>Simpan Produk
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
