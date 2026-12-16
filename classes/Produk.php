<?php
/**
 * Class Produk
 * Mengelola validasi dan operasi CRUD untuk tabel `tbl_produk`.
 * Seluruh operasi DML menggunakan Prepared Statements (NFR-S.1) untuk mencegah SQL Injection.
 */
class Produk
{
    /** @var mysqli Koneksi aktif database */
    private mysqli $conn;

    /** @var string Nama tabel entitas produk */
    private string $table = 'tbl_produk';

    /**
     * Konstruktor Produk.
     *
     * @param mysqli $conn Koneksi aktif MySQLi
     */
    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    /**
     * Mengambil seluruh data produk diurutkan dari ID terbaru (DESC).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = "SELECT id_produk, nama_produk, harga, stock FROM {$this->table} ORDER BY id_produk DESC";
        $result = $this->conn->query($sql);

        if (!$result) {
            return [];
        }

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * Mengambil satu data produk berdasarkan ID menggunakan Prepared Statement.
     *
     * @param int $id ID produk
     * @return array<string, mixed>|null
     */
    public function getById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT id_produk, nama_produk, harga, stock FROM {$this->table} WHERE id_produk = ? LIMIT 1");
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        return $data ?: null;
    }

    /**
     * Memvalidasi input form produk (nama wajib, harga & stock wajib angka bulat >= 0).
     *
     * @param string $namaProduk Nama produk
     * @param string $harga      Input harga (string mentah dari form)
     * @param string $stock      Input stock (string mentah dari form)
     * @return array<string, string> Daftar error per field (kosong jika valid)
     */
    public function validate(string $namaProduk, string $harga, string $stock): array
    {
        $errors = [];
        $namaClean  = trim($namaProduk);
        $hargaClean = trim($harga);
        $stockClean = trim($stock);

        // Validasi Nama Produk
        if ($namaClean === '') {
            $errors['nama_produk'] = 'Nama produk wajib diisi.';
        } elseif (mb_strlen($namaClean) > 100) {
            $errors['nama_produk'] = 'Nama produk maksimal 100 karakter.';
        }

        // Validasi Harga (harus bilangan bulat numerik dan >= 0)
        if ($hargaClean === '') {
            $errors['harga'] = 'Harga wajib diisi.';
        } elseif (!preg_match('/^-?\d+$/', $hargaClean)) {
            $errors['harga'] = 'Harga harus berupa angka bulat yang valid.';
        } elseif ((int) $hargaClean < 0) {
            $errors['harga'] = 'Harga tidak boleh negatif (minimal 0).';
        }

        // Validasi Stock (harus bilangan bulat numerik dan >= 0)
        if ($stockClean === '') {
            $errors['stock'] = 'Stok wajib diisi.';
        } elseif (!preg_match('/^-?\d+$/', $stockClean)) {
            $errors['stock'] = 'Stok harus berupa angka bulat yang valid.';
        } elseif ((int) $stockClean < 0) {
            $errors['stock'] = 'Stok tidak boleh negatif (stok >= 0).';
        }

        return $errors;
    }

    /**
     * Menyimpan data produk baru ke database menggunakan Prepared Statement.
     *
     * @param string $namaProduk Nama produk
     * @param int    $harga      Harga produk
     * @param int    $stock      Jumlah stok produk
     * @return bool
     */
    public function create(string $namaProduk, int $harga, int $stock): bool
    {
        $namaClean = trim($namaProduk);

        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (nama_produk, harga, stock) VALUES (?, ?, ?)");
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('sii', $namaClean, $harga, $stock);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    /**
     * Memperbarui data produk berdasarkan ID menggunakan Prepared Statement.
     *
     * @param int    $id         ID produk
     * @param string $namaProduk Nama produk baru
     * @param int    $harga      Harga baru
     * @param int    $stock      Stok baru
     * @return bool
     */
    public function update(int $id, string $namaProduk, int $harga, int $stock): bool
    {
        $namaClean = trim($namaProduk);

        $stmt = $this->conn->prepare("UPDATE {$this->table} SET nama_produk = ?, harga = ?, stock = ? WHERE id_produk = ?");
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('siii', $namaClean, $harga, $stock, $id);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    /**
     * Menghapus data produk berdasarkan ID menggunakan Prepared Statement.
     *
     * @param int $id ID produk
     * @return bool
     */
    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id_produk = ?");
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('i', $id);
        $success = $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        return $success && $affected > 0;
    }
}
