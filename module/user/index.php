<?php
$db = new Database();
$users = $db->getAll("users");
?>
<h2>Data User</h2>
<table>
    <tr><th>Nama</th><th>Email</th></tr>
    <?php foreach ($users as $u): ?>
    <tr><td><?= e($u["nama"]) ?></td><td><?= e($u["email"]) ?></td></tr>
    <?php endforeach; ?>
</table>
