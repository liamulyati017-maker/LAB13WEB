<?php
session_start([
    "cookie_httponly" => true,
    "cookie_samesite" => "Lax",
    "use_strict_mode" => true,
]);

// Alamat dasar project dideteksi otomatis, contoh: /Lab10Web/05_praktikum11_autentikasi
define("BASE_URL", rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/"));

require_once __DIR__ . "/helpers/functions.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/home/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "home";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

$routes = [
    "home/index"      => __DIR__ . "/module/home/index.php",
    "kontak/index"    => __DIR__ . "/module/kontak/index.php",
    "user/index"      => __DIR__ . "/module/user/index.php",
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index"    => __DIR__ . "/module/profil/index.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php",
];

$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

if (in_array($routeKey, ["admin/kelola", "user/index"], true)) {
    Auth::requireRole("admin");
}

// Modul dijalankan lebih dulu dan hasilnya ditampung (output buffer),
// sehingga header("Location: ...") di dalam modul tetap bisa dipakai.
ob_start();
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    require __DIR__ . "/template/404.php";
}
$content = ob_get_clean();

include __DIR__ . "/template/header.php";
echo $content;
include __DIR__ . "/template/footer.php";
