<?php
/*
 * Preview upload Excel kokurikuler & catatan wali kelas (per kelas/semester).
 *
 * Membaca template dari download_template_kokurikuler_catatan.php, memvalidasi setiap baris,
 * membandingkan dengan data saat ini, lalu menyimpan perubahan yang valid di SESI
 * (bukan tabel temp) untuk disimpan oleh proses_save_upload_kokurikuler_catatan.php.
 */
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('GURU');
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\RichText\RichText;

const UPLOAD_KOK_MAX_BYTES = 2 * 1024 * 1024;
const UPLOAD_KOK_MAX_ROWS  = 500;
const UPLOAD_KOK_MAX_LEN   = 4000;   // panjang kolom KOKURIKULER / CATATAN_WALI_KELAS

$v_kelas    = trim((string) ($_POST['kelas'] ?? ''));
$v_tahun    = trim((string) ($_POST['tahunAjaran'] ?? ''));
$v_semester = trim((string) ($_POST['semester'] ?? ''));

// Hapus hasil preview sebelumnya untuk kelas ini (apa pun hasil preview kali ini).
unset($_SESSION['upload_kokurikuler']);

if ($v_kelas === '' || $v_tahun === '' || !in_array($v_semester, ['Gasal', 'Genap'], true)) {
    json_fail('Kelas, tahun ajaran, dan semester harus diisi.');
}
require_kelas_access($db_connect, $v_kelas, $v_tahun);
require_jadwal_penilaian($db_connect, $v_tahun, $v_semester);

// ---------- File ----------
$file = $_FILES['file_excel'] ?? null;
if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
    json_fail('File belum dipilih atau gagal diunggah.');
}
if ($file['size'] > UPLOAD_KOK_MAX_BYTES) {
    json_fail('Ukuran file melebihi 2 MB.');
}
if (strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION)) !== 'xlsx') {
    json_fail('Format file harus .xlsx (gunakan template yang diunduh dari halaman ini).');
}

try {
    $reader = IOFactory::createReader('Xlsx');
    $reader->setReadDataOnly(true);
    $sheet = $reader->load($file['tmp_name'])->getSheet(0);
} catch (Throwable $e) {
    error_log($e->getMessage());
    json_fail('File tidak dapat dibaca. Pastikan file adalah template Excel (.xlsx) yang valid.');
}

$cellText = static function ($sheet, string $coord): string {
    $v = $sheet->getCell($coord)->getValue();
    if ($v instanceof RichText) {
        $v = $v->getPlainText();
    }
    return normalisasi_teks_catatan(is_bool($v) ? ($v ? 'TRUE' : 'FALSE') : $v);
};

// ---------- Identitas template harus sama dengan kelas yang dibuka ----------
$fileKelas    = $cellText($sheet, 'C2');
$fileTahun    = $cellText($sheet, 'C3');
$fileSemester = $cellText($sheet, 'C4');
if (strcasecmp($fileKelas, $v_kelas) !== 0 || $fileTahun !== $v_tahun || strcasecmp($fileSemester, $v_semester) !== 0) {
    json_fail("Template ini untuk Kelas \"$fileKelas\", Tahun Pelajaran \"$fileTahun\", Semester \"$fileSemester\". "
            . "Halaman yang sedang dibuka: Kelas $v_kelas, Tahun Pelajaran $v_tahun, Semester $v_semester. "
            . "Silakan unduh template dari halaman kelas & semester yang sesuai.");
}

// ---------- Cari baris header & posisi kolom berdasarkan nama ----------
$adaKokurikuler = kelas_punya_kokurikuler($v_kelas);
$headerRow = null; $cols = [];
$highestCol = min(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($sheet->getHighestColumn()), 20);
for ($r = 1; $r <= 15 && $headerRow === null; $r++) {
    for ($c = 1; $c <= $highestCol; $c++) {
        $coord = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($c) . $r;
        if (strtoupper($cellText($sheet, $coord)) === 'NIS') { $headerRow = $r; break; }
    }
}
if ($headerRow !== null) {
    for ($c = 1; $c <= $highestCol; $c++) {
        $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($c);
        $cols[strtoupper($cellText($sheet, $col . $headerRow))] = $col;
    }
}
$wajib = ['NIS', 'CATATAN WALI KELAS'];
if ($adaKokurikuler) {
    $wajib[] = 'KOKURIKULER';
}
foreach ($wajib as $h) {
    if (!isset($cols[$h])) {
        json_fail("Kolom \"$h\" tidak ditemukan. Gunakan template yang diunduh dari halaman ini tanpa mengubah judul kolom.");
    }
}

