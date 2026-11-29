<?php
include '../includes/session.php';
include '../koneksi/koneksi.php';
require_role('GURU');

$v_search_type              = ($_POST['searchType'] ?? '');
$v_search_val               = (string) ($_POST['searchVal'] ?? '');
$v_page                     = max(1, (int) ($_POST['page'] ?? 1));
$v_jml_per_page             = max(1, (int) ($_POST['jmlPerPage'] ?? 10));
$v_filter_tahun_pelajaran   = "";
$v_status_admin             = is_admin() ? 'Y' : 'T'; // dari sesi, bukan dari request

if($v_search_type == "" || $v_search_val == ""){
    $v_filter = ""; $v_filter_params = [];
} else {
    if($v_search_type == "KELAS"){
        $v_filter = " AND X.KELAS = ? "; $v_filter_params = [$v_search_val];
    } else if($v_search_type == "TAHUN_PELAJARAN"){
        $v_filter = " AND X.TAHUN_PELAJARAN = ? "; $v_filter_params = [$v_search_val];
    } else {
        $v_filter = ""; $v_filter_params = [];
    }
}

$query_count    = "SELECT COUNT(1) CNT_ROW FROM( 
                        SELECT A.* FROM 
                           (
                                SELECT X.*, (SELECT X1.NAMA FROM tb_user X1 WHERE X1.NIP = X.NIP) AS NAMA_GURU FROM tb_wali_kelas X
                                WHERE   1=1 $v_filter 
                                    AND (NIP = ? OR ? = 'Y')
                                ORDER BY X.TAHUN_PELAJARAN DESC, X.KELAS
                           ) A 
                    ) B 
                   WHERE 1=1 "; $query_count_params = [...$v_filter_params, $session_user_id, $v_status_admin];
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
                    SELECT ROW_NUMBER() OVER (ORDER BY A.TAHUN_PELAJARAN DESC, A.KELAS) AS NOMOR, 
                           A.* FROM 
                           (
                                SELECT X.*, (SELECT X1.NAMA FROM tb_user X1 WHERE X1.NIP = X.NIP) AS NAMA_GURU,
                                       (SELECT COUNT(DISTINCT X2.NIS) FROM tb_siswa X2 WHERE X2.TAHUN_PELAJARAN = X.TAHUN_PELAJARAN AND X2.KELAS = X.KELAS) AS JML_SISWA
                                 FROM tb_wali_kelas X
                                WHERE   1=1 $v_filter 
                                    AND (NIP = ? OR ? = 'Y')
                                ORDER BY X.TAHUN_PELAJARAN DESC, X.KELAS
                           ) A 
                    ) B 
                   WHERE 1=1 $v_page_filter "; $query_list_params = [...$v_filter_params, $session_user_id, $v_status_admin, ...$v_page_filter_params];    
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


