<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('GURU', 'KESISWAAN');
$v_nis               = (string) ($_POST['nis'] ?? '');
$v_tahun_pelajaran   = (string) ($_POST['tahunPelajaran'] ?? '');
$v_kelas             = (string) ($_POST['kelas'] ?? '');
$v_semester          = (string) ($_POST['semester'] ?? '');

$query_list     = "SELECT * FROM `tb_absensi_siswa` WHERE NIS = ? AND TAHUN_PELAJARAN = ? AND SEMESTER = ? AND KELAS = ?"; $query_list_params = [$v_nis, $v_tahun_pelajaran, $v_semester, $v_kelas];    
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


