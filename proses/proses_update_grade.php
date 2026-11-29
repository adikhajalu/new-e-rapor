<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KESISWAAN');

$v_id_ekstrakurikuler   = (string) ($_POST['idEkstrakurikuler'] ?? '');
$v_nis                  = (string) ($_POST['nis'] ?? '');
$v_kelas                = (string) ($_POST['kelas'] ?? '');
$v_tahun_pelajaran      = (string) ($_POST['tahunAjaran'] ?? '');
$v_semester             = (string) ($_POST['semester'] ?? '');
$v_nilai_akhir          = (string) ($_POST['nilaiAkhir'] ?? '');
$v_filter               = " AND ID_EKSTRAKURIKULER = ? AND NIS = ? AND KELAS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ? "; $v_filter_params = [$v_id_ekstrakurikuler, $v_nis, $v_kelas, $v_tahun_pelajaran, $v_semester];

$query              = "UPDATE tb_penilaian_exr SET NILAI_AKHIR = ?, TGL_UBAH = NOW(), PETUGAS_UBAH = ? 
                        WHERE 1=1 $v_filter "; $query_params = [$v_nilai_akhir, $session_user_id, ...$v_filter_params];
$db_ext             = db_query($db_connect, $query, $query_params);

if($db_ext == true)
{
    $jsondata["isSuccessful"]   = true;
    $jsondata["ret"]            = "1";
    $jsondata["msg"]            = "Berhasil ubah data.";
    echo json_encode($jsondata);

} else {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal ubah data, silakan coba beberapa saat lagi.";
    echo json_encode($jsondata);
    exit();
}


?>

