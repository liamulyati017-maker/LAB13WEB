<?php
// Endpoint REST API artikel: hanya mengirim JSON, tanpa template HTML
ini_set('display_errors', '0');

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function respond(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function fail(int $status, string $message): never
{
    respond($status, ['success' => false, 'message' => $message]);
}

function validId(): int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!$id) {
        fail(400, 'ID tidak valid');
    }
    return $id;
}

function articleInput(): array
{
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        fail(400, 'Body harus berupa JSON yang valid');
    }
    $judul = is_string($input['judul'] ?? null) ? trim($input['judul']) : '';
    $isi   = is_string($input['isi'] ?? null) ? trim($input['isi']) : '';

    if ($judul === '' || $isi === '') {
        fail(400, 'Judul dan isi wajib diisi');
    }
    if (mb_strlen($judul) > 200) {
        fail(400, 'Judul maksimal 200 karakter');
    }
    return [$judul, $isi];
}

$method = $_SERVER['REQUEST_METHOD'];

if (!in_array($method, ['GET', 'POST', 'PUT', 'DELETE'], true)) {
    header('Allow: GET, POST, PUT, DELETE');
    fail(405, 'Method tidak diizinkan');
}

try {
    // Operasi tulis: wajib login, otorisasi, dan token CSRF
    if ($method !== 'GET') {
        session_start([
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
            'use_strict_mode' => true,
        ]);
        if (!Auth::check()) {
            fail(401, 'Silakan login terlebih dahulu');
        }
        if (!hash_equals($_SESSION['csrf'] ?? '', $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '') || empty($_SESSION['csrf'])) {
            fail(403, 'Token CSRF tidak valid, muat ulang halaman');
        }
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db = new Database();

    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                $row = $db->findById('artikel', validId());
                $row ? respond(200, ['success' => true, 'data' => $row])
                     : fail(404, 'Artikel tidak ditemukan');
            }
            respond(200, ['success' => true, 'data' => $db->getAll('artikel')]);

        case 'POST':
            [$judul, $isi] = articleInput();
            if (!$db->insert('artikel', ['judul' => $judul, 'isi' => $isi])) {
                fail(500, 'Gagal menyimpan artikel');
            }
            respond(201, ['success' => true, 'message' => 'Artikel berhasil ditambahkan']);

        case 'PUT':
            $id = validId();
            [$judul, $isi] = articleInput();
            if (!$db->findById('artikel', $id)) {
                fail(404, 'Artikel tidak ditemukan');
            }
            $db->update('artikel', ['judul' => $judul, 'isi' => $isi], $id);
            respond(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui']);

        case 'DELETE':
            $id = validId();
            if (!$db->findById('artikel', $id)) {
                fail(404, 'Artikel tidak ditemukan');
            }
            $db->delete('artikel', $id);
            respond(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    fail(500, 'Terjadi kesalahan pada server');
}
