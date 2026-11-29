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
    if($v_search_type == "NIP"){
        $v_filter = " AND NIP = ? "; $v_filter_params = [$v_search_val];
    } else if($v_search_type == "NAMA"){
        $v_filter = " AND NAMA like CONCAT('%', ?, '%') "; $v_filter_params = [$v_search_val];
    } else if($v_search_type == "POSISI_JABATAN"){
        $v_filter = " AND POSISI_JABATAN like CONCAT('%', ?, '%') "; $v_filter_params = [$v_search_val];
    } else if($v_search_type == "STATUS_AKTIF"){
        $v_filter = " AND STATUS_AKTIF = ? "; $v_filter_params = [$v_search_val];
    } else {
        $v_filter = ""; $v_filter_params = [];
    }
}

$query_count    = "SELECT COUNT(1) CNT_ROW FROM tb_user A 
                    WHERE 1=1 $v_filter"; $query_count_params = [...$v_filter_params];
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
                    SELECT ROW_NUMBER() OVER (ORDER BY A.NAMA, A.TGL_REKAM DESC, A.NIP) AS NOMOR, 
                           A.NIP, A.NAMA, A.POSISI_JABATAN, A.STATUS_KEPALA_SEKOLAH, A.STATUS_GURU, A.STATUS_KESISWAAN, A.STATUS_KURIKULUM, A.STATUS_AKTIF, A.STATUS_ADMIN, A.TGL_REKAM, A.PETUGAS_REKAM, A.TGL_UBAH, A.PETUGAS_UBAH, A.KETERANGAN FROM tb_user A 
                    WHERE 1=1 $v_filter
                   ORDER BY A.NAMA, A.TGL_REKAM DESC) B 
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


