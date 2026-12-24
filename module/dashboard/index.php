<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= e($user["nama"]) ?>.</p>
<p>Email: <?= e($user["email"]) ?></p>
<p>Role: <?= e($user["role"]) ?></p>
<a href="<?= BASE_URL ?>/auth/logout">Logout</a>
