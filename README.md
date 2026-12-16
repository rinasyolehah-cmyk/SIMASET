# SIMASET: Sistem Manajemen Multi-Tabel Sederhana

Aplikasi web CRUD ini dibuat untuk Ujikom BNSP Skema Pemrogram Muda di LSP Universitas IPWIJA. Aplikasi mengelola dua tabel di database `db_simasetcontoh`, yaitu `tbl_pengguna` dan `tbl_produk`, memakai PHP Native dengan kelas OOP ringan, MySQL/MariaDB (`mysqli`), Bootstrap 5.3.2, dan SweetAlert2 11.

## Yang sudah dikerjakan

- Operasi tambah, tampil, ubah, dan hapus untuk `tbl_pengguna` (`id_pengguna`, `nama`, `email`) dan `tbl_produk` (`id_produk`, `nama_produk`, `harga`, `stock`) pada halaman terpisah.
- Validasi input di sisi server: kolom wajib tidak boleh kosong, email dicek format dan duplikasinya, sedangkan harga dan stok harus berupa bilangan bulat minimal 0.
- Query DML memakai Prepared Statements (`mysqli`), output HTML disanitasi lewat fungsi `e()` untuk mencegah XSS, dan `delete.php` memvalidasi whitelist nama tabel serta ID numerik.
- Tampilan responsif memakai Bootstrap 5, menampilkan pesan kosong saat tabel belum berisi data, serta memakai SweetAlert2 untuk konfirmasi hapus dan notifikasi hasil proses.
- Seluruh 17 skenario uji Black-Box dari Dokumen Kebutuhan Perangkat Lunak sudah dites secara lokal dan lulus.

## Struktur file

- `database.sql`: skema `db_simasetcontoh` (`tbl_pengguna`, `tbl_produk`) dan 4 data awal.
- `koneksi.php`: inisialisasi sesi, koneksi database, serta helper `e()`, `setFlash()`, `getFlash()`, `formatRupiah()`, dan `redirect()`.
- `classes/Database.php`, `classes/Pengguna.php`, `classes/Produk.php`: kelas koneksi dan operasi CRUD dengan Prepared Statements.
- `includes/header.php`, `includes/footer.php`: layout Bootstrap 5.3.2, SweetAlert2 11, dan skrip konfirmasi hapus.
- `index.php`, `create_pengguna.php`, `update_pengguna.php`, `create_produk.php`, `update_produk.php`, `delete.php`: halaman rekap data, formulir tambah dan ubah, serta proses hapus.

## Menjalankan di Laragon atau XAMPP

Kredensial default di `classes/Database.php` memakai host `localhost`, user `root`, password kosong, dan database `db_simasetcontoh` (bisa dioverride lewat environment variable `SIMASET_DB_*`).

Di Laragon:
1. Salin folder `simaset` ke `C:\laragon\www\simaset`.
2. Klik Start All di Laragon, buka phpMyAdmin, lalu impor file `database.sql`.
3. Buka `http://localhost/simaset/` di browser.

Di XAMPP:
1. Salin folder `simaset` ke `C:\xampp\htdocs\simaset`.
2. Nyalakan Apache dan MySQL di XAMPP Control Panel, buka `http://localhost/phpmyadmin`, lalu impor file `database.sql`.
3. Buka `http://localhost/simaset/` di browser.

## Menjalankan lokal dengan Docker dan PHP

1. Jalankan container MariaDB di port 3306:
   ```powershell
   docker run -d --name simaset-mysql -e MARIADB_ALLOW_EMPTY_ROOT_PASSWORD=1 -p 3306:3306 mariadb:11
   ```
2. Tunggu container siap, buka akses TCP untuk user `root`, lalu impor `database.sql` dari folder `simaset`:
   ```powershell
   docker exec simaset-mysql mariadb -u root -e "CREATE USER IF NOT EXISTS 'root'@'%' IDENTIFIED BY ''; GRANT ALL PRIVILEGES ON *.* TO 'root'@'%' WITH GRANT OPTION; FLUSH PRIVILEGES;"
   Get-Content database.sql -Raw | docker exec -i simaset-mysql mariadb -u root
   ```
3. Jalankan server bawaan PHP dari folder `simaset`:
   ```powershell
   php -S 127.0.0.1:8080
   ```
4. Buka `http://127.0.0.1:8080/index.php` di browser.

Setelah komputer restart, nyalakan ulang container dengan `docker start simaset-mysql`, lalu jalankan lagi `php -S 127.0.0.1:8080`.
