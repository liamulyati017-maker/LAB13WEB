<?php
require_once __DIR__ . '/../class/Auth.php';
?>

<nav>
    <a href="<?= BASE_URL ?>/home/index">Home</a>
    <a href="<?= BASE_URL ?>/kontak/index">Kontak</a>
<?php if (\Auth::check()): ?>
    <a href="<?= BASE_URL ?>/dashboard/index">Dashboard</a>
    <a href="<?= BASE_URL ?>/artikel/index">Daftar Artikel</a>
    <a href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a>
    <a href="<?= BASE_URL ?>/profil/index">Profil</a>
    <?php if (\Auth::user()["role"] === "admin"): ?>
        <a href="<?= BASE_URL ?>/admin/kelola">Kelola Pengguna</a>
        <a href="<?= BASE_URL ?>/user/index">Data User</a>
    <?php endif; ?>
    <a href="<?= BASE_URL ?>/auth/logout">Logout</a>
<?php else: ?>
    <a href="<?= BASE_URL ?>/artikel/index">Daftar Artikel</a>
    <a href="<?= BASE_URL ?>/auth/login">Login</a>
    <a href="<?= BASE_URL ?>/auth/register">Registrasi</a>
<?php endif; ?>
    <a href="<?= BASE_URL ?>/artikel/api-demo">Demo API (Fetch)</a>
</nav>
