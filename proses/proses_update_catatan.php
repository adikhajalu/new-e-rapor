<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('GURU');

$v_jenis            = (string) ($_POST['jenis'] ?? '');
$v_nis              = (string) ($_POST['nis'] ?? '');
$v_kelas            = (string) ($_POST['kelas'] ?? '');
$v_tahun_pelajaran  = (string) ($_POST['tahunAjaran'] ?? '');
$v_semester         = (string) ($_POST['semester'] ?? '');
$v_catatan          = (string) ($_POST['catatan'] ?? '');

// Hanya wali kelas yang bersangkutan (atau Admin/Kurikulum).
require_kelas_access($db_connect, $v_kelas, $v_tahun_pelajaran);
// Perubahan hanya boleh selama jadwal penilaian dibuka (sama seperti tampilan).
require_jadwal_penilaian($db_connect, $v_tahun_pelajaran, $v_semester);

// Whitelist kolom yang boleh diubah.
$kolom = [
    'KOKURIKULER'        => 'KOKURIKULER',
    'CATATAN_WALI_KELAS' => 'CATATAN_WALI_KELAS',
    'LSP'                => 'STATUS_KOMPETENSI_LSP',
][$v_jenis] ?? null;

if ($kolom === null) {
    echo json_encode(["isSuccessful" => false, "ret" => "-1", "msg" => "Jenis data tidak dikenali."]);
    exit();
}

try {
    db_exec(
        $db_connect,
        "UPDATE tb_siswa SET $kolom = ?, TGL_UBAH = NOW(), PETUGAS_UBAH = ?
          WHERE NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ?",
        [$v_catatan, $session_user_id, $v_nis, $v_kelas, $v_tahun_pelajaran, $v_semester]
    );

    echo json_encode(["isSuccessful" => true, "ret" => "1", "msg" => "Berhasil ubah data."]);
} catch (mysqli_sql_exception $e) {
    echo json_encode(["isSuccessful" => false, "ret" => "-1", "msg" => "Gagal ubah data, silakan coba beberapa saat lagi."]);
    exit();
}
