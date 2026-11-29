<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('GURU');

$v_tahun_pelajaran  = ($_POST['tahunAjaran'] ?? '');
$v_semester         = ($_POST['semester'] ?? '');
$v_val_semester     = "";

if(strtoupper($v_semester) == 'GENAP')
{
    $v_val_semester = ".2";
}
else
{
    $v_val_semester = ".1";
}

if($session_st_admin == "Y")
{
    $v_filter          = " AND TAHUN_PELAJARAN = ? AND RIGHT(ID_MAPEL_SEMESTER, 2) = ? "; $v_filter_params = [$v_tahun_pelajaran, $v_val_semester];
}
else
{
    $v_filter          = " AND TAHUN_PELAJARAN = ? AND NIP = ? AND RIGHT(ID_MAPEL_SEMESTER, 2) = ? "; $v_filter_params = [$v_tahun_pelajaran, $session_user_id, $v_val_semester];
}

$query_kelas       = "SELECT DISTINCT KELAS FROM tb_guru_mapel WHERE 1=1 $v_filter ORDER BY KELAS"; $query_kelas_params = [...$v_filter_params]; 
$db_ext            = db_query($db_connect, $query_kelas, $query_kelas_params);

if(mysqli_num_rows($db_ext) > 0){
    while ($data = mysqli_fetch_array($db_ext)) 
    {
        $jdata[] = $data;
    }

    $jsondata["isSuccessful"]   = true;
    $jsondata["data"]           = $jdata;
    $jsondata["ret"]            = "1";
    $jsondata["msg"]            = "Sukses.";
    echo json_encode($jsondata);

} else {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Kelas tidak ditemukan.";
    echo json_encode($jsondata);
}


?>


