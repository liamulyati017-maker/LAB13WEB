<?php
$pesan = "";
$judul = "";
$isi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } else {
        $db = new Database();
        $db->insert("artikel", ["judul" => $judul, "isi" => $isi]);
        header("Location: " . BASE_URL . "/artikel/index");
        exit;
    }
}
?>
<h2>Tambah Artikel</h2>
<?php if ($pesan !== ""): ?><p class="pesan"><?= e($pesan) ?></p><?php endif; ?>
<?php
$form = new Form("", "Simpan");
$form->addField("judul", "Judul", "text", $judul);
$form->addField("isi", "Isi", "textarea", $isi);
$form->displayForm();
