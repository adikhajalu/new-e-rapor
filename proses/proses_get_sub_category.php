<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_id_kategori_mapel = ($_POST['idKategoriMapel'] ?? '');

$query_list = "SELECT * FROM tb_sub_kategori_mapel WHERE ID_KATEGORI_MAPEL = ? ORDER BY ID_SUB_KATEGORI_MAPEL ASC"; $query_list_params = [$v_id_kategori_mapel];    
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
    $jsondata["msg"]            = "Gagal memuat data, silakan coba beberapa saat lagi.";
    echo json_encode($jsondata);
}