// ---------- Data siswa kelas ini ----------
$siswaDb = [];
foreach (db_fetch_all(
    $db_connect,
    "SELECT NIS, NAMA_SISWA, KOKURIKULER, CATATAN_WALI_KELAS
       FROM tb_siswa WHERE TAHUN_PELAJARAN = ? AND KELAS = ? AND SEMESTER = ?",
    [$v_tahun, $v_kelas, $v_semester],
    MYSQLI_ASSOC
) as $s) {
    $siswaDb[(string) $s['NIS']] = $s;
}

// ---------- Validasi per baris ----------
$rows = []; $staged = []; $seen = [];
$jmlUbah = 0; $jmlSama = 0; $jmlError = 0;
$lastRow = (int) $sheet->getHighestDataRow();

if ($lastRow - $headerRow > UPLOAD_KOK_MAX_ROWS) {
    json_fail('Jumlah baris melebihi batas ' . UPLOAD_KOK_MAX_ROWS . '.');
}

for ($r = $headerRow + 1; $r <= $lastRow; $r++) {
    $nis = $cellText($sheet, $cols['NIS'] . $r);
    $kok = $adaKokurikuler ? $cellText($sheet, $cols['KOKURIKULER'] . $r) : '';
    $cat = $cellText($sheet, $cols['CATATAN WALI KELAS'] . $r);
    if ($nis === '' && $kok === '' && $cat === '') {
        continue;   // baris kosong
    }

    $item = ['baris' => $r, 'nis' => $nis, 'nama' => '', 'kokurikulerLama' => '', 'kokurikulerBaru' => $kok,
             'catatanLama' => '', 'catatanBaru' => $cat, 'status' => 'ERROR', 'keterangan' => ''];
    $err = [];

    if ($nis === '') {
        $err[] = 'NIS kosong.';
    } elseif (!isset($siswaDb[$nis])) {
        $err[] = "NIS tidak terdaftar di kelas $v_kelas ($v_tahun, $v_semester).";
    } elseif (isset($seen[$nis])) {
        $err[] = "NIS ganda (sudah ada di baris {$seen[$nis]}).";
    }
    if (mb_strlen($kok) > UPLOAD_KOK_MAX_LEN) $err[] = 'Kokurikuler melebihi ' . UPLOAD_KOK_MAX_LEN . ' karakter.';
    if (mb_strlen($cat) > UPLOAD_KOK_MAX_LEN) $err[] = 'Catatan wali kelas melebihi ' . UPLOAD_KOK_MAX_LEN . ' karakter.';

    if ($nis !== '' && isset($siswaDb[$nis])) {
        $db = $siswaDb[$nis];
        $item['nama']            = $db['NAMA_SISWA'];
        $item['kokurikulerLama'] = normalisasi_teks_catatan($db['KOKURIKULER']);
        $item['catatanLama']     = normalisasi_teks_catatan($db['CATATAN_WALI_KELAS']);
        if (!isset($seen[$nis])) $seen[$nis] = $r;
    }

    if ($err) {
        $item['keterangan'] = implode(' ', $err);
        $jmlError++;
    } else {
        $berubah = ($adaKokurikuler && $kok !== $item['kokurikulerLama']) || $cat !== $item['catatanLama'];
        if ($berubah) {
            $item['status'] = 'UBAH';
            $jmlUbah++;
            $staged[$nis] = [
                'kokurikuler'     => $kok,
                'catatan'         => $cat,
                'kokurikulerLama' => $item['kokurikulerLama'],
                'catatanLama'     => $item['catatanLama'],
            ];
        } else {
            $item['status'] = 'SAMA';
            $jmlSama++;
        }
    }
    $rows[] = $item;
}

$tidakAdaDiFile = array_values(array_diff(array_keys($siswaDb), array_keys($seen)));

if (count($rows) === 0) {
    json_fail('Tidak ada data siswa pada file.');
}

// Simpan ke sesi hanya bila tidak ada error dan ada perubahan.
if ($jmlError === 0 && $jmlUbah > 0) {
    $_SESSION['upload_kokurikuler'] = [
        'kelas'          => $v_kelas,
        'tahun'          => $v_tahun,
        'semester'       => $v_semester,
        'adaKokurikuler' => $adaKokurikuler,
        'dibuat'         => time(),
        'rows'           => $staged,
    ];
}

if ($jmlError > 0) {
    $msg = "Ditemukan $jmlError baris bermasalah. Perbaiki file lalu upload ulang.";
} elseif ($jmlUbah === 0) {
    $msg = 'Tidak ada perubahan dibanding data saat ini.';
} else {
    $msg = "$jmlUbah siswa akan diperbarui. Periksa perubahan lalu tekan Simpan.";
}

json_success($rows, $msg, ['ringkasan' => [
    'total'          => count($rows),
    'ubah'           => $jmlUbah,
    'sama'           => $jmlSama,
    'error'          => $jmlError,
    'tidakAdaDiFile' => count($tidakAdaDiFile),
    'adaKokurikuler' => $adaKokurikuler,
    'bisaSimpan'     => $jmlError === 0 && $jmlUbah > 0,
]]);
