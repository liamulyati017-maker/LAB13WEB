<?php
// Token CSRF hanya dibuat untuk pengguna yang sudah login
if (Auth::check() && empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}
?>
<h2>Demo API (Fetch)</h2>

<?php if (!Auth::check()): ?>
    <p class="pesan">Anda belum login. Data bisa dibaca, tetapi menyimpan akan ditolak (401).</p>
<?php endif; ?>

<div id="app-api"
     data-api="<?= e(BASE_URL) ?>/api/artikel.php"
     data-csrf="<?= Auth::check() ? e($_SESSION["csrf"]) : "" ?>">

    <form id="form-artikel">
        <input type="hidden" id="id">
        <label for="judul">Judul</label>
        <input type="text" id="judul" maxlength="200" required>
        <label for="isi">Isi</label>
        <textarea id="isi" rows="4" required></textarea>
        <button type="submit" id="btn-simpan">Simpan Artikel</button>
        <button type="button" id="btn-batal" class="secondary" hidden>Batal</button>
    </form>
    <p id="pesan-api" aria-live="polite"></p>

    <h3>Daftar Artikel dari API</h3>
    <div id="daftar-artikel" aria-live="polite">Data akan dimuat...</div>
</div>

<script src="<?= e(BASE_URL) ?>/assets/js/artikel-api.js" defer></script>
