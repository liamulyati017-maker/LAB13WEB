<?php
class Database
{
    private $conn;

    public function __construct()
    {
        $config = require __DIR__ . "/../config.php";
        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );
        $this->conn->set_charset("utf8mb4");
    }

    // ---------- CRUD (Praktikum 10) ----------

    public function getAll($table)
    {
        $result = $this->conn->query("SELECT * FROM `$table` ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function findById($table, $id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM `$table` WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    // Nama tabel dan kolom hanya boleh berasal dari kode, bukan dari input pengguna
    public function insert($table, array $data)
    {
        $kolom = implode(", ", array_keys($data));
        $tanda = implode(", ", array_fill(0, count($data), "?"));
        $stmt = $this->conn->prepare("INSERT INTO `$table` ($kolom) VALUES ($tanda)");
        // bind_param agar jalan juga di PHP sebelum 8.1
        $nilai = array_values($data);
        $stmt->bind_param(str_repeat("s", count($nilai)), ...$nilai);
        return $stmt->execute();
    }

    public function update($table, array $data, $id)
    {
        $set = implode(", ", array_map(fn($k) => "$k = ?", array_keys($data)));
        $stmt = $this->conn->prepare("UPDATE `$table` SET $set WHERE id = ?");
        $nilai = [...array_values($data), $id];
        $stmt->bind_param(str_repeat("s", count($nilai)), ...$nilai);
        return $stmt->execute();
    }

    public function delete($table, $id)
    {
        $stmt = $this->conn->prepare("DELETE FROM `$table` WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // ---------- Autentikasi (Praktikum 11) ----------

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    // ---------- Pagination dan pencarian (Praktikum 13) ----------

    // Mengembalikan data satu halaman + informasi halaman. Semua nilai lewat prepared statement.
    public function searchArtikel($keyword, $page, $perPage)
    {
        // Karakter khusus LIKE (% dan _) dianggap huruf biasa
        $like = "%" . str_replace(["|", "%", "_"], ["||", "|%", "|_"], $keyword) . "%";

        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ? ESCAPE '|'");
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $total = (int) $stmt->get_result()->fetch_assoc()["total"];
        $stmt->close();

        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, (int) $page), $totalPages); // halaman di luar rentang dikembalikan ke rentang
        $offset = ($page - 1) * $perPage;

        $stmt = $this->conn->prepare(
            "SELECT id, judul, isi FROM artikel WHERE judul LIKE ? ESCAPE '|' ORDER BY id DESC LIMIT ? OFFSET ?"
        );
        $stmt->bind_param("sii", $like, $perPage, $offset);
        $stmt->execute();
        $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return [
            "items" => $items,
            "pagination" => [
                "current_page" => $page,
                "per_page"     => $perPage,
                "total"        => $total,
                "total_pages"  => $totalPages,
            ],
        ];
    }
}
