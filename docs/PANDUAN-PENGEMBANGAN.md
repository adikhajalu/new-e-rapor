# Panduan Pengembangan E-Rapor

Panduan ini untuk developer yang menambah atau mengubah fitur E-Rapor. Isinya: arsitektur, aturan keamanan yang **wajib** diikuti, template kode, dan checklist sebelum merilis perubahan.

> Ringkasnya: setiap endpoint wajib `require_role()`, semua query lewat `db_query()` / `db_fetch_*()` dengan `?`, semua data yang ditampilkan di HTML lewat `escapeHtml()` / `escapeJsAttr()`, dan AJAX cukup memakai `$.ajax` (token CSRF terkirim otomatis).

---

## 1. Arsitektur singkat

```
Browser (feature/*.php: HTML + jQuery)
   │  $.ajax POST  (+ header X-CSRF-Token otomatis)
   ▼
proses/proses_<aksi>_<entitas>.php
   ├─ includes/session.php   → wajib login, cek CSRF, paksa ganti password default
   ├─ koneksi/koneksi.php    → koneksi DB + includes/db.php + includes/response.php
   ├─ require_role(...)      → cek hak akses di server
   └─ db_query(... ?, [...]) → prepared statement
   ▼
JSON { isSuccessful, ret, msg, data, ... }
```

| Folder / file | Isi |
|---|---|
| `feature/` | Halaman UI. URL bersih diatur di `feature/.htaccess` (mis. `daftar_siswa` → `student_list.php`). |
| `proses/` | Endpoint AJAX, satu file per aksi. Selalu mengembalikan JSON. |
| `includes/session.php` | Wajib login, verifikasi CSRF untuk `proses/`, variabel `$session_*`. |
| `includes/auth.php` | `require_role()`, `has_role()`, `is_admin()`, `require_kelas_access()`, `require_nilai_mapel_access()`, CSRF. |
| `includes/db.php` | `db_query()`, `db_exec()`, `db_fetch_all()`, `db_fetch_one()`, `db_count()`. |
| `includes/response.php` | `json_success()`, `json_fail()`, `json_empty()`. |
| `includes/penilaian.php` | Aturan bisnis bersama: `jadwal_penilaian_terbuka()`, `require_jadwal_penilaian()`, `kelas_punya_kokurikuler()`, `normalisasi_teks_catatan()`. |
| `includes/include_script.js` | `escapeHtml()`, `escapeJsAttr()`, prefilter CSRF, penanganan 401/403 (termasuk token CSRF kedaluwarsa)/500. |
| `assets/css/erapor-theme.css` | Lapisan tema (warna, sudut membulat, tabel, tombol, ikon aksi, mode gelap). Dimuat setelah `style.css` template. |
| `includes/sidebar_menu.php` | Menu (tampilan saja, **bukan** pengaman) + `window.CSRF_TOKEN`. |
| `koneksi/config.php` | Kredensial DB lokal (tidak di-commit; salin dari `config.example.php`). |
| `database/schema.sql` | Skema awal. Perubahan skema berikutnya ada di `database/migrations/`. |

## 2. Role & hak akses

Role disimpan sebagai flag `Y/T` di `tb_user` dan dibaca dari sesi:

| Role | Konstanta | Modul |
|---|---|---|
| Admin | `ADMIN` | Semua (selalu lolos `require_role`) |
| Guru | `GURU` | Nilai mapel, Monitoring & Rapor (wali kelas) |
| Kesiswaan | `KESISWAAN` | Nilai ekstrakurikuler, absensi |
| Kurikulum | `KURIKULUM` | PKL, data master, pengguna, wali kelas, guru mapel, siswa |
| Kepala Sekolah | `KEPSEK` | Penanda tangan rapor |

Aturan:

- **Setiap** endpoint di `proses/` dan **setiap** halaman di `feature/` wajib memanggil `require_role(...)` tepat setelah include `session.php`. Menyembunyikan menu di `sidebar_menu.php` **bukan** pengaman.
- Jangan pernah membaca status/role dari request (`$_POST['statusAdmin']` dsb.). Pakai `is_admin()` / `has_role()`.
- Data milik kelas tertentu (rapor, catatan wali kelas) wajib dicek dengan `require_kelas_access($db_connect, $kelas, $tahunPelajaran)`: lolos untuk wali kelas tsb, Admin, dan Kurikulum.
- Nilai mata pelajaran (detail/tambah/ubah/hapus) wajib dicek dengan `require_nilai_mapel_access($db_connect, $idMapel, $kelas, $tahunPelajaran, $semester)`: lolos untuk Admin, guru pengampu mapel tsb di kelas itu, dan wali kelasnya (sama dengan cakupan daftar nilai). Saat merekam nilai, guru non-admin hanya boleh atas NIP-nya sendiri.
- Hanya Admin yang boleh membuat/mengubah/mereset akun Admin.

