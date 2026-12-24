<?php
$pesan = "";
$nama = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $pesan = $db->registerUser($nama, $email, $hash)
                    ? "Registrasi berhasil. Silakan login."
                    : "Registrasi gagal.";
            }
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<?php if ($pesan !== ""): ?><p class="pesan"><?= e($pesan) ?></p><?php endif; ?>
<form method="post">
    <label>Nama</label>
    <input type="text" name="nama" value="<?= e($nama) ?>" required>
    <label>Email</label>
    <input type="email" name="email" value="<?= e($email) ?>" required>
    <label>Password</label>
    <input type="password" name="password" minlength="8" required>
    <label>Konfirmasi Password</label>
    <input type="password" name="konfirmasi" minlength="8" required>
    <button type="submit">Daftar</button>
</form>
<p><a href="<?= BASE_URL ?>/auth/login">Sudah punya akun? Login</a></p>
