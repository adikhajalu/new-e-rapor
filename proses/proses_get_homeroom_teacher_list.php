<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('KURIKULUM');

$v_search_type              = ($_POST['searchType'] ?? '');
$v_search_val               = (string) ($_POST['searchVal'] ?? '');
$v_tahun_pelajaran          = (string) ($_POST['searchTahunAjaran'] ?? '');
$v_page                     = max(1, (int) ($_POST['page'] ?? 1));
$v_jml_per_page             = max(1, (int) ($_POST['jmlPerPage'] ?? 10));
$v_filter_tahun_pelajaran   = ""; $v_filter_tahun_pelajaran_params = [];

if($v_search_type == "" || $v_search_val == ""){
    $v_filter = ""; $v_filter_params = [];
} else {
    if($v_search_type == "NIP"){
        $v_filter = " AND NIP = ? "; $v_filter_params = [$v_search_val];
    } else if($v_search_type == "NAMA_GURU"){
        $v_filter = " AND NAMA_GURU LIKE CONCAT('%', ?, '%') "; $v_filter_params = [$v_search_val];
    } else if($v_search_type == "KELAS"){
        $v_filter = " AND KELAS LIKE CONCAT('%', ?, '%') "; $v_filter_params = [$v_search_val];
    } else {
        $v_filter = ""; $v_filter_params = [];
    }
}

if($v_tahun_pelajaran != ""){
    $v_filter_tahun_pelajaran = " AND TAHUN_PELAJARAN = ? "; $v_filter_tahun_pelajaran_params = [$v_tahun_pelajaran];
}

$query_count    = "SELECT COUNT(1) CNT_ROW FROM (
                        SELECT  Y.NIP, 
                                (SELECT X.NAMA FROM tb_user X WHERE X.NIP = Y.NIP) NAMA_GURU, 
                                Y.KELAS,
                                Y.TAHUN_PELAJARAN
                        FROM tb_wali_kelas Y) A
                        WHERE 1=1 $v_filter $v_filter_tahun_pelajaran "; $query_count_params = [...$v_filter_params, ...$v_filter_tahun_pelajaran_params];
$db_ext         = db_query($db_connect, $query_count, $query_count_params);
$data_count     = mysqli_fetch_array($db_ext);
$v_total_data   = $data_count['CNT_ROW'];
$v_data_perpage = $v_jml_per_page;   // jumlah data per halaman
$v_jml_page     = ceil($v_total_data / $v_data_perpage);
$v_first_num    = ($v_page - 1) * $v_data_perpage + 1;
$v_last_num     = $v_first_num + $v_data_perpage - 1;
$v_page_filter  = " AND Z.NOMOR BETWEEN $v_first_num AND $v_last_num "; $v_page_filter_params = [];

// Paginasi tetap aktif saat filter/pencarian dipakai (jml_page dihitung dari hasil filter).

$query_list     = "SELECT Z.* FROM(
                    SELECT 	ROW_NUMBER() OVER (ORDER BY A.TAHUN_PELAJARAN DESC, A.KELAS, A.NAMA_GURU) AS NOMOR, 
                            A.* FROM (
                        SELECT  Y.NIP, 
                                (SELECT X.NAMA FROM tb_user X WHERE X.NIP = Y.NIP) NAMA_GURU, 
                                Y.KELAS,
                                Y.TAHUN_PELAJARAN
                        FROM tb_wali_kelas Y) A
                        WHERE 1=1 $v_filter $v_filter_tahun_pelajaran
                    ORDER BY A.TAHUN_PELAJARAN DESC, A.KELAS, A.NAMA_GURU) Z
                   WHERE 1=1 $v_page_filter "; $query_list_params = [...$v_filter_params, ...$v_filter_tahun_pelajaran_params, ...$v_page_filter_params];    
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


