<?php
/**
 * koneksi.php
 * File bootstrap utama aplikasi SIMASET:
 * - Memulai sesi PHP untuk flash notification (SweetAlert2)
 * - Memuat kelas OOP Database, Pengguna, dan Produk
 * - Menyediakan objek koneksi $conn serta fungsi helper terstruktur (e, setFlash, getFlash, formatRupiah, redirect)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Muat kelas-kelas OOP
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Pengguna.php';
require_once __DIR__ . '/classes/Produk.php';

// Inisialisasi koneksi database melalui kelas Database
$database = new Database();
$conn     = $database->getConnection();

// Inisialisasi model entitas
$penggunaModel = new Pengguna($conn);
$produkModel   = new Produk($conn);

/**
 * Helper sanitasi output HTML untuk mencegah serangan XSS.
 *
 * @param mixed $string Nilai yang akan ditampilkan di HTML
 * @return string
 */
function e($string): string
{
    return htmlspecialchars((string) ($string ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Menyimpan pesan notifikasi sementara (flash message) ke session untuk ditampilkan via SweetAlert2.
 *
 * @param string $icon  Tipe ikon SweetAlert2 ('success', 'error', 'warning', 'info')
 * @param string $title Judul notifikasi
 * @param string $text  Isi pesan notifikasi
 * @return void
 */
function setFlash(string $icon, string $title, string $text): void
{
    $_SESSION['flash'] = [
        'icon'  => $icon,
        'title' => $title,
        'text'  => $text,
    ];
}

/**
 * Mengambil dan langsung menghapus flash message dari session.
 *
 * @return array<string, string>|null
 */
function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

/**
 * Memformat angka integer menjadi format mata uang Rupiah.
 *
 * @param int $nominal Nilai rupiah
 * @return string
 */
function formatRupiah(int $nominal): string
{
    return 'Rp ' . number_format($nominal, 0, ',', '.');
}

/**
 * Melakukan pengalihan halaman (HTTP Redirect) dan menghentikan eksekusi skrip.
 *
 * @param string $url Tujuan halaman
 * @return void
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}
