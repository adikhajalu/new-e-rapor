<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_search_type  = ($_POST['searchType'] ?? '');
$v_search_val   = (string) ($_POST['searchVal'] ?? '');
$v_page         = max(1, (int) ($_POST['page'] ?? 1));
$v_jml_per_page = max(1, (int) ($_POST['jmlPerPage'] ?? 10));

if($v_search_type == "" || $v_search_val == ""){
    $v_filter = ""; $v_filter_params = [];
} else {
    if($v_search_type == "NAMA_MAPEL"){
        $v_filter = " AND NAMA_MAPEL like CONCAT('%', ?, '%') "; $v_filter_params = [$v_search_val];
    } else if($v_search_type == "TAHUN_PELAJARAN"){
        $v_filter = " AND TAHUN_PELAJARAN = ? "; $v_filter_params = [$v_search_val];
    } else if($v_search_type == "SEMESTER"){
        $v_filter = " AND SEMESTER = ? "; $v_filter_params = [$v_search_val];
    } else {
        $v_filter = ""; $v_filter_params = [];
    }
}

$query_count    = "SELECT COUNT(1) CNT_ROW FROM (SELECT DISTINCT NAMA_MAPEL, ID_KATEGORI_MAPEL, ID_SUB_KATEGORI_MAPEL, TAHUN_PELAJARAN, ID_MAPEL FROM tb_mapel A 
                    WHERE 1=1 $v_filter) X"; $query_count_params = [...$v_filter_params];
$db_ext         = db_query($db_connect, $query_count, $query_count_params);
$data_count     = mysqli_fetch_array($db_ext);
$v_total_data   = $data_count['CNT_ROW'];
$v_data_perpage = $v_jml_per_page;   // jumlah data per halaman
$v_jml_page     = ceil($v_total_data / $v_data_perpage);
$v_first_num    = ($v_page - 1) * $v_data_perpage + 1;
$v_last_num     = $v_first_num + $v_data_perpage - 1;
$v_page_filter  = " AND B.NOMOR BETWEEN $v_first_num AND $v_last_num "; $v_page_filter_params = [];

// Paginasi tetap aktif saat filter/pencarian dipakai (jml_page dihitung dari hasil filter).

$query_list     = "SELECT B.* FROM(
                    SELECT ROW_NUMBER() OVER (ORDER BY A.TAHUN_PELAJARAN DESC, A.ID_KATEGORI_MAPEL, A.ID_SUB_KATEGORI_MAPEL, A.NAMA_MAPEL) AS NOMOR,
                           NVL((SELECT X.NAMA_KATEGORI_MAPEL FROM tb_kategori_mapel X WHERE X.ID_KATEGORI_MAPEL = A.ID_KATEGORI_MAPEL),'<center>-</center>') NAMA_KATEGORI, 
                           NVL((SELECT X.NAMA_SUB_KATEGORI_MAPEL FROM tb_sub_kategori_mapel X WHERE X.ID_SUB_KATEGORI_MAPEL = A.ID_SUB_KATEGORI_MAPEL),'<center>-</center>') NAMA_SUB_KATEGORI,
                           A.* 
                        FROM (SELECT DISTINCT NAMA_MAPEL, ID_KATEGORI_MAPEL, ID_SUB_KATEGORI_MAPEL, TAHUN_PELAJARAN, ID_MAPEL 
                                FROM tb_mapel X
                                WHERE 1=1 $v_filter
                                ORDER BY X.TAHUN_PELAJARAN DESC, X.ID_KATEGORI_MAPEL, X.ID_SUB_KATEGORI_MAPEL, X.NAMA_MAPEL
                            ) A 
                    ) B 
                   WHERE 1=1 $v_page_filter "; $query_list_params = [...$v_filter_params, ...$v_page_filter_params];    
$db_ext         = db_query($db_connect, $query_list, $query_list_params);

if(mysqli_num_rows($db_ext) > 0){
    while ($data = mysqli_fetch_array($db_ext)) 
    {
        $jdata[] = $data;
    }

    $jsondata["isSuccessful"]   = true;
    $jsondata["ret"]            = "1";
    $jsondata["data"]           = $jdata;
    $jsondata["jml_page"]       = $v_jml_page;
    $jsondata["jml_data"]       = $v_total_data;
    $jsondata["msg"]            = "Sukses.";
    echo json_encode($jsondata);

} else {
    $jsondata["isSuccessful"]   = false;
    $jsondata["ret"]            = "-1";
    $jsondata["msg"]            = "Gagal memuat data, silakan coba beberapa saat lagi.";
    echo json_encode($jsondata);
}


?>


