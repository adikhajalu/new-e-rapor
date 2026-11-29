<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('GURU');
// Hanya wali kelas yang bersangkutan (atau Admin/Kurikulum).
require_kelas_access($db_connect, (string) ($_POST['kelas'] ?? ''), (string) ($_POST['tahunPelajaran'] ?? ''));

$v_tahun_pelajaran          = (string) ($_POST['tahunPelajaran'] ?? '');
$v_kelas                    = (string) ($_POST['kelas'] ?? '');
$v_semester                 = (string) ($_POST['semester'] ?? '');
$v_status_admin             = is_admin() ? 'Y' : 'T'; // dari sesi, bukan dari request


$query_list     = "SELECT B.*, CASE WHEN (SELECT COUNT(1) FROM tb_jadwal_penilaian XX WHERE CURDATE() BETWEEN TGL_AWAL AND TGL_AKHIR AND XX.TAHUN_PELAJARAN = ? AND XX.SEMESTER = ?) > 0 THEN 'Y' ELSE 'T' END STATUS_BOLEH_UBAH FROM(
                    SELECT ROW_NUMBER() OVER (ORDER BY A.NAMA_SISWA, A.NIS) AS NOMOR, 
                           A.* FROM 
                           (
                                SELECT X.*, (SELECT COUNT(1) FROM tb_penilaian X1 WHERE X1.NIS = X.NIS AND X1.TAHUN_PELAJARAN = ? AND X1.KELAS = ? AND X1.SEMESTER = ?) AS JML_MAPEL,
                                       (SELECT COUNT(1) FROM tb_penilaian_exr X2 WHERE X2.NIS = X.NIS AND X2.TAHUN_PELAJARAN = ? AND X2.KELAS = ? AND X2.SEMESTER = ?) AS JML_ESKUL,
                                       NVL((SELECT (SAKIT+IZIN+TANPA_KETERANGAN) FROM tb_absensi_siswa X3 WHERE X3.NIS = X.NIS AND X3.TAHUN_PELAJARAN = ? AND X3.KELAS = ? AND X3.SEMESTER = ?), 0) AS JML_TIDAK_HADIR
                                FROM tb_siswa X
                                WHERE   1=1 AND X.TAHUN_PELAJARAN = ? AND X.KELAS = ? AND X.SEMESTER = ?
                                ORDER BY X.NAMA_SISWA
                           ) A 
                    ) B"; $query_list_params = [$v_tahun_pelajaran, $v_semester, $v_tahun_pelajaran, $v_kelas, $v_semester, $v_tahun_pelajaran, $v_kelas, $v_semester, $v_tahun_pelajaran, $v_kelas, $v_semester, $v_tahun_pelajaran, $v_kelas, $v_semester];
$db_ext         = db_query($db_connect, $query_list, $query_list_params);

if(mysqli_num_rows($db_ext) > 0){
    while ($data = mysqli_fetch_array($db_ext)) 
    {
        $jdata[] = $data;
    }

    $jsondata["isSuccessful"]   = true;
    $jsondata["ret"]            = "1";
    $jsondata["data"]           = $jdata;
    $jsondata["msg"]            = "Sukses.";
    echo json_encode($jsondata);

} else {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal memuat data, silakan coba beberapa saat lagi.";
    echo json_encode($jsondata);
}


?>


