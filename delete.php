<?php
/**
 * delete.php
 * Handler penghapusan data Pengguna dan Produk (Delete - FR-U.4 & FR-P.4).
 * Memvalidasi whitelist nama tabel ('pengguna' / 'produk') dan ID numerik
 * agar aman dari akses URL langsung tanpa parameter dan SQL Injection.
 */

require_once __DIR__ . '/koneksi.php';

// Ambil parameter dari query string
$table = $_GET['table'] ?? '';
$idRaw = $_GET['id']    ?? '';

// Whitelist tabel yang diizinkan untuk dihapus
$allowedTables = ['pengguna', 'produk'];

// Tangani akses langsung tanpa parameter atau parameter tidak valid
if (!in_array($table, $allowedTables, true) || !preg_match('/^[1-9]\d*$/', (string) $idRaw)) {
    setFlash('error', 'Akses Tidak Valid!', 'Parameter id atau table tidak lengkap atau tidak valid.');
    redirect('index.php');
}

$id = (int) $idRaw;

// Eksekusi penghapusan melalui model OOP sesuai tabel tujuan
if ($table === 'pengguna') {
    if ($penggunaModel->delete($id)) {
        setFlash('success', 'Berhasil Dihapus!', 'Data pengguna berhasil dihapus.');
    } else {
        setFlash('error', 'Gagal Menghapus!', 'Data pengguna tidak ditemukan atau sudah terhapus.');
    }
} elseif ($table === 'produk') {
    if ($produkModel->delete($id)) {
        setFlash('success', 'Berhasil Dihapus!', 'Data produk berhasil dihapus.');
    } else {
        setFlash('error', 'Gagal Menghapus!', 'Data produk tidak ditemukan atau sudah terhapus.');
    }
}

redirect('index.php');