## 3. Database

### Query: selalu prepared statement

```php
// Benar
$rows = db_fetch_all($db_connect,
    "SELECT NIS, NAMA_SISWA FROM tb_siswa WHERE KELAS = ? AND TAHUN_PELAJARAN = ?",
    [$kelas, $tahun]);

// SALAH (SQL injection), jangan pernah:
mysqli_query($db_connect, "SELECT * FROM tb_siswa WHERE KELAS = '$kelas'");
```

| Fungsi | Hasil |
|---|---|
| `db_fetch_all($db, $sql, $params)` | array semua baris |
| `db_fetch_one($db, $sql, $params)` | satu baris atau `null` |
| `db_count($db, $sql, $params)` | integer dari kolom pertama |
| `db_query($db, $sql, $params)` | `mysqli_result` (SELECT) atau `true` (DML), kompatibel dengan `mysqli_fetch_array` |
| `db_exec($db, $sql, $params)` | `mysqli_stmt` (mis. untuk `affected_rows`) |

- Nilai `null` di parameter dikirim sebagai `NULL` SQL.
- Filter dinamis: susun potongan SQL berisi `?` bersama array parameternya, lalu gabungkan sesuai urutan:
  ```php
  $filter = ""; $filter_params = [];
  if ($nama !== "") { $filter .= " AND NAMA_SISWA LIKE CONCAT('%', ?, '%') "; $filter_params[] = $nama; }
  $rows = db_fetch_all($db_connect, "SELECT ... WHERE 1=1 $filter", $filter_params);
  ```
- Nama kolom/arah urut yang berasal dari input **wajib** di-whitelist (lihat `proses_update_catatan.php`), tidak boleh di-bind atau disisipkan langsung.
- Integer paginasi: `max(1, (int) ($_POST['page'] ?? 1))`.

### Jangan bungkus kolom dengan `UPPER()`

Semua kolom ber-collation `utf8mb4_general_ci`, jadi perbandingan **sudah** case-insensitive. `UPPER(KELAS) = UPPER(?)` hasilnya sama dengan `KELAS = ?` tetapi membuat indeks tidak terpakai (full scan). Tulis `KELAS = ?`. `UPPER(?)` boleh dipakai di `INSERT`/`UPDATE ... SET` untuk menormalkan data yang disimpan.

### Performa

- Hindari subquery per baris (`(SELECT ... WHERE X.ID = A.ID)` di `SELECT`) pada daftar besar; pakai `LEFT JOIN` ke primary/unique key.
- Untuk paginasi dengan `ROW_NUMBER()` pada tabel lebar, hitung nomor di kolom-kolom sempit lalu `JOIN` balik ke tabel untuk baris di halaman itu saja (contoh: `proses_get_score.php`).
- `ORDER BY` di dalam derived table tidak menjamin urutan hasil. Taruh `ORDER BY` di query paling luar dan akhiri dengan kolom unik (mis. `NIS`) agar urutan deterministik.
- Indeks yang tersedia: lihat `database/migrations/001_indeks_performa.sql`.

### Perubahan skema

Buat file baru `database/migrations/NNN_deskripsi.sql` yang aman dijalankan ulang (`IF NOT EXISTS`). Jangan mengubah file migrasi yang sudah dijalankan di server.

Kolom `NOT NULL` yang tidak diisi oleh `INSERT` wajib punya `DEFAULT`. Server dengan `sql_mode` ketat (`STRICT_TRANS_TABLES`, bawaan MySQL/MariaDB modern) menolak INSERT seperti itu; lihat `002_default_kolom_wajib.sql`.

## 4. Membuat endpoint baru (`proses/`)

```php
<?php
include '../includes/session.php';   // wajib login + cek CSRF
include '../koneksi/koneksi.php';    // DB + helper query + helper respons
require_role('KURIKULUM');           // siapa yang boleh (Admin selalu lolos)

$nis   = trim((string) ($_POST['nis'] ?? ''));
$kelas = trim((string) ($_POST['kelas'] ?? ''));

if ($nis === '' || $kelas === '') {
    json_fail('NIS dan kelas harus diisi.');
}

try {
    db_exec($db_connect,
        "UPDATE tb_siswa SET KETERANGAN = ?, TGL_UBAH = NOW(), PETUGAS_UBAH = ? WHERE NIS = ? AND KELAS = ?",
        [$_POST['keterangan'] ?? '', $session_user_id, $nis, $kelas]);
    json_success(null, 'Data berhasil disimpan.');
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());                      // detail hanya di log server
    json_fail($e->getCode() == 1062
        ? 'Data sudah ada.'
        : 'Gagal menyimpan data, silakan coba beberapa saat lagi.');
}
```

