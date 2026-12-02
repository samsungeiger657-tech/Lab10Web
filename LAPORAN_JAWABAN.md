# Jawaban Pertanyaan Pemahaman — Praktikum 10

1. **Class dan object:** Class adalah cetak biru; object adalah instance yang dibuat dari class. Contoh `class Mobil {}` lalu `$mobilA = new Mobil();`.
2. **Constructor:** `__construct()` menginisialisasi object dan otomatis dijalankan saat object dibuat dengan `new`.
3. **Visibility:** `public` dapat diakses dari luar class; `private` hanya di class itu; `protected` di class dan turunannya.
4. **$this:** Referensi ke object yang sedang menjalankan method, digunakan misalnya `$this->warna`.
5. **Class library tidak langsung menghasilkan halaman:** File library mendefinisikan class/fungsi untuk dipakai file lain; halaman hanya muncul ketika kode aplikasi memanggil method atau menghasilkan output.
6. **Alur Form:** Muat `Form.php` dengan `require_once`, buat object `Form`, tambahkan field melalui `addField()`, lalu panggil `displayForm()`.
7. **Database:** Mengelola koneksi dan operasi query/select/insert/update/delete agar akses data terpusat.
8. **Pisah konfigurasi:** Agar pengaturan koneksi mudah diubah tanpa mengedit class, menjaga pemisahan tanggung jawab, dan menghindari penyebaran kredensial.
9. **Module dan template:** Module berisi fitur/halaman aplikasi; template berisi layout bersama seperti header, sidebar, footer.
10. **Front controller:** Satu gerbang masuk yang membaca request, menentukan route, lalu memuat modul yang sesuai.
11. **.htaccess:** Apache rewrite URL yang bukan file/folder nyata ke `index.php`, sehingga router dapat memproses path.
12. **Whitelist route:** Membatasi halaman yang boleh dipanggil, mencegah URL memilih file sembarang dan mengurangi risiko akses file tak direncanakan.
13. **SQL injection:** Input berbahaya dapat mengubah struktur SQL jika digabung langsung. Prepared statement memisahkan query dan nilai input.
14. **Alur request:** Browser mengirim request → Apache/.htaccess meneruskan → `index.php` memetakan route → template dan modul dipanggil → HTML dikirim ke browser.

## Latihan 1 — Class dan Object
`class/Mahasiswa.php` memuat property private `nim`, `nama`, `programStudi`, constructor, `tampilkanData()`, dan `ubahProgramStudi()`. Halaman `/demo` membuat tiga object berbeda; perubahan program studi object kedua tidak mengubah object lainnya.

## Latihan 2 — Form
`class/Form.php` mendukung text, date, email, password, textarea, select, radio, checkbox; field dapat diberi `required` dan default. Halaman demo menguji semua tipe. Data yang ditampilkan kembali di-escape dengan `htmlspecialchars`.

## Latihan 3 — Database
`class/Database.php` menyediakan koneksi, baca users, insert dan delete dengan prepared statement, serta CRUD artikel/kategori. Form users memvalidasi nama dan email dan menampilkan status operasi. Input tidak boleh digabung langsung ke SQL karena berisiko SQL injection.

## Pengayaan
- **Produk:** class dengan property private, constructor, `ubahHarga()`, `tambahStok()`, `tampilkanInfo()`.
- **Form artikel:** judul, kategori, status, tag, isi; validasi sisi server dan nilai tetap dipertahankan saat validasi gagal.
- **Database:** operasi artikel dan kategori memakai prepared statement; input kutip/karakter khusus aman sebagai parameter dan output di-escape.
- **Routing/template:** kategori memiliki index/tambah/ubah, menu sidebar, whitelist; route invalid menampilkan 404.

## Kendala umum
- Class not found: cek path `require_once` dan `__DIR__`.
- Koneksi gagal: hidupkan MySQL, periksa `config.php`.
- Unknown table: import `database.sql` dan cocokkan nama tabel.
- Rewrite tidak berfungsi: aktifkan `mod_rewrite`, `AllowOverride All`, sesuaikan `RewriteBase`.
