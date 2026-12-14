<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';

Auth::startSession();

$path = $_GET['path'] ?? 'dashboard/index';
$path = trim($path, '/');

$whitelist = [
    'dashboard/index',
    'artikel/index',
    'artikel/tambah',
    'artikel/ubah',
    'artikel/hapus',
    'artikel/api-demo',
    'auth/login',
    'auth/logout'
];

if (!in_array($path, $whitelist, true)) {
    http_response_code(404);
    include __DIR__ . '/template/header.php';
    echo "<h2>404 - Halaman Tidak Ditemukan</h2>";
    include __DIR__ . '/template/footer.php';
    exit;
}

$moduleFile = __DIR__ . '/module/' . $path . '.php';

if ($path === 'auth/logout') {
    include $moduleFile;
    exit;
}

include __DIR__ . '/template/header.php';
include $moduleFile;
include __DIR__ . '/template/footer.php';