Ketentuan:

- Selalu baca input dengan nilai default: `$_POST['x'] ?? ''`.
- Jangan kirim pesan error database ke browser; catat dengan `error_log()`. Exception yang tidak tertangkap otomatis dijawab JSON standar (HTTP 500) oleh handler di `includes/db.php`.
- Jangan `var_dump` / `print_r` / `echo` selain JSON akhir.
- Simpan banyak baris yang saling terkait dalam transaksi (`mysqli_begin_transaction` / `mysqli_commit` / `mysqli_rollback`).

### Format respons JSON

| `ret` | Arti | Helper |
|---|---|---|
| `"1"` | sukses | `json_success($data, $msg, $extra)` |
| `"-2"` | sukses, data kosong | `json_empty()` |
| `"-1"` | gagal / validasi | `json_fail($msg)` |
| `"-401"` | sesi habis (HTTP 401) | otomatis (`session.php`) |
| `"-403"` | tidak berhak (HTTP 403) | `require_role()` |
| `"-419"` | token CSRF tidak valid (HTTP 403) | otomatis (`session.php`) |

Field tambahan untuk daftar berhalaman: `jml_page`, `jml_data`.

## 5. Membuat halaman baru (`feature/`)

```php
<?php
  include_once '../includes/session.php';
  require_role('KURIKULUM');
  include_once '../includes/sidebar_menu.php';   // juga memuat jQuery, include_script.js, CSRF token
  include_once '../includes/header.php';         // juga memuat secure-encrypt.js
?>
    <div class="pc-container"><div class="pc-content">
      ... markup ...
    </div></div>
    <script>
      function loadData() {
        $.ajax({
          url: "../proses/proses_get_contoh.php",
          type: "POST",
          data: { kelas: $("#kelas").val() },
          success: function (response) {
            var jdata = JSON.parse(response);
            var html = "";
            (jdata.data || []).forEach(function (row) {
              html += "<tr>"
                   +  "<td>" + escapeHtml(row.NAMA_SISWA) + "</td>"
                   +  "<td><a href='#' onclick='hapus(\"" + escapeJsAttr(row.NIS) + "\")'>Hapus</a></td>"
                   +  "</tr>";
            });
            $("#tb-data").html(html);
          }
        });
      }
    </script>
```

Aturan tampilan (anti-XSS):

| Konteks | Pakai |
|---|---|
| Isi elemen: `"<td>" + x + "</td>"` | `escapeHtml(x)` |
| Nilai atribut: `value='" + x + "'`, `data-id`, `id`, `title` | `escapeHtml(x)` |
| Argumen string di atribut event: `onclick='fn("` + x + `")'` | `escapeJsAttr(x)` |
| Template literal: `` `<td>${x}</td>` `` | `` `<td>${escapeHtml(x)}</td>` `` |
| Mengisi teks satu elemen | `$("#el").text(x)` (bukan `.html(x)`) |
| Echo PHP ke HTML | `<?= htmlspecialchars($x) ?>` |
| Echo PHP ke JavaScript | `var x = <?= json_encode($x, JSON_HEX_TAG\|JSON_HEX_APOS\|JSON_HEX_QUOT\|JSON_HEX_AMP) ?>;` |

- `escapeHtmlAttr()` **tidak** aman di dalam `onclick`; pakai `escapeJsAttr()`.
- Jangan menyisipkan nilai ke dalam atribut event tanpa tanda kutip string JS (`onclick='fn(` + x + `)'`); selalu bungkus dengan `"..."` lalu `escapeJsAttr`.
- Parameter antarhalaman `?datasent=` dienkripsi dengan key acak per sesi (`encryptJSON(obj, '<?=$session_key?>')`). Ini **penyamaran**, bukan pengaman: endpoint tetap wajib memeriksa hak akses atas data yang diminta.
- AJAX: cukup `$.ajax` (token CSRF ditempel otomatis oleh `include_script.js`). Jika halaman tidak memuat `sidebar_menu.php`, cetak `window.CSRF_TOKEN = <?= json_encode($session_csrf_token) ?>;` lalu muat `../includes/include_script.js` (lihat `print_rapor.php`).
- Halaman baru yang perlu URL bersih: tambahkan `RewriteRule` di `feature/.htaccess` dan menu di `includes/sidebar_menu.php`.

