<?php
// Penghapusan hanya lewat POST agar tidak terpicu hanya dengan membuka link
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $db = new Database();
    $db->delete("artikel", (int) ($_POST["id"] ?? 0));
}
header("Location: " . BASE_URL . "/artikel/index");
exit;
