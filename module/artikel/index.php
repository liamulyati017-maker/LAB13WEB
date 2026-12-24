<h2>Daftar Artikel</h2>

<div id="artikel-app"
     data-api="<?= e(BASE_URL) ?>/api/artikel-list.php"
     data-base="<?= e(BASE_URL) ?>"
     data-login="<?= Auth::check() ? '1' : '0' ?>">

    <label for="keyword">Cari artikel</label>
    <input type="search" id="keyword" placeholder="Ketik judul artikel..." autocomplete="off">

    <p id="status" aria-live="polite"></p>
    <div id="article-list"></div>
    <nav id="pagination" aria-label="Navigasi halaman"></nav>
</div>

<script src="<?= e(BASE_URL) ?>/assets/js/artikel-list.js" defer></script>