### Tampilan (tema)

Tampilan diatur oleh `assets/css/erapor-theme.css`, yang dimuat di `includes/sidebar_menu.php` dan `pages/login.php`. Gunakan kelas yang sudah ada; jangan menambah gambar ikon PNG atau warna/sudut lewat `style="..."`.

| Kebutuhan | Markup |
|---|---|
| Tombol aksi di tabel | `<a href='#' onclick='...'><span class='er-act er-act-edit' title='ubah'><i class='ti ti-pencil'></i></span></a>`. Varian: `er-act-delete` (`ti-trash`), `er-act-view` (`ti-eye`), `er-act-print` (`ti-printer`). |
| Status ya / tidak | `<span class='er-status er-status-yes' title='Aktif'><i class='ti ti-check'></i></span>`. Gunakan `er-status-no` untuk "tidak" yang netral, `er-status-bad` untuk "tidak" yang bermasalah (mis. Tidak Valid). |
| Ikon lain | Tabler Icons (tersedia offline): `<i class="ti ti-nama-ikon"></i>`. Ikon menu/sidebar memakai Feather (`data-feather`). |
| Tombol | `btn btn-primary` (aksi utama), `btn btn-outline-primary` (aksi sekunder), `btn btn-secondary` / `btn btn-warning` (tutup/batal), `btn btn-danger`, `btn btn-success`. |
| Tabel | `<div class="table-responsive"><table class="table table-hover">…` — tabel lebar otomatis menggulir di dalam kartu. |
| Warna | Pakai token CSS (`var(--er-primary)`, `var(--er-border)`, `var(--er-muted)`, dll.) agar ikut mode gelap. |

Font memakai Inter yang disimpan lokal (`assets/fonts/inter`), sehingga aplikasi tetap rapi tanpa koneksi internet.

### Pola halaman daftar (pencarian + paginasi)

Backend selalu mem-paginasi, termasuk saat filter/pencarian aktif (`jml_page` dihitung dari hasil filter). Satu-satunya pengecualian: pencarian per NIS di `proses_get_score.php` dan `proses_get_ekstrakurikuler_grade_list.php` mengembalikan semua baris karena dipakai modal per siswa.

Di frontend:

| Aksi pengguna | Yang dikirim |
|---|---|
| Klik **Cari** | `page = 1`, filter dari kolom pencarian |
| Ganti **halaman** | halaman terpilih, filter tetap (kolom pencarian **tidak** dikosongkan) |
| Ganti **jumlah baris** | `page = 1`, filter tetap |

Pasang satu handler untuk setiap kontrol. Jangan memakai selector gabungan `"#select-jml-per-page, #select-page"` bersamaan dengan handler `#select-jml-per-page` terpisah, karena satu perubahan akan memicu dua request. Contoh lengkap: `feature/student_list.php`.

## 6. Upload Excel (pola standar)

1. `download_template_*.php`: buat template (PhpSpreadsheet), wajib `require_role`.
2. `proses_preview_upload_*.php`: baca file (maks. 5 MB), validasi tiap baris, simpan ke tabel `*_temp` dengan `STATUS_VALID` (`Y`/`T`), `KETERANGAN`, dan `PETUGAS_REKAM = $session_user_id`.
3. Pengguna meninjau, menghapus baris tidak valid (`proses_delete_invalid_*_temp.php`).
4. `proses_save_upload_*.php`: tolak jika masih ada baris `T`; cek bentrok dengan data yang direkam pengguna lain; `INSERT ... SELECT` dari tabel temp milik pengguna itu saja.

Semua nilai dari sel Excel diperlakukan sebagai input tidak tepercaya (parameter `?`).

Di template, sel teks yang berasal dari DB/request ditulis dengan `setCellValueExplicit($sel, (string) $nilai, DataType::TYPE_STRING)`: mencegah isi berawalan `=` menjadi formula dan menjaga NIS/NIP berawalan `0` tetap utuh.

### Varian: pembaruan massal data yang sudah ada (staging di sesi)

Dipakai untuk **mengubah** kolom pada baris yang sudah ada, dengan data kecil per kelas. Contohnya kokurikuler dan catatan wali kelas di halaman Siswa Kelas Perwali:

