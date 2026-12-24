<?php
// Endpoint daftar artikel: pencarian + pagination. Hanya mengirim JSON.
ini_set('display_errors', '0');

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function kirim($status, array $body)
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    kirim(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

// Validasi parameter dari browser
$keyword = $_GET['q'] ?? '';
if (!is_string($keyword)) {
    kirim(400, ['success' => false, 'message' => 'Parameter q tidak valid']);
}
$keyword = mb_substr(trim($keyword), 0, 100);

$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$page = ($page && $page > 0) ? $page : 1;
$perPage = 10;

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $hasil = (new Database())->searchArtikel($keyword, $page, $perPage);

    kirim(200, [
        'success'    => true,
        'data'       => $hasil['items'],
        'pagination' => $hasil['pagination'],
    ]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirim(500, ['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data.']);
}
