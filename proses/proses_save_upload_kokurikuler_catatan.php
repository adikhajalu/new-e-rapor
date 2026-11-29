<?php
/*
 * Simpan hasil preview upload kokurikuler & catatan wali kelas (disimpan di sesi oleh
 * proses_preview_upload_kokurikuler_catatan.php) dalam satu transaksi.
 */
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('GURU');

const UPLOAD_KOK_KEDALUWARSA = 30 * 60;   // detik

$v_kelas    = trim((string) ($_POST['kelas'] ?? ''));
$v_tahun    = trim((string) ($_POST['tahunAjaran'] ?? ''));
$v_semester = trim((string) ($_POST['semester'] ?? ''));

$staging = $_SESSION['upload_kokurikuler'] ?? null;
if (!$staging || empty($staging['rows'])) {
    json_fail('Tidak ada data hasil preview untuk disimpan. Silakan upload dan preview file terlebih dahulu.');
}
if ($staging['kelas'] !== $v_kelas || $staging['tahun'] !== $v_tahun || $staging['semester'] !== $v_semester) {
    json_fail('Data preview tidak sesuai dengan kelas/semester yang sedang dibuka. Silakan preview ulang.');
}
if (time() - (int) $staging['dibuat'] > UPLOAD_KOK_KEDALUWARSA) {
    unset($_SESSION['upload_kokurikuler']);
    json_fail('Hasil preview sudah kedaluwarsa (lebih dari 30 menit). Silakan preview ulang.');
}

require_kelas_access($db_connect, $v_kelas, $v_tahun);
require_jadwal_penilaian($db_connect, $v_tahun, $v_semester);

$adaKokurikuler = (bool) $staging['adaKokurikuler'];

try {
    mysqli_begin_transaction($db_connect);

    foreach ($staging['rows'] as $nis => $row) {
        $nis = (string) $nis;

        // Kunci baris & pastikan belum diubah orang lain sejak preview.
        $cur = db_fetch_one(
            $db_connect,
            "SELECT KOKURIKULER, CATATAN_WALI_KELAS FROM tb_siswa
              WHERE NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ? FOR UPDATE",
            [$nis, $v_kelas, $v_tahun, $v_semester],
            MYSQLI_ASSOC
        );
        if ($cur === null) {
            throw new RuntimeException("Siswa dengan NIS $nis tidak lagi terdaftar di kelas ini.");
        }
        $berubahSejakPreview = normalisasi_teks_catatan($cur['CATATAN_WALI_KELAS']) !== $row['catatanLama']
            || ($adaKokurikuler && normalisasi_teks_catatan($cur['KOKURIKULER']) !== $row['kokurikulerLama']);
        if ($berubahSejakPreview) {
            throw new RuntimeException("Data siswa NIS $nis telah diubah setelah preview. Silakan preview ulang.");
        }

        if ($adaKokurikuler) {
            db_exec(
                $db_connect,
                "UPDATE tb_siswa SET KOKURIKULER = ?, CATATAN_WALI_KELAS = ?, TGL_UBAH = NOW(), PETUGAS_UBAH = ?
                  WHERE NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ?",
                [$row['kokurikuler'], $row['catatan'], $session_user_id, $nis, $v_kelas, $v_tahun, $v_semester]
            );
        } else {
            db_exec(
                $db_connect,
                "UPDATE tb_siswa SET CATATAN_WALI_KELAS = ?, TGL_UBAH = NOW(), PETUGAS_UBAH = ?
                  WHERE NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ?",
                [$row['catatan'], $session_user_id, $nis, $v_kelas, $v_tahun, $v_semester]
            );
        }
    }

    mysqli_commit($db_connect);
} catch (mysqli_sql_exception $e) {
    // (turunan RuntimeException -> harus ditangkap lebih dulu agar detail DB tidak bocor)
    mysqli_rollback($db_connect);
    error_log($e->getMessage());
    json_fail('Gagal menyimpan data, silakan coba beberapa saat lagi.');
} catch (RuntimeException $e) {
    mysqli_rollback($db_connect);
    unset($_SESSION['upload_kokurikuler']);
    json_fail($e->getMessage());
} catch (Throwable $e) {
    mysqli_rollback($db_connect);
    error_log($e->getMessage());
    json_fail('Gagal menyimpan data, silakan coba beberapa saat lagi.');
}

$jumlah = count($staging['rows']);
unset($_SESSION['upload_kokurikuler']);
json_success(['jumlah' => $jumlah], "Berhasil memperbarui kokurikuler/catatan wali kelas untuk $jumlah siswa.");