| Langkah | File |
|---|---|
| Template berisi data saat ini + identitas kelas/tahun/semester | `feature/download_template_kokurikuler_catatan.php` |
| Preview: validasi, bandingkan dengan DB, simpan perubahan valid ke `$_SESSION` | `proses/proses_preview_upload_kokurikuler_catatan.php` |
| Simpan: ambil dari sesi, kunci baris (`FOR UPDATE`), tolak bila data berubah sejak preview, satu transaksi | `proses/proses_save_upload_kokurikuler_catatan.php` |

Aturan yang berlaku untuk varian ini:

- Hak akses diperiksa di **ketiga** langkah (`require_role` + `require_kelas_access`), begitu juga jadwal (`require_jadwal_penilaian`).
- Template menyimpan identitas kelas/tahun/semester. Preview menolak file milik kelas atau semester lain.
- Kolom dicari berdasarkan **judul** (bukan posisi), dan kolom yang tidak berlaku untuk kelas tsb (kokurikuler di kelas XIII) diabaikan.
- Isi template ditulis dengan `setCellValueExplicit(..., DataType::TYPE_STRING)`, sebab teks yang diawali `=`, `+`, atau `-` bisa berubah menjadi rumus Excel.
- Simpan hanya mungkin bila preview tanpa error, berlaku 30 menit, dan sesuai kelas yang sedang dibuka.
- Sel kosong berarti isi dihapus. Mengunggah template **lama** akan menimpa perubahan yang dibuat setelah template itu diunduh; preview menampilkan setiap perbedaan "lama → baru" sebelum disimpan.

> Catatan: template download lama (`download_template_*.php` lainnya) masih memakai `setCellValue` untuk nama siswa dsb. Saat menyentuh file tersebut, ganti dengan `setCellValueExplicit` untuk nilai teks dari database.

## 7. Akun & password

- Password disimpan dengan `password_hash()`. Password format lama (`hybridEncrypt`) otomatis dimigrasi saat pengguna berhasil login.
- Password default akun baru / hasil reset: `AUTH_DEFAULT_RESET_PASSWORD` (`includes/auth.php`). Pengguna dengan password ini dipaksa menggantinya sebelum bisa memakai fitur lain.
- Kebijakan password baru: 6–20 karakter, huruf besar, huruf kecil, angka, simbol (divalidasi di browser **dan** server).

## 8. Checklist sebelum merilis perubahan

- [ ] Endpoint/halaman baru memanggil `require_role()` dengan role yang tepat; akses data per kelas memakai `require_kelas_access()`.
- [ ] Tidak ada `mysqli_query` dengan string yang disusun dari variabel; semua nilai lewat `?`.
- [ ] Tidak ada `UPPER(kolom)` di `WHERE`/`JOIN`.
- [ ] Semua data yang dirender ke HTML lewat `escapeHtml` / `escapeJsAttr` / `.text()` / `htmlspecialchars`.
- [ ] Input dibaca dengan default (`?? ''`), integer di-cast.
- [ ] Tidak ada `var_dump`, `console.log`, atau kode yang dikomentari tertinggal.
- [ ] Respons memakai format JSON standar; error database hanya di log.
- [ ] Perubahan skema ada di `database/migrations/` baru.
- [ ] Diuji dengan akun beberapa role (Admin, Guru wali kelas, Guru non-wali, Kesiswaan, Kurikulum), termasuk mencoba akses yang **seharusnya ditolak**.

## 9. Konfigurasi & deployment

1. Salin `koneksi/config.example.php` → `koneksi/config.php`, isi kredensial user DB khusus (`database/create_app_user.sql`), jangan memakai `root`.
2. Jalankan migrasi yang belum dijalankan: `database/migrations/*.sql` (berurutan).
3. Di server produksi: `display_errors=Off` di `php.ini` (endpoint `proses/` sudah mematikannya sendiri).
4. Setelah rilis, pengguna yang sedang membuka aplikasi perlu me-refresh halaman sekali (token CSRF).

## 10. Catatan

- **Format JSON.** Endpoint lama menyusun respons secara manual (`$jsondata[...]` lalu `echo json_encode(...)`), tetapi bentuknya sudah sesuai standar di bagian 4. Kode lama tidak perlu diubah hanya untuk berpindah ke helper. Gunakan `json_success()` / `json_fail()` / `json_empty()` untuk endpoint baru, atau saat sebuah endpoint lama memang sedang dirombak.
- **Filter saat berpindah halaman.** Filter dibaca dari kolom pencarian pada saat halaman diganti. Jika pengguna mengubah isi kolom pencarian tanpa menekan Cari lalu berpindah halaman, filter baru langsung ikut terpakai.
