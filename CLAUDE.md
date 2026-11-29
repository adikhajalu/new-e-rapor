# E-Rapor (SMAK Padang)

PHP native (8.2) + MariaDB 10.4 + jQuery, berjalan di XAMPP. Aplikasi rapor Kurikulum Merdeka untuk SMK. Bahasa UI, komentar, dan pesan: Bahasa Indonesia.

Panduan lengkap (wajib dibaca sebelum mengubah kode): `docs/PANDUAN-PENGEMBANGAN.md`.

## Struktur

- `feature/*.php`: halaman UI (HTML + jQuery). URL bersih di `feature/.htaccess`.
- `proses/proses_<aksi>_<entitas>.php`: endpoint AJAX, satu aksi per file, selalu JSON `{isSuccessful, ret, msg, data}`.
- `includes/`: `session.php` (login + CSRF), `auth.php` (role), `db.php` (query), `response.php` (JSON), `penilaian.php` (jadwal penilaian, aturan kokurikuler), `include_script.js` (escape + CSRF + error AJAX), `sidebar_menu.php`, `header.php`.
- `koneksi/koneksi.php` membaca `koneksi/config.php` (tidak di-commit).
- `database/schema.sql` + `database/migrations/*.sql`.

## Aturan wajib

1. Endpoint & halaman: `include session.php` → `include koneksi.php` → `require_role('GURU'|'KESISWAAN'|'KURIKULUM'|'KEPSEK', ...)`. Admin selalu lolos. Data per kelas: `require_kelas_access($db_connect, $kelas, $tahun)`. Jangan baca role dari `$_POST`.
2. SQL: hanya `db_query` / `db_exec` / `db_fetch_all` / `db_fetch_one` / `db_count` dengan placeholder `?`. Tidak ada interpolasi variabel ke SQL; nama kolom dinamis harus di-whitelist.
3. Jangan `UPPER(kolom)` di WHERE/JOIN: collation `utf8mb4_general_ci` sudah case-insensitive dan UPPER mematikan indeks.
4. Render data di JS: `escapeHtml(x)` untuk teks/atribut, `escapeJsAttr(x)` untuk argumen string di `onclick`, `.text()` untuk isi satu elemen. Echo PHP: `htmlspecialchars()` ke HTML, `json_encode(..., JSON_HEX_*)` ke JS.
5. AJAX lewat `$.ajax` (token CSRF otomatis via `include_script.js`; halaman tanpa sidebar harus set `window.CSRF_TOKEN`).
6. Input: `$_POST['x'] ?? ''`; paginasi `max(1, (int) ($_POST['page'] ?? 1))`. Error DB → `error_log`, bukan ke browser.
7. Password: `password_hash` / `password_verify`. Tidak ada kredensial atau password baru yang di-hardcode.
8. Skema berubah → file baru di `database/migrations/` (idempoten).
9. Perubahan nilai/catatan rapor wajib `require_jadwal_penilaian()`. Template Excel: nilai teks ditulis dengan `setCellValueExplicit(..., TYPE_STRING)`.
10. Tampilan: pakai kelas tema di `assets/css/erapor-theme.css` (`er-act`, `er-status`, `btn-*`, token `var(--er-*)`) dan Tabler Icons; jangan menambah ikon PNG atau warna/sudut via `style="..."`.

## Verifikasi

- Lint: `C:/xampp/php/php.exe -l <file>`.
- Uji dengan beberapa role (Admin, Guru wali, Guru non-wali, Kesiswaan, Kurikulum), termasuk akses yang harus ditolak (403) dan request tanpa token CSRF (403 dengan ret "-419").
- Jangan menjalankan pengujian yang menulis data ke `db_erapor`; pakai salinan DB.
