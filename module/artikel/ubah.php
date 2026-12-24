<?php
$db = new Database();
$id = (int) ($_GET["id"] ?? 0);
$data = $db->findById("artikel", $id);

if (!$data) {
    http_response_code(404);
    require __DIR__ . "/../../template/404.php";
    return;
}

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data["judul"] = trim($_POST["judul"] ?? "");
    $data["isi"] = trim($_POST["isi"] ?? "");

    if ($data["judul"] === "" || $data["isi"] === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } else {
        $db->update("artikel", ["judul" => $data["judul"], "isi" => $data["isi"]], $id);
        header("Location: " . BASE_URL . "/artikel/index");
        exit;
    }
}
?>
<h2>Ubah Artikel</h2>
<?php if ($pesan !== ""): ?><p class="pesan"><?= e($pesan) ?></p><?php endif; ?>
<?php
$form = new Form("", "Perbarui");
$form->addField("judul", "Judul", "text", $data["judul"]);
$form->addField("isi", "Isi", "textarea", $data["isi"]);
$form->displayForm();
