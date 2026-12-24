# Praktikum 13: Testing, Debugging, Evaluasi Performa dan Usability

Nama  : Lia Mulyati
NIM   : 312510167
Kelas : I251D

Lanjutan project Praktikum 12, ditambah pencarian dan pagination AJAX pada Daftar Artikel.

## Cara Menjalankan
1. Salin folder `Lab13Web` ke `C:\xampp\htdocs`.
2. Nyalakan Apache dan MySQL.
3. Database sama dengan sebelumnya (`latihan_oop`). Jika belum ada, import `database.sql`.
4. Buka `http://localhost/Lab13Web/artikel/index`.

Jika nama folder diganti, ubah `RewriteBase` di `.htaccess`.

## Fitur Baru
| File | Fungsi |
|---|---|
| `api/artikel-list.php` | Endpoint JSON: parameter `q` (kata kunci) dan `page`, 10 data per halaman |
| `assets/js/artikel-list.js` | Fetch, debounce 350 ms, tabel, tombol Sebelumnya/Berikutnya |
| `class/Database.php` | Method `searchArtikel()` dengan prepared statement, LIMIT dan OFFSET |
| `module/artikel/index.php` | Halaman Daftar Artikel dengan kotak pencarian |

Contoh respons `GET api/artikel-list.php?q=php&page=1`:

    {"success":true,"data":[{"id":"3","judul":"...","isi":"..."}],
     "pagination":{"current_page":1,"per_page":10,"total":1,"total_pages":1}}

## Laporan
Tabel test case, hasil uji, temuan, performa, dan usability ada di laporan Praktikum 13.
