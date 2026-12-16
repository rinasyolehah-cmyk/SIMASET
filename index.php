<?php
/**
 * index.php
 * Halaman utama (Rekap Data) SIMASET.
 * Menampilkan daftar entitas Pengguna (tbl_pengguna) dan Produk (tbl_produk)
 * dalam tabel Bootstrap 5 responsif lengkap dengan tombol Tambah, Edit, dan Hapus (SweetAlert2).
 */

require_once __DIR__ . '/koneksi.php';

// Ukur waktu eksekusi query pembacaan data (verifikasi NFR-I.9: < 1 detik)
$startTime = microtime(true);

// Ambil seluruh data pengguna dan produk melalui model OOP
$daftarPengguna = $penggunaModel->getAll();
$daftarProduk   = $produkModel->getAll();

$queryTimeMs = round((microtime(true) - $startTime) * 1000, 2);

$pageTitle = 'Rekap Data - SIMASET';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Ringkasan Statistik -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small text-uppercase fw-semibold">Total Pengguna</div>
                    <div class="fs-3 fw-bold text-primary"><?= count($daftarPengguna) ?></div>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small text-uppercase fw-semibold">Total Produk</div>
                    <div class="fs-3 fw-bold text-success"><?= count($daftarProduk) ?></div>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-circle p-3">
                    <i class="bi bi-box-seam-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kartu 1: Daftar Pengguna -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0 fw-bold text-primary">
            <i class="bi bi-people me-2"></i>Daftar Pengguna
        </h5>
        <a href="create_pengguna.php" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus me-1"></i>Tambah Pengguna
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="8%" class="text-center">ID</th>
                        <th width="35%">Nama</th>
                        <th width="37%">Email</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($daftarPengguna) > 0): ?>
                        <?php foreach ($daftarPengguna as $row): ?>
                            <tr>
                                <td class="text-center"><?= e($row['id_pengguna']) ?></td>
                                <td><?= e($row['nama']) ?></td>
                                <td><?= e($row['email']) ?></td>
                                <td class="text-center text-nowrap">
                                    <a href="update_pengguna.php?id=<?= e($row['id_pengguna']) ?>" class="btn btn-warning btn-sm text-dark me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <button
                                        type="button"
                                        class="btn btn-danger btn-sm btn-hapus"
                                        data-url="delete.php?table=pengguna&amp;id=<?= e($row['id_pengguna']) ?>"
                                        data-label="pengguna &quot;<?= e($row['nama']) ?>&quot;">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-5 d-block mb-1"></i>
                                Tidak ada data pengguna.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Kartu 2: Daftar Produk -->
<div class="card shadow-sm mb-3">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0 fw-bold text-success">
            <i class="bi bi-box-seam me-2"></i>Daftar Produk
        </h5>
        <a href="create_produk.php" class="btn btn-success btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Produk
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="8%" class="text-center">ID</th>
                        <th width="36%">Nama Produk</th>
                        <th width="22%">Harga</th>
                        <th width="14%" class="text-center">Stok</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($daftarProduk) > 0): ?>
                        <?php foreach ($daftarProduk as $row): ?>
                            <tr>
                                <td class="text-center"><?= e($row['id_produk']) ?></td>
                                <td><?= e($row['nama_produk']) ?></td>
                                <td><?= e(formatRupiah((int) $row['harga'])) ?></td>
                                <td class="text-center">
                                    <span class="badge <?= (int) $row['stock'] > 0 ? 'bg-info text-dark' : 'bg-secondary' ?>">
                                        <?= e($row['stock']) ?>
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <a href="update_produk.php?id=<?= e($row['id_produk']) ?>" class="btn btn-warning btn-sm text-dark me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <button
                                        type="button"
                                        class="btn btn-danger btn-sm btn-hapus"
                                        data-url="delete.php?table=produk&amp;id=<?= e($row['id_produk']) ?>"
                                        data-label="produk &quot;<?= e($row['nama_produk']) ?>&quot;">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-5 d-block mb-1"></i>
                                Tidak ada data produk.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="text-end text-muted small">
    Waktu query database: <?= e($queryTimeMs) ?> ms
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
