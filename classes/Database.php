<?php
/**
 * Class Database
 * Mengelola koneksi ke basis data MySQL/MariaDB menggunakan MySQLi (OOP).
 * Memenuhi unit kompetensi J.620100.018.02 (OOP) & J.620100.021.02 (Akses Basis Data).
 */
class Database
{
    /** @var string Alamat host server database */
    private string $host;

    /** @var string Username database */
    private string $user;

    /** @var string Password database */
    private string $pass;

    /** @var string Nama database yang digunakan */
    private string $dbName;

    /** @var int Port TCP server MySQL */
    private int $port;

    /** @var mysqli Objek koneksi aktif MySQLi */
    private mysqli $conn;

    /**
     * Konstruktor Database.
     * Secara default memakai kredensial Laragon (localhost, root, tanpa password, db_simaset),
     * dan mendukung override melalui environment variable jika diperlukan.
     */
    public function __construct(
        ?string $host = null,
        ?string $user = null,
        ?string $pass = null,
        ?string $dbName = null,
        ?int $port = null
    ) {
        $this->host   = $host   ?? (getenv('SIMASET_DB_HOST') ?: 'localhost');
        $this->user   = $user   ?? (getenv('SIMASET_DB_USER') ?: 'root');
        $this->pass   = $pass   ?? (getenv('SIMASET_DB_PASS') !== false ? (string) getenv('SIMASET_DB_PASS') : '');
        $this->dbName = $dbName ?? (getenv('SIMASET_DB_NAME') ?: 'db_simaset');
        $this->port   = $port   ?? (int) (getenv('SIMASET_DB_PORT') ?: 3306);

        // Nonaktifkan exception mentah MySQLi agar pesan error bisa ditangani ramah
        mysqli_report(MYSQLI_REPORT_OFF);

        // Inisialisasi koneksi MySQLi
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbName, $this->port);

        if ($this->conn->connect_error) {
            die('Koneksi database gagal: ' . htmlspecialchars($this->conn->connect_error, ENT_QUOTES, 'UTF-8'));
        }

        // Pastikan encoding UTF-8 untuk mendukung karakter khusus secara aman
        $this->conn->set_charset('utf8mb4');
    }

    /**
     * Mengembalikan objek koneksi MySQLi yang aktif.
     *
     * @return mysqli
     */
    public function getConnection(): mysqli
    {
        return $this->conn;
    }

    /**
     * Menutup koneksi database secara eksplisit.
     *
     * @return void
     */
    public function close(): void
    {
        if (isset($this->conn)) {
            $this->conn->close();
        }
    }
}
