# Lab10Web — Praktikum 10 PHP OOP dan Framework Modular

Project ini mencakup latihan class/object (Mobil, Mahasiswa, Produk), Form dinamis, Database MySQLi, CRUD artikel dan kategori, template bersama, front controller, routing whitelist, dan halaman 404.

## Kebutuhan
- XAMPP (Apache, MySQL/MariaDB) dan PHP 8.x
- Visual Studio Code
- Browser

## Instalasi
1. Ekstrak folder `Lab10Web` ke `C:\xampp\htdocs\`.
2. Buka XAMPP Control Panel, jalankan Apache dan MySQL.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab **Import**, pilih `database.sql` dari folder project, lalu klik **Import/Go**. Alternatif: buka tab SQL dan jalankan isi file tersebut.
5. Periksa `config.php`; default XAMPP biasanya host `localhost`, user `root`, password kosong, database `latihan_oop`.
6. Buka folder `C:\xampp\htdocs\Lab10Web` di VS Code.
7. Akses `http://localhost/Lab10Web/`. Untuk routing bersih, Apache harus mengaktifkan `mod_rewrite` dan mengizinkan `.htaccess` (AllowOverride All).

## Route
- `/artikel/index`, `/artikel/tambah`, `/artikel/ubah?id=1`
- `/kategori/index`, `/kategori/tambah`, `/kategori/ubah?id=1`
- `/demo` — demo Mobil, Mahasiswa, Produk dan seluruh jenis Form
- `/users` — latihan tabel users, insert, read, delete
- Route tidak terdaftar menghasilkan HTTP 404.

## Pengujian
1. Import SQL dan pastikan tabel `users`, `kategori`, `artikel` tersedia di phpMyAdmin.
2. Tambah, lihat, ubah, hapus artikel.
3. Tambah/ubah/hapus kategori; cek artikel yang memakai kategori terhapus tetap aman (kategori menjadi NULL).
4. Uji form demo: text, date, email, password, textarea, select, radio, checkbox.
5. Uji users dengan email valid, email tidak valid, dan email duplikat.
6. Akses `/Lab10Web/admin/rahasia` untuk memastikan 404.
7. Uji input berisi tanda kutip dan karakter HTML; output harus di-escape dan query memakai prepared statement.

## Catatan
Jika nama folder berbeda, sesuaikan `BASE_URL` di `index.php` dan `RewriteBase` di `.htaccess`. Pastikan MySQL aktif dan nama database/kolom sesuai. Lakukan screenshot hasil uji untuk laporan; screenshot harus diambil dari lingkungan lokal pengguna.
