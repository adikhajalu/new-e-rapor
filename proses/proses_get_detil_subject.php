<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_id_mapel     = ($_POST['idMapel'] ?? '');
$v_filter       = " AND ID_MAPEL = ? "; $v_filter_params = [$v_id_mapel];
$query_detil    = "SELECT B.* FROM tb_mapel B WHERE 1=1 $v_filter"; $query_detil_params = [...$v_filter_params]; 
$db_ext         = db_query($db_connect, $query_detil, $query_detil_params);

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
    $jsondata["msg"]            = "Gagal memuat data, silakan coba beberapa saat lagi.";
    echo json_encode($jsondata);
}


?>


