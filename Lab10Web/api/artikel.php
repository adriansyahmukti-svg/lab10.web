<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$allowedMethods = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

if (!in_array($method, $allowedMethods, true)) {
    http_response_code(405);
    header('Allow: GET, POST, PUT, PATCH, DELETE');
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $db = new Database();

    // 1. GET: Mengambil seluruh artikel atau detail 1 artikel berdasarkan ?id=
    if ($method === 'GET') {
        if (isset($_GET['id'])) {
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if (!$id || $id < 1) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'ID tidak valid'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $artikel = $db->getArticleById($id);
            if (!$artikel) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Artikel tidak ditemukan'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            echo json_encode([
                'success' => true,
                'data' => $artikel
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $data = $db->getAllArticles();
        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Semua method tulis (POST, PUT, PATCH, DELETE) wajib autentikasi session & CSRF
    Auth::startSession();
    if (!Auth::check()) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $csrfHeader = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!Auth::verifyCsrfToken($csrfHeader)) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Token CSRF tidak valid atau hilang'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 2. POST: Menambahkan artikel baru
    if ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $insertId = $db->createArticle($judul, $isi);
        if ($insertId !== false) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id' => $insertId
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan artikel'
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // Validasi ID untuk PUT, PATCH, dan DELETE
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID tidak valid'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $existing = $db->getArticleById($id);
    if (!$existing) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Artikel tidak ditemukan'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 3. PUT / PATCH: Memperbarui artikel
    if ($method === 'PUT' || $method === 'PATCH') {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if ($method === 'PUT') {
            $judul = trim($input['judul'] ?? '');
            $isi = trim($input['isi'] ?? '');
            if ($judul === '' || $isi === '') {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Judul dan isi wajib diisi untuk metode PUT'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } else {
            // PATCH: mendukung pembaruan sebagian field
            $judul = array_key_exists('judul', $input) ? trim($input['judul']) : $existing['judul'];
            $isi = array_key_exists('isi', $input) ? trim($input['isi']) : $existing['isi'];
            if ($judul === '' || $isi === '') {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Judul dan isi tidak boleh kosong'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
        }

        $db->updateArticle($id, $judul, $isi);
        echo json_encode([
            'success' => true,
            'message' => 'Artikel berhasil diperbarui',
            'id' => $id
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 4. DELETE: Menghapus artikel
    if ($method === 'DELETE') {
        $affected = $db->deleteArticle($id);
        if ($affected > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil dihapus',
                'id' => $id
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Artikel gagal dihapus atau sudah tidak ada'
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ], JSON_UNESCAPED_UNICODE);
}
