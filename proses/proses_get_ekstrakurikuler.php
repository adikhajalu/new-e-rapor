<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KESISWAAN');

$v_tahun_pelajaran  = ($_POST['tahunAjaran'] ?? '');
$v_semester         = ($_POST['semester'] ?? '');
$v_filter           = " AND TAHUN_PELAJARAN = ? AND SEMESTER = ?"; $v_filter_params = [$v_tahun_pelajaran, $v_semester];

$query_list     = "SELECT A.* FROM tb_ekstrakurikuler A 
                    WHERE 1=1 $v_filter "; $query_list_params = [...$v_filter_params];    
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
    $jsondata["msg"]            = "Tidak ditemukan ekstrakurikuler pada pilihan tersebut.";
    echo json_encode($jsondata);
}


?>


