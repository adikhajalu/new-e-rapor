<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('GURU');

$v_id_mapel         = ($_POST['idMapel'] ?? '');
$v_nis              = ($_POST['nis'] ?? '');
$v_kelas            = ($_POST['kelas'] ?? '');
$v_tahunAjaran   = ($_POST['tahunAjaran'] ?? '');
$v_semester         = ($_POST['semester'] ?? '');
require_nilai_mapel_access($db_connect, $v_id_mapel, $v_kelas, $v_tahunAjaran, $v_semester);
require_jadwal_penilaian($db_connect, $v_tahunAjaran, $v_semester);
$query              = "DELETE FROM tb_penilaian WHERE ID_MAPEL = ? AND NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ? "; $query_params = [$v_id_mapel, $v_nis, $v_kelas, $v_tahunAjaran, $v_semester];
$db_ext             = db_query($db_connect, $query, $query_params);

if($db_ext == true)
{
    $jsondata["isSuccessful"]   = true;
    $jsondata["ret"]            = "1";
    $jsondata["msg"]            = "Berhasil hapus data.";
    echo json_encode($jsondata);

} else {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal hapus data, silakan coba beberapa saat lagi.";
    echo json_encode($jsondata);
}


?>
