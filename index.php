
<?php

// Mengatur URL utama project
define('BASE_URL', '/Lab10Web');

// Memanggil class Database dan Form
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';

// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mengambil alamat halaman yang sedang dibuka
$path = $_SERVER['PATH_INFO'] ?? '/';

// Jika PATH_INFO kosong, ambil alamat dari REQUEST_URI
if ($path === '/' || $path === '') {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $path = str_replace(BASE_URL, '', $uri);
}

// Membersihkan alamat URL
$path = trim($path, '/');

// Memisahkan alamat menjadi beberapa bagian
$segments = explode('/', $path);

// Menentukan module
$module = $segments[0] ?? 'artikel';

// Menentukan halaman
$page = $segments[1] ?? 'index';

// Membuat key routing
$key = $module . '/' . $page;

// Daftar halaman yang diperbolehkan
$routes = [

    // Module Artikel
    'artikel/index' => __DIR__ . '/module/artikel/index.php',
    'artikel/tambah' => __DIR__ . '/module/artikel/tambah.php',
    'artikel/ubah' => __DIR__ . '/module/artikel/ubah.php',
    'artikel/hapus' => __DIR__ . '/module/artikel/hapus.php',

    // Module Kategori
    'kategori/index' => __DIR__ . '/module/kategori/index.php',
    'kategori/tambah' => __DIR__ . '/module/kategori/tambah.php',
    'kategori/ubah' => __DIR__ . '/module/kategori/ubah.php',
    'kategori/hapus' => __DIR__ . '/module/kategori/hapus.php',

    // Module Demo OOP dan Form
    'demo/index' => __DIR__ . '/module/demo/index.php',

    // Module Users
    'users/index' => __DIR__ . '/module/users/index.php'

];

// Memeriksa apakah halaman tersedia
if (!isset($routes[$key])) {

    http_response_code(404);

    include __DIR__ . '/template/header.php';

    echo '<h2>404 - Modul atau halaman tidak ditemukan</h2>';

    include __DIR__ . '/template/footer.php';

    exit;
}

// Memanggil template header
include __DIR__ . '/template/header.php';

// Memanggil halaman sesuai routing
require $routes[$key];

// Memanggil template footer
include __DIR__ . '/template/footer.php';

?>
