<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_tahun_ajaran = isset($_POST['tahunAjaran']) ? ($_POST['tahunAjaran'] ?? '') : '';

$query_list = "SELECT * FROM tb_kategori_mapel WHERE TAHUN_PELAJARAN = ? ORDER BY ID_KATEGORI_MAPEL ASC"; $query_list_params = [$v_tahun_ajaran];    
$db_ext     = db_query($db_connect, $query_list, $query_list_params);

if(mysqli_num_rows($db_ext) > 0){
    while ($data = mysqli_fetch_array($db_ext)) 
    {
        $jdata[] = $data;
    }

    $jsondata["isSuccessful"]   = true;
    $jsondata["ret"]            = "1";
    $jsondata["data"]           = $jdata;
    echo json_encode($jsondata);

} else {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Tidak ada kategori pelajaran pada tahun ajaran yang dipilih.";
    echo json_encode($jsondata);
}


?>


