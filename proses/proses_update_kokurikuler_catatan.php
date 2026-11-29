<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('GURU');
// Hanya wali kelas yang bersangkutan (atau Admin/Kurikulum).
require_kelas_access($db_connect, (string) ($_POST['kelas'] ?? ''), (string) ($_POST['tahunAjaran'] ?? ''));
// Perubahan hanya boleh selama jadwal penilaian dibuka (sama seperti tampilan).
require_jadwal_penilaian($db_connect, (string) ($_POST['tahunAjaran'] ?? ''), (string) ($_POST['semester'] ?? ''));

header('Content-Type: application/json');

$tahunAjaran = (string) ($_POST['tahunAjaran'] ?? '');
$kelas       = (string) ($_POST['kelas'] ?? '');
$semester    = (string) ($_POST['semester'] ?? '');
$dataSiswa   = json_decode($_POST['dataSiswa'] ?? '[]', true);

if($tahunAjaran === '' || $kelas === '' || $semester === '' || !is_array($dataSiswa) || count($dataSiswa) === 0) {
    echo json_encode([
        'isSuccessful' => false,
        'ret' => '-1',
        'msg' => 'Data untuk disimpan belum lengkap.'
    ]);
    exit();
}

try {
    mysqli_begin_transaction($db_connect);

    foreach($dataSiswa as $siswa) {
        $nis = (string) ($siswa['nis'] ?? '');
        if($nis === '') {
            throw new Exception('NIS siswa tidak ditemukan.');
        }

        $set    = ['CATATAN_WALI_KELAS = ?'];
        $params = [(string) ($siswa['catatanWaliKelas'] ?? '')];

        if(array_key_exists('kokurikuler', $siswa)) {
            array_unshift($set, 'KOKURIKULER = ?');
            array_unshift($params, (string) ($siswa['kokurikuler'] ?? ''));
        }

        if(array_key_exists('statusKompetensiLsp', $siswa)) {
            $set[]    = 'STATUS_KOMPETENSI_LSP = ?';
            $params[] = (string) ($siswa['statusKompetensiLsp'] ?? 'T');
        }

        $set[]  = 'TGL_UBAH = NOW()';
        $set[]  = 'PETUGAS_UBAH = ?';
        array_push($params, $session_user_id, $nis, $kelas, $tahunAjaran, $semester);

        db_exec(
            $db_connect,
            "UPDATE tb_siswa SET " . implode(', ', $set) . "
              WHERE NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ?",
            $params
        );
    }

    mysqli_commit($db_connect);

    echo json_encode([
        'isSuccessful' => true,
        'ret' => '1',
        'msg' => 'Data kokurikuler dan catatan berhasil disimpan.'
    ]);
} catch(Throwable $e) {
    mysqli_rollback($db_connect);
    error_log($e->getMessage());

    echo json_encode([
        'isSuccessful' => false,
        'ret' => '-1',
        'msg' => 'Gagal menyimpan data, silakan coba lagi.'
    ]);
}
